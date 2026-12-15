<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiBeras extends Model
{
    protected $table = 'transaksi_beras';
    protected $fillable = [
        'kode_transaksi', 'tanggal_transaksi', 'gudang_id', 'jenis_beras_id',
        'user_id', 'jenis_transaksi', 'jumlah_kg', 'pihak_terkait', 'keterangan'
    ];
    protected $casts = ['jumlah_kg' => 'float'];

    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }

    public function jenisBeras()
    {
        return $this->belongsTo(JenisBeras::class, 'jenis_beras_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
