@extends('layouts.admin')

@section('title', 'Kelola Ulasan')
@section('breadcrumb', 'Ulasan')

@section('content')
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

    <section class="messages-page">
        <div class="messages-page__head">
            <div>
                <h2 class="messages-page__title">Daftar ulasan</h2>
                <p class="messages-page__subtitle">{{ $pendingCount }} menunggu persetujuan &bull; {{ $approvedCount }} sudah tampil</p>
            </div>
            <span class="pill-new">{{ $reviews->count() }} total ulasan</span>
        </div>

        <div class="review-admin-list">
            @forelse ($reviews as $review)
                <article class="review-admin-item">
                    <div class="review-admin-item__top">
                        <div>
                            <div class="review-admin-item__name">{{ $review->nama_pelanggan }}</div>
                            <div class="review-admin-item__meta">
                                {{ $review->role ?: 'Pelanggan' }}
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
                <div class="empty-state">Belum ada ulasan pelanggan.</div>
            @endforelse
        </div>
    </section>
@endsection
