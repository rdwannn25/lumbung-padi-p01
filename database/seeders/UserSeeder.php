<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Budi Santoso',
                'email' => 'petani@lumbung.desa.id',
                'password' => Hash::make('password'),
                'role' => 'petani',
                'kelompok_tani' => 'Poktan Tani Makmur',
                'dusun' => 'Dusun Krajan RT 02',
                'api_token' => Str::random(60),
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'pengurus@lumbung.desa.id',
                'password' => Hash::make('password'),
                'role' => 'pengurus_lumbung',
                'kelompok_tani' => 'Pengurus Unit Lumbung',
                'dusun' => 'Balai Desa Sukamaju',
                'api_token' => Str::random(60),
            ],
            [
                'name' => 'H. Ahmad Fauzi',
                'email' => 'admin@lumbung.desa.id',
                'password' => Hash::make('password'),
                'role' => 'admin_desa',
                'kelompok_tani' => 'Pemerintah Desa Sukamaju',
                'dusun' => 'Kantor Kepala Desa',
                'api_token' => Str::random(60),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
