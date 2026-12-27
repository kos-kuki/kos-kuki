<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PembayaranPemesananController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Calon penghuni
Route::middleware(['auth', 'role:calon_penghuni'])->group(function () {
    Route::get('/ajukan-pemesanan', [PemesananController::class, 'create'])
        ->name('pemesanan.create');

    Route::post('/ajukan-pemesanan', [PemesananController::class, 'store'])
        ->name('pemesanan.store');

    Route::get('/pemesanan/{pemesanan}/pembayaran', [PembayaranPemesananController::class, 'create'])
        ->name('pemesanan.pembayaran.create');

    Route::post('/pemesanan/{pemesanan}/pembayaran', [PembayaranPemesananController::class, 'store'])
        ->name('pemesanan.pembayaran.store');
});

// Pemilik dan penjaga
Route::middleware(['auth', 'role:pemilik,penjaga'])->group(function () {
    Route::resource('pemesanan', PemesananController::class)
        ->except(['show', 'create', 'store']);

    Route::get('/pembayaran', [PembayaranController::class, 'index'])
        ->name('pembayaran.index');

    Route::get('/pembayaran-pemesanan', [PembayaranPemesananController::class, 'index'])
        ->name('pembayaran-pemesanan.index');

    Route::resource('tagihan', TagihanController::class)
        ->only(['index', 'create', 'store']);

    Route::resource('kamar', KamarController::class)
        ->except(['show']);

    Route::resource('penghuni', PenghuniController::class)
        ->except(['show']);
});

// Khusus pemilik
Route::middleware(['auth', 'owner'])->group(function () {
    Route::resource('user', UserController::class)
        ->except(['show']);

    Route::post('/pembayaran-pemesanan/{pembayaranPemesanan}/konfirmasi', [PembayaranPemesananController::class, 'confirm'])
        ->name('pembayaran-pemesanan.confirm');

    Route::post('/pembayaran-pemesanan/{pembayaranPemesanan}/tolak', [PembayaranPemesananController::class, 'reject'])
        ->name('pembayaran-pemesanan.reject');
});

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
