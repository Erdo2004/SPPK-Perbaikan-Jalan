<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HasilPerhitunganController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KelolaLaporanController;
use App\Http\Controllers\PrioritasController;
use App\Http\Controllers\KelolaJalanController;
use App\Models\User;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Form input email
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

// Kirim email reset
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

// Form reset password
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

// Simpan password baru
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');
/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT
|--------------------------------------------------------------------------
*/

// Auth::routes(['reset' => true]);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
// Route untuk halaman info publik
Route::get('/', [UserController::class, 'index'])->name('home');
Route::get('/info', [UserController::class, 'index'])->name('info');
// Route untuk dashboard
Route::get('/dashboard', [UserController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');
// Route untuk buat laporan (form)
Route::get('/buatLaporan', [UserController::class, 'createLaporan'])->name('lapor.create');
// Route untuk simpan laporan (POST)
Route::post('/buatLaporan', [UserController::class, 'storeLaporan'])->name('lapor.store');
// Optional: route untuk melihat daftar laporan
Route::get('/laporans', [UserController::class, 'index'])->name('lapor.index');
// Route untuk melihat detail laporan
Route::get('/laporan/{id}', [UserController::class, 'show'])->name('lapor.show');
// Route untuk menghapus laporan
Route::delete('/laporan/{id}', [UserController::class, 'destroy'])->name('lapor.destroy');
// Di bagian USER routes, tambahkan ini:
Route::get('/laporan-saya', [UserController::class, 'myReports'])->name('laporan.saya');
// ===== ROUTES UNTUK LAPORAN SAYA =====
// Route untuk halaman laporan saya (Kepala Desa)
Route::get('/laporan-saya', [UserController::class, 'laporanSaya'])->name('laporan.saya');
Route::get('/laporan/{id}/edit', [UserController::class, 'editLaporan'])->name('laporan.edit');
Route::put('/laporan/{id}', [UserController::class, 'updateLaporan'])->name('laporan.update');
Route::get('/laporan/{id}', [UserController::class, 'show'])->name('laporan.show'); // Untuk detail
Route::get('/laporan/detail/{id}', [LaporanController::class, 'detail'])->name('laporan.detail');
Route::delete('/laporan/{id}', [UserController::class, 'destroy'])->name('lapor.destroy'); // Untuk hapus
Route::put('/laporan/{id}', [UserController::class, 'updateLaporan'])->name('laporan.update');
//Halaman buatn Laporan

// Route untuk Kepala Desa
Route::prefix('kepala-desa')->name('KepalaDesa.')->middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    
    // Profil
    Route::get('/profil', [UserController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [UserController::class, 'updateProfil'])->name('profil.update');
    
    // Laporan
    Route::get('/laporan/buat', [UserController::class, 'buatLaporan'])->name('laporan.buat');
    Route::post('/laporan/store', [UserController::class, 'storeLaporan'])->name('laporan.store');
    Route::get('/laporan/daftar', [UserController::class, 'daftarLaporan'])->name('laporan.daftar');
    Route::get('/laporan/detail/{id}', [UserController::class, 'detailLaporan'])->name('laporan.detail');
    Route::get('/laporan/edit/{id}', [UserController::class, 'editLaporan'])->name('laporan.edit');
    Route::post('/laporan/update/{id}', [UserController::class, 'updateLaporan'])->name('laporan.update');
    Route::delete('/laporan/hapus/{id}', [UserController::class, 'hapusLaporan'])->name('laporan.hapus');
    Route::get('/laporan/download/{id}', [UserController::class, 'downloadBukti'])->name('laporan.download');
  

});

// Redirect root ke login atau dashboard
Route::get('/', function () {
    return redirect()->route('login');
});
/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/


Route::prefix('admin')->group(function () {
     Route::get('/kelolaKriteria', [KriteriaController::class, 'kelolaKriteria'])->name('admin.kelolaKriteria');

    // Kriteria
    Route::post('/kriteria/store', [KriteriaController::class, 'storeKriteria'])->name('admin.kriteria.store');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'updateKriteria'])->name('admin.kriteria.update');
    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroyKriteria'])->name('admin.kriteria.delete');

    // SubKriteria Perkerasan
    Route::post('/subkriteria-perkerasan/store', [KriteriaController::class, 'storeSubPerkerasan'])->name('admin.subkriteria_perkerasan.store');
    Route::put('/subkriteria-perkerasan/{id}', [KriteriaController::class, 'updateSubPerkerasan'])->name('admin.subkriteria_perkerasan.update');
    Route::delete('/subkriteria-perkerasan/{id}', [KriteriaController::class, 'destroySubPerkerasan'])->name('admin.subkriteria_perkerasan.delete');

    // SubKriteria Kondisi
    Route::post('/subkriteria-kondisi/store', [KriteriaController::class, 'storeSubKondisi'])->name('admin.subkriteria_kondisi.store');
    Route::put('/subkriteria-kondisi/{id}', [KriteriaController::class, 'updateSubKondisi'])->name('admin.subkriteria_kondisi.update');
    Route::delete('/subkriteria-kondisi/{id}', [KriteriaController::class, 'destroySubKondisi'])->name('admin.subkriteria_kondisi.delete');
    


    /////////// Kelola Jalan
    Route::get('/kelolaJalan', [KelolaJalanController::class, 'kelolaJalan'])->name('admin.kelolaJalan');
    Route::post('/jalan/tambah',[KelolaJalanController::class, 'tambahJalan'])->name('admin.jalan.tambah');
    Route::put('/jalan/update/{id}', [KelolaJalanController::class, 'updateJalan'])->name('admin.jalan.update');
    Route::delete('/jalan/hapus/{id}', [KelolaJalanController::class, 'hapusJalan'])->name('admin.jalan.hapus');
    Route::get('/jalan/get/{id}', [KelolaJalanController::class, 'getDetailJalan'])->name('admin.jalan.get');
    Route::get('/jalan/detail/{id}', [KelolaJalanController::class, 'getDetailJalan'])->name('admin.getDetailJalan');
    Route::get('/prioritas-jalan', [PrioritasController::class, 'prioritasJalan'])->name('admin.prioritasJalan');
    // web.php
    Route::get('/admin/jalan/get/{id}', [KelolaJalanController::class, 'getData'])->name('admin.jalan.get');
    });
   
    // Route untuk mendapatkan data pengguna via AJAX
  

    ///////// Kelola Pengguna
    

    
