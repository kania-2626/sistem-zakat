<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PimpinanDashboardController;
use App\Http\Controllers\MarketingDashboardController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\ValidasiController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\NotificationController;

// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login',    [AuthController::class, 'login'])->name('login');
Route::post('/login',   [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard/pimpinan',  [PimpinanDashboardController::class, 'index'])->name('dashboard.pimpinan')->middleware('role:pimpinan');
    Route::get('/dashboard/marketing', [MarketingDashboardController::class, 'index'])->name('dashboard.marketing');

    // Target (pimpinan only)
    Route::post('/target/set', [PimpinanDashboardController::class, 'setTarget'])->name('target.set')->middleware('role:pimpinan');

    // Donasi
    Route::get('/donasi/input',          [DonasiController::class, 'create'])->name('donasi.create');
    Route::post('/donasi/store',         [DonasiController::class, 'store'])->name('donasi.store');
    Route::get('/donasi/riwayat',        [DonasiController::class, 'riwayat'])->name('donasi.riwayat');
    Route::get('/donasi/detail/{id}',    [DonasiController::class, 'detail'])->name('donasi.detail');
    Route::get('/donasi/autocomplete',   [DonasiController::class, 'autocomplete'])->name('donasi.autocomplete');
    Route::get('/donasi/edit/{id}',      [DonasiController::class, 'edit'])->name('donasi.edit');
    Route::put('/donasi/update/{id}',    [DonasiController::class, 'update'])->name('donasi.update');
    Route::delete('/donasi/delete/{id}', [DonasiController::class, 'destroy'])->name('donasi.destroy');

    // Validasi (pimpinan only)
    Route::get('/validasi',              [ValidasiController::class, 'index'])->name('pimpinan.validasi.index')->middleware('role:pimpinan');
    Route::post('/validasi/{id}/proses', [ValidasiController::class, 'proses'])->name('pimpinan.validasi.proses')->middleware('role:pimpinan');

    // Donatur
    Route::get('/donatur',       [DonaturController::class, 'index'])->name('donatur.index');
    Route::get('/donatur/{id}',  [DonaturController::class, 'show'])->name('donatur.show');

    // Notifikasi
    Route::get('/notifikasi/baca/{id}', [NotificationController::class, 'baca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
// Route untuk hapus satu per satu
    Route::delete('/notifikasi/hapus/{id}', [NotificationController::class, 'destroy'])->name('notifikasi.hapus');

// Route untuk hapus semua yang sudah dibaca
    Route::delete('/notifikasi/hapus-semua', [NotificationController::class, 'hapusDibaca'])->name('notifikasi.hapus-semua');
});
