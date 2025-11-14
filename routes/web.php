<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

// ========================================
// 🔓 SIMPLE ROUTES - Logic ada di Controller
// ========================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Karyawan
    Route::resource('karyawan', KaryawanController::class);
    
    // Jabatan
    Route::resource('jabatan', JabatanController::class);
    
    // Rating
    Route::resource('rating', RatingController::class);
    
    // Gaji
    Route::resource('gaji', GajiController::class);
    Route::get('/gaji/cetak/{id}', [GajiController::class, 'cetak'])->name('gaji.cetak');
    Route::post('/gaji/{id}/serahkan', [GajiController::class, 'serahkan'])->name('gaji.serahkan');
    
     // 👇 ROUTE BARU: Daftar Gaji (untuk Manager & Karyawan - Lihat gaji sendiri)
    Route::get('/daftar-gaji', [GajiController::class, 'daftarGaji'])->name('daftar-gaji.index');
    Route::get('/daftar-gaji/cetak/{id}', [GajiController::class, 'cetak'])->name('daftar-gaji.cetak');
    
    // User Management
    Route::resource('users', UserController::class);
});