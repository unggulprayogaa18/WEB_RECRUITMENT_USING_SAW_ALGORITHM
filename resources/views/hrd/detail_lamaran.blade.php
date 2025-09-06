<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelamar - {{ $lowongan->nama_posisi }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Aset CSS & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Style Kustom --}}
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

        .table-hover tbody tr:hover {
            background-color: rgba(128, 128, 128, .05);
        }

        .text-muted {
            color: #6c757d !important;
        }

        .filter-group .btn {
            font-weight: 500;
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
                @auth
                    <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text={{ strtoupper(substr(Auth::user()->username, 0, 1)) }}"
                        class="rounded-circle me-3" alt="Profil">
                    <div>
                        <h5 class="mb-0 fs-6">{{ Auth::user()->hrd->nama_hr ?? Auth::user()->username }}</h5>
                        <p class="small text-white-50 mb-0">{{ Str::ucfirst(Auth::user()->role) }}</p>
                    </div>
                @endauth
            </div>
            <ul class="list-unstyled components px-3">
                <li><a href="{{ route('hrd.dashboard') }}" class="nav-link"><i
                            class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('hrd.lowongan.index') }}" class="nav-link active"><i
                            class="bi bi-file-earmark-plus-fill"></i>Kelola Lowongan</a></li>
                <li><a href="{{ route('hrd.dokumen.index') }}" class="nav-link"><i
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
                    <div class="mb-4">
                        <a href="{{ route('hrd.lowongan.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                            <i class="bi bi-arrow-left"></i> Kembali ke Kelola Lowongan
                        </a>
                        <h1 class="h3 fw-bold">Daftar Pelamar</h1>
                        <p class="text-muted mb-0">Posisi: <strong>{{ $lowongan->nama_posisi }}</strong></p>
                    </div>
                    {{-- LETAKKAN KODE INI SETELAH JUDUL HALAMAN --}}
                    <div class="accordion mb-4" id="lowonganDetailAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseLowonganDetail" aria-expanded="false"
                                    aria-controls="collapseLowonganDetail">
                                    <i class="bi bi-info-circle-fill me-2"></i> Lihat Deskripsi & Kualifikasi Lowongan
                                </button>
                            </h2>
                            <div id="collapseLowonganDetail" class="accordion-collapse collapse"
                                data-bs-parent="#lowonganDetailAccordion">
                                <div class="accordion-body">
                                    <div class="row">
                                        {{-- KOLOM KIRI --}}
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <h5><i class="bi bi-file-text-fill text-primary me-2"></i>Deskripsi &
                                                Kualifikasi</h5>
                                            <hr>
                                            <p class="mb-2"><strong>Deskripsi Posisi:</strong></p>
                                            <p class="text-muted" style="white-space: pre-wrap;">
                                                {{ $lowongan->deskripsi_posisi }}
                                            </p>

                                            <p class="mb-2 mt-3"><strong>Kualifikasi:</strong></p>
                                            <div class="text-muted" style="white-space: pre-wrap;">
                                                {{ $lowongan->kualifikasi }}
                                            </div>
                                        </div>

                                        {{-- KOLOM KANAN --}}
                                        <div class="col-md-6">
                                            <h5><i class="bi bi-list-check text-primary me-2"></i>Persyaratan & Detail
                                            </h5>
                                            <hr>
                                            <ul class="list-unstyled">
                                                <li class="mb-2">
                                                    <strong><i class="bi bi-calendar-range me-2 text-muted"></i>Periode
                                                        Pendaftaran:</strong>
                                                    <span>{{ $lowongan->tanggal_dibuka->isoFormat('D MMM Y') }} -
                                                        {{ $lowongan->tanggal_ditutup->isoFormat('D MMM Y') }}</span>
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i class="bi bi-geo-alt-fill me-2 text-muted"></i>Lokasi
                                                        Kerja:</strong>
                                                    <span>{{ $lowongan->lokasi_kerja ?? 'Tidak ditentukan' }}</span>
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i class="bi bi-cash-stack me-2 text-muted"></i>Rentang
                                                        Gaji:</strong>
                                                    @if($lowongan->rentang_gaji_min && $lowongan->rentang_gaji_max)
                                                        <span>Rp{{ number_format($lowongan->rentang_gaji_min, 0, ',', '.') }}
                                                            -
                                                            Rp{{ number_format($lowongan->rentang_gaji_max, 0, ',', '.') }}</span>
                                                    @else
                                                        <span class="text-muted">Tidak ditentukan</span>
                                                    @endif
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i class="bi bi-briefcase-fill me-2 text-muted"></i>Minimal
                                                        Pengalaman:</strong>
                                                    <span>{{ $lowongan->min_pengalaman_tahun ?? '0' }} tahun</span>
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i
                                                            class="bi bi-person-badge me-2 text-muted"></i>Persyaratan
                                                        Usia:</strong>
                                                    @if($lowongan->min_usia && $lowongan->max_usia)
                                                        <span>{{ $lowongan->min_usia }} - {{ $lowongan->max_usia }}
                                                            tahun</span>
                                                    @else
                                                        <span class="text-muted">Tidak ditentukan</span>
                                                    @endif
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i class="bi bi-gender-ambiguous me-2 text-muted"></i>Jenis
                                                        Kelamin:</strong>
                                                    <span>{{ $lowongan->persyaratan_jenis_kelamin ?? 'Semua' }}</span>
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i
                                                            class="bi bi-mortarboard-fill me-2 text-muted"></i>Minimal
                                                        Pendidikan:</strong>
                                                    <span>{{ $lowongan->min_pendidikan_tingkat ?? 'Tidak ditentukan' }}</span>
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i
                                                            class="bi bi-journal-bookmark-fill me-2 text-muted"></i>Jurusan
                                                        Relevan:</strong>
                                                    <div>
                                                        @forelse($lowongan->jurusan_relevan as $jurusan)
                                                            <span
                                                                class="badge bg-secondary fw-normal me-1">{{ $jurusan }}</span>
                                                        @empty
                                                            <span class="text-muted">Tidak ada jurusan spesifik</span>
                                                        @endforelse
                                                    </div>
                                                </li>
                                                <li class="mb-2">
                                                    <strong><i class="bi bi-gear-fill me-2 text-muted"></i>Keahlian
                                                        Dibutuhkan:</strong>
                                                    <div>
                                                        @forelse($lowongan->keahlian_dibutuhkan as $keahlian)
                                                            <span
                                                                class="badge bg-info text-dark fw-normal me-1">{{ $keahlian }}</span>
                                                        @empty
                                                            <span class="text-muted">Tidak ada keahlian spesifik</span>
                                                        @endforelse
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="alert-container"></div>
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif


                    {{-- Filter Rekomendasi SAW untuk Pelamar --}}
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <a href="{{ route('hrd.lowongan.pelamar', array_merge(['lowongan' => $lowongan->id_lowongan], request()->except('rekomendasi', 'page'), ['rekomendasi' => 'false'])) }}"
                            class="btn {{ !$showRecommended ? 'btn-primary' : 'btn-outline-primary' }}">
                            Semua Pelamar
                        </a>
                        <a href="{{ route('hrd.lowongan.pelamar', array_merge(['lowongan' => $lowongan->id_lowongan], request()->except('rekomendasi', 'page'), ['rekomendasi' => 'true'])) }}"
                            class="btn {{ $showRecommended ? 'btn-primary' : 'btn-outline-primary' }}">
                            Rekomendasi SAW
                        </a>
                    </div>
                    {{-- End Filter Rekomendasi SAW --}}

                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Pelamar</th>
                                            <th>Tanggal Melamar</th>
                                            @if($showRecommended)
                                                <th class="text-center">Skor SAW</th>
                                            @endif
                                            <th>Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($lamarans as $lamaran)
                                            <tr id="lamaran-row-{{ $lamaran->id_lamaran }}">
                                                <td>
                                                    <div class="fw-bold">{{ $lamaran->pelamar->nama_lengkap }}</div>
                                                    <small class="text-muted">{{ $lamaran->pelamar->user->email }}</small>
                                                </td>
                                                <td>{{ $lamaran->tanggal_lamaran->isoFormat('D MMMM Y, HH:mm') }}</td>
                                                @if($showRecommended)
                                                    <td class="text-center">
                                                        @if(isset($recommendedScores[$lamaran->id_lamaran]))
                                                            <span class="badge bg-success" data-bs-toggle="tooltip"
                                                                title="Skor Rekomendasi SAW">
                                                                {{ number_format($recommendedScores[$lamaran->id_lamaran] * 100, 0) }}%
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary" data-bs-toggle="tooltip"
                                                                title="Profil belum lengkap atau tidak relevan">N/A</span>
                                                        @endif
                                                    </td>
                                                @endif
                                                <td>
                                                    @php
                                                        $statusClass = 'bg-primary';
                                                        if (in_array($lamaran->status_lamaran, ['Wawancara', 'Diterima']))
                                                            $statusClass = 'bg-success';
                                                        if ($lamaran->status_lamaran == 'Ditolak')
                                                            $statusClass = 'bg-danger';
                                                    @endphp
                                                    <span
                                                        class="badge {{ $statusClass }}">{{ Str::title($lamaran->status_lamaran) }}</span>
                                                </td>
                                                <td class="text-end">
                                                    <div class="btn-group" id="actions-{{ $lamaran->id_lamaran }}">
                                                        <button class="btn btn-sm btn-info text-white"
                                                            data-bs-toggle="modal" data-bs-target="#pelamarDetailModal"
                                                            data-lamaran="{{ json_encode($lamaran->load('pelamar.user', 'pelamar.dokumen')) }}">
                                                            <i class="bi bi-eye-fill"></i>lihat Detail
                                                        </button>

                                                        @if ($lamaran->status_lamaran == 'Diajukan')
                                                            <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                                data-bs-target="#jadwalWawancaraModal"
                                                                data-lamaran-id="{{ $lamaran->id_lamaran }}"
                                                                data-pelamar-nama="{{ $lamaran->pelamar->nama_lengkap }}">
                                                                <i class="bi bi-check-circle-fill"></i>TERIMA
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#tolakModal-{{ $lamaran->id_lamaran }}">
                                                                <i class="bi bi-x-circle-fill"></i>TOLAK
                                                            </button>
                                                        @else
                                                            {{-- Jika sudah diproses, tidak ada tombol Aksi & Tolak --}}
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>

                                            {{-- MODAL KONFIRMASI PENOLAKAN --}}
                                            @if ($lamaran->status_lamaran == 'Diajukan')
                                                <div class="modal fade" id="tolakModal-{{ $lamaran->id_lamaran }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Konfirmasi Penolakan</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                Apakah Anda yakin ingin menolak lamaran dari
                                                                <strong>{{ $lamaran->pelamar->nama_lengkap }}</strong>?
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <form class="form-tolak"
                                                                    action="{{ route('hrd.lamaran.updateStatus', $lamaran->id_lamaran) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="hidden" name="status" value="ditolak">
                                                                    <button type="submit" class="btn btn-danger">Ya, Tolak
                                                                        Lamaran</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @empty
                                            <tr>
                                                <td colspan="{{ $showRecommended ? 5 : 4 }}" class="text-center p-5">
                                                    <p class="text-muted">Belum ada pelamar.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 d-flex justify-content-center">
                                {{ $lamarans->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    {{-- MODAL DETAIL PELAMAR --}}
    <div class="modal fade" id="pelamarDetailModal" tabindex="-1" aria-labelledby="pelamarDetailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pelamarDetailModalLabel">Detail Pelamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Pribadi</h5>
                            <p class="mb-1"><strong>NIK:</strong> <span id="detail-nik"></span></p>
                            <p class="mb-1"><strong>Nama:</strong> <span id="detail-nama"></span></p>
                            <p class="mb-1"><strong>Email:</strong> <span id="detail-email"></span></p>
                            <p class="mb-1"><strong>Telepon:</strong> <span id="detail-telepon"></span></p>
                            <p class="mb-1"><strong>Jenis Kelamin:</strong> <span id="detail-jenis_kelamin"></span></p>
                            <p class="mb-1"><strong>Tanggal Lahir:</strong> <span id="detail-tanggal_lahir"></span></p>
                            <p class="mb-1"><strong>Tempat Lahir:</strong> <span id="detail-tempat_lahir"></span></p>
                            <p class="mb-1"><strong>Agama:</strong> <span id="detail-agama"></span></p>
                            <p class="mb-1"><strong>Kota Domisili:</strong> <span id="detail-kota_domisili"></span></p>
                            <p class="mb-1"><strong>Alamat Lengkap:</strong> <span id="detail-alamat"></span></p>
                        </div>
                        <div class="col-md-6">
                            <h5>Data Profesional</h5>
                            <p class="mb-1"><strong>Pendidikan Terakhir:</strong> <span
                                    id="detail-pendidikan_terakhir"></span></p>
                            <p class="mb-1"><strong>Pendidikan Tingkat:</strong> <span
                                    id="detail-pendidikan_tingkat"></span></p>
                            <p class="mb-1"><strong>Jurusan:</strong> <span id="detail-jurusan"></span></p>
                            <p class="mb-1"><strong>Tahun Pengalaman:</strong> <span
                                    id="detail-tahun_pengalaman"></span></p>
                            <p class="mb-1"><strong>Keahlian:</strong> <span id="detail-keahlian"></span></p>
                            <p class="mb-1"><strong>Gaji Diharapkan:</strong> <span id="detail-gaji_diharapkan"></span>
                            </p>
                            <h5 class="mt-4">Dokumen Terlampir</h5>
                            <ul class="list-group" id="detail-dokumen-list"></ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL JADWAL WAWANCARA --}}
    <div class="modal fade" id="jadwalWawancaraModal" tabindex="-1" aria-labelledby="jadwalWawancaraModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jadwalWawancaraModalLabel">Jadwalkan Wawancara</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="jadwalWawancaraForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Untuk: <strong id="nama-pelamar-wawancara"></strong></p>
                        <div class="mb-3"><label class="form-label">Tanggal & Waktu</label><input type="datetime-local"
                                class="form-control" name="tanggal_wawancara" required></div>
                        <div class="mb-3"><label class="form-label">Metode</label><select class="form-select"
                                name="metode_wawancara" required>
                                <option value="online">Online</option>
                                <option value="offline">Offline</option>
                            </select></div>
                        <div class="mb-3"><label class="form-label">Lokasi / Link Wawancara</label><textarea
                                class="form-control" name="lokasi_wawancara" rows="3" required></textarea></div>
                        <div class="mb-3"><label class="form-label">Deskripsi / Catatan Tambahan</label><textarea
                                class="form-control" name="deskripsi_wawancara" rows="3"></textarea></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan
                            Jadwal</button></div>
                </form>
            </div>
        </div>
    </div>

    {{-- Aset JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Logika JavaScript Lengkap --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const alertContainer = document.getElementById('alert-container');

            function showAlert(message, type = 'success') {
                alertContainer.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
            }

            function updateTableRow(lamaran) {
                const row = document.getElementById(`lamaran-row-${lamaran.id_lamaran}`);
                if (row) {
                    const statusBadge = row.querySelector('.badge');
                    const actionContainer = document.getElementById(`actions-${lamaran.id_lamaran}`);

                    let statusClass = 'bg-primary';
                    if (['wawancara', 'diterima'].includes(lamaran.status_lamaran)) statusClass = 'bg-success';
                    if (lamaran.status_lamaran == 'ditolak') statusClass = 'bg-danger';

                    statusBadge.textContent = lamaran.status_lamaran.charAt(0).toUpperCase() + lamaran.status_lamaran.slice(1);
                    statusBadge.className = `badge ${statusClass}`;

                    if (lamaran.status_lamaran !== 'Diajukan') {
                        actionContainer.innerHTML = actionContainer.querySelector('.btn-info').outerHTML; // Hanya sisakan tombol detail
                    }
                }
            }

            // 1. Logika untuk MODAL DETAIL PELAMAR (Diperbarui untuk kolom baru)
            const pelamarDetailModalEl = document.getElementById('pelamarDetailModal');
            if (pelamarDetailModalEl) {
                pelamarDetailModalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const data = JSON.parse(button.getAttribute('data-lamaran'));
                    const pelamar = data.pelamar || {};
                    const user = pelamar.user || {};
                    const dokumens = pelamar.dokumen || [];

                    document.getElementById('detail-nik').textContent = pelamar.nik || 'N/A';
                    document.getElementById('detail-nama').textContent = pelamar.nama_lengkap || 'N/A';
                    document.getElementById('detail-email').textContent = user.email || 'N/A';
                    document.getElementById('detail-telepon').textContent = pelamar.nomor_tlp || 'N/A';
                    document.getElementById('detail-jenis_kelamin').textContent = pelamar.jenis_kelamin || 'N/A';
                    document.getElementById('detail-tanggal_lahir').textContent = pelamar.tanggal_lahir ? new Date(pelamar.tanggal_lahir).toLocaleDateString('id-ID') : 'N/A';
                    document.getElementById('detail-tempat_lahir').textContent = pelamar.tempat_lahir || 'N/A';
                    document.getElementById('detail-agama').textContent = pelamar.agama || 'N/A';
                    document.getElementById('detail-kota_domisili').textContent = pelamar.kota_domisili || 'N/A';
                    document.getElementById('detail-alamat').textContent = pelamar.alamat || 'N/A';

                    document.getElementById('detail-pendidikan_terakhir').textContent = pelamar.pendidikan_terakhir || 'N/A';
                    document.getElementById('detail-pendidikan_tingkat').textContent = pelamar.pendidikan_tingkat || 'N/A';
                    document.getElementById('detail-jurusan').textContent = pelamar.jurusan || 'N/A';
                    document.getElementById('detail-tahun_pengalaman').textContent = (pelamar.tahun_pengalaman !== null) ? `${pelamar.tahun_pengalaman} tahun` : 'N/A';
                    document.getElementById('detail-keahlian').textContent = (pelamar.keahlian && pelamar.keahlian.length > 0) ? pelamar.keahlian.join(', ') : 'N/A';
                    document.getElementById('detail-gaji_diharapkan').textContent = (pelamar.gaji_diharapkan !== null) ? `Rp${new Intl.NumberFormat('id-ID').format(pelamar.gaji_diharapkan)}` : 'N/A';


                    const dokumenList = document.getElementById('detail-dokumen-list');
                    dokumenList.innerHTML = '';
                    if (dokumens.length > 0) {
                        dokumens.forEach(doc => {
                            dokumenList.innerHTML += `<li class="list-group-item"><a href="/storage/${doc.path_dokumen}" target="_blank">${doc.nama_dokumen}</a></li>`;
                        });
                    } else {
                        dokumenList.innerHTML = '<li class="list-group-item text-muted">Tidak ada dokumen.</li>';
                    }
                });
            }

            // 2. Logika untuk MODAL JADWAL WAWANCARA (AJAX) - Tidak Berubah
            const jadwalWawancaraModal = document.getElementById('jadwalWawancaraModal');
            const jadwalWawancaraForm = document.getElementById('jadwalWawancaraForm');
            if (jadwalWawancaraModal && jadwalWawancaraForm) {
                jadwalWawancaraModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const lamaranId = button.getAttribute('data-lamaran-id');
                    const pelamarNama = button.getAttribute('data-pelamar-nama');

                    document.getElementById('nama-pelamar-wawancara').textContent = pelamarNama;
                    jadwalWawancaraForm.action = `/hrd/lamaran/${lamaranId}/jadwalkan-wawancara`;
                });

                jadwalWawancaraForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const url = this.action;

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showAlert(data.message, 'success');
                                updateTableRow(data.wawancara.lamaran);
                                var modal = bootstrap.Modal.getInstance(jadwalWawancaraModal);
                                modal.hide();
                            } else {
                                showAlert(data.message || 'Terjadi kesalahan!', 'danger');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showAlert('Terjadi kesalahan saat menjadwalkan wawancara.', 'danger');
                        });
                });
            }

            // 3. Logika untuk MODAL TOLAK (AJAX) - Tidak Berubah
            document.querySelectorAll('.form-tolak').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const url = this.action;
                    const modalToClose = bootstrap.Modal.getInstance(this.closest('.modal'));

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-HTTP-Method-Override': 'PATCH'
                        },
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showAlert(data.message, 'success');
                                updateTableRow(data.lamaran);
                                modalToClose.hide();
                            } else {
                                showAlert(data.message || 'Terjadi kesalahan!', 'danger');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showAlert('Terjadi kesalahan saat menolak lamaran.', 'danger');
                        });
                });
            });
            // Aktifkan Tooltip Bootstrap
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        });
    </script>
</body>

</html>