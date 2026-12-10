<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PartnerCartController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Home)
Route::get('/', [HomeController::class, 'index']);

// Halaman Partner Login
Route::get('/partner-login', function () {
    return view('partner-login');
});

Route::get('/partner-register', function () {
    return view('partner-register');
});

Route::get('/partner-product', function () {
    return view('partner-product');
});

// Halaman Partner (Landing Page Partner)
Route::view('/partner', 'partner.index');

// Halaman Keranjang Belanja
Route::get('/partner/cart', function () {
    return view('cart.index');
});

// Halaman Checkout (Form Pengiriman)
Route::get('/partner/checkout', function () {
    return view('partner.checkout');
});

// Halaman Pembayaran (Payment Pending)
Route::get('/payment', function () {
    return view('partner.payment');
});

// Halaman Admin Dashboard
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::redirect('/admin/dashboard', '/admin');

// route untuk halaman keranjang
Route::middleware(['auth', 'role:partner'])->group(function () {
    Route::get('/keranjang', [PartnerCartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [PartnerCartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{product}', [PartnerCartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{product}', [PartnerCartController::class, 'destroy'])->name('cart.destroy');
});

// Halaman About
Route::view('/about', 'about');

// Halaman Catalog
Route::view('/catalog', 'catalog');

// Halaman Detail Catalog
Route::view('/catalog/detail', 'catalog-detail');

// Halaman Contact
Route::view('/contact', 'contact');