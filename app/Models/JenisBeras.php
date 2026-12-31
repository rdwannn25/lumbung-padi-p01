<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBeras extends Model
{
    public const MUTU = ['Premium', 'Medium', 'Cadangan Pemerintah'];

    protected $table = 'jenis_beras';

    protected $fillable = [
        'kode_jenis',
        'nama_jenis',
        'kualitas',
        'default_yield_rate',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'default_yield_rate' => 'float',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(TransaksiBeras::class, 'jenis_beras_id');
    }

    public function grainDeposits(): HasMany
    {
        return $this->hasMany(GrainDeposit::class, 'jenis_beras_id');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(RiceWithdrawalRequest::class, 'jenis_beras_id');
    }
}
