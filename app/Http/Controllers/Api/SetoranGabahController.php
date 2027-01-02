<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GrainDeposit;
use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\RiceWithdrawalRequest;
use App\Models\TransaksiBeras;
use App\Models\User;
use App\Services\LumbungStateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SetoranGabahController extends Controller
{
    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        $statusFilter = $request->query('status');

        $query = GrainDeposit::query()
            ->with([
                'farmer:id,name,email,kelompok_tani,dusun',
                'warehouse:id,kode_gudang,nama_gudang',
                'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate',
            ])
            ->when($user && $user->role === 'petani', function ($q) use ($user): void {
                $q->where('farmer_id', $user->id);
            })
            ->when($statusFilter, function ($q) use ($statusFilter): void {
                $q->where('status', $statusFilter);
            })
            ->orderByRaw("CASE WHEN status = 'Menunggu Verifikasi' THEN 0 ELSE 1 END")
            ->orderByDesc('deposit_date')
            ->orderByDesc('id');

        $deposits = $query->get();

        $payload = [
            'status' => 'success',
            'data' => $deposits,
            'varieties' => JenisBeras::query()->orderBy('kode_jenis')->get(),
            'warehouses' => Gudang::query()
                ->when($user->role === 'petani', fn ($query) => $query->whereKey($user->gudang_id ?? 0))
                ->orderBy('kode_gudang')->get(['id', 'kode_gudang', 'nama_gudang', 'stok_saat_ini']),
        ];

        if ($user && $user->role === 'petani') {
            $payload['farmer_metrics'] = $this->stateService->getFarmerMetrics($user);
            $payload['pending_deposits_count'] = GrainDeposit::query()
                ->where('farmer_id', $user->id)
                ->where('status', 'Menunggu Verifikasi')
                ->count();
            $payload['farmer_chart_series'] = $deposits
                ->sortBy('deposit_date')
                ->values()
                ->map(fn (GrainDeposit $d): array => [
                    'code' => $d->deposit_code,
                    'date' => $d->deposit_date?->format('Y-m-d') ?? (string) $d->deposit_date,
                    'variety' => $d->jenisBeras?->nama_jenis ?? '-',
                    'gabah_kg' => $d->status === 'Selesai Digiling' && $d->actual_gabah_kg !== null ? $d->actual_gabah_kg : $d->estimated_gabah_kg,
                    'beras_kg' => $d->status === 'Selesai Digiling' && $d->rice_yield_kg !== null ? $d->rice_yield_kg : 0,
                    'status' => $d->status,
                ]);
        }

        return response()->json($payload);
    }

    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $deposit = GrainDeposit::query()
            ->with([
                'farmer:id,name,email,kelompok_tani,dusun',
                'warehouse:id,kode_gudang,nama_gudang,lokasi',
                'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate',
                'verifier:id,name',
                'transaction:id,kode_transaksi,tanggal_transaksi',
            ])
            ->findOrFail($id);

        if ($user && $user->role === 'petani' && $deposit->farmer_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        return response()->json(['status' => 'success', 'data' => $deposit]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'deposit_date' => ['required', 'date'],
            'jenis_beras_id' => ['required', 'exists:jenis_beras,id'],
            'warehouse_id' => ['nullable', 'integer'],
            'estimated_gabah_kg' => ['required', 'numeric', 'min:1'],
            'land_location_note' => ['nullable', 'string', 'max:200'],
            'farmer_id' => ['nullable', 'exists:users,id'],
        ]);

        $farmerId = ($user && $user->role === 'petani')
            ? $user->id
            : ($validated['farmer_id'] ?? $user?->id);

        $deposit = DB::transaction(function () use ($validated, $farmerId): GrainDeposit {
            $farmer = User::lockForUpdate()->findOrFail($farmerId);
            $sequence = GrainDeposit::count() + 1;
            $code = 'STR-'.date('Ymd', strtotime($validated['deposit_date'])).'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            while (GrainDeposit::where('deposit_code', $code)->exists()) {
                $sequence++;
                $code = 'STR-'.date('Ymd', strtotime($validated['deposit_date'])).'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            }

            return GrainDeposit::create([
                'deposit_code' => $code,
                'farmer_id' => $farmer->id,
                'warehouse_id' => $farmer->submissionWarehouseId($validated['warehouse_id'] ?? null),
                'jenis_beras_id' => $validated['jenis_beras_id'],
                'deposit_date' => $validated['deposit_date'],
                'land_location_note' => $validated['land_location_note'] ?? null,
                'estimated_gabah_kg' => round((float) $validated['estimated_gabah_kg'], 2),
                'status' => 'Menunggu Verifikasi',
            ]);
        });

        $deposit->load([
            'farmer:id,name,email,kelompok_tani,dusun',
            'warehouse:id,kode_gudang,nama_gudang',
            'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Jadwal setoran {$deposit->estimated_gabah_kg} Kg ({$deposit->deposit_code}) berhasil diajukan dan masuk antrean verifikasi Pengurus Lumbung.",
            'data' => $deposit,
            'farmer_metrics' => $this->stateService->getFarmerMetrics($deposit->farmer),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'deposit_date' => ['required', 'date'],
            'jenis_beras_id' => ['required', 'exists:jenis_beras,id'],
            'warehouse_id' => ['nullable', 'integer'],
            'estimated_gabah_kg' => ['required', 'numeric', 'min:1'],
            'land_location_note' => ['nullable', 'string', 'max:200'],
        ]);

        return DB::transaction(function () use ($id, $user, $validated): JsonResponse {
            $deposit = GrainDeposit::lockForUpdate()->with('farmer')->findOrFail($id);

            if ($user && $user->role === 'petani' && $deposit->farmer_id !== $user->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak: Anda hanya dapat mengubah pengajuan setoran milik sendiri.',
                ], 403);
            }

            if ($deposit->status !== 'Menunggu Verifikasi') {
                return response()->json([
                    'status' => 'error',
                    'message' => "Setoran {$deposit->deposit_code} tidak dapat diubah karena berstatus '{$deposit->status}'.",
                ], 422);
            }

            $farmer = User::lockForUpdate()->findOrFail($deposit->farmer_id);
            $deposit->update([
                'deposit_date' => $validated['deposit_date'],
                'jenis_beras_id' => $validated['jenis_beras_id'],
                'warehouse_id' => $farmer->submissionWarehouseId($validated['warehouse_id'] ?? null),
                'estimated_gabah_kg' => round((float) $validated['estimated_gabah_kg'], 2),
                'land_location_note' => $validated['land_location_note'] ?? null,
            ]);

            $deposit->load([
                'farmer:id,name,email,kelompok_tani,dusun',
                'warehouse:id,kode_gudang,nama_gudang',
                'jenisBeras:id,kode_jenis,nama_jenis,kualitas,default_yield_rate',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => "Pengajuan setoran {$deposit->deposit_code} berhasil diperbarui.",
                'data' => $deposit,
                'farmer_metrics' => $this->stateService->getFarmerMetrics($deposit->farmer),
            ]);
        });
    }

    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();

        return DB::transaction(function () use ($id, $user): JsonResponse {
            $deposit = GrainDeposit::lockForUpdate()->with('farmer')->findOrFail($id);

            if ($user && $user->role === 'petani' && $deposit->farmer_id !== $user->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak: Anda hanya dapat membatalkan pengajuan setoran milik sendiri.',
                ], 403);
            }

            if ($deposit->status !== 'Menunggu Verifikasi') {
                return response()->json([
                    'status' => 'error',
                    'message' => "Setoran {$deposit->deposit_code} tidak dapat dibatalkan karena berstatus '{$deposit->status}'.",
                ], 422);
            }

            $code = $deposit->deposit_code;
            $farmer = $deposit->farmer;
            $deposit->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Pengajuan setoran {$code} berhasil dibatalkan dan dihapus.",
                'farmer_metrics' => $farmer ? $this->stateService->getFarmerMetrics($farmer) : null,
            ]);
        });
    }

    public function riwayat(Request $request): JsonResponse
    {
        $user = Auth::user();
        $jenisFilter = $request->query('jenis', 'semua');
        $tanggalAwal = $request->query('tanggal_awal');
        $tanggalAkhir = $request->query('tanggal_akhir');

        if ($user && $user->role === 'petani') {
            $farmer = $user;
        } elseif ($request->filled('farmer_id')) {
            $farmer = User::query()->where('role', 'petani')->findOrFail((int) $request->query('farmer_id'));
        } else {
            $farmer = User::query()->where('role', 'petani')->orderBy('id')->first();
            if (! $farmer) {
                return response()->json([
                    'status' => 'success',
                    'farmer' => null,
                    'farmer_metrics' => null,
                    'pending_summary' => ['deposits' => 0, 'withdrawals' => 0],
                    'data' => [],
                ]);
            }
        }

        $deposits = GrainDeposit::query()
            ->with(['warehouse:id,kode_gudang,nama_gudang', 'jenisBeras:id,kode_jenis,nama_jenis,kualitas'])
            ->where('farmer_id', $farmer->id)
            ->where('status', 'Selesai Digiling')
            ->get();

        $withdrawals = TransaksiBeras::query()
            ->with(['gudang:id,kode_gudang,nama_gudang', 'jenisBeras:id,kode_jenis,nama_jenis'])
            ->where('farmer_id', $farmer->id)
            ->where('transaction_type', TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL)
            ->get();

        $entries = collect();

        foreach ($deposits as $d) {
            $tgl = $d->deposit_date?->format('Y-m-d') ?? (string) $d->deposit_date;
            $gabahKg = $d->actual_gabah_kg !== null ? (float) $d->actual_gabah_kg : (float) $d->estimated_gabah_kg;
            $berasKg = $d->rice_yield_kg !== null ? (float) $d->rice_yield_kg : 0.0;
            $rendemen = $gabahKg > 0 ? round(($berasKg / $gabahKg) * 100, 1) : 0.0;
            $namaVarietas = $d->jenisBeras?->nama_jenis ?? 'Varietas Padi';
            $namaGudang = $d->warehouse?->nama_gudang ?? 'Gudang Lumbung Desa';

            $entries->push([
                'source_type' => 'deposit',
                'source_id' => $d->id,
                'kode' => $d->deposit_code,
                'tanggal' => $tgl,
                'jenis_mutasi' => 'setoran',
                'label_mutasi' => 'Setoran Gabah',
                'varietas' => $namaVarietas,
                'gudang' => $namaGudang,
                'gabah_kg' => round($gabahKg, 2),
                'rendemen_pct' => $rendemen,
                'keterangan' => trim("{$gabahKg} Kg {$namaVarietas} (Rendemen {$rendemen}%)".($d->land_location_note ? " • {$d->land_location_note}" : '')),
                'delta_beras_kg' => round($berasKg, 2),
                'status' => $d->status,
                'sort_key' => sprintf('%s-0-%010d', $tgl, $d->id),
            ]);
        }

        foreach ($withdrawals as $w) {
            $tgl = $w->tanggal_transaksi?->format('Y-m-d') ?? (string) $w->tanggal_transaksi;
            $jumlah = (float) $w->jumlah_kg;
            $namaVarietas = $w->jenisBeras?->nama_jenis ?? 'Beras Lumbung';
            $namaGudang = $w->gudang?->nama_gudang ?? 'Gudang Lumbung Desa';

            $entries->push([
                'source_type' => 'withdrawal',
                'source_id' => $w->id,
                'kode' => $w->kode_transaksi,
                'tanggal' => $tgl,
                'jenis_mutasi' => 'penarikan',
                'label_mutasi' => 'Penarikan Beras',
                'varietas' => $namaVarietas,
                'gudang' => $namaGudang,
                'gabah_kg' => null,
                'rendemen_pct' => null,
                'keterangan' => $w->keterangan ?: 'Pengambilan beras hak petani',
                'delta_beras_kg' => round(-$jumlah, 2),
                'status' => $w->status ?? 'Selesai',
                'sort_key' => sprintf('%s-1-%010d', $tgl, $w->id),
            ]);
        }

        // Hitung saldo berjalan secara kronologis pada seluruh mutasi terlebih dahulu
        $running = 0.0;
        $ledgerChronological = $entries
            ->sortBy('sort_key')
            ->values()
            ->map(function (array $row) use (&$running): array {
                $running = round($running + $row['delta_beras_kg'], 2);
                $row['saldo_berjalan_kg'] = max(0, $running);
                unset($row['sort_key']);

                return $row;
            });

        // Terapkan filter tanpa mengubah akurasi saldo berjalan pada tiap baris
        $filtered = $ledgerChronological
            ->when(in_array($jenisFilter, ['setoran', 'penarikan'], true), fn ($c) => $c->where('jenis_mutasi', $jenisFilter))
            ->when($tanggalAwal, fn ($c) => $c->where('tanggal', '>=', $tanggalAwal))
            ->when($tanggalAkhir, fn ($c) => $c->where('tanggal', '<=', $tanggalAkhir))
            ->reverse()
            ->values();

        $pendingDeposits = GrainDeposit::query()
            ->where('farmer_id', $farmer->id)
            ->where('status', 'Menunggu Verifikasi')
            ->count();

        $pendingWithdrawals = RiceWithdrawalRequest::query()
            ->where('farmer_id', $farmer->id)
            ->where('status', 'Menunggu Persetujuan')
            ->count();

        return response()->json([
            'status' => 'success',
            'farmer' => [
                'id' => $farmer->id,
                'name' => $farmer->name,
                'kelompok_tani' => $farmer->kelompok_tani ?? 'Poktan Tani Makmur',
                'dusun' => $farmer->dusun ?? 'Dusun Krajan RT 02',
            ],
            'farmer_metrics' => $this->stateService->getFarmerMetrics($farmer),
            'pending_summary' => [
                'deposits' => $pendingDeposits,
                'withdrawals' => $pendingWithdrawals,
            ],
            'data' => $filtered,
        ]);
    }

    public function process(Request $request, int $id): JsonResponse
    {
        $action = $request->input('action', 'approve');

        if ($action === 'reject') {
            $validated = $request->validate([
                'notes' => ['nullable', 'string', 'max:500'],
            ]);

            return DB::transaction(function () use ($id, $validated): JsonResponse {
                $deposit = GrainDeposit::lockForUpdate()->with('farmer')->findOrFail($id);

                if ($deposit->status !== 'Menunggu Verifikasi') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Setoran ini sudah diproses sebelumnya.',
                    ], 422);
                }

                $deposit->update([
                    'status' => 'Ditolak',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                    'notes' => $validated['notes'] ?? 'Ditolak oleh pengurus lumbung.',
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => "Setoran {$deposit->deposit_code} telah ditolak.",
                    'data' => $deposit->fresh(['farmer', 'warehouse', 'jenisBeras']),
                    'farmer_metrics' => $this->stateService->getFarmerMetrics($deposit->farmer),
                ]);
            });
        }

        $validated = $request->validate([
            'warehouse_id' => ['required', 'exists:gudangs,id'],
            'actual_gabah_kg' => ['required', 'numeric', 'min:1'],
            'rice_yield_kg' => ['required', 'numeric', 'min:0.1'],
            'processed_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($id, $validated): JsonResponse {
            $deposit = GrainDeposit::lockForUpdate()->with(['farmer', 'jenisBeras'])->findOrFail($id);

            if ($deposit->status !== 'Menunggu Verifikasi') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Setoran ini sudah diproses sebelumnya.',
                ], 422);
            }

            $gudang = Gudang::lockForUpdate()->findOrFail($validated['warehouse_id']);
            $actualGabahKg = round((float) $validated['actual_gabah_kg'], 2);
            $riceYieldKg = round((float) $validated['rice_yield_kg'], 2);
            $txDate = $validated['processed_date'] ?? now()->toDateString();

            $deposit->update([
                'warehouse_id' => $gudang->id,
                'actual_gabah_kg' => $actualGabahKg,
                'rice_yield_kg' => $riceYieldKg,
                'status' => 'Selesai Digiling',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $seq = TransaksiBeras::count() + 1;
            $txCode = 'TRX-'.date('Ymd', strtotime($txDate)).'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            while (TransaksiBeras::where('kode_transaksi', $txCode)->exists()) {
                $seq++;
                $txCode = 'TRX-'.date('Ymd', strtotime($txDate)).'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            }

            $transaksi = TransaksiBeras::create([
                'kode_transaksi' => $txCode,
                'tanggal_transaksi' => $txDate,
                'gudang_id' => $gudang->id,
                'jenis_beras_id' => $deposit->jenis_beras_id,
                'user_id' => Auth::id(),
                'farmer_id' => $deposit->farmer_id,
                'grain_deposit_id' => $deposit->id,
                'jenis_transaksi' => 'masuk',
                'transaction_type' => TransaksiBeras::TYPE_IN_MILLING,
                'jumlah_kg' => $riceYieldKg,
                'affects_warehouse_stock' => true,
                'pihak_terkait' => $deposit->farmer->name,
                'keterangan' => "Hasil giling setoran {$deposit->deposit_code} ({$actualGabahKg} Kg gabah)",
                'status' => 'Selesai Digiling',
            ]);

            $gudang = $this->stateService->recalculateWarehouseStock($gudang);

            return response()->json([
                'status' => 'success',
                'message' => "Setoran {$deposit->deposit_code} berhasil diverifikasi & digiling: +{$riceYieldKg} Kg masuk ke {$gudang->nama_gudang}.",
                'data' => $deposit->fresh(['farmer', 'warehouse', 'jenisBeras']),
                'transaction' => $transaksi->load(['gudang', 'jenisBeras', 'farmer']),
                'warehouse' => $gudang,
                'farmer_metrics' => $this->stateService->getFarmerMetrics($deposit->farmer),
            ]);
        });
    }
}
