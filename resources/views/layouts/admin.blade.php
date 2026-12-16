<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Cilengko Orchid</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Phosphor Icons (https://phosphoricons.com/) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.2/src/regular/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.2/src/fill/style.css">

    <link rel="stylesheet" href="{{ asset('css/Dashboard.css') }}">
    @stack('styles')
</head>

<body>
    <div class="admin-shell">
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- SIDEBAR -->
        <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi Admin">
            <div class="admin-sidebar__top">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                    <svg class="admin-brand__logo" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path d="M26 8C17.1634 8 10 15.1634 10 24C10 32.8366 17.1634 40 26 40" stroke="currentColor"
                            stroke-width="6.5" stroke-linecap="round" />
                        <path
                            d="M26 17L28.1 20.4L32 20.5L30.1 24L32 27.5L28.1 27.6L26 31L23.9 27.6L20 27.5L21.9 24L20 20.5L23.9 20.4L26 17Z"
                            fill="currentColor" />
                    </svg>
                    <div class="admin-brand__text">
                        <span class="admin-brand__name">Cilengko</span>
                        <span class="admin-brand__sub">Orchid</span>
                    </div>
                </a>

                <span class="admin-space-badge">Admin Space</span>

                <div class="sidebar-group">
                    <div class="sidebar-group__label">Kelola Website</div>
                    <nav class="sidebar-nav">
                        <a href="{{ route('admin.dashboard') }}"
                            class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'sidebar-link--active' : '' }}">
                            <span class="sidebar-link__left">
                                <i class="ph ph-squares-four" aria-hidden="true"></i>
                                <span>Dashboard</span>
                            </span>
                        </a>
                        <a href="#katalog-anggrek" class="sidebar-link">
                            <span class="sidebar-link__left">
                                <i class="ph ph-cube" aria-hidden="true"></i>
                                <span>Katalog anggrek</span>
                            </span>
                        </a>
                        <a href="#halaman-web" class="sidebar-link">
                            <span class="sidebar-link__left">
                                <i class="ph ph-file-text" aria-hidden="true"></i>
                                <span>Halaman web</span>
                            </span>
                        </a>

                        <a href="{{ route('admin.orders') }}"
                            class="sidebar-link {{ request()->routeIs('admin.orders') || request()->routeIs('admin.order.detail') ? 'sidebar-link--active' : '' }}">
                            <span class="sidebar-link__left">
                                <i class="ph ph-shopping-bag" aria-hidden="true"></i>
                                <span>Pesanan</span>
                            </span>
                        </a>
                        
                        <a href="{{ route('admin.messages') }}"
                            class="sidebar-link {{ request()->routeIs('admin.messages') ? 'sidebar-link--active' : '' }}">
                            <span class="sidebar-link__left">
                                <i class="ph ph-chat-text" aria-hidden="true"></i>
                                <span>Pesan masuk</span>
                            </span>
                            <span class="sidebar-link__badge">{{ $unreadCount ?? 0 }}</span>
                        </a>
                        <a href="{{ route('admin.reviews') }}"
                            class="sidebar-link {{ request()->routeIs('admin.reviews') ? 'sidebar-link--active' : '' }}">
                            <span class="sidebar-link__left">
                                <i class="ph ph-star" aria-hidden="true"></i>
                                <span>Ulasan</span>
                            </span>
                            <span class="sidebar-link__badge">{{ $pendingReviewCount ?? \App\Models\Testimoni::where('is_approved', false)->count() }}</span>
                        </a>
                        <a href="#statistik-pengunjung" class="sidebar-link">
                            <span class="sidebar-link__left">
                                <i class="ph ph-chart-line" aria-hidden="true"></i>
                                <span>Statistik</span>
                            </span>
                        </a>
                    </nav>
                </div>

                <div class="sidebar-group">
                    <div class="sidebar-group__label">Preferensi</div>
                    <nav class="sidebar-nav">
                        <a href="#pengaturan" class="sidebar-link">
                            <span class="sidebar-link__left">
                                <i class="ph ph-gear" aria-hidden="true"></i>
                                <span>Pengaturan</span>
                            </span>
                        </a>
                        <a href="#pusat-bantuan" class="sidebar-link">
                            <span class="sidebar-link__left">
                                <i class="ph ph-question" aria-hidden="true"></i>
                                <span>Pusat bantuan</span>
                            </span>
                        </a>
                    </nav>
                </div>

                <div class="sidebar-promo">
                    <div class="sidebar-promo__img-wrap">
                        <img src="{{ asset('images/petani.png') }}" alt="Kebun Cilengko Orchid"
                            class="sidebar-promo__img">
                    </div>
                    <div class="sidebar-promo__title">Grace in Every Petal</div>
                    <p class="sidebar-promo__desc">Website siap menyambut pencinta anggrek.</p>
                    <a href="{{ url('/') }}" class="sidebar-promo__link">
                        <span>Lihat website</span>
                        <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <img src="{{ asset('images/haerin-hijau.png') }}" alt="Admin Cilengko" class="sidebar-user__avatar">
                    <div>
                        <div class="sidebar-user__name">Admin Cilengko</div>
                        <div class="sidebar-user__role">Administrator</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-logout"
                        style="background: none; border: 0; cursor: pointer; font: inherit;">
                        <i class="ph ph-sign-out" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN WORKSPACE -->
        <div class="admin-main">
            <!-- TOPBAR -->
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu navigasi">
                        <i class="ph ph-list" aria-hidden="true"></i>
                    </button>
                    <div class="topbar-breadcrumb" aria-label="Breadcrumb">
                        <span>Admin</span>
                        <span>/</span>
                        <span class="topbar-breadcrumb__current">@yield('breadcrumb', 'Dashboard')</span>
                    </div>
                </div>

                <div class="topbar-search">
                    <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="globalAdminSearch" class="topbar-search__input"
                        placeholder="Cari katalog, pesan, atau halaman..."
                        aria-label="Cari katalog, pesan, atau halaman">
                </div>

                <div class="topbar-actions">
                    <a href="{{ url('/') }}" class="btn-visit">
                        <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
                        <span>Lihat website</span>
                    </a>

                    <button type="button" class="topbar-bell" aria-label="Notifikasi">
                        <i class="ph ph-bell" aria-hidden="true"></i>
                        <span class="topbar-bell__dot" aria-hidden="true"></span>
                    </button>

                    <button type="button" class="topbar-profile" aria-label="Profil Administrator">
                        <img src="{{ asset('images/haerin-hijau.png') }}" alt="Admin Cilengko"
                            class="topbar-profile__avatar">
                        <div class="topbar-profile__meta">
                            <span class="topbar-profile__name">Admin Cilengko</span>
                            <span class="topbar-profile__role">Administrator</span>
                        </div>
                        <i class="ph ph-caret-down topbar-profile__caret" aria-hidden="true"></i>
                    </button>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="admin-content">
                @yield('content')
            </main>

            <footer class="admin-footer">
                <span>&copy; 2026 Cilengko Orchid. All rights reserved.</span>
                <span>Pratinjau dashboard &bull; Data contoh</span>
            </footer>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const menuBtn = document.getElementById('mobileMenuBtn');

            function setSidebarOpen(open) {
                sidebar?.classList.toggle('is-open', open);
                backdrop?.classList.toggle('is-open', open);
            }

            menuBtn?.addEventListener('click', () => setSidebarOpen(true));
            backdrop?.addEventListener('click', () => setSidebarOpen(false));
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setSidebarOpen(false);
                }
            });
        })();

        // Pindahkan warna hijau ke menu yang diklik
        const sidebarLinks = document.querySelectorAll('.sidebar-link');

        function setActiveLink() {
            const target = document.querySelector('.sidebar-link[href="' + window.location.hash + '"]');
            if (!target) {
                return;
            }
            sidebarLinks.forEach((link) => link.classList.remove('sidebar-link--active'));
            target.classList.add('sidebar-link--active');
        }

        window.addEventListener('hashchange', setActiveLink);
        setActiveLink();
    </script>
    @stack('scripts')
</body>

</html>