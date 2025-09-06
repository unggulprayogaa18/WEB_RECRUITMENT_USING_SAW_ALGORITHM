<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Lowongan - Cipta Asa Nawasena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        /* Variabel CSS untuk Light dan Dark Mode */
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

            /* Light Mode Defaults */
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

        /* Dark Mode */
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

            /* Sidebar tetap sama atau disesuaikan jika perlu */
            --biru-utama: #0A2B7A;
            --biru-gelap: #082261;
            --biru-terang: #0d3a9e;
            --putih: #FFFFFF;
            /* Tetap putih untuk teks di sidebar */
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

        /* --- Sidebar Styles --- */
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

        .sidebar-header h3 {
            color: var(--putih);
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 0;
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
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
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
            transition: background-color 0.3s ease, border-color 0.3s ease;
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
            transition: all 0.3s ease;
            background-color: var(--bg-card);
            color: var(--color-text);
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .card-header {
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-card);
            color: var(--color-text);
        }

        .dropdown-toggle::after {
            display: none;
        }

        .profile-dropdown img {
            width: 40px;
            height: 40px;
            object-fit: cover;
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

        .animated-card {
            animation: fadeIn 0.5s ease-out forwards;
            opacity: 0;
        }

        .animated-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .animated-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .animated-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .animated-card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .dashboard-banner {
            position: relative;
            border-radius: 0.75rem;
            padding: 3rem;
            background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            color: var(--putih);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .dashboard-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(10, 43, 122, 0.7);
            z-index: 1;
        }

        .dashboard-banner .content {
            position: relative;
            z-index: 2;
        }

        .dropdown-menu {
            background-color: var(--bg-dropdown);
            border-color: var(--border-dropdown);
            box-shadow: var(--shadow-md);
        }

        .dropdown-item {
            color: var(--color-text);
        }

        .dropdown-item:hover {
            background-color: rgba(0, 0, 0, 0.1);
            color: var(--color-text);
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .table {
            color: var(--color-text);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* Toggle Mode */
        .theme-toggle {
            cursor: pointer;
            font-size: 1.5rem;
            color: var(--color-text);
            transition: color 0.3s ease;
        }

        .theme-toggle:hover {
            color: var(--biru-utama);
        }

        .sidebar-logo {
            width: 180px;
            height: auto;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
            }

            #sidebar.active {
                margin-left: 0;
            }

            #content {
                width: 100%;
                margin-left: 0;
            }

            #content.active {
                margin-left: 280px;
            }
        }

        .table>:not(caption)>*>* {
            background-color: transparent;
        }

        /* Style khusus untuk halaman cari lowongan */
        .job-card {
            display: flex;
            align-items: flex-start;
            padding: 1.5rem;
            flex-direction: column;
            text-align: center;
        }

        .job-card-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 1rem;
            border: 1px solid var(--border-card);
            border-radius: 0.75rem;
            padding: 5px;
            background-color: var(--putih);
            box-shadow: var(--shadow-sm);
        }

        .job-card-title {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--biru-utama);
            text-align: center;
            width: 100%;
        }

        .job-card-meta {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 0.75rem;
            text-align: center;
            width: 100%;
        }

        .job-card-description {
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: justify;
        }

        /* Make badge more prominent */
        .job-card .badge {
            font-size: 0.85rem;
            padding: 0.5em 0.8em;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
        }

        /* Custom style for qualifications list in card */
        .job-card-qualifications ul {
            padding-left: 1.2rem;
            margin-bottom: 0;
        }

        .job-card-qualifications li {
            font-size: 0.9rem;
            color: var(--color-text);
            line-height: 1.4;
            margin-bottom: 0.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .job-card-qualifications li i {
            font-size: 0.8rem;
            vertical-align: middle;
            margin-right: 0.5rem;
            color: var(--sukses);
        }

        .job-card-qualifications .text-muted {
            font-size: 0.8rem;
        }

        /* Style for remaining time badge */
        .remaining-time-badge {
            font-size: 0.8rem;
            padding: 0.3em 0.6em;
            border-radius: 0.3rem;
            margin-left: auto;
            /* Push to the right */
            white-space: nowrap;
            /* Prevent wrapping */
            flex-shrink: 0;
            /* Prevent shrinking */
        }

        .remaining-time-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            /* Space between "Berakhir" and badge */
            width: 100%;
            /* Take full width */
            margin-top: 0.5rem;
            /* Add some margin from description */
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .remaining-time-container i {
            margin-right: 0.5rem;
        }


        /* Adjustments for smaller screens */
        @media (min-width: 768px) {
            .job-card {
                flex-direction: row;
                text-align: left;
            }

            .job-card-logo {
                margin-bottom: 0;
                margin-right: 1.5rem;
            }

            .job-card-title,
            .job-card-meta {
                text-align: left;
            }

            .job-card-qualifications {
                text-align: left;
            }

            .remaining-time-container {
                justify-content: flex-start;
                /* Reset to start for larger screens if not needed on right */
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header">
                <img src="{{ asset('images/bg2.png') }}" width="210px" alt="Logo perusahaan" class="sidebar-logo">
            </div>

            <div class="sidebar-profile rounded-4 mx-3"> <img
                    src="{{ $pelamar && $pelamar->foto ? asset('storage/' . $pelamar->foto) : 'https://placehold.co/80x80/FFFFFF/0A2B7A?text=' . strtoupper(substr($user->username, 0, 1)) }}"
                    alt="Foto Profil" class="rounded-circle mb-2">
                <h5 class="mb-0">{{ $pelamar->nama_lengkap ?? $user->username }}</h5>
                <p class="small">{{ Str::ucfirst($user->role) }}</p>
            </div>

            <ul class="list-unstyled components">
                <li class="sidebar-heading">Menu Utama</li>
                <li>
                    <a href="{{ route('pelamar.dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i>Dashboard
                    </a>
                </li>
                <li class="active"> {{-- Tandai sebagai aktif --}}
                    <a href="{{ route('pelamar.cari_lowongan') }}">
                        <i class="bi bi-search"></i>Cari Lowongan
                        <span class="badge bg-warning ms-auto">Baru!</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelamar.lamaran.index') }}">
                        <i class="bi bi-file-earmark-text-fill"></i>Lamaran Saya
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelamar.wawancara.index') }}">
                        <i class="bi bi-calendar-check-fill"></i>Wawancara Saya
                    </a>
                </li>
                <li class="sidebar-heading">Akun</li>
                <li>
                    <a href="{{ route('pelamar.profil.index') }}">
                        <i class="bi bi-person-circle"></i>Profil Saya
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelamar.dokumen.index') }}">
                        <i class="bi bi-folder-fill"></i>Dokumen
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <button id="themeToggleSidebar"
                    class="btn btn-outline-light w-100 mb-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-moon-fill me-2" id="themeIconSidebar"></i> <span id="themeTextSidebar">Mode
                        Gelap</span>
                </button>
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
                        <button id="themeToggleNavbar" class="btn btn-link me-3 theme-toggle">
                            <i class="bi bi-moon-fill" id="themeIconNavbar"></i>
                        </button>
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
                                <img src="{{ $pelamar && $pelamar->foto ? asset('storage/' . $pelamar->foto) : 'https://placehold.co/40x40/0A2B7A/FFFFFF?text=' . strtoupper(substr($user->username, 0, 1)) }}"
                                    alt="" class="rounded-circle me-2 profile-dropdown">
                                <div class="d-none d-sm-block">
                                    <div class="fw-bold">{{ $pelamar->nama_lengkap ?? $user->username }}</div>
                                    <small class="text-muted">{{ Str::ucfirst($user->role) }}</small>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="dropdownUser">
                                <li><a class="dropdown-item" href="{{ route('pelamar.profil.index') }}"><i
                                            class="bi bi-person-fill me-2"></i>Profil</a>
                                </li>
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
                        <h1 class="h3 fw-bold">Cari Lowongan</h1>
                        <p class="text-muted">Temukan berbagai peluang karir yang sesuai dengan minat dan keahlian Anda.
                        </p>
                    </div>

                    <div class="card mb-4 animated-card">
                        <div class="card-body">
                            <form action="{{ route('pelamar.cari_lowongan') }}" method="GET" class="row g-3">
                                <div class="col-md-8">
                                    <input type="text" name="keyword" class="form-control form-control-lg"
                                        placeholder="Cari posisi, perusahaan, atau kata kunci..."
                                        value="{{ $keyword }}">
                                </div>
                                <div class="col-md-4 d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg"><i
                                            class="bi bi-search me-2"></i>Cari</button>
                                </div>
                            </form>

                            {{-- Filter Rekomendasi SAW --}}
                            <div class="d-flex justify-content-center gap-2 mt-4">
                                <a href="{{ route('pelamar.cari_lowongan', array_merge(request()->except('rekomendasi', 'page'), ['rekomendasi' => 'false'])) }}"
                                    class="btn {{ !$showRecommended ? 'btn-primary' : 'btn-outline-primary' }}">
                                    Semua Lowongan
                                </a>
                                <a href="{{ route('pelamar.cari_lowongan', array_merge(request()->except('rekomendasi', 'page'), ['rekomendasi' => 'true'])) }}"
                                    class="btn {{ $showRecommended ? 'btn-primary' : 'btn-outline-primary' }}">
                                    Rekomendasi untuk Saya
                                </a>
                            </div>
                            {{-- End Filter Rekomendasi SAW --}}

                        </div>
                    </div>

                    {{-- Pesan jika profil belum lengkap untuk rekomendasi --}}
                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show animated-card mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('warning') }}
                            <a href="{{ route('pelamar.profil.index') }}" class="alert-link ms-2">Lengkapi profil Anda
                                sekarang.</a>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row g-4">
                        @forelse ($lowongans as $lowongan)
                            <div class="col-md-6 col-lg-4 animated-card">
                                <div class="card h-100">
                                    <a href="{{ route('pelamar.lowongan.show', $lowongan->id_lowongan) }}"
                                        class="text-decoration-none text-reset">
                                        <div class="card-body job-card d-flex flex-column align-items-center">
                                            <div class="mb-3">
                                                @if($lowongan->hr && $lowongan->hr->logo_perusahaan)
                                                    <img src="{{ asset('storage/' . $lowongan->hr->logo_perusahaan) }}"
                                                        alt="Logo Perusahaan" class="rounded-circle job-card-logo">
                                                @else
                                                    <img src="https://placehold.co/80x80/0A2B7A/FFFFFF?text=LOWONGAN"
                                                        alt="Logo Default" class="rounded-circle job-card-logo">
                                                @endif
                                            </div>
                                            <div class="flex-grow-1 w-100 text-center">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <h5 class="job-card-title mb-0">{{ $lowongan->nama_posisi }}</h5>
                                                    @if($showRecommended && isset($recommendedJobs[$lowongan->id_lowongan]))
                                                        <span class="badge bg-success ms-2" data-bs-toggle="tooltip"
                                                            title="Skor Rekomendasi SAW">
                                                            SAW:
                                                            {{ number_format($recommendedJobs[$lowongan->id_lowongan] * 100, 0) }}%
                                                        </span>
                                                    @endif
                                                    @if(isset($lamaranStatus[$lowongan->id_lowongan]))
                                                        @php
                                                            $lamaranTerkait = $lamaranStatus[$lowongan->id_lowongan];
                                                            $statusClass = match ($lamaranTerkait->status_lamaran) {
                                                                'Diproses' => 'bg-warning-subtle text-warning-emphasis',
                                                                'Wawancara' => 'bg-info-subtle text-info-emphasis',
                                                                'Diterima' => 'bg-success-subtle text-success-emphasis',
                                                                'Ditolak' => 'bg-danger-subtle text-danger-emphasis',
                                                                default => 'bg-primary-subtle text-primary-emphasis',
                                                            };
                                                        @endphp
                                                        <span class="badge {{ $statusClass }} rounded-pill px-3 py-2 ms-auto">
                                                            <i class="bi bi-check-circle-fill me-1"></i>
                                                            {{ $lamaranTerkait->status_lamaran }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <p class="job-card-meta">
                                                    <i
                                                        class="bi bi-person-fill me-1"></i>{{ $lowongan->hr->nama_hr ?? 'Perusahaan Tidak Diketahui' }}
                                                    <br>
                                                    <i
                                                        class="bi bi-building me-1"></i>{{ $lowongan->hr->nama_perusahaan ?? 'Perusahaan Tidak Diketahui' }}
                                                </p>
                                                <p class="job-card-description">{{ $lowongan->deskripsi_posisi }}</p>

                                                <div class="job-card-qualifications text-start mt-3 w-100">
                                                    <p class="fw-bold mb-1 small text-muted">Kualifikasi Utama:</p>
                                                    <ul class="list-unstyled mb-0">
                                                        @php
                                                            $qualifications = explode("\n", $lowongan->kualifikasi);
                                                            $displayCount = 3; // Tampilkan 3 kualifikasi pertama
                                                        @endphp
                                                        @foreach (array_slice($qualifications, 0, $displayCount) as $q)
                                                            @if (trim($q) !== '')
                                                                <li><i class="bi bi-check-lg"></i> {{ trim($q) }}</li>
                                                            @endif
                                                        @endforeach
                                                        @if (count($qualifications) > $displayCount)
                                                            <li><small class="text-muted">...dan kualifikasi lainnya.</small>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>

                                                <div class="remaining-time-container mt-3">
                                                    <div>
                                                        <i class="bi bi-calendar-x me-1"></i>Batas Akhir:
                                                        {{ \Carbon\Carbon::parse($lowongan->tanggal_ditutup)->isoFormat('D MMM Y') }}
                                                    </div>
                                                    @php
                                                        $remainingDays = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($lowongan->tanggal_ditutup), false);
                                                        $badgeClass = '';
                                                        $timeText = '';

                                                        if ($remainingDays > 7) {
                                                            $badgeClass = 'bg-success';
                                                            $timeText = $remainingDays . ' hari lagi';
                                                        } elseif ($remainingDays > 0 && $remainingDays <= 7) {
                                                            $badgeClass = 'bg-warning text-dark';
                                                            $timeText = $remainingDays . ' hari lagi';
                                                        } elseif ($remainingDays === 0) {
                                                            $badgeClass = 'bg-danger';
                                                            $timeText = 'Hari ini!';
                                                        } else {
                                                            $badgeClass = 'bg-secondary';
                                                            $timeText = 'Telah Berakhir';
                                                        }
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }} remaining-time-badge">
                                                        {{ $timeText }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="card animated-card">
                                    <div class="card-body text-center p-5">
                                        <i class="bi bi-emoji-frown fs-1 text-muted mb-3"></i>
                                        <p class="lead text-muted">Belum ada lowongan yang tersedia saat ini atau tidak
                                            ditemukan untuk pencarian Anda.</p>
                                        <p class="text-muted">Coba ubah kata kunci pencarian Anda.</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        {{ $lowongans->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </main>

            <footer class="p-3 mt-auto text-center small border-top"
                style="background-color: var(--bg-navbar); color: var(--text-muted);">&copy; {{ date('Y') }} Cipta
                Asa Nawasena. All Rights Reserved.</footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const themeToggleNavbar = document.getElementById('themeToggleNavbar');
            const themeToggleSidebar = document.getElementById('themeToggleSidebar');
            const themeIconNavbar = document.getElementById('themeIconNavbar');
            const themeIconSidebar = document.getElementById('themeIconSidebar');
            const themeTextSidebar = document.getElementById('themeTextSidebar');

            // Function to set theme
            function setTheme(mode) {
                if (mode === 'dark') {
                    document.body.classList.add('dark-mode');
                    themeIconNavbar.classList.remove('bi-sun-fill');
                    themeIconNavbar.classList.add('bi-moon-fill');
                    themeIconSidebar.classList.remove('bi-sun-fill');
                    themeIconSidebar.classList.add('bi-moon-fill');
                    themeTextSidebar.textContent = 'Mode Gelap';
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.body.classList.remove('dark-mode');
                    themeIconNavbar.classList.remove('bi-moon-fill');
                    themeIconNavbar.classList.add('bi-sun-fill');
                    themeIconSidebar.classList.remove('bi-moon-fill');
                    themeIconSidebar.classList.add('bi-sun-fill');
                    themeTextSidebar.textContent = 'Mode Terang';
                    localStorage.setItem('theme', 'light');
                }
            }

            // Check for saved theme preference
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                setTheme(savedTheme);
            } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                // Default to dark mode if user's system prefers it and no theme is saved
                setTheme('dark');
            } else {
                setTheme('light');
            }

            // Toggle Sidebar
            sidebarCollapse.addEventListener('click', function () {
                sidebar.classList.toggle('active');
                content.classList.toggle('active');
            });

            // Toggle Theme from Navbar
            themeToggleNavbar.addEventListener('click', function () {
                if (document.body.classList.contains('dark-mode')) {
                    setTheme('light');
                } else {
                    setTheme('dark');
                }
            });

            // Toggle Theme from Sidebar
            themeToggleSidebar.addEventListener('click', function () {
                if (document.body.classList.contains('dark-mode')) {
                    setTheme('light');
                } else {
                    setTheme('dark');
                }
            });
            // TAMBAHKAN KODE INI UNTUK MENGAKTIFKAN TOOLTIP
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        });
    </script>
</body>

</html>