<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function showLogin()
    {
        return view('partner-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials)) {
            return redirect()->intended('/partner/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function checkout()
    {
        // Pastikan kamu sudah punya file resources/views/partner/checkout.blade.php
        return view('partner.checkout');
    }

    // TAMBAHKAN FUNGSI INI JUGA (Untuk halaman pembayaran nanti)
    public function payment()
    {
        // Pastikan kamu sudah punya file resources/views/partner/payment.blade.php
        return view('partner.payment');
    }
}