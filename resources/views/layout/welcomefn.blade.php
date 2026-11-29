<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description"
        content="Preloved DEVMP - Toko fashion wanita preloved dengan kualitas terkurasi dan harga bersahabat.">
    <meta name="keywords" content="preloved, fashion wanita, baju, celana, sepatu, aksesoris, DEVMP">
    <meta name="theme-color" content="#d6336c">
    <title>PRELOVED DEVMP</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ url('assetsdb/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assetsdb/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assetsdb/css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assetsdb/css/magnific-popup.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assetsdb/css/nice-select.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assetsdb/css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assetsdb/css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assetsdb/css/style.css') }}" type="text/css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root {
            --dv-primary: #d6336c;
            --dv-primary-dark: #b02a5b;
            --dv-primary-soft: #fde8ef;
            --dv-text: #1f1f29;
            --dv-muted: #6b6b7b;
            --dv-border: #f0e4e9;
            --dv-header-h: 76px;
        }

        body {
            font-family: 'Nunito Sans', 'Segoe UI', system-ui, sans-serif;
            color: var(--dv-text);
            background: #fff7fa;
        }

        /* ===================== PRELOADER ===================== */
        #preloder {
            background: #fff;
        }

        #preloder .loader {
            border-color: var(--dv-primary-soft);
            border-top-color: var(--dv-primary);
        }

        /* ===================== HEADER ===================== */
        .header.dv-header {
            position: sticky;
            top: 0;
            z-index: 999;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--dv-border);
            box-shadow: 0 2px 18px rgba(31, 31, 41, .04);
        }

        .dv-header .container {
            position: relative;
        }

        .dv-header .header__logo {
            display: flex;
            align-items: center;
            height: var(--dv-header-h);
            padding: 0;
        }

        .dv-header .header__logo a {
            display: inline-flex;
            align-items: center;
        }

        .dv-header .header__logo img {
            width: auto;
            height: 50px;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }

        /* Menu */
        .dv-header .header__menu {
            text-align: center;
            padding: 0;
        }

        .dv-header .header__menu ul li {
            margin-right: 34px;
        }

        .dv-header .header__menu ul li:last-child {
            margin-right: 0;
        }

        .dv-header .header__menu>ul>li>a {
            font-size: 15px;
            font-weight: 700;
            color: var(--dv-text);
            padding: 26px 0;
            transition: color .2s ease;
        }

        .dv-header .header__menu>ul>li>a::after {
            background: var(--dv-primary);
            height: 2px;
            bottom: 18px;
        }

        .dv-header .header__menu>ul>li:hover>a,
        .dv-header .header__menu>ul>li.active>a {
            color: var(--dv-primary);
        }

        /* Dropdown */
        .dv-header .header__menu ul li .dropdown {
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            width: 210px;
            background: #fff;
            border-radius: 14px;
            padding: 8px;
            border: 1px solid var(--dv-border);
            box-shadow: 0 14px 34px rgba(31, 31, 41, .10);
            text-align: left;
        }

        .dv-header .header__menu ul li:hover .dropdown {
            top: 68px;
        }

        .dv-header .header__menu ul li .dropdown li {
            display: block;
            margin: 0;
        }

        .dv-header .header__menu ul li .dropdown li a {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: var(--dv-text);
            padding: 9px 12px;
            border-radius: 10px;
            text-transform: none;
            transition: background .2s ease, color .2s ease;
        }

        .dv-header .header__menu ul li .dropdown li a:hover {
            background: var(--dv-primary-soft);
            color: var(--dv-primary);
        }

        .dv-header .header__menu ul li .dropdown li a i {
            font-size: 16px;
        }

        /* Keranjang */
        .dv-header .header__nav__option {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding: 0;
            height: var(--dv-header-h);
        }

        .dv-header .header__nav__option a {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            margin: 0;
            border-radius: 50%;
            background: var(--dv-primary-soft);
            transition: background .2s ease, transform .2s ease;
        }

        .dv-header .header__nav__option a:hover {
            background: #fbd3e1;
            transform: translateY(-1px);
        }

        .dv-header .header__nav__option a img {
            width: 20px;
            height: 20px;
        }

        .dv-header .header__nav__option a span {
            position: absolute;
            top: -2px;
            right: -4px;
            left: auto;
            bottom: auto;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--dv-primary);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            line-height: 20px;
            text-align: center;
            border: 2px solid #fff;
        }

        .dv-header .header__nav__option .price {
            display: inline-block;
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: var(--dv-text);
        }

        /* Tombol hamburger */
        .dv-header .canvas__open {
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            line-height: 40px;
            border-radius: 12px;
            border: 1px solid var(--dv-border);
            background: #fff;
            color: var(--dv-text);
            font-size: 18px;
        }

        .offcanvas-menu-overlay {
            background: rgba(31, 31, 41, .45);
        }

        .offcanvas-menu-wrapper {
            width: 300px;
            max-width: 85vw;
            padding: 28px 22px;
            background: #fff;
            box-shadow: 8px 0 30px rgba(31, 31, 41, .12);
        }

        .dv-offcanvas-logo img {
            height: 44px;
            width: auto;
        }

        .dv-offcanvas-cart {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 22px 0 10px;
            padding: 14px 16px;
            border-radius: 14px;
            background: var(--dv-primary-soft);
            text-decoration: none !important;
        }

        .dv-offcanvas-cart .dv-offcanvas-cart__label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--dv-text);
        }

        .dv-offcanvas-cart .dv-offcanvas-cart__label span {
            min-width: 22px;
            height: 22px;
            padding: 0 6px;
            border-radius: 999px;
            background: var(--dv-primary);
            color: #fff;
            font-size: 12px;
            line-height: 22px;
            text-align: center;
        }

        .dv-offcanvas-cart .dv-offcanvas-cart__price {
            font-weight: 800;
            color: var(--dv-primary);
        }

        .offcanvas-menu-wrapper .slicknav_menu {
            background: transparent;
            padding: 0;
            margin-bottom: 20px;
        }

        .offcanvas-menu-wrapper .slicknav_nav {
            display: block !important;
        }

        .offcanvas-menu-wrapper .slicknav_nav a,
        .offcanvas-menu-wrapper .slicknav_nav .slicknav_row {
            color: var(--dv-text);
            font-weight: 700;
            font-size: 15px;
            padding: 11px 6px;
            margin: 0;
            border-bottom: 1px solid var(--dv-border);
            border-radius: 0;
        }

        .offcanvas-menu-wrapper .slicknav_nav a:hover,
        .offcanvas-menu-wrapper .slicknav_nav .slicknav_row:hover {
            background: transparent;
            color: var(--dv-primary);
        }

        .offcanvas-menu-wrapper .slicknav_nav ul {
            margin: 0 0 0 12px;
        }

        .offcanvas-menu-wrapper .slicknav_nav ul a {
            font-weight: 600;
            font-size: 14px;
            color: var(--dv-muted);
        }

        .offcanvas-menu-wrapper .slicknav_btn {
            display: none;
        }

        .dv-offcanvas-text {
            font-size: 13px;
            color: var(--dv-muted);
            line-height: 1.6;
        }

        .dv-footer {
            background: #fff;
            border-top: 1px solid var(--dv-border);
            padding: 56px 0 0;
            color: var(--dv-muted);
        }

        .dv-footer__grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 40px;
        }

        .dv-footer__logo img {
            max-width: 130px;
            height: auto;
            margin-bottom: 16px;
        }

        .dv-footer p {
            font-size: 15px;
            line-height: 1.7;
            margin: 0 0 6px;
            color: var(--dv-muted);
        }

        .dv-footer h6 {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--dv-text);
            margin-bottom: 16px;
        }

        .dv-footer__links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dv-footer__links li {
            margin-bottom: 10px;
        }

        .dv-footer__links a {
            color: var(--dv-muted);
            font-size: 15px;
            text-decoration: none;
            transition: color .2s ease;
        }

        .dv-footer__links a:hover {
            color: var(--dv-primary);
        }

        .dv-footer__payment img {
            max-width: 180px;
            height: auto;
        }

        .dv-footer__bottom {
            border-top: 1px solid var(--dv-border);
            padding: 18px 0;
            text-align: center;
            font-size: 13px;
            color: var(--dv-muted);
        }

        .dv-footer__bottom strong {
            color: var(--dv-primary);
        }

        @media (max-width: 991px) {
            :root {
                --dv-header-h: 68px;
            }

            .dv-header .header__logo img {
                height: 42px;
            }

            .dv-header .header__nav__option {
                display: none;
            }

            .dv-footer__grid {
                grid-template-columns: 1fr 1fr;
            }

            .dv-footer__brand {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 575px) {
            .dv-footer {
                padding-top: 40px;
                text-align: center;
            }

            .dv-footer__grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }
    </style>
</head>

<body>
    @php
        $keranjang = DB::table('keranjangs')
            ->where('iduser', session('customer_id'))
            ->leftJoin('stokbarang', 'stokbarang.id', '=', 'keranjangs.idproduk')
            ->select('keranjangs.*', 'stokbarang.nama AS namaprdk', 'stokbarang.foto AS foto', 'stokbarang.hargajual')
            ->get();

        $totalharga = 0;

        foreach ($keranjang as $produk) {
            $totalharga += $produk->jumlahprdk * $produk->hargajual;
        }

        $jumlahKeranjang = $keranjang->count();
    @endphp

    <div id="preloder">
        <div class="loader"></div>
    </div>

    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="dv-offcanvas-logo">
            <a href="{{ url('/') }}">
                <img src="{{ url('assetsdb/img/DEVMPPRE.png') }}" alt="Preloved DEVMP">
            </a>
        </div>

        <a href="{{ url('keranjang') }}" class="dv-offcanvas-cart">
            <div class="dv-offcanvas-cart__label">
                <i class="bi bi-bag"></i> Keranjang
                <span>{{ Auth::check() ? $jumlahKeranjang : '0' }}</span>
            </div>
            <div class="dv-offcanvas-cart__price">
                Rp.{{ Auth::check() ? number_format($totalharga, 0, ',', '.') : '0' }}
            </div>
        </a>

        <div id="mobile-menu-wrap"></div>

        <p class="dv-offcanvas-text">Fashion preloved terkurasi dengan kualitas terbaik.</p>
    </div>

    <header class="header dv-header">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-3 col-md-3 col-6">
                    <div class="header__logo">
                        <a href="{{ url('/') }}">
                            <img src="{{ url('assetsdb/img/DEVMPPRE.png') }}" alt="Preloved DEVMP">
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-6">
                    <nav class="header__menu mobile-menu">
                        <ul>
                            <li class="{{ request()->is('/') ? 'active' : '' }}">
                                <a href="{{ url('/') }}">Beranda</a>
                            </li>
                            <li class="{{ request()->is('belanja*') ? 'active' : '' }}">
                                <a href="{{ url('belanja') }}">Belanja</a>
                            </li>
                            <li><a href="./contact.html">Kontak</a></li>

                            <li>
                                @if (Auth::check())
                                    <a href="#">Saya</a>
                                    <ul class="dropdown">
                                        <li>
                                            <a href="#">
                                                <i class="bi bi-person-badge me-1"></i>
                                                {{ Auth::user()->name }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ url('keranjang') }}">
                                                <i class="bi bi-cart4 me-1"></i>Keranjang
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ url('pesanansaya') }}">
                                                <i class="bi bi-box-seam me-1"></i>Pesanan Saya
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ url('logout') }}">
                                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                                            </a>
                                        </li>
                                    </ul>
                                @else
                                    <a href="#">Masuk</a>
                                    <ul class="dropdown">
                                        <li>
                                            <a href="{{ route('customer_register') }}">
                                                <i class="bi bi-person-plus me-1"></i>Daftar
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('customer_login') }}">
                                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                                            </a>
                                        </li>
                                    </ul>
                                @endif
                            </li>
                        </ul>
                    </nav>
                </div>

                <div class="col-lg-3 col-md-3">
                    <div class="header__nav__option">
                        <a href="{{ url('keranjang') }}" aria-label="Keranjang">
                            <img src="{{ url('assetsdb/img/icon/cart.png') }}" alt="Keranjang">
                            <span>{{ Auth::check() ? $jumlahKeranjang : '0' }}</span>
                        </a>

                        <div class="price">
                            Rp.{{ Auth::check() ? number_format($totalharga, 0, ',', '.') : '0' }}
                        </div>
                    </div>
                </div>

            </div>

            <div class="canvas__open" aria-label="Buka menu">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>

    <div class="page-content">
        @yield('content')
    </div>

    <footer class="footer dv-footer">
        <div class="container">
            <div class="dv-footer__grid">
                <div class="dv-footer__brand">
                    <a href="#" class="dv-footer__logo">
                        <img src="{{ url('assetsdb/img/DEVMPPRE.png') }}" alt="Logo Toko">
                    </a>
                    <p>Toko fashion eksklusif, hadir dengan kualitas terbaik.</p>
                    <p>Kepuasan pelanggan adalah prioritas kami.</p>
                </div>

                <div>
                    <h6>Navigasi</h6>
                    <ul class="dv-footer__links">
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="{{ url('belanja') }}">Belanja</a></li>
                        <li><a href="{{ url('keranjang') }}">Keranjang</a></li>
                        <li><a href="./contact.html">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h6>Pembayaran</h6>
                    <a href="#" class="dv-footer__payment">
                        <img src="{{ url('assetsdb/img/payment.png') }}" alt="Metode Pembayaran">
                    </a>
                </div>
            </div>
        </div>

        <div class="dv-footer__bottom">
            &copy; {{ date('Y') }} <strong>DEVMP</strong>. All rights reserved.
        </div>
    </footer>

    <script src="{{ url('assetsdb/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/bootstrap.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/jquery.slicknav.js') }}"></script>
    <script src="{{ url('assetsdb/js/mixitup.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/owl.carousel.min.js') }}"></script>
    <script src="{{ url('assetsdb/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
