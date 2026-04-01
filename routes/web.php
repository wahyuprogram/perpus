<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () { return redirect('/login'); });

// Autentikasi
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Wajib Login
Route::middleware('auth')->group(function () {
    
    // Rute Umum & Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
    Route::get('/katalog/{buku}', [KatalogController::class, 'show'])->name('katalog.show');

    // Rute Pengguna
    Route::get('/koleksi', [KoleksiController::class, 'index'])->name('koleksi.index');
    Route::post('/koleksi', [KoleksiController::class, 'store'])->name('koleksi.store');
    Route::delete('/koleksi/{id}', [KoleksiController::class, 'destroy'])->name('koleksi.destroy');
    Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/riwayat-pinjam', [PeminjamanController::class, 'riwayat'])->name('peminjaman.user');
    Route::post('/batal-pinjam/{id}', [PeminjamanController::class, 'batal'])->name('peminjaman.batal');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

    // Rute Admin & Petugas
    Route::resource('kategori', KategoriController::class);
    Route::resource('buku', BukuController::class);
    Route::get('/kelola-peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/konfirmasi-pinjam/{id}', [PeminjamanController::class, 'konfirmasi'])->name('peminjaman.konfirmasi');
    Route::post('/kembali-pinjam/{id}', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    
    // Rute User (Tanpa closure middleware yang bikin error)
    Route::resource('user', UserController::class);
});