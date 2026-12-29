
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KerjaKita - Temukan Karier Impianmu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
        }

        nav {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #00000010;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            color: #2563eb;
            font-size: 26px;
            font-weight: bold;
        }

        nav a {
            text-decoration: none;
            color: #334155;
            margin-left: 24px;
            font-weight: 600;
        }

        nav a:hover {
            color: #2563eb;
        }

        .hero {
            background: #2563eb;
            color: white;
            padding: 90px 8%;
            text-align: center;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 30px;
            color: #dbeafe;
        }

        .hero-btn {
            display: inline-block;
            background: white;
            color: #2563eb;
            padding: 13px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 60px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-title h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #64748b;
        }

        .jobs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }

        .job-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #0000000d;
            transition: 0.2s;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px #00000012;
        }

        .job-card h3 {
            color: #2563eb;
            margin-bottom: 15px;
        }

        .job-card p {
            color: #64748b;
            margin-bottom: 10px;
        }

        .tag {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin: 8px 0;
        }

        .salary {
            color: #16a34a;
            font-weight: bold;
            margin: 12px 0;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            border-radius: 7px;
            text-decoration: none;
            margin-top: 8px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        footer {
            background: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 600px) {
            nav {
                padding: 18px 5%;
            }

            nav a {
                margin-left: 10px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .container {
                padding: 45px 5%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGASI -->
    <nav>
        <div class="logo">KerjaKita</div>

        <div>
            <a href="#beranda">Beranda</a>
            <a href="#lowongan">Lowongan</a>
        </div>
    </nav>

    <!-- HALAMAN BERANDA -->
    <section class="hero" id="beranda">
        <h1>Temukan Pekerjaan Impianmu</h1>

        <p>
            Bangun masa depan kariermu bersama KerjaKita.
            Temukan peluang kerja yang sesuai dengan kemampuanmu.
        </p>

        <a href="#lowongan" class="hero-btn">
            Jelajahi Lowongan
        </a>
    </section>

    <!-- DAFTAR LOWONGAN -->
    <section class="container" id="lowongan">

        <div class="section-title">
            <h2>Daftar Lowongan Kerja</h2>
            <p>Temukan peluang karier terbaik untuk masa depanmu.</p>
        </div>

        <div class="jobs">

            <div class="job-card">
                <h3>Junior Web Developer</h3>
                <p>Tech Company Indonesia</p>
                <p>📍 Jakarta</p>
                <span class="tag">Fresh Graduate</span>
                <div class="salary">Rp4.000.000 - Rp6.000.000</div>
                <a href="#" class="btn">Lihat Detail</a>
            </div>

            <div class="job-card">
                <h3>HR Recruitment Staff</h3>
                <p>Digital Company Indonesia</p>
                <p>📍 Bogor</p>
                <span class="tag">Entry Level</span>
                <div class="salary">Rp4.000.000 - Rp5.000.000</div>
                <a href="#" class="btn">Lihat Detail</a>
            </div>

            <div class="job-card">
                <h3>Junior System Analyst</h3>
                <p>Media Digital Indonesia</p>
                <p>📍 Depok</p>
                <span class="tag">Fresh Graduate</span>
                <div class="salary">Rp4.000.000 - Rp6.000.000</div>
                <a href="#" class="btn">Lihat Detail</a>
            </div>

            <div class="job-card">
                <h3>Digital Marketing Intern</h3>
                <p>Startup Indonesia</p>
                <p>📍 Jakarta</p>
                <span class="tag">Internship</span>
                <div class="salary">Rp2.000.000 - Rp3.000.000</div>
                <a href="#" class="btn">Lihat Detail</a>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        © 2026 KerjaKita - Job Portal & Recruitment Management System
    </footer>

</body>
</html>
