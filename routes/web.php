<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporanDesaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/gudang', function () {
        abort_unless(in_array(auth()->user()->role, ['pengurus_lumbung', 'petugas']), 403);

        return view('gudang.index');
    })->name('gudang.index');

    Route::get('/jenis-beras', function () {
        abort_unless(in_array(auth()->user()->role, ['pengurus_lumbung', 'petugas']), 403);

        return view('jenis_beras.index');
    })->name('jenis_beras.index');

    Route::get('/transaksi', function () {
        abort_unless(in_array(auth()->user()->role, ['pengurus_lumbung', 'petugas']), 403);

        return view('transaksi.index');
    })->name('transaksi.index');

    Route::get('/laporan/desa', [LaporanDesaController::class, 'index'])->name('laporan.desa');

    Route::post('/demo/switch-role', [AuthController::class, 'switchDemoRole'])->name('demo.switch_role');
});
