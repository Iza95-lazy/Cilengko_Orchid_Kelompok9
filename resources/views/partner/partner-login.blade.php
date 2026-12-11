<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Login - Cilengko Orchid</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partner-login.css') }}">
</head>
<body>
    <nav class="navbar partner-navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ url('/partner') }}" class="active">Home</a>
            <a href="{{ url('/partner-product') }}">Product</a>
            <a href="{{ url('/partner-contact') }}">Contact</a>
        </div>
        <a href="{{ url('/partner-register') }}" class="btn-partner">Register</a>
    </nav>

    <main class="login-page-wrapper">
        
        <header class="login-header">
            <span class="badge">Partner login</span>
            <h1>Welcome back, partner</h1>
            <p>Sign in to access your wholesale collection and orders.</p>
        </header>

        <div class="login-split">
            
            <div class="partner-story">
                <img src="{{ asset('images/petani.png') }}" alt="Petani" class="story-img">
                <h2>A place for your business to bloom</h2>
                <p>Your next collection starts here. Discover carefully grown orchids and pricing for your business.</p>
            </div>

            <div class="login-form-container">
                <h2>Login</h2>
                
                <form action="{{ url('/partner-login') }}" method="POST">
                    @csrf
                    @if ($errors->any())
                        <div style="color: red; margin-bottom: 15px; font-size: 14px;">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <div class="form-group">
                        <label>Business e-mail <span class="required">*</span></label>
                        <input type="email" name="email" placeholder="Enter your business e-mail" required>
                    </div>

                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <div class="login-options">
                        <label class="remember-me" name="remember">
                            <input type="checkbox">
                            <span>Remember me</span>
                        </label>
                        <a href="#" class="forgot-password">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-primary">Login</button>
                </form>

                <div class="register-link">
                    <span>Not a partner yet?</span>
                    <a href="partner-register">Register here</a>
                </div>

                <div class="info-box">
                    <h4>For verified partners</h4>
                    <p>Wholesale checkout is available after your business account has been approved.</p>
                </div>
            </div>
        </div>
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