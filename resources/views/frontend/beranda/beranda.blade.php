@extends('layout.welcomefn')
@section('content')
    <style>
        /* ===================== THEME ===================== */
        .dv-home {
            --dv-primary: #d6336c;
            --dv-primary-dark: #b02a5b;
            --dv-primary-soft: #fde8ef;
            --dv-bg: #fff7fa;
            --dv-text: #1f1f29;
            --dv-muted: #6b6b7b;
            --dv-card: #ffffff;
            --dv-radius: 18px;
            --dv-shadow: 0 6px 24px rgba(31, 31, 41, 0.06);
            --dv-shadow-hover: 0 14px 34px rgba(214, 51, 108, 0.18);
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--dv-text);
            background: var(--dv-bg);
        }

        .dv-home *,
        .dv-home *::before,
        .dv-home *::after {
            box-sizing: border-box;
        }

        .dv-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .dv-section {
            padding: 64px 0;
        }

        .dv-section-head {
            text-align: center;
            margin-bottom: 40px;
        }

        .dv-eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--dv-primary);
            background: var(--dv-primary-soft);
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .dv-title {
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 800;
            margin: 0 0 8px;
            color: var(--dv-text);
        }

        .dv-subtitle {
            color: var(--dv-muted);
            font-size: 15px;
            margin: 0 auto;
            max-width: 520px;
        }

        .dv-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--dv-primary);
            color: #fff !important;
            font-weight: 600;
            font-size: 14px;
            padding: 11px 24px;
            border-radius: 999px;
            text-decoration: none !important;
            transition: background .25s ease, transform .25s ease, box-shadow .25s ease;
            box-shadow: 0 6px 16px rgba(214, 51, 108, .28);
        }

        .dv-btn:hover {
            background: var(--dv-primary-dark);
            transform: translateY(-2px);
        }

        .dv-btn-outline {
            background: transparent;
            color: var(--dv-primary) !important;
            border: 1.5px solid var(--dv-primary);
            box-shadow: none;
        }

        .dv-btn-outline:hover {
            background: var(--dv-primary);
            color: #fff !important;
        }

        /* ===================== HERO ===================== */
        .dv-home .hero {
            background: var(--dv-bg);
        }

        .dv-home .hero__items img.dv-hero-img {
            display: block;
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .dv-home .hero__items.set-bg {
            position: relative;
            min-height: 520px;
            display: flex;
            align-items: center;
            background-size: cover;
            background-position: center;
        }

        .dv-home .hero__items.set-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(255, 247, 250, .95) 0%, rgba(255, 247, 250, .7) 45%, rgba(255, 247, 250, 0) 75%);
        }

        .dv-home .hero__items .container {
            position: relative;
            z-index: 1;
        }

        .dv-home .hero__text h6 {
            color: var(--dv-primary);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .dv-home .hero__text h2 {
            font-size: clamp(30px, 4.5vw, 48px);
            font-weight: 800;
            line-height: 1.15;
            color: var(--dv-text);
            margin-bottom: 18px;
        }

        .dv-home .hero__text p {
            color: var(--dv-muted);
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        /* ===================== KATEGORI ===================== */
        .dv-category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .dv-category {
            position: relative;
            display: block;
            border-radius: var(--dv-radius);
            overflow: hidden;
            aspect-ratio: 3 / 4;
            box-shadow: var(--dv-shadow);
            text-decoration: none !important;
            background: var(--dv-primary-soft);
        }

        .dv-category img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s ease;
        }

        .dv-category::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0) 40%, rgba(31, 31, 41, .75) 100%);
        }

        .dv-category:hover img {
            transform: scale(1.06);
        }

        .dv-category__body {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 20px;
            z-index: 1;
            color: #fff;
        }

        .dv-category__body h3 {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin: 0 0 6px;
            line-height: 1.3;
        }

        .dv-category__link {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            opacity: .9;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .dv-category:hover .dv-category__link {
            opacity: 1;
            text-decoration: underline;
        }

        /* ===================== PRODUK ===================== */
        .dv-home .filter__controls {
            display: none;
            /* dipertahankan untuk JS template, judul diganti section head */
        }

        .dv-home .product__filter {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin: 0;
        }

        .dv-home .product__filter>.mix {
            width: 100%;
            max-width: 100%;
            padding: 0;
            display: flex;
        }

        .dv-home .product__item {
            width: 100%;
            background: var(--dv-card);
            border-radius: var(--dv-radius);
            overflow: hidden;
            box-shadow: var(--dv-shadow);
            display: flex;
            flex-direction: column;
            transition: transform .3s ease, box-shadow .3s ease;
            margin-bottom: 0;
        }

        .dv-home .product__item:hover {
            transform: translateY(-6px);
            box-shadow: var(--dv-shadow-hover);
        }

        .dv-home .product__item__pic {
            position: relative;
            aspect-ratio: 4 / 5;
            height: auto !important;
            background-size: cover !important;
            background-position: center !important;
            background-color: var(--dv-primary-soft);
            overflow: hidden;
        }

        .dv-home .product__hover {
            position: absolute;
            inset: auto 12px 12px 12px;
            right: 12px;
            top: auto;
            list-style: none;
            margin: 0;
            padding: 0;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity .3s ease, transform .3s ease;
        }

        .dv-home .product__item:hover .product__hover {
            opacity: 1;
            transform: translateY(0);
        }

        .dv-home .product__hover li {
            width: 100%;
            margin: 0;
            list-style: none;
        }

        .dv-home .product__hover li a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(6px);
            color: var(--dv-text);
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 12px;
            text-decoration: none;
            transition: background .25s ease, color .25s ease;
        }

        .dv-home .product__hover li a:hover {
            background: var(--dv-primary);
            color: #fff;
        }

        .dv-home .product__hover li a img {
            width: 16px;
            height: 16px;
        }

        .dv-home .product__hover li a span {
            position: static;
            opacity: 1;
            visibility: visible;
            background: none;
            padding: 0;
            color: inherit;
            font-size: inherit;
        }

        .dv-home .product__hover li a span::after {
            display: none;
        }

        .dv-home .product__item__text {
            padding: 16px 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
            text-align: left;
        }

        .dv-home .rating {
            margin: 0;
        }

        .dv-home .rating h6 {
            font-size: 15px;
            font-weight: 600;
            color: var(--dv-text);
            margin: 0 0 8px;
            line-height: 1.4;
            text-transform: capitalize;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 42px;
        }

        .dv-home .rating i {
            color: #f5a623;
            font-size: 13px;
            margin-right: 1px;
        }

        .dv-home .rating i.fa-star-o {
            color: #d9d9e0;
        }

        .dv-home .product__item__text h5 {
            font-size: 18px;
            font-weight: 800;
            color: var(--dv-primary);
            margin: auto 0 0;
            letter-spacing: 0;
        }

        .dv-product-detail-btn {
            display: block;
            text-align: center;
            margin-top: 6px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 10px;
            color: var(--dv-primary) !important;
            background: var(--dv-primary-soft);
            text-decoration: none !important;
            transition: background .25s ease, color .25s ease;
        }

        .dv-product-detail-btn:hover {
            background: var(--dv-primary);
            color: #fff !important;
        }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 991px) {

            .dv-category-grid,
            .dv-home .product__filter {
                grid-template-columns: repeat(3, 1fr);
            }

            .dv-home .hero__items.set-bg {
                min-height: 420px;
            }
        }

        @media (max-width: 767px) {
            .dv-section {
                padding: 44px 0;
            }

            .dv-category-grid,
            .dv-home .product__filter {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }

            .dv-category__body {
                padding: 14px;
            }

            .dv-category__body h3 {
                font-size: 15px;
            }

            .dv-home .hero__items.set-bg::before {
                background: rgba(255, 247, 250, .85);
            }

            .dv-home .hero__text {
                text-align: center;
            }

            /* di layar sentuh tidak ada hover: tampilkan tombol detail permanen */
            .dv-home .product__hover {
                display: none;
            }

            .dv-home .product__item__text {
                padding: 12px 12px 14px;
            }

            .dv-home .rating h6 {
                font-size: 14px;
                min-height: 39px;
            }

            .dv-home .product__item__text h5 {
                font-size: 15px;
            }
        }

        @media (min-width: 768px) {
            .dv-product-detail-btn {
                display: none;
            }
        }
    </style>

    <div class="page-content dv-home">

        {{-- ===================== HERO ===================== --}}
        <section class="hero">
            <div class="hero__slider owl-carousel">

                {{-- BANNER UTAMA --}}
                <div class="hero__items" style="height: auto; padding: 0;">
                    <img src="{{ url('assetsdb/img/hero/bannerpredevmp.png') }}" alt="Preloved DEVMP" class="dv-hero-img">
                </div>
            </div>
        </section>

        {{-- ===================== KATEGORI ===================== --}}
        <section class="dv-section">
            <div class="dv-container">
                <div class="dv-section-head">
                    <span class="dv-eyebrow">Kategori</span>
                    <h2 class="dv-title">Belanja Sesuai Kategori</h2>
                    <p class="dv-subtitle">Pilih kategori favoritmu dan temukan item terbaik minggu ini.</p>
                </div>

                <div class="dv-category-grid">
                    <a href="#" class="dv-category">
                        <img src="{{ url('assetsdb/img/banner/tampilbaju1.jpg') }}" alt="Baju Wanita" loading="lazy">
                        <div class="dv-category__body">
                            <h3>Baju Wanita - Trending Hits 2025</h3>
                            <span class="dv-category__link">Belanja Sekarang &rarr;</span>
                        </div>
                    </a>

                    <a href="#" class="dv-category">
                        <img src="{{ url('assetsdb/img/banner/tampilcelana1.jpg') }}" alt="Celana Wanita" loading="lazy">
                        <div class="dv-category__body">
                            <h3>Celana Wanita - Limited Edition</h3>
                            <span class="dv-category__link">Belanja Sekarang &rarr;</span>
                        </div>
                    </a>

                    <a href="#" class="dv-category">
                        <img src="{{ url('assetsdb/img/banner/tampilsepatu1.jpg') }}" alt="Sepatu Wanita" loading="lazy">
                        <div class="dv-category__body">
                            <h3>Sepatu Wanita Terlaris</h3>
                            <span class="dv-category__link">Belanja Sekarang &rarr;</span>
                        </div>
                    </a>

                    <a href="#" class="dv-category">
                        <img src="{{ url('assetsdb/img/banner/tampilaksesoris1.jpg') }}" alt="Aksesoris" loading="lazy">
                        <div class="dv-category__body">
                            <h3>Aksesoris Ter-Hot</h3>
                            <span class="dv-category__link">Belanja Sekarang &rarr;</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        {{-- ===================== REKOMENDASI PRODUK ===================== --}}
        <section class="product dv-section" style="padding-top: 0;">
            <div class="dv-container">
                <div class="dv-section-head">
                    <span class="dv-eyebrow">Pilihan Untukmu</span>
                    <h2 class="dv-title">Rekomendasi Produk</h2>
                    <p class="dv-subtitle">Produk yang sedang dipajang dan paling banyak diminati.</p>
                </div>

                {{-- tetap ada agar JS filter bawaan template tidak error --}}
                <ul class="filter__controls">
                    <li class="active" data-filter="*">Rekomendasi Produk</li>
                </ul>

                <div class="product__filter">
                    @php
                        $produk = DB::table('stokbarang')->where('pajang', 'true')->get();
                    @endphp
                    @foreach ($produk as $item)
                        <div class="mix new-arrivals">
                            <div class="product__item">
                                @foreach (json_decode($item->foto) as $i => $path)
                                    @php
                                        $i += 1;
                                    @endphp
                                    @if ($i == 1)
                                        <div class="product__item__pic set-bg" data-setbg="{{ Storage::url($path) }}"
                                            style="background-image: url('{{ Storage::url($path) }}');">
                                            <ul class="product__hover">
                                                <li>
                                                    <a href="{{ url('belanja/' . $item->id) }}">
                                                        <img src="{{ url('assetsdb/img/icon/compare.png') }}"
                                                            alt="">
                                                        <span>Detail Produk</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    @endif
                                @endforeach
                                <div class="product__item__text">
                                    <div class="rating">
                                        <h6>{{ $item->nama }}</h6>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-o"></i>
                                    </div>
                                    <h5>Rp. {{ number_format($item->hargajual) }}</h5>
                                    <a href="{{ url('belanja/' . $item->id) }}" class="dv-product-detail-btn">Detail
                                        Produk</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

    </div>
@endsection
