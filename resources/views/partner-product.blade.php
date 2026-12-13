@extends('layouts.app')

@section('title', 'Catalog - Cilengko Orchid')

@section('content')
    <header class="catalog-header">
        <a href="/partner" class="btn-back" aria-label="Kembali ke Home">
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

            <form action="{{ url('/catalog') }}" method="GET">
                    <div class="filter-sort-wrapper">
                    <!-- Filter Tabs -->
                        <div class="filter-tabs">
                            <button type="submit" name="filter" value=""
                                class="filter-btn {{ !request('filter') ? 'active' : '' }}">Semua</button>
                            <button type="submit" name="filter" value="ready_stock"
                                class="filter-btn {{ request('filter') == 'ready_stock' ? 'active' : '' }}">Stok Tersedia</button>
                        </div>

                    <!-- Dropdown Sort -->
                        <select name="sort" onchange="this.form.submit()" class="sort-select">
                            <option value="">Urutkan: Terbaru</option>
                            <option value="harga_terendah" {{ request('sort') == 'harga_terendah' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="harga_tertinggi" {{ request('sort') == 'harga_tertinggi' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>

                    </div>

                    <!-- Simpan filter yang aktif saat melakukan search -->
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                </form>
        </div>
    </header>

    <main class="catalog-main">
        <div class="catalog-grid" id="catalog-grid">
            @forelse ($products as $product)
                    <div class="product-card">
                        <div class="product-image-wrap">
                            <!-- Gunakan placeholder dulu, nanti bisa diganti dengan $product->image -->
                            <img src="{{ asset('images/anggrek-putih.png') }}" alt="{{ $product->name }}" class="product-image">
                        </div>

                        <h3 class="product-title">{{ $product->name }}</h3>
                        <p class="product-sku">SKU: {{ $product->sku }}</p>
                        <p class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }} /pot</p>

                        <div class="product-actions">
                            <a href="{{ route('partner.product.detail', $product->id) }}" class="btn-add-cart">View Details</a>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <h3>Tidak ada anggrek yang ditemukan.</h3>
                        <p>Coba cari dengan kata kunci lain.</p>
                    </div>
            @endforelse
        </div>

        {{-- @var \Illuminate\Pagination\LengthAwarePaginator $products --}}
        @if ($products->hasPages())
            <div class="catalog-pagination">
                {{-- Tombol Previous --}}
                @if ($products->onFirstPage())
                    <span class="page-btn disabled">&laquo; Prev</span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="page-btn">&laquo; Prev</a>
                @endif

                {{-- Info Halaman --}}
                <span class="page-info">
                    Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}
                </span>

                {{-- Tombol Next --}}
                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="page-btn">Next &raquo;</a>
                @else
                    <span class="page-btn disabled">Next &raquo;</span>
                @endif
            </div>
            @endif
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