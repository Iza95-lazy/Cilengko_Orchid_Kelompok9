@extends('layouts.app')

@section('content')
<div class="container">
    
    <!-- Page Header -->
    <div class="page-header">
        <span class="page-header__badge">Partner order</span>
        <h1 class="page-header__title">Your cart</h1>
        <p class="page-header__subtitle">A little closer to growing your collection.</p>
        
        <div class="stepper">
            <span class="stepper__item--active">01 Cart</span>
            <span class="stepper__divider"></span>
            <span>02 Checkout</span>
            <span class="stepper__divider"></span>
            <span>03 Payment</span>
        </div>
    </div>

    <!-- Layout Kiri Kanan -->
    <div class="checkout-layout">
        
        <!-- Kiri: Daftar Produk -->
        <div class="checkout-main">
            <h2 class="cart-section-title">2 products • 70 pots</h2>

            <!-- Produk 1 -->
            <div class="cart-item">
                <img src="{{ asset('images/anggrek-putih.png') }}" class="cart-item__img" alt="Phalaenopsis White">
                <div class="cart-item__details">
                    <div class="cart-item__name">Phalaenopsis White</div>
                    <div class="cart-item__sku">CO-PH-001 • Rp80.000 / pot</div>
                    
                    <div class="cart-item__qty-wrapper">
                        <button class="cart-item__qty-btn">−</button>
                        <input type="text" class="cart-item__qty-input" value="50" readonly>
                        <button class="cart-item__qty-btn">+</button>
                    </div>
                    <span class="cart-item__meta">Minimum 20 pots • Multiples of 10</span>
                </div>
                <div class="cart-item__actions">
                    <a href="#" class="cart-item__remove">Remove</a>
                    <div class="cart-item__price">Rp4.000.000</div>
                </div>
            </div>

            <!-- Produk 2 -->
            <div class="cart-item">
                <img src="{{ asset('images/anggrek-putih.png') }}" class="cart-item__img" alt="Phalaenopsis Classic">
                <div class="cart-item__details">
                    <div class="cart-item__name">Phalaenopsis Classic</div>
                    <div class="cart-item__sku">CO-PH-002 • Rp85.000 / pot</div>
                    
                    <div class="cart-item__qty-wrapper">
                        <button class="cart-item__qty-btn">−</button>
                        <input type="text" class="cart-item__qty-input" value="20" readonly>
                        <button class="cart-item__qty-btn">+</button>
                    </div>
                    <span class="cart-item__meta">Minimum 20 pots • Multiples of 10</span>
                </div>
                <div class="cart-item__actions">
                    <a href="#" class="cart-item__remove">Remove</a>
                    <div class="cart-item__price">Rp1.700.000</div>
                </div>
            </div>

            <div style="margin-top: 32px;">
                <a href="{{ url('/partner-product') }}" class="btn btn--dark">Continue shopping</a>
            </div>
        </div>

        <!-- Kanan: Ringkasan Pesanan -->
        <div class="checkout-sidebar">
            <div class="summary-card">
                <h3 class="summary-card__title">Order summary</h3>
                
                <div class="summary-row">
                    <span>50 × White</span>
                    <span>Rp4.000.000</span>
                </div>
                <div class="summary-row">
                    <span>20 × Classic</span>
                    <span>Rp1.700.000</span>
                </div>
                
                <div class="summary-divider"></div>
                
                <div class="summary-row summary-row--bold">
                    <span>Subtotal</span>
                    <span>Rp5.700.000</span>
                </div>
                <div class="summary-row summary-row--bold">
                    <span>Delivery</span>
                    <span>At checkout</span>
                </div>

                <p class="summary-note">Delivery costs will be added after you confirm your address.</p>

                <a href="{{ url('/partner/checkout') }}" class="btn btn--green" style="display:block; text-align:center;">Continue to checkout</a>
            </div>

            <div class="summary-card" style="margin-top: 24px; background: #fff; border: 1px solid #E5E7EB;">
                <h3 class="summary-card__title" style="font-size: 18px;">A little care before checkout</h3>
                <p class="summary-note" style="margin-top: 0;">Please check your quantities and delivery details. Every wholesale order is prepared with care by our team, so your orchids arrive ready for their next home.</p>
            </div>
        </div>

    </div>
</div>
@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Logika untuk tombol + dan -
        const plusBtns = document.querySelectorAll('.cart-item__qty-btn:nth-child(3)');
        const minusBtns = document.querySelectorAll('.cart-item__qty-btn:nth-child(1)');
        const inputs = document.querySelectorAll('.cart-item__qty-input');

        // Tambah stok
        plusBtns.forEach((btn, index) => {
            btn.addEventListener('click', function() {
                let currentVal = parseInt(inputs[index].value);
                inputs[index].value = currentVal + 10; // Tambah per 10 sesuai desain
            });
        });

        // Kurangi stok
        minusBtns.forEach((btn, index) => {
            btn.addEventListener('click', function() {
                let currentVal = parseInt(inputs[index].value);
                if (currentVal > 20) { // Minimal 20
                    inputs[index].value = currentVal - 10;
                }
            });
        });
    });
</script>
@endsection