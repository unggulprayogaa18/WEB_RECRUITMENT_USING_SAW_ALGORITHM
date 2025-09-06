<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Cipta Asa Nawasena</title>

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
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.07);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--latar-abu);
            color: var(--teks-utama);
            overflow-x: hidden; /* Mencegah scroll horizontal */
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        #sidebar {
            min-width: 280px;
            max-width: 280px;
            background: var(--biru-gelap);
            color: var(--putih);
            position: fixed;
            height: 100vh;
            z-index: 999;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease-in-out;
        }

        .sidebar-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            text-align: center;
        }

        .sidebar-header h3 {
            color: var(--putih);
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 0;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }

        .sidebar-profile img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--putih);
        }

        #sidebar ul.components {
            padding: 1rem 0;
            flex-grow: 1;
        }

        #sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.25rem;
            color: rgba(255, 255, 255, 0.7);
            border-radius: 0.5rem;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
            margin-bottom: 0.25rem;
            text-decoration: none;
        }

        #sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--putih);
        }

        #sidebar .nav-link.active {
            background-color: var(--biru-utama);
            color: var(--putih);
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        #sidebar .nav-link i {
            font-size: 1.2rem;
            margin-right: 1rem;
            width: 24px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        #content {
            width: calc(100% - 280px);
            min-height: 100vh;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease-in-out;
        }

        /* -- PENTING: Style untuk Navbar Konten dan Tombol Toggle -- */
        .content-navbar {
            padding: 1rem 2rem;
            background-color: var(--putih);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .sidebar-toggler {
            display: none; /* Sembunyikan di desktop */
            font-size: 1.5rem;
            background: none;
            border: none;
            color: var(--teks-utama);
        }

        .main-content-area {
            padding: 2rem;
            flex-grow: 1;
        }

        .card {
            border: 0;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-sm);
        }

        .kpi-card {
            transition: all 0.3s ease;
        }

        .kpi-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .kpi-card .card-body {
            display: flex;
            align-items: center;
        }

        .kpi-card .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .table-avatar {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
        }

        .dashboard-banner {
            position: relative;
            border-radius: 0.75rem;
            padding: 2.5rem;
            background-image: url('https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=2832&auto=format&fit=crop');
            background-size: cover;
            background-position: center 30%;
            color: var(--putih);
            overflow: hidden;
        }

        .dashboard-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(10, 43, 122, 0.85), rgba(8, 34, 97, 0.95));
            z-index: 1;
        }

        .dashboard-banner .card-body {
            position: relative;
            z-index: 2;
        }

        /* -- PENTING: Style untuk Mobile & Responsif -- */
        @media (max-width: 992px) {
            #sidebar {
                margin-left: -280px; /* Sembunyikan sidebar ke kiri */
            }
            #sidebar.active {
                margin-left: 0; /* Tampilkan sidebar saat class 'active' ditambahkan */
            }
            #content {
                width: 100%;
                margin-left: 0;
            }
            .sidebar-toggler {
                display: block; /* Tampilkan tombol hamburger di mobile */
            }
            .main-content-area {
                padding: 1.5rem; /* Kurangi padding di mobile */
            }
            .dashboard-banner .card-body {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header p-4 text-center">
                <h3 class="fw-bold">Admin Panel</h3>
            </div>
            <div class="sidebar-profile p-3 mx-3 bg-white bg-opacity-10 rounded-3 mb-4">
                 {{-- Ganti dengan data user yang login --}}
                <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text=A"
                    class="rounded-circle me-3" alt="Profil">
                <div>
                    <h5 class="mb-0 fs-6">Admin</h5>
                    <p class="small text-white-50 mb-0">Administrator</p>
                </div>
            </div>
            <ul class="list-unstyled components px-3">
               <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li class="active"><a href="{{ route('admin.hrds.index') }}" class="nav-link"><i class="bi bi-person-fill"></i>Kelola HRD</a></li>
                {{-- Tambahkan menu admin lainnya di sini jika ada --}}
            </ul>
            <div class="sidebar-footer p-3 mt-auto">
               <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
                </form>
            </div>
        </nav>

        <div id="content">
            <nav class="content-navbar">
                <button type="button" id="sidebarCollapse" class="sidebar-toggler">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="h4 fw-bold ms-3 mb-0 d-none d-md-block">Dashboard</h1>
            </nav>

            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="mb-4">
                         {{-- Ganti dengan data user yang login --}}
                        <h1 class="h3 fw-bold">Selamat Datang, Admin!</h1>
                        <p class="text-muted">Ini adalah ringkasan aktivitas di sistem Anda.</p>
                    </div>

                    <div class="card dashboard-banner mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-md-12">
                                    <h2 class="fw-bold">Administrator Panel</h2>
                                    <p class="lead mb-4">Kelola pengguna, lowongan, dan data sistem dengan mudah.</p>
                                    <a href="#" class="btn btn-warning fw-bold px-4 py-2">Kelola HRD <i class="bi bi-arrow-right-short"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Contoh Data Statistik --}}
                    @php
                        $stats = [
                            'total_users' => 150,
                            'total_hrd' => 25,
                            'total_lowongan_aktif' => 42,
                            'total_lamaran' => 312,
                        ];
                    @endphp

                    <div class="row g-4 mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card kpi-card bg-primary text-white">
                                <div class="card-body">
                                    <div class="icon-circle bg-white bg-opacity-25 me-3"><i class="bi bi-people-fill"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Total Pengguna</h6>
                                        <h2 class="fw-bold">{{ $stats['total_users'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card kpi-card bg-info text-white">
                                <div class="card-body">
                                    <div class="icon-circle bg-white bg-opacity-25 me-3"><i class="bi bi-building"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Total HRD Aktif</h6>
                                        <h2 class="fw-bold">{{ $stats['total_hrd'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card kpi-card bg-success text-white">
                                <div class="card-body">
                                    <div class="icon-circle bg-white bg-opacity-25 me-3"><i class="bi bi-briefcase-fill"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Lowongan Aktif</h6>
                                        <h2 class="fw-bold">{{ $stats['total_lowongan_aktif'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card kpi-card bg-warning text-dark">
                                <div class="card-body">
                                    <div class="icon-circle bg-dark bg-opacity-10 me-3"><i class="bi bi-file-earmark-text-fill"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Total Lamaran</h6>
                                        <h2 class="fw-bold">{{ $stats['total_lamaran'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel data (jika ada) akan tetap responsif karena menggunakan .table-responsive dari Bootstrap --}}

                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // -- PENTING: Logika untuk toggle sidebar di mobile --
            const sidebar = document.getElementById('sidebar');
            const sidebarCollapse = document.getElementById('sidebarCollapse');

            if (sidebarCollapse && sidebar) {
                sidebarCollapse.addEventListener('click', function () {
                    // Menambah/menghapus class 'active' pada sidebar
                    sidebar.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>