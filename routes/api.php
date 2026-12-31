<?php

use App\Http\Controllers\Api\GudangController;
use App\Http\Controllers\Api\JenisBerasController;
use App\Http\Controllers\Api\PenarikanBerasController;
use App\Http\Controllers\Api\RekapController;
use App\Http\Controllers\Api\SetoranGabahController;
use App\Http\Controllers\Api\TransaksiBerasController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.role')->group(function (): void {
    Route::get('/rekap', [RekapController::class, 'index']);
    Route::get('/gudang', [GudangController::class, 'index']);
    Route::get('/gudang/{id}', [GudangController::class, 'show']);
    Route::get('/transaksi', [TransaksiBerasController::class, 'index']);
    Route::get('/transaksi/{id}', [TransaksiBerasController::class, 'show']);
    Route::get('/transaksi-beras', [TransaksiBerasController::class, 'index']);
    Route::get('/transaksi-beras/{id}', [TransaksiBerasController::class, 'show']);
    Route::get('/setoran-gabah', [SetoranGabahController::class, 'index']);
    Route::get('/setoran-gabah/{id}', [SetoranGabahController::class, 'show']);
    Route::get('/penarikan-beras', [PenarikanBerasController::class, 'index']);
    Route::get('/penarikan-beras/{id}', [PenarikanBerasController::class, 'show']);
    Route::get('/riwayat-simpanan', [SetoranGabahController::class, 'riwayat']);
});

Route::middleware('api.role:petani,admin_desa,pengurus_lumbung,petugas')->group(function (): void {
    Route::get('/jenis-beras', [JenisBerasController::class, 'index']);
    Route::get('/jenis-beras/{id}', [JenisBerasController::class, 'show']);
});

Route::middleware('api.role:petani,pengurus_lumbung,petugas')->group(function (): void {
    Route::post('/setoran-gabah', [SetoranGabahController::class, 'store']);
    Route::put('/setoran-gabah/{id}', [SetoranGabahController::class, 'update']);
    Route::delete('/setoran-gabah/{id}', [SetoranGabahController::class, 'destroy']);

    Route::post('/penarikan-beras', [PenarikanBerasController::class, 'store']);
    Route::put('/penarikan-beras/{id}', [PenarikanBerasController::class, 'update']);
    Route::delete('/penarikan-beras/{id}', [PenarikanBerasController::class, 'destroy']);
});

Route::middleware('api.role:admin_desa')->group(function (): void {
    Route::post('/gudang', [GudangController::class, 'store']);
    Route::put('/gudang/{id}', [GudangController::class, 'update']);
    Route::delete('/gudang/{id}', [GudangController::class, 'destroy']);
});

Route::middleware('api.role:petugas,pengurus_lumbung')->group(function (): void {
    Route::post('/jenis-beras', [JenisBerasController::class, 'store']);
    Route::put('/jenis-beras/{id}', [JenisBerasController::class, 'update']);
    Route::delete('/jenis-beras/{id}', [JenisBerasController::class, 'destroy']);

    Route::post('/transaksi', [TransaksiBerasController::class, 'store']);
    Route::put('/transaksi/{id}', [TransaksiBerasController::class, 'update']);
    Route::delete('/transaksi/{id}', [TransaksiBerasController::class, 'destroy']);

    Route::post('/transaksi-beras', [TransaksiBerasController::class, 'store']);
    Route::put('/transaksi-beras/{id}', [TransaksiBerasController::class, 'update']);
    Route::delete('/transaksi-beras/{id}', [TransaksiBerasController::class, 'destroy']);
    Route::post('/setoran-gabah/{id}/proses', [SetoranGabahController::class, 'process']);
    Route::post('/penarikan-beras/{id}/proses', [PenarikanBerasController::class, 'process']);
});

Route::middleware('api.role:petugas,pengurus_lumbung,admin_desa,pimpinan')->group(function (): void {
    Route::put('/dusun/{id}/status', [RekapController::class, 'updateDusunStatus']);
});
