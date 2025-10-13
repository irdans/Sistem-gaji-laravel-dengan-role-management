<?php

use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
     return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('jabatan', JabatanController::class)->middleware('auth');
Route::resource('karyawan', KaryawanController::class)->middleware('auth');
Route::resource('rating', RatingController::class)->middleware('auth');
Route::get('/gaji/cetak/{id}', [App\Http\Controllers\GajiController::class, 'cetak'])->name('gaji.cetak');
Route::resource('gaji', App\Http\Controllers\GajiController::class);
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');
Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

