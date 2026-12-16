<?php

namespace App\Services;

use App\Models\DusunDistribution;
use App\Models\GrainDeposit;
use App\Models\Gudang;
use App\Models\RiceWithdrawalRequest;
use App\Models\TransaksiBeras;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LumbungStateService
{
    public function recalculateWarehouseStock(Gudang $gudang): Gudang
    {
        $totalIn = (float) TransaksiBeras::query()
            ->where('gudang_id', $gudang->id)
            ->where('affects_warehouse_stock', true)
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah_kg');

        $totalOut = (float) TransaksiBeras::query()
            ->where('gudang_id', $gudang->id)
            ->where('affects_warehouse_stock', true)
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah_kg');

        $currentStock = round((float) $gudang->stok_awal + $totalIn - $totalOut, 2);
        $gudang->update(['stok_saat_ini' => $currentStock]);

        return $gudang->refresh();
    }

    /**
     * @return array<string, mixed>
     */
    public function getFarmerMetrics(User $farmer): array
    {
        $milledDeposits = GrainDeposit::query()
            ->where('farmer_id', $farmer->id)
            ->where('status', 'Selesai Digiling');

        $totalGabahKg = round((float) (clone $milledDeposits)->sum('actual_gabah_kg'), 2);
        $totalRiceEarnedKg = round((float) (clone $milledDeposits)->sum('rice_yield_kg'), 2);

        $withdrawalsQuery = TransaksiBeras::query()
            ->where('farmer_id', $farmer->id)
            ->where('transaction_type', TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL);

        $totalRiceWithdrawnKg = round((float) (clone $withdrawalsQuery)->sum('jumlah_kg'), 2);
        $withdrawalCount = (clone $withdrawalsQuery)->count();
        $riceBalanceKg = round(max(0, $totalRiceEarnedKg - $totalRiceWithdrawnKg), 2);
        $averageYieldPct = $totalGabahKg > 0 ? round(($totalRiceEarnedKg / $totalGabahKg) * 100, 1) : 64.0;

        $latestDeposit = GrainDeposit::query()
            ->with('warehouse')
            ->where('farmer_id', $farmer->id)
            ->orderByDesc('deposit_date')
            ->orderByDesc('id')
            ->first();

        $lastStatusLabel = 'Belum Ada Setoran';
        $lastStatusSubtitle = 'Silakan ajukan setoran panen';
        $lastStatusCode = 'none';

        if ($latestDeposit) {
            if ($latestDeposit->status === 'Menunggu Verifikasi') {
                $lastStatusLabel = 'Menunggu Verifikasi';
                $lastStatusSubtitle = 'Menunggu verifikasi pengurus';
                $lastStatusCode = 'pending';
            } elseif ($latestDeposit->status === 'Ditolak') {
                $lastStatusLabel = 'Ditolak';
                $lastStatusSubtitle = $latestDeposit->notes ?: 'Ditolak pengurus lumbung';
                $lastStatusCode = 'rejected';
            } else {
                $lastStatusLabel = 'Terverifikasi';
                $lastStatusSubtitle = $latestDeposit->warehouse?->nama_gudang ?? 'Gudang Utama Lumbung';
                $lastStatusCode = 'verified';
            }
        }

        return [
            'farmer_id' => $farmer->id,
            'name' => $farmer->name,
            'poktan' => $farmer->kelompok_tani ?? 'Poktan Tani Makmur',
            'dusun' => $farmer->dusun ?? 'Dusun Krajan RT 02',
            'total_gabah_kg' => $totalGabahKg,
            'total_rice_earned_kg' => $totalRiceEarnedKg,
            'total_rice_withdrawn_kg' => $totalRiceWithdrawnKg,
            'rice_balance_kg' => $riceBalanceKg,
            'withdrawal_count' => $withdrawalCount,
            'average_yield_pct' => $averageYieldPct,
            'last_deposit_status' => $lastStatusLabel,
            'last_deposit_subtitle' => $lastStatusSubtitle,
            'last_deposit_code' => $lastStatusCode,
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function getFarmersWithBalances(): Collection
    {
        return User::query()
            ->where('role', 'petani')
            ->orderBy('name')
            ->get()
            ->map(fn (User $farmer): array => $this->getFarmerMetrics($farmer));
    }

    /**
     * @return array<string, mixed>
     */
    public function getRekapPayload(?string $tanggalAwal = null, ?string $tanggalAkhir = null): array
    {
        $gudangs = Gudang::query()->orderBy('kode_gudang')->get();

        $allStockByWarehouse = TransaksiBeras::query()
            ->where('affects_warehouse_stock', true)
            ->selectRaw("gudang_id, SUM(CASE WHEN jenis_transaksi = 'masuk' THEN jumlah_kg ELSE 0 END) as all_in, SUM(CASE WHEN jenis_transaksi = 'keluar' THEN jumlah_kg ELSE 0 END) as all_out")
            ->groupBy('gudang_id')
            ->get()
            ->keyBy('gudang_id');

        $periodTxQuery = TransaksiBeras::query()->where('affects_warehouse_stock', true);
        if ($tanggalAwal && $tanggalAkhir) {
            $periodTxQuery->whereBetween('tanggal_transaksi', [$tanggalAwal, $tanggalAkhir]);
        } elseif ($tanggalAwal) {
            $periodTxQuery->where('tanggal_transaksi', '>=', $tanggalAwal);
        } elseif ($tanggalAkhir) {
            $periodTxQuery->where('tanggal_transaksi', '<=', $tanggalAkhir);
        }

        $periodByWarehouse = (clone $periodTxQuery)
            ->selectRaw("gudang_id, SUM(CASE WHEN jenis_transaksi = 'masuk' THEN jumlah_kg ELSE 0 END) as period_in, SUM(CASE WHEN jenis_transaksi = 'keluar' THEN jumlah_kg ELSE 0 END) as period_out")
            ->groupBy('gudang_id')
            ->get()
            ->keyBy('gudang_id');

        $rekapGudang = $gudangs->map(function (Gudang $g) use ($allStockByWarehouse, $periodByWarehouse): array {
            $allTotals = $allStockByWarehouse->get($g->id);
            $periodTotals = $periodByWarehouse->get($g->id);

            $allIn = (float) ($allTotals->all_in ?? 0);
            $allOut = (float) ($allTotals->all_out ?? 0);
            $sisaStok = round((float) $g->stok_awal + $allIn - $allOut, 2);

            if ((float) $g->stok_saat_ini !== $sisaStok) {
                $g->update(['stok_saat_ini' => $sisaStok]);
            }

            $totalMasuk = round((float) ($periodTotals->period_in ?? 0), 2);
            $totalKeluar = round((float) ($periodTotals->period_out ?? 0), 2);
            $diBawahMinimum = $sisaStok < (float) $g->batas_minimum;

            return [
                'id' => $g->id,
                'kode_gudang' => $g->kode_gudang,
                'nama_gudang' => $g->nama_gudang,
                'lokasi' => $g->lokasi,
                'penanggung_jawab' => $g->penanggung_jawab,
                'stok_awal' => round((float) $g->stok_awal, 2),
                'total_masuk_periode' => $totalMasuk,
                'total_keluar_periode' => $totalKeluar,
                'sisa_stok' => $sisaStok,
                'batas_minimum' => round((float) $g->batas_minimum, 2),
                'di_bawah_minimum' => $diBawahMinimum,
                'status_stok' => $diBawahMinimum ? 'Perlu Perhatian' : 'Aman',
            ];
        });

        $dusunPeriodTotals = (clone $periodTxQuery)
            ->where('transaction_type', TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION)
            ->whereNotNull('dusun_id')
            ->selectRaw('dusun_id, SUM(jumlah_kg) as total_kg')
            ->groupBy('dusun_id')
            ->get()
            ->keyBy('dusun_id');

        $dusunDistributions = DusunDistribution::query()
            ->orderBy('id')
            ->get()
            ->map(function (DusunDistribution $dusun) use ($dusunPeriodTotals): array {
                $distributedKg = round((float) ($dusunPeriodTotals->get($dusun->id)->total_kg ?? 0), 2);

                return [
                    'id' => $dusun->id,
                    'dusun_name' => $dusun->dusun_name,
                    'coordinator_name' => $dusun->coordinator_name,
                    'kk_count' => $dusun->kk_count,
                    'distributed_kg' => $distributedKg,
                    'report_status' => $dusun->report_status,
                ];
            });

        $totalSisaStok = round((float) $rekapGudang->sum('sisa_stok'), 2);
        $totalPenerimaan = round((float) $rekapGudang->sum('total_masuk_periode'), 2);
        $totalPenyaluran = round((float) $rekapGudang->sum('total_keluar_periode'), 2);
        $totalPenyaluranWarga = round((float) $dusunDistributions->sum('distributed_kg'), 2);
        $jumlahGudangKritis = $rekapGudang->where('di_bawah_minimum', true)->count();

        $registeredFarmersCount = User::query()->where('role', 'petani')->count();
        $poktanCount = User::query()
            ->where('role', 'petani')
            ->whereNotNull('kelompok_tani')
            ->distinct('kelompok_tani')
            ->count('kelompok_tani');

        $totalKk = (int) $dusunDistributions->sum('kk_count');
        $monthlyNeedKg = $totalKk > 0 ? $totalKk * 10 : 100;
        $ketahananBulan = round($totalSisaStok / $monthlyNeedKg, 1);
        $ketahananStatus = ($jumlahGudangKritis === 0 && $totalSisaStok >= 150)
            ? 'Aman'
            : ($totalSisaStok > 0 ? 'Waspada' : 'Kritis');

        $pendingDepositsCount = GrainDeposit::query()
            ->where('status', 'Menunggu Verifikasi')
            ->count();

        $pendingWithdrawalsCount = RiceWithdrawalRequest::query()
            ->where('status', 'Menunggu Persetujuan')
            ->count();

        $chartSeries = (clone $periodTxQuery)
            ->orderBy('tanggal_transaksi')
            ->get(['tanggal_transaksi', 'jenis_transaksi', 'jumlah_kg'])
            ->groupBy(fn (TransaksiBeras $tx): string => Carbon::parse($tx->tanggal_transaksi)->format('Y-m'))
            ->map(function (Collection $group, string $ym): array {
                $masuk = round((float) $group->where('jenis_transaksi', 'masuk')->sum('jumlah_kg'), 2);
                $keluar = round((float) $group->where('jenis_transaksi', 'keluar')->sum('jumlah_kg'), 2);

                return [
                    'period' => $ym,
                    'label' => Carbon::createFromFormat('Y-m', $ym)->translatedFormat('M Y'),
                    'masuk_kg' => $masuk,
                    'keluar_kg' => $keluar,
                ];
            })
            ->values();

        return [
            'status' => 'success',
            'periode' => [
                'tanggal_awal' => $tanggalAwal ?: 'Semua Periode',
                'tanggal_akhir' => $tanggalAkhir ?: 'Semua Periode',
            ],
            'indikator' => [
                'total_gudang' => $rekapGudang->count(),
                'jumlah_gudang_kritis' => $jumlahGudangKritis,
                'total_sisa_stok_kg' => $totalSisaStok,
                'total_penerimaan_kg' => $totalPenerimaan,
                'total_penyaluran_kg' => $totalPenyaluran,
                'total_penyaluran_warga_kg' => $totalPenyaluranWarga,
                'registered_farmers_count' => $registeredFarmersCount,
                'poktan_count' => $poktanCount,
                'total_kk_penerima' => $totalKk,
                'ketahanan_bulan' => $ketahananBulan,
                'ketahanan_status' => $ketahananStatus,
                'pending_deposits_count' => $pendingDepositsCount,
                'pending_withdrawals_count' => $pendingWithdrawalsCount,
                'pending_queue_total' => $pendingDepositsCount + $pendingWithdrawalsCount,
            ],
            'rekap_gudang' => $rekapGudang->values(),
            'dusun_distributions' => $dusunDistributions->values(),
            'chart_series' => $chartSeries,
            'farmers' => $this->getFarmersWithBalances()->values(),
        ];
    }
}
