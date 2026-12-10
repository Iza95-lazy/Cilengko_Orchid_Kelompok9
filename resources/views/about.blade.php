<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Cilengko Orchid</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
</head>
<body>

    <header class="navbar wadah">
        <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/Logo.png') }}" alt="Cilengko Orchid"></a>
        <nav class="menu">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}" class="aktif">About</a>
            <a href="{{ url('/catalog') }}">Catalog</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>
        <a href="{{ url('/partner') }}" class="tombol">Partner</a>
    </header>

    <main class="wadah">
        <section class="judul">
            <a href="{{ url('/') }}" class="kembali" aria-label="Kembali ke Home">&#8249;</a>
            <span class="label">About</span>
            <h1>Grace in Every Petal</h1>
            <p>Discover the beauty ready to brighten your days</p>
        </section>

        <section class="galeri">
            <img src="{{ asset('images/petani.png') }}" alt="Petani merawat anggrek">
            <img src="{{ asset('images/hero-greenhouse.png') }}" alt="Rumah kaca Cilengko Orchid">
        </section>

        <p class="deskripsi">
            Cilengko Orchid is a sanctuary for plant lovers and peace seekers alike. Nestled in a cool-breeze highland,
            we are dedicated to cultivating top-quality orchid species with utmost care.
        </p>

        <section class="visi-misi">
            <h2>Our Vision &amp;<br>Mission</h2>
            <div>
                <article>
                    <h3>Visi</h3>
                    <p>To become a leading orchid farming center in Indonesia that is sustainable, innovative, and quality-oriented, while improving the welfare of the surrounding community.</p>
                </article>
                <article>
                    <h3>Misi</h3>
                    <p>Improve orchid production quality through eco-friendly technology and superior-variety research, expand exports to boost farmers' income, and uplift local communities via training, jobs, and environmental awareness.</p>
                </article>
            </div>
        </section>

        <section class="statistik">
            <div><strong>101K</strong><span>Likes</span></div>
            <div><strong>2K</strong><span>Stock</span></div>
            <div><strong>908K</strong><span>Sale</span></div>
        </section>

        <img class="peta" src="{{ asset('images/about/peta.jpg') }}" alt="Peta jangkauan Cilengko Orchid">
    </main>

    <footer>
        <div class="wadah">
            <div class="footer-atas">
                <div>
                    <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/Logo.png') }}" alt="Cilengko Orchid"></a>
                    <div class="sosmed">
                    <a href="#"><img src="{{ asset('images/LinkedinLogo.png') }}" alt="Linkedin"></a>
                    <a href="#"><img src="{{ asset('images/InstagramLogo.png') }}" alt="Instagram"></a>
                    <a href="#"><img src="{{ asset('images/XLogo.png') }}" alt="X"></a>
                    <a href="#"><img src="{{ asset('images/TiktokLogo.png') }}" alt="Tiktok"></a>
                    </div>
                </div>
                <div class="footer-link">
                    <div>
                        <h4>Links</h4>
                        <a href="{{ url('/') }}">Home</a>
                        <a href="{{ url('/about') }}">About</a>
                        <a href="{{ url('/catalog') }}">Catalog</a>
                        <a href="{{ url('/contact') }}">Contact</a>
                    </div>
                    <div>
                        <h4>Find</h4>
                        <a href="#">Shopee</a>
                        <a href="#">Tiktok</a>
                        <a href="#">Instagram</a>
                    </div>
                    <div>
                        <h4>Contact</h4>
                        <span>1-23-4 Sakura, Shibuya-ku,<br>Tokyo 150-0002, Japan</span>
                        <span>CilengkoOrchid@gmail.com</span>
                        <span>+971 4 888 8888</span>
                    </div>
                </div>
            </div>
            <p class="copyright">&copy; 2026 Cilengko, All right reserved</p>
        </div>
    </footer>

</body>
</html>