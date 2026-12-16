@extends('layouts.partner')

@section('title', 'Partner Login - Cilengko Orchid')

@section('content')
    <div class="login-page-wrapper">
        <!-- Header -->
        <div class="login-header">
            <span class="hero__badge">Partner login</span>
            <h1>Welcome back, partner</h1>
            <p>Sign in to access your wholesale collection and orders.</p>
        </div>

        <!-- Split Layout -->
        <div class="login-split">
            
            <!-- Kiri: Partner Story -->
            <div class="partner-story">
                <!-- Ganti src dengan path gambar anggrek Anda -->
                <img src="{{ asset('images/orchid.png') }}" alt="White orchid" class="story-img">
                
                <div class="story-text">
                    <h2>A place for your business to bloom</h2>
                    <p>Your next collection starts here. Discover carefully grown orchids and pricing for your business.</p>
                </div>
            </div>

            <!-- Kanan: Login Form -->
            <div class="login-form-container">
                <h2>Login</h2>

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

                <form action="{{ url('/partner-login') }}" method="POST">
                    @csrf
                    
                    <!-- Business Email -->
                    <div class="form-group">
                        <label for="email">Business e-mail <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your business e-mail" required>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <!-- Options: Remember Me & Forgot Password -->
                    <div class="login-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="forgot-password">Forgot password?</a>
                    </div>

                    <!-- Submit Button -->
                    <!-- Catatan: Pastikan class .btn-primary Anda memiliki background hijau (--primary-green) dan text putih -->
                    <button type="submit" class="btn-primary btn--green" style="background-color: var(--primary-green); color: var(--white); padding: 20px 49px; border-radius: 100px; font-size: 26px; font-weight: 700; border: none; cursor: pointer; width: fit-content; margin-top: 10px;">
                        Login
                    </button>
                </form>

                <!-- Register Link -->
                <div class="register-link">
                    <span>Not a partner yet?</span>
                    <a href="{{ url('/partner-register') }}">Register here</a>
                </div>

                <!-- Info Box -->
                <div class="info-box">
                    <h4>For verified partners</h4>
                    <p>Wholesale checkout is available after your business account has been approved.</p>
                </div>

            </div>
        </div>
    </div>
@endsection