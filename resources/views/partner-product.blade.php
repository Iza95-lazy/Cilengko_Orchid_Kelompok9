<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wholesale Product - Cilengko Orchid</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partner-product.css') }}">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="#">About</a>
            <a href="#" class="active">Catalog</a> <!-- Catalog aktif sesuai Figma -->
            <a href="#">Contact</a>
        </div>
        <a href="/partner-login" class="btn-partner">Partner account</a>
    </nav>

    <!-- Product Header -->
    <header class="product-header">
        <span class="badge">Phalaenopsis</span>
        <h1>Phalaenopsis White</h1>
        <p>Carefully grown orchids for your next collection.</p>
        
        <!-- Info Partner & Cart -->
        <div class="partner-top-info">
            <span class="verified-text">Verified partner · Wholesale access</span>
            <a href="#" class="btn-cart">Cart (2)</a>
        </div>
    </header>

    <!-- Main Product Content -->
    <main class="product-main">
        <div class="product-split">
            
            <!-- Sisi Kiri: Gambar & Info -->
            <div class="product-photo-section">
                <img src="{{ asset('images/anggrek-putih.png') }}" alt="Phalaenopsis White" class="main-product-img">
                
                <h2>Grace in Every Petal</h2>
                <p class="product-desc">White Phalaenopsis orchids, nurtured in our highland greenhouse and selected for your store.</p>
                
                <!-- Kotak Persiapan Tanaman -->
                <div class="prep-box">
                    <h3>Prepared with care</h3>
                    <p>Plants are checked and packed for wholesale delivery. Our team confirms stock and dispatch details with you.</p>
                </div>
            </div>

            <!-- Sisi Kanan: Opsi Pembelian -->
            <div class="product-purchase-section">
                <h2>Phalaenopsis White</h2>
                <span class="sku-text">CO-PH-001 · Available stock: 100 pots</span>
                
                <div class="price-display">
                    <span class="price-amount">Rp80.000</span>
                    <span class="price-unit">/ pot</span>
                </div>
                <p class="price-note">Partner price for 50–99 pots</p>
                
                <!-- Tabel Harga Grosir -->
                <div class="price-tiers-box">
                    <div class="tier-row">
                        <span>20–49 pots</span>
                        <span class="tier-price">Rp85.000 / pot</span>
                    </div>
                    <hr>
                    <div class="tier-row active-tier">
                        <span>50–99 pots</span>
                        <span class="tier-price">Rp80.000 / pot</span>
                    </div>
                    <hr>
                    <div class="tier-row">
                        <span>100+ pots</span>
                        <span class="tier-price">Rp75.000 / pot</span>
                    </div>
                </div>

                <!-- Pemilih Kuantitas -->
                <h3 class="qty-label">Quantity</h3>
                <div class="qty-selector-row">
                    <div class="qty-box">
                        <button type="button" class="qty-btn">−</button>
                        <span class="qty-number">50</span>
                        <button type="button" class="qty-btn">+</button>
                    </div>
                    <p class="qty-note">Minimum 20 pots<br>Order in multiples of 10</p>
                </div>

                <!-- Subtotal -->
                <div class="subtotal-row">
                    <span>Subtotal</span>
                    <span class="subtotal-amount">Rp4.000.000</span>
                </div>

                <!-- Tombol Aksi -->
                <div class="purchase-actions">
                    <button type="submit" class="btn-add-cart">Add to cart</button>
                    <button type="submit" class="btn-buy-now">Buy now</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Info Tambahan (Care & Delivery) -->
    <section class="product-info-extra">
        <div class="info-card">
            <h3>Care tips</h3>
            <p>Place in bright, indirect light. Keep the growing medium airy and allow excess water to drain.</p>
        </div>
        <div class="info-card">
            <h3>Wholesale delivery</h3>
            <p>Your delivery estimate and shipping cost are shown at checkout. Our team will coordinate your dispatch.</p>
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
                        <li><a href="/">Home</a></li>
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

</body>
</html>