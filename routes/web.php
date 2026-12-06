<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/home', [HomeController::class, 'index']);

Route::get('/index', function () {
    return view('welcome');
});

Route::view('/Mypartner', 'partner.index');