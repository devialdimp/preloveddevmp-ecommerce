<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#d6336c">
    <title>PRELOVED DEVMP - ADMIN</title>
    <link rel="shortcut icon" href="{{ url('asset/icon dj db.ico') }}" type="image/x-icon">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ url('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ url('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ url('assets/compiled/css/iconly.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --dv-primary: #d6336c;
            --dv-primary-dark: #b02a5b;
            --dv-primary-soft: #fde8ef;
            --dv-text: #1f1f29;
            --dv-muted: #6b6b7b;
            --dv-border: #f0e4e9;
            --dv-bg: #fff7fa;
            --dv-sidebar-w: 264px;
            --dv-topbar-h: 68px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
        }

        body.dv-admin {
            font-family: 'Nunito Sans', 'Segoe UI', system-ui, sans-serif;
            color: var(--dv-text);
            background: var(--dv-bg);
            font-size: 15px;
        }

        /* ===================== SIDEBAR ===================== */
        /* Modal Bootstrap selalu di atas sidebar & topbar */
        .modal-backdrop {
            z-index: 1050 !important;
        }

        .modal {
            z-index: 1060 !important;
        }

        .dv-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            width: var(--dv-sidebar-w);
            display: flex;
            flex-direction: column;
            background: #fff;
            border-right: 1px solid var(--dv-border);
            transition: transform .3s ease;
        }

        .dv-sidebar__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: var(--dv-topbar-h);
            padding: 0 20px;
            border-bottom: 1px solid var(--dv-border);
            flex-shrink: 0;
        }

        .dv-sidebar__logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
        }

        .dv-sidebar__logo img {
            height: 42px;
            width: auto;
        }

        .dv-sidebar__logo span {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .dv-sidebar__logo strong {
            font-size: 15px;
            font-weight: 800;
            color: var(--dv-text);
        }

        .dv-sidebar__logo small {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--dv-primary);
            text-transform: uppercase;
        }

        .dv-sidebar__close {
            display: none;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 10px;
            background: var(--dv-primary-soft);
            color: var(--dv-primary);
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .dv-sidebar__menu {
            flex: 1;
            overflow-y: auto;
            padding: 18px 14px 24px;
        }

        .dv-menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .dv-menu__title {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #a8a0a6;
            padding: 0 12px;
            margin: 6px 0 8px;
        }

        .dv-menu__title:not(:first-child) {
            margin-top: 22px;
        }

        .dv-menu__item {
            margin-bottom: 4px;
        }

        .dv-menu__link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 10px 12px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: var(--dv-text) !important;
            font-size: 14px;
            font-weight: 700;
            text-align: left;
            text-decoration: none !important;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .dv-menu__link>i:first-child {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f7f2f4;
            color: var(--dv-muted);
            font-size: 16px;
            flex-shrink: 0;
            transition: background .2s ease, color .2s ease;
        }

        .dv-menu__link:hover {
            background: var(--dv-primary-soft);
            color: var(--dv-primary) !important;
        }

        .dv-menu__link:hover>i:first-child {
            background: #fff;
            color: var(--dv-primary);
        }

        .dv-menu__item.active>.dv-menu__link {
            background: linear-gradient(135deg, var(--dv-primary) 0%, var(--dv-primary-dark) 100%);
            color: #fff !important;
            box-shadow: 0 8px 18px rgba(214, 51, 108, .25);
        }

        .dv-menu__item.active>.dv-menu__link>i:first-child {
            background: rgba(255, 255, 255, .2);
            color: #fff;
        }

        .dv-menu__caret {
            margin-left: auto;
            font-size: 12px;
            transition: transform .25s ease;
        }

        .dv-menu__item.open>.dv-menu__link .dv-menu__caret {
            transform: rotate(180deg);
        }

        .dv-submenu {
            list-style: none;
            margin: 0;
            padding: 0 0 0 58px;
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s ease;
        }

        .dv-menu__item.open>.dv-submenu {
            max-height: 300px;
        }

        .dv-submenu li a {
            position: relative;
            display: block;
            padding: 8px 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--dv-muted) !important;
            text-decoration: none !important;
            border-radius: 8px;
            transition: color .2s ease, background .2s ease;
        }

        .dv-submenu li a::before {
            content: '';
            position: absolute;
            left: -14px;
            top: 50%;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #d9cfd4;
            transform: translateY(-50%);
            transition: background .2s ease;
        }

        .dv-submenu li a:hover,
        .dv-submenu li.active a {
            color: var(--dv-primary) !important;
        }

        .dv-submenu li a:hover::before,
        .dv-submenu li.active a::before {
            background: var(--dv-primary);
        }

        .dv-submenu li.active a {
            font-weight: 800;
        }

        .dv-overlay {
            position: fixed;
            inset: 0;
            z-index: 1035;
            background: rgba(31, 31, 41, .45);
            opacity: 0;
            visibility: hidden;
            transition: opacity .3s ease, visibility .3s ease;
        }

        /* ===================== MAIN ===================== */
        .dv-main {
            margin-left: var(--dv-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .dv-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            height: var(--dv-topbar-h);
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 28px;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--dv-border);
        }

        .dv-burger {
            display: none;
            width: 40px;
            height: 40px;
            border: 1px solid var(--dv-border);
            border-radius: 12px;
            background: #fff;
            color: var(--dv-text);
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .dv-topbar h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: var(--dv-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dv-topbar__user {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .dv-topbar__user span {
            text-align: right;
            line-height: 1.2;
        }

        .dv-topbar__user strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
        }

        .dv-topbar__user small {
            font-size: 12px;
            color: var(--dv-muted);
        }

        .dv-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--dv-primary-soft);
            color: var(--dv-primary);
            font-size: 18px;
        }

        .dv-content {
            flex: 1;
            padding: 28px;
        }

        /* Kartu bawaan Mazer/Bootstrap di halaman anak ikut tampil lebih modern */
        .dv-content .card {
            background: #fff;
            border: 1px solid var(--dv-border);
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(31, 31, 41, .04);
        }

        .dv-content .card-header {
            background: transparent;
            border-bottom: 1px solid var(--dv-border);
        }

        .dv-footer {
            padding: 16px 28px;
            border-top: 1px solid var(--dv-border);
            background: #fff;
            font-size: 13px;
            color: var(--dv-muted);
            text-align: right;
        }

        .dv-footer p {
            margin: 0;
        }

        .dv-footer a {
            color: var(--dv-primary);
            font-weight: 700;
            text-decoration: none;
        }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 1199px) {
            .dv-sidebar {
                transform: translateX(-100%);
                box-shadow: 8px 0 30px rgba(31, 31, 41, .12);
            }

            body.dv-sidebar-open .dv-sidebar {
                transform: translateX(0);
            }

            body.dv-sidebar-open .dv-overlay {
                opacity: 1;
                visibility: visible;
            }

            .dv-sidebar__close,
            .dv-burger {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .dv-main {
                margin-left: 0;
            }
        }

        @media (max-width: 767px) {
            .dv-topbar {
                padding: 0 16px;
                gap: 10px;
            }

            .dv-topbar h4 {
                font-size: 16px;
            }

            .dv-topbar__user span {
                display: none;
            }

            .dv-content {
                padding: 18px 16px;
            }

            .dv-footer {
                padding: 14px 16px;
                text-align: center;
            }
        }
    </style>
</head>

<body class="dv-admin">
    <script src="{{ url('assets/static/js/initTheme.js') }}"></script>

    @php
        // hanya untuk menandai menu aktif (tampilan)
        $produkAktif = request()->is('stokbarang*') || request()->is('kategori*') || request()->is('satuan*');
        $transaksiAktif = request()->is('penjualan*') || request()->is('pembelian*');
    @endphp

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="dv-sidebar" id="dvSidebar">
        <div class="dv-sidebar__head">
            <a href="{{ url('admin') }}" class="dv-sidebar__logo">
                <img src="{{ url('assets/DEVMPPRE.png') }}" alt="Logo">
                <span>
                    <strong>PRELOVED DEVMP</strong>
                    <small>Admin Panel</small>
                </span>
            </a>
            <button type="button" class="dv-sidebar__close" data-dv-close aria-label="Tutup menu">
                <i class="bi bi-x"></i>
            </button>
        </div>

        <nav class="dv-sidebar__menu">
            <ul class="dv-menu">
                <li class="dv-menu__title">Menu</li>

                <li class="dv-menu__item {{ request()->is('admin') ? 'active' : '' }}">
                    <a href="{{ url('admin') }}" class="dv-menu__link">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="dv-menu__item has-sub {{ $produkAktif ? 'open' : '' }}">
                    <button type="button" class="dv-menu__link" data-dv-toggle>
                        <i class="bi bi-stack"></i>
                        <span>Data Produk</span>
                        <i class="bi bi-chevron-down dv-menu__caret"></i>
                    </button>
                    <ul class="dv-submenu">
                        <li class="{{ request()->is('stokbarang*') ? 'active' : '' }}">
                            <a href="{{ url('stokbarang') }}">Stok Produk</a>
                        </li>
                        <li class="{{ request()->is('kategori*') ? 'active' : '' }}">
                            <a href="{{ url('kategori') }}">Kategori Produk</a>
                        </li>
                        <li class="{{ request()->is('satuan*') ? 'active' : '' }}">
                            <a href="{{ url('satuan') }}">Satuan Produk</a>
                        </li>
                    </ul>
                </li>

                <li class="dv-menu__item has-sub {{ $transaksiAktif ? 'open' : '' }}">
                    <button type="button" class="dv-menu__link" data-dv-toggle>
                        <i class="bi bi-cash-coin"></i>
                        <span>Transaksi</span>
                        <i class="bi bi-chevron-down dv-menu__caret"></i>
                    </button>
                    <ul class="dv-submenu">
                        <li class="{{ request()->is('penjualan*') ? 'active' : '' }}">
                            <a href="{{ url('penjualan') }}">Penjualan</a>
                        </li>
                        <li class="{{ request()->is('pembelian*') ? 'active' : '' }}">
                            <a href="{{ url('pembelian') }}">Pembelian</a>
                        </li>
                    </ul>
                </li>

                <li class="dv-menu__title">User</li>

                <li class="dv-menu__item">
                    <a href="{{ url('#') }}" class="dv-menu__link">
                        <i class="bi bi-person-fill"></i>
                        <span>Admin</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <div class="dv-overlay" data-dv-close></div>

    {{-- ===================== MAIN ===================== --}}
    <div class="dv-main">
        <header class="dv-topbar">
            <button type="button" class="dv-burger" id="dvBurger" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            <h4>PRELOVED DEVMP - ADMIN</h4>

            <div class="dv-topbar__user">
                <span>
                    <strong>Admin</strong>
                    <small>Administrator</small>
                </span>
                <div class="dv-avatar"><i class="bi bi-person-fill"></i></div>
            </div>
        </header>

        <main class="dv-content page-content">
            @yield('content')
        </main>

        <footer class="dv-footer">
            <p>&copy; {{ date('Y') }} &middot; Developed by <a href="#">DEVMP</a></p>
        </footer>
    </div>

    {{-- Sidebar: buka/tutup di HP & toggle submenu (JS murni) --}}
    <script>
        (function() {
            var body = document.body;
            var burger = document.getElementById('dvBurger');

            if (burger) {
                burger.addEventListener('click', function() {
                    body.classList.add('dv-sidebar-open');
                });
            }

            document.querySelectorAll('[data-dv-close]').forEach(function(el) {
                el.addEventListener('click', function() {
                    body.classList.remove('dv-sidebar-open');
                });
            });

            document.querySelectorAll('[data-dv-toggle]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    btn.parentElement.classList.toggle('open');
                });
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') body.classList.remove('dv-sidebar-open');
            });
        })();
    </script>

    <script src="{{ url('assets/static/js/components/dark.js') }}"></script>
    <script src="{{ url('assets/static/js/components/off-canvas.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ url('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ url('assets/compiled/js/app.js') }}"></script>
    <script>
        if (typeof window.bootstrap === 'undefined') {
            document.write(
                '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"><\/script>');
        }
    </script>
    <script src="{{ url('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ url('assets/static/js/pages/dashboard.js') }}"></script>
    @yield('script')

</body>

</html>
