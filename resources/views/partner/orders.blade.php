@extends('layouts.partner')

@section('title', 'My Orders - Cilengko Orchid')

@section('content')
@php
    $hasActiveFilter = ($search ?? '') !== ''
        || ($status ?? '') !== ''
        || ($paymentStatus ?? '') !== ''
        || ($orderStatus ?? '') !== '';
@endphp
<div class="orders-page-wrapper">

    <!-- Page Header -->
    <div class="page-header">
        <span class="page-header__badge">Partner orders</span>
        <h1 class="page-header__title">My Orders</h1>
        <p class="page-header__subtitle">Lacak status pesanan dan pengiriman anggrek Anda.</p>
    </div>

    <!-- Search & Filter -->
    <div class="orders-toolbar">
        <form action="{{ route('partner.orders') }}" method="GET" class="orders-filter-form" role="search">
            <div class="orders-search-field">
                <label for="orders-search" class="orders-filter-label">Cari pesanan</label>
                <input
                    type="text"
                    id="orders-search"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Kode pesanan, nama produk, atau nama bisnis"
                    class="orders-search-input"
                >
            </div>

            <div class="orders-status-field">
                <label for="orders-status" class="orders-filter-label">Status pesanan</label>
                <select id="orders-status" name="status" class="orders-status-select">
                    <option value="">Semua status</option>
                    <option value="pending_payment" @selected(($status ?? '') === 'pending_payment')>Menunggu Pembayaran</option>
                    <option value="processing" @selected(($status ?? '') === 'processing')>Sedang Diproses</option>
                    <option value="shipped" @selected(($status ?? '') === 'shipped')>Dalam Pengiriman</option>
                    <option value="delivered" @selected(($status ?? '') === 'delivered')>Diterima</option>
                    <option value="cancelled" @selected(($status ?? '') === 'cancelled')>Dibatalkan</option>
                </select>
            </div>

            <div class="orders-filter-actions">
                <button type="submit" class="btn btn--green orders-filter-submit">Terapkan</button>
                @if($hasActiveFilter)
                    <a href="{{ route('partner.orders') }}" class="orders-filter-reset">Reset</a>
                @endif
            </div>
        </form>

        @if($orders->total() > 0)
            <p class="orders-result-info">
                Menampilkan {{ $orders->firstItem() }}&ndash;{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
            </p>
        @endif
    </div>

    @if($orders->count() > 0)
        <div class="orders-list">
            @foreach($orders as $order)
                <div class="order-card">
                    <!-- Header -->
                    <div class="order-card__head">
                        <div class="order-card__id">
                            <p class="order-id">{{ $order->order_code }}</p>
                            <p class="order-date">{{ $order->created_at->format('d M Y') }}</p>
                        </div>

                        <div class="order-status-badges">
                            @php
                                $paymentBadge = [
                                    'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'badge-status--warning'],
                                    'pending_verification' => ['label' => 'Menunggu Pembayaran', 'class' => 'badge-status--warning'],
                                    'paid' => ['label' => 'Pembayaran Lunas', 'class' => 'badge-status--success'],
                                    'failed' => ['label' => 'Pembayaran Gagal', 'class' => 'badge-status--danger'],
                                    'cancelled' => ['label' => 'Pembayaran Dibatalkan', 'class' => 'badge-status--danger'],
                                    'refunded' => ['label' => 'Dana Dikembalikan', 'class' => 'badge-status--info'],
                                ];
                                $shippingBadge = [
                                    'pending' => ['label' => 'Belum Dikirim', 'class' => 'badge-status--muted'],
                                    'processing' => ['label' => 'Sedang Diproses', 'class' => 'badge-status--warning'],
                                    'shipped' => ['label' => 'Dalam Pengiriman', 'class' => 'badge-status--info'],
                                    'delivered' => ['label' => 'Diterima', 'class' => 'badge-status--success'],
                                    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'badge-status--danger'],
                                ];
                            @endphp

                            <span class="badge-status {{ $paymentBadge[$order->payment_status]['class'] ?? 'badge-status--muted' }}">
                                {{ $paymentBadge[$order->payment_status]['label'] ?? $order->payment_status }}
                            </span>
                            <span class="badge-status {{ $shippingBadge[$order->order_status]['class'] ?? 'badge-status--muted' }}">
                                {{ $shippingBadge[$order->order_status]['label'] ?? $order->order_status }}
                            </span>
                        </div>
                    </div>

                    <div class="summary-divider"></div>

                    <!-- Item Produk -->
                    <div class="order-items">
                        @foreach($order->items as $item)
                            <div class="order-item-row">
                                <span>{{ $item->quantity }} A- {{ $item->product_name }}</span>
                                <span>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="summary-divider"></div>

                    <!-- Footer -->
                    <div class="order-card__foot">
                        <div class="order-total">
                            <span class="order-total-label">Total</span>
                            <span class="order-total-value">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="order-actions">
                            @if($order->payment_status === 'pending')
                                <a href="{{ route('payment.show', ['order_code' => $order->order_code]) }}" class="btn btn--green">Lanjut Bayar</a>
                            @endif
                            <a href="{{ route('partner.order.detail', $order->id) }}" class="btn btn--dark">Lihat Detail</a>
                            <a href="{{ request()->fullUrl() }}" class="btn btn--dark">Refresh Status</a>
                            <a href="{{ route('partner.orders.tracking', $order->id) }}" class="btn btn--dark">Lacak Pesanan</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($orders->hasPages())
            <div class="catalog-pagination orders-pagination">
                {{-- Tombol Previous --}}
                @if($orders->onFirstPage())
                    <span class="page-btn disabled">&laquo; Prev</span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}" class="page-btn">&laquo; Prev</a>
                @endif

                {{-- Info Halaman --}}
                <span class="page-info">
                    Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}
                </span>

                {{-- Tombol Next --}}
                @if($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}" class="page-btn">Next &raquo;</a>
                @else
                    <span class="page-btn disabled">Next &raquo;</span>
                @endif
            </div>
        @endif
    @else
        <div class="empty-orders">
            @if($hasActiveFilter)
                <h3>Tidak ada pesanan yang cocok.</h3>
                <p>Coba ubah kata kunci pencarian atau filter status pesanan.</p>
                <a href="{{ route('partner.orders') }}" class="btn btn--green">Reset Filter</a>
            @else
                <h3>Belum ada pesanan.</h3>
                <p>Yuk mulai belanja anggrek grosir pertamamu!</p>
                <a href="{{ url('/partner-product') }}" class="btn btn--green">Mulai Belanja</a>
            @endif
        </div>
    @endif

</div>
@endsection
