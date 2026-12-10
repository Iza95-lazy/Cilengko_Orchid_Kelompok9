<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cilengko Orchid - Wholesale Partner</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/Cilengko.css') }}">
</head>
<body>

    <!-- NAVBAR (Sama seperti sebelumnya) -->
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="{{ url('/') }}" class="navbar__logo">
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M26 8C17.1634 8 10 15.1634 10 24C10 32.8366 17.1634 40 26 40" stroke="currentColor" stroke-width="6.5" stroke-linecap="round"/>
                    <path d="M26 17L28.1 20.4L32 20.5L30.1 24L32 27.5L28.1 27.6L26 31L23.9 27.6L20 27.5L21.9 24L20 20.5L23.9 20.4L26 17Z" fill="currentColor"/>
                </svg>
                <div class="navbar__brand">
                    <span class="navbar__brand-name">Cilengko</span>
                    <span class="navbar__brand-sub">Orchid</span>
                </div>
            </a>

            <nav class="navbar__menu">
                <a href="{{ url('/') }}" class="navbar__link">Home</a>
                <a href="#about" class="navbar__link">About</a>
                <a href="#catalog" class="navbar__link">Catalog</a>
                <a href="#contact" class="navbar__link">Contact</a>
            </nav>
            

            <div>
                <a href="{{ url('/partner-login') }}" class="btn btn--dark">Login</a>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA (Akan diisi oleh halaman cart/checkout/payment) -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER (Sama seperti sebelumnya) -->
    <footer id="contact" class="footer">
        <div class="container container--narrow">
            <div class="footer__top">
                <div class="footer__brand">
                    <div class="footer__logo">
                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M26 8C17.1634 8 10 15.1634 10 24C10 32.8366 17.1634 40 26 40" stroke="currentColor" stroke-width="6.5" stroke-linecap="round"/>
                            <path d="M26 17L28.1 20.4L32 20.5L30.1 24L32 27.5L28.1 27.6L26 31L23.9 27.6L20 27.5L21.9 24L20 20.5L23.9 20.4L26 17Z" fill="currentColor"/>
                        </svg>
                        <div>
                            <div class="footer__brand-name">Cilengko</div>
                            <div class="footer__brand-sub">Orchid</div>
                        </div>
                    </div>
                    <div class="footer__socials">
                        <!-- Ikon Sosmed (biarkan sama seperti sebelumnya) -->
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg></a>
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg></a>
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48z"/></svg></a>
                    </div>
                </div>

                <div class="footer__columns">
                    <div>
                        <h3 class="footer__heading">Menu</h3>
                        <ul class="footer__list">
                            <li><a href="/">Home</a></li>
                            <li><a href="/about">About</a></li>
                            <li><a href="/catalog">Catalog</a></li>
                            <li><a href="/contact">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="footer__heading">Find</h3>
                        <ul class="footer__list">
                            <li><a href="#">Shopee</a></li>
                            <li><a href="#">Tiktok</a></li>
                            <li><a href="#">Instagram</a></li>
                        </ul>
                    </div>
                    <div class="footer__contact-item">
                        <h3 class="footer__heading">Contact</h3>
                        <ul class="footer__list">
                            <li>1-23-4 Sakura, Shibuya-ku,<br>Tokyo 150-0002, Japan</li>
                            <li><a href="mailto:CilengkoOrchid@gmail.com">CilengkoOrchid@gmail.com</a></li>
                            <li>+971 4 888 8888</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer__bottom">
                <p>&copy; 2026 Cilengko, All right reserved</p>
            </div>
        </div>
    </footer>

</body>
</html>