<?php

namespace Database\Seeders;

use App\Models\DusunDistribution;
use App\Models\GrainDeposit;
use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\TransaksiBeras;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $gdg01 = Gudang::updateOrCreate(
            ['kode_gudang' => 'GDG-01'],
            [
                'nama_gudang' => 'Lumbung Desa Melati (Utama)',
                'lokasi' => 'RW 01 Dusun Krajan',
                'penanggung_jawab' => 'Ahmad Fauzi',
                'batas_minimum' => 50,
                'stok_awal' => 100,
                'stok_saat_ini' => 100,
            ]
        );

        $gdg02 = Gudang::updateOrCreate(
            ['kode_gudang' => 'GDG-02'],
            [
                'nama_gudang' => 'Lumbung Desa Mawar (Timur)',
                'lokasi' => 'RW 04 Dusun Timur',
                'penanggung_jawab' => 'Dedi Kurniawan',
                'batas_minimum' => 50,
                'stok_awal' => 200,
                'stok_saat_ini' => 200,
            ]
        );

        $ir64 = JenisBeras::updateOrCreate(
            ['kode_jenis' => 'BRS-01'],
            [
                'nama_jenis' => 'IR64 (GKG)',
                'kualitas' => 'Medium',
                'default_yield_rate' => 0.6400,
                'keterangan' => 'Hasil panen petani lokal untuk cadangan konsumsi warga',
            ]
        );

        JenisBeras::updateOrCreate(
            ['kode_jenis' => 'BRS-02'],
            [
                'nama_jenis' => 'Pandan Wangi (Premium)',
                'kualitas' => 'Premium',
                'default_yield_rate' => 0.6400,
                'keterangan' => 'Beras kualitas unggul hasil panen musim rendeng',
            ]
        );

        $ciherang = JenisBeras::updateOrCreate(
            ['kode_jenis' => 'BRS-03'],
            [
                'nama_jenis' => 'Ciherang (GKP)',
                'kualitas' => 'Medium',
                'default_yield_rate' => 0.6400,
                'keterangan' => 'Gabah Kering Panen varietas Ciherang',
            ]
        );

        $inpari = JenisBeras::updateOrCreate(
            ['kode_jenis' => 'BRS-04'],
            [
                'nama_jenis' => 'Inpari 32 (Premium)',
                'kualitas' => 'Premium',
                'default_yield_rate' => 0.6500,
                'keterangan' => 'Varietas padi unggul bermutu premium',
            ]
        );

        $dusuns = [
            [
                'dusun_name' => 'Dusun Krajan',
                'coordinator_name' => 'Kadus Hendra Wijaya',
                'kk_count' => 75,
                'report_status' => 'Proses Penyaluran',
            ],
            [
                'dusun_name' => 'Dusun Sawah Indah',
                'coordinator_name' => 'Kadus Slamet Riyadi',
                'kk_count' => 85,
                'report_status' => 'Proses Penyaluran',
            ],
            [
                'dusun_name' => 'Dusun Mekar Sari',
                'coordinator_name' => 'Kadus Wahyu Pratama',
                'kk_count' => 70,
                'report_status' => 'Proses Penyaluran',
            ],
        ];

        foreach ($dusuns as $dusun) {
            DusunDistribution::updateOrCreate(
                ['dusun_name' => $dusun['dusun_name']],
                $dusun
            );
        }

        $petani = User::where('email', 'petani@lumbung.desa.id')->first();
        $pengurus = User::where('email', 'pengurus@lumbung.desa.id')->first();

        if ($pengurus && ! $pengurus->gudang_id && app()->environment('testing', 'local')) {
            $pengurus->update(['gudang_id' => $gdg01->id]);
        }

        if ($petani) {
            $petani->update([
                'kode_petani' => 'PTN-001',
                'gudang_id' => $gdg01->id,
                'no_hp' => '081220458811',
                'alamat' => 'Blok Sawah Krajan RT 02 / RW 01',
                'luas_lahan' => 0.85,
                'status_petani' => 'Aktif',
            ]);
            $initialDeposits = [
                [
                    'deposit_code' => 'STR-20261208-0001',
                    'farmer_id' => $petani->id,
                    'warehouse_id' => $gdg01->id,
                    'jenis_beras_id' => $inpari->id,
                    'deposit_date' => '2026-12-08',
                    'land_location_note' => 'Blok Sawah Krajan RT 02',
                    'estimated_gabah_kg' => 500,
                    'actual_gabah_kg' => 500,
                    'rice_yield_kg' => 325,
                    'status' => 'Selesai Digiling',
                    'verified_by' => $pengurus?->id,
                    'verified_at' => '2026-12-08 10:00:00',
                    'notes' => 'Saldo awal musim tanam 2026',
                ],
                [
                    'deposit_code' => 'STR-20261119-0002',
                    'farmer_id' => $petani->id,
                    'warehouse_id' => $gdg01->id,
                    'jenis_beras_id' => $ciherang->id,
                    'deposit_date' => '2026-11-19',
                    'land_location_note' => 'Blok Sawah Timur RT 02',
                    'estimated_gabah_kg' => 450,
                    'actual_gabah_kg' => 450,
                    'rice_yield_kg' => 285,
                    'status' => 'Selesai Digiling',
                    'verified_by' => $pengurus?->id,
                    'verified_at' => '2026-11-19 10:00:00',
                    'notes' => 'Saldo awal musim tanam 2026',
                ],
                [
                    'deposit_code' => 'STR-20261027-0003',
                    'farmer_id' => $petani->id,
                    'warehouse_id' => $gdg01->id,
                    'jenis_beras_id' => $ir64->id,
                    'deposit_date' => '2026-10-27',
                    'land_location_note' => 'Blok Sawah Barat RT 01',
                    'estimated_gabah_kg' => 300,
                    'actual_gabah_kg' => 300,
                    'rice_yield_kg' => 190,
                    'status' => 'Selesai Digiling',
                    'verified_by' => $pengurus?->id,
                    'verified_at' => '2026-10-27 10:00:00',
                    'notes' => 'Saldo awal musim tanam 2026',
                ],
            ];

            foreach ($initialDeposits as $deposit) {
                GrainDeposit::updateOrCreate(
                    ['deposit_code' => $deposit['deposit_code']],
                    $deposit
                );
            }

            $historicalWithdrawals = [
                ['kode' => 'TRX-INIT-0001', 'date' => '2026-11-05', 'kg' => 60, 'jenis_id' => $ir64->id],
                ['kode' => 'TRX-INIT-0002', 'date' => '2026-11-25', 'kg' => 50, 'jenis_id' => $ciherang->id],
                ['kode' => 'TRX-INIT-0003', 'date' => '2026-12-10', 'kg' => 50, 'jenis_id' => $inpari->id],
            ];

            foreach ($historicalWithdrawals as $item) {
                TransaksiBeras::updateOrCreate(
                    ['kode_transaksi' => $item['kode']],
                    [
                        'tanggal_transaksi' => $item['date'],
                        'gudang_id' => $gdg01->id,
                        'jenis_beras_id' => $item['jenis_id'],
                        'user_id' => $pengurus?->id ?? $petani->id,
                        'farmer_id' => $petani->id,
                        'jenis_transaksi' => 'keluar',
                        'transaction_type' => TransaksiBeras::TYPE_OUT_FARMER_WITHDRAWAL,
                        'jumlah_kg' => $item['kg'],
                        'affects_warehouse_stock' => false,
                        'pihak_terkait' => $petani->name,
                        'keterangan' => 'Penarikan keluarga historis (sebelum periode berjalan)',
                        'status' => 'Selesai',
                    ]
                );
            }
        }

        // Petani mitra tambahan (4 Kelompok Tani, tidak mengubah akun & saldo Budi Santoso)
        $extraFarmers = [
            [
                'name' => 'Siti Rahma',
                'email' => 'siti.rahma@lumbung.desa.id',
                'kelompok_tani' => 'Poktan Sri Rejeki',
                'dusun' => 'Dusun Sawah Indah RT 03',
                'kode_petani' => 'PTN-002',
                'gudang_id' => $gdg01->id,
                'no_hp' => '085794112233',
                'alamat' => 'Blok Sawah Indah Blok B RT 03',
                'luas_lahan' => 1.20,
                'status_petani' => 'Aktif',
            ],
            [
                'name' => 'Agus Pratama',
                'email' => 'agus.pratama@lumbung.desa.id',
                'kelompok_tani' => 'Poktan Karya Tani',
                'dusun' => 'Dusun Mekar Sari RT 01',
                'kode_petani' => 'PTN-003',
                'gudang_id' => $gdg02->id,
                'no_hp' => '082117890045',
                'alamat' => 'Blok Mekar Sari Selatan RT 01',
                'luas_lahan' => 0.65,
                'status_petani' => 'Aktif',
            ],
            [
                'name' => 'Rina Wati',
                'email' => 'rina.wati@lumbung.desa.id',
                'kelompok_tani' => 'Poktan Subur Makmur',
                'dusun' => 'Dusun Krajan RT 05',
                'kode_petani' => 'PTN-004',
                'gudang_id' => $gdg02->id,
                'no_hp' => '081345678901',
                'alamat' => 'Blok Timur Sawah Krajan RT 05',
                'luas_lahan' => 0.90,
                'status_petani' => 'Aktif',
            ],
            [
                'name' => 'Hendra Kusuma',
                'email' => 'hendra.kusuma@lumbung.desa.id',
                'kelompok_tani' => 'Poktan Tani Makmur',
                'dusun' => 'Dusun Krajan RT 04',
                'kode_petani' => 'PTN-005',
                'gudang_id' => $gdg01->id,
                'no_hp' => '081987654321',
                'alamat' => 'Blok Barat Krajan RT 04',
                'luas_lahan' => 0.50,
                'status_petani' => 'Aktif',
            ],
        ];

        $seededExtras = [];
        foreach ($extraFarmers as $ef) {
            $seededExtras[$ef['email']] = User::updateOrCreate(
                ['email' => $ef['email']],
                [
                    'name' => $ef['name'],
                    'password' => Hash::make('password'),
                    'role' => 'petani',
                    'kelompok_tani' => $ef['kelompok_tani'],
                    'dusun' => $ef['dusun'],
                    'kode_petani' => $ef['kode_petani'],
                    'gudang_id' => $ef['gudang_id'],
                    'no_hp' => $ef['no_hp'],
                    'alamat' => $ef['alamat'],
                    'luas_lahan' => $ef['luas_lahan'],
                    'status_petani' => $ef['status_petani'],
                    'api_token' => Str::random(60),
                ]
            );
        }

        // Transaksi operasional awal yang seimbang (+120 Kg masuk, -120 Kg penyaluran dusun)
        // sehingga GDG-01 tetap 100 Kg, GDG-02 tetap 200 Kg, dan grafik/dusun tampil realistis
        $sitiRahma = $seededExtras['siti.rahma@lumbung.desa.id'];
        $agusPratama = $seededExtras['agus.pratama@lumbung.desa.id'];

        $depExtra1 = GrainDeposit::updateOrCreate(
            ['deposit_code' => 'STR-20261205-0004'],
            [
                'farmer_id' => $sitiRahma->id,
                'warehouse_id' => $gdg01->id,
                'jenis_beras_id' => $ciherang->id,
                'deposit_date' => '2026-12-05',
                'land_location_note' => 'Blok Sawah Indah Blok B',
                'estimated_gabah_kg' => 110,
                'actual_gabah_kg' => 110,
                'rice_yield_kg' => 70,
                'status' => 'Selesai Digiling',
                'verified_by' => $pengurus?->id,
                'verified_at' => '2026-12-05 11:00:00',
                'notes' => 'Setoran panen Poktan Sri Rejeki',
            ]
        );

        $depExtra2 = GrainDeposit::updateOrCreate(
            ['deposit_code' => 'STR-20261211-0005'],
            [
                'farmer_id' => $agusPratama->id,
                'warehouse_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'deposit_date' => '2026-12-11',
                'land_location_note' => 'Blok Mekar Sari Selatan',
                'estimated_gabah_kg' => 80,
                'actual_gabah_kg' => 80,
                'rice_yield_kg' => 50,
                'status' => 'Selesai Digiling',
                'verified_by' => $pengurus?->id,
                'verified_at' => '2026-12-11 11:00:00',
                'notes' => 'Setoran panen Poktan Karya Tani',
            ]
        );

        TransaksiBeras::updateOrCreate(
            ['kode_transaksi' => 'TRX-20261205-0001'],
            [
                'tanggal_transaksi' => '2026-12-05',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ciherang->id,
                'user_id' => $pengurus?->id ?? $sitiRahma->id,
                'farmer_id' => $sitiRahma->id,
                'grain_deposit_id' => $depExtra1->id,
                'jenis_transaksi' => 'masuk',
                'transaction_type' => TransaksiBeras::TYPE_IN_MILLING,
                'jumlah_kg' => 70,
                'affects_warehouse_stock' => true,
                'pihak_terkait' => $sitiRahma->name,
                'keterangan' => 'Hasil giling setoran STR-20261205-0004 (110 Kg gabah)',
                'status' => 'Selesai Digiling',
            ]
        );

        TransaksiBeras::updateOrCreate(
            ['kode_transaksi' => 'TRX-20261211-0002'],
            [
                'tanggal_transaksi' => '2026-12-11',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'user_id' => $pengurus?->id ?? $agusPratama->id,
                'farmer_id' => $agusPratama->id,
                'grain_deposit_id' => $depExtra2->id,
                'jenis_transaksi' => 'masuk',
                'transaction_type' => TransaksiBeras::TYPE_IN_MILLING,
                'jumlah_kg' => 50,
                'affects_warehouse_stock' => true,
                'pihak_terkait' => $agusPratama->name,
                'keterangan' => 'Hasil giling setoran STR-20261211-0005 (80 Kg gabah)',
                'status' => 'Selesai Digiling',
            ]
        );

        $dusunKrajan = DusunDistribution::where('dusun_name', 'Dusun Krajan')->first();
        $dusunSawah = DusunDistribution::where('dusun_name', 'Dusun Sawah Indah')->first();
        $dusunMekar = DusunDistribution::where('dusun_name', 'Dusun Mekar Sari')->first();

        $initialCitizenDist = [
            ['kode' => 'TRX-20261209-0003', 'date' => '2026-12-09', 'dusun' => $dusunKrajan, 'kg' => 40],
            ['kode' => 'TRX-20261212-0004', 'date' => '2026-12-12', 'dusun' => $dusunSawah, 'kg' => 45],
            ['kode' => 'TRX-20261214-0005', 'date' => '2026-12-14', 'dusun' => $dusunMekar, 'kg' => 35],
        ];

        foreach ($initialCitizenDist as $dist) {
            if (! $dist['dusun']) {
                continue;
            }
            TransaksiBeras::updateOrCreate(
                ['kode_transaksi' => $dist['kode']],
                [
                    'tanggal_transaksi' => $dist['date'],
                    'gudang_id' => $gdg01->id,
                    'jenis_beras_id' => $ciherang->id,
                    'user_id' => $pengurus?->id ?? $sitiRahma->id,
                    'dusun_id' => $dist['dusun']->id,
                    'jenis_transaksi' => 'keluar',
                    'transaction_type' => TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION,
                    'jumlah_kg' => $dist['kg'],
                    'affects_warehouse_stock' => true,
                    'pihak_terkait' => $dist['dusun']->dusun_name,
                    'keterangan' => 'Penyaluran beras pangan warga '.$dist['dusun']->dusun_name,
                    'status' => 'Selesai',
                ]
            );
        }

        if ($dusunKrajan) {
            $dusunKrajan->update(['report_status' => 'Terverifikasi']);
        }
        if ($dusunSawah) {
            $dusunSawah->update(['report_status' => 'Terverifikasi']);
        }
    }
}
