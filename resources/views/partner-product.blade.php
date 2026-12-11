@extends('layouts.app')

@section('title', 'Catalog - Cilengko Orchid')

@section('content')
    <div class="catalog-page-wrapper">
        
        <!-- Back Button -->
        <a href="{{ url('/') }}" class="btn-back">
            <svg width="14" height="24" viewBox="0 0 14 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 12L12 22" stroke="#000000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>

        <!-- Header Section -->
        <div class="catalog-header">
            <span class="badge badge--green">Catalog</span>
            <h1 class="catalog-title">Grace in Every Petal</h1>
            <p class="catalog-subtitle">Discover the beauty ready to brighten your days</p>
            
            <!-- Search Bar -->
            <form action="{{ url('/catalog') }}" method="GET" class="search-bar">
                <input type="text" name="q" placeholder="Find your orchid" class="search-input">
                <button type="submit" class="search-btn">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11" cy="11" r="7" stroke="#FFFFFF" stroke-width="2.5"/>
                        <path d="M16.5 16.5L21 21" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </form>
        </div>

        <!-- Product Grid Section -->
        <div class="product-grid">
            @php
                // Simulasi data produk (bisa diganti dengan data dari database)
                $products = [
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                    ['name' => 'Phalaenopsis, Lorem ipsum', 'desc' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'image' => 'images/orchid-1.jpg'],
                ];
            @endphp

            @foreach ($products as $product)
                <div class="product-card">
                    <div class="product-image-wrapper">
                         <img src="{{ asset('images/anggrek-putih.png') }}" alt="Anggrek Phalaenopsis" class="product-image">
                    </div>
                    
                    <div class="product-info">
                        <h3 class="product-name">{{ $product['name'] }}</h3>
                        <p class="product-desc">{{ $product['desc'] }}</p>
                        <a href="{{ url('/checkout') }}" class="btn-see-more">See more</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection