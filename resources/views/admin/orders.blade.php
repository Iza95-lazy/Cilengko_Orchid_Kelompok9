@extends('layouts.admin')

@section('title', 'Daftar Pesanan')
@section('breadcrumb', 'Pesanan')

@section('content')
@php
    $hasActiveFilter = $search !== '' || $paymentStatus !== '' || $orderStatus !== '';
@endphp

<section class="page-head">
    <div>
        <p class="page-head__eyebrow">Kelola Pesanan</p>
        <h1 class="page-head__title">Pesanan Masuk</h1>
        <p class="page-head__subtitle">Validasi pembayaran dan update status pengiriman pesanan partner.</p>
    </div>
</section>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-danger">{{ session('error') }}</div>
@endif

<article class="panel-card">
    <form action="{{ route('admin.orders') }}" method="GET" class="admin-filter-form" role="search">
        <div class="table-search admin-filter-search">
            <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="search" value="{{ $search }}" class="table-search__input"
                placeholder="Cari kode, bisnis, kontak, atau produk..." aria-label="Cari pesanan">
        </div>

        <select name="payment_status" class="admin-filter-select" aria-label="Filter status pembayaran">
            <option value="">Semua pembayaran</option>
            <option value="pending" @selected($paymentStatus === 'pending')>Menunggu pembayaran</option>
            <option value="paid" @selected($paymentStatus === 'paid')>Lunas</option>
            <option value="refunded" @selected($paymentStatus === 'refunded')>Dikembalikan (refund)</option>
            <option value="cancelled" @selected($paymentStatus === 'cancelled')>Dibatalkan</option>
            <option value="failed" @selected($paymentStatus === 'failed')>Gagal</option>
        </select>

        <select name="order_status" class="admin-filter-select" aria-label="Filter status pengiriman">
            <option value="">Semua pengiriman</option>
            <option value="pending" @selected($orderStatus === 'pending')>Belum dikirim</option>
            <option value="shipped" @selected($orderStatus === 'shipped')>Dikirim</option>
            <option value="delivered" @selected($orderStatus === 'delivered')>Diterima</option>
            <option value="cancelled" @selected($orderStatus === 'cancelled')>Dibatalkan</option>
        </select>

        <button type="submit" class="btn-primary-green admin-filter-submit">
            <i class="ph ph-funnel" aria-hidden="true"></i>
            <span>Filter</span>
        </button>

        @if($hasActiveFilter)
            <a href="{{ route('admin.orders') }}" class="admin-filter-reset">Reset filter</a>
        @endif
    </form>

    <div class="catalog-table-wrap">
        <table class="catalog-table">
            <thead>
                <tr>
                    <th>Kode Order</th>
                    <th>Nama Bisnis</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Pengiriman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="catalog-row">
                        <td>
                            <strong>{{ $order->order_code }}</strong>
                        </td>
                        <td>
                            {{ $order->business_name }}
                            <br><small>{{ $order->contact_person }}</small>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></td>
                        <td>
                            @if(in_array($order->payment_status, ['pending', 'pending_verification']))
                                <span class="status-badge status-badge--draft">
                                    <span class="status-badge__dot"></span> Menunggu
                                </span>
                            @elseif($order->payment_status === 'paid')
                                <span class="status-badge status-badge--active">
                                    <span class="status-badge__dot"></span> Lunas
                                </span>
                            @elseif($order->payment_status === 'refunded')
                                <span class="status-badge status-badge--danger">Dikembalikan</span>
                            @elseif($order->payment_status === 'cancelled')
                                <span class="status-badge status-badge--danger">Dibatalkan</span>
                            @else
                                <span class="status-badge status-badge--danger">Gagal</span>
                            @endif
                        </td>
                        <td>
                            @if(in_array($order->order_status, ['pending', 'menunggu_validasi']))
                                <span>Belum Dikirim</span>
                            @elseif($order->order_status === 'diproses')
                                <span>Diproses</span>
                            @elseif(in_array($order->order_status, ['shipped', 'dikirim']))
                                <span>Dikirim</span>
                            @elseif(in_array($order->order_status, ['delivered', 'selesai']))
                                <span>Diterima</span>
                            @elseif($order->order_status === 'cancelled')
                                <span>Dibatalkan</span>
                            @else
                                <span>-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.order.detail', $order->id) }}" class="action-icon-btn" title="Detail">
                                <i class="ph ph-eye"></i>
                            </a>
                            <a href="{{ route('admin.orders.tracking', $order->id) }}" class="action-icon-btn" title="Lacak pengiriman">
                                <i class="ph ph-truck"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding: 40px; color:#9CA3AF;">
                            @if($hasActiveFilter)
                                Tidak ada pesanan yang cocok dengan filter atau pencarian.
                                <a href="{{ route('admin.orders') }}"
                                    style="color: #1E1E1E; font-weight: 600; text-decoration: underline; margin-left: 4px;">
                                    Reset filter
                                </a>
                            @else
                                Belum ada pesanan masuk.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="catalog-footer">
        <span class="catalog-footer__info">
            @if($orders->total() > 0)
                Menampilkan {{ $orders->firstItem() }}&ndash;{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
            @else
                Menampilkan 0 pesanan
            @endif
        </span>
        @include('admin.partials.pagination', ['paginator' => $orders, 'label' => 'Navigasi halaman pesanan'])
    </div>
</article>
@endsection
