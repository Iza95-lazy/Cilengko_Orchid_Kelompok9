@extends('layouts.partner')

@section('title', 'Partner Dashboard - Cilengko Orchid')

@section('content')
<div class="partner-dashboard">

    <!-- HERO -->
    <section class="pd-hero">
        <div class="pd-hero__content">
            <span class="pd-badge">Partner Space</span>
            <h1 class="pd-hero__title">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="pd-hero__subtitle">
                Ini adalah halaman utama Partner Cilengko Orchid. Kelola pesanan wholesale, pantau status, dan jelajahi koleksi anggrek terbaru.
            </p>

            <div class="pd-hero__actions">
                <a href="{{ url('/partner-product') }}" class="pd-btn pd-btn--green">Mulai Belanja</a>
                <a href="{{ route('partner.orders') }}" class="pd-btn pd-btn--dark">Cek Pesanan</a>
                <a href="{{ route('partner.profile') }}" class="pd-btn pd-btn--outline">Edit Profil</a>
            </div>
        </div>
    </section>

    <!-- QUICK STATS -->
    <section class="pd-stats">
        <div class="pd-stat-card">
            <span class="pd-stat-card__label">Total Pesanan</span>
            <span class="pd-stat-card__value">{{ $totalOrders ?? 0 }}</span>
            <span class="pd-stat-card__hint">Sepanjang waktu</span>
        </div>
        <div class="pd-stat-card">
            <span class="pd-stat-card__label">Menunggu Pembayaran</span>
            <span class="pd-stat-card__value">{{ $pendingPayments ?? 0 }}</span>
            <span class="pd-stat-card__hint">Perlu tindakan</span>
        </div>
        <div class="pd-stat-card">
            <span class="pd-stat-card__label">Pesanan Diproses</span>
            <span class="pd-stat-card__value">{{ $processingOrders ?? 0 }}</span>
            <span class="pd-stat-card__hint">Sedang disiapkan</span>
        </div>
        <div class="pd-stat-card">
            <span class="pd-stat-card__label">Total Belanja</span>
            <span class="pd-stat-card__value">Rp{{ number_format($totalSpent ?? 0, 0, ',', '.') }}</span>
            <span class="pd-stat-card__hint">Semua transaksi</span>
        </div>
    </section>

    <!-- GRID: RECENT ORDERS + QUICK LINKS -->
    <section class="pd-grid">
        <div class="pd-panel">
            <div class="pd-panel__head">
                <h2 class="pd-panel__title">Pesanan Terbaru</h2>
                <a href="{{ route('partner.orders') }}" class="pd-link">Lihat semua &rarr;</a>
            </div>

            @forelse ($recentOrders ?? [] as $order)
                <div class="pd-order-row">
                    <div>
                        <div class="pd-order-row__id">#{{ $order->id }}</div>
                        <div class="pd-order-row__date">{{ $order->created_at?->format('d M Y') }}</div>
                    </div>
                    <div class="pd-order-row__status pd-status--{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </div>
                    <div class="pd-order-row__total">
                        Rp{{ number_format($order->total, 0, ',', '.') }}
                    </div>
                </div>
            @empty
                <p class="pd-empty">Belum ada pesanan. Yuk mulai belanja anggrek pertama Anda!</p>
            @endforelse
        </div>

        <div class="pd-panel">
            <div class="pd-panel__head">
                <h2 class="pd-panel__title">Akses Cepat</h2>
            </div>
            <div class="pd-quick-links">
                <a href="{{ url('/partner-product') }}" class="pd-quick-link">
                    <span>Katalog Anggrek</span>
                    <span class="pd-quick-link__arrow">&rarr;</span>
                </a>
                <a href="{{ route('cart.index') }}" class="pd-quick-link">
                    <span>Keranjang</span>
                    <span class="pd-quick-link__arrow">&rarr;</span>
                </a>
                <a href="{{ route('partner.profile') }}" class="pd-quick-link">
                    <span>Profil Bisnis</span>
                    <span class="pd-quick-link__arrow">&rarr;</span>
                </a>
                <a href="{{ url('/contact') }}" class="pd-quick-link">
                    <span>Hubungi Tim Kami</span>
                    <span class="pd-quick-link__arrow">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection