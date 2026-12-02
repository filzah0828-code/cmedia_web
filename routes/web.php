<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RegistrationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CartController;

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::delete('/keranjang/hapus/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

Route::post('/admin/profile/avatar', [\App\Http\Controllers\Admin\ProfileController::class, 'updateAvatar'])->name('admin.profile.avatar');

// Jalankan sekali saat deploy di cPanel, lalu hapus/komentari baris ini!
Route::get('/buat-symlink', function () {
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    return 'Symlink storage berhasil dibuat!';
});

// Katalog Publik
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

// Auth (Login & Register Pelanggan)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Khusus Pelanggan (Harus Login sebagai Pelanggan)
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::post('/daftar', [CatalogController::class, 'register'])->name('catalog.register');
    Route::get('/riwayat-pesanan', [CatalogController::class, 'history'])->name('catalog.history');
});

// Panel Admin & Karyawan
Route::middleware(['auth', 'role:admin,karyawan'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('registrations', RegistrationController::class)->only(['index', 'update', 'destroy']);

    // Khusus Admin Saja (Kelola Master Data & Akun)
    Route::middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);
        Route::resource('regions', RegionController::class)->except(['create', 'show', 'edit']);
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
    });
});
