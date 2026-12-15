<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/gudang', function () {
        abort_if(auth()->user()->role !== 'petugas', 403, 'Hanya Petugas yang dapat mengakses halaman ini.');
        return view('gudang.index');
    })->name('gudang.index');

    Route::get('/jenis-beras', function () {
        abort_if(auth()->user()->role !== 'petugas', 403, 'Hanya Petugas yang dapat mengakses halaman ini.');
        return view('jenis_beras.index');
    })->name('jenis_beras.index');

    Route::get('/transaksi', function () {
        abort_if(auth()->user()->role !== 'petugas', 403, 'Hanya Petugas yang dapat mengakses halaman ini.');
        return view('transaksi.index');
    })->name('transaksi.index');
});
