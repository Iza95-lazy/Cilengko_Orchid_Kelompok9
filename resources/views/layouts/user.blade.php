<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cilengko Orchid')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/User.css') }}">
</head>
<body class="@yield('body-class')">

    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Home</a>
            <a href="{{ url('/about') }}" class="{{ Request::is('about') ? 'active' : '' }}">About</a>
            <a href="{{ url('/catalog') }}" class="{{ Request::is('catalog*') ? 'active' : '' }}">Catalog</a>
            <a href="{{ url('/contact') }}" class="{{ Request::is('contact') ? 'active' : '' }}">Contact</a>
        </div>
        @guest
    <a href="{{ url('/partner-login') }}" class="btn-partner">Partner</a>
@endguest

@auth
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ Auth::user()->role === 'admin' ? url('/admin') : url('/partner/dashboard') }}" class="btn-partner">
            {{ Auth::user()->name }}
        </a>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-partner" style="border: 0; cursor: pointer; font: inherit;">Keluar</button>
        </form>
    </div>
@endauth
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="footer-logo">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo">
                </div>
                <div class="footer-socials">
                    <a href="#"><img src="{{ asset('images/LinkedInLogo.png') }}" alt="LinkedIn"></a>
                    <a href="#"><img src="{{ asset('images/InstagramLogo.png') }}" alt="Instagram"></a>
                    <a href="#"><img src="{{ asset('images/XLogo.png') }}" alt="Twitter"></a>
                    <a href="#"><img src="{{ asset('images/TikTokLogo.png') }}" alt="TikTok"></a>
                </div>
            </div>
            <div class="footer-links">
                <div class="footer-col">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/about') }}">About</a></li>
                        <li><a href="{{ url('/catalog') }}">Catalog</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Find</h4>
                    <ul>
                        <li><a href="https://shopee.co.id/" target="_blank" rel="noopener noreferrer">Shopee</a></li>
                        <li><a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer">Tiktok</a></li>
                        <li><a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="https://maps.app.goo.gl/vxJciy28PkwP1o3U8" target="_blank" rel="noopener noreferrer">1-23-4 Sakura, Shibuya-ku,<br>Tokyo 150-0002, Japan</a></li>
                        <li><a href="https://mail.google.com/" target="_blank" rel="noopener noreferrer">CilengkoOrchid@gmail.com</a></li>
                        <li><a href="https://wa.me/6281225555823" target="_blank" rel="noopener noreferrer">+62 812-2555-5823</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Cilengko, All right reserved</p>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>