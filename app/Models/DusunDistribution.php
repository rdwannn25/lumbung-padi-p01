<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DusunDistribution extends Model
{
    protected $table = 'dusun_distributions';

    protected $fillable = [
        'dusun_name',
        'coordinator_name',
        'kk_count',
        'report_status',
    ];

    protected function casts(): array
    {
        return [
            'kk_count' => 'integer',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TransaksiBeras::class, 'dusun_id');
    }
}
