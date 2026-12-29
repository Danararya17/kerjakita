
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - KerjaKita</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --navy: #101c35;
            --blue: #2563eb;
            --cyan: #06b6d4;
            --text: #172554;
            --muted: #8290a8;
            --border: #e8edf5;
            --bg: #f4f7fc;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            padding: 28px 19px;
            background: var(--navy);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 9px;
            margin-bottom: 10px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            display: grid;
            place-items: center;
            font-size: 22px;
            box-shadow: 0 7px 20px #2563eb55;
        }

        .brand-name {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-name span {
            color: #67e8f9;
        }

        .brand-subtitle {
            font-size: 9px;
            letter-spacing: 1.4px;
            color: #71819f;
            margin: 9px 10px 38px;
        }

        .menu-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 20px 12px 13px;
        }

        .menu {
            display: grid;
            gap: 8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 600;
            color: #aab8cf;
            transition: .3s;
        }

        .menu a:hover,
        .menu a.active {
            color: white;
            background: linear-gradient(100deg, #2563eb, #1d4ed8);
            box-shadow: 0 7px 18px #2563eb35;
            transform: translateX(3px);
        }

        .menu-icon {
            font-size: 19px;
            width: 24px;
            text-align: center;
        }

        .sidebar-info {
            margin-top: auto;
            padding: 17px;
            border: 1px solid #ffffff13;
            border-radius: 13px;
            background: #ffffff08;
        }

        .sidebar-info strong {
            display: block;
            font-size: 12px;
            color: #e2e8f0;
            margin-bottom: 7px;
        }

        .sidebar-info p {
            font-size: 10px;
            color: #8494ae;
            line-height: 1.7;
        }

        .logout-form {
            margin-top: 17px;
        }

        .logout-button {
            width: 100%;
            border: 1px solid #ef444430;
            padding: 13px;
            background: #ef444414;
            color: #fca5a5;
            border-radius: 10px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: .3s;
        }

        .logout-button:hover {
            background: #dc2626;
            color: white;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main {
            margin-left: 260px;
            min-height: 100vh;
            min-width: 0;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            height: 82px;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 38px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title h2 {
            font-size: 17px;
            font-weight: 800;
        }

        .topbar-title p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .online-indicator {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #16a34a;
            font-size: 11px;
            font-weight: 700;
        }

        .online-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 4px #22c55020;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 17px;
            border-left: 1px solid var(--border);
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(135deg, #dbeafe, #cffafe);
            color: #2563eb;
            display: grid;
            place-items: center;
            font-size: 17px;
            font-weight: 800;
        }

        .profile strong {
            display: block;
            font-size: 11px;
        }

        .profile small {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* =========================
           PAGE CONTENT
        ========================= */

        .content {
            padding: 33px 38px 50px;
            max-width: 1550px;
            margin: auto;
        }

        /* =========================
           HERO WELCOME
        ========================= */

        .hero {
            padding: 32px 35px;
            min-height: 205px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(
                115deg,
                #173b91,
                #2563eb 55%,
                #0891b2
            );
            background-size: 200% 200%;
            animation: gradient 9s ease infinite, fadeUp .7s ease both;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 600px;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 30px;
            border: 1px solid #ffffff35;
            background: #ffffff15;
            color: #dbeafe;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 17px;
        }

        .hero h1 {
            font-size: clamp(23px, 2.5vw, 32px);
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 12px;
            line-height: 1.35;
        }

        .hero p {
            color: #dbeafe;
            font-size: 12px;
            line-height: 1.8;
        }

        .hero-graphic {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            margin-right: 35px;
            font-size: 67px;
            background: #ffffff17;
            border: 1px solid #ffffff30;
            box-shadow: 0 0 0 22px #ffffff09,
                        0 0 0 45px #ffffff06;
            animation: float 5s ease-in-out infinite;
            position: relative;
            z-index: 1;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: 160px;
            top: -200px;
            border: 1px solid #ffffff24;
            border-radius: 50%;
        }

        /* =========================
           SECTION TITLE
        ========================= */

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 19px;
        }

        .section-title h2 {
            font-size: 17px;
            font-weight: 800;
        }

        .section-title p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .date-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            background: white;
            border: 1px solid var(--border);
            padding: 10px 13px;
            border-radius: 9px;
        }

        /* =========================
           STATISTIC CARDS
        ========================= */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 31px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            padding: 23px;
            border-radius: 16px;
            background: white;
            border: 1px solid var(--border);
            animation: fadeUp .7s ease both;
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 16px 30px #0f172a0c;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            right: -36px;
            bottom: -50px;
            border-radius: 50%;
            background: var(--accent-light);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            height: 48px;
            width: 48px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 22px;
            background: var(--accent-light);
            color: var(--accent);
        }

        .stat-label {
            font-size: 11px;
            color: #8290a8;
            font-weight: 600;
        }

        .stat-card h3 {
            font-size: 31px;
            letter-spacing: -1px;
            margin-bottom: 6px;
            color: #172554;
        }

        .stat-description {
            font-size: 10px;
            color: #94a3b8;
        }

        .stat-card:nth-child(2) {
            animation-delay: .1s;
        }

        .stat-card:nth-child(3) {
            animation-delay: .2s;
        }

        /* =========================
           LOWER DASHBOARD
        ========================= */

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(245px, .8fr);
            gap: 19px;
            align-items: start;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            animation: fadeUp .8s ease both;
            min-width: 0;
        }

        .panel-header {
            padding: 22px 23px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--border);
        }

        .panel-header h3 {
            font-size: 14px;
            font-weight: 800;
        }

        .panel-header p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        .view-all {
            color: #2563eb;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }

        th {
            background: #f8faff;
            color: #8a97ad;
            font-size: 10px;
            font-weight: 700;
            text-align: left;
            padding: 15px 19px;
            white-space: nowrap;
        }

        td {
            padding: 17px 19px;
            font-size: 10px;
            border-bottom: 1px solid #f1f4f9;
            color: #64748b;
            white-space: nowrap;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .job-name {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .company-avatar {
            height: 35px;
            width: 35px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 10px;
            font-weight: 800;
            font-size: 14px;
        }

        .job-name strong {
            display: block;
            color: #1e293b;
            font-size: 11px;
        }

        .job-name small {
            display: block;
            margin-top: 4px;
            color: #94a3b8;
            font-size: 9px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .status.active {
            background: #dcfce7;
            color: #15803d;
        }

        .status.other {
            background: #fef3c7;
            color: #92400e;
        }

        .detail-link {
            color: #2563eb;
            font-weight: 700;
        }

        /* =========================
           SIDE PANELS
        ========================= */

        .side-widgets {
            display: grid;
            gap: 17px;
        }

        .quick-panel {
            padding: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .quick-panel h3 {
            font-size: 13px;
            margin-bottom: 17px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--border);
            padding: 13px;
            border-radius: 11px;
            margin-bottom: 10px;
            transition: .3s;
        }

        .quick-link:last-child {
            margin-bottom: 0;
        }

        .quick-link:hover {
            background: #eff6ff;
            border-color: #bfdbfe;
            transform: translateX(3px);
        }

        .quick-icon {
            width: 38px;
            height: 38px;
            background: #eff6ff;
            color: #2563eb;
            display: grid;
            place-items: center;
            border-radius: 10px;
            font-size: 18px;
            flex-shrink: 0;
        }

        .quick-link strong {
            display: block;
            font-size: 10px;
            color: #334155;
        }

        .quick-link small {
            display: block;
            color: #94a3b8;
            font-size: 9px;
            margin-top: 4px;
        }

        .info-banner {
            padding: 22px;
            background: linear-gradient(140deg, #0f2851, #164e91, #075985);
            border-radius: 16px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .info-banner .info-icon {
            font-size: 28px;
            margin-bottom: 13px;
        }

        .info-banner h3 {
            font-size: 14px;
            margin-bottom: 9px;
        }

        .info-banner p {
            font-size: 10px;
            line-height: 1.8;
            color: #dbeafe;
        }

        .info-banner::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            border: 20px solid #ffffff12;
            border-radius: 50%;
            right: -45px;
            bottom: -65px;
        }

        /* =========================
           EMPTY STATE
        ========================= */

        .empty {
            padding: 35px 15px;
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            display: flex;
            justify-content: space-between;
            padding: 25px 0 5px;
            color: #94a3b8;
            font-size: 9px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .footer strong {
            color: #2563eb;
        }

        /* =========================
           ANIMATIONS
        ========================= */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes gradient {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-12px);
            }
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 1100px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .side-widgets {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .topbar,
            .content {
                padding-left: 23px;
                padding-right: 23px;
            }

            .hero-graphic {
                width: 120px;
                height: 120px;
                font-size: 50px;
                margin-right: 15px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px 15px;
            }

            .brand {
                margin-bottom: 12px;
            }

            .brand-subtitle,
            .menu-label,
            .sidebar-info {
                display: none;
            }

            .menu {
                display: flex;
                overflow-x: auto;
                gap: 7px;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 11px;
                font-size: 10px;
            }

            .menu-icon {
                font-size: 15px;
            }

            .logout-form {
                margin-top: 12px;
            }

            .logout-button {
                padding: 9px;
                font-size: 11px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: auto;
                padding: 18px;
                flex-wrap: wrap;
            }

            .topbar-title h2 {
                font-size: 15px;
            }

            .content {
                padding: 22px 14px 35px;
            }

            .hero {
                padding: 26px 21px;
                min-height: 180px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .hero p {
                font-size: 10px;
            }

            .hero-graphic {
                width: 75px;
                height: 75px;
                font-size: 33px;
                margin-right: 0;
                box-shadow: 0 0 0 12px #ffffff09;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-card h3 {
                font-size: 24px;
            }

            .stat-icon {
                width: 39px;
                height: 39px;
                font-size: 18px;
            }

            .side-widgets {
                grid-template-columns: 1fr;
            }

            .date-label {
                font-size: 9px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">✦</div>

            <div class="brand-name">
                Kerja<span>Kita.</span>
            </div>

        </div>

        <div class="brand-subtitle">
            RECRUITMENT MANAGEMENT
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <div class="menu">

            <a href="#overview" class="active">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="#lowongan">
                <span class="menu-icon">▣</span>
                Lowongan Kerja
            </a>

            <a href="#kandidat">
                <span class="menu-icon">♙</span>
                Kandidat
            </a>

            <a href="{{ route('home') }}">
                <span class="menu-icon">↗</span>
                Lihat Website
            </a>

        </div>

        <div class="sidebar-info">
            <strong>KerjaKita Administration</strong>
            <p>
                Kelola informasi pekerjaan dan pantau
                perkembangan rekrutmen melalui dashboard.
            </p>
        </div>

        <form action="{{ route('logout') }}" method="POST"
              class="logout-form">
            @csrf

            <button type="submit" class="logout-button">
                ↪ &nbsp; Keluar dari Akun
            </button>
        </form>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-title">
                <h2>Dashboard Overview</h2>
                <p>Selamat datang di pusat administrasi KerjaKita.</p>
            </div>

            <div class="topbar-right">

                <div class="online-indicator">
                    <span class="online-dot"></span>
                    Sistem Aktif
                </div>

                <div class="profile">

                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>
                            {{ strtoupper(auth()->user()->role) }}
                        </small>
                    </div>

                </div>

            </div>

        </header>


        <div class="content" id="overview">

            <!-- WELCOME BANNER -->

            <section class="hero">

                <div class="hero-content">

                    <div class="hero-tag">
                        ✦ ADMINISTRATION PANEL
                    </div>

                    <h1>
                        Halo, {{ auth()->user()->name }}! 👋
                        <br>
                        Selamat Bekerja.
                    </h1>

                    <p>
                        Pantau aktivitas rekrutmen, kelola lowongan,
                        dan bangun proses pencarian kandidat bersama KerjaKita.
                    </p>

                </div>

                <div class="hero-graphic">
                    💼
                </div>

            </section>


            <!-- STATISTIK -->

            <div class="section-title">

                <div>
                    <h2>Ringkasan Dashboard</h2>
                    <p>Informasi keseluruhan aktivitas platform.</p>
                </div>

                <div class="date-label">
                    📅 {{ now()->format('d M Y') }}
                </div>

            </div>


            <section class="stats">

                <div class="stat-card"
                     style="--accent:#2563eb;--accent-light:#eff6ff;">

                    <div class="stat-top">
                        <div class="stat-icon">💼</div>
                        <span class="stat-label">Semua Data</span>
                    </div>

                    <h3>{{ number_format($totalJobs) }}</h3>

                    <p class="stat-description">
                        Total lowongan pekerjaan
                    </p>

                </div>


                <div class="stat-card"
                     style="--accent:#16a34a;--accent-light:#dcfce7;">

                    <div class="stat-top">
                        <div class="stat-icon">✓</div>
                        <span class="stat-label">Published</span>
                    </div>

                    <h3>{{ number_format($activeJobs) }}</h3>

                    <p class="stat-description">
                        Lowongan yang masih aktif
                    </p>

                </div>


                <div class="stat-card"
                     id="kandidat"
                     style="--accent:#9333ea;--accent-light:#f3e8ff;">

                    <div class="stat-top">
                        <div class="stat-icon">👥</div>
                        <span class="stat-label">Registered</span>
                    </div>

                    <h3>{{ number_format($totalCandidates) }}</h3>

                    <p class="stat-description">
                        Total kandidat terdaftar
                    </p>

                </div>

            </section>


            <!-- MAIN DASHBOARD GRID -->

            <div class="dashboard-grid">

                <!-- TABEL LOWONGAN -->

                <section class="panel" id="lowongan">

                    <div class="panel-header">

                        <div>
                            <h3>Lowongan Terbaru</h3>

                            <p>
                                Lima data pekerjaan terakhir di KerjaKita.
                            </p>
                        </div>

                        <a href="{{ route('home') }}#lowongan"
                           class="view-all">
                            Lihat Website →
                        </a>

                    </div>


                    <div class="table-wrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>POSISI PEKERJAAN</th>
                                    <th>LOKASI</th>
                                    <th>TIPE</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($recentJobs as $job)

                                    <tr>

                                        <td>

                                            <div class="job-name">

                                                <div class="company-avatar">
                                                    {{ strtoupper(substr($job->company, 0, 1)) }}
                                                </div>

                                                <div>
                                                    <strong>
                                                        {{ $job->title }}
                                                    </strong>

                                                    <small>
                                                        {{ $job->company }}
                                                    </small>
                                                </div>

                                            </div>

                                        </td>

                                        <td>{{ $job->location }}</td>

                                        <td>{{ $job->employment_type }}</td>

                                        <td>

                                            @if($job->status === 'active')

                                                <span class="status active">
                                                    ● Aktif
                                                </span>

                                            @else

                                                <span class="status other">
                                                    {{ ucfirst($job->status) }}
                                                </span>

                                            @endif

                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('jobs.show', $job->id) }}"
                                                class="detail-link"
                                            >
                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5">
                                            <div class="empty">
                                                Belum ada lowongan pekerjaan.
                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>


                <!-- PANEL SAMPING -->

                <aside class="side-widgets">

                    <section class="quick-panel">

                        <h3>Pintasan Menu</h3>

                        <a href="{{ route('home') }}#lowongan"
                           class="quick-link">

                            <div class="quick-icon">🌐</div>

                            <div>
                                <strong>Lihat Lowongan</strong>
                                <small>Buka halaman publik KerjaKita</small>
                            </div>

                        </a>

                        <a href="{{ route('admin.lowongan.index') }}" class="quick-link">

                            <div class="quick-icon">📋</div>

                            <div>
                                <strong>Kelola Lowongan</strong>
                                <small>Tambah dan atur pekerjaan</small>
                            </div>

                        </a>

                        <a href="#kandidat" class="quick-link">

                            <div class="quick-icon">👥</div>

                            <div>
                                <strong>Data Kandidat</strong>
                                <small>Lihat ringkasan pengguna kandidat</small>
                            </div>

                        </a>

                    </section>


                    <section class="info-banner">

                        <div class="info-icon">🚀</div>

                        <h3>KerjaKita Recruitment System</h3>

                        <p>
                            Satu tempat untuk memantau lowongan
                            pekerjaan dan mendukung proses rekrutmen
                            secara lebih terstruktur.
                        </p>

                    </section>

                </aside>

            </div>


            <!-- FOOTER -->

            <footer class="footer">

                <span>
                    © 2026 <strong>KerjaKita.</strong>
                    All rights reserved.
                </span>

                <span>
                    Job Portal & Recruitment Management System
                </span>

            </footer>

        </div>

    </main>

</div>

</body>
</html>
