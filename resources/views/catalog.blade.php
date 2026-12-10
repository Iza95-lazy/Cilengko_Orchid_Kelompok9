<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog - Cilengko Orchid</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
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
            <a href="{{ url('/') }}" class="kembali" aria-label="Kembali ke Home">&#8249;</a>
            <span class="label">Catalog</span>
            <h1>Grace in Every Petal</h1>
            <p>Discover the beauty ready to brighten your days</p>

            <form class="cari" onsubmit="return false">
                <input type="search" id="cari" placeholder="Find your orchid" aria-label="Cari anggrek">
                <button type="submit" aria-label="Cari">
                    <img src="{{ asset('images/Search.png') }}" alt="">
                </button>
            </form>
        </section>

        <section class="daftar">
            @for ($i = 0; $i < 9; $i++)
                <article class="kartu">
                    <img src="{{ asset('images/anggrek-putih.png') }}" alt="Anggrek Phalaenopsis">
                    <h3>Phalaenopsis, Lorem ipsum</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
                    <a href="{{ url('/catalog/detail') }}">See more</a>
                </article>
            @endfor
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

    <script>
        // Menyaring kartu sesuai kata yang diketik
        document.getElementById('cari').addEventListener('input', function () {
            const kata = this.value.toLowerCase();
            document.querySelectorAll('.kartu').forEach(function (kartu) {
                kartu.hidden = !kartu.textContent.toLowerCase().includes(kata);
            });
        });
    </script>

</body>
</html>