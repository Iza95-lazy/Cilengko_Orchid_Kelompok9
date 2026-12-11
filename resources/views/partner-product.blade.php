@extends('layouts.app')

@section('title', 'Catalog - Cilengko Orchid')

@section('content')
    <header class="catalog-header">
        <a href="/" class="btn-back" aria-label="Kembali ke Home">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </a>

        <div class="header-content">
            <span class="badge">Catalog</span>
            <h1>Grace in Every Petal</h1>
            <p>Discover the beauty ready to brighten your days</p>

            <div class="search-bar">
                <input type="text" id="search-input" placeholder="Find your orchid" aria-label="Cari anggrek">
                <button type="button" class="search-btn">
                    <!-- SVG Search Icon (Putih) -->
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11" cy="11" r="7" stroke="#FFFFFF" stroke-width="2.5"/>
                        <path d="M16.5 16.5L21 21" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="catalog-main">
        <div class="catalog-grid" id="catalog-grid">
            @for ($i = 0; $i < 9; $i++)
            <article class="catalog-card">
                <div class="card-image">
                    <img src="{{ asset('images/anggrek-putih.png') }}" alt="Anggrek Phalaenopsis">
                </div>
                <div class="card-content">
                    <h3>Phalaenopsis, Lorem ipsum</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
                    <a href="{{ url('/partner/cart') }}" class="btn-see-more">See more</a>
                </div>
            </article>
            @endfor
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.getElementById('search-input').addEventListener('input', function () {
            const kata = this.value.toLowerCase();
            const cards = document.querySelectorAll('.catalog-card');
            
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(kata)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
@endpush