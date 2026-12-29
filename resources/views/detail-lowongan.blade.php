
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $job->title }} - KerjaKita</title>

    <style>
        /* =========================
           PENGATURAN DASAR
        ========================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           NAVIGASI
        ========================= */

        nav {
            background: rgba(255, 255, 255, 0.95);
            padding: 18px 8%;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
        }

        .nav-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: #2563eb;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo span {
            color: #1e293b;
        }

        .nav-link {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        /* =========================
           HERO DETAIL
        ========================= */

        .detail-hero {
            position: relative;
            overflow: hidden;
            padding: 75px 8% 85px;
            color: white;

            background: linear-gradient(
                120deg,
                #1e40af,
                #2563eb,
                #0f766e
            );

            background-size: 200% 200%;
            animation: gradientMove 10s ease infinite;
        }

        .detail-hero::before,
        .detail-hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            pointer-events: none;
            animation: floating 8s ease-in-out infinite;
        }

        .detail-hero::before {
            width: 350px;
            height: 350px;
            top: -160px;
            right: 8%;
        }

        .detail-hero::after {
            width: 250px;
            height: 250px;
            bottom: -150px;
            left: 12%;
            animation-delay: 2s;
        }

        .hero-inner {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.4fr 0.6fr;
            align-items: center;
            gap: 50px;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            animation: fadeUp 0.8s ease both;
        }

        .eyebrow {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            padding: 9px 16px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 22px;
            letter-spacing: 0.5px;
        }

        .hero-content h1 {
            font-size: 43px;
            line-height: 1.2;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        .hero-company {
            font-size: 17px;
            color: #dbeafe;
            margin-bottom: 27px;
        }

        .hero-info {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-info span {
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.15);
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            color: white;
        }

        /* =========================
           KARTU GAJI
        ========================= */

        .salary-card {
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(15px);
            border-radius: 18px;
            padding: 28px;
            animation: fadeUp 0.8s ease 0.25s both;
            box-shadow: 0 20px 40px #0f172a20;
            transition: 0.3s;
        }

        .salary-card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.19);
        }

        .salary-label {
            font-size: 13px;
            color: #dbeafe;
            margin-bottom: 12px;
        }

        .salary-value {
            font-size: 25px;
            font-weight: 800;
            line-height: 1.4;
        }

        .salary-period {
            font-size: 13px;
            color: #dbeafe;
            margin-top: 5px;
        }

        .salary-divider {
            height: 1px;
            background: rgba(255,255,255,0.2);
            margin: 22px 0;
        }

        .back-button {
            display: inline-block;
            background: white;
            color: #2563eb;
            padding: 12px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .back-button:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px #00000020;
        }

        /* =========================
           KONTEN UTAMA
        ========================= */

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 45px 25px 80px;
        }

        .breadcrumb {
            margin-bottom: 30px;
            font-size: 13px;
            color: #94a3b8;
        }

        .breadcrumb a {
            color: #2563eb;
            font-weight: 600;
        }

        .detail-layout {
            display: grid;
            grid-template-columns: 1.7fr 0.8fr;
            gap: 25px;
            align-items: start;
        }

        .main-content {
            display: flex;
            flex-direction: column;
            gap: 22px;
            min-width: 0;
        }

        /* =========================
           KARTU KONTEN
        ========================= */

        .content-card {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px #00000005;
            transition: 0.3s;
        }

        .content-card:hover {
            border-color: #bfdbfe;
            box-shadow: 0 12px 30px #2563eb0d;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        .heading-icon {
            width: 45px;
            height: 45px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 21px;
        }

        .section-heading small {
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-heading h2 {
            font-size: 21px;
            margin-top: 3px;
        }

        .description-text {
            color: #64748b;
            font-size: 15px;
            line-height: 1.9;
            white-space: pre-line;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .company-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 20px #00000005;
            transition: 0.3s;
        }

        .company-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px #00000010;
        }

        .company-logo {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            background: linear-gradient(135deg, #dbeafe, #eff6ff);
            color: #2563eb;
            border-radius: 18px;
            font-size: 30px;
            font-weight: 800;
        }

        .company-card h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .company-card p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.7;
        }

        .info-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px;
        }

        .info-card h3 {
            font-size: 17px;
            margin-bottom: 22px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-bottom: 21px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            background: #eff6ff;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-item small {
            color: #94a3b8;
            display: block;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-item strong {
            font-size: 13px;
            color: #334155;
            overflow-wrap: anywhere;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #0f172a;
            padding: 35px 8%;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        footer strong {
            color: #60a5fa;
        }

        /* =========================
           ANIMASI
        ========================= */

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floating {
            0%, 100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(25px, -20px);
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {
            .hero-inner {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .salary-card {
                max-width: 500px;
            }

            .detail-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
            nav {
                padding: 16px 5%;
            }

            .logo {
                font-size: 23px;
            }

            .detail-hero {
                padding: 55px 5% 65px;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .hero-company {
                font-size: 14px;
            }

            .hero-info {
                gap: 8px;
            }

            .hero-info span {
                font-size: 11px;
                padding: 8px 10px;
            }

            .salary-value {
                font-size: 22px;
            }

            .container {
                padding: 30px 5% 55px;
            }

            .content-card {
                padding: 23px;
            }

            .section-heading h2 {
                font-size: 18px;
            }

            .description-text {
                font-size: 14px;
            }

            .sidebar {
                display: flex;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGASI -->

    <nav>
        <div class="nav-inner">

            <a href="{{ route('home') }}" class="logo">
                Kerja<span>Kita.</span>
            </a>

            <a href="{{ route('home') }}#lowongan" class="nav-link">
                ← Kembali ke Lowongan
            </a>

        </div>
    </nav>


    <!-- HERO DETAIL PEKERJAAN -->

    <section class="detail-hero">

        <div class="hero-inner">

            <div class="hero-content">

                <div class="eyebrow">
                    ✦ INFORMASI LOWONGAN KERJA
                </div>

                <h1>{{ $job->title }}</h1>

                <p class="hero-company">
                    {{ $job->company }}
                </p>

                <div class="hero-info">

                    <span>
                        📍 {{ $job->location }}
                    </span>

                    <span>
                        💼 {{ $job->employment_type }}
                    </span>

                    <span>
                        ✦ {{ $job->experience_level }}
                    </span>

                </div>

            </div>


            <!-- KARTU GAJI -->

            <div class="salary-card">

                <p class="salary-label">
                    Estimasi Gaji
                </p>

                <div class="salary-value">

                    @if ($job->salary_min !== null && $job->salary_max !== null)

                        Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                        -
                        Rp{{ number_format($job->salary_max, 0, ',', '.') }}

                    @elseif ($job->salary_min !== null)

                        Mulai Rp{{ number_format($job->salary_min, 0, ',', '.') }}

                    @elseif ($job->salary_max !== null)

                        Hingga Rp{{ number_format($job->salary_max, 0, ',', '.') }}

                    @else

                        Tidak dicantumkan

                    @endif

                </div>

                <p class="salary-period">
                    Per bulan
                </p>

                <div class="salary-divider"></div>

                <a href="{{ route('home') }}#lowongan" class="back-button">
                    Jelajahi Lowongan Lain →
                </a>

            </div>

        </div>

    </section>


    <!-- KONTEN UTAMA -->

    <div class="container">

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            &nbsp; / &nbsp;
            <a href="{{ route('home') }}#lowongan">Lowongan</a>
            &nbsp; / &nbsp;
            Detail Pekerjaan
        </div>


        <div class="detail-layout">


            <!-- BAGIAN KIRI -->

            <main class="main-content">


                <!-- DESKRIPSI -->

                <section class="content-card reveal">

                    <div class="section-heading">

                        <div class="heading-icon">📋</div>

                        <div>
                            <small>Tentang pekerjaan</small>
                            <h2>Deskripsi Pekerjaan</h2>
                        </div>

                    </div>

                    <div class="description-text">
                        {{ $job->description }}
                    </div>

                </section>


                <!-- PERSYARATAN -->

                <section class="content-card reveal">

                    <div class="section-heading">

                        <div class="heading-icon">📝</div>

                        <div>
                            <small>Kualifikasi kandidat</small>
                            <h2>Persyaratan Pekerjaan</h2>
                        </div>

                    </div>

                    <div class="description-text">

                        @if ($job->requirements)

                            {{ $job->requirements }}

                        @else

                            Belum ada persyaratan yang dicantumkan.

                        @endif

                    </div>

                </section>


            </main>


            <!-- BAGIAN KANAN -->

            <aside class="sidebar">


                <!-- INFORMASI PERUSAHAAN -->

                <div class="company-card reveal">

                    <div class="company-logo">
                        {{ strtoupper(substr($job->company, 0, 1)) }}
                    </div>

                    <h3>{{ $job->company }}</h3>

                    <p>
                        Informasi perusahaan penyedia lowongan pekerjaan.
                    </p>

                </div>


                <!-- RINGKASAN LOWONGAN -->

                <div class="info-card reveal">

                    <h3>Ringkasan Lowongan</h3>


                    <div class="info-item">

                        <div class="info-icon">📍</div>

                        <div>
                            <small>Lokasi Kerja</small>
                            <strong>{{ $job->location }}</strong>
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-icon">💼</div>

                        <div>
                            <small>Kategori</small>
                            <strong>{{ $job->category }}</strong>
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-icon">⏱️</div>

                        <div>
                            <small>Tipe Pekerjaan</small>
                            <strong>{{ $job->employment_type }}</strong>
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-icon">🎓</div>

                        <div>
                            <small>Tingkat Pengalaman</small>
                            <strong>{{ $job->experience_level }}</strong>
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-icon">📅</div>

                        <div>
                            <small>Batas Lamaran</small>

                            <strong>
                                {{ $job->deadline
                                    ? \Carbon\Carbon::parse($job->deadline)->format('d-m-Y')
                                    : 'Belum ditentukan'
                                }}
                            </strong>
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-icon">✅</div>

                        <div>
                            <small>Status Lowongan</small>
                            <strong>Aktif</strong>
                        </div>

                    </div>

                </div>

            </aside>

        </div>

    </div>


    <!-- FOOTER -->

    <footer>
        © 2026 <strong>KerjaKita.</strong>
        Job Portal & Recruitment Management System.
    </footer>


    <!-- JAVASCRIPT ANIMASI -->

    <script>

        const revealElements = document.querySelectorAll('.reveal');

        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if ('IntersectionObserver' in window && !reduceMotion) {

            const observer = new IntersectionObserver((entries) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add('show');

                        observer.unobserve(entry.target);

                    }

                });

            }, {
                threshold: 0.12
            });

            revealElements.forEach((element) => {
                observer.observe(element);
            });

        } else {

            revealElements.forEach((element) => {
                element.classList.add('show');
            });

        }

    </script>

</body>
</html>
