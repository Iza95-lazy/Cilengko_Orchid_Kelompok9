<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cilengko Orchid</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ url('/') }}" class="aktif">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/catalog') }}">Catalog</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </div>
        <a href="{{ url('/partner') }}" class="btn-partner">Partner</a>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <h1>Cilengko <span>Orchid</span></h1>
        <div class="search-bar">
            <input type="text" placeholder="Find your orchid">
            <div class="search-btn">
                <img src="{{ asset('images/Search.png') }}" alt="Search">
            </div>
        </div>
        <div class="hero-image-wrapper">
            <!-- Ganti dengan gambar greenhouse Anda -->
             <img src="{{ asset('images/hero-greenhouse.png') }}" alt="Greenhouse">
        </div>
    </header>

    <!-- About Section -->
    <section class="about-section">
        <div class="about-image">
            <!-- Ganti dengan gambar petani/grower -->
             <img src="{{ asset('images/petani.png') }}" alt="Petani">
        </div>
        <div class="about-content">
            <span class="badge">About</span>
            <h2>Expertly nurtured by seasoned growers</h2>
            <p>Cilengko Orchid is a sanctuary for plant lovers and peace seekers alike. Nestled in a cool-breeze highland, we are dedicated to cultivating top-quality orchid species with utmost care.</p>
            <a href="#" class="btn-primary">More</a>
        </div>
    </section>

    <!-- Catalog Section -->
    <section class="catalog-section">
        <div class="catalog-info">
            <span class="badge">Catalog</span>
            <h2>Grace in<br>Every Petal</h2>
            <p>Discover the beauty ready to brighten your days</p>
            <a href="#" class="btn-primary">More</a>
        </div>
        
        <div class="catalog-grid">
            <div class="catalog-card">
                <img src="{{ asset('images/anggrek-putih.png') }}" alt="Catalog Anggrek">
                <h3>Phalaenopsis</h3>
                <p>Catch a glimpse of our serene</p>
            </div>
            <div class="catalog-card">
                <img src="{{ asset('images/anggrek-putih.png') }}" alt="Catalog Anggrek">
                <h3>Phalaenopsis</h3>
                <p>Catch a glimpse of our serene</p>
            </div>
            <div class="catalog-card">
                <img src="{{ asset('images/anggrek-putih.png') }}" alt="Catalog Anggrek">
                <h3>Phalaenopsis</h3>
                <p>Catch a glimpse of our serene</p>
            </div>
        </div>
    </section>

    <!-- Review Section -->
    <section class="review-section">
        <div class="reviews-list">
            <div class="review-card card-top">
                <div class="review-header">
                    <img src="{{ asset('images/giselle-rumput.png') }}" alt="Profile Review">
                    <div>
                        <h4>Aeri Uchinaga</h4>
                        <span>Plant Collector</span>
                    </div>
                </div>
                <p class="review-text">The orchid collection at Cilengko Orchid is truly amazing! The flowers are fresh, vibrant, and they continue to thrive even after bringing them home. The staff is so friendly and gave great care tips.</p>
                <div class="stars">
                    <div class="star"></div><div class="star"></div><div class="star"></div><div class="star"></div><div class="star"></div>
                </div>
            </div>

            <div class="review-card card-bottom">
                <div class="review-header">
                    <img src="{{ asset('images/haerin-hijau.png') }}" alt="Profile Review">
                    <div>
                        <h4>Kim Haerin</h4>
                        <span>Plant Collector</span>
                    </div>
                </div>
                <p class="review-text">The orchid collection at Cilengko Orchid is truly amazing! The flowers are fresh, vibrant, and they continue to thrive even after bringing them home. The staff is so friendly and gave great care tips.</p>
                <div class="stars">
                    <div class="star"></div><div class="star"></div><div class="star"></div><div class="star"></div><div class="star"></div>
                </div>
            </div>
        </div>

        <div class="review-form-container">
            <h2>Add Review</h2>
            <form>
                <div class="form-group">
                    <label>Name <span class="required">*</span></label>
                    <input type="text" placeholder="Type here">
                </div>
                <div class="form-group">
                    <label>Role <span class="required">*</span></label>
                    <input type="text" placeholder="Type here">
                </div>
                <div class="form-group">
                    <label>Message <span class="required">*</span></label>
                    <input type="text" placeholder="Type here">
                </div>
                <div class="form-group">
                    <label>Rating <span class="required">*</span></label>
                    <div class="rating-input">
                        <div class="star"></div><div class="star"></div><div class="star"></div><div class="star"></div><div class="star"></div>
                    </div>
                </div>
                <a href="#" class="btn-primary">Submit</a>
            </form>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="faq-info">
            <span class="badge">FAQ's</span>
            <h2>Frequently Asked Question</h2>
        </div>
        <div class="faq-list">
            <div class="faq-item active">
                <div class="faq-header">
                    <h3>Apakah bisa membeli langsung di website?</h3>
                    <div class="faq-icon">-</div>
                </div>
                <div class="faq-answer">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-header">
                    <h3>Apakah stok di katalog selalu tersedia?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Stok dapat berubah setiap saat. Silakan hubungi kami untuk ketersediaan terkini.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-header">
                    <h3>Anggrek apa yang cocok untuk pemula?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Phalaenopsis adalah pilihan yang sangat baik untuk pemula karena perawatannya relatif mudah.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-header">
                    <h3>Apakah tanaman yang datang sama dengan foto?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Kami berusaha semaksimal mungkin memberikan tanaman terbaik yang sesuai dengan foto.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-header">
                    <h3>Bagaimana dengan pengiriman dan ongkir?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Pengiriman dilakukan dengan hati-hati. Ongkir dihitung berdasarkan lokasi tujuan.
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Banner -->
    <section class="bottom-banner">
        <div class="banner-img">
            <!-- Ganti dengan gambar petani di kebun -->
            <img src="{{ asset('images/petani-footer.png') }}" alt="Petani">
        </div>
    </section>

    <!-- Footer -->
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
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About</a></li>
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

    <!-- Simple JS for FAQ Toggle -->
    <script>
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                
                // Close all
                document.querySelectorAll('.faq-item').forEach(i => {
                    i.classList.remove('active');
                    i.querySelector('.faq-icon').textContent = '+';
                    i.querySelector('.faq-answer').style.display = 'none';
                });

                // Open clicked if it wasn't active
                if (!isActive) {
                    item.classList.add('active');
                    item.querySelector('.faq-icon').textContent = '−';
                    item.querySelector('.faq-answer').style.display = 'block';
                }
            });
        });
    </script>
</body>
</html>