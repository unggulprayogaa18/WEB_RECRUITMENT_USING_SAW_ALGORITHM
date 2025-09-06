<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelamar - Cipta Asa Nawasena</title>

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
            /* Menghilangkan margin bawah default */
        }

        .sidebar-profile {
            text-align: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            margin-bottom: 1rem;
            /* Tambah jarak bawah */
        }

        .sidebar-profile img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 3px solid var(--biru-terang);
            box-shadow: var(--shadow-sm);
            /* Tambahkan shadow */
        }

        .sidebar-profile h5 {
            margin-top: 0.75rem;
            font-weight: 600;
            color: var(--putih);
            margin-bottom: 0.25rem;
        }

        .sidebar-profile p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 0;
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
            /* Modern look */
        }

        #sidebar ul li a:hover {
            color: var(--putih);
            background: var(--biru-terang);
            /* Warna hover yang lebih menarik */
            transform: translateX(5px);
            /* Efek slide */
        }

        #sidebar ul li.active>a {
            color: var(--putih);
            background: var(--biru-terang);
            /* Background active lebih terang */
            border-left-color: var(--peringatan);
            font-weight: 600;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
            /* Shadow pada item aktif */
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
            /* Menyesuaikan header card dengan mode */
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
            /* Hover background untuk dropdown */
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
            /* Hover untuk tabel */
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
            /* Ukuran logo yang lebih proporsional */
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
                <li class="active">
                    <a href="{{ route('pelamar.dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i>Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelamar.cari_lowongan') }}">
                        <i class="bi bi-search"></i>Cari Lowongan
                        <span class="badge bg-warning ms-auto">Baru!</span> </a>
                </li>
                <li>
                    <a href="{{ route('pelamar.lamaran.index') }}">
                        <i class="bi bi-file-earmark-text-fill"></i>Lamaran Saya
                    </a>
                </li>
                <li class="">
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
                                @if($jadwalWawancara->count() > 0)
                                    <span class="notification-dot"></span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="width: 320px;">
                                <li class="px-3 py-2 fw-bold">Notifikasi</li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                @forelse($jadwalWawancara as $wawancara)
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
                        <h1 class="h3 fw-bold">Dashboard</h1>
                        <p class="text-muted">Selamat datang kembali, {{ $pelamar->nama_lengkap ?? $user->username }}!
                        </p>
                    </div>

                    <div class="dashboard-banner mb-4 animated-card">
                        <div class="content">
                            <h2 class="fw-bold">Temukan Karir Impian Anda</h2>
                            <p class="lead">Kami memiliki banyak lowongan menarik yang menanti Anda. Jangan lewatkan
                                kesempatan emas ini.</p>
                            <a href="#" class="btn btn-warning fw-bold px-4 py-2">Cari Lowongan Sekarang <i
                                    class="bi bi-arrow-right-short"></i></a>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6 col-lg-3 animated-card">
                            <div class="card h-100 border-start border-light border-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-subtitle text-muted text-uppercase">Lamaran Terkirim</h6>
                                            <span class="h2 fw-bold">{{ $lamaranStats->total }}</span>
                                        </div><i class="bi bi-send-check-fill fs-1 text-primary opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 animated-card">
                            <div class="card h-100 border-start border-light border-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-subtitle text-muted text-uppercase">Diproses</h6><span
                                                class="h2 fw-bold">{{ $lamaranStats->diproses }}</span>
                                        </div><i class="bi bi-hourglass-split fs-1 text-warning opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 animated-card">
                            <div class="card h-100 border-start border-light border-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-subtitle text-muted text-uppercase">Wawancara</h6><span
                                                class="h2 fw-bold">{{ $lamaranStats->wawancara }}</span>
                                        </div><i class="bi bi-calendar2-check-fill fs-1 text-success opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 animated-card">
                            <div class="card h-100 border-start border-light border-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-subtitle text-muted text-uppercase">Ditolak</h6><span
                                                class="h2 fw-bold">{{ $lamaranStats->ditolak }}</span>
                                        </div><i class="bi bi-x-circle-fill fs-1 text-danger opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-2">
                        <div class="col-lg-8 animated-card" style="animation-delay: 0.5s;">
                            <div class="card h-100">
                                <div class="card-header py-3">
                                    <h5 class="card-title mb-0 fw-bold">Aktivitas Lamaran Terbaru</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-borderless mb-0">
                                            <tbody>
                                                @forelse($aktivitasTerbaru as $lamaran)
                                                    <tr>
                                                        <td class="p-3">
                                                            <div class="fw-bold text-dark">
                                                                {{ $lamaran->lowongan->nama_posisi ?? 'Posisi Dihapus' }}
                                                            </div>
                                                            <small
                                                                class="text-muted">{{ $lamaran->lowongan->hr->nama_hr ?? 'Perusahaan' }}
                                                                | {{ $lamaran->tanggal_lamaran->diffForHumans() }}</small>
                                                        </td>
                                                        <td class="text-end p-3">
                                                            @php
                                                                $statusClass = match ($lamaran->status_lamaran) {
                                                                    'Diproses' => 'bg-warning-subtle text-warning-emphasis',
                                                                    'Wawancara' => 'bg-info-subtle text-info-emphasis',
                                                                    'Diterima' => 'bg-success-subtle text-success-emphasis',
                                                                    'Ditolak' => 'bg-danger-subtle text-danger-emphasis',
                                                                    default => 'bg-secondary-subtle text-secondary-emphasis',
                                                                };
                                                            @endphp
                                                            <span
                                                                class="badge {{ $statusClass }} rounded-pill px-2 py-1">{{ $lamaran->status_lamaran }}</span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2" class="text-center p-5 text-muted">Belum ada
                                                            aktivitas lamaran.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 animated-card" style="animation-delay: 0.6s;">
                            <div class="card h-100">
                                <div class="card-header py-3">
                                    <h5 class="card-title mb-0 fw-bold">Jadwal Mendatang</h5>
                                </div>
                                <div class="card-body">
                                    @forelse($jadwalWawancara as $wawancara)
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-primary-subtle text-primary-emphasis p-2 rounded-3 me-3"><i
                                                    class="bi bi-calendar-event fs-4"></i></div>
                                            <div>
                                                <div class="fw-bold">{{ $wawancara->lamaran->lowongan->nama_posisi }}</div>
                                                <small
                                                    class="text-muted">{{ \Carbon\Carbon::parse($wawancara->tanggal_wawancara)->isoFormat('dddd, D MMMM Y - HH:mm') }}
                                                    WIB</small>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center p-4 text-muted">
                                            <i class="bi bi-calendar-x fs-2"></i>
                                            <p class="mt-2">Tidak ada jadwal wawancara.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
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
        });
    </script>
</body>

</html>