<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $table = 'gudangs';
    protected $fillable = [
        'kode_gudang', 'nama_gudang', 'lokasi', 'penanggung_jawab',
        'batas_minimum', 'stok_awal', 'stok_saat_ini'
    ];
    protected $casts = [
        'batas_minimum' => 'float',
        'stok_awal' => 'float',
        'stok_saat_ini' => 'float',
    ];

    public function transaksis()
    {
        return $this->hasMany(TransaksiBeras::class, 'gudang_id');
    }
}
