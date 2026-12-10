<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog - Cilengko Orchid</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/catalog') }}" class="active">Catalog</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </div>
        <a href="{{ url('/partner') }}" class="btn-partner">Partner</a>
    </nav>

    <!-- HEADER CATALOG -->
    <header class="catalog-header">
        <!-- TOMBOL BACK -->
        <a href="/" class="btn-back" aria-label="Kembali ke Home">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </a>

        <div class="header-content">
            <span class="badge">Catalog</span>
            <h1>Grace in Every Petal</h1>
            <p>Discover the beauty ready to brighten your days</p>

            <!-- Search Bar -->
            <div class="search-bar">
                <input type="text" id="search-input" placeholder="Find your orchid" aria-label="Cari anggrek">
                <div class="search-btn">
                    <img src="{{ asset('images/Search.png') }}" alt="Search">
                </div>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA (GRID KATALOG) -->
    <main class="catalog-main">
        <div class="catalog-grid" id="catalog-grid">
            
            <!-- Looping 9 Produk -->
            @for ($i = 0; $i < 9; $i++)
            <article class="catalog-card">
                <div class="card-image">
                    <img src="{{ asset('images/anggrek-putih.png') }}" alt="Anggrek Phalaenopsis">
                </div>
                <div class="card-content">
                    <h3>Phalaenopsis, Lorem ipsum</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
                    <a href="{{ url('/catalog/detail') }}" class="btn-see-more">See more</a>
                </div>
            </article>
            @endfor

        </div>
    </main>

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

    <!-- Script Pencarian (Filter Kartu) -->
    <script>
        document.getElementById('search-input').addEventListener('input', function () {
            const kata = this.value.toLowerCase();
            const cards = document.querySelectorAll('.catalog-card');
            
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(kata)) {
                    card.style.display = 'flex'; // Tampilkan
                } else {
                    card.style.display = 'none'; // Sembunyikan
                }
            });
        });
    </script>

</body>
</html>