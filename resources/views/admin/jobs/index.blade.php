
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Lowongan - KerjaKita</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .topbar {
            background: #0c1930;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #60a5fa;
        }

        .logo span {
            color: white;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .container {
            max-width: 1300px;
            margin: auto;
            padding: 35px 25px 60px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .heading h1 {
            font-size: 26px;
        }

        .heading p {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px #2563eb30;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 14px 17px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px #00000005;
            animation: fadeUp .6s ease both;
        }

        .table-header {
            padding: 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-header h2 {
            font-size: 17px;
        }

        .table-header p {
            color: #94a3b8;
            font-size: 11px;
            margin-top: 6px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 16px;
            font-size: 10px;
            color: #64748b;
            background: #f8fafc;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 11px;
            color: #475569;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        .job-title {
            color: #1e293b;
            font-weight: 700;
            font-size: 12px;
        }

        .company {
            margin-top: 4px;
            color: #94a3b8;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .active {
            background: #dcfce7;
            color: #15803d;
        }

        .inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .edit-btn,
        .delete-btn {
            border: none;
            padding: 8px 11px;
            font-size: 10px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 700;
        }

        .edit-btn {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
        }

        .pagination {
            padding: 20px;
        }

        .empty {
            padding: 40px;
            text-align: center;
            color: #64748b;
        }

        .bottom-link {
            display: inline-block;
            margin-top: 22px;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width:600px) {
            .topbar {
                padding: 18px 5%;
            }

            .container {
                padding: 25px 13px 45px;
            }

            .heading h1 {
                font-size: 22px;
            }

            .heading .btn {
                width: 100%;
                text-align: center;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <nav class="topbar">

        <div class="logo">
            Kerja<span>Kita.</span>
        </div>

        <a href="{{ route('admin.dashboard') }}">
            ← Kembali ke Dashboard
        </a>

    </nav>


    <main class="container">

        <div class="heading">

            <div>
                <h1>Kelola Lowongan Kerja</h1>
                <p>Atur dan pantau seluruh informasi pekerjaan KerjaKita.</p>
            </div>

            <a href="{{ route('admin.lowongan.create') }}" class="btn">
                + Tambah Lowongan
            </a>

        </div>


        @if(session('success'))
            <div class="success">
                ✓ {{ session('success') }}
            </div>
        @endif


        <section class="table-card">

            <div class="table-header">
                <h2>Daftar Lowongan</h2>
                <p>Total {{ $jobs->total() }} data lowongan pekerjaan.</p>
            </div>


            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>POSISI & PERUSAHAAN</th>
                            <th>LOKASI</th>
                            <th>KATEGORI</th>
                            <th>GAJI</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jobs as $job)

                            <tr>

                                <td>
                                    {{ $jobs->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="job-title">
                                        {{ $job->title }}
                                    </div>

                                    <div class="company">
                                        {{ $job->company }}
                                    </div>
                                </td>

                                <td>{{ $job->location }}</td>

                                <td>{{ $job->category }}</td>

                                <td>
                                    @if($job->salary_min !== null && $job->salary_max !== null)
                                        Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                                        -
                                        Rp{{ number_format($job->salary_max, 0, ',', '.') }}
                                    @elseif($job->salary_min !== null)
                                        Mulai Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                                    @else
                                        Tidak dicantumkan
                                    @endif
                                </td>

                                <td>
                                    @if($job->status === 'active')
                                        <span class="status active">Aktif</span>
                                    @else
                                        <span class="status inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route('admin.lowongan.edit', $job->id) }}"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.lowongan.destroy', $job->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">
                                    <div class="empty">
                                        <h3>Belum Ada Lowongan</h3>
                                        <p>Silakan tambahkan lowongan pekerjaan baru.</p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="pagination">
                {{ $jobs->links() }}
            </div>

        </section>


        <a href="{{ route('admin.dashboard') }}" class="bottom-link">
            ← Kembali ke Dashboard Admin
        </a>

    </main>

</body>
</html>
