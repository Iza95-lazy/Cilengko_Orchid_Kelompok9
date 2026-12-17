@extends('layouts.user')

@section('title', 'Detail Phalaenopsis - Cilengko Orchid')

@section('content')
    <header class="detail-header">
        <a href="{{ url('/catalog') }}" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </a>
        
        <div class="header-content">
            <span class="badge">Phalaenopsis</span>
            <h1>Phalaenopsis, Classic White Elegance</h1>
        </div>
    </header>

    <main class="product-detail-main">
        <div class="product-split">
            <div class="product-image-container">
            <img src="{{ $product->catalog && $product->catalog->gambar
            ? asset('images/' . $product->catalog->gambar)
        : asset('images/anggrek-putih.png') }}" alt="{{ $product->name }}">
            </div>

            <div class="product-info-container">
                <h2>{{ $product->name }}</h2>
                <h3 class="product-price-detail">
                            Rp{{ number_format($product->price, 0, ',', '.') }} <span>/ pot</span>
                        </h3>
                        <p class="product-sku-detail">SKU: {{ $product->sku }}</p>

                        <p class="product-desc">
                            {{ $product->catalog->deskripsi ?? 'Deskripsi belum tersedia untuk produk ini.' }}
                        </p>
                
                <div class="product-actions">
                    <a href="#" class="btn-social">Tiktok</a>
                    <a href="#" class="btn-social">Shopee</a>
                </div>
            </div>
        </div>
    </main>

    <section class="tips-trick-section">
        <div class="tips-trick-grid">
            <article class="info-box">
                <h3>Tips</h3>
                <p>Place your Phalaenopsis in bright, indirect light and water only when the potting mix feels slightly dry. Avoid letting excess water sit in the pot so the roots stay healthy and strong.</p>
            </article>
            
            <article class="info-box">
                <h3>Trick</h3>
                <p>For longer-lasting blooms, keep temperatures steady and away from direct air-conditioning drafts or harsh midday sun. After flowers fade, trim the spike properly to encourage a fresh growth cycle.</p>
            </article>
        </div>
    </section>

    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-number">1K</span>
                <span class="stat-label">Likes</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $product->stock }}</span>
                <span class="stat-label">Stock</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">22K</span>
                <span class="stat-label">Sale</span>
            </div>
        </div>
    </section>
@endsection