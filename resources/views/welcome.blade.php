
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KerjaKita - Temukan Karier Impianmu</title>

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
        }

        section {
            scroll-margin-top: 90px;
        }

        /* =========================
           NAVIGASI
        ========================= */

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(12px);
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #2563eb;
        }

        .logo span {
            color: #1e293b;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        .btn {
            background: #2563eb;
            color: white !important;
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-3px);
            box-shadow: 0 8px 18px #2563eb30;
        }

        /* =========================
           HERO SECTION
        ========================= */

        .hero {
            padding: 100px 8%;
            background: linear-gradient(
                120deg,
                #1d4ed8,
                #2563eb,
                #0f766e
            );
            background-size: 200% 200%;
            animation: gradientMove 9s ease infinite;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: white;
        }

        /* Dekorasi background */

        .hero::before,
        .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.09);
            pointer-events: none;
            animation: floating 8s ease-in-out infinite;
        }

        .hero::before {
            width: 300px;
            height: 300px;
            top: -100px;
            left: -80px;
        }

        .hero::after {
            width: 250px;
            height: 250px;
            bottom: -120px;
            right: -50px;
            animation-delay: 2s;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 48px;
            max-width: 750px;
            margin: auto;
            line-height: 1.2;
            animation: fadeUp 0.8s ease both;
        }

        .hero h1 span {
            color: #bfdbfe;
        }

        .hero p {
            color: #e2e8f0;
            margin: 22px 0 35px;
            font-size: 17px;
            animation: fadeUp 0.8s ease 0.2s both;
        }

        /* =========================
           SEARCH BOX
        ========================= */

        .search-box {
            display: flex;
            max-width: 750px;
            margin: auto;
            padding: 10px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px #0000001a;
            gap: 10px;
            animation: fadeUp 0.8s ease 0.4s both;
        }

        .search-box input {
            flex: 1;
            padding: 15px;
            border: none;
            outline: none;
            font-size: 15px;
            min-width: 0;
            color: #1e293b;
        }

        .search-box input::placeholder {
            color: #94a3b8;
        }

        .search-box button {
            padding: 15px 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .search-box button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* =========================
           SECTION UMUM
        ========================= */

        .section {
            padding: 70px 8%;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .section-header h2 {
            font-size: 28px;
        }

        .section-header a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        /* =========================
           KATEGORI PEKERJAAN
        ========================= */

        .categories {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .category {
            background: white;
            padding: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: 0.3s;
        }

        .category:hover {
            transform: translateY(-6px);
            border-color: #2563eb;
            box-shadow: 0 10px 25px #0000000c;
        }

        .category .icon {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .category h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .category p {
            color: #64748b;
            font-size: 13px;
        }

        /* =========================
           DAFTAR LOWONGAN
        ========================= */

        .jobs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .job-card {
            background: white;
            padding: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: 0.3s;
        }

        .job-card:hover {
            box-shadow: 0 12px 28px #00000010;
            border-color: #bfdbfe;
        }

        .job-card[hidden] {
            display: none !important;
        }

        .job-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .company-logo {
            width: 50px;
            height: 50px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            font-weight: bold;
            font-size: 20px;
        }

        .job-card h3 {
            margin-bottom: 8px;
            font-size: 19px;
        }

        .job-card .company {
            color: #64748b;
            font-size: 14px;
        }

        .job-info {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .job-info span {
            background: #f1f5f9;
            padding: 7px 10px;
            border-radius: 6px;
            color: #475569;
            font-size: 12px;
        }

        .job-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 18px;
            gap: 10px;
        }

        .salary {
            font-weight: bold;
            color: #2563eb;
            font-size: 14px;
        }

        .search-status {
            margin: -10px 0 20px;
            color: #64748b;
            font-size: 14px;
        }

        .no-results {
            display: none;
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            color: #64748b;
            grid-column: 1 / -1;
        }

        .no-results.show {
            display: block;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            padding: 40px 8%;
            background: #0f172a;
            color: white;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        footer .logo {
            color: #60a5fa;
        }

        footer .logo span {
            color: white;
        }

        footer p {
            color: #94a3b8;
            font-size: 14px;
            margin-top: 10px;
        }

        /* =========================
           KEYFRAMES ANIMASI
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

        /* =========================
           ANIMASI SCROLL
        ========================= */

        .category.reveal,
        .job-card.reveal {
            opacity: 0;
            transform: translateY(35px);
            transition:
                opacity 0.7s ease,
                transform 0.7s ease;
        }

        .category.reveal.show,
        .job-card.reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        .category.reveal.show:hover,
        .job-card.reveal.show:hover {
            transform: translateY(-6px);
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {
            .categories {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            nav {
                padding: 18px 5%;
            }

            .nav-links {
                gap: 14px;
            }

            .hero {
                padding: 75px 5%;
            }

            .hero h1 {
                font-size: 36px;
            }

            .search-box {
                flex-direction: column;
            }

            .jobs {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 50px 5%;
            }

            .section-header h2 {
                font-size: 23px;
            }

            footer {
                padding: 35px 5%;
            }
        }

        @media (max-width: 500px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 12px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .nav-links .btn {
                padding: 9px 13px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .hero p {
                font-size: 14px;
            }

            .categories {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .category {
                padding: 18px;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .job-bottom {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* Pengguna yang memilih mengurangi animasi */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }

            .category.reveal,
            .job-card.reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

    <!-- =========================
         NAVIGASI
    ========================= -->

    <nav>
        <div class="logo">
            Kerja<span>Kita.</span>
        </div>
  
<div class="nav-links">
    <a href="#beranda">Beranda</a>
    <a href="#kategori">Kategori</a>
    <a href="#lowongan">Lowongan</a>

    @guest
        <a href="{{ route('login') }}" class="btn">Masuk</a>
        <a href="{{ route('register') }}">Daftar</a>
    @endguest

    @auth
        <span style="color:#2563eb; font-weight:600;">
            Halo, {{ auth()->user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST"
              style="display:inline;">
            @csrf
            <button type="submit" class="btn"
                    style="border:none; cursor:pointer;">
                Keluar
            </button>
        </form>
    @endauth
</div>

    </nav>


    <!-- =========================
         HERO SECTION
    ========================= -->

    <section class="hero" id="beranda">

        <div class="hero-content">

            <h1>
                Temukan Pekerjaan
                <span>Impianmu</span>
                Bersama KerjaKita
            </h1>

            <p>
                Jelajahi peluang karier terbaik dan mulai perjalanan
                profesionalmu bersama kami.
            </p>

            <form class="search-box" id="searchForm">

                <input
                    type="text"
                    id="keyword"
                    placeholder="Cari posisi pekerjaan..."
                >

                <input
                    type="text"
                    id="lokasi"
                    placeholder="Kota atau lokasi..."
                >

                <button type="submit">
                    Cari Kerja
                </button>

            </form>

        </div>

    </section>


    <!-- =========================
         KATEGORI PEKERJAAN
    ========================= -->

    <section class="section" id="kategori">

        <div class="section-header">
            <h2>Kategori Pekerjaan</h2>
            <a href="#lowongan">Lihat Semua →</a>
        </div>

        <div class="categories">

            <div class="category">
                <div class="icon">💻</div>
                <h3>Teknologi</h3>
                <p>Software, IT, Developer</p>
            </div>

            <div class="category">
                <div class="icon">📊</div>
                <h3>Administrasi</h3>
                <p>Admin, Data Entry, Office</p>
            </div>

            <div class="category">
                <div class="icon">👥</div>
                <h3>Human Resource</h3>
                <p>HR, Recruitment, Talent</p>
            </div>

            <div class="category">
                <div class="icon">📈</div>
                <h3>Marketing</h3>
                <p>Digital Marketing, Sales</p>
            </div>

        </div>

    </section>


    <!-- =========================
         LOWONGAN TERBARU
    ========================= -->

    <section class="section" id="lowongan">

        <div class="section-header">
            <h2>Lowongan Terbaru</h2>
            <a href="#lowongan" id="resetSearch">Lihat Semua →</a>
        </div>

        <p class="search-status" id="searchStatus" aria-live="polite">
            Menampilkan seluruh lowongan pekerjaan.
        </p>

        <div class="jobs" id="jobList">

            @forelse ($jobs as $job)

    <div class="job-card"
        data-location="{{ $job->location }}"
        data-title="{{ $job->title }}"
        data-company="{{ $job->company }}">

        <div class="job-top">
            <div class="company-logo">
                {{ strtoupper(substr($job->company, 0, 1)) }}
            </div>

            <span style="color:#16a34a;font-size:13px;">
                ● {{ $job->employment_type }}
            </span>
        </div>

        <h3>{{ $job->title }}</h3>

        <p class="company">
            {{ $job->company }}
        </p>

        <div class="job-info">
            <span>📍 {{ $job->location }}</span>
            <span>💼 {{ $job->experience_level }}</span>
        </div>

        <div class="job-bottom">
            <div class="salary">
                @if ($job->salary_min !== null && $job->salary_max !== null)
                    Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                    -
                    Rp{{ number_format($job->salary_max, 0, ',', '.') }}
                    / bulan
                @else
                    Gaji tidak dicantumkan
                @endif
            </div>

           <a href="{{ route('jobs.show', $job->id) }}" class="btn">
    Detail
</a>
        </div>

    </div>

@empty

    <div style="text-align:center; padding:40px; grid-column:1/-1;">
        <h3>Belum Ada Lowongan</h3>
        <p>Lowongan pekerjaan akan ditampilkan di sini.</p>
    </div>

@endforelse

<div class="no-results" id="noResults">
    <h3>Lowongan Tidak Ditemukan</h3>
    <p>Coba gunakan kata kunci atau lokasi lainnya.</p>

</div>


            <!-- PESAN JIKA LOWONGAN TIDAK DITEMUKAN -->

            <div class="no-results" id="noResults">
                <h3>Lowongan Tidak Ditemukan</h3>
                <p>
                    Coba gunakan kata kunci atau lokasi lainnya.
                </p>
            </div>

        </div>

    </section>


    <!-- =========================
         FOOTER
    ========================= -->

    <footer>

        <div>
            <div class="logo">
                Kerja<span>Kita.</span>
            </div>

            <p>
                Temukan peluang, bangun masa depan.
            </p>
        </div>

        <div>
            <p>
                © 2026 KerjaKita.
            </p>

            <p>
                Job Portal & Recruitment Management System.
            </p>
        </div>

    </footer>


    <!-- =========================
         JAVASCRIPT
    ========================= -->

    <script>

        // ANIMASI KARTU SAAT SCROLL

        const animatedItems = document.querySelectorAll(
            '.category, .job-card'
        );

        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (
            'IntersectionObserver' in window &&
            !reduceMotion
        ) {

            const observer = new IntersectionObserver(
                (entries) => {

                    entries.forEach((entry) => {

                        if (entry.isIntersecting) {

                            entry.target.classList.add('show');

                            observer.unobserve(entry.target);

                        }

                    });

                },
                {
                    threshold: 0.15
                }
            );

            animatedItems.forEach((item) => {

                item.classList.add('reveal');

                observer.observe(item);

            });

        } else {

            animatedItems.forEach((item) => {

                item.classList.add('show');

            });

        }


        // FITUR PENCARIAN LOWONGAN

        const searchForm = document.getElementById('searchForm');

        const keywordInput = document.getElementById('keyword');

        const lokasiInput = document.getElementById('lokasi');

        const jobCards = document.querySelectorAll('.job-card');

        const noResults = document.getElementById('noResults');

        const searchStatus = document.getElementById('searchStatus');


        searchForm.addEventListener('submit', function(event) {

            event.preventDefault();

            const keyword = keywordInput.value
                .trim()
                .toLocaleLowerCase('id-ID');

            const lokasi = lokasiInput.value
                .trim()
                .toLocaleLowerCase('id-ID');

            let totalFound = 0;

            jobCards.forEach((card) => {

                const title = card.dataset.title
                    .toLocaleLowerCase('id-ID');

                const company = card.dataset.company
                    .toLocaleLowerCase('id-ID');

                const location = card.dataset.location
                    .toLocaleLowerCase('id-ID');

                const keywordMatch =
                    keyword === '' ||
                    title.includes(keyword) ||
                    company.includes(keyword);

                const locationMatch =
                    lokasi === '' ||
                    location.includes(lokasi);

                const matched = keywordMatch && locationMatch;

                card.hidden = !matched;

                if (matched) {

                    totalFound++;

                }

            });

            noResults.classList.toggle('show', totalFound === 0);

            searchStatus.textContent =
                'Ditemukan ' + totalFound +
                ' lowongan pekerjaan.';

            document.getElementById('lowongan').scrollIntoView({
                behavior: reduceMotion ? 'auto' : 'smooth'
            });

        });


        // TOMBOL LIHAT SEMUA LOWONGAN

        document.getElementById('resetSearch')
            .addEventListener('click', function() {

                keywordInput.value = '';

                lokasiInput.value = '';

                jobCards.forEach((card) => {

                    card.hidden = false;

                });

                noResults.classList.remove('show');

                searchStatus.textContent =
                    'Menampilkan seluruh lowongan pekerjaan.';

            });

    </script>

</body>
</html>
