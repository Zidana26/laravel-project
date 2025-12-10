<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KandidatController;
// Alias untuk semua DashboardController
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PemilihController;
use App\Http\Controllers\Admin\HasilController;
use App\Http\Controllers\Panitia\DashboardController as PanitiaDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\PanitiaController;
use App\Http\Controllers\Admin\PengaturanController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// RUTE PUBLIK (Bisa diakses siapa saja tanpa login)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/daftar-kandidat', [KandidatController::class, 'index'])->name('kandidat.index');


// RUTE UNTUK SEMUA USER YANG SUDAH LOGIN
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rute default user & aksi vote
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/vote/{kandidat}', [UserDashboardController::class, 'vote'])->name('vote');

    // Rute untuk profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk redirect setelah login
    Route::get('/redirect', function () {
        $role = auth()->user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'panitia') {
            return redirect()->route('panitia.dashboard');
        } else {
            return redirect('/dashboard');
        }
    })->name('redirect');

});


// RUTE KHUSUS ADMIN
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // ... (rute admin lainnya seperti pemilih, panitia, hasil suara) ...
    Route::get('/pemilih', [PemilihController::class, 'index'])->name('pemilih.index');
    Route::get('/panitia', [PanitiaController::class, 'index'])->name('panitia.index');
    Route::get('/hasil-suara', [HasilController::class, 'index'])->name('hasil.index');
    // Di dalam grup route admin
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');


    // --- LENGKAPI SEMUA RUTE KANDIDAT DI SINI ---
    Route::get('/kandidat', [KandidatController::class, 'index'])->name('kandidat.index');
    Route::get('/kandidat/tambah', [KandidatController::class, 'create'])->name('kandidat.create');
    Route::post('/kandidat', [KandidatController::class, 'store'])->name('kandidat.store');
    Route::delete('/kandidat/{kandidat}', [KandidatController::class, 'destroy'])->name('kandidat.destroy');

    // Rute untuk mencetak laporan hasil suara
    Route::get('/hasil-suara/cetak', [\App\Http\Controllers\Admin\HasilController::class, 'cetakPdf'])->name('admin.hasil.cetak');
    Route::get('/hasil-suara/cetak', [\App\Http\Controllers\Admin\HasilController::class, 'cetakPdf'])->name('hasil.cetak');
});


// RUTE KHUSUS PANITIA
Route::middleware(['auth', 'verified'])->prefix('panitia')->name('panitia.')->group(function () {
    Route::get('/dashboard', [PanitiaDashboardController::class, 'index'])->name('dashboard');
    Route::post('/validasi/{user}', [PanitiaDashboardController::class, 'validasi'])->name('validasi');
    Route::delete('/hapus/{user}', [PanitiaDashboardController::class, 'hapus'])->name('hapus');
});


// Rute Autentikasi Bawaan Laravel Breeze
require __DIR__.'/auth.php';