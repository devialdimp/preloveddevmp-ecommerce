<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#d6336c">
    <title>Masuk - PRELOVED DEVMP Customer</title>

    <link rel="stylesheet" href="{{ url('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ url('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ url('assets/compiled/css/auth.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --dv-primary: #d6336c;
            --dv-primary-dark: #b02a5b;
            --dv-primary-soft: #fde8ef;
            --dv-text: #1f1f29;
            --dv-muted: #6b6b7b;
            --dv-border: #ece3e7;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        /* ===== Base mandiri: tetap rapi walau app.css / Bootstrap tidak termuat ===== */
        img {
            max-width: 100%;
        }

        input,
        button {
            font-family: inherit;
        }

        .form-control {
            display: block;
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
        }

        .btn {
            display: inline-block;
            text-align: center;
            cursor: pointer;
        }

        .w-100 {
            width: 100% !important;
        }

        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .mb-4 {
            margin-bottom: 1.5rem !important;
        }

        .form-group {
            display: block;
        }

        .form-check-input[type="checkbox"] {
            accent-color: var(--dv-primary);
        }

        body {
            font-family: 'Nunito Sans', 'Segoe UI', system-ui, sans-serif;
            color: var(--dv-text);
            background:
                radial-gradient(circle at 10% 10%, #ffe3ee 0, transparent 40%),
                radial-gradient(circle at 90% 90%, #ffe9f1 0, transparent 40%),
                #fff7fa;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .auth-card {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(214, 51, 108, .12);
        }

        /* ============ PANEL KIRI ============ */
        .auth-left {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 44px;
            color: #fff;
            min-height: 560px;
            background:
                linear-gradient(180deg, rgba(31, 31, 41, 0) 30%, rgba(176, 42, 91, .55) 60%, rgba(120, 24, 62, .92) 100%),
                url('{{ url('assetsdb/img/hero/bannerpredevmp.png') }}') no-repeat center;
            background-size: cover;
            background-color: var(--dv-primary);
        }

        .auth-left::before,
        .auth-left::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
            display: none;
            /* dekorasi lingkaran dimatikan agar foto terlihat bersih */
        }

        .auth-left h3,
        .auth-left p,
        .auth-left__list li {
            text-shadow: 0 2px 10px rgba(0, 0, 0, .25);
        }

        .auth-left::before {
            width: 280px;
            height: 280px;
            top: -80px;
            right: -80px;
        }

        .auth-left::after {
            width: 180px;
            height: 180px;
            top: 140px;
            left: -60px;
        }

        .auth-left__content {
            position: relative;
            z-index: 1;
        }

        .auth-left__badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: rgba(255, 255, 255, .18);
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 16px;
        }

        .auth-left h3 {
            color: #fff;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.25;
            margin: 0 0 12px;
        }

        .auth-left p {
            color: rgba(255, 255, 255, .85);
            font-size: 15px;
            line-height: 1.7;
            margin: 0 0 24px;
        }

        .auth-left__list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 10px;
        }

        .auth-left__list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .auth-left__list i {
            width: 26px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            font-size: 13px;
        }

        /* ============ PANEL KANAN (FORM) ============ */
        .auth-right {
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-head {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-head img {
            width: 96px;
            height: auto;
        }

        .auth-head h2 {
            font-size: 26px;
            font-weight: 800;
            color: var(--dv-text);
            margin: 16px 0 6px;
        }

        .auth-head p {
            color: var(--dv-muted);
            font-size: 15px;
            margin: 0;
        }

        .dv-alert {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 18px;
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        .dv-alert.success {
            background: #f0fdf4;
            color: #15803d;
            border-color: #bbf7d0;
        }

        .dv-alert ul {
            margin: 0;
            padding-left: 16px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--dv-text);
            margin-bottom: 8px;
        }

        .dv-input {
            position: relative;
        }

        .dv-input>i.dv-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a8a8b8;
            font-size: 17px;
            pointer-events: none;
        }

        .dv-input .form-control {
            height: 50px;
            padding: 0 46px 0 44px;
            font-size: 15px;
            color: var(--dv-text);
            border: 1.5px solid var(--dv-border);
            border-radius: 12px;
            background: #fff;
            box-shadow: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .dv-input .form-control::placeholder {
            color: #b5b5c3;
        }

        .dv-input .form-control:focus {
            border-color: var(--dv-primary);
            box-shadow: 0 0 0 4px rgba(214, 51, 108, .12);
            outline: none;
        }

        .dv-toggle-pass {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #a8a8b8;
            font-size: 17px;
            padding: 6px;
            cursor: pointer;
            line-height: 1;
        }

        .dv-toggle-pass:hover {
            color: var(--dv-primary);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-left: 0;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin: 0;
            float: none;
            cursor: pointer;
            border-color: #d4c6cc;
        }

        .form-check-input:checked {
            background-color: var(--dv-primary);
            border-color: var(--dv-primary);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(214, 51, 108, .15);
            border-color: var(--dv-primary);
        }

        .form-check-label {
            font-size: 14px;
            color: var(--dv-muted);
            cursor: pointer;
        }

        .dv-btn-submit {
            height: 50px;
            border: 0;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--dv-primary) 0%, var(--dv-primary-dark) 100%);
            box-shadow: 0 10px 22px rgba(214, 51, 108, .28);
            transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
        }

        .dv-btn-submit:hover,
        .dv-btn-submit:focus {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(214, 51, 108, .34);
        }

        .dv-btn-submit:active {
            transform: translateY(0);
        }

        .auth-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 15px;
            color: var(--dv-muted);
        }

        .auth-footer p {
            margin: 0;
        }

        .auth-footer a {
            color: var(--dv-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .auth-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 14px;
            font-size: 14px;
            color: var(--dv-muted) !important;
            font-weight: 600 !important;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 991px) {
            .auth-left {
                padding: 36px;
            }

            .auth-left h3 {
                font-size: 26px;
            }

            .auth-right {
                padding: 40px 32px;
            }
        }

        @media (max-width: 767px) {

            /* di HP panel kiri disembunyikan, foto pindah jadi latar halaman */
            body {
                background:
                    linear-gradient(180deg, rgba(255, 247, 250, .55) 0%, rgba(214, 51, 108, .55) 100%),
                    url('{{ url('assetsdb/img/hero/bannerpredevmp.png') }}') no-repeat center / cover fixed;
                background-color: #fff7fa;
            }

            .auth-card {
                grid-template-columns: 1fr;
                max-width: 440px;
                border-radius: 20px;
            }

            .auth-left {
                display: none;
            }

            .auth-right {
                padding: 32px 22px;
            }

            .auth-head h2 {
                font-size: 22px;
            }
        }

        /* ================================================================
           MUAT DALAM 1 LAYAR (TANPA SCROLL) + UKURAN LEBIH RINGKAS
           ================================================================ */
        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        .auth-wrapper {
            height: 100vh;
            height: 100dvh;
            min-height: 0;
            padding: 16px;
        }

        .auth-card {
            max-width: 860px;
            max-height: calc(100vh - 32px);
            max-height: calc(100dvh - 32px);
            border-radius: 20px;
        }

        /* Panel kiri: tampilkan foto banner utuh & bersih (banner sudah berisi teks sendiri) */
        .auth-left {
            min-height: 0;
            padding: 0;
            background: url('{{ url('assetsdb/img/hero/bannerpredevmp.png') }}') no-repeat center / cover;
            background-color: var(--dv-primary);
        }

        .auth-left__content {
            display: none;
        }

        .auth-right {
            padding: 28px 40px;
            overflow-y: auto;
            /* cadangan untuk layar yang sangat pendek saja */
        }

        .auth-head {
            margin-bottom: 18px;
        }

        .auth-head img {
            width: 64px;
        }

        .auth-head h2 {
            font-size: 22px;
            margin: 10px 0 4px;
        }

        .auth-head p {
            font-size: 14px;
        }

        .form-group label {
            font-size: 13px;
            margin-bottom: 6px;
        }

        .dv-input .form-control {
            height: 44px;
            font-size: 14px;
            border-radius: 10px;
        }

        .mb-3 {
            margin-bottom: .8rem !important;
        }

        .mb-4 {
            margin-bottom: 1.1rem !important;
        }

        .form-check-label {
            font-size: 13px;
        }

        .dv-btn-submit {
            height: 46px;
            font-size: 15px;
            border-radius: 10px;
        }

        .auth-footer {
            margin-top: 16px;
            font-size: 14px;
        }

        .auth-back {
            margin-top: 8px;
            font-size: 13px;
        }

        .dv-alert {
            padding: 9px 12px;
            font-size: 13px;
            margin-bottom: 12px;
        }

        /* Layar laptop yang pendek (mis. 1366x768 / zoom 125%) */
        @media (max-height: 720px) {
            .auth-right {
                padding: 20px 36px;
            }

            .auth-head {
                margin-bottom: 12px;
            }

            .auth-head img {
                width: 52px;
            }

            .auth-head h2 {
                font-size: 20px;
                margin-top: 6px;
            }

            .dv-input .form-control {
                height: 40px;
            }

            .dv-btn-submit {
                height: 42px;
            }

            .mb-3 {
                margin-bottom: .6rem !important;
            }

            .mb-4 {
                margin-bottom: .8rem !important;
            }

            .auth-footer {
                margin-top: 12px;
            }
        }

        @media (max-width: 767px) {
            .auth-card {
                max-width: 400px;
            }

            .auth-right {
                padding: 24px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-card">

            {{-- PANEL KIRI --}}
            <div class="auth-left">
                <div class="auth-left__content">
                    <span class="auth-left__badge">Preloved DEVMP</span>
                    <h3>Gaya Kece, Harga Bersahabat.</h3>
                    <p>Masuk ke akunmu dan temukan koleksi fashion preloved pilihan yang sudah dikurasi.</p>
                    <ul class="auth-left__list">
                        <li><i class="bi bi-check-lg"></i> Produk terkurasi &amp; berkualitas</li>
                        <li><i class="bi bi-check-lg"></i> Pantau pesanan dengan mudah</li>
                        <li><i class="bi bi-check-lg"></i> Belanja aman &amp; nyaman</li>
                    </ul>
                </div>
            </div>

            {{-- PANEL KANAN (FORM) --}}
            <div class="auth-right">
                <div class="auth-head">
                    <img src="{{ url('assetsdb/img/DEVMPPRE.png') }}" alt="Logo">
                    <h2>Silahkan Masuk</h2>
                    <p>Masuk untuk mengakses seluruh fitur</p>
                </div>

                {{-- Pesan (hanya tampil jika controller mengirimkannya) --}}
                @if (session('success'))
                    <div class="dv-alert success">
                        <i class="bi bi-check-circle"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="dv-alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="dv-alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ url('customer_login') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <div class="dv-input">
                            <i class="bi bi-envelope dv-icon"></i>
                            <input id="email" name="email" type="email" class="form-control"
                                placeholder="Masukkan email" value="{{ old('email') }}" autocomplete="email" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">Kata Sandi</label>
                        <div class="dv-input">
                            <i class="bi bi-lock dv-icon"></i>
                            <input id="password" type="password" name="password" class="form-control"
                                placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" class="dv-toggle-pass" id="togglePassword"
                                aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn dv-btn-submit w-100">Masuk</button>
                </form>

                <div class="auth-footer">
                    <p>Belum punya akun? <a href="{{ url('customer_register') }}">Daftar sekarang</a></p>
                    <a href="{{ url('/') }}" class="auth-back"><i class="bi bi-arrow-left"></i> Kembali ke
                        beranda</a>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Tampilkan / sembunyikan kata sandi (hanya tampilan, tidak memengaruhi form)
        (function() {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function() {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
                btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        })();
    </script>
</body>

</html>
