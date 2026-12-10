<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Cilengko Orchid</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Panggil home.css utama dan about.css untuk bagian khusus -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
</head>
<body>

    <!-- NAVBAR (Sama persis dengan Home) -->
    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/catalog') }}">Catalog</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </div>
        <a href="{{ url('/partner') }}" class="btn-partner">Partner</a>
    </nav>

    <!-- HEADER ABOUT -->
    <header class="about-header">
        <a href="/" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </a>
        
        <div class="header-content">
            <span class="badge">About</span>
            <h1>Grace in Every Petal</h1>
            <p>Discover the beauty ready to brighten your days</p>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="about-main">
        
        <!-- Galeri Gambar -->
        <section class="about-gallery">
            <img src="{{ asset('images/petani.png') }}" alt="Petani" class="img-small">
            <img src="{{ asset('images/hero-greenhouse.png') }}" alt="Greenhouse" class="img-large">
        </section>

        <!-- Teks Deskripsi -->
        <p class="about-desc">
            Cilengko Orchid is a sanctuary for plant lovers and peace seekers alike. Nestled in a cool-breeze highland, we are dedicated to cultivating top-quality orchid species with utmost care.
        </p>

        <!-- Visi & Misi -->
        <section class="vision-mission">
            <h2 class="vm-title">Our Vision<br>& Mission</h2>
            
            <div class="vm-content">
                <div class="vm-box">
                    <h3>Visi</h3>
                    <p>To become a leading orchid farming center in Indonesia that is sustainable, innovative, and quality-oriented, while improving the welfare of the surrounding community.</p>
                </div>
                <div class="vm-box">
                    <h3>Misi</h3>
                    <p>Improve orchid production quality through eco-friendly technology and superior-variety research, expand exports to boost farmers' income, and uplift local communities via training, jobs, and environmental awareness.</p>
                </div>
            </div>
        </section>

        <!-- Statistik -->
        <section class="stats-section">
            <div class="stat-item">
                <span class="stat-number">101K</span>
                <span class="stat-label">Likes</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">2K</span>
                <span class="stat-label">Stock</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">908K</span>
                <span class="stat-label">Sale</span>
            </div>
        </section>

        <!-- Peta / Gambar Lebar -->
        <img class="about-map" src="{{ asset('images/peta.png') }}" alt="Peta Jangkauan">
    </main>

    <!-- FOOTER (Sama persis dengan Home) -->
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
                    <h4>Links</h4>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/about">About</a></li>
                        <li><a href="#">Catalog</a></li>
                        <li><a href="#">Contact</a></li>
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

</body>
</html>