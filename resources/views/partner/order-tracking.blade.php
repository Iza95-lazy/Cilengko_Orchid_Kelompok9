@extends('layouts.partner')

@section('title', 'Lacak Pesanan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/tracking.css') }}">

    <section class="tracking-partner">
        <a href="{{ route('partner.dashboard') }}" class="tracking-back">&larr; Kembali ke dashboard</a>

        <h1>Lacak pesanan {{ $order->order_code }}</h1>

        <div class="tracking-summary">
            <div>
                <span>Kurir</span>
                <strong>{{ $order->courier ?? 'Belum ditentukan' }}</strong>
            </div>
            <div>
                <span>Nomor resi</span>
                <strong>{{ $order->tracking_number ?? '-' }}</strong>
            </div>
            <div>
                <span>Dikirim</span>
                <strong>{{ $order->shipped_at?->format('d M Y') ?? '-' }}</strong>
            </div>
            <div>
                <span>Diterima</span>
                <strong>{{ $order->delivered_at?->format('d M Y') ?? '-' }}</strong>
            </div>
        </div>

        @include('partials.tracking-timeline', ['events' => $order->trackingEvents])
    </section>
@endsection