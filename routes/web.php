<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SewaController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Pelanggan\PelangganController;
use App\Http\Controllers\Pelanggan\SewaController as PelangganSewaController;
use App\Http\Controllers\Pelanggan\PembayaranController as PelangganPembayaranController;
use App\Http\Controllers\Admin\LaporanController;
// ===============================
// HALAMAN UTAMA
// ===============================

Route::get('/', function () {
    return view('pelanggan.home');
});

// ===============================
// AUTENTIKASI PELANGGAN
// ===============================

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::get('/login', [AuthController::class, 'showLoginPelanggan'])
    ->name('login');

Route::post('/login', [AuthController::class, 'loginPelanggan'])
    ->name('login.process');

// ===============================
// AUTENTIKASI ADMIN
// ===============================

Route::get('/admin/login', [AuthController::class, 'showLoginAdmin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'loginAdmin'])
    ->name('admin.login.process');

// ===============================
// LOGOUT
// ===============================

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ===============================
// HALAMAN ADMIN
// ===============================

Route::middleware('admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');
    // CRUD Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])
    ->name('admin.kategori.index');

    Route::get('/kategori/create', [KategoriController::class, 'create'])
    ->name('admin.kategori.create');

    Route::post('/kategori', [KategoriController::class, 'store'])
    ->name('admin.kategori.store');

    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])
    ->name('admin.kategori.edit');

    Route::put('/kategori/{id}', [KategoriController::class, 'update'])
    ->name('admin.kategori.update');

    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])
    ->name('admin.kategori.destroy');

    // CRUD Data Barang
    Route::get('/barang', [BarangController::class, 'index'])
    ->name('admin.barang.index');

    Route::get('/barang/create', [BarangController::class, 'create'])
    ->name('admin.barang.create');

    Route::post('/barang', [BarangController::class, 'store'])
    ->name('admin.barang.store');

    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])
    ->name('admin.barang.edit');

    Route::put('/barang/{id}', [BarangController::class, 'update'])
    ->name('admin.barang.update');

    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])
    ->name('admin.barang.destroy');

    Route::get('/sewa', [SewaController::class, 'index'])
    ->name('admin.sewa.index');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])
    ->name('admin.pembayaran.index');

    Route::put('/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verifikasi'])
    ->name('admin.pembayaran.verifikasi');

    Route::get('/pengembalian', [PengembalianController::class, 'index'])
    ->name('admin.pengembalian.index');

    Route::post('/pengembalian', [PengembalianController::class, 'store'])
    ->name('admin.pengembalian.store');

    // Laporan Penyewaan
    Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('admin.laporan.index');

});

// ===============================
// HALAMAN PELANGGAN
// ===============================

Route::middleware('pelanggan')->prefix('pelanggan')->group(function () {

    Route::get('/dashboard', function () {
        return view('pelanggan.dashboard');
    })->name('pelanggan.dashboard');

    // Profil pelanggan
    Route::get('/profil', [PelangganController::class, 'profil'])
    ->name('pelanggan.profil');

    Route::put('/profil', [PelangganController::class, 'updateProfil'])
    ->name('pelanggan.profil.update');

    Route::get('/katalog', [PelangganController::class, 'katalog'])
    ->name('pelanggan.katalog');

    Route::get('/barang/{id}', [PelangganController::class, 'detail'])
    ->name('pelanggan.detail');

    // Form penyewaan
    Route::get('/barang/{id}/sewa', [PelangganSewaController::class, 'create'])
    ->name('pelanggan.sewa.create');

// Proses penyimpanan penyewaan
    Route::post('/barang/{id}/sewa', [PelangganSewaController::class, 'store'])
    ->name('pelanggan.sewa.store');

    // Pembayaran pelanggan
    Route::get('/pesanan', [PelangganPembayaranController::class, 'index'])
    ->name('pelanggan.pesanan');

    Route::post('/pesanan/{id}/pembayaran', [PelangganPembayaranController::class, 'store'])
    ->name('pelanggan.pembayaran.store');

});
