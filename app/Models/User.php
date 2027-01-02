<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'kode_petani',
        'gudang_id',
        'no_hp',
        'alamat',
        'luas_lahan',
        'status_petani',
        'api_token',
    ];

    protected $hidden = ['password', 'remember_token', 'api_token'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'luas_lahan' => 'float',
        ];
    }

    public function gudang(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }

    // Panggil setelah mengunci baris petani agar perubahan penempatan tidak berlomba dengan penyimpanan.
    public function submissionWarehouseId(?int $requested): int
    {
        abort_unless($this->role === 'petani' && $this->gudang()->exists(), 403,
            'Anda belum ditempatkan di lumbung. Hubungi Admin Desa.');
        $assigned = (int) $this->gudang_id;
        abort_if($requested !== null && $requested !== $assigned, 403,
            'Lumbung tidak sesuai dengan penempatan Admin Desa. Muat ulang halaman.');

        return $assigned;
    }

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
