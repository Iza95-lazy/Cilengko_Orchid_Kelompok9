@extends('layouts.partner')

@section('title', 'Checkout - Cilengko Orchid')

@section('content')
    <div class="checkout-page-wrapper">

        @if(session('error'))
            <div class="alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Page Header -->
        <div class="page-header">
            <span class="page-header__badge">Partner checkout</span>
            <h1 class="page-header__title">A few details before we grow</h1>
            <p class="page-header__subtitle">Confirm your delivery details and choose how you'd like to pay.</p>

            <div class="stepper">
                <span>01 Cart</span>
                <span class="stepper__divider"></span>
                <span class="stepper__item--active">02 Checkout</span>
                <span class="stepper__divider"></span>
                <span>03 Payment</span>
            </div>
        </div>

        <!-- Layout Kiri Kanan -->
        <div class="checkout-layout">

            <!-- KIRI: FORMULIR -->
            <div class="checkout-main">
                <h2 class="form-section__title">Delivery details</h2>

                <form id="form-checkout" action="{{ route('payment') }}" method="POST">
                    @csrf
                    <div class="form-grid form-grid--2col">
                        <div class="form-group span-2">
                            <label class="form-label">Business name *</label>
                            <!-- Auto-fill dari data bisnis partner -->
                            <input type="text" class="form-control" name="business_name" value="{{ $partner->nama_partner ?? '' }}" required>
                        </div>

                        <div class="form-group span-2">
                            <label class="form-label">Business e-mail *</label>
                            <!-- Auto-fill dari email user login -->
                            <input type="email" class="form-control" name="business_email" value="{{ Auth::user()->email }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Contact person *</label>
                            <!-- Auto-fill dari nama user login -->
                            <input type="text" class="form-control" name="contact_person" value="{{ Auth::user()->name }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">WhatsApp number *</label>
                            <!-- Auto-fill dari no telp partner -->
                            <input type="text" class="form-control" name="whatsapp" value="{{ $partner->no_telepon ?? '' }}" required>
                        </div>

                        <div class="form-group span-2">
                            <label class="form-label">Delivery address *</label>
                            <!-- Auto-fill dari alamat partner (jika ada di database) -->
                            <textarea class="form-control" name="address" rows="3" required>{{ $partner->alamat ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" class="form-control" name="city" placeholder="Nama Kota" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Postal code *</label>
                            <input type="text" class="form-control" name="postal_code" placeholder="Kode Pos" required>
                        </div>
                    </div>

                    <!-- Metode Pengiriman -->
                    <div class="form-section">
                        <h2 class="form-section__title">Delivery method</h2>
                        <label class="radio-card radio-card--active">
                            <input type="radio" name="delivery" value="plant_cargo" checked>
                            <div class="radio-card__text">
                                <div class="radio-card__title">Plant cargo</div>
                                <div class="radio-card__desc">Estimated 2–4 business days after dispatch</div>
                            </div>
                            <div class="radio-card__price">Rp{{ number_format($shippingCost, 0, ',', '.') }}</div>
                        </label>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="form-section">
                        <h2 class="form-section__title">Payment method</h2>
                        <label class="radio-card radio-card--active">
                            <input type="radio" name="payment_method" value="BCA Virtual Account" checked onchange="updatePaymentMethod(this.value)">
                            <div class="radio-card__text">
                                <div class="radio-card__title">BCA Virtual Account</div>
                                <div class="radio-card__desc">Automatic payment confirmation</div>
                             </div>
                        </label>

                        <label class="radio-card">
                            <input type="radio" name="payment_method" value="Mandiri Virtual Account" onchange="updatePaymentMethod(this.value)">
                            <div class="radio-card__text">
                                <div class="radio-card__title">Mandiri Virtual Account</div>
                                <div class="radio-card__desc">Pay from your banking application</div>
                            </div>
                        </label>
                    </div>
                </form>
            </div>

            <!-- KANAN: RINGKASAN PESANAN DINAMIS -->
            <div class="checkout-sidebar">
                <div class="summary-card">
                    <h3 class="summary-card__title">Order summary</h3>
                    <p class="summary-note">{{ count($cart) }} products • {{ $totalPots }} pots</p>

                    <div class="summary-divider"></div>

                    <!-- Looping produk dari cart -->
                    @foreach($cart as $item)
                        <div class="summary-row">
                            <span>{{ $item['quantity'] }} × {{ $item['name'] }}</span>
                            <span>Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <div class="summary-divider"></div>

                    <div class="summary-row summary-row--bold">
                        <span>Subtotal</span>
                        <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row summary-row--bold">
                        <span>Plant cargo</span>
                        <span>Rp{{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row summary-row--bold total-row">
                        <span>Total</span>
                        <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <div class="payment-info">
                        <div class="summary-row summary-row--bold" id="summary-payment-method">BCA Virtual Account</div>
                        <p class="summary-note">Your payment number will be created after you place this order.</p>
                    </div>

                    <!-- Tombol Submit via Form HTML (tanpa JS) -->
                    <button type="submit" form="form-checkout" class="btn btn--green btn-block">Place order &amp; pay</button>

                    <p class="summary-note center-text">By placing your order, you agree to the Partner Terms and delivery conditions.</p>
                </div>
            </div>

        </div>
    </div>
    @push('scripts')
        <script>
            function updatePaymentMethod(selectedMethod) {
                document.getElementById('summary-payment-method').innerText = selectedMethod;
            }
        </script>
    @endpush
@endsection