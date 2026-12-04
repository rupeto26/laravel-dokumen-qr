<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dokumen');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
    Route::get('/dokumen/baru', [DokumenController::class, 'create'])->name('dokumen.create');
    Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::get('/dokumen/{dokumen}', [DokumenController::class, 'show'])->name('dokumen.show');
    Route::get('/dokumen/{dokumen}/unduh', [DokumenController::class, 'unduh'])->name('dokumen.unduh');
    Route::post('/dokumen/{dokumen}/cabut', [DokumenController::class, 'cabut'])->name('dokumen.cabut');
});

// Publik: tujuan QR code dan pengecekan file.
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/cek-file', [VerifikasiController::class, 'formCekFile'])->name('verifikasi.form-file');
    Route::post('/cek-file', [VerifikasiController::class, 'cekFile'])->name('verifikasi.cek-file');
    Route::get('/v/{dokumen}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
});
