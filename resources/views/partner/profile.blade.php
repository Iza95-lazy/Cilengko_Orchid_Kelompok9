@extends('layouts.partner')

@section('content')
    <div class="container" style="margin: 80px auto; padding: 50px; max-width: 1000px; width: 90%; background: #ffffff; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); min-height: 60vh; display: flex; flex-direction: column; justify-content: center;">
        <h2 style="font-size: 32px; margin-bottom: 32px;">Profil Partner</h2>
        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 16px; border-radius: 12px; margin-bottom: 24px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('partner.profile.update') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 20px;">
            @csrf
            @method('PUT')

            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
                <!-- nampilin foto profil saat ini -->
                @if($user->avatar)
                    <img src="{{ asset('images/avatars/' . $user->avatar) }}" alt="Avatar"
                        style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                @else
                    <!-- Placeholder jika belum ada foto -->
                    <div
                        style="width: 80px; height: 80px; border-radius: 50%; background: #83C442; color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: bold;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif

                <div>
                    <label style="font-weight: 600; display: block; margin-bottom: 8px;">Ubah Foto Profil (Opsional)</label>
                    <input type="file" name="avatar"
                        style="padding: 8px; border-radius: 8px; border: 1px solid #ccc; background: #fff;">
                </div>
            </div>

            <div>
                <label style="font-weight: 600;">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $user->name }}" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-top: 8px;">
            </div>

            <div>
                <label style="font-weight: 600;">Nama Bisnis</label>
                <input type="text" name="business_name" value="{{ $partner->nama_partner ?? '' }}" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-top: 8px;">
            </div>

            <div>
                <label style="font-weight: 600;">Nomor WhatsApp</label>
                <input type="text" name="whatsapp_number" value="{{ $partner->no_telepon ?? '' }}" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-top: 8px;">
            </div>

            <hr style="margin: 20px 0; border: none; border-top: 1px solid #eee;">

            <div>
                <label style="font-weight: 600;">Ganti Password (Opsional)</label>
                <input type="password" name="password" placeholder="Biarkan kosong jika tidak ingin ganti" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-top: 8px;">
            </div>

            <div>
                <label style="font-weight: 600;">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password baru" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; margin-top: 8px;">
            </div>

            <button type="submit" style="background: #83C442; color: white; padding: 16px; border-radius: 12px; font-weight: bold; border: none; cursor: pointer; margin-top: 10px;">Simpan Perubahan</button>

            <div style="text-align: center; margin-top: 16px;">
                <a href="{{ route('partner.dashboard') }}"
                    style="color: #6B7280; font-size: 15px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-weight: 500; transition: color 0.3s;"
                    onmouseover="this.style.color='#1E1E1E'" onmouseout="this.style.color='#6B7280'">
                    <i class="ph ph-arrow-left"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </form>
    </div>
@endsection