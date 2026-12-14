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
                                <svg
                                    class="visitor-chart-svg"
                                    viewBox="0 0 {{ $svgW }} {{ $svgH }}"
                                    preserveAspectRatio="none"
                                    role="img"
                                    aria-label="Grafik statistik pengunjung 1 hingga 30 November 2026"
                                >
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
                                        <line
                                            x1="{{ $padLeft }}"
                                            y1="{{ $tickY }}"
                                            x2="{{ $svgW - $padRight }}"
                                            y2="{{ $tickY }}"
                                            stroke="#EEF2EC"
                                            stroke-width="1"
                                        />
                                        <text
                                            x="{{ $padLeft - 10 }}"
                                            y="{{ $tickY + 4 }}"
                                            text-anchor="end"
                                            fill="#8B948D"
                                            font-size="10.5"
                                            font-family="Plus Jakarta Sans, sans-serif"
                                        >{{ $tick }}</text>
                                    @endforeach

                                    <path d="{{ $areaPath }}" fill="url(#visitorAreaGrad)" />
                                    <path
                                        d="{{ $linePath }}"
                                        fill="none"
                                        stroke="#76C143"
                                        stroke-width="2.2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    @foreach ($xLabelIndices as $idx)
                                        @if (isset($points[$idx]))
                                            <text
                                                x="{{ $points[$idx]['x'] }}"
                                                y="{{ $svgH - 4 }}"
                                                text-anchor="{{ $idx === 0 ? 'start' : ($idx === 29 ? 'end' : 'middle') }}"
                                                fill="#8B948D"
                                                font-size="10.5"
                                                font-family="Plus Jakarta Sans, sans-serif"
                                            >{{ $points[$idx]['date'] }}</text>
                                        @endif
                                    @endforeach

                                    @foreach ($points as $p)
                                        <circle
                                            cx="{{ $p['x'] }}"
                                            cy="{{ $p['y'] }}"
                                            r="10"
                                            fill="transparent"
                                            class="chart-hit-point"
                                            data-date="{{ $p['date'] }}"
                                            data-value="{{ $p['value'] }}"
                                            data-x-pct="{{ round(($p['x'] / $svgW) * 100, 2) }}"
                                            data-y-pct="{{ round(($p['y'] / $svgH) * 100, 2) }}"
                                        />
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
                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{ $item['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar__fill {{ $item['bar_class'] }}" style="width: {{ $item['percent'] }}%;"></div>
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

                            <div class="catalog-toolbar">
                                <div class="filter-tabs" role="tablist" aria-label="Filter status katalog">
                                    <button type="button" class="filter-tab is-active" data-status-filter="all" role="tab" aria-selected="true">
                                        <span>Semua</span>
                                        <span class="filter-tab__count">{{ $orchids->count() }}</span>
                                    </button>
                                    <button type="button" class="filter-tab" data-status-filter="aktif" role="tab" aria-selected="false">
                                        <span>Aktif</span>
                                        <span class="filter-tab__count">{{ $orchids->where('status', 'aktif')->count() }}</span>
                                    </button>
                                    <button type="button" class="filter-tab" data-status-filter="draf" role="tab" aria-selected="false">
                                        <span>Draf</span>
                                        <span class="filter-tab__count">{{ $orchids->where('status', '!=', 'aktif')->count() }}</span>
                                    </button>
                                </div>

                                <div class="table-search">
                                    <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
                                    <input
                                        type="search"
                                        id="catalogSearchInput"
                                        class="table-search__input"
                                        placeholder="Cari anggrek..."
                                        aria-label="Cari anggrek"
                                    >
                                </div>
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
                                        @foreach ($orchids as $orchid)
                                            <tr
                                                class="catalog-row"
                                                data-status="{{ $orchid->status === 'aktif' ? 'aktif' : 'draf' }}"
                                                data-search="{{ strtolower($orchid['name'] . ' ' . $orchid['sku']) }}"
                                            >
                                                <td>
                                                    <div class="orchid-cell">
                                                        {{-- <img src="{{ asset($orchid['image']) }}" alt="{{ $orchid['name'] }}" class="orchid-cell__img"> --}}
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
                                                            <button type="submit" class="action-icon-btn" style="color: #ef4444;" aria-label="Hapus {{ $orchid->name }}">
                                                                <i class="ph ph-trash" aria-hidden="true"></i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr class="catalog-empty-row" id="catalogEmptyRow" style="display: none;">
                                            <td colspan="5">Tidak ada anggrek yang cocok dengan filter atau pencarian.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="catalog-footer">
                                <span class="catalog-footer__info" id="catalogCountInfo">Menampilkan {{ $orchids->count() }} anggrek</span>
                                <div class="pagination" aria-label="Navigasi halaman katalog">
                                    <button type="button" class="pagination__btn" aria-label="Halaman sebelumnya">
                                        <i class="ph ph-caret-left" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="pagination__btn pagination__btn--active" aria-current="page">1</button>
                                    <button type="button" class="pagination__btn" aria-label="Halaman berikutnya">
                                        <i class="ph ph-caret-right" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </article>

                        <article class="panel-card" id="pesan-masuk">
                            <div class="inbox-header">
                                <h2 class="panel-card__title">Pesan masuk</h2>
                                <span class="pill-new">8 baru</span>
                            </div>
                            <p class="panel-card__subtitle">Percakapan terbaru dari halaman kontak.</p>

                            <div class="inbox-list">
                                @foreach ($recentMessages as $message)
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
                                @endforeach
                            </div>

                            <a href="#pesan-masuk" class="panel-card__link" style="justify-content: space-between; width: 100%;">
                                <span>Buka semua pesan</span>
                                <i class="ph ph-arrow-right" aria-hidden="true"></i>
                            </a>

                            <hr class="section-divider" id="ulasan-pelanggan">

                            <h2 class="panel-card__title">Ulasan pelanggan</h2>
                            <div class="reviews-summary">
                                <span class="reviews-summary__score">4,9</span>
                                <div>
                                    <div class="reviews-summary__stars" aria-label="Rating 5 dari 5 bintang">
                                        <i class="ph-fill ph-star" aria-hidden="true"></i>
                                        <i class="ph-fill ph-star" aria-hidden="true"></i>
                                        <i class="ph-fill ph-star" aria-hidden="true"></i>
                                        <i class="ph-fill ph-star" aria-hidden="true"></i>
                                        <i class="ph-fill ph-star" aria-hidden="true"></i>
                                    </div>
                                    <div class="reviews-summary__count">dari 126 ulasan</div>
                                </div>
                            </div>

                            <a href="#ulasan-pelanggan" class="reviews-pending-pill">
                                <span>3 ulasan menunggu persetujuan</span>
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

        // Catalog filter tabs + search
        const filterTabs = document.querySelectorAll('[data-status-filter]');
        const catalogSearch = document.getElementById('catalogSearchInput');
        const globalSearch = document.getElementById('globalAdminSearch');
        const rows = document.querySelectorAll('.catalog-row');
        const emptyRow = document.getElementById('catalogEmptyRow');
        const countInfo = document.getElementById('catalogCountInfo');

        let activeStatus = 'all';

        function applyCatalogFilter() {
            const term = ((catalogSearch?.value || '') || (globalSearch?.value || '')).trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach((row) => {
                const status = row.getAttribute('data-status');
                const haystack = row.getAttribute('data-search') || '';
                const matchesStatus = activeStatus === 'all' || status === activeStatus;
                const matchesSearch = term === '' || haystack.includes(term);

                const show = matchesStatus && matchesSearch;
                row.style.display = show ? '' : 'none';
                if (show) {
                    visibleCount += 1;
                }
            });

            if (emptyRow) {
                emptyRow.style.display = visibleCount === 0 ? '' : 'none';
            }

            if (countInfo) {
                countInfo.textContent = visibleCount === 0
                    ? 'Menampilkan 0 anggrek'
                    : `Menampilkan ${visibleCount} dari ${rows.length} anggrek`;
            }
        }

        filterTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeStatus = tab.getAttribute('data-status-filter') || 'all';
                filterTabs.forEach((btn) => {
                    const isCurrent = btn === tab;
                    btn.classList.toggle('is-active', isCurrent);
                    btn.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
                });
                applyCatalogFilter();
            });
        });

                // Tekan Enter di pencarian atas untuk loncat ke katalog
        globalSearch?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                document.getElementById('katalog-anggrek')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
        
        catalogSearch?.addEventListener('input', applyCatalogFilter);
        globalSearch?.addEventListener('input', () => {
            if (catalogSearch && globalSearch) {
                catalogSearch.value = globalSearch.value;
            }
            applyCatalogFilter();
        });
    })();
</script>
@endpush
