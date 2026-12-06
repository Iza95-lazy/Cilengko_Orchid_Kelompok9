<?php

use App\Http\Controllers\PartnerCartController;
use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/Mypartner', 'partner.index');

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

// route untuk halaman keranjang
Route::middleware(['auth', 'role:partner'])->group(function () {
    Route::get('/keranjang', [PartnerCartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [PartnerCartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{product}', [PartnerCartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{product}', [PartnerCartController::class, 'destroy'])->name('cart.destroy');
});
