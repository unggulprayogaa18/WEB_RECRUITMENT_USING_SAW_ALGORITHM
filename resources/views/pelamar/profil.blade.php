<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Cipta Asa Nawasena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --biru-utama: #0A2B7A;
            --biru-gelap: #082261;
            --biru-terang: #0d3a9e;
            --putih: #FFFFFF;
            --latar-abu: #f8f9fa;
            --teks-utama: #212529;
            --teks-sekunder: #6c757d;
            --border-color: #e9ecef;
            --sukses: #198754;
            --peringatan: #ffc107;
            --info: #0dcaf0;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --bg-body: var(--latar-abu);
            --color-text: var(--teks-utama);
            --bg-card: var(--putih);
            --bg-navbar: var(--putih);
            --border-card: var(--border-color);
            --shadow-card: var(--shadow-sm);
            --text-muted: var(--teks-sekunder);
            --bg-dropdown: var(--putih);
            --border-dropdown: rgba(0, 0, 0, 0.15);
        }

        body.dark-mode {
            --bg-body: #212529;
            --color-text: #e2e6ea;
            --bg-card: #2c3034;
            --bg-navbar: #2c3034;
            --border-card: #3a3f44;
            --shadow-card: 0 4px 8px rgba(0, 0, 0, 0.3);
            --text-muted: #adb5bd;
            --bg-dropdown: #2c3034;
            --border-dropdown: rgba(255, 255, 255, 0.15);
            --biru-utama: #0A2B7A;
            --biru-gelap: #082261;
            --biru-terang: #0d3a9e;
            --putih: #FFFFFF;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--color-text);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        #sidebar {
            min-width: 280px;
            max-width: 280px;
            background: linear-gradient(180deg, var(--biru-utama) 0%, var(--biru-gelap) 100%);
            color: var(--putih);
            transition: all 0.3s ease-in-out;
            position: fixed;
            height: 100vh;
            z-index: 999;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        #sidebar.active {
            margin-left: -280px;
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-profile {
            text-align: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            margin-bottom: 1rem;
        }

        .sidebar-profile img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 3px solid var(--biru-terang);
            box-shadow: var(--shadow-sm);
        }

        #sidebar ul.components {
            padding: 1rem 0;
            flex-grow: 1;
        }

        .sidebar-heading {
            padding: 0.5rem 1.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 0.5px;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }

        #sidebar ul li a {
            padding: 0.9rem 1.5rem;
            font-size: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.2s ease-in-out;
            border-left: 4px solid transparent;
            text-decoration: none;
            margin: 0.25rem 0;
            border-radius: 0 25px 25px 0;
        }

        #sidebar ul li a:hover {
            color: var(--putih);
            background: var(--biru-terang);
            transform: translateX(5px);
        }

        #sidebar ul li.active>a {
            color: var(--putih);
            background: var(--biru-terang);
            border-left-color: var(--peringatan);
            font-weight: 600;
        }

        #sidebar ul li a i {
            font-size: 1.2rem;
            min-width: 30px;
            text-align: center;
            margin-right: 0.75rem;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        #content {
            width: calc(100% - 280px);
            min-height: 100vh;
            transition: all 0.3s ease-in-out;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
        }

        #content.active {
            width: 100%;
            margin-left: 0;
        }

        .top-navbar {
            padding: 1rem 2rem;
            background: var(--bg-navbar);
            box-shadow: var(--shadow-sm);
            z-index: 998;
            border-bottom: 1px solid var(--border-color);
        }

        .main-content-area {
            padding: 2rem;
            flex-grow: 1;
            animation: fadeIn 0.5s ease-out;
        }

        .card {
            border: 1px solid var(--border-card);
            border-radius: 0.75rem;
            box-shadow: var(--shadow-card);
            background-color: var(--bg-card);
            color: var(--color-text);
        }

        .profile-picture-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 4px solid var(--border-card);
        }

        .dropdown-toggle::after {
            display: none;
        }

        .notification-bell {
            position: relative;
        }

        .notification-dot {
            height: 8px;
            width: 8px;
            background-color: red;
            border-radius: 50%;
            display: inline-block;
            position: absolute;
            top: 0;
            right: 0;
            border: 1px solid var(--putih);
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header">
                <img src="{{ asset('images/bg2.png') }}" width="210px" alt="Logo perusahaan" class="sidebar-logo">
            </div>

            <div class="sidebar-profile rounded-4 mx-3">
                <img src="{{ $pelamar->foto ? asset('storage/' . $pelamar->foto) : 'https://placehold.co/80x80/FFFFFF/0A2B7A?text=' . strtoupper(substr($user->username, 0, 1)) }}"
                    alt="Foto Profil" class="rounded-circle mb-2">
                <h5 class="mb-0">{{ $pelamar->nama_lengkap ?? $user->username }}</h5>
                <p class="small">{{ Str::ucfirst($user->role) }}</p>
            </div>

            <ul class="list-unstyled components">
                <li class="sidebar-heading">Menu Utama</li>
                <li><a href="{{ route('pelamar.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li><a href="{{ route('pelamar.cari_lowongan') }}"><i class="bi bi-search"></i>Cari Lowongan</a></li>
                <li><a href="{{ route('pelamar.lamaran.index') }}"><i class="bi bi-file-earmark-text-fill"></i>Lamaran
                        Saya</a></li>
                <li>
                    <a href="{{ route('pelamar.wawancara.index') }}">
                        <i class="bi bi-calendar-check-fill"></i>Wawancara Saya
                    </a>
                </li>
                <li class="sidebar-heading">Akun</li>
                <li class="active"><a href="{{ route('pelamar.profil.index') }}"><i
                            class="bi bi-person-circle"></i>Profil Saya</a></li>
                <li><a href="{{ route('pelamar.dokumen.index') }}"><i class="bi bi-folder-fill"></i>Dokumen</a></li>
            </ul>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100"><i
                            class="bi bi-box-arrow-left me-2"></i>Logout</button>
                </form>
            </div>
        </nav>

        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light top-navbar">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-light me-3"><i
                            class="bi bi-list"></i></button>
                    <div class="d-flex align-items-center ms-auto">
                        <div class="dropdown">
                            <a href="#" class="text-secondary text-decoration-none me-3 notification-bell"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-bell-fill fs-5"></i>
                                @if(isset($jadwalWawancara) && $jadwalWawancara->count() > 0)
                                    <span class="notification-dot"></span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="width: 320px;">
                                <li class="px-3 py-2 fw-bold">Notifikasi</li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                @forelse(isset($jadwalWawancara) ? $jadwalWawancara : [] as $wawancara)
                                    <li><a class="dropdown-item d-flex align-items-start" href="#">
                                            <i class="bi bi-calendar-check-fill text-success me-3"></i>
                                            <div>
                                                <small class="d-block fw-bold">Wawancara Dijadwalkan</small>
                                                <small
                                                    class="d-block">{{ $wawancara->lamaran->lowongan->nama_posisi }}</small>
                                                <span
                                                    class="small text-muted">{{ \Carbon\Carbon::parse($wawancara->tanggal_wawancara)->diffForHumans() }}</span>
                                            </div>
                                        </a></li>
                                @empty
                                    <li class="px-3 text-center text-muted small">Tidak ada notifikasi baru.</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                                id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ $pelamar->foto ? asset('storage/' . $pelamar->foto) : 'https://placehold.co/40x40/0A2B7A/FFFFFF?text=' . strtoupper(substr($user->username, 0, 1)) }}"
                                    alt="" class="rounded-circle me-2"
                                    style="width: 40px; height: 40px; object-fit: cover;">
                                <div class="d-none d-sm-block">
                                    <div class="fw-bold">{{ $pelamar->nama_lengkap ?? $user->username }}</div>
                                    <small class="text-muted">{{ Str::ucfirst($user->role) }}</small>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="dropdownUser">
                                <li><a class="dropdown-item" href="{{ route('pelamar.profil.index') }}"><i
                                                class="bi bi-person-fill me-2"></i>Profil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i
                                                class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="mb-4">
                        <h1 class="h3 fw-bold">Profil Saya</h1>
                        <p class="text-muted">Perbarui informasi pribadi dan data pendukung Anda di sini.</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body p-4">
                            <form action="{{ route('pelamar.profil.update') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <img id="fotoPreview"
                                            src="{{ $pelamar->foto ? asset('storage/' . $pelamar->foto) : 'https://placehold.co/150x150/0A2B7A/FFFFFF?text=' . strtoupper(substr($user->username, 0, 1)) }}"
                                            alt="Foto Profil" class="rounded-circle profile-picture-preview mb-3">
                                        <input type="file" class="form-control" id="foto" name="foto">
                                        <small class="form-text text-muted">Opsional. Ukuran maks 2MB.</small>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="row">
                                            {{-- Informasi Akun --}}
                                            <h5 class="fw-bold mb-3">Informasi Akun</h5>
                                            <div class="col-md-6 mb-3">
                                                <label for="username" class="form-label">Username</label>
                                                <input type="text" class="form-control" id="username" value="{{ $user->username }}" disabled>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" value="{{ $user->email }}" disabled>
                                            </div>

                                            <hr class="my-3">
                                            <h5 class="fw-bold mb-3">Informasi Pribadi</h5>

                                            <div class="col-md-6 mb-3">
                                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                                <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                                    id="nama_lengkap" name="nama_lengkap"
                                                    value="{{ old('nama_lengkap', $pelamar->nama_lengkap) }}" required>
                                                @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="nik" class="form-label">NIK (Nomor Induk Kependudukan)</label>
                                                <input type="text" class="form-control @error('nik') is-invalid @enderror"
                                                    id="nik" name="nik"
                                                    value="{{ old('nik', $pelamar->nik) }}" maxlength="16" pattern="\d{16}" placeholder="16 digit NIK">
                                                @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir"
                                                    value="{{ old('tanggal_lahir', $pelamar->tanggal_lahir?->format('Y-m-d')) }}" required>
                                                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                                <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                                    id="tempat_lahir" name="tempat_lahir"
                                                    value="{{ old('tempat_lahir', $pelamar->tempat_lahir) }}">
                                                @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin">
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value="Laki-laki" {{ old('jenis_kelamin', $pelamar->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                    <option value="Perempuan" {{ old('jenis_kelamin', $pelamar->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                </select>
                                                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="agama" class="form-label">Agama</label>
                                                <select class="form-select @error('agama') is-invalid @enderror" id="agama" name="agama" required>
                                                    <option value="" disabled {{ old('agama', $pelamar->agama) ? '' : 'selected' }}>Pilih Agama</option>
                                                    <option value="Islam" {{ old('agama', $pelamar->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                                    <option value="Kristen" {{ old('agama', $pelamar->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                                    <option value="Katolik" {{ old('agama', $pelamar->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                                    <option value="Hindu" {{ old('agama', $pelamar->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                                    <option value="Buddha" {{ old('agama', $pelamar->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                                    <option value="Konghucu" {{ old('agama', $pelamar->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                                </select>
                                                @error('agama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="nomor_tlp" class="form-label">Nomor Telepon</label>
                                                <input type="text" class="form-control @error('nomor_tlp') is-invalid @enderror" id="nomor_tlp" name="nomor_tlp"
                                                    value="{{ old('nomor_tlp', $pelamar->nomor_tlp) }}" required>
                                                @error('nomor_tlp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="kota_domisili" class="form-label">Kota Domisili</label>
                                                <input type="text" class="form-control @error('kota_domisili') is-invalid @enderror"
                                                    id="kota_domisili" name="kota_domisili"
                                                    value="{{ old('kota_domisili', $pelamar->kota_domisili) }}" placeholder="Contoh: Jakarta">
                                                @error('kota_domisili')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3"
                                                    required>{{ old('alamat', $pelamar->alamat) }}</textarea>
                                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <hr class="my-3">
                                            <h5 class="fw-bold mb-3">Data Profesional & Preferensi</h5>

                                            <div class="col-md-6 mb-3">
                                                <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir (Teks Bebas)</label>
                                                <select class="form-select @error('pendidikan_terakhir') is-invalid @enderror" id="pendidikan_terakhir"
                                                    name="pendidikan_terakhir" required>
                                                    <option value="" disabled {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) ? '' : 'selected' }}>Pilih Pendidikan</option>
                                                    <option value="SMA/SMK" {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                                                    <option value="D3" {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) == 'D3' ? 'selected' : '' }}>D3</option>
                                                    <option value="S1" {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) == 'S1' ? 'selected' : '' }}>S1</option>
                                                    <option value="S2" {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) == 'S2' ? 'selected' : '' }}>S2</option>
                                                    <option value="S3" {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) == 'S3' ? 'selected' : '' }}>S3</option>
                                                </select>
                                                @error('pendidikan_terakhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="pendidikan_tingkat" class="form-label">Pendidikan Tingkat (Terstruktur)</label>
                                                <select class="form-select @error('pendidikan_tingkat') is-invalid @enderror" id="pendidikan_tingkat" name="pendidikan_tingkat">
                                                    <option value="">Pilih Tingkat Pendidikan</option>
                                                    <option value="SMA" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'SMA' ? 'selected' : '' }}>SMA / SMK</option>
                                                    <option value="D1" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'D1' ? 'selected' : '' }}>D1</option>
                                                    <option value="D2" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'D2' ? 'selected' : '' }}>D2</option>
                                                    <option value="D3" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'D3' ? 'selected' : '' }}>D3</option>
                                                    <option value="D4" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'D4' ? 'selected' : '' }}>D4</option>
                                                    <option value="S1" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'S1' ? 'selected' : '' }}>S1</option>
                                                    <option value="S2" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'S2' ? 'selected' : '' }}>S2</option>
                                                    <option value="S3" {{ old('pendidikan_tingkat', $pelamar->pendidikan_tingkat) == 'S3' ? 'selected' : '' }}>S3</option>
                                                </select>
                                                @error('pendidikan_tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="jurusan" class="form-label">Jurusan/Bidang Studi</label>
                                                <input type="text" class="form-control @error('jurusan') is-invalid @enderror"
                                                    id="jurusan" name="jurusan"
                                                    value="{{ old('jurusan', $pelamar->jurusan) }}" placeholder="Contoh: Teknik Informatika">
                                                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="tahun_pengalaman" class="form-label">Tahun Pengalaman Kerja</label>
                                                <input type="number" class="form-control @error('tahun_pengalaman') is-invalid @enderror"
                                                    id="tahun_pengalaman" name="tahun_pengalaman" min="0"
                                                    value="{{ old('tahun_pengalaman', $pelamar->tahun_pengalaman) }}">
                                                @error('tahun_pengalaman')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="col-12 mb-3">
                                                <label for="keahlian" class="form-label">Daftar Keahlian (Pisahkan dengan koma)</label>
                                                <input type="text" class="form-control @error('keahlian') is-invalid @enderror"
                                                    id="keahlian" name="keahlian"
                                                    value="{{ old('keahlian', is_array($pelamar->keahlian) ? implode(', ', $pelamar->keahlian) : '') }}"
                                                    placeholder="Contoh: PHP, Laravel, MySQL, Design Grafis">
                                                <small class="form-text text-muted">Pisahkan setiap keahlian dengan koma.</small>
                                                @error('keahlian')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="gaji_diharapkan" class="form-label">Gaji yang Diharapkan (Rp)</label>
                                                <input type="number" class="form-control @error('gaji_diharapkan') is-invalid @enderror"
                                                    id="gaji_diharapkan" name="gaji_diharapkan" min="0" step="1000"
                                                    value="{{ old('gaji_diharapkan', $pelamar->gaji_diharapkan) }}">
                                                @error('gaji_diharapkan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
            <footer class="p-3 mt-auto text-center small border-top">
                &copy; {{ date('Y') }} Cipta Asa Nawasena. All Rights Reserved.
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Skrip untuk preview gambar
            const fotoInput = document.getElementById('foto');
            if (fotoInput) {
                fotoInput.addEventListener('change', function (event) {
                    const [file] = event.target.files;
                    if (file) {
                        document.getElementById('fotoPreview').src = URL.createObjectURL(file);
                    }
                });
            }

            // Skrip untuk sidebar collapse
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            if (sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                    content.classList.toggle('active');
                });
            }
        });
    </script>
</body>

</html>