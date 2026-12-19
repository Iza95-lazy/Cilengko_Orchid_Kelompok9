@extends('layouts.partner')

@section('title', $product->name . ' - Cilengko Orchid')

@section('content')
            <header class="detail-header">
                <a href="{{ url('/partner-product') }}" class="btn-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>

                <div class="header-content">
                    <span class="badge">{{ explode(',', $product->name)[0] }}</span>
                    <h1>{{ $product->name }}</h1>
                </div>
            </header>

            <main class="product-detail-main">
                @if(session('error'))
                    <div class="alert-danger" style="max-width: 900px; margin: 16px auto 0;">{{ session('error') }}</div>
                @endif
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

                        <!-- KOTAK INFORMASI GROSIR (Hanya muncul untuk partner) -->
                        <div class="b2b-info-box">
                            <p class="b2b-info-text">Minimum Order: 20 pot</p>
                            <p class="b2b-info-subtext">Tersedia stok: {{ $product->stock }} pot</p>
                        </div>

                        @php
    $pendingForThisProduct = \App\Models\Order::where('user_id', auth()->id())
        ->where('payment_status', 'pending')
        ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
        ->first();
                        @endphp

                        @if($pendingForThisProduct)
                                <div class="alert-info" style="margin: 16px 0;">
                                    Anda masih punya order pending untuk produk ini.
                                    <a href="{{ route('payment.show', ['order_code' => $pendingForThisProduct->order_code]) }}"
                                        style="font-weight: 600; text-decoration: underline;">
                                        Lanjutkan pembayaran →
                                    </a>
                                </div>
                        @endif

                        <!-- TOMBOL ADD TO CART GROSIR -->
                        <div class="product-actions">


                            <form action="{{ route('checkout.buy-now', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <input type="hidden" name="qty" value="20">
                                <button type="submit" class="btn btn--green">Buy Now</button>
                            </form>

                            <form action="{{ route('cart.store', $product->id) }}" method="POST" class="add-to-cart-form">
                                @csrf
                                <input type="hidden" name="qty" value="20">
                                <button type="submit" class="btn btn--green">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
                </div>
            </main>

            <section class="tips-trick-section">
                <div class="tips-trick-grid">
                    <article class="info-box">
                        <h3>Tips</h3>
                        <p>Place your Phalaenopsis in bright, indirect light and water only when the potting mix feels slightly dry.
                            Avoid letting excess water sit in the pot so the roots stay healthy and strong.</p>
                    </article>

                    <article class="info-box">
                        <h3>Trick</h3>
                        <p>For longer-lasting blooms, keep temperatures steady and away from direct air-conditioning drafts or harsh
                            midday sun. After flowers fade, trim the spike properly to encourage a fresh growth cycle.</p>
                    </article>
                </div>
            </section>

            <section class="stats-section">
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
            </section>

@endsection