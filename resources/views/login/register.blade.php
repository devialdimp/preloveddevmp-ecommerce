<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#d6336c">
    <title>Daftar Akun - PRELOVED DEVMP</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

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

        /* ===== Muat dalam 1 layar, tanpa scroll ===== */
        html,
        body {
            margin: 0;
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: 'Nunito Sans', 'Segoe UI', system-ui, sans-serif;
            color: var(--dv-text);
            background:
                radial-gradient(circle at 10% 10%, #ffe3ee 0, transparent 40%),
                radial-gradient(circle at 90% 90%, #ffe9f1 0, transparent 40%),
                #fff7fa;
        }

        img {
            max-width: 100%;
        }

        input,
        button {
            font-family: inherit;
        }

        .register-wrapper {
            height: 100vh;
            height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .register-card {
            width: 100%;
            max-width: 860px;
            max-height: calc(100vh - 32px);
            max-height: calc(100dvh - 32px);
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(214, 51, 108, .12);
        }

        /* ===== Panel kiri: foto banner ===== */
        .register-left {
            background: url('{{ asset('assetsdb/img/hero/bannerpredevmp.png') }}') no-repeat center / cover;
            background-color: var(--dv-primary);
        }

        /* ===== Panel kanan: form ===== */
        .register-container {
            padding: 26px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
            /* cadangan untuk layar yang sangat pendek saja */
        }

        .register-head {
            text-align: center;
            margin-bottom: 16px;
        }

        .register-head img {
            height: 56px;
            width: auto;
        }

        .register-container h2 {
            font-size: 22px;
            font-weight: 800;
            color: var(--dv-text);
            margin: 8px 0 4px;
            text-align: center;
        }

        .register-head p {
            color: var(--dv-muted);
            font-size: 14px;
            margin: 0;
        }

        .dv-alert {
            display: flex;
            gap: 8px;
            align-items: flex-start;
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 12px;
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

        .form-group {
            position: relative;
        }

        .mb-3 {
            margin-bottom: .75rem;
        }

        .mb-4 {
            margin-bottom: 1.1rem;
        }

        .form-control-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a8a8b8;
            font-size: 16px;
            pointer-events: none;
            transition: color .2s ease;
        }

        .form-control {
            display: block;
            width: 100%;
            height: 44px;
            padding: 0 44px 0 42px;
            font-size: 14px;
            color: var(--dv-text);
            border: 1.5px solid var(--dv-border);
            border-radius: 10px;
            background: #fff;
            appearance: none;
            -webkit-appearance: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .form-control::placeholder {
            color: #b5b5c3;
        }

        .form-control:focus {
            border-color: var(--dv-primary);
            box-shadow: 0 0 0 4px rgba(214, 51, 108, .12);
            outline: none;
        }

        .form-group:focus-within .form-control-icon {
            color: var(--dv-primary);
        }

        .dv-toggle-pass {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #a8a8b8;
            font-size: 16px;
            padding: 6px;
            cursor: pointer;
            line-height: 1;
        }

        .dv-toggle-pass:hover {
            color: var(--dv-primary);
        }

        .btn {
            display: block;
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, var(--dv-primary) 0%, var(--dv-primary-dark) 100%);
            box-shadow: 0 10px 22px rgba(214, 51, 108, .28);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .btn:hover,
        .btn:focus {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(214, 51, 108, .34);
            outline: none;
        }

        .btn:active {
            transform: translateY(0);
        }

        .register-footer {
            margin-top: 14px;
            text-align: center;
            font-size: 14px;
            color: var(--dv-muted);
        }

        .register-footer a {
            color: var(--dv-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        .register-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            font-size: 13px;
            color: var(--dv-muted) !important;
            font-weight: 600 !important;
        }

        /* ===== Layar laptop yang pendek (mis. 1366x768 / zoom 125%) ===== */
        @media (max-height: 720px) {
            .register-container {
                padding: 18px 36px;
            }

            .register-head {
                margin-bottom: 10px;
            }

            .register-head img {
                height: 44px;
            }

            .register-container h2 {
                font-size: 20px;
                margin-top: 4px;
            }

            .form-control {
                height: 40px;
            }

            .btn {
                height: 42px;
            }

            .mb-3 {
                margin-bottom: .55rem;
            }

            .mb-4 {
                margin-bottom: .8rem;
            }

            .register-footer {
                margin-top: 10px;
            }
        }

        /* ===== HP ===== */
        @media (max-width: 767px) {
            body {
                background:
                    linear-gradient(180deg, rgba(255, 247, 250, .55) 0%, rgba(214, 51, 108, .55) 100%),
                    url('{{ asset('assetsdb/img/hero/bannerpredevmp.png') }}') no-repeat center / cover fixed;
                background-color: #fff7fa;
            }

            .register-card {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .register-left {
                display: none;
            }

            .register-container {
                padding: 22px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="register-wrapper">
        <div class="register-card">

            {{-- PANEL KIRI (FOTO) --}}
            <div class="register-left"></div>

            {{-- PANEL KANAN (FORM) --}}
            <div class="register-container">
                <div class="register-head">
                    <img src="{{ asset('assetsdb/img/DEVMPPRE.png') }}" alt="Logo">
                    <h2>Daftar Akun</h2>
                    <p>Silakan isi data akun Anda dengan benar.</p>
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

                <form action="{{ url('customer_register') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <i class="bi bi-person form-control-icon"></i>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap"
                            value="{{ old('name') }}" autocomplete="name" aria-label="Nama Lengkap" required>
                    </div>

                    <div class="form-group mb-3">
                        <i class="bi bi-envelope form-control-icon"></i>
                        <input type="email" name="email" class="form-control" placeholder="Email"
                            value="{{ old('email') }}" autocomplete="email" aria-label="Email" required>
                    </div>

                    <div class="form-group mb-3">
                        <i class="bi bi-shield-lock form-control-icon"></i>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Password" autocomplete="new-password" aria-label="Password" required>
                        <button type="button" class="dv-toggle-pass" id="togglePassword"
                            aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    <div class="form-group mb-4">
                        <i class="bi bi-house form-control-icon"></i>
                        <input type="text" name="alamat" class="form-control" placeholder="Alamat"
                            value="{{ old('alamat') }}" autocomplete="street-address" aria-label="Alamat" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block w-100">Daftar</button>

                    <div class="register-footer">
                        <div>Sudah punya akun? <a href="{{ url('customer_login') }}">Masuk di sini</a></div>
                        <a href="{{ url('/') }}" class="register-back"><i class="bi bi-arrow-left"></i> Kembali ke
                            beranda</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        // Tampilkan / sembunyikan password (hanya tampilan, tidak memengaruhi form)
        (function() {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function() {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>

</html>
