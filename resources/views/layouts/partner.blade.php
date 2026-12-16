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
            <a href="{{ url('/partner') }}" class="{{ Request::is('partner') ? 'active' : '' }}">Home</a>
            <a href="{{ url('/partner-product') }}" class="{{ Request::is('partner-product') ? 'active' : '' }}">Product</a>
            <a href="{{ url('/partner-contact') }}" class="{{ Request::is('partner-contact') ? 'active' : '' }}">Contact</a>
        </div>
        @auth
            @if(Auth::user()->role === 'partner')
                <div style="display: flex; align-items: center; gap: 20px;">
                    <a href="{{ route('cart.index') }}" class="nav-cart-btn" title="Lihat Keranjang">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </a>

                    <a href="{{ route('cart.index') }}"
                        style="color: #1E1E1E; font-size: 24px; text-decoration: none; display: flex; align-items: center;"
                        title="Lihat Keranjang">
                        <i class="ph ph-shopping-cart"></i>
                    </a>

                    <!-- Dropdown Profil -->
                    <div class="profile-dropdown" style="position: relative; display: inline-block;">
                        <button
                            style="display: flex; align-items: center; gap: 10px; background: none; border: none; cursor: pointer; font-weight: 600; font-size: 16px; font-family: inherit;">
                            @if(Auth::user()->avatar)
                                <!-- Tampilkan Foto Profil -->
                                <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}" alt="Profile"
                                    style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                            @else
                                <!-- Tampilkan Inisial jika belum upload foto -->
                                <div
                                    style="width: 40px; height: 40px; background: #83C442; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                            {{ Auth::user()->name }}
                        </button>

                        <!-- Isi Dropdown -->
                        <div class="dropdown-content"
                            style="display: none; position: absolute; right: 0; background: white; min-width: 200px; box-shadow: 0px 8px 16px rgba(0,0,0,0.1); border-radius: 12px; padding: 8px 0; z-index: 100; margin-top: 10px;">
                            <a href="{{ route('partner.dashboard') }}"
                                style="display: block; padding: 12px 20px; color: #1E1E1E; text-decoration: none;">Dashboard</a>
                            <a href="{{ route('partner.profile') }}"
                                style="display: block; padding: 12px 20px; color: #1E1E1E; text-decoration: none;">Profil Saya</a>
                            <a href="{{ route('partner.orders') }}"
                                style="display: block; padding: 12px 20px; color: #1E1E1E; text-decoration: none;">Pesanan Saya</a>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit"
                                    style="display: block; width: 100%; text-align: left; padding: 12px 20px; color: #ef4444; background: none; border: none; cursor: pointer; font-family: inherit; font-size: 16px;">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ url('/admin/dashboard') }}" class="btn-login">Dashboard Admin</a>
            @endif
        @else
            <a href="{{ url('/partner-login') }}"
                style="background-color: #1A1A1A; color: #FFFFFF; padding: 12px 28px; border-radius: 100px; width: fit-content; font-weight: 700; font-size: 16px; text-decoration: none; display: inline-flex; transition: background-color 0.3s ease; max-width: 100px;"
                onmouseover="this.style.backgroundColor='#333333'" onmouseout="this.style.backgroundColor='#1A1A1A'">
                Login
            </a>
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
                    <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/LinkedInLogo.png') }}" alt="LinkedIn"></a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/InstagramLogo.png') }}" alt="Instagram"></a>
                    <a href="https://x.com/home" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/XLogo.png') }}" alt="Twitter"></a>
                    <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/TikTokLogo.png') }}" alt="TikTok"></a>
                </div>
            </div>
            <div class="footer-links">
                <div class="footer-col">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/partner-product') }}">Product</a></li>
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