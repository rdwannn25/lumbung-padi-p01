<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiceWithdrawalRequest extends Model
{
    protected $table = 'rice_withdrawal_requests';

    protected $fillable = [
        'request_code',
        'farmer_id',
        'warehouse_id',
        'jenis_beras_id',
        'requested_kg',
        'notes',
        'status',
        'transaction_id',
        'processed_by',
        'processed_at',
        'decision_notes',
    ];

    protected function casts(): array
    {
        return [
            'requested_kg' => 'float',
            'processed_at' => 'datetime',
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

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(TransaksiBeras::class, 'transaction_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