Route::middleware(['auth'])->group(function () {
    // Halaman utama
    Route::get('/admin/kelolaPengguna', [PenggunaController::class, 'kelolaPengguna'])->name('admin.kelolaPengguna');
    
    // CRUD Pengguna
    Route::post('/pengguna/tambah', [PenggunaController::class, 'tambahPengguna'])->name('admin.pengguna.tambah');
    Route::get('/pengguna/{id}', [PenggunaController::class, 'getPengguna'])->name('pengguna.get');
    Route::put('/pengguna/update/{id}', [PenggunaController::class, 'updatePengguna'])->name('pengguna.update');
    Route::delete('/pengguna/hapus/{id}', [PenggunaController::class, 'hapusPengguna'])->name('pengguna.hapus');
});

Route::middleware(['auth'])->group(function () {
    // Route Kelola Laporan
    Route::get('/admin/kelolaLaporan', [kelolaLaporanController::class, 'kelolaLaporan'])->name('admin.kelolaLaporan');
    Route::get('/laporan/{id}', [kelolaLaporanController::class, 'show'])->name('laporan.show');
    Route::put('/laporan/update/{id}', [kelolaLaporanController::class, 'update'])->name('laporan.update');
    Route::delete('/laporan/hapus/{id}', [kelolaLaporanController::class, 'destroy'])->name('laporan.hapus');
    Route::get('/export-laporan-aman', [App\Http\Controllers\KelolaLaporanController::class, 'export'])->name('laporan.export.aman');


    //Prioritas Jalan
    Route::get('/prioritas-jalan', [PrioritasController::class, 'prioritasJalan'])->name('admin.prioritasJalan');
    Route::get('/vikor/hitung', [PrioritasController::class, 'hitung'])->name('vikor.hitung');
    Route::get('/vikor/hasil', [PrioritasController::class, 'hasil'])->name('vikor.hasil');
    Route::get('/prioritas-jalan/filter', [PrioritasJalanController::class, 'filter'])->name('prioritas-jalan.filter');

    //Hasil Perhitungan SPK
    //Route::get('/hasilPerhitungan', [HasilPerhitunganController::class, 'hasilPerhitungan'])->name('admin.HasilPerhitungan');
    Route::post('/hitung-vikor', [PrioritasController::class, 'hitungVikor'])->name('admin.hitungVikor');
    Route::get('/hasil-perhitungan', [PrioritasController::class, 'hasilPerhitungan'])->name('admin.hasilPerhitungan');
    Route::get('/hasil-perhitungan', [PrioritasController::class, 'hasilPerhitungan'])->name('admin.HasilPerhitungan');
    Route::post('/hitung-vikor', [PrioritasController::class, 'hitungVikor'])->name('admin.hitungVikor');
    Route::get('/hasil-pdf', [PrioritasController::class, 'hasilPdf'])->name('admin.hasil-pdf');
    
    //rOUTE PENGGUNA ONLINE
     Route::middleware(['auth', 'user.activity'])
    ->get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

});




   