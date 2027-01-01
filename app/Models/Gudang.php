<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gudang extends Model
{
    protected $table = 'gudangs';

    protected $fillable = [
        'kode_gudang',
        'nama_gudang',
        'lokasi',
        'penanggung_jawab',
        'batas_minimum',
        'stok_awal',
        'stok_saat_ini',
    ];

    protected function casts(): array
    {
        return [
            'batas_minimum' => 'float',
            'stok_awal' => 'float',
            'stok_saat_ini' => 'float',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(TransaksiBeras::class, 'gudang_id');
    }

    public function grainDeposits(): HasMany
    {
        return $this->hasMany(GrainDeposit::class, 'warehouse_id');
    }

    public function petanis(): HasMany
    {
        return $this->hasMany(User::class, 'gudang_id')->where('role', 'petani');
    }
}
