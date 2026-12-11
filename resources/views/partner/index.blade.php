@extends('layouts.app')

@section('title', 'Partner Program - Cilengko Orchid')

@section('content')
    <!-- 2. HERO -->
    <section class="hero">
        <div class="container hero__inner">
            <span class="hero__badge">Partner program</span>

            <h1 class="hero__title">Grow with Cilengko Orchid</h1>

            <p class="hero__subtitle">
                Wholesale orchids for resellers, nurseries, and growing businesses.
            </p>

            <div class="hero__image">
                <img src="{{ asset('images/petani.png') }}" alt="Cilengko orchid greenhouse">
            </div>
        </div>
    </section>

    <!-- 3. BENEFITS -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section__title">A partnership rooted in growth</h2>

            <div class="benefits__grid">
                <div class="benefit-card">
                    <h3 class="benefit-card__title">Partner pricing</h3>
                    <p class="benefit-card__desc">
                        Access wholesale prices that grow with your order quantity.
                    </p>
                </div>

                <div class="benefit-card">
                    <h3 class="benefit-card__title">Carefully cultivated</h3>
                    <p class="benefit-card__desc">
                        Healthy orchids, selected and prepared by our experienced growers.
                    </p>
                </div>

                <div class="benefit-card">
                    <h3 class="benefit-card__title">Order directly</h3>
                    <p class="benefit-card__desc">
                        Manage your wholesale order and pay securely within our website.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CATALOG -->
    <section id="catalog" class="section">
        <div class="container">
            <span class="catalog__badge">Wholesale catalog</span>
            <h2 class="catalog__title">Grace in Every Petal</h2>
            <p class="catalog__subtitle">
                A curated collection, ready for your customers to discover.
            </p>

            @php
                $products = [
                    [
                        'name' => 'Phalaenopsis White',
                        'min_order' => '20 pots',
                        'price' => 'Rp75.000',
                        'image' => 'images/anggrek-putih.png',
                    ],
                    [
                        'name' => 'Phalaenopsis Classic',
                        'min_order' => '20 pots',
                        'price' => 'Rp75.000',
                        'image' => 'images/anggrek-putih.png',
                    ],
                    [
                        'name' => 'Phalaenopsis Premium',
                        'min_order' => '20 pots',
                        'price' => 'Rp95.000',
                        'image' => 'images/anggrek-putih.png',
                    ],
                ];
            @endphp

            <div class="catalog__grid">
                @foreach ($products as $product)
                    <div class="product-card">
                        <div class="product-card__image">
                            <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}">
                        </div>
                        <h3 class="product-card__title">{{ $product['name'] }}</h3>
                        <p class="product-card__meta">
                            Wholesale selection • Minimum {{ $product['min_order'] }}
                        </p>
                        <p class="product-card__price">
                            From {{ $product['price'] }} / pot
                        </p>
                        <a href="{{ url('/partner-product') }}" class="btn btn--outline-green">View wholesale</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

        <!-- 5. HOW IT WORKS -->
    <section class="section">
        <div class="container">
            <h2 class="section__title">From our greenhouse to your business</h2>

            <div class="steps__grid">
                <div class="step">
                    <span class="step__number">01</span>
                    <h3 class="step__title">Register your business</h3>
                    <p class="step__desc">
                        Tell us about your business and the orchids you are looking for.
                    </p>
                </div>

                <div class="step">
                    <span class="step__number">02</span>
                    <h3 class="step__title">Get verified</h3>
                    <p class="step__desc">
                        Our team reviews your details and activates your wholesale access.
                    </p>
                </div>

                <div class="step">
                    <span class="step__number">03</span>
                    <h3 class="step__title">Choose, Order, and Grow</h3>
                    <p class="step__desc">
                        Add orchids to your cart and complete your payment on our website.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PARTNER REQUIREMENTS (Made for businesses...) -->
    <section class="section requirements">
        <div class="container requirements__inner">
            <div class="requirements__image">
                <img src="{{ asset('images/dua-petani.png') }}" alt="Orchid grower at Cilengko">
            </div>

            <div class="requirements__content">
                <span class="requirements__badge">For wholesale partners</span>
                <h2 class="requirements__title">Made for businesses<br>that love to grow</h2>
                <p class="requirements__desc">
                    Designed for resellers, plant shops, nurseries, and buyers ordering in larger quantities.
                </p>
                <p class="requirements__desc requirements__desc--muted">
                    Business details and account approval are required before you can place a wholesale order.
                </p>
                
                <div class="requirements__actions">
                    <a href="{{ url('/partner-register') }}" class="btn btn--green">Apply as a partner</a>
                    <a href="{{ url('/contact') }}" class="btn btn--green">Contact us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FAQ (Questions about partnership?) -->
    <section class="section faq-section">
        <div class="container faq-section__inner">
            <div class="faq-section__header">
                <span class="requirements__badge">FAQ's</span>
                <h2 class="faq-section__title">Questions about partnership?</h2>
            </div>

            <div class="faq-list">
                <details class="faq-item" open>
                    <summary class="faq-item__summary">
                        <span>Who can become a partner?</span>
                        <span class="icon-toggle"></span>
                    </summary>
                    <p class="faq-item__answer">
                        Resellers, plant shops, nurseries, and other registered businesses can apply. Our team will review each application.
                    </p>
                </details>

                <details class="faq-item">
                    <summary class="faq-item__summary">
                        <span>Can I buy before my account is approved?</span>
                        <span class="icon-toggle"></span>
                    </summary>
                    <p class="faq-item__answer">
                        No, you must be approved as a partner before placing wholesale orders. Please wait for our team to review your application.
                    </p>
                </details>

                <details class="faq-item">
                    <summary class="faq-item__summary">
                        <span>Is there a minimum wholesale order?</span>
                        <span class="icon-toggle"></span>
                    </summary>
                    <p class="faq-item__answer">
                        Yes, the minimum wholesale order is 20 plants per transaction, which can be mixed across different varieties.
                    </p>
                </details>

                <details class="faq-item">
                    <summary class="faq-item__summary">
                        <span>How do I pay for my order?</span>
                        <span class="icon-toggle"></span>
                    </summary>
                    <p class="faq-item__answer">
                        We accept bank transfers, virtual accounts, and credit cards upon invoice confirmation.
                    </p>
                </details>
            </div>
        </div>
    </section>
@endsection