@extends('layouts.partner')

@section('title', 'Profil Partner - Cilengko Orchid')

@section('content')
<div class="partner-profile-page">

    <div class="profile-card">
        <div class="profile-card__head">
            <div>
                <span class="profile-badge">Partner Account</span>
                <h1 class="profile-title">Profil Partner</h1>
                <p class="profile-subtitle">Kelola informasi bisnis dan keamanan akun Anda.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="profile-alert profile-alert--success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="profile-alert profile-alert--error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="profile-alert profile-alert--error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('partner.profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
            @csrf
            @method('PUT')

            <!-- Avatar -->
            <div class="profile-avatar-row">
                @if ($user->avatar)
                    <img src="{{ asset('images/avatars/' . $user->avatar) }}" alt="Avatar" class="profile-avatar-img">
                @else
                    <div class="profile-avatar-placeholder">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div class="profile-avatar-upload">
                    <label for="avatar" class="profile-label">Ubah Foto Profil <span>(Opsional)</span></label>
                    <input type="file" id="avatar" name="avatar" class="profile-file-input"
                        accept="image/jpeg,image/png,image/gif">
                    <small style="display:block; margin-top:6px; color:#6B7280; font-size:12px;">
                        Format JPG, PNG, atau GIF. Maksimal 2 MB.
                    </small>
                </div>
            </div>

            <!-- Nama Lengkap -->
            <div class="profile-field">
                <label for="name" class="profile-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="profile-input">
            </div>

            <!-- Nama Bisnis -->
            <div class="profile-field">
                <label for="business_name" class="profile-label">Nama Bisnis</label>
                <input type="text" id="business_name" name="business_name" value="{{ old('business_name', $partner->nama_partner ?? '') }}" required class="profile-input">
            </div>

            <!-- WhatsApp -->
            <div class="profile-field">
                <label for="whatsapp_number" class="profile-label">Nomor WhatsApp</label>
                <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $partner->no_telepon ?? '') }}" required class="profile-input">
            </div>

            <hr class="profile-divider">

            <h2 class="profile-section-title">Ganti Password</h2>

            <div class="profile-field">
                <label for="password" class="profile-label">Password Baru <span>(Opsional)</span></label>
                <input type="password" id="password" name="password" placeholder="Biarkan kosong jika tidak ingin ganti" class="profile-input">
            </div>

            <div class="profile-field">
                <label for="password_confirmation" class="profile-label">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" class="profile-input">
            </div>

            <div class="profile-actions">
                <button type="submit" class="profile-btn profile-btn--green">Simpan Perubahan</button>
                <a href="{{ route('partner.dashboard') }}" class="profile-btn profile-btn--ghost">
                    <i class="ph ph-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </form>
    </div>

</div>
@endsection