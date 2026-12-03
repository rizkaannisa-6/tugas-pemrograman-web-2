<?php

use App\Http\Controllers\DokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemeriksaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
Route::post('/pasien/store', [PasienController::class, 'store'])->name('pasien.store');
Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->name('pasien.update');
Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])->name('pasien.destroy');

Route::resource('dokter', DokterController::class);
Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');


Route::resource('pemeriksaan', PemeriksaanController::class);