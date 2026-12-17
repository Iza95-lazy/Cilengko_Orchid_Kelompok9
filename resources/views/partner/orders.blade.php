@extends('layouts.partner')

@section('title', 'My Orders - Cilengko Orchid')

@section('content')
<div class="orders-page-wrapper">

    <!-- Page Header -->
    <div class="page-header">
        <span class="page-header__badge">Partner orders</span>
        <h1 class="page-header__title">My Orders</h1>
        <p class="page-header__subtitle">Lacak status pesanan dan pengiriman anggrek Anda.</p>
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
                                    'paid'    => ['label' => 'Pembayaran Lunas',   'class' => 'badge-status--success'],
                                    'failed'  => ['label' => 'Pembayaran Gagal',   'class' => 'badge-status--danger'],
                                ];
                                $shippingBadge = [
                                    'pending'   => ['label' => 'Belum Dikirim',  'class' => 'badge-status--muted'],
                                    'shipped'   => ['label' => 'Dalam Pengiriman','class' => 'badge-status--info'],
                                    'delivered' => ['label' => 'Diterima',        'class' => 'badge-status--success'],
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
                                <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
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
                                <a href="{{ route('payment', ['order_code' => $order->order_code]) }}" class="btn btn--green">Lanjut Bayar</a>
                            @endif
                            <a href="{{ route('partner.order.detail', $order->id) }}" class="btn btn--dark">Lihat Detail</a>
                            <a href="{{ route('partner.orders') }}" class="btn btn--dark">Refresh Status</a>
                            <a href="{{ route('partner.orders.tracking', $order->id) }}" class="btn btn--dark">Lacak Pesanan</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-orders">
            <h3>Belum ada pesanan.</h3>
            <p>Yuk mulai belanja anggrek grosir pertamamu!</p>
            <a href="{{ url('/partner-product') }}" class="btn btn--green">Mulai Belanja</a>
        </div>
    @endif

</div>
@endsection