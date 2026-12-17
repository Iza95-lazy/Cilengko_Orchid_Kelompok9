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
                <div class="partner-nav-actions">
                    <a href="{{ route('cart.index') }}" class="nav-cart-btn" title="Lihat Keranjang" aria-label="Lihat keranjang">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </a>

                    <!-- Dropdown Profil -->
                    <div class="profile-dropdown" id="partnerProfileDropdown">
                        <button type="button" class="partner-profile-btn" id="partnerProfileBtn" aria-haspopup="true" aria-expanded="false">
                            @if(Auth::user()->avatar)
                                <!-- Tampilkan Foto Profil -->
                                <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}" alt="Profile" class="partner-avatar">
                            @else
                                <!-- Tampilkan Inisial jika belum upload foto -->
                                <span class="partner-avatar partner-avatar--initial">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            @endif
                            <span class="partner-profile-name">{{ Auth::user()->name }}</span>
                        </button>

                        <!-- Isi Dropdown -->
                        <div class="dropdown-content partner-dropdown-content">
                            <a href="{{ route('partner.dashboard') }}" class="partner-dropdown-link">Dashboard</a>
                            <a href="{{ route('partner.profile') }}" class="partner-dropdown-link">Profil Saya</a>
                            <a href="{{ route('partner.orders') }}" class="partner-dropdown-link">Pesanan Saya</a>
                            <form action="{{ route('logout') }}" method="POST" class="partner-dropdown-logout-form">
                                @csrf
                                <button type="submit" class="partner-dropdown-logout">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ url('/admin/dashboard') }}" class="btn-login">Dashboard Admin</a>
            @endif
        @else
            <a href="{{ url('/partner-login') }}" class="btn-login btn-login--nav">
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
    <script>
        (function () {
            const dropdown = document.getElementById('partnerProfileDropdown');
            const button = document.getElementById('partnerProfileBtn');
            if (!dropdown || !button) return;

            function setOpen(open) {
                dropdown.classList.toggle('is-open', open);
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            button.addEventListener('click', function (event) {
                event.stopPropagation();
                setOpen(!dropdown.classList.contains('is-open'));
            });

            document.addEventListener('click', function (event) {
                if (!dropdown.contains(event.target)) {
                    setOpen(false);
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    setOpen(false);
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>