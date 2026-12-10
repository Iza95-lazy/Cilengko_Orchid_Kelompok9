<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Cilengko Orchid</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
</head>
<body>

    <header class="navbar wadah">
        <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/Logo.png') }}" alt="Cilengko Orchid"></a>
        <nav class="menu">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/catalog') }}">Catalog</a>
            <a href="{{ url('/contact') }}" class="aktif">Contact</a>
        </nav>
        <a href="{{ url('/partner') }}" class="tombol">Partner</a>
    </header>

    <main class="wadah">
        <section class="judul">
            <span class="label">Get in Touch</span>
            <h1>Phalaenopsis, Lorem ipsum dolor</h1>
            <div class="kontak">
                <a href="#">Instagram</a>
                <a href="#">WhatsApp</a>
                <a href="#">LinkedIn</a>
            </div>
        </section>

        <section class="isi">
            <div class="pemilik">
                <img src="{{ asset('images/owner.jpg') }}" alt="Foto pemilik CV Cilengko Farm">
                <h2>Kim Haerin</h2>
                <p>Owner, CV Cilengko Farm</p>
            </div>

            <form id="form-pesan">
                <h2>Send Message</h2>
                <label for="nama">Name <span>*</span></label>
                <input type="text" id="nama" placeholder="Type here" required>
                <label for="email">E-mail <span>*</span></label>
                <input type="email" id="email" placeholder="Type here" required>
                <label for="pesan">Message <span>*</span></label>
                <textarea id="pesan" placeholder="Type here" required></textarea>
                <button type="submit">Submit</button>
            </form>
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
        // Membuka aplikasi email berisi pesan yang diketik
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