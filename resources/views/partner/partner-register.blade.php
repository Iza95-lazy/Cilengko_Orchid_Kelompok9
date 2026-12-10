<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Partner - Cilengko Orchid</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partner-register.css') }}">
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
        <a href="{{ url('/partner-login') }}" class="btn-partner">Login</a>
    </nav>

    <main class="register-page-wrapper">
        
        <header class="register-header">
            <span class="badge">Become a partner</span>
            <h1>Let’s grow together</h1>
            <p>Create your business account to apply for wholesale access.</p>
        </header>

        <div class="register-split">
            <div class="partner-story">
                <img src="{{ asset('images/petani.png') }}" alt="Grower" class="story-img">
                <h2 class="story-title">Rooted in care.<br>Growing with you.</h2>
                <p class="story-desc">Join a community of businesses bringing beautiful orchids to more people.</p>
                <div class="steps-box">
                    <h3>What happens next?</h3>
                    <ul class="steps-list">
                        <li><strong>01</strong> Submit your business details</li>
                        <li><strong>02</strong> Our team reviews your application</li>
                        <li><strong>03</strong> Get access to wholesale ordering</li>
                    </ul>
                    <p class="steps-note">We will send an update to your business e-mail.</p>
                </div>
            </div>

            <div class="register-form-container">
                <h2>Business details</h2>
                
                <form action="#" method="POST">
                    <div class="form-group">
                        <label>Business name <span class="required">*</span></label>
                        <input type="text" placeholder="Enter your business name" required>
                    </div>

                    <div class="form-group">
                        <label>Full name <span class="required">*</span></label>
                        <input type="text" placeholder="Enter the name of your contact person" required>
                    </div>

                    <div class="form-group">
                        <label>Business e-mail <span class="required">*</span></label>
                        <input type="email" placeholder="name@yourbusiness.com" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>WhatsApp number <span class="required">*</span></label>
                            <input type="text" placeholder="+62" required>
                        </div>
                        <div class="form-group">
                            <label>Business type <span class="required">*</span></label>
                            <select required>
                                <option value="" disabled selected>Select type</option>
                                <option value="retail">Retail Shop</option>
                                <option value="nursery">Nursery</option>
                                <option value="reseller">Reseller</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" placeholder="Create a password" required>
                        <small class="input-note">Use at least 8 characters, including letters and numbers.</small>
                    </div>

                    <div class="form-group">
                        <label>Confirm password <span class="required">*</span></label>
                        <input type="password" placeholder="Re-enter your password" required>
                    </div>

                    <div class="form-checkbox">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">I agree to the Partner Terms and Privacy Policy.</label>
                    </div>

                    <button type="submit" class="btn-primary">Submit application</button>
                    
                    <p class="submit-note">Your account will be reviewed before wholesale purchasing is activated.</p>

                    <div class="login-link">
                        <span>Already have an account?</span>
                        <a href="/partner-login">Login here</a>
                    </div>
                </form>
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