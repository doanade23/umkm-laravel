<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StrukController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// ===== Auth =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth.umkm')
    ->name('logout');

// ===== Semua user yang sudah login =====
Route::middleware('auth.umkm')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produk (kasir: read-only, pembatasan di controller)
    Route::resource('produk', ProdukController::class)
        ->parameters(['produk' => 'produk'])
        ->except(['show']);

    // Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

    // Struk cetak (kasir hanya miliknya sendiri, dicek di controller)
    Route::get('/struk/{transaksi}', [StrukController::class, 'show'])->name('struk.show');

    // Laporan (kasir: milik sendiri | admin: semua, logika di controller)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Profil (semua role)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // ===== Khusus Admin =====
    Route::middleware('auth.admin')->group(function () {
        Route::resource('kasir', KasirController::class)
            ->parameters(['kasir' => 'kasir'])
            ->except(['show']);
    });
});
