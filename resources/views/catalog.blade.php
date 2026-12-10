@extends('layouts.app2')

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
                <div class="search-btn">
                    <img src="{{ asset('images/Search.png') }}" alt="Search">
                </div>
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
                    <a href="{{ url('/catalog/detail') }}" class="btn-see-more">See more</a>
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