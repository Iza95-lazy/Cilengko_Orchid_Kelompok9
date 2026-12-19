@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('breadcrumb', 'Pesan masuk')

@section('content')
@php
    $hasActiveFilter = $search !== '' || $status !== '';
    $messageTabUrl = fn (string $tabStatus) => route('admin.messages', array_filter([
        'search' => $search !== '' ? $search : null,
        'status' => $tabStatus !== '' ? $tabStatus : null,
    ], fn ($value) => $value !== null));
@endphp

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert-danger">{{ $errors->first() }}</div>
@endif

<section class="messages-page">
    <div class="messages-page__head">
        <div>
            <h1 class="messages-page__title">Pesan masuk</h1>
            <p class="messages-page__subtitle">Daftar pesan yang dikirim pengunjung melalui halaman kontak.</p>
        </div>
        <span class="pill-new">{{ $unreadCount }} belum dibaca</span>
    </div>

    <div class="catalog-toolbar">
        <div class="filter-tabs" role="tablist" aria-label="Filter status pesan">
            <a href="{{ $messageTabUrl('') }}" class="filter-tab {{ $status === '' ? 'is-active' : '' }}"
                role="tab" aria-selected="{{ $status === '' ? 'true' : 'false' }}">
                <span>Semua</span>
                <span class="filter-tab__count">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ $messageTabUrl('unread') }}" class="filter-tab {{ $status === 'unread' ? 'is-active' : '' }}"
                role="tab" aria-selected="{{ $status === 'unread' ? 'true' : 'false' }}">
                <span>Belum dibaca</span>
                <span class="filter-tab__count">{{ $counts['unread'] }}</span>
            </a>
            <a href="{{ $messageTabUrl('read') }}" class="filter-tab {{ $status === 'read' ? 'is-active' : '' }}"
                role="tab" aria-selected="{{ $status === 'read' ? 'true' : 'false' }}">
                <span>Sudah dibaca</span>
                <span class="filter-tab__count">{{ $counts['read'] }}</span>
            </a>
            <a href="{{ $messageTabUrl('replied') }}" class="filter-tab {{ $status === 'replied' ? 'is-active' : '' }}"
                role="tab" aria-selected="{{ $status === 'replied' ? 'true' : 'false' }}">
                <span>Dibalas</span>
                <span class="filter-tab__count">{{ $counts['replied'] }}</span>
            </a>
        </div>

        <form action="{{ route('admin.messages') }}" method="GET" class="table-search" role="search">
            @if($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="search" value="{{ $search }}" class="table-search__input"
                placeholder="Cari nama, kontak, atau isi pesan..." aria-label="Cari pesan">
            <button type="submit" class="table-search__submit" aria-label="Cari pesan">
                <i class="ph ph-arrow-right" aria-hidden="true"></i>
            </button>
        </form>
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

                @if ($message->admin_reply)
                    <div class="message-admin-reply">
                        <strong>Balasan admin:</strong>
                        <span>{{ $message->admin_reply }}</span>
                        @if ($message->replied_at)
                            <div class="message-admin-reply__meta">
                                Dibalas {{ $message->replied_at->format('d M Y, H:i') }}
                            </div>
                        @endif
                    </div>
                @endif

                <div class="message-actions">
                    @unless ($message->is_read)
                        <form action="{{ route('admin.messages.read', $message->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-mark-read">Tandai sudah dibaca</button>
                        </form>
                    @endunless

                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="review-admin-delete">
                            <i class="ph ph-trash" aria-hidden="true"></i>
                            <span>Hapus pesan</span>
                        </button>
                    </form>
                </div>

                <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST"
                    class="review-admin-reply-form">
                    @csrf
                    @method('PATCH')
                    <label for="reply-message-{{ $message->id }}">Balasan admin</label>
                    <textarea id="reply-message-{{ $message->id }}" name="admin_reply" rows="3" maxlength="2000"
                        placeholder="Tulis balasan untuk {{ $message->sender_name }}...">{{ $message->admin_reply }}</textarea>
                    <p class="form-hint">Jika kontak pengirim berupa email valid, balasan akan dikirim lewat email.</p>
                    <button type="submit" class="btn-mark-read">
                        {{ $message->admin_reply ? 'Perbarui balasan' : 'Kirim balasan' }}
                    </button>
                </form>
            </article>
        @empty
            <div class="empty-state">
                @if($hasActiveFilter)
                    Tidak ada pesan yang cocok dengan filter atau pencarian.
                    <a href="{{ route('admin.messages') }}"
                        style="color: #1E1E1E; font-weight: 600; text-decoration: underline; margin-left: 4px;">
                        Reset filter
                    </a>
                @else
                    Belum ada pesan masuk dari halaman kontak.
                @endif
            </div>
        @endforelse
    </div>

    <div class="catalog-footer">
        <span class="catalog-footer__info">
            @if($messages->total() > 0)
                Menampilkan {{ $messages->firstItem() }}&ndash;{{ $messages->lastItem() }} dari {{ $messages->total() }} pesan
            @else
                Menampilkan 0 pesan
            @endif
        </span>
        @include('admin.partials.pagination', ['paginator' => $messages, 'label' => 'Navigasi halaman pesan'])
    </div>
</section>
@endsection
