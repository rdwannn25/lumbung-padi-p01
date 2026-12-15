<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use App\Models\TransaksiBeras;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->query('tanggal_awal');
        $tanggalAkhir = $request->query('tanggal_akhir');

        $gudangs = Gudang::orderBy('kode_gudang')->get();

        $rekapGudang = $gudangs->map(function ($g) use ($tanggalAwal, $tanggalAkhir) {
            $queryMasuk = TransaksiBeras::where('gudang_id', $g->id)->where('jenis_transaksi', 'masuk');
            $queryKeluar = TransaksiBeras::where('gudang_id', $g->id)->where('jenis_transaksi', 'keluar');

            if ($tanggalAwal && $tanggalAkhir) {
                $queryMasuk->whereBetween('tanggal_transaksi', [$tanggalAwal, $tanggalAkhir]);
                $queryKeluar->whereBetween('tanggal_transaksi', [$tanggalAwal, $tanggalAkhir]);
            }

            $totalMasuk = (float) $queryMasuk->sum('jumlah_kg');
            $totalKeluar = (float) $queryKeluar->sum('jumlah_kg');
            $diBawahMinimum = $g->stok_saat_ini < $g->batas_minimum;

            return [
                'id' => $g->id,
                'kode_gudang' => $g->kode_gudang,
                'nama_gudang' => $g->nama_gudang,
                'lokasi' => $g->lokasi,
                'stok_awal' => $g->stok_awal,
                'total_masuk_periode' => $totalMasuk,
                'total_keluar_periode' => $totalKeluar,
                'sisa_stok' => $g->stok_saat_ini,
                'batas_minimum' => $g->batas_minimum,
                'di_bawah_minimum' => $diBawahMinimum,
                'status_stok' => $diBawahMinimum ? 'PERINGATAN (< Batas Minimum)' : 'Aman',
            ];
        });

        return response()->json([
            'status' => 'success',
            'periode' => [
                'tanggal_awal' => $tanggalAwal ?: 'Semua Periode',
                'tanggal_akhir' => $tanggalAkhir ?: 'Semua Periode',
            ],
            'indikator' => [
                'total_gudang' => $rekapGudang->count(),
                'jumlah_gudang_kritis' => $rekapGudang->where('di_bawah_minimum', true)->count(),
                'total_sisa_stok_kg' => $rekapGudang->sum('sisa_stok'),
                'total_penerimaan_kg' => $rekapGudang->sum('total_masuk_periode'),
                'total_penyaluran_kg' => $rekapGudang->sum('total_keluar_periode'),
            ],
            'rekap_gudang' => $rekapGudang,
        ]);
    }
}
