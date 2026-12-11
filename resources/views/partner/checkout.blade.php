@extends('layouts.app')

@section('content')
    <div class="container">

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

            <!-- Kiri: Form -->
            <div class="checkout-main">
                <h2 class="form-section__title">Delivery details</h2>

                <form id="form-checkout" action="{{ url('/payment') }}" method="GET">
                    <div class="form-grid form-grid--2col">
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Business name *</label>
                            <input type="text" class="form-control" value="Taman Rasa Nursery">
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Business e-mail *</label>
                            <input type="email" class="form-control" value="hello@tamanrasa.id">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Contact person *</label>
                            <input type="text" class="form-control" value="Ayu Pratiwi">
                        </div>
                        <div class="form-group">
                            <label class="form-label">WhatsApp number *</label>
                            <input type="text" class="form-control" value="+62 812 3456 7890">
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Delivery address *</label>
                            <textarea class="form-control">Jl. Anggrek No. 18, Sukajadi
    Bandung, Jawa Barat</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" class="form-control" value="Bandung">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Postal code *</label>
                            <input type="text" class="form-control" value="40161">
                        </div>
                    </div>

                    <div class="form-section" style="margin-top: 40px;">
                        <h2 class="form-section__title">Delivery method</h2>
                        <label class="radio-card radio-card--active">
                            <input type="radio" name="delivery" checked>
                            <div class="radio-card__text">
                                <div class="radio-card__title">Plant cargo</div>
                                <div class="radio-card__desc">Estimated 2–4 business days after dispatch</div>
                            </div>
                            <div class="radio-card__price">Rp250.000</div>
                        </label>
                    </div>

                    <div class="form-section">
                        <h2 class="form-section__title">Payment method</h2>
                        <label class="radio-card radio-card--active">
                            <input type="radio" name="payment" checked>
                            <div class="radio-card__text">
                                <div class="radio-card__title">BCA Virtual Account</div>
                                <div class="radio-card__desc">Automatic payment confirmation</div>
                            </div>
                        </label>

                        <label class="radio-card">
                            <input type="radio" name="payment">
                            <div class="radio-card__text">
                                <div class="radio-card__title">Mandiri Virtual Account</div>
                                <div class="radio-card__desc">Pay from your banking application</div>
                            </div>
                        </label>
                    </div>

                    <!-- Tombol Submit disembunyikan di form, dieksekusi dari sidebar -->
                    <!-- <button type="submit" id="submit-checkout" style="display: none;"></button> -->
                </form>
            </div>

            <!-- Kanan: Ringkasan Pesanan -->
            <div class="checkout-sidebar">
                <div class="summary-card">
                    <h3 class="summary-card__title">Order summary</h3>
                    <p class="summary-note" style="margin-top: 0; margin-bottom: 24px;">2 products • 70 pots</p>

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
                        <span>Plant cargo</span>
                        <span>Rp250.000</span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row summary-row--bold" style="font-size: 18px;">
                        <span>Total</span>
                        <span>Rp5.950.000</span>
                    </div>

                    <div style="margin-top: 24px;">
                        <div class="summary-row summary-row--bold" style="margin-bottom: 8px;">BCA Virtual Account</div>
                        <p class="summary-note">Your payment number will be created after you place this order.</p>
                    </div>

                    <a href="{{ url('/payment') }}" class="btn btn--green"
                        style="display:block; width:100%; text-align:center; text-decoration: none; padding: 16px; font-weight: bold; box-sizing: border-box;">
                        Place order & pay
                    </a>

                    <p class="summary-note" style="text-align: center;">By placing your order, you agree to the Partner Terms and delivery conditions.</p>
                </div>
            </div>

        </div>
    </div>
@endsection