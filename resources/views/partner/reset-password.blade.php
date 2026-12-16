@extends('layouts.partner')

@section('title', 'Reset Password - Cilengko Orchid')

@section('content')
    <div class="login-page-wrapper">
        <div class="login-header">
            <span class="hero__badge">Reset password</span>
            <h1>Buat password baru</h1>
            <p>Masukkan password baru untuk akun Cilengko Orchid Anda.</p>
        </div>

        <div class="login-split">
            <div class="partner-story">
                <img src="{{ asset('images/orchid.png') }}" alt="White orchid" class="story-img">
                <div class="story-text">
                    <h2>Amankan akun Anda</h2>
                    <p>Gunakan minimal 8 karakter dan kombinasikan dengan huruf serta angka agar akun Anda tetap aman.</p>
                </div>
            </div>

            <div class="login-form-container">
                <h2>Reset Password</h2>

                @if ($errors->any())
                    <div class="alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('password.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                            placeholder="Masukkan email akun Anda" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password baru <span class="required">*</span></label>
                        <input type="password" id="password" name="password"
                            placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi password <span class="required">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password baru" required>
                    </div>

                    <button type="submit" class="btn-primary btn--green"
                        style="background-color: var(--primary-green); color: var(--white); padding: 20px 49px; border-radius: 100px; font-size: 26px; font-weight: 700; border: none; cursor: pointer; width: fit-content; margin-top: 10px;">
                        Simpan Password Baru
                    </button>
                </form>

                <div class="register-link">
                    <span>Sudah ingat?</span>
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
@endsection
