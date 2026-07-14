<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('guest');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

// Protected
Route::middleware('auth')->group(function () {

    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users — Admin only
    Route::middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Anggota
    Route::resource('anggota', AnggotaController::class)->except(['show']);

    // Buku
    Route::resource('buku', BukuController::class)->except(['show']);
    Route::post('/buku/{buku}/pinjam', [BukuController::class, 'pinjam'])->name('buku.pinjam');
    Route::post('/buku/{buku}/kembali', [BukuController::class, 'kembali'])->name('buku.kembali');

    // Laporan
    Route::get('/laporan/kartu', [LaporanController::class, 'kartu'])->name('laporan.kartu');
    Route::get('/laporan/rekap', [LaporanController::class, 'rekap'])->name('laporan.rekap');
});
