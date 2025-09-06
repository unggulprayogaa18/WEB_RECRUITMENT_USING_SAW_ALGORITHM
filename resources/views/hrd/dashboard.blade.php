<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard HRD - Cipta Asa Nawasena</title>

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
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.07);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--latar-abu);
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* --- Sidebar Modern --- */
        #sidebar {
            min-width: 280px;
            max-width: 280px;
            background: var(--biru-gelap);
            color: var(--putih);
            transition: all 0.3s ease-in-out;
            position: fixed;
            height: 100vh;
            z-index: 999;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-profile img {
            width: 50px;
            height: 50px;
            object-fit: cover;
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

        /* --- Konten --- */
        #content {
            width: calc(100% - 280px);
            min-height: 100vh;
            transition: all 0.3s ease-in-out;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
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

        /* --- Banner Cantik --- */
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
    </style>
</head>

<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header p-4 text-center">
                <h3 class="fw-bold">HRD Panel</h3>
            </div>
            <div class="sidebar-profile d-flex align-items-center p-3 mx-3 bg-white bg-opacity-10 rounded-3 mb-4">
                <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text={{ strtoupper(substr($user->username, 0, 1)) }}"
                    class="rounded-circle me-3" alt="Profil">
                <div>
                    <h5 class="mb-0 fs-6">{{ $hrd->nama_hr ?? $user->username }}</h5>
                    <p class="small text-white-50 mb-0">{{ Str::ucfirst($user->role) }}</p>
                </div>
            </div>
            <ul class="list-unstyled components px-3">
                <li><a href="{{ route('hrd.dashboard') }}" class="nav-link active"><i
                            class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li><a href="{{ route('hrd.lowongan.index') }}" class="nav-link"><i
                            class="bi bi-file-earmark-plus-fill"></i>Kelola Lowongan</a></li>
                <li><a href="{{ route('hrd.dokumen.index') }}" class="nav-link "><i
                            class="bi bi-patch-check-fill"></i>Validasi Dokumen</a></li>
                <li><a href="{{ route('hrd.datawawancara.index') }}" class="nav-link"><i
                            class="bi bi-calendar2-check-fill"></i>Jadwal Wawancara</a></li>
                <li><a href="{{ route('hrd.laporan.index') }}" class="nav-link "><i
                            class="bi bi-file-earmark-bar-graph-fill"></i>Hasil Rekrutmen</a></li>
            </ul>
            <div class="sidebar-footer p-3 mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100"><i
                            class="bi bi-box-arrow-left me-2"></i>Logout</button>
                </form>
            </div>
        </nav>

        <div id="content">
            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="mb-4">
                        <h1 class="h3 fw-bold">Selamat Datang, {{ $hrd->nama_hr ?? $user->username }}!</h1>
                        <p class="text-muted">Berikut adalah ringkasan aktivitas rekrutmen Anda hari ini.</p>
                    </div>

                    <div class="card dashboard-banner mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h2 class="fw-bold">Kelola Talenta Terbaik</h2>
                                    <p class="lead mb-4">Temukan, rekrut, dan kembangkan talenta terbaik untuk mendorong
                                        kesuksesan perusahaan.</p>
                                    <a href="{{ route('hrd.lowongan.create') }}"
                                        class="btn btn-warning fw-bold px-4 py-2">Buat Lowongan Baru <i
                                            class="bi bi-arrow-right-short"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6 col-xl-3">
                            <div class="card kpi-card bg-primary text-white">
                                <div class="card-body">
                                    <div class="icon-circle bg-white bg-opacity-25 me-3"><i
                                            class="bi bi-briefcase-fill"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Lowongan Aktif</h6>
                                        <h2 class="fw-bold">{{ $stats['lowongan_aktif'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="card kpi-card bg-info text-white">
                                <div class="card-body">
                                    <div class="icon-circle bg-white bg-opacity-25 me-3"><i
                                            class="bi bi-people-fill"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Total Pelamar</h6>
                                        <h2 class="fw-bold">{{ $stats['total_pelamar'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="card kpi-card bg-warning text-dark">
                                <div class="card-body">
                                    <div class="icon-circle bg-dark bg-opacity-10 me-3"><i
                                            class="bi bi-file-earmark-text-fill"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Lamaran Baru</h6>
                                        <h2 class="fw-bold">{{ $stats['lamaran_baru'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="card kpi-card bg-success text-white">
                                <div class="card-body">
                                    <div class="icon-circle bg-white bg-opacity-25 me-3"><i
                                            class="bi bi-calendar-check-fill"></i></div>
                                    <div>
                                        <h6 class="card-subtitle">Wawancara</h6>
                                        <h2 class="fw-bold">{{ $stats['jadwal_wawancara'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-xl-7">
                            <div class="card h-100">
                                <div
                                    class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0 fw-bold">Lamaran Terbaru</h5>
                                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#allLamaransModal">
                                        Lihat Semua
                                    </button>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <tbody>
                                                @forelse ($lamaranTerbaru as $lamaran)
                                                    <tr>
                                                        <td class="p-3">
                                                            <img src="{{ $lamaran->pelamar->foto ? asset('storage/' . $lamaran->pelamar->foto) : 'https://placehold.co/40x40/6c757d/FFFFFF?text=' . strtoupper(substr($lamaran->pelamar->nama_lengkap, 0, 1)) }}"
                                                                alt="Avatar" class="table-avatar">
                                                        </td>
                                                        <td class="align-middle">
                                                            <div class="fw-bold">{{ $lamaran->pelamar->nama_lengkap }}</div>
                                                            <small
                                                                class="text-muted">{{ $lamaran->pelamar->user->email }}</small>
                                                        </td>
                                                        <td class="align-middle">{{ $lamaran->lowongan->nama_posisi }}</td>
                                                        <td class="align-middle text-muted">
                                                            {{ $lamaran->tanggal_lamaran->diffForHumans() }}
                                                        </td>
                                                        <td class="align-middle text-end pe-3"><a href="#"
                                                                class="btn btn-light btn-sm">Detail</a></td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center p-5 text-muted">Belum ada lamaran
                                                            yang masuk.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-5">
                            <div class="card h-100">
                                <div class="card-header bg-white py-3">
                                    <h5 class="card-title mb-0 fw-bold">Pelamar per Lowongan</h5>
                                </div>
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <canvas id="lowonganChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    {{-- Modal Lihat Semua Lamaran Terbaru --}}
    <div class="modal fade" id="allLamaransModal" tabindex="-1" aria-labelledby="allLamaransModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="allLamaransModalLabel">Semua Lamaran Terbaru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="allLamaransTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Foto</th>
                                    <th>Nama Pelamar</th>
                                    <th>Posisi Dilamar</th>
                                    <th>Tanggal Melamar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Data akan dimuat di sini menggunakan AJAX --}}
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3" id="lamaranPagination">
                        {{-- Pagination akan dimuat di sini --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Chart Data
            const ctx = document.getElementById('lowonganChart');
            if (ctx) {
                const chartData = @json($chartData);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'Jumlah Pelamar',
                            data: chartData.data,
                            backgroundColor: 'rgba(10, 43, 122, 0.8)',
                            borderColor: 'rgba(10, 43, 122, 1)',
                            borderWidth: 1,
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            }

            // Modal "Lihat Semua Lamaran Terbaru"
            const allLamaransModal = document.getElementById('allLamaransModal');
            const allLamaransTableBody = document.querySelector('#allLamaransTable tbody');
            const lamaranPagination = document.getElementById('lamaranPagination');

            if (allLamaransModal) {
                allLamaransModal.addEventListener('show.bs.modal', function (event) {
                    loadLamaransData('{{ route('hrd.dashboard.latestLamarans') }}');
                });
            }

            function loadLamaransData(url) {
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        allLamaransTableBody.innerHTML = ''; // Kosongkan tabel
                        let iteration = 1; // Untuk nomor urut

                        if (data.data.length > 0) {
                            data.data.forEach(lamaran => {
                                const row = document.createElement('tr');

                                let statusClass = 'bg-primary';
                                if (['Wawancara', 'Diterima'].includes(lamaran.status_lamaran)) statusClass = 'bg-success';
                                if (lamaran.status_lamaran === 'Ditolak') statusClass = 'bg-danger';

                                // Menggunakan operator nullish coalescing (??) untuk menangani data yang mungkin null
                                // serta penanganan foto dan nama yang tidak ada
                                const pelamarFoto = lamaran.pelamar && lamaran.pelamar.foto
                                    ? `/storage/${lamaran.pelamar.foto}`
                                    : `https://placehold.co/40x40/6c757d/FFFFFF?text=${(lamaran.pelamar && lamaran.pelamar.nama_lengkap ? lamaran.pelamar.nama_lengkap.charAt(0).toUpperCase() : 'N')}`;

                                const pelamarNamaLengkap = lamaran.pelamar ? lamaran.pelamar.nama_lengkap : 'Pelamar Dihapus';
                                const pelamarEmail = lamaran.pelamar && lamaran.pelamar.user ? lamaran.pelamar.user.email : 'Email Tidak Diketahui';
                                const lowonganNamaPosisi = lamaran.lowongan ? lamaran.lowongan.nama_posisi : 'Lowongan Dihapus';
                                const tanggalLamaranFormatted = new Date(lamaran.tanggal_lamaran).toLocaleDateString('id-ID', {
                                    day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
                                });

                                row.innerHTML = `
                                    <td>${iteration++}</td>
                                    <td><img src="${pelamarFoto}" alt="Avatar" class="table-avatar"></td>
                                    <td>
                                        <div class="fw-bold">${pelamarNamaLengkap}</div>
                                        <small class="text-muted">${pelamarEmail}</small>
                                    </td>
                                    <td>${lowonganNamaPosisi}</td>
                                    <td>${tanggalLamaranFormatted}</td>
                                    <td><span class="badge ${statusClass}">${lamaran.status_lamaran}</span></td>
                                    <td>
                                        <a href="/hrd/lowongan/${lamaran.id_lowongan}/pelamar?lamaran_id=${lamaran.id_lamaran}" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-eye-fill"></i> Detail
                                        </a>
                                    </td>
                                `;
                                allLamaransTableBody.appendChild(row);
                            });
                        } else {
                            allLamaransTableBody.innerHTML = `<tr><td colspan="7" class="text-center p-4">Tidak ada lamaran terbaru.</td></tr>`;
                        }

                        // Handle pagination
                        lamaranPagination.innerHTML = '';
                        if (data.links.length > 3) { // Hanya tampilkan pagination jika ada lebih dari Previous/Next
                            const paginationUl = document.createElement('ul');
                            paginationUl.classList.add('pagination', 'justify-content-center');

                            data.links.forEach(link => {
                                const li = document.createElement('li');
                                li.classList.add('page-item');
                                if (link.active) li.classList.add('active');
                                if (!link.url) li.classList.add('disabled');

                                const a = document.createElement('a');
                                a.classList.add('page-link');
                                a.href = link.url;
                                a.innerHTML = link.label
                                    .replace('&laquo; Previous', '&laquo;')
                                    .replace('Next &raquo;', '&raquo;');

                                if (link.url) {
                                    a.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        loadLamaransData(link.url);
                                    });
                                }
                                li.appendChild(a);
                                paginationUl.appendChild(li);
                            });
                            lamaranPagination.appendChild(paginationUl);
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching latest lamarans:', error);
                        allLamaransTableBody.innerHTML = `<tr><td colspan="7" class="text-center p-4 text-danger">Gagal memuat data lamaran.</td></tr>`;
                    });
            }
        });
    </script>
</body>

</html>