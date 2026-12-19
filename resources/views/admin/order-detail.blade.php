@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_code)
@section('breadcrumb', 'Detail Pesanan')

@section('content')
    <section class="page-head">
        <div>
            <p class="page-head__eyebrow">Detail Pesanan</p>
            <h1 class="page-head__title">{{ $order->order_code }}</h1>
            <p class="page-head__subtitle">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>
        <div class="page-head__actions">
            <a href="{{ route('admin.orders') }}" class="btn-date">
                <i class="ph ph-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </section>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-danger">{{ session('error') }}</div>
    @endif

    <div class="admin-order-grid">

        <!-- KIRI: Detail Produk -->
        <article class="panel-card">
            <h2 class="panel-card__title">Produk Dipesan</h2>
            <div class="catalog-table-wrap" style="margin-top: 20px;">
                <table class="catalog-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr class="catalog-row">
                                <td>{{ $item->product_name }}</td>
                                <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }} pot</td>
                                <td><strong>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-row">
                <span>Subtotal ({{ $order->total_pots }} pot)</span>
                <span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Plant Cargo</span>
                <span>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            <div class="summary-divider"></div>
            <div class="summary-row summary-row--bold" style="font-size: 20px;">
                <span>Total</span>
                <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </article>

        <!-- KANAN: Info Pengiriman & Aksi -->
        <div>
            <!-- Status & Aksi Pembayaran -->
            <article class="panel-card" style="margin-bottom: 20px;">
                <h2 class="panel-card__title">Status Pembayaran</h2>

                <p style="margin-top: 16px;">
                    @if(in_array($order->payment_status, ['pending', 'pending_verification']))
                        <span class="badge-status badge-status--warning">Menunggu Pembayaran</span>
                    @elseif($order->payment_status === 'paid')
                        <span class="badge-status badge-status--success">Pembayaran Lunas</span>
                    @elseif($order->payment_status === 'refunded')
                        <span class="badge-status badge-status--info">Dana Dikembalikan</span>
                    @elseif($order->payment_status === 'cancelled')
                        <span class="badge-status badge-status--danger">Pembayaran Dibatalkan</span>
                    @else
                        <span class="badge-status badge-status--danger">Gagal</span>
                    @endif
                </p>

                <p style="color:#6B7280; font-size: 14px; margin-top: 8px;">
                    Metode: {{ $order->payment_method }}
                </p>

                @if(in_array($order->payment_status, ['pending', 'pending_verification']) && $order->order_status !== 'cancelled')
                    <form action="{{ route('admin.orders.validate', $order->id) }}" method="POST" style="margin-top: 16px;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-primary-green"
                            style="width: 100%; justify-content: center; cursor: pointer; border: none;">
                            <i class="ph ph-check-circle"></i>
                            <span>Validasi Pembayaran</span>
                        </button>
                    </form>
                @elseif($order->payment_status === 'paid')
                    <p style="color:#166534; font-weight: 500; margin-top: 16px;">
                        <i class="ph ph-check-circle"></i> Pembayaran sudah divalidasi.
                    </p>
                @else
                    <p style="color:#6B7280; font-weight: 500; margin-top: 16px;">
                        <i class="ph ph-info"></i> Pembayaran tidak dapat divalidasi untuk status ini.
                    </p>
                @endif
            </article>

            <!-- Status & Aksi Pengiriman -->
            <article class="panel-card" style="margin-bottom: 20px;">
                <h2 class="panel-card__title">Status Pengiriman</h2>

                <p style="margin-top: 16px;">
                    @if($order->order_status === 'pending')
                        <span class="badge-status badge-status--muted">Belum Dikirim</span>
                    @elseif($order->order_status === 'shipped')
                        <span class="badge-status badge-status--info">Dalam Pengiriman</span>
                    @elseif($order->order_status === 'delivered')
                        <span class="badge-status badge-status--success">Diterima</span>
                    @endif
                </p>

                @if($order->payment_status === 'paid')
                    <form action="{{ route('admin.orders.shipping', $order->id) }}" method="POST" style="margin-top: 16px;">
                        @csrf
                        @method('PATCH')
                        <select name="order_status"
                            style="width: 100%; padding: 12px; border: 1px solid #E5E7EB; border-radius: 8px; margin-bottom: 12px;">
                            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Belum Dikirim
                            </option>
                            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Dalam Pengiriman
                            </option>
                            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Diterima
                            </option>
                        </select>
                        <button type="submit" class="btn-primary-green"
                            style="width: 100%; justify-content: center; cursor: pointer; border: none;">
                            <i class="ph ph-truck"></i>
                            <span>Update Status</span>
                        </button>
                    </form>
                @else
                    <p style="color:#92400E; font-size: 14px; margin-top: 16px;">
                        ⚠️ Validasi pembayaran terlebih dahulu sebelum mengubah status pengiriman.
                    </p>
                @endif
            </article>

            @if($order->cancel_requested_at && $order->refund_status === 'requested')
                <article class="panel-card" style="margin-bottom: 20px; border: 2px solid #F59E0B;">
                    <h2 class="panel-card__title">⚠ Permintaan Pembatalan</h2>
                    <p style="margin-top: 12px; color: #92400E;">
                        <strong>Alasan:</strong> {{ $order->cancel_reason }}
                    </p>
                    <p style="font-size: 13px; color: #6B7280;">
                        Diajukan {{ $order->cancel_requested_at->format('d M Y, H:i') }}
                    </p>

                    <div class="admin-cancel-actions">
                        <form action="{{ route('admin.orders.cancel.approve', $order->id) }}" method="POST" style="flex:1;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-primary-green"
                                style="width:100%; justify-content:center; border:none; cursor:pointer;">
                                Setujui Pembatalan
                            </button>
                        </form>
                        <form action="{{ route('admin.orders.cancel.reject', $order->id) }}" method="POST" style="flex:1;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-date" style="width:100%; justify-content:center; cursor:pointer;">
                                Tolak
                            </button>
                        </form>
                    </div>
                </article>
            @endif

            @if($order->order_status === 'cancelled')
                <article class="panel-card" style="margin-bottom: 20px; background: #FEE2E2;">
                    <h2 class="panel-card__title">Pesanan Dibatalkan</h2>
                    <p style="margin-top: 12px;"><strong>Alasan:</strong> {{ $order->cancel_reason }}</p>
                    <p style="font-size: 13px;">Dibatalkan {{ $order->cancelled_at?->format('d M Y, H:i') }}</p>
                </article>
            @endif

            <!-- Info Pengiriman -->
            <article class="panel-card">
                <h2 class="panel-card__title">Alamat Pengiriman</h2>
                <p style="margin-top: 16px; font-size: 15px; line-height: 1.6;">
                    <strong>{{ $order->business_name }}</strong><br>
                    {{ $order->contact_person }}<br>
                    {{ $order->whatsapp }}<br><br>
                    {{ $order->address }}<br>
                    {{ $order->city }}, {{ $order->postal_code }}
                </p>
            </article>
        </div>

    </div>
@endsection