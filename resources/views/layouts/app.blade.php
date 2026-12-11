<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cilengko Orchid - Wholesale Partner</title>

    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/Cilengko.css') }}">
</head>
<body class="@yield('body-class')">

    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ url('/partner') }}" class="navbar__link {{ Request::is('partner') ? 'active' : '' }}">Home</a>
            <a href="{{ url('/partner-product') }}" class="navbar__link {{ Request::is('partner-products') ? 'active' : '' }}">Products</a>
            <a href="{{ url('/partner-contact') }}" class="navbar__link {{ Request::is('partner-contact') ? 'active' : '' }}">Contact</a>
        </div>
        <a href="{{ url('/partner') }}" class="btn-partner">Partner</a>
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
                        <li><a href="#">Shopee</a></li>
                        <li><a href="#">Tiktok</a></li>
                        <li><a href="#">Instagram</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="#">1-23-4 Sakura, Shibuya-ku,<br>Tokyo 150-0002, Japan</a></li>
                        <li><a href="#">CilengkoOrchid@gmail.com</a></li>
                        <li><a href="#">+971 4 888 8888</a></li>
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