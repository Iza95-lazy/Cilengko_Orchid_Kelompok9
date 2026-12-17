@extends('layouts.admin')

@section('title', 'Daftar Pesanan')
@section('breadcrumb', 'Pesanan')

@section('content')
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
                            @else
                                <span class="status-badge status-badge--draft">Gagal</span>
                            @endif
                        </td>
                        <td>
                            @if($order->order_status === 'diproses')
                               <span>Diproses</span>
                            @elseif($order->order_status === 'pending')
                                <span>Belum Dikirim</span>
                            @elseif(in_array($order->order_status, ['shipped', 'dikirim']))
                                <span>Dikirim</span>
                            @elseif(in_array($order->order_status, ['delivered', 'selesai']))
                                <span>Diterima</span>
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
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="catalog-footer" style="margin-top: 20px;">
        {{ $orders->links() }}
    </div>
</article>
@endsection