<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Cilengko Orchid</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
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
            <a href="/catalog">Catalog</a>
            <a href="/contact" class="active">Contact</a>
        </div>
        <a href="{{ url('/partner') }}" class="btn-partner">Connect</a>
    </nav>

    <!-- HEADER CONTACT -->
    <header class="contact-header">
        <div class="header-content">
            <span class="badge">Get in Touch</span>
            <h1>Phalaenopsis, Lorem<br>ipsum dolor</h1>
            
            <!-- Tombol Sosmed (Sesuai Gambar ada di bawah judul) -->
            <div class="social-buttons">
                <a href="#" class="btn-social">Instagram</a>
                <a href="#" class="btn-social">WhatsApp</a>
                <a href="#" class="btn-social">LinkedIn</a>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="contact-main">
        <div class="contact-split">
            
            <!-- Sisi Kiri: Foto Owner -->
            <div class="owner-section">
                <img src="{{ asset('images/owner.jpg') }}" alt="Kim Haerin" class="owner-img">
                <div class="owner-info">
                    <h2>Kim Haerin</h2>
                    <p>Owner, CV Cilengko Farm</p>
                </div>
            </div>

            <!-- Sisi Kanan: Form -->
            <div class="contact-form-section">
                <h2>Send Message</h2>
                
                <form id="form-pesan">
                    <div class="form-group">
                        <label>Name <span class="required">*</span></label>
                        <input type="text" id="nama" placeholder="Type here" required>
                    </div>

                    <div class="form-group">
                        <label>E-mail <span class="required">*</span></label>
                        <input type="email" id="email" placeholder="Type here" required>
                    </div>

                    <div class="form-group">
                        <label>Message <span class="required">*</span></label>
                        <textarea id="pesan" placeholder="Type here" rows="6" required></textarea>
                    </div>

                    <button type="submit" class="btn-primary">Submit</button>
                </form>
            </div>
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

    <!-- Script Form (Mailto) -->
    <script>
        document.getElementById('form-pesan').addEventListener('submit', function (e) {
            e.preventDefault();
            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const pesan = document.getElementById('pesan').value;
            location.href = 'mailto:CilengkoOrchid@gmail.com'
                + '?subject=' + encodeURIComponent('Pesan dari ' + nama)
                + '&body=' + encodeURIComponent(pesan + '\n\n' + nama + ' (' + email + ')');
        });
    </script>

</body>
</html>