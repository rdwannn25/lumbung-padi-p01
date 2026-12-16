<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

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
});
