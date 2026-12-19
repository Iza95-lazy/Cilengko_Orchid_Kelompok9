@extends('layouts.admin')

@section('title', 'Kelola Ulasan')
@section('breadcrumb', 'Ulasan')

@section('content')
@php
    $hasActiveFilter = $search !== '' || $status !== '';
    $reviewTabUrl = fn (string $tabStatus) => route('admin.reviews', array_filter([
        'search' => $search !== '' ? $search : null,
        'status' => $tabStatus !== '' ? $tabStatus : null,
    ], fn ($value) => $value !== null));
@endphp

    <section class="page-head">
        <div>
            <p class="page-head__eyebrow">Kelola Ulasan</p>
            <h1 class="page-head__title">Ulasan Pelanggan</h1>
            <p class="page-head__subtitle">Setujui, sembunyikan, hapus, atau balas ulasan pelanggan sebelum tampil di halaman utama.</p>
        </div>
    </section>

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
                <h2 class="messages-page__title">Daftar ulasan</h2>
                <p class="messages-page__subtitle">{{ $pendingCount }} menunggu persetujuan &bull; {{ $approvedCount }} sudah tampil</p>
            </div>
            <span class="pill-new">{{ $counts['all'] }} total ulasan</span>
        </div>

        <div class="catalog-toolbar">
            <div class="filter-tabs" role="tablist" aria-label="Filter status ulasan">
                <a href="{{ $reviewTabUrl('') }}" class="filter-tab {{ $status === '' ? 'is-active' : '' }}"
                    role="tab" aria-selected="{{ $status === '' ? 'true' : 'false' }}">
                    <span>Semua</span>
                    <span class="filter-tab__count">{{ $counts['all'] }}</span>
                </a>
                <a href="{{ $reviewTabUrl('pending') }}" class="filter-tab {{ $status === 'pending' ? 'is-active' : '' }}"
                    role="tab" aria-selected="{{ $status === 'pending' ? 'true' : 'false' }}">
                    <span>Menunggu</span>
                    <span class="filter-tab__count">{{ $counts['pending'] }}</span>
                </a>
                <a href="{{ $reviewTabUrl('approved') }}" class="filter-tab {{ $status === 'approved' ? 'is-active' : '' }}"
                    role="tab" aria-selected="{{ $status === 'approved' ? 'true' : 'false' }}">
                    <span>Tampil</span>
                    <span class="filter-tab__count">{{ $counts['approved'] }}</span>
                </a>
            </div>

            <form action="{{ route('admin.reviews') }}" method="GET" class="table-search" role="search">
                @if($status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="search" value="{{ $search }}" class="table-search__input"
                    placeholder="Cari nama, akun, role, atau isi ulasan..." aria-label="Cari ulasan">
                <button type="submit" class="table-search__submit" aria-label="Cari ulasan">
                    <i class="ph ph-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>

        <div class="review-admin-list">
            @forelse ($reviews as $review)
                <article class="review-admin-item">
                    <div class="review-admin-item__top">
                        <div>
                            <div class="review-admin-item__name">{{ $review->nama_pelanggan }}</div>
                            <div class="review-admin-item__meta">
                                {{ $review->role ?: 'Pelanggan' }}
                                &bull;
                                @if ($review->user)
                                    <span class="review-admin-item__account">Akun: {{ $review->user->email }}</span>
                                @else
                                    <span class="review-admin-item__account">Tanpa akun</span>
                                @endif
                                @if ($review->created_at)
                                    &bull; {{ $review->created_at->format('d M Y, H:i') }}
                                @endif
                            </div>
                        </div>
                        <span class="status-badge {{ $review->is_approved ? 'status-badge--active' : 'status-badge--draft' }}">
                            <span class="status-badge__dot" aria-hidden="true"></span>
                            <span>{{ $review->is_approved ? 'Tampil' : 'Menunggu persetujuan' }}</span>
                        </span>
                    </div>

                    <div class="review-admin-item__rating" aria-label="Rating {{ $review->rating }} dari 5 bintang">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="ph{{ $i <= $review->rating ? '-fill' : '' }} ph-star" aria-hidden="true"></i>
                        @endfor
                        <span>{{ $review->rating }}/5</span>
                    </div>

                    <p class="review-admin-item__text">{{ $review->isi_ulasan }}</p>

                    @if ($review->admin_reply)
                        <div class="review-admin-item__reply">
                            <strong>Balasan admin:</strong>
                            <span>{{ $review->admin_reply }}</span>
                        </div>
                    @endif

                    <div class="review-admin-item__actions">
                        @if (!$review->is_approved)
                            <form action="{{ route('admin.reviews.approve', $review->id_testimoni) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-primary-green">Setujui</button>
                            </form>
                        @else
                            <form action="{{ route('admin.reviews.unapprove', $review->id_testimoni) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-mark-read">Sembunyikan</button>
                            </form>
                        @endif

                        <form action="{{ route('admin.reviews.destroy', $review->id_testimoni) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus ulasan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="review-admin-delete">
                                <i class="ph ph-trash" aria-hidden="true"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>

                    <form action="{{ route('admin.reviews.reply', $review->id_testimoni) }}" method="POST"
                        class="review-admin-reply-form">
                        @csrf
                        @method('PATCH')
                        <label for="reply-{{ $review->id_testimoni }}">Balasan admin</label>
                        <textarea id="reply-{{ $review->id_testimoni }}" name="admin_reply" rows="2" maxlength="1000"
                            placeholder="Tulis balasan untuk ulasan ini...">{{ $review->admin_reply }}</textarea>
                        <button type="submit" class="btn-mark-read">Simpan balasan</button>
                    </form>
                </article>
            @empty
                <div class="empty-state">
                    @if($hasActiveFilter)
                        Tidak ada ulasan yang cocok dengan filter atau pencarian.
                        <a href="{{ route('admin.reviews') }}"
                            style="color: #1E1E1E; font-weight: 600; text-decoration: underline; margin-left: 4px;">
                            Reset filter
                        </a>
                    @else
                        Belum ada ulasan pelanggan.
                    @endif
                </div>
            @endforelse
        </div>

        <div class="catalog-footer">
            <span class="catalog-footer__info">
                @if($reviews->total() > 0)
                    Menampilkan {{ $reviews->firstItem() }}&ndash;{{ $reviews->lastItem() }} dari {{ $reviews->total() }} ulasan
                @else
                    Menampilkan 0 ulasan
                @endif
            </span>
            @include('admin.partials.pagination', ['paginator' => $reviews, 'label' => 'Navigasi halaman ulasan'])
        </div>
    </section>
@endsection
