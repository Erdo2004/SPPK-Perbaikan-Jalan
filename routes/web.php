<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;


// Halaman utama diarahkan ke dashboard
Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Kalau mau ada prefix "admin"
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

// route kelola laporan (nama route sesuai yang dipakai di Blade)
Route::get('/kelolaLaporan', [AdminController::class, 'kelolaLaporan'])->name('admin.kelolaLaporan');

Route::get('/prioritas-jalan', [AdminController::class, 'prioritasJalan'])->name('admin.prioritasJalan');


Route::get('/analisis', [AdminController::class, 'analisis'])->name('admin.analisis');


