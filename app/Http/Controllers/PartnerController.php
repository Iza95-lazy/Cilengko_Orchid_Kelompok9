<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PartnerController extends Controller
{
    /**
     * Menampilkan halaman form checkout (pengiriman)
     */
    public function checkout()
    {
        // Mengarahkan ke file resources/views/partner/checkout.blade.php
        return view('partner.checkout');
    }

    /**
     * Menampilkan halaman instruksi pembayaran
     */
    public function payment()
    {
        // Mengarahkan ke file resources/views/partner/payment.blade.php
        return view('partner.payment');
    }
}