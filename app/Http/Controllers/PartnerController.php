<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Partner;

class PartnerController extends Controller
{

    public function index()
    {
        // Ambil 3 produk untuk ditampilkan di halaman /partner (mirip seperti Home)
     $featuredProducts = Product::where('status', 'aktif')
                                   ->inRandomOrder()
                                   ->take(3)
                                   ->get();

        return view('home', compact('featuredProducts'));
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

    public function dashboard()
    {
        return view('partner.dashboard');
    }

    public function profile()
    {
        $user = Auth::user();
        // Ambil data bisnis dari tabel partner berdasarkan email user
        $partner = Partner::where('email', $user->email)->first();
        
        return view('partner.profile', compact('user', 'partner'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:120',
            'business_name' => 'required|string|max:150',
            'whatsapp_number' => 'required|string|max:20',
            'password' => 'nullable|min:8|confirmed', // Password opsional
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', //ini juga opsional buat fp partner
        ]);

        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika ada (opsional, agar tidak menumpuk di server)
            if ($user->avatar && file_exists(public_path('images/avatars/' . $user->avatar))) {
                unlink(public_path('images/avatars/' . $user->avatar));
            }

            // Simpan foto baru
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Pindahkan ke folder public/images/avatars
            $file->move(public_path('images/avatars'), $filename);

            // Simpan nama file ke database
            $user->avatar = $filename;
        }

        // Update tabel users (Nama & Password)
        $user->name = $request->name;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Update tabel partner (Data Bisnis)
        $partner = Partner::where('email', $user->email)->first();
        if ($partner) {
            $partner->nama_partner = $request->business_name;
            $partner->no_telepon = $request->whatsapp_number;
            $partner->save();
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}