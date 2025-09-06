<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Dokumen - HRD Panel</title>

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
            --bg-body: #f8f9fa;
            --color-text: #212529;
            --border-color: #e9ecef;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--color-text);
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
            transition: all .3s ease-in-out;
            position: fixed;
            height: 100vh;
            z-index: 999;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .sidebar-profile img {
            width: 50px;
            height: 50px;
            object-fit: cover;
        }

        #sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: .8rem 1.25rem;
            color: rgba(255, 255, 255, .7);
            border-radius: .5rem;
            transition: all .2s ease-in-out;
            font-weight: 500;
            margin-bottom: .25rem;
            text-decoration: none;
        }

        #sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, .1);
            color: var(--putih);
        }

        #sidebar .nav-link.active {
            background-color: var(--biru-utama);
            color: var(--putih);
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
        }

        #sidebar .nav-link i {
            font-size: 1.2rem;
            margin-right: 1rem;
            width: 24px;
            text-align: center;
        }

        #content {
            width: calc(100% - 280px);
            min-height: 100vh;
            transition: all .3s ease-in-out;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
        }

        .main-content-area {
            padding: 2rem;
            flex-grow: 1;
        }

        .card {
            border: 1px solid var(--border-color);
            border-radius: .75rem;
            background-color: #FFFFFF;
        }

        .text-muted {
            color: #6c757d !important;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        {{-- SIDEBAR --}}
        <nav id="sidebar">
            <div class="sidebar-header p-4 text-center">
                <h3 class="fw-bold">HRD Panel</h3>
            </div>
            <div class="sidebar-profile d-flex align-items-center p-3 mx-3 bg-white bg-opacity-10 rounded-3 mb-4">
                <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text={{ strtoupper(substr($user->username, 0, 1)) }}"
                    class="rounded-circle me-3" alt="Profil">
                <div>
                    <h5 class="mb-0 fs-6">{{ $user->hrd->nama_hr ?? $user->username }}</h5>
                    <p class="small text-white-50 mb-0">{{ Str::ucfirst($user->role) }}</p>
                </div>
            </div>
            <ul class="list-unstyled components px-3">
                <li><a href="{{ route('hrd.dashboard') }}" class="nav-link"><i
                            class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li><a href="{{ route('hrd.lowongan.index') }}" class="nav-link"><i
                            class="bi bi-file-earmark-plus-fill"></i>Kelola Lowongan</a></li>
                <li><a href="{{ route('hrd.dokumen.index') }}" class="nav-link active"><i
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

        {{-- KONTEN UTAMA --}}
        <div id="content">
            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 fw-bold">Validasi Dokumen Pelamar</h1>
                            <p class="text-muted mb-0">Periksa dan validasi dokumen yang dikirim oleh para pelamar.</p>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        @forelse ($pelamars as $pelamar)
                            <div class="col-12 mb-4">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">{{ $pelamar->nama_lengkap }}</h5>
                                        <small class="text-muted">{{ $pelamar->user->email }}</small>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        @foreach ($pelamar->dokumen as $dokumen)
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center flex-wrap">

                                                {{-- Bagian Nama Dokumen (Teks Biasa) --}}
                                                <div class="me-auto my-1">
                                                    <span class="fw-bold">
                                                        <i class="bi bi-file-earmark-text me-1"></i>{{ $dokumen->nama_dokumen }}
                                                    </span>
                                                    {{-- <span class="badge bg-warning ms-2">Pending</span> --}}
                                                </div>

                                                {{-- Bagian Tombol Aksi --}}
                                                <div class="d-flex align-items-center my-1">

                                                    {{-- Tombol untuk melihat dokumen di tab baru --}}
                                                    <a href="{{ asset($dokumen->path_dokumen) }}" target="_blank"
                                                        class="btn btn-sm btn-info me-2">
                                                        <i class="bi bi-eye-fill"></i> Lihat
                                                    </a>

                                                    {{-- Form untuk tombol REVISI --}}
                                                    <form action="{{ route('hrd.dokumen.updateStatus', $dokumen->id_dokumen) }}"
                                                        method="POST" class="me-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="revisi">
                                                        <button type="submit" class="btn btn-sm btn-warning">Revisi</button>
                                                    </form>

                                                    {{-- Form untuk tombol VALID --}}
                                                    <form action="{{ route('hrd.dokumen.updateStatus', $dokumen->id_dokumen) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="valid">
                                                        <button type="submit" class="btn btn-sm btn-success">Valid</button>
                                                    </form>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center p-5 bg-white rounded-3">
                                    <p class="text-muted fs-5">Tidak ada dokumen yang perlu divalidasi saat ini.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $pelamars->links() }}
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>