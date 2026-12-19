@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')

@section('content')
    @if (session('success'))
        <div style="padding: 14px 18px; margin-bottom: 16px; border-radius: 12px; background: #eef8e6; color: #3f7d1f;">
            {{ session('success') }}
        </div>
    @endif
    <!-- PAGE HEADER -->
    <section class="page-head">
        <div>
            <p class="page-head__eyebrow">Ringkasan website</p>
            <h1 class="page-head__title">Dashboard</h1>
            <p class="page-head__subtitle">Selamat datang kembali! Pantau pertumbuhan Cilengko Orchid hari ini.</p>
        </div>

        <div class="page-head__actions">
            <button type="button" class="btn-date">
                <i class="ph ph-calendar-blank" aria-hidden="true"></i>
                <span>1&ndash;30 Nov 2026</span>
                <i class="ph ph-caret-down" aria-hidden="true"></i>
            </button>
            <a href="{{ route('admin.product.create') }}" class="btn-primary-green">
                <i class="ph ph-plus"></i> <span>Tambah anggrek</span>
            </a>
        </div>
    </section>

    <!-- KPI CARDS -->
    <section class="kpi-grid" aria-label="Ringkasan metrik">
        @foreach ($kpis as $kpi)
            <article class="kpi-card">
                <div class="kpi-card__top">
                    <span class="kpi-card__label">{{ $kpi['label'] }}</span>
                    <i class="ph {{ $kpi['icon'] }} kpi-card__icon" aria-hidden="true"></i>
                </div>
                <div class="kpi-card__value">{{ $kpi['value'] }}</div>
                <div class="kpi-card__bottom">
                    <span class="kpi-pill">{{ $kpi['badge'] }}</span>
                    <span class="kpi-card__hint">{{ $kpi['hint'] }}</span>
                </div>
            </article>
        @endforeach
    </section>

    <!-- MIDDLE ROW: VISITOR CHART & MARKETPLACE CLICKS -->
    <section class="dashboard-grid">
        @php
            $svgW = 720;
            $svgH = 205;
            $padLeft = 36;
            $padRight = 10;
            $padTop = 12;
            $padBottom = 26;
            $plotW = $svgW - $padLeft - $padRight;
            $plotH = $svgH - $padTop - $padBottom;
            $maxVal = 900;
            $count = max(count($visitorSeries) - 1, 1);

            $points = [];
            foreach ($visitorSeries as $index => $point) {
                $x = $padLeft + ($index / $count) * $plotW;
                $y = $padTop + $plotH - ($point['value'] / $maxVal) * $plotH;
                $points[] = [
                    'x' => round($x, 2),
                    'y' => round($y, 2),
                    'date' => $point['date'],
                    'value' => $point['value'],
                ];
            }

            $linePath = collect($points)
                ->map(fn(array $p, int $idx): string => ($idx === 0 ? 'M' : 'L') . " {$p['x']} {$p['y']}")
                ->implode(' ');

            $firstPoint = $points[0];
            $lastPoint = $points[count($points) - 1];
            $areaPath = $linePath
                . ' L ' . $lastPoint['x'] . ' ' . ($padTop + $plotH)
                . ' L ' . $firstPoint['x'] . ' ' . ($padTop + $plotH)
                . ' Z';

            $yTicks = [900, 600, 300, 0];
            $xLabelIndices = [0, 4, 9, 14, 19, 24, 29];
        @endphp

        <article class="panel-card" id="statistik-pengunjung">
            <div class="panel-card__head">
                <div>
                    <h2 class="panel-card__title">Statistik pengunjung</h2>
                </div>
                <div class="chart-controls">
                    <span class="chart-legend">
                        <span class="chart-legend__dot" aria-hidden="true"></span>
                        <span>Pengunjung</span>
                    </span>
                    <button type="button" class="chart-period-btn">
                        <span>Bulanan</span>
                        <i class="ph ph-caret-down" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="chart-metric">
                <span class="chart-metric__value">12.840</span>
                <span class="chart-metric__delta">18,6% dari bulan lalu</span>
            </div>

            <div class="visitor-chart-wrap" id="visitorChartWrap">
                <svg class="visitor-chart-svg" viewBox="0 0 {{ $svgW }} {{ $svgH }}" preserveAspectRatio="none" role="img"
                    aria-label="Grafik statistik pengunjung 1 hingga 30 November 2026">
                    <defs>
                        <linearGradient id="visitorAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#76C143" stop-opacity="0.24" />
                            <stop offset="100%" stop-color="#76C143" stop-opacity="0.03" />
                        </linearGradient>
                    </defs>

                    @foreach ($yTicks as $tick)
                        @php
                            $tickY = round($padTop + $plotH - ($tick / $maxVal) * $plotH, 2);
                        @endphp
                        <line x1="{{ $padLeft }}" y1="{{ $tickY }}" x2="{{ $svgW - $padRight }}" y2="{{ $tickY }}"
                            stroke="#EEF2EC" stroke-width="1" />
                        <text x="{{ $padLeft - 10 }}" y="{{ $tickY + 4 }}" text-anchor="end" fill="#8B948D" font-size="10.5"
                            font-family="Plus Jakarta Sans, sans-serif">{{ $tick }}</text>
                    @endforeach

                    <path d="{{ $areaPath }}" fill="url(#visitorAreaGrad)" />
                    <path d="{{ $linePath }}" fill="none" stroke="#76C143" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round" />

                    @foreach ($xLabelIndices as $idx)
                        @if (isset($points[$idx]))
                            <text x="{{ $points[$idx]['x'] }}" y="{{ $svgH - 4 }}"
                                text-anchor="{{ $idx === 0 ? 'start' : ($idx === 29 ? 'end' : 'middle') }}" fill="#8B948D"
                                font-size="10.5" font-family="Plus Jakarta Sans, sans-serif">{{ $points[$idx]['date'] }}</text>
                        @endif
                    @endforeach

                    @foreach ($points as $p)
                        <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="10" fill="transparent" class="chart-hit-point"
                            data-date="{{ $p['date'] }}" data-value="{{ $p['value'] }}"
                            data-x-pct="{{ round(($p['x'] / $svgW) * 100, 2) }}"
                            data-y-pct="{{ round(($p['y'] / $svgH) * 100, 2) }}" />
                    @endforeach
                </svg>

                <div class="chart-tooltip" id="visitorChartTooltip" aria-hidden="true"></div>
            </div>
        </article>

        <article class="panel-card">
            <div class="panel-card__head">
                <div>
                    <h2 class="panel-card__title">Klik marketplace</h2>
                </div>
            </div>

            <div class="marketplace-metric">
                <span class="marketplace-metric__value">1.248</span>
                <span class="marketplace-metric__hint">klik dari website</span>
            </div>

            <div class="marketplace-list">
                @foreach ($marketplaceClicks as $item)
                    <div class="marketplace-row">
                        <div class="marketplace-row__meta">
                            <span class="marketplace-row__name">{{ $item['name'] }}</span>
                            <div class="marketplace-row__stats">
                                <span class="marketplace-row__clicks">{{ $item['clicks'] }}</span>
                                <span class="marketplace-row__pct">{{ $item['percent'] }}%</span>
                            </div>
                        </div>
                        <div class="progress-bar" role="progressbar" aria-valuenow="{{ $item['percent'] }}" aria-valuemin="0"
                            aria-valuemax="100">
                            <div class="progress-bar__fill {{ $item['bar_class'] }}" style="width: {{ $item['percent'] }}%;">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <a href="#pengaturan" class="panel-card__footer-link">
                <span>Kelola tautan marketplace</span>
                <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
            </a>
        </article>
    </section>

    <!-- BOTTOM ROW: ORCHID CATALOG & INBOX / REVIEWS -->
    <section class="dashboard-grid">
        <article class="panel-card" id="katalog-anggrek">
            <div class="panel-card__head">
                <div>
                    <h2 class="panel-card__title">Katalog anggrek</h2>
                    <p class="panel-card__subtitle">Kelola koleksi dan ketersediaan anggrek Anda.</p>
                </div>
                <a href="{{ url('/catalog') }}" class="panel-card__link">
                    <span>Lihat semua</span>
                    <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>

            @php
                $catalogTabUrl = fn (string $status) => route('admin.dashboard', array_filter([
                    'catalog_search' => $catalogSearch !== '' ? $catalogSearch : null,
                    'catalog_status' => $status !== '' ? $status : null,
                ], fn ($value) => $value !== null)) . '#katalog-anggrek';
            @endphp

            <div class="catalog-toolbar">
                <div class="filter-tabs" role="tablist" aria-label="Filter status katalog">
                    <a href="{{ $catalogTabUrl('') }}" class="filter-tab {{ $catalogStatus === '' ? 'is-active' : '' }}"
                        role="tab" aria-selected="{{ $catalogStatus === '' ? 'true' : 'false' }}">
                        <span>Semua</span>
                        <span class="filter-tab__count">{{ $catalogCounts['all'] }}</span>
                    </a>
                    <a href="{{ $catalogTabUrl('aktif') }}" class="filter-tab {{ $catalogStatus === 'aktif' ? 'is-active' : '' }}"
                        role="tab" aria-selected="{{ $catalogStatus === 'aktif' ? 'true' : 'false' }}">
                        <span>Aktif</span>
                        <span class="filter-tab__count">{{ $catalogCounts['aktif'] }}</span>
                    </a>
                    <a href="{{ $catalogTabUrl('draf') }}" class="filter-tab {{ $catalogStatus === 'draf' ? 'is-active' : '' }}"
                        role="tab" aria-selected="{{ $catalogStatus === 'draf' ? 'true' : 'false' }}">
                        <span>Draf</span>
                        <span class="filter-tab__count">{{ $catalogCounts['draf'] }}</span>
                    </a>
                </div>

                <form id="catalogSearchForm" action="{{ route('admin.dashboard') }}#katalog-anggrek" method="GET"
                    class="table-search" role="search">
                    @if($catalogStatus !== '')
                        <input type="hidden" name="catalog_status" value="{{ $catalogStatus }}">
                    @endif
                    <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="catalogSearchInput" name="catalog_search"
                        value="{{ $catalogSearch }}" class="table-search__input"
                        placeholder="Cari nama, SKU, harga, atau deskripsi..." aria-label="Cari anggrek">
                    <button type="submit" class="table-search__submit" aria-label="Cari anggrek">
                        <i class="ph ph-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>
            </div>

            <div class="catalog-table-wrap">
                <table class="catalog-table">
                    <thead>
                        <tr>
                            <th>Nama anggrek</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Diperbarui</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="catalogTableBody">
                        @forelse ($orchids as $orchid)
                            <tr class="catalog-row">
                                <td>
                                    <div class="orchid-cell">
                                        {{-- <img src="{{ asset($orchid['image']) }}" alt="{{ $orchid['name'] }}"
                                            class="orchid-cell__img"> --}}
                                        <div>
                                            <div class="orchid-cell__name">{{  $orchid->name }}</div>
                                            <div class="orchid-cell__sku">{{ $orchid->sku }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $orchid->stock }}</td>
                                <td>
                                    @if ($orchid->status === 'aktif')
                                        <span class="status-badge status-badge--active">
                                            <span class="status-badge__dot" aria-hidden="true"></span>
                                            <span>Aktif</span>
                                        </span>
                                    @else
                                        <span class="status-badge status-badge--draft">
                                            <span class="status-badge__dot" aria-hidden="true"></span>
                                            <span>Draf</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted-cell">{{ $orchid->updated_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <div style="display: flex; gap: 8px; align-items: center;">

                                        <!-- edit -->
                                        <a href="{{ route('admin.product.edit', $orchid->id) }}" class="action-icon-btn"
                                            aria-label="Edit {{ $orchid->name }}">
                                            <i class="ph ph-pencil-simple" aria-hidden="true"></i>
                                        </a>

                                        <!-- hapus -->
                                        <form action="{{ route('admin.product.destroy', $orchid->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?');" style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-icon-btn" style="color: #ef4444;"
                                                aria-label="Hapus {{ $orchid->name }}">
                                                <i class="ph ph-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #9CA3AF;">
                                    @if($catalogSearch !== '' || $catalogStatus !== '')
                                        Tidak ada anggrek yang cocok dengan filter atau pencarian.
                                        <a href="{{ route('admin.dashboard') }}#katalog-anggrek"
                                            style="color: #1E1E1E; font-weight: 600; text-decoration: underline; margin-left: 4px;">
                                            Reset filter
                                        </a>
                                    @else
                                        Belum ada produk anggrek.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="catalog-footer">
                <span class="catalog-footer__info">
                    @if($orchids->total() > 0)
                        Menampilkan {{ $orchids->firstItem() }}&ndash;{{ $orchids->lastItem() }} dari {{ $orchids->total() }} anggrek
                    @else
                        Menampilkan 0 anggrek
                    @endif
                </span>
                @if ($orchids->hasPages())
                    <nav class="pagination" aria-label="Navigasi halaman katalog">
                        @if($orchids->onFirstPage())
                            <span class="pagination__btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                                <i class="ph ph-caret-left" aria-hidden="true"></i>
                            </span>
                        @else
                            <a href="{{ $orchids->previousPageUrl() }}" class="pagination__btn" rel="prev"
                                aria-label="Halaman sebelumnya">
                                <i class="ph ph-caret-left" aria-hidden="true"></i>
                            </a>
                        @endif

                        @foreach($orchids->getUrlRange(max(1, $orchids->currentPage() - 2), min($orchids->lastPage(), $orchids->currentPage() + 2)) as $page => $url)
                            @if($page === $orchids->currentPage())
                                <span class="pagination__btn pagination__btn--active" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="pagination__btn" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($orchids->hasMorePages())
                            <a href="{{ $orchids->nextPageUrl() }}" class="pagination__btn" rel="next"
                                aria-label="Halaman berikutnya">
                                <i class="ph ph-caret-right" aria-hidden="true"></i>
                            </a>
                        @else
                            <span class="pagination__btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                                <i class="ph ph-caret-right" aria-hidden="true"></i>
                            </span>
                        @endif
                    </nav>
                @endif
            </div>
        </article>

        <article class="panel-card" id="dashboard-pesan-masuk">
            <div class="inbox-header">
                <h2 class="panel-card__title">Pesan masuk</h2>
                <span class="pill-new">{{ $unreadCount }} baru</span>
            </div>
            <p class="panel-card__subtitle">Percakapan terbaru dari halaman kontak.</p>

            <div class="inbox-list">
                @forelse ($recentMessages as $message)
                    <div class="inbox-item">
                        <div class="inbox-item__top">
                            <span class="inbox-item__sender">
                                @if ($message['unread'])
                                    <span class="inbox-item__dot" aria-hidden="true"></span>
                                @endif
                                <span>{{ $message['sender'] }}</span>
                            </span>
                            <span class="inbox-item__time">{{ $message['time'] }}</span>
                        </div>
                        <p class="inbox-item__excerpt">{{ $message['excerpt'] }}</p>
                    </div>
                @empty
                    <p class="reviews-summary__count">Belum ada pesan masuk.</p>
                @endforelse
            </div>

            <a href="{{ route('admin.messages') }}" class="panel-card__link"
                style="justify-content: space-between; width: 100%;">
                <span>Buka semua pesan</span>
                <i class="ph ph-arrow-right" aria-hidden="true"></i>
            </a>

            <hr class="section-divider" id="ulasan-pelanggan">

            <h2 class="panel-card__title">Ulasan pelanggan</h2>
            @if ($reviewCount > 0)
                <div class="reviews-summary">
                    <span class="reviews-summary__score">{{ number_format($averageRating, 1, ',', '.') }}</span>
                    <div>
                        <div class="reviews-summary__stars" aria-label="Rating {{ number_format($averageRating, 1, ',', '.') }} dari 5 bintang">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="ph{{ $i <= round($averageRating) ? '-fill' : '' }} ph-star" aria-hidden="true"></i>
                            @endfor
                        </div>
                        <div class="reviews-summary__count">dari {{ $reviewCount }} ulasan</div>
                    </div>
                </div>

                @if ($latestReviews->isNotEmpty())
                    <div class="reviews-latest">
                        @foreach ($latestReviews as $review)
                            <div class="reviews-latest__item">
                                <div class="reviews-latest__head">
                                    <span class="reviews-latest__name">{{ $review->nama_pelanggan }}</span>
                                    <span class="reviews-latest__rating">{{ $review->rating }}/5</span>
                                </div>
                                <p class="reviews-latest__text">{{ \Illuminate\Support\Str::limit($review->isi_ulasan, 90) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <p class="reviews-summary__count">Belum ada ulasan pelanggan.</p>
            @endif

            <a href="{{ route('admin.reviews') }}" class="reviews-pending-pill">
                <span>{{ $pendingReviewCount > 0 ? $pendingReviewCount . ' ulasan menunggu persetujuan' : 'Kelola ulasan pelanggan' }}</span>
                <i class="ph ph-arrow-right" aria-hidden="true"></i>
            </a>
        </article>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            // Visitor chart tooltip interaction
            const chartWrap = document.getElementById('visitorChartWrap');
            const tooltip = document.getElementById('visitorChartTooltip');
            const hitPoints = document.querySelectorAll('.chart-hit-point');

            hitPoints.forEach((point) => {
                point.addEventListener('mouseenter', () => {
                    if (!tooltip || !chartWrap) {
                        return;
                    }
                    const date = point.getAttribute('data-date');
                    const val = point.getAttribute('data-value');
                    const xPct = point.getAttribute('data-x-pct');
                    const yPct = point.getAttribute('data-y-pct');

                    tooltip.textContent = `${date}: ${val} pengunjung`;
                    tooltip.style.left = `${xPct}%`;
                    tooltip.style.top = `${yPct}%`;
                    tooltip.classList.add('is-visible');
                });

                point.addEventListener('mouseleave', () => {
                    tooltip?.classList.remove('is-visible');
                });
            });

            // Pencarian di topbar diarahkan ke form pencarian katalog server-side
            const globalSearch = document.getElementById('globalAdminSearch');
            const catalogSearchForm = document.getElementById('catalogSearchForm');
            const catalogSearchInput = document.getElementById('catalogSearchInput');

            globalSearch?.addEventListener('keydown', (event) => {
                if (event.key !== 'Enter' || !catalogSearchForm || !catalogSearchInput) {
                    return;
                }

                event.preventDefault();
                catalogSearchInput.value = globalSearch.value.trim();
                catalogSearchForm.submit();
            });
        })();
    </script>
@endpush