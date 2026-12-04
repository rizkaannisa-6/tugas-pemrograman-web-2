<?php

use App\Http\Controllers\DokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemeriksaanController;
use Illuminate\Support\Facades\Route;

// Halaman Pasien
Route::get('/', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
Route::post('/pasien/store', [PasienController::class, 'store'])->name('pasien.store');
Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->name('pasien.update');
Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])->name('pasien.destroy');
Route::get('/pasien/{pasien}', [PasienController::class, 'show'])->name('pasien.show');


Route::resource('pasien', PasienController::class)->except(['index']);

// Halaman Dokter
Route::resource('dokter', DokterController::class);

Route::get('/', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
Route::get('/dokter/create', [DokterController::class, 'create'])->name('dokter.create');
Route::post('/dokter/store', [DokterController::class, 'store'])->name('dokter.store');
Route::get('/dokter/{dokter}/edit', [DokterController::class, 'edit'])->name('dokter.edit');
Route::put('/dokter/{dokter}', [DokterController::class, 'update'])->name('dokter.update');
Route::delete('/dokter/{dokter}', [DokterController::class, 'destroy'])->name('dokter.destroy');
Route::get('/dokter/{dokter}', [DokterController::class, 'show'])->name('dokter.show');

// Halaman Pemeriksaan
Route::resource('pemeriksaan', PemeriksaanController::class);

Route::get('/', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/pemeriksaan', [PemeriksaanController::class, 'index'])->name('pemeriksaan.index');
Route::get('/pemeriksaan/create', [PemeriksaanController::class, 'create'])->name('pemeriksaan.create');
Route::post('/pemeriksaan/store', [PemeriksaanController::class, 'store'])->name('pemeriksaan.store');
Route::get('/pemeriksaan/{pemeriksaan}/edit', [PemeriksaanController::class, 'edit'])->name('pemeriksaan.edit');
Route::put('/pemeriksaan/{pemeriksaan}', [PemeriksaanController::class, 'update'])->name('pemeriksaan.update');
Route::delete('/pemeriksaan/{pemeriksaan}', [PemeriksaanController::class, 'destroy'])->name('pemeriksaan.destroy');
Route::get('/pemeriksaan/{pemeriksaan}', [PemeriksaanController::class, 'show'])->name('pemeriksaan.show');


