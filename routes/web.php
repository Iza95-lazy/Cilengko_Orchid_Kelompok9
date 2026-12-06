<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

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