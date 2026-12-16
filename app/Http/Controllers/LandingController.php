<?php

namespace App\Http\Controllers;

use App\Models\GrainDeposit;
use App\Models\JenisBeras;
use App\Services\LumbungStateService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(private readonly LumbungStateService $stateService) {}

    public function index(): View
    {
        $metrics = [
            'total_cadangan_kg' => 300.0,
            'ketahanan_bulan' => 0.1,
            'ketahanan_status' => 'Aman',
            'total_gudang' => 2,
            'jumlah_gudang_kritis' => 0,
            'registered_farmers_count' => 1,
            'poktan_count' => 1,
            'total_gabah_terkumpul_kg' => 1250.0,
            'total_penyaluran_warga_kg' => 0.0,
            'total_kk_penerima' => 230,
            'dusun_count' => 3,
            'warehouses' => [
                [
                    'kode_gudang' => 'GDG-01',
                    'nama_gudang' => 'Lumbung Desa Melati (Utama)',
                    'sisa_stok' => 100.0,
                    'batas_minimum' => 50.0,
                    'di_bawah_minimum' => false,
                    'status_stok' => 'Aman',
                ],
                [
                    'kode_gudang' => 'GDG-02',
                    'nama_gudang' => 'Lumbung Desa Mawar (Timur)',
                    'sisa_stok' => 200.0,
                    'batas_minimum' => 50.0,
                    'di_bawah_minimum' => false,
                    'status_stok' => 'Aman',
                ],
            ],
        ];

        $varieties = [
            ['id' => 1, 'kode_jenis' => 'BRS-04', 'nama_jenis' => 'Inpari 32 (Premium)', 'kualitas' => 'Premium', 'default_yield_rate' => 0.65],
            ['id' => 2, 'kode_jenis' => 'BRS-03', 'nama_jenis' => 'Ciherang (GKP)', 'kualitas' => 'Medium', 'default_yield_rate' => 0.64],
            ['id' => 3, 'kode_jenis' => 'BRS-01', 'nama_jenis' => 'IR64 (GKG)', 'kualitas' => 'Medium', 'default_yield_rate' => 0.64],
        ];

        try {
            $rekap = $this->stateService->getRekapPayload();
            $ind = $rekap['indikator'] ?? [];

            $totalGabahTerkumpul = (float) GrainDeposit::query()
                ->where('status', 'Selesai Digiling')
                ->sum('actual_gabah_kg');

            $metrics = [
                'total_cadangan_kg' => (float) ($ind['total_sisa_stok_kg'] ?? 0),
                'ketahanan_bulan' => (float) ($ind['ketahanan_bulan'] ?? 0),
                'ketahanan_status' => (string) ($ind['ketahanan_status'] ?? 'Aman'),
                'total_gudang' => (int) ($ind['total_gudang'] ?? 0),
                'jumlah_gudang_kritis' => (int) ($ind['jumlah_gudang_kritis'] ?? 0),
                'registered_farmers_count' => (int) ($ind['registered_farmers_count'] ?? 0),
                'poktan_count' => (int) ($ind['poktan_count'] ?? 0),
                'total_gabah_terkumpul_kg' => $totalGabahTerkumpul,
                'total_penyaluran_warga_kg' => (float) ($ind['total_penyaluran_warga_kg'] ?? 0),
                'total_kk_penerima' => (int) ($ind['total_kk_penerima'] ?? 0),
                'dusun_count' => count($rekap['dusun_distributions'] ?? []),
                'warehouses' => collect($rekap['rekap_gudang'] ?? [])->values()->all(),
            ];

            $dbVarieties = JenisBeras::query()
                ->orderBy('kode_jenis')
                ->get(['id', 'kode_jenis', 'nama_jenis', 'kualitas', 'default_yield_rate']);

            if ($dbVarieties->isNotEmpty()) {
                $varieties = $dbVarieties->map(fn (JenisBeras $v): array => [
                    'id' => $v->id,
                    'kode_jenis' => $v->kode_jenis,
                    'nama_jenis' => $v->nama_jenis,
                    'kualitas' => $v->kualitas,
                    'default_yield_rate' => (float) ($v->default_yield_rate ?: 0.64),
                ])->values()->all();
            }
        } catch (\Throwable) {
            // Gunakan data fallback aman bila database belum siap/dimigrasi
        }

        return view('welcome', [
            'metrics' => $metrics,
            'varieties' => $varieties,
        ]);
    }
}
