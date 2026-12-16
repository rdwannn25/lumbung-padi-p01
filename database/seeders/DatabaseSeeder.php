<?php

namespace Database\Seeders;

use App\Models\DusunDistribution;
use App\Models\GrainDeposit;
use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\TransaksiBeras;
use App\Models\User;
use Illuminate\Database\Seeder;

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

        Gudang::updateOrCreate(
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

        if ($petani) {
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
    }
}
