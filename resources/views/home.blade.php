@extends('layouts.user')

@section('title', 'Home - Cilengko Orchid')

@section('content')
    <header class="hero">
        <h1>Cilengko <span>Orchid</span></h1>

        <form action="{{ url('/catalog') }}" method="GET" class="hero-search-form">
            <div class="search-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, SKU, atau harga">
                <button type="submit" class="search-btn" aria-label="Cari">
                    <img src="{{ asset('images/Search.png') }}" alt="Search">
                </button>
            </div>
        </form>
        <div class="hero-image-wrapper">
            <img src="{{ asset('images/hero-greenhouse.png') }}" alt="Greenhouse">
        </div>
    </header>

    <section class="about-section" id="about-section">
        <div class="about-image">
            <img src="{{ asset('images/petani.png') }}" alt="Petani">
        </div>
        <div class="about-content">
            <span class="badge">About</span>
            <h2>Expertly nurtured by seasoned growers</h2>
            <p>Cilengko Orchid is a sanctuary for plant lovers and peace seekers alike. Nestled in a cool-breeze highland,
                we are dedicated to cultivating top-quality orchid species with utmost care.</p>
            <a href="{{ url('/about') }}" class="btn-primary">More</a>
        </div>
    </section>

    <section class="catalog-section" id="catalog-section">
        <div class="catalog-info">
            <span class="badge">Catalog</span>
            <h2>Grace in<br>Every Petal</h2>
            <p>Discover the beauty ready to brighten your days</p>
            <a href="{{ url('/catalog') }}" class="btn-primary">More</a>
        </div>

        <div class="catalog-grid">
            @foreach ($featuredProducts as $product)
                <div class="product-card">
                    <div class="product-image-wrap"
                        style="border-radius: 24px; overflow: hidden; margin-bottom: 16px; height: 350px;">
                        <img src="{{ asset('images/anggrek-putih.png') }}" alt="{{ $product->name }}"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3 style="font-size: 24px; font-weight: 500; margin-bottom: 8px;">{{ $product->name }}</h3>
                    <p style="font-size: 16px; color: #6B7280;">Catch a glimpse of our serene</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="review-section" id="review-section">
        <div class="reviews-list" id="reviewsList">
            @if($reviews->isEmpty())
                <div class="review-card card-top">
                    <p class="review-text">Belum ada ulasan. Jadilah yang pertama memberikan ulasan!</p>
                </div>
            @else
                <div class="review-card card-top" id="reviewCardTop"></div>
                <div class="review-card card-bottom" id="reviewCardBottom"></div>
            @endif
        </div>

        @auth
            <div class="review-form-container">
                @if (session('review_success'))
                    <div class="review-alert review-alert--success">{{ session('review_success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="review-alert review-alert--error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <h2>Add Review</h2>
                <p class="review-identity">
                    Mengulas sebagai <strong>{{ auth()->user()->name }}</strong>
                    <span>({{ auth()->user()->email }})</span>
                </p>
                <p class="review-identity__hint">
                    Ulasan akan tercatat atas nama akun Anda dan ditinjau admin sebelum tampil.
                </p>
                <form action="{{ route('review.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="review-role">Role <span class="required">*</span></label>
                        <input type="text" id="review-role" name="role" value="{{ old('role') }}" placeholder="Type here"
                            required maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="review-message">Message <span class="required">*</span></label>
                        <input type="text" id="review-message" name="isi_ulasan" value="{{ old('isi_ulasan') }}"
                            placeholder="Type here" required maxlength="1000">
                    </div>
                    <div class="form-group">
                        <label>Rating <span class="required">*</span></label>
                        <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 5) }}">
                        <div class="rating-input" aria-label="Pilih rating 1 sampai 5 bintang">
                            @for ($i = 1; $i <= 5; $i++)
                                <div class="star {{ $i <= (int) old('rating', 5) ? 'active' : '' }}" data-value="{{ $i }}"
                                    role="button" tabindex="0" aria-label="{{ $i }} bintang"></div>
                            @endfor
                        </div>
                    </div>
                    <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">Submit</button>
                </form>
            </div>
        @else
            <div class="review-form-container review-login-card">
                <h2>Add Review</h2>
                <p class="review-login-card__text">
                    Ulasan hanya bisa ditulis oleh pengguna yang sudah masuk, sehingga identitas pengulas dapat
                    diverifikasi.
                </p>
                <a href="{{ route('login') }}" class="btn-primary">Masuk sebagai Partner</a>
            </div>
        @endauth
    </section>

    <section class="faq-section" id="faq-section">
        <div class="faq-info">
            <span class="badge">FAQ's</span>
            <h2>Frequently Asked Question</h2>
        </div>
        <div class="faq-list">
            <div class="faq-item active">
                <div class="faq-header">
                    <h3>Apakah bisa membeli langsung di website?</h3>
                    <div class="faq-icon">−</div>
                </div>
                <div class="faq-answer">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat.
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

    <section class="bottom-banner">
        <div class="banner-img">
            <img src="{{ asset('images/petani-footer.png') }}" alt="Petani">
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.querySelector('.hero form');
            const input = document.querySelector('.hero input[name="search"]');
            if (!form || !input) return;

            const sectionMap = {
                'about': 'about-section', 'tentang': 'about-section',
                'catalog': 'catalog-section', 'katalog': 'catalog-section',
                'produk': 'catalog-section', 'anggrek': 'catalog-section',
                'review': 'review-section', 'ulasan': 'review-section',
                'faq': 'faq-section', 'faqs': 'faq-section', 'pertanyaan': 'faq-section',
                'contact': 'contact-section', 'kontak': 'contact-section'
            };

            form.addEventListener('submit', function (e) {
                const keyword = input.value.trim().toLowerCase();
                if (!keyword) return;

                const targetId = sectionMap[keyword];
                if (targetId) {
                    const el = document.getElementById(targetId);
                    if (el) {
                        e.preventDefault();
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        return;
                    }
                }
            });
        })();
    </script>

    <script>
        (function () {
            const ratingInput = document.getElementById('ratingInput');
            const ratingStars = document.querySelectorAll('.rating-input .star');

            if (ratingInput && ratingStars.length) {
                const setRating = (value) => {
                    const rating = Math.min(5, Math.max(1, Number(value) || 5));
                    ratingInput.value = rating;
                    ratingStars.forEach((star) => {
                        star.classList.toggle('active', Number(star.dataset.value) <= rating);
                    });
                };

                ratingStars.forEach((star) => {
                    star.addEventListener('click', () => setRating(star.dataset.value));
                    star.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            setRating(star.dataset.value);
                        }
                    });
                });

                setRating(ratingInput.value);
            }
        })();

        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', () => {
                const isActive = item.classList.contains('active');

                document.querySelectorAll('.faq-item').forEach(i => {
                    i.classList.remove('active');
                    i.querySelector('.faq-icon').textContent = '+';
                    i.querySelector('.faq-answer').style.display = 'none';
                });

                if (!isActive) {
                    item.classList.add('active');
                    item.querySelector('.faq-icon').textContent = '−';
                    item.querySelector('.faq-answer').style.display = 'block';
                }
            });
        });
    </script>

    @if($reviews->isNotEmpty())
        <script>
            (function () {
                // Data ulasan dari database dikirim ke JS via JSON
                const reviews = @json($reviews);

                const cardTop = document.getElementById('reviewCardTop');
                const cardBottom = document.getElementById('reviewCardBottom');

                if (!reviews.length || !cardTop || !cardBottom) return;

                let idxTop = 0;
                let idxBottom = reviews.length > 1 ? 1 : 0;

                function renderCard(el, review) {
                    const rating = Number(review.rating) || 5;
                    const avatar = (review.nama_pelanggan || '?').trim().charAt(0).toUpperCase();

                    let starsHtml = '';
                    for (let i = 1; i <= 5; i++) {
                        starsHtml += `<div class="star ${i <= rating ? '' : 'star--empty'}"></div>`;
                    }

                    const replyHtml = review.admin_reply
                        ? `<div class="review-reply">
                                                   <strong>Balasan Cilengko Orchid:</strong>
                                                   <span>${review.admin_reply}</span>
                                               </div>`
                        : '';

                    el.innerHTML = `
                                            <div class="review-header">
                                                <div class="review-avatar" aria-hidden="true">${avatar}</div>
                                                <div>
                                                    <h4>${review.nama_pelanggan ?? ''}</h4>
                                                    <span>${review.role || 'Pelanggan'}</span>
                                                </div>
                                            </div>
                                            <p class="review-text">${review.isi_ulasan ?? ''}</p>
                                            <div class="stars" aria-label="Rating ${rating} dari 5 bintang">${starsHtml}</div>
                                            ${replyHtml}
                                        `;
                }

                function updateCards() {
                    renderCard(cardTop, reviews[idxTop]);
                    renderCard(cardBottom, reviews[idxBottom]);
                }

                updateCards();

                // Rotasi tiap 4 detik
                setInterval(() => {
                    idxTop = (idxTop + 1) % reviews.length;
                    idxBottom = (idxBottom + 1) % reviews.length;
                    updateCards();
                }, 4000);
            })();
        </script>
    @endif
@endpush