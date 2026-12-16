@extends('layouts.partner')

@section('title', 'Payment Pending - Cilengko Orchid')

@section('content')
    <div class="payment-page-wrapper">

        @if(session('info'))
            <div class="alert-info">{{ session('info') }}</div>
        @endif
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Page Header -->
        <div class="page-header">
            <span class="page-header__badge">Payment pending</span>
            <h1 class="page-header__title">Complete your payment</h1>
            <p class="page-header__subtitle">Your order is placed. One more step before we prepare your orchids.</p>

            <div class="stepper">
                <span>01 Cart</span>
                <span class="stepper__divider"></span>
                <span>02 Checkout</span>
                <span class="stepper__divider"></span>
                <span class="stepper__item--active">03 Payment</span>
            </div>
        </div>

        <!-- Layout Kiri Kanan -->
        <div class="checkout-layout">

            <!-- KIRI: INSTRUKSI PEMBAYARAN -->
            <div class="checkout-main">

                <!-- Card Instruksi Transfer -->
                <div class="payment-instruction-card">
                    <h3 class="payment-instruction-title">{{ $paymentMethod }}</h3>
                    <p class="payment-instruction-label">Total payment</p>
                    <h2 class="payment-instruction-amount">Rp{{ number_format($total, 0, ',', '.') }}</h2>
                    <p class="payment-instruction-deadline">Pay before {{ date('d M Y, H:i', strtotime('+1 day')) }} WIB</p>

                    <div class="summary-divider"></div>

                    <!-- Kotak Nomor VA -->
                    <div class="va-box">
                        <p class="va-label">Example virtual account number</p>
                        <h3 class="va-number">0000 1234 5678 9012</h3>
                        <p class="va-name">Cilengko Orchid • Example account</p>

                        <button type="button" class="btn btn--dark" style="padding: 10px 24px; font-size: 14px; margin-top: 16px;">Copy number</button>
                    </div>

                    <p class="payment-warning">Preview only. Do not transfer to this example account.</p>
                </div>

                <!-- Tombol Aksi Bawah -->
                <div class="payment-actions">
                    <a href="{{ route('payment.status', $orderCode) }}" class="btn btn--green">Check payment status</a>
                    <a href="{{ url('/partner-product') }}" class="btn btn--green">Back to catalog</a>
                </div>

                <!-- Panduan Pembayaran -->
                <div class="how-to-pay">
                    <h3 class="how-to-pay-title">How to pay</h3>
                    <div class="how-to-pay-step">
                        <span class="step-number">01</span>
                        <p>Open your banking app and select Virtual Account.</p>
                    </div>
                    <div class="how-to-pay-step">
                        <span class="step-number">02</span>
                        <p>Enter your payment number and check the amount.</p>
                    </div>
                    <div class="how-to-pay-step">
                        <span class="step-number">03</span>
                        <p>Confirm the transfer and keep your payment receipt.</p>
                    </div>
                    <p class="payment-warning">Your payment status will update after confirmation from the bank. We will also send an update to your business e-mail.</p>
                </div>

                <!-- Bantuan -->
                <div class="help-card">
                    <h3 class="help-card-title">Need a hand?</h3>
                    <p class="help-card-desc">Contact our team and mention your order number. We're here to help your business grow.</p>
                    <a href="#" class="btn btn--dark">Contact us</a>
                </div>
            </div>

            <!-- KANAN: RINCIAN PESANAN -->
            <div class="checkout-sidebar">
                <div class="summary-card">
                    <h3 class="summary-card__title">Your order</h3>
                    <p class="order-id-text">{{ $orderCode }}</p>
                    <p class="order-date-text">{{ date('d M Y') }} • Awaiting payment</p>

                    <div class="summary-divider"></div>

                    <!-- Looping Produk -->
                    @foreach($cart as $item)
                        <div class="summary-row">
                            <span>{{ $item['quantity'] }} × {{ $item['name'] }}</span>
                            <span>Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <div class="summary-divider"></div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Plant cargo</span>
                        <span>Rp{{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row summary-row--bold" style="font-size: 18px;">
                        <span>Total</span>
                        <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <div class="summary-divider"></div>

                    <p class="va-label">Deliver to</p>
                    <p class="summary-row summary-row--bold" style="margin-bottom: 4px;">{{ $businessName }}</p>
                    <p class="order-date-text">{{ $contactPerson }}<br>{{ $whatsapp }}</p>
                    <p class="order-date-text">{{ $address }}<br>{{ $city }}, {{ $postalCode }}</p>

                    <p class="payment-warning">Your order will be prepared after payment has been confirmed.</p>
                </div>
            </div>

        </div>
    </div>
@endsection