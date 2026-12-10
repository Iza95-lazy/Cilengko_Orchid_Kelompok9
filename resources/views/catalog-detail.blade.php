<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Phalaenopsis - Cilengko Orchid</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog-detail.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/catalog" class="active">Catalog</a>
            <a href="/contact">Contact</a>
        </div>
        <a href="{{ url('/partner') }}" class="btn-partner">Partner</a>
    </nav>

    <!-- HEADER DETAIL -->
    <header class="detail-header">
        <a href="{{ url('/catalog') }}" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </a>
        
        <div class="header-content">
            <span class="badge">Phalaenopsis</span>
            <h1>Phalaenopsis, Classic White Elegance</h1>
        </div>
    </header>

    <!-- KONTEN PRODUK (2 KOLOM) -->
    <main class="product-detail-main">
        <div class="product-split">
            
            <!-- Sisi Kiri: Gambar -->
            <div class="product-image-container">
                <img src="{{ asset('images/anggrek-putih.png') }}" alt="Anggrek Phalaenopsis putih">
            </div>

            <!-- Sisi Kanan: Info & Aksi -->
            <div class="product-info-container">
                <h2>Phalaenopsis, Classic White Elegance</h2>
                <p class="product-desc">
                    Phalaenopsis orchids are beloved for their graceful, long-lasting blooms and effortless indoor charm. Grown with care and sustainable practices, each stem brings refined natural beauty to homes, gifts, and modern spaces.
                </p>
                
                <div class="product-actions">
                    <button type="button" class="btn-heart" aria-label="Suka" aria-pressed="false" onclick="this.setAttribute('aria-pressed', this.getAttribute('aria-pressed') !== 'true')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                    </button>
                    <a href="#" class="btn-social">Tiktok</a>
                    <a href="#" class="btn-social">Shopee</a>
                </div>
            </div>
        </div>
    </main>

    <!-- SECTION TIPS & TRICK -->
    <section class="tips-trick-section">
        <div class="tips-trick-grid">
            <!-- Tips -->
            <article class="info-box">
                <h3>Tips</h3>
                <p>Place your Phalaenopsis in bright, indirect light and water only when the potting mix feels slightly dry. Avoid letting excess water sit in the pot so the roots stay healthy and strong.</p>
            </article>
            
            <!-- Trick -->
            <article class="info-box">
                <h3>Trick</h3>
                <p>For longer-lasting blooms, keep temperatures steady and away from direct air-conditioning drafts or harsh midday sun. After flowers fade, trim the spike properly to encourage a fresh growth cycle.</p>
            </article>
        </div>
    </section>

    <!-- SECTION STATISTIK -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-number">1K</span>
                <span class="stat-label">Likes</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">100</span>
                <span class="stat-label">Stock</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">22K</span>
                <span class="stat-label">Sale</span>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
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
                        <li><a href="/catalog">Catalog</a></li>
                        <li><a href="/contact">Contact</a></li>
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