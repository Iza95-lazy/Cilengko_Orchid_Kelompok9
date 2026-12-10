<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Phalaenopsis - Cilengko Orchid</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog-detail.css') }}">
</head>
<body>

    <header class="navbar wadah">
        <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/Logo.png') }}" alt="Cilengko Orchid"></a>
        <nav class="menu">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/catalog') }}" class="aktif">Catalog</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>
        <a href="{{ url('/partner') }}" class="tombol">Partner</a>
    </header>

    <main class="wadah">
        <section class="judul">
            <a href="{{ url('/catalog') }}" class="kembali" aria-label="Kembali ke Catalog">&#8249;</a>
            <span class="label">Phalaenopsis</span>
            <h1>Phalaenopsis, Classic White Elegance</h1>
        </section>

        <section class="produk">
            <img src="{{ asset('images/anggrek-putih.png') }}" alt="Anggrek Phalaenopsis putih">
            <div>
                <h2>Phalaenopsis, Classic White Elegance</h2>
                <p>Phalaenopsis orchids are beloved for their graceful, long-lasting blooms and effortless indoor charm. Grown with care and sustainable practices, each stem brings refined natural beauty to homes, gifts, and modern spaces.</p>
                <div class="aksi">
                    <button type="button" class="suka" aria-label="Suka" aria-pressed="false"
                        onclick="this.setAttribute('aria-pressed', this.getAttribute('aria-pressed') !== 'true')">&#9825;</button>
                    <a href="#">Tiktok</a>
                    <a href="#">Shopee</a>
                </div>
            </div>
        </section>

        <section class="info">
            <article>
                <h3>Tips</h3>
                <p>Place your Phalaenopsis in bright, indirect light and water only when the potting mix feels slightly dry. Avoid letting excess water sit in the pot so the roots stay healthy and strong.</p>
            </article>
            <article>
                <h3>Trick</h3>
                <p>For longer-lasting blooms, keep temperatures steady and away from direct air-conditioning drafts or harsh midday sun. After flowers fade, trim the spike properly to encourage a fresh growth cycle.</p>
            </article>
        </section>

        <section class="statistik">
            <div><strong>1K</strong><span>Likes</span></div>
            <div><strong>100</strong><span>Stock</span></div>
            <div><strong>22K</strong><span>Sale</span></div>
        </section>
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