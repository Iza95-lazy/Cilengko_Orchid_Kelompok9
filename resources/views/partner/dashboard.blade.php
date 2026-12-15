@extends('layouts.partner')

@section('content')
<div class="container" style="padding: 80px 20px; text-align: center;">
    <h1 style="font-size: 40px; font-weight: 700;">Selamat Datang, {{ Auth::user()->name }}!</h1>
    <p style="color: #6B7280; font-size: 18px; margin-top: 10px;">Ini adalah halaman utama Partner Cilengko Orchid.</p>
    
    <div style="margin-top: 40px; display: flex; justify-content: center; gap: 20px;">
        <a href="{{ url('/partner-product') }}" class="btn-primary" style="padding: 16px 32px; border-radius: 50px; background: #83C442; color: white; text-decoration: none;">Mulai Belanja</a>
        <a href="{{ route('partner.orders') }}" class="btn-primary" style="padding: 16px 32px; border-radius: 50px; background: #4B5563; color: white; text-decoration: none;">Cek Pesanan</a>
        <a href="{{ route('partner.profile') }}" class="btn-primary" style="padding: 16px 32px; border-radius: 50px; background: #1E1E1E; color: white; text-decoration: none;">Edit Profil</a>
    </div>
</div>
@endsection