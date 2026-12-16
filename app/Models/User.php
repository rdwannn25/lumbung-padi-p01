<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'kelompok_tani',
        'dusun',
        'api_token',
    ];

    protected $hidden = ['password', 'remember_token', 'api_token'];

    public function grainDeposits(): HasMany
    {
        return $this->hasMany(GrainDeposit::class, 'farmer_id');
    }

    public function farmerTransactions(): HasMany
    {
        return $this->hasMany(TransaksiBeras::class, 'farmer_id');
    }

    public function riceWithdrawalRequests(): HasMany
    {
        return $this->hasMany(RiceWithdrawalRequest::class, 'farmer_id');
    }
}
