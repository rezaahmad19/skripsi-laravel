<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // 1. Dashboard (Gambar 3.9)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Kelola Pelanggan & Kendaraan (Use Case 2)
    Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
    Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
    Route::put('/kendaraan/{id}', [KendaraanController::class, 'update'])->name('kendaraan.update');
    Route::delete('/kendaraan/{id}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');

    // 3. Input Riwayat Servis & Prediksi (Gambar 3.10, 3.11, 3.12)
    Route::get('/servis/input', [ServisController::class, 'create'])->name('servis.create');
    Route::post('/servis/input', [ServisController::class, 'store'])->name('servis.store');
    Route::get('/prediksi', [ServisController::class, 'formPrediksi'])->name('prediksi.form');
    Route::post('/prediksi', [ServisController::class, 'hitungPrediksi'])->name('prediksi.hitung');
    Route::get('/prediksi/{id}/detail', [ServisController::class, 'detailPrediksi'])->name('prediksi.detail');

    // 4. Laporan (Use Case 6)
    Route::get('/laporan', [ServisController::class, 'laporan'])->name('laporan.index');

    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
