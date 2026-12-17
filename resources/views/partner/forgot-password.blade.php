@extends('layouts.partner')

@section('title', 'Forgot Password - Cilengko Orchid')

@section('content')
    <div class="login-page-wrapper">
        <div class="login-header">
            <span class="hero__badge">Reset password</span>
            <h1>Lupa password?</h1>
            <p>Masukkan email akun Anda dan kami akan mengirimkan link untuk membuat password baru.</p>
        </div>

        <div class="login-split">
            <div class="partner-story">
                <img src="{{ asset('images/orchid.png') }}" alt="White orchid" class="story-img">
                <div class="story-text">
                    <h2>Kembali ke akun Anda</h2>
                    <p>Kami akan membantu Anda memulihkan akses ke dashboard partner dan riwayat pesanan Anda.</p>
                </div>
            </div>

            <div class="login-form-container">
                <h2>Forgot Password</h2>

                @if (session('status'))
                    <div class="alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Masukkan email akun Anda" required autofocus>
                    </div>

                    <button type="submit" class="btn-primary btn--green auth-submit">
                        Kirim Link Reset
                    </button>
                </form>

                <div class="register-link">
                    <span>Ingat password Anda?</span>
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
@endsection
