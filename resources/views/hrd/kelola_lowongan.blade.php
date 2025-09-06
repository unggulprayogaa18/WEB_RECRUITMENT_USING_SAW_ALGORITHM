<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Lowongan - HRD Panel</title>

    {{-- Aset CSS & Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Style Kustom untuk Panel HRD --}}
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
            transition: all 0.3s ease-in-out;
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

        .text-muted {
            color: #6c757d !important;
        }

        .job-card {
            border: 1px solid var(--border-color);
            border-radius: .75rem;
            background-color: #FFFFFF;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-left-color: var(--biru-utama);
        }

        .job-card .card-footer {
            background-color: transparent;
            border-top: 1px solid var(--border-color);
            padding: 0.75rem 1.25rem;
        }

        .job-card .info-item {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #495057;
        }

        .job-card .info-item i {
            margin-right: 0.75rem;
            color: var(--biru-utama);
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
                <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text={{ strtoupper(substr(Auth::user()->username, 0, 1)) }}"
                    class="rounded-circle me-3" alt="Profil">
                <div>
                    <h5 class="mb-0 fs-6">{{ Auth::user()->hrd->nama_hr ?? Auth::user()->username }}</h5>
                    <p class="small text-white-50 mb-0">{{ Str::ucfirst(Auth::user()->role) }}</p>
                </div>
            </div>
            <ul class="list-unstyled components px-3">
                <li><a href="{{ route('hrd.dashboard') }}" class="nav-link"><i
                            class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li><a href="{{ route('hrd.lowongan.index') }}" class="nav-link active"><i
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

        {{-- KONTEN UTAMA --}}
        <div id="content">
            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 fw-bold">Kelola Lowongan</h1>
                            <p class="text-muted mb-0">Atur semua posisi pekerjaan yang tersedia di perusahaan Anda.</p>
                        </div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#lowonganModal" data-action="create">
                            <i class="bi bi-plus-circle-fill me-2"></i>Buat Lowongan Baru
                        </button>
                    </div>

                    {{-- Tombol Filter Status Lowongan --}}
                    <div class="d-flex justify-content-center mb-4">
                        <div class="btn-group filter-group" role="group" aria-label="Filter Status Lowongan">
                            <a href="{{ route('hrd.lowongan.index') }}"
                                class="btn {{ !$status ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                            <a href="{{ route('hrd.lowongan.index', ['status' => 'aktif']) }}"
                                class="btn {{ $status == 'aktif' ? 'btn-primary' : 'btn-outline-primary' }}">Aktif</a>
                            <a href="{{ route('hrd.lowongan.index', ['status' => 'ditutup']) }}"
                                class="btn {{ $status == 'ditutup' ? 'btn-primary' : 'btn-outline-primary' }}">Ditutup</a>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        @forelse ($lowongans as $lowongan)
                            <div class="col-xl-4 col-md-6 mb-4">
                                <div class="card job-card h-100 d-flex flex-column">
                                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                        <h5 class="card-title h6 mb-0 fw-bold">{{ $lowongan->nama_posisi }}</h5>
                                        <span
                                            class="badge {{ \Carbon\Carbon::now()->gt($lowongan->tanggal_ditutup) ? 'bg-secondary' : 'bg-success' }}">
                                            {{ \Carbon\Carbon::now()->gt($lowongan->tanggal_ditutup) ? 'Ditutup' : 'Aktif' }}
                                        </span>
                                    </div>
                                    <div class="card-body flex-grow-1">
                                        <p class="info-item mb-2">
                                            <i class="bi bi-people-fill"></i>
                                            {{ $lowongan->lamaran_count }} / {{ $lowongan->kuotaPendaftaran }} Pelamar
                                        </p>
                                        <p class="info-item mb-2">
                                            <i class="bi bi-calendar-plus"></i>
                                            Dibuka:
                                            {{ \Carbon\Carbon::parse($lowongan->tanggal_dibuka)->isoFormat('D MMM Y') }}
                                        </p>
                                        <p class="info-item mb-0">
                                            <i class="bi bi-calendar-x"></i>
                                            Tutup:
                                            {{ \Carbon\Carbon::parse($lowongan->tanggal_ditutup)->isoFormat('D MMMM Y') }}
                                        </p>
                                    </div>
                                    <div class="card-footer text-end">
                                        <a href="{{ route('hrd.lowongan.pelamar', $lowongan->id_lowongan) }}"
                                            class="btn btn-sm btn-outline-info" title="Lihat Pelamar">
                                            <i class="bi bi-people-fill"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-warning" title="Edit"
                                            data-bs-toggle="modal" data-bs-target="#lowonganModal" data-action="edit"
                                            data-url="{{ route('hrd.lowongan.update', $lowongan->id_lowongan) }}"
                                            data-lowongan="{{ json_encode($lowongan) }}">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal-{{ $lowongan->id_lowongan }}">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Konfirmasi Hapus untuk setiap kartu --}}
                            <div class="modal fade" id="deleteModal-{{ $lowongan->id_lowongan }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin menghapus lowongan
                                                <strong>{{ $lowongan->nama_posisi }}</strong>?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('hrd.lowongan.destroy', $lowongan->id_lowongan) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center p-5 bg-white rounded-3">
                                    <p class="text-muted fs-5">Tidak ada lowongan dengan status
                                        <strong>{{ $status ?? 'Semua' }}</strong> yang ditemukan.</p>
                                    @if($status)
                                        <a href="{{ route('hrd.lowongan.index') }}" class="btn btn-sm btn-secondary">Tampilkan
                                            Semua Lowongan</a>
                                    @endif
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $lowongans->withQueryString()->links() }}
                    </div>
                </div>
            </main>
        </div>
    </div>

    {{-- Modal untuk Buat/Edit Lowongan --}}
    <div class="modal fade" id="lowonganModal" tabindex="-1" aria-labelledby="lowonganModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lowonganModalLabel">Form Lowongan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="lowonganForm" action="" method="POST">
                    @csrf
                    <div id="method-field"></div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_posisi" class="form-label">Nama Posisi</label>
                            <input type="text" class="form-control @error('nama_posisi') is-invalid @enderror"
                                id="nama_posisi" name="nama_posisi" value="{{ old('nama_posisi') }}" required>
                            @error('nama_posisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi_posisi" class="form-label">Deskripsi Posisi</label>
                            <textarea class="form-control @error('deskripsi_posisi') is-invalid @enderror"
                                id="deskripsi_posisi" name="deskripsi_posisi" rows="4"
                                required>{{ old('deskripsi_posisi') }}</textarea>
                            @error('deskripsi_posisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="kualifikasi" class="form-label">Kualifikasi (Teks Bebas)</label>
                            <textarea class="form-control @error('kualifikasi') is-invalid @enderror" id="kualifikasi"
                                name="kualifikasi" rows="4" required>{{ old('kualifikasi') }}</textarea>
                            @error('kualifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <hr class="my-4">
                        <h6 class="mb-3 fw-bold">Kriteria untuk Rekomendasi (Diisi untuk SAW)</h6>

                        {{-- NEW FIELD: Minimum Pendidikan Tingkat --}}
                        <div class="mb-3">
                            <label for="min_pendidikan_tingkat" class="form-label">Minimum Pendidikan</label>
                            <select class="form-select @error('min_pendidikan_tingkat') is-invalid @enderror"
                                id="min_pendidikan_tingkat" name="min_pendidikan_tingkat">
                                <option value="">Pilih Tingkat Pendidikan</option>
                                <option value="SMA">SMA / SMK</option>
                                <option value="D1">D1</option>
                                <option value="D2">D2</option>
                                <option value="D3">D3</option>
                                <option value="D4">D4</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                            @error('min_pendidikan_tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- NEW FIELD: Jurusan Relevan (Contoh: input dengan JS untuk multiple/tag) --}}
                        <div class="mb-3">
                            <label for="jurusan_relevan" class="form-label">Jurusan Relevan (Pisahkan dengan
                                koma)</label>
                            <input type="text" class="form-control @error('jurusan_relevan') is-invalid @enderror"
                                id="jurusan_relevan" name="jurusan_relevan"
                                placeholder="Contoh: Teknik Informatika, Manajemen">
                            <small class="form-text text-muted">Pisahkan setiap jurusan dengan koma (misal: Teknik
                                Informatika, Akuntansi).</small>
                            @error('jurusan_relevan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- NEW FIELD: Minimum Pengalaman Tahun --}}
                        <div class="mb-3">
                            <label for="min_pengalaman_tahun" class="form-label">Minimum Pengalaman (Tahun)</label>
                            <input type="number"
                                class="form-control @error('min_pengalaman_tahun') is-invalid @enderror"
                                id="min_pengalaman_tahun" name="min_pengalaman_tahun" min="0" value="0">
                            @error('min_pengalaman_tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- NEW FIELD: Keahlian Dibutuhkan (Contoh: input dengan JS untuk multiple/tag) --}}
                        <div class="mb-3">
                            <label for="keahlian_dibutuhkan" class="form-label">Keahlian Dibutuhkan (Pisahkan dengan
                                koma)</label>
                            <input type="text" class="form-control @error('keahlian_dibutuhkan') is-invalid @enderror"
                                id="keahlian_dibutuhkan" name="keahlian_dibutuhkan"
                                placeholder="Contoh: Laravel, MySQL, API Design">
                            <small class="form-text text-muted">Pisahkan setiap keahlian dengan koma (misal: PHP,
                                JavaScript).</small>
                            @error('keahlian_dibutuhkan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- NEW FIELD: Lokasi Kerja --}}
                        <div class="mb-3">
                            <label for="lokasi_kerja" class="form-label">Lokasi Kerja</label>
                            <input type="text" class="form-control @error('lokasi_kerja') is-invalid @enderror"
                                id="lokasi_kerja" name="lokasi_kerja" placeholder="Contoh: Jakarta, Surabaya, Remote">
                            @error('lokasi_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            {{-- NEW FIELD: Minimum Usia --}}
                            <div class="col-md-6 mb-3">
                                <label for="min_usia" class="form-label">Minimum Usia</label>
                                <input type="number" class="form-control @error('min_usia') is-invalid @enderror"
                                    id="min_usia" name="min_usia" min="0">
                                @error('min_usia')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            {{-- NEW FIELD: Maksimum Usia --}}
                            <div class="col-md-6 mb-3">
                                <label for="max_usia" class="form-label">Maksimum Usia</label>
                                <input type="number" class="form-control @error('max_usia') is-invalid @enderror"
                                    id="max_usia" name="max_usia" min="0">
                                @error('max_usia')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- NEW FIELD: Persyaratan Jenis Kelamin --}}
                        <div class="mb-3">
                            <label for="persyaratan_jenis_kelamin" class="form-label">Persyaratan Jenis Kelamin</label>
                            <select class="form-select @error('persyaratan_jenis_kelamin') is-invalid @enderror"
                                id="persyaratan_jenis_kelamin" name="persyaratan_jenis_kelamin">
                                <option value="">Tidak Ada</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            @error('persyaratan_jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- NEW FIELD: Rentang Gaji Minimum --}}
                            <div class="col-md-6 mb-3">
                                <label for="rentang_gaji_min" class="form-label">Gaji Minimum</label>
                                <input type="number"
                                    class="form-control @error('rentang_gaji_min') is-invalid @enderror"
                                    id="rentang_gaji_min" name="rentang_gaji_min" min="0" step="1000">
                                @error('rentang_gaji_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            {{-- NEW FIELD: Rentang Gaji Maksimum --}}
                            <div class="col-md-6 mb-3">
                                <label for="rentang_gaji_max" class="form-label">Gaji Maksimum</label>
                                <input type="number"
                                    class="form-control @error('rentang_gaji_max') is-invalid @enderror"
                                    id="rentang_gaji_max" name="rentang_gaji_max" min="0" step="1000">
                                @error('rentang_gaji_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="mb-3 fw-bold">Detail Pendaftaran</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_dibuka" class="form-label">Tanggal Dibuka</label>
                                <input type="date" class="form-control @error('tanggal_dibuka') is-invalid @enderror"
                                    id="tanggal_dibuka" name="tanggal_dibuka" value="{{ old('tanggal_dibuka') }}"
                                    required>
                                @error('tanggal_dibuka')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_ditutup" class="form-label">Tanggal Ditutup</label>
                                <input type="date" class="form-control @error('tanggal_ditutup') is-invalid @enderror"
                                    id="tanggal_ditutup" name="tanggal_ditutup" value="{{ old('tanggal_ditutup') }}"
                                    required>
                                @error('tanggal_ditutup')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="kuotaPendaftaran" class="form-label">Kuota Pendaftaran</label>
                            <input type="number" class="form-control @error('kuotaPendaftaran') is-invalid @enderror"
                                id="kuotaPendaftaran" name="kuotaPendaftaran" value="{{ old('kuotaPendaftaran') }}"
                                min="1" required>
                            @error('kuotaPendaftaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Aset JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lowonganModalEl = document.getElementById('lowonganModal');
            if (lowonganModalEl) {
                const lowonganModal = new bootstrap.Modal(lowonganModalEl);
                const lowonganForm = document.getElementById('lowonganForm');
                const modalTitle = document.getElementById('lowonganModalLabel');
                const methodField = document.getElementById('method-field');

                lowonganModalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const action = button.getAttribute('data-action');

                    lowonganForm.reset();
                    methodField.innerHTML = '';
                    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');


                    if (action === 'edit') {
                        modalTitle.textContent = 'Edit Lowongan';
                        const lowonganData = JSON.parse(button.getAttribute('data-lowongan'));
                        const updateUrl = button.getAttribute('data-url');

                        lowonganForm.action = updateUrl;
                        methodField.innerHTML = `<input type="hidden" name="_method" value="PATCH">`;

                        document.getElementById('nama_posisi').value = lowonganData.nama_posisi;
                        document.getElementById('deskripsi_posisi').value = lowonganData.deskripsi_posisi;
                        document.getElementById('kualifikasi').value = lowonganData.kualifikasi;
                        document.getElementById('tanggal_dibuka').value = lowonganData.tanggal_dibuka;
                        document.getElementById('tanggal_ditutup').value = lowonganData.tanggal_ditutup;
                        document.getElementById('kuotaPendaftaran').value = lowonganData.kuotaPendaftaran;

                        // Mengisi kolom-kolom baru saat edit
                        document.getElementById('min_pendidikan_tingkat').value = lowonganData.min_pendidikan_tingkat || '';
                        document.getElementById('jurusan_relevan').value = lowonganData.jurusan_relevan ? lowonganData.jurusan_relevan.join(', ') : ''; // JSON to string
                        document.getElementById('min_pengalaman_tahun').value = lowonganData.min_pengalaman_tahun || 0;
                        document.getElementById('keahlian_dibutuhkan').value = lowonganData.keahlian_dibutuhkan ? lowonganData.keahlian_dibutuhkan.join(', ') : ''; // JSON to string
                        document.getElementById('lokasi_kerja').value = lowonganData.lokasi_kerja || '';
                        document.getElementById('min_usia').value = lowonganData.min_usia || '';
                        document.getElementById('max_usia').value = lowonganData.max_usia || '';
                        document.getElementById('persyaratan_jenis_kelamin').value = lowonganData.persyaratan_jenis_kelamin || '';
                        document.getElementById('rentang_gaji_min').value = lowonganData.rentang_gaji_min || '';
                        document.getElementById('rentang_gaji_max').value = lowonganData.rentang_gaji_max || '';

                    } else {
                        modalTitle.textContent = 'Buat Lowongan Baru';
                        lowonganForm.action = "{{ route('hrd.lowongan.store') }}";
                    }
                });

                @if($errors->any())
                    lowonganModal.show();
                @endif
            }
        });
    </script>
</body>

</html>