<?php

use App\Http\Controllers\Api\GudangController;
use App\Http\Controllers\Api\JenisBerasController;
use App\Http\Controllers\Api\RekapController;
use App\Http\Controllers\Api\TransaksiBerasController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.role')->group(function () {
    Route::get('/rekap', [RekapController::class, 'index']);
    Route::get('/gudang', [GudangController::class, 'index']);
    Route::get('/jenis-beras', [JenisBerasController::class, 'index']);
    Route::get('/transaksi', [TransaksiBerasController::class, 'index']);
});

Route::middleware('api.role:petugas')->group(function () {
    Route::post('/gudang', [GudangController::class, 'store']);
    Route::put('/gudang/{id}', [GudangController::class, 'update']);
    Route::delete('/gudang/{id}', [GudangController::class, 'destroy']);

    Route::post('/jenis-beras', [JenisBerasController::class, 'store']);
    Route::put('/jenis-beras/{id}', [JenisBerasController::class, 'update']);
    Route::delete('/jenis-beras/{id}', [JenisBerasController::class, 'destroy']);

    Route::post('/transaksi', [TransaksiBerasController::class, 'store']);
});
