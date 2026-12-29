
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $isEdit ? 'Edit' : 'Tambah' }} Lowongan - KerjaKita</title>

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

        nav {
            background: #0c1930;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #60a5fa;
        }

        .logo span {
            color: white;
        }

        nav a {
            color: white;
            font-size: 12px;
            text-decoration: none;
        }

        .container {
            max-width: 1050px;
            margin: auto;
            padding: 35px 20px 65px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 25px #00000006;
            animation: fadeUp .6s ease both;
        }

        .form-heading {
            font-size: 17px;
            font-weight: 800;
            padding-bottom: 17px;
            margin-bottom: 23px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            min-width: 0;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #334155;
        }

        .required {
            color: #ef4444;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            outline: none;
            font-size: 13px;
            background: #fff;
            color: #1e293b;
            transition: .3s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #2563eb12;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.7;
        }

        .hint {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 7px;
            line-height: 1.5;
        }

        .field-error {
            color: #dc2626;
            font-size: 11px;
            display: block;
            margin-top: 6px;
        }

        .alert {
            padding: 15px;
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 12px;
            line-height: 1.7;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 11px;
            margin-top: 28px;
            padding-top: 23px;
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-3px);
            box-shadow: 0 8px 18px #2563eb30;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #475569;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #0c1930;
            color: #94a3b8;
            font-size: 11px;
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

        @media(max-width: 650px) {
            nav {
                padding: 18px 5%;
            }

            .container {
                padding: 25px 13px 45px;
            }

            .form-card {
                padding: 22px 17px;
            }

            .heading h1 {
                font-size: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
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

    <nav>

        <div class="logo">
            Kerja<span>Kita.</span>
        </div>

        <a href="{{ route('admin.lowongan.index') }}">
            ← Kembali ke Daftar Lowongan
        </a>

    </nav>


    <main class="container">

        <div class="heading">

            <h1>
                {{ $isEdit ? 'Edit Lowongan Kerja' : 'Tambah Lowongan Baru' }}
            </h1>

            <p>
                {{ $isEdit
                    ? 'Perbarui informasi lowongan pekerjaan.'
                    : 'Lengkapi informasi untuk menerbitkan lowongan pekerjaan baru.'
                }}
            </p>

        </div>


        <section class="form-card">

            <div class="form-heading">
                Informasi Pekerjaan
            </div>


            @if($errors->any())

                <div class="alert">

                    <strong>Periksa kembali formulir kamu:</strong>

                    <ul style="padding-left:18px; margin-top:7px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif


            <form
                action="{{ $isEdit
                    ? route('admin.lowongan.update', $job->id)
                    : route('admin.lowongan.store')
                }}"
                method="POST"
            >

                @csrf

                @if($isEdit)
                    @method('PUT')
                @endif


                <div class="form-grid">


                    <!-- JUDUL PEKERJAAN -->

                    <div class="form-group">

                        <label for="title">
                            Nama Pekerjaan <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $job->title) }}"
                            placeholder="Contoh: Junior Web Developer"
                            maxlength="255"
                            required
                        >

                        @error('title')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- PERUSAHAAN -->

                    <div class="form-group">

                        <label for="company">
                            Nama Perusahaan <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="company"
                            name="company"
                            value="{{ old('company', $job->company) }}"
                            placeholder="Nama perusahaan"
                            maxlength="255"
                            required
                        >

                        @error('company')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- LOKASI -->

                    <div class="form-group">

                        <label for="location">
                            Lokasi <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="location"
                            name="location"
                            value="{{ old('location', $job->location) }}"
                            placeholder="Contoh: Jakarta"
                            required
                        >

                        @error('location')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- KATEGORI -->

                    <div class="form-group">

                        <label for="category">
                            Kategori <span class="required">*</span>
                        </label>

                        <select id="category" name="category" required>

                            <option value="">Pilih Kategori</option>

                            @foreach([
                                'Teknologi',
                                'Administrasi',
                                'Human Resource',
                                'Marketing',
                                'Desain',
                                'Keuangan',
                                'Lainnya'
                            ] as $category)

                                <option
                                    value="{{ $category }}"
                                    @selected(old('category', $job->category) === $category)
                                >
                                    {{ $category }}
                                </option>

                            @endforeach

                        </select>

                        @error('category')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- TIPE PEKERJAAN -->

                    <div class="form-group">

                        <label for="employment_type">
                            Tipe Pekerjaan <span class="required">*</span>
                        </label>

                        <select
                            id="employment_type"
                            name="employment_type"
                            required
                        >

                            <option value="">Pilih Tipe Pekerjaan</option>

                            @foreach([
                                'Full Time',
                                'Part Time',
                                'Internship',
                                'Contract',
                                'Freelance'
                            ] as $type)

                                <option
                                    value="{{ $type }}"
                                    @selected(old('employment_type', $job->employment_type) === $type)
                                >
                                    {{ $type }}
                                </option>

                            @endforeach

                        </select>

                        @error('employment_type')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- PENGALAMAN -->

                    <div class="form-group">

                        <label for="experience_level">
                            Tingkat Pengalaman <span class="required">*</span>
                        </label>

                        <select
                            id="experience_level"
                            name="experience_level"
                            required
                        >

                            <option value="">Pilih Pengalaman</option>

                            @foreach([
                                'Fresh Graduate',
                                'Entry Level',
                                '1-3 Tahun',
                                '3-5 Tahun',
                                'Senior'
                            ] as $level)

                                <option
                                    value="{{ $level }}"
                                    @selected(old('experience_level', $job->experience_level) === $level)
                                >
                                    {{ $level }}
                                </option>

                            @endforeach

                        </select>

                        @error('experience_level')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- GAJI MINIMUM -->

                    <div class="form-group">

                        <label for="salary_min">
                            Gaji Minimum (Rupiah)
                        </label>

                        <input
                            type="number"
                            id="salary_min"
                            name="salary_min"
                            value="{{ old('salary_min', $job->salary_min) }}"
                            min="0"
                            placeholder="Contoh: 4000000"
                        >

                        @error('salary_min')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                        <p class="hint">
                            Kosongkan jika gaji tidak dicantumkan.
                        </p>

                    </div>


                    <!-- GAJI MAKSIMUM -->

                    <div class="form-group">

                        <label for="salary_max">
                            Gaji Maksimum (Rupiah)
                        </label>

                        <input
                            type="number"
                            id="salary_max"
                            name="salary_max"
                            value="{{ old('salary_max', $job->salary_max) }}"
                            min="0"
                            placeholder="Contoh: 6000000"
                        >

                        @error('salary_max')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- DEADLINE -->

                    <div class="form-group">

                        <label for="deadline">
                            Batas Akhir Lamaran
                        </label>

                        <input
                            type="date"
                            id="deadline"
                            name="deadline"
                            value="{{ old('deadline', $job->deadline) }}"
                        >

                        @error('deadline')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label for="status">
                            Status Lowongan <span class="required">*</span>
                        </label>

                        <select id="status" name="status" required>

                            <option
                                value="active"
                                @selected(old('status', $job->status ?? 'active') === 'active')
                            >
                                Aktif
                            </option>

                            <option
                                value="inactive"
                                @selected(old('status', $job->status ?? 'active') === 'inactive')
                            >
                                Nonaktif
                            </option>

                        </select>

                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- DESKRIPSI -->

                    <div class="form-group full">

                        <label for="description">
                            Deskripsi Pekerjaan <span class="required">*</span>
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Jelaskan tanggung jawab pekerjaan..."
                            required
                        >{{ old('description', $job->description) }}</textarea>

                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- PERSYARATAN -->

                    <div class="form-group full">

                        <label for="requirements">
                            Persyaratan Pekerjaan
                        </label>

                        <textarea
                            id="requirements"
                            name="requirements"
                            placeholder="Tuliskan kualifikasi dan persyaratan kandidat..."
                        >{{ old('requirements', $job->requirements) }}</textarea>

                        @error('requirements')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>


                </div>


                <!-- TOMBOL -->

                <div class="form-actions">

                    <a
                        href="{{ route('admin.lowongan.index') }}"
                        class="btn btn-secondary"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">

                        {{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Lowongan' }}

                    </button>

                </div>

            </form>

        </section>

    </main>


    <footer>
        © 2026 KerjaKita - Recruitment Management System
    </footer>

</body>
</html>
