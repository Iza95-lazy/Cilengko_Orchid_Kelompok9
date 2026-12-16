@extends('layouts.partner')

@section('title', 'Your Cart - Cilengko Orchid')

@section('content')
<div class="cart-page-wrapper">
    
    <!-- PAGE HEADER -->
    <div class="page-header">
        <span class="page-header__badge">Partner order</span>
        <h1 class="page-header__title">Your cart</h1>
        <p class="page-header__subtitle">A little closer to growing your collection.</p>
        
        <!-- Stepper -->
        <div class="stepper">
            <span class="stepper__item--active">01 Cart</span>
            <span class="stepper__divider"></span>
            <span>02 Checkout</span>
            <span class="stepper__divider"></span>
            <span>03 Payment</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- LAYOUT KIRI KANAN -->
    <div class="checkout-layout">
        
        <!-- KIRI: DAFTAR PRODUK -->
        <div class="checkout-main">
            <h2 class="cart-section-title">{{ count($cart) }} products • {{ $totalPots }} pots</h2>

            @if(count($cart) > 0)
                @foreach($cart as $id => $item)
                    <div class="cart-item" id="item-{{ $id }}">
                        <!-- Gambar -->
                        <img src="{{ asset($item['image']) }}" class="cart-item__img" alt="{{ $item['name'] }}">
                        
                        <!-- Detail -->
                        <div class="cart-item__details">
                            <div class="cart-item__name">{{ $item['name'] }}</div>
                            <div class="cart-item__sku">{{ $item['sku'] }} • Rp{{ number_format($item['price'], 0, ',', '.') }} / pot</div>
                            
                            <!-- Tombol +/- -->
                            <div class="cart-item__qty-wrapper">
                                <button class="cart-item__qty-btn minus-btn" data-id="{{ $id }}" data-current="{{ $item['quantity'] }}">−</button>
                                <input type="text" class="cart-item__qty-input" value="{{ $item['quantity'] }}" readonly>
                                <button class="cart-item__qty-btn plus-btn" data-id="{{ $id }}" data-current="{{ $item['quantity'] }}">+</button>
                            </div>
                            <span class="cart-item__meta">Minimum 20 pots • Multiples of 10</span>
                        </div>
                        
                        <!-- Aksi (Hapus & Harga Total) -->
                        <div class="cart-item__actions">
                            <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cart-item__remove">Remove</button>
                            </form>
                            <div class="cart-item__price">Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-cart-message">
                    <p>Keranjang Anda masih kosong.</p>
                </div>
            @endif

            <div class="cart-back-action">
                <a href="{{ url('/partner-product') }}" class="btn btn--dark">Continue shopping</a>
            </div>
        </div>

        <!-- KANAN: RINGKASAN PESANAN -->
        <div class="checkout-sidebar">
            <div class="summary-card">
                <h3 class="summary-card__title">Order summary</h3>
                
                <div class="summary-divider"></div>
                
                <div class="summary-row summary-row--bold">
                    <span>Subtotal</span>
                    <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row summary-row--bold">
                    <span>Delivery</span>
                    <span>At checkout</span>
                </div>

                <p class="summary-note">Delivery costs will be added after you confirm your address.</p>

                <a href="{{ route('checkout') }}" class="btn btn--green btn-block">Continue to checkout</a>
            </div>

            <div class="info-card">
                <h3 class="info-card__title">A little care before checkout</h3>
                <p class="info-card__desc">Please check your quantities and delivery details. Every wholesale order is prepared with care by our team, so your orchids arrive ready for their next home.</p>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const updateQuantity = (id, newQuantity) => {
            fetch(`/keranjang/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ quantity: newQuantity })
            }).then(async response => {
                if(response.ok) {
                    window.location.reload(); 
                } else {
                    const data = await response.json().catch(() => ({}));
                    alert(data.message || 'Gagal memperbarui jumlah.');
                }
            });
        };

        document.querySelectorAll('.plus-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                let current = parseInt(this.dataset.current);
                updateQuantity(this.dataset.id, current + 10);
            });
        });

        document.querySelectorAll('.minus-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                let current = parseInt(this.dataset.current);
                if (current > 20) { 
                    updateQuantity(this.dataset.id, current - 10);
                } else {
                    alert('Minimal pembelian adalah 20 pot.');
                }
            });
        });
    });
</script>
@endpush