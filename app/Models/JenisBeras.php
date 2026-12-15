<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisBeras extends Model
{
    protected $table = 'jenis_beras';
    protected $fillable = ['kode_jenis', 'nama_jenis', 'kualitas', 'keterangan'];

    public function transaksis()
    {
        return $this->hasMany(TransaksiBeras::class, 'jenis_beras_id');
    }
}
