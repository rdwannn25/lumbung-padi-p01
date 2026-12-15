<?php

namespace Database\Seeders;

use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Budi Santoso (Petugas Lumbung)',
            'email' => 'petugas@lumbung.desa.id',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Hj. Siti Aminah (Kepala Desa)',
            'email' => 'pimpinan@lumbung.desa.id',
            'password' => Hash::make('password123'),
            'role' => 'pimpinan',
        ]);

        Gudang::create([
            'kode_gudang' => 'GDG-01',
            'nama_gudang' => 'Lumbung Desa Melati (Utama)',
            'lokasi' => 'RW 01 Dusun Krajan',
            'penanggung_jawab' => 'Ahmad Fauzi',
            'batas_minimum' => 50,
            'stok_awal' => 100,
            'stok_saat_ini' => 100,
        ]);

        Gudang::create([
            'kode_gudang' => 'GDG-02',
            'nama_gudang' => 'Lumbung Desa Mawar (Timur)',
            'lokasi' => 'RW 04 Dusun Timur',
            'penanggung_jawab' => 'Dedi Kurniawan',
            'batas_minimum' => 50,
            'stok_awal' => 200,
            'stok_saat_ini' => 200,
        ]);

        JenisBeras::create([
            'kode_jenis' => 'BRS-01',
            'nama_jenis' => 'Beras Medium IR64',
            'kualitas' => 'Medium',
            'keterangan' => 'Hasil panen petani lokal untuk cadangan konsumsi warga',
        ]);

        JenisBeras::create([
            'kode_jenis' => 'BRS-02',
            'nama_jenis' => 'Beras Premium Pandan Wangi',
            'kualitas' => 'Premium',
            'keterangan' => 'Beras kualitas unggul hasil panen musim rendeng',
        ]);
    }
}
