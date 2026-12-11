@extends('layouts.user')

@section('title', 'About - Cilengko Orchid')

@section('content')
    <header class="about-header">
        <a href="/" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </a>
        
        <div class="header-content">
            <span class="badge">About</span>
            <h1>Grace in Every Petal</h1>
            <p>Discover the beauty ready to brighten your days</p>
        </div>
    </header>

    <main class="about-main">
        
        <section class="about-gallery">
            <img src="{{ asset('images/petani.png') }}" alt="Petani" class="img-small">
            <img src="{{ asset('images/hero-greenhouse.png') }}" alt="Greenhouse" class="img-large">
        </section>

        <p class="about-desc">
            Cilengko Orchid is a sanctuary for plant lovers and peace seekers alike. Nestled in a cool-breeze highland, we are dedicated to cultivating top-quality orchid species with utmost care.
        </p>

        <section class="vision-mission">
            <h2 class="vm-title">Our Vision<br>& Mission</h2>
            
            <div class="vm-content">
                <div class="vm-box">
                    <h3>Visi</h3>
                    <p>To become a leading orchid farming center in Indonesia that is sustainable, innovative, and quality-oriented, while improving the welfare of the surrounding community.</p>
                </div>
                <div class="vm-box">
                    <h3>Misi</h3>
                    <p>Improve orchid production quality through eco-friendly technology and superior-variety research, expand exports to boost farmers' income, and uplift local communities via training, jobs, and environmental awareness.</p>
                </div>
            </div>
        </section>

        <section class="stats-section">
            <div class="stat-item">
                <span class="stat-number">101K</span>
                <span class="stat-label">Likes</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">2K</span>
                <span class="stat-label">Stock</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">908K</span>
                <span class="stat-label">Sale</span>
            </div>
        </section>
        
        <div class="about-map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.900895474794!2d109.24838027477473!3d-7.36500489264414!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e655f74247feb13%3A0x38a6186b1dc42e69!2sCilengko%20Orchid!5e0!3m2!1sen!2sid!4v1796919602833!5m2!1sen!2sid" 
                width="100%" 
                height="651" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                class="about-map">
            </iframe>
        </div>
    </main>
@endsection