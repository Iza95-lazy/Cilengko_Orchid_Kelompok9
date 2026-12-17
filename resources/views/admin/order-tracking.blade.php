@extends('layouts.admin')

@section('title', 'Tracking Pesanan')
@section('breadcrumb', 'Tracking Pesanan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/tracking.css') }}">

    <section class="page-head">
        <div>
            <p class="page-head__eyebrow">Pengiriman</p>
            <h1 class="page-head__title">Tracking {{ $order->order_code }}</h1>
            <p class="page-head__subtitle">
                {{ $order->business_name }} &middot; {{ $order->city }}
            </p>
        </div>
    </section>

    @if (session('success'))
        <div class="tracking-alert tracking-alert--success">{{ session('success') }}</div>
    @endif

    <div class="tracking-layout">
        <article class="panel-card">
            <h2 class="panel-card__title">Perbarui pengiriman</h2>

            <form action="{{ route('admin.orders.tracking.update', $order) }}" method="POST" class="tracking-form">
                @csrf
                @method('PUT')

                <div class="tracking-field">
                    <label for="courier">Kurir</label>
                    <input type="text" id="courier" name="courier" value="{{ old('courier', $order->courier) }}" placeholder="Contoh: JNE, J&T, SiCepat">
                    @error('courier')<small class="tracking-error">{{ $message }}</small>@enderror
                </div>

                <div class="tracking-field">
                    <label for="tracking_number">Nomor resi</label>
                    <input type="text" id="tracking_number" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}">
                    @error('tracking_number')<small class="tracking-error">{{ $message }}</small>@enderror
                </div>

                <div class="tracking-field">
                    <label for="status">Status terbaru</label>
                    <select id="status" name="status">
                        <option value="">Pilih status</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(old('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<small class="tracking-error">{{ $message }}</small>@enderror
                </div>

                <div class="tracking-field">
                    <label for="location">Lokasi (opsional)</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Gudang Purwokerto">
                    @error('location')<small class="tracking-error">{{ $message }}</small>@enderror
                </div>

                <div class="tracking-field">
                    <label for="note">Catatan (opsional)</label>
                    <textarea id="note" name="note" rows="3">{{ old('note') }}</textarea>
                    @error('note')<small class="tracking-error">{{ $message }}</small>@enderror
                </div>

                <button type="submit" class="btn-primary-green">Simpan pembaruan</button>
            </form>
        </article>

        <article class="panel-card">
            <h2 class="panel-card__title">Riwayat pengiriman</h2>
            @if ($order->courier)
                <p class="tracking-meta">{{ $order->courier }} &middot; {{ $order->tracking_number }}</p>
            @endif
            @include('partials.tracking-timeline', ['events' => $order->trackingEvents])
        </article>
    </div>
@endsection