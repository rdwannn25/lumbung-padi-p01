<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiBeras extends Model
{
    public const TYPE_IN_MILLING = 'IN_MILLING';

    public const TYPE_OUT_FARMER_WITHDRAWAL = 'OUT_FARMER_WITHDRAWAL';

    public const TYPE_OUT_CITIZEN_DISTRIBUTION = 'OUT_CITIZEN_DISTRIBUTION';

    protected $table = 'transaksi_beras';

    protected $fillable = [
        'kode_transaksi',
        'tanggal_transaksi',
        'gudang_id',
        'jenis_beras_id',
        'user_id',
        'farmer_id',
        'dusun_id',
        'grain_deposit_id',
        'jenis_transaksi',
        'transaction_type',
        'jumlah_kg',
        'affects_warehouse_stock',
        'pihak_terkait',
        'keterangan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date:Y-m-d',
            'jumlah_kg' => 'float',
            'affects_warehouse_stock' => 'boolean',
        ];
    }

    public function gudang(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }

    public function jenisBeras(): BelongsTo
    {
        return $this->belongsTo(JenisBeras::class, 'jenis_beras_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(DusunDistribution::class, 'dusun_id');
    }

    public function grainDeposit(): BelongsTo
    {
        return $this->belongsTo(GrainDeposit::class, 'grain_deposit_id');
    }
}
