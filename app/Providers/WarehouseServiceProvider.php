<?php

namespace App\Providers;

use App\Models\GrainDeposit;
use App\Models\Gudang;
use App\Models\RiceWithdrawalRequest;
use App\Models\TransaksiBeras;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class WarehouseServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach ([
            Gudang::class => ['id', null],
            TransaksiBeras::class => ['gudang_id', 'kode_transaksi'],
            GrainDeposit::class => ['warehouse_id', 'deposit_code'],
            RiceWithdrawalRequest::class => ['warehouse_id', 'request_code'],
        ] as $model => [$key, $code]) {
            $model::addGlobalScope('lumbung', static function (Builder $query) use ($key): void {
                if ($warehouse = request()->attributes->get('lumbung')) {
                    $field = $query->qualifyColumn($key);
                    if ($key === 'warehouse_id') {
                        $query->whereIn($query->qualifyColumn('farmer_id'), User::query()->select('id')->where('role', 'petani'))
                            ->where(fn ($rows) => $rows->where($field, $warehouse->id)->orWhereNull($field));
                    } else {
                        $query->where($field, $warehouse->id);
                    }
                }
            });
            $model::saving(static function ($row) use ($key, $code): void {
                $warehouse = request()->attributes->get('lumbung');
                if (! $warehouse) {
                    return;
                }
                if ($row->exists) {
                    $original = $row->getRawOriginal($key);
                    abort_unless(($key === 'warehouse_id' && $original === null) || (int) $original === $warehouse->id, 403);
                } elseif ($code) {
                    // Nomor urut per lumbung tidak menjamin keunikan kode tingkat desa.
                    $row->{$code} = substr($row->{$code}, 0, 3).'-'.Str::ulid();
                }
                abort_if($row->{$key} !== null && (int) $row->{$key} !== $warehouse->id, 403);
                $row->{$key} = $warehouse->id;
            });
        }

        User::addGlobalScope('lumbung', static function (Builder $query): void {
            $warehouse = request()->attributes->get('lumbung');
            if (! $warehouse) {
                return;
            }
            $query->where(function ($users) use ($warehouse) {
                $users->where('users.gudang_id', $warehouse->id)
                    ->orWhereIn('users.role', ['admin_desa', 'pimpinan']);
            });
        });
    }
}
