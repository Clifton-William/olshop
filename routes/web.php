<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;

// Halaman publik
Route::get('/', function () {
    return redirect('/produk');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/kontak', function () {
    return view('kontak');
});

// Halaman produk (umum: bisa dilihat semua, keranjang hanya oleh user)
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

// Tambah ke keranjang (hanya user login)
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{id}', [CartController::class, 'add']);

    Route::get('/cart/checkout', [CartController::class, 'checkoutForm']);
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    Route::get('/riwayat', [OrderController::class, 'riwayat']);
});

// Area Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Produk - hanya admin yang bisa create/update/delete
    Route::get('/produk/tambah', [ProdukController::class, 'create']);
    Route::post('/produk/store', [ProdukController::class, 'store']);
    Route::get('/produk/edit/{id}', [ProdukController::class, 'edit']);
    Route::post('/produk/update/{id}', [ProdukController::class, 'update']);
    Route::get('/produk/hapus/{id}', [ProdukController::class, 'destroy']);

    // Pesanan
    Route::get('/pesanan', [OrderController::class, 'adminIndex'])->name('admin.pesanan');
    Route::patch('/pesanan/{order}', [OrderController::class, 'updateStatus'])->name('pesanan.update');
});

// Autentikasi
Auth::routes();

// Default route setelah login
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
