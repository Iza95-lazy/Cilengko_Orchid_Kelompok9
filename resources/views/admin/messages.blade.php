@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('breadcrumb', 'Pesan masuk')

@section('content')
@if (session('success'))
    <div style="padding: 14px 18px; margin-bottom: 18px; border-radius: 14px; background: #eef8e6; color: #3f7d1f;">
        {{ session('success') }}
    </div>
@endif

<section class="messages-page">
    <div class="messages-page__head">
        <div>
            <h1 class="messages-page__title">Pesan masuk</h1>
            <p class="messages-page__subtitle">Daftar pesan yang dikirim pengunjung melalui halaman kontak.</p>
        </div>
        <span class="pill-new">{{ $unreadCount ?? 0 }} belum dibaca</span>
    </div>

    <div class="inbox-list">
        @forelse ($messages as $message)
            <article class="inbox-item {{ $message->is_read ? '' : 'inbox-item--unread' }}">
                <div class="inbox-item__top">
                    <span class="inbox-item__sender">
                        @unless ($message->is_read)
                            <span class="inbox-item__dot" aria-hidden="true"></span>
                        @endunless
                        <span>{{ $message->sender_name }}</span>
                    </span>
                    <span class="inbox-item__time">{{ $message->created_at?->format('d M Y, H:i') }}</span>
                </div>

                @if (!empty($message->sender_contact))
                    <div class="inbox-item__contact">{{ $message->sender_contact }}</div>
                @endif

                <p class="inbox-item__body">{{ $message->body }}</p>

                @unless ($message->is_read)
                    <form action="{{ route('admin.messages.read', $message->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-mark-read">Tandai sudah dibaca</button>
                    </form>
                @endunless
            </article>
        @empty
            <div class="empty-state">Belum ada pesan masuk dari halaman kontak.</div>
        @endforelse
    </div>
</section>
@endsection