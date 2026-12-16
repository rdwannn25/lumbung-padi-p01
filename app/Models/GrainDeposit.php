<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GrainDeposit extends Model
{
    protected $table = 'grain_deposits';

    protected $fillable = [
        'deposit_code',
        'farmer_id',
        'warehouse_id',
        'jenis_beras_id',
        'deposit_date',
        'land_location_note',
        'estimated_gabah_kg',
        'actual_gabah_kg',
        'rice_yield_kg',
        'status',
        'verified_by',
        'verified_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'deposit_date' => 'date:Y-m-d',
            'estimated_gabah_kg' => 'float',
            'actual_gabah_kg' => 'float',
            'rice_yield_kg' => 'float',
            'verified_at' => 'datetime',
        ];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'warehouse_id');
    }

    public function jenisBeras(): BelongsTo
    {
        return $this->belongsTo(JenisBeras::class, 'jenis_beras_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(TransaksiBeras::class, 'grain_deposit_id');
    }
}
