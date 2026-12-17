@extends('layouts.partner')

@section('title', 'Detail Pesanan - Cilengko Orchid')

@section('content')
    <div class="orders-page-wrapper">

        <!-- Back Button -->
        <a href="{{ route('partner.orders') }}" class="btn-back-link">
            <i class="ph ph-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>

        <div class="page-header" style="text-align: left; margin-top: 20px;">
            <span class="page-header__badge">Detail Pesanan</span>
            <h1 class="page-header__title">{{ $order->order_code }}</h1>
            <p class="page-header__subtitle">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>

        <div class="order-detail-layout">

            <!-- KIRI: Rincian Produk & Total -->
            <div class="order-detail-main">
                <div class="order-detail-card">
                    <h3 class="order-detail-title">Produk Dipesan</h3>

                    <div class="order-items">
                        @foreach($order->items as $item)
                            <div class="order-item-row">
                                <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                                <span>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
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
                    <div class="summary-row summary-row--bold total-row">
                        <span>Total</span>
                        <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- KANAN: Info Pengiriman & Status -->
            <div class="order-detail-sidebar">
                <div class="order-detail-card">
                    <h3 class="order-detail-title">Status Pesanan</h3>

                    @php
                        $paymentBadge = [
                            'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'badge-status--warning'],
                            'paid' => ['label' => 'Pembayaran Lunas', 'class' => 'badge-status--success'],
                            'failed' => ['label' => 'Pembayaran Gagal', 'class' => 'badge-status--danger'],
                        ];
                        $shippingBadge = [
                            'pending' => ['label' => 'Belum Dikirim', 'class' => 'badge-status--muted'],
                            'shipped' => ['label' => 'Dalam Pengiriman', 'class' => 'badge-status--info'],
                            'delivered' => ['label' => 'Diterima', 'class' => 'badge-status--success'],
                        ];
                    @endphp

                    @if($order->order_status === 'cancelled')
                        <div class="cancel-info cancel-info--danger">
                            <strong>Pesanan Dibatalkan</strong>
                            <p>{{ $order->cancel_reason }}</p>
                            <small>{{ $order->cancelled_at?->format('d M Y, H:i') }}</small>
                        </div>
                    @elseif($order->cancel_requested_at && $order->refund_status === 'requested')
                        <div class="cancel-info cancel-info--warning">
                            <strong>Menunggu Persetujuan Pembatalan</strong>
                            <p>Alasan: {{ $order->cancel_reason }}</p>
                            <small>Diajukan {{ $order->cancel_requested_at->format('d M Y, H:i') }}</small>
                        </div>
                    @elseif($order->refund_status === 'refunded')
                        <div class="cancel-info cancel-info--success">
                            <strong>Pembatalan Disetujui &amp; Refund Diproses</strong>
                            <p>Alasan: {{ $order->cancel_reason }}</p>
                        </div>
                    @endif

                    @php
                        $canCancel = in_array($order->payment_status, ['pending', 'paid'])
                            && $order->order_status === 'pending'
                            && !$order->cancel_requested_at
                            && $order->order_status !== 'cancelled';
                    @endphp

                    @if($canCancel)
                        <div style="margin-top: 20px;">
                            <button type="button" class="btn btn--danger" onclick="openCancelModal()">
                                Batalkan Pesanan
                            </button>
                        </div>

                        <!-- Modal -->
                        <div id="cancelModal"
                            style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:1000; align-items:center; justify-content:center;">
                            <div style="background:#fff; padding:28px; border-radius:16px; max-width:480px; width:90%;">
                                <h3 style="margin:0 0 8px; font-size:18px;">Batalkan Pesanan?</h3>
                                <p style="color:#6B7280; font-size:14px; margin:0 0 16px;">
                                    @if($order->payment_status === 'pending')
                                        Pesanan akan langsung dibatalkan.
                                    @else
                                        Permintaan pembatalan akan dikirim ke admin untuk disetujui.
                                    @endif
                                </p>
                                <form action="{{ route('partner.order.cancel', $order->id) }}" method="POST">
                                    @csrf
                                    <label style="font-size:14px; font-weight:500;">Alasan pembatalan *</label>
                                    <textarea name="cancel_reason" rows="3" required
                                        style="width:100%; padding:12px; border:1px solid #E5E7EB; border-radius:12px; margin:8px 0 16px; font-family:inherit;"></textarea>

                                    <div style="display:flex; gap:10px; justify-content:flex-end;">
                                        <button type="button" onclick="closeCancelModal()"
                                            style="padding:10px 20px; border:1px solid #E5E7EB; background:#fff; border-radius:50px; cursor:pointer; font-weight:500;">
                                            Batal
                                        </button>
                                        <button type="submit"
                                            style="padding:10px 20px; background:#EF4444; color:#fff; border:none; border-radius:50px; cursor:pointer; font-weight:600;">
                                            Ya, Batalkan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <script>
                            function openCancelModal() {
                                document.getElementById('cancelModal').style.display = 'flex';
                            }
                            function closeCancelModal() {
                                document.getElementById('cancelModal').style.display = 'none';
                            }
                        </script>
                    @endif

                    <div class="order-detail-status-row">
                        <span class="status-label">Pembayaran</span>
                        <span
                            class="badge-status {{ $paymentBadge[$order->payment_status]['class'] ?? 'badge-status--muted' }}">
                            {{ $paymentBadge[$order->payment_status]['label'] ?? $order->payment_status }}
                        </span>
                    </div>

                    <div class="order-detail-status-row">
                        <span class="status-label">Pengiriman</span>
                        <span
                            class="badge-status {{ $shippingBadge[$order->order_status]['class'] ?? 'badge-status--muted' }}">
                            {{ $shippingBadge[$order->order_status]['label'] ?? $order->order_status }}
                        </span>
                    </div>

                    <div class="summary-divider"></div>

                    <h3 class="order-detail-title">Metode Pembayaran</h3>
                    <p class="order-detail-text">{{ $order->payment_method }}</p>

                    <div class="summary-divider"></div>

                    <h3 class="order-detail-title">Alamat Pengiriman</h3>
                    <p class="order-detail-text">
                        <strong>{{ $order->business_name }}</strong><br>
                        {{ $order->contact_person }}<br>
                        {{ $order->whatsapp }}<br><br>
                        {{ $order->address }}<br>
                        {{ $order->city }}, {{ $order->postal_code }}
                    </p>
                </div>
            </div>

        </div>
    </div>
@endsection