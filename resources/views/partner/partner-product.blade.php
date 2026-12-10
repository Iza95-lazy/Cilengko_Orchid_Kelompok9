<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wholesale Product - Cilengko Orchid</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partner-product.css') }}">
</head>
<body>
    <nav class="navbar partner-navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ url('/partner') }}">Home</a>
            <a href="{{ url('/partner-product') }}" class="active">Product</a>
            <a href="{{ url('/partner-contact') }}">Contact</a>
        </div>
        <a href="{{ url('/partner-login') }}" class="btn-partner">Login</a>
    </nav>

    <header class="product-header">
        <span class="badge">Phalaenopsis</span>
        <h1>Phalaenopsis White</h1>
        <p>Carefully grown orchids for your next collection.</p>
        
        <div class="partner-top-info">
            <span class="verified-text">Verified partner · Wholesale access</span>
            <a href="#" class="btn-cart">Cart (2)</a>
        </div>
    </header>

    <main class="product-main">
        <div class="product-split">
            
            <div class="product-photo-section">
                <img src="{{ asset('images/anggrek-putih.png') }}" alt="Phalaenopsis White" class="main-product-img">
                
                <h2>Grace in Every Petal</h2>
                <p class="product-desc">White Phalaenopsis orchids, nurtured in our highland greenhouse and selected for your store.</p>
                
                <div class="prep-box">
                    <h3>Prepared with care</h3>
                    <p>Plants are checked and packed for wholesale delivery. Our team confirms stock and dispatch details with you.</p>
                </div>
            </div>

            <div class="product-purchase-section">
                <h2>Phalaenopsis White</h2>
                <span class="sku-text">CO-PH-001 · Available stock: 100 pots</span>
                
                <div class="price-display">
                    <span class="price-amount">Rp80.000</span>
                    <span class="price-unit">/ pot</span>
                </div>
                <p class="price-note">Partner price for 50–99 pots</p>
                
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

                <h3 class="qty-label">Quantity</h3>
                <div class="qty-selector-row">
                    <div class="qty-box">
                        <button type="button" class="qty-btn">−</button>
                        <span class="qty-number">50</span>
                        <button type="button" class="qty-btn">+</button>
                    </div>
                    <p class="qty-note">Minimum 20 pots<br>Order in multiples of 10</p>
                </div>

                <div class="subtotal-row">
                    <span>Subtotal</span>
                    <span class="subtotal-amount">Rp4.000.000</span>
                </div>

                <div class="purchase-actions">
                    <button type="submit" class="btn-add-cart">Add to cart</button>
                    <button type="submit" class="btn-buy-now">Buy now</button>
                </div>
            </div>
        </div>
    </main>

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