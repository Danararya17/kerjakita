
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - KerjaKita</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            padding: 30px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #071326;
            color: #e2e8f0;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .27;
            pointer-events: none;
            animation: float 9s ease-in-out infinite;
        }

        body::before {
            background: #2563eb;
            top: -180px;
            left: -130px;
        }

        body::after {
            background: #06b6d4;
            right: -160px;
            bottom: -180px;
            animation-delay: 2s;
        }

        .auth-shell {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr .95fr;
            background: rgba(12, 27, 49, .94);
            border: 1px solid rgba(148, 163, 184, .15);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 30px 100px #00000070;
            position: relative;
            z-index: 1;
            animation: appear .8s ease both;
        }

        /* PANEL KIRI */

        .brand-panel {
            position: relative;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background:
                linear-gradient(145deg, #123c83, #075985 65%, #082f49);
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid #ffffff20;
            border-radius: 50%;
            top: 30%;
            right: -140px;
            box-shadow:
                0 0 0 40px #ffffff08,
                0 0 0 80px #ffffff05;
            animation: rotate 25s linear infinite;
        }

        .brand-logo {
            color: white;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
            position: relative;
            z-index: 1;
        }

        .brand-logo span {
            color: #67e8f9;
        }

        .brand-content {
            position: relative;
            z-index: 1;
            margin: 65px 0;
        }

        .brand-badge {
            display: inline-block;
            padding: 9px 15px;
            border: 1px solid #ffffff35;
            background: #ffffff12;
            border-radius: 30px;
            color: #cffafe;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .brand-content h1 {
            font-size: 39px;
            line-height: 1.2;
            color: white;
            margin-bottom: 20px;
        }

        .brand-content h1 span {
            color: #67e8f9;
        }

        .brand-content p {
            color: #dbeafe;
            font-size: 14px;
            line-height: 1.9;
            max-width: 390px;
        }

        .brand-features {
            position: relative;
            z-index: 1;
            display: grid;
            gap: 13px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #e0f2fe;
        }

        .feature-icon {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff18;
        }

        .brand-bottom {
            color: #bfdbfe;
            font-size: 11px;
            position: relative;
            z-index: 1;
            margin-top: 35px;
        }

        /* PANEL FORM */

        .form-panel {
            padding: 55px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, #101f37, #0b172a);
        }

        .form-top {
            margin-bottom: 30px;
        }

        .form-tag {
            color: #67e8f9;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .form-top h2 {
            color: white;
            font-size: 31px;
            margin-bottom: 10px;
        }

        .form-top p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 15px;
            background: #111f36;
            border: 1px solid #293c56;
            border-radius: 9px;
            color: white;
            font-size: 13px;
            outline: none;
            transition: .3s;
        }

        input::placeholder {
            color: #64748b;
        }

        input:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px #38bdf815;
            background: #132640;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 4px 0 24px;
        }

        .remember input {
            accent-color: #2563eb;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .remember label {
            margin: 0;
            color: #94a3b8;
            font-weight: 400;
            cursor: pointer;
        }

        .error-box {
            padding: 13px 15px;
            margin-bottom: 18px;
            border: 1px solid #ef444450;
            background: #7f1d1d25;
            border-radius: 9px;
            color: #fca5a5;
            font-size: 12px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(110deg, #2563eb, #0891b2);
            border: none;
            border-radius: 9px;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px #0284c755;
            filter: brightness(1.12);
        }

        .form-footer {
            margin-top: 27px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        .form-footer a,
        .back-link {
            color: #67e8f9;
            text-decoration: none;
            font-weight: 700;
        }

        .form-footer a:hover,
        .back-link:hover {
            color: white;
        }

        .back-link {
            display: block;
            margin-top: 23px;
            text-align: center;
            font-size: 12px;
        }

        /* ANIMASI */

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0);
            }
            50% {
                transform: translate(25px, -25px);
            }
        }

        @keyframes rotate {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 850px) {
            .auth-shell {
                max-width: 550px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 35px;
            }

            .brand-content {
                margin: 40px 0;
            }

            .brand-content h1 {
                font-size: 32px;
            }

            .brand-bottom {
                margin-top: 25px;
            }

            .form-panel {
                padding: 42px 35px;
            }
        }

        @media (max-width: 450px) {
            body {
                padding: 15px 10px;
            }

            .brand-panel {
                padding: 28px 23px;
            }

            .brand-content h1 {
                font-size: 28px;
            }

            .form-panel {
                padding: 34px 23px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="auth-shell">

        <!-- PANEL KIRI -->

        <section class="brand-panel">

            <div class="brand-logo">
                Kerja<span>Kita.</span>
            </div>

            <div class="brand-content">

                <div class="brand-badge">
                    WELCOME BACK
                </div>

                <h1>
                    Bangun Masa Depan
                    <span>Kariermu.</span>
                </h1>

                <p>
                    Temukan peluang baru, lanjutkan perjalanan
                    profesionalmu, dan wujudkan karier impian
                    bersama KerjaKita.
                </p>

            </div>

            <div class="brand-features">

                <div class="feature">
                    <div class="feature-icon">✦</div>
                    Temukan lowongan sesuai keahlianmu
                </div>

                <div class="feature">
                    <div class="feature-icon">✓</div>
                    Pantau perjalanan lamaran pekerjaan
                </div>

                <div class="feature">
                    <div class="feature-icon">⌘</div>
                    Kelola akun karier dengan mudah
                </div>

            </div>

            <div class="brand-bottom">
                © 2026 KerjaKita. All rights reserved.
            </div>

        </section>


        <!-- FORM LOGIN -->

        <section class="form-panel">

            <div class="form-top">

                <div class="form-tag">Welcome Back</div>

                <h2>Selamat Datang!</h2>

                <p>
                    Masukkan email dan password untuk
                    mengakses akun KerjaKita kamu.
                </p>

            </div>


            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif


            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">

                    <label for="email">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email kamu"
                        autocomplete="username"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <div class="remember">

                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                    >

                    <label for="remember">
                        Ingat saya
                    </label>

                </div>


                <button type="submit" class="submit-btn">
                    Masuk ke Akun →
                </button>

            </form>


            <div class="form-footer">
                Belum mempunyai akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

            <a href="{{ route('home') }}" class="back-link">
                ← Kembali ke Beranda
            </a>

        </section>

    </div>

</body>
</html>
