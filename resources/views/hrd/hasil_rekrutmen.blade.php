<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekrutmen - HRD Panel Cipta Asa Nawasena</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Aset CSS, Fonts, dan Style --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- PUSTAKA JAVASCRIPT UNTUK PDF DENGAN AUTOTABLE --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

    {{-- Style kustom --}}
    <style>
        :root {
            --biru-utama: #0A2B7A; --biru-gelap: #082261; --putih: #FFFFFF; --latar-abu: #f8f9fa;
            --teks-utama: #212529; --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--latar-abu); }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        #sidebar {
            min-width: 280px; max-width: 280px; background: var(--biru-gelap); color: white;
            transition: all 0.3s; position: fixed; height: 100vh; z-index: 999;
            display: flex; flex-direction: column;
        }
        #sidebar .nav-link {
            display: flex; align-items: center; padding: 0.8rem 1.25rem; color: rgba(255, 255, 255, 0.7);
            border-radius: 0.5rem; transition: all 0.2s; font-weight: 500; margin-bottom: 0.25rem;
        }
        #sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.1); color: white; }
        #sidebar .nav-link.active { background-color: var(--biru-utama); color: white; font-weight: 600; }
        #sidebar .nav-link i { font-size: 1.2rem; margin-right: 1rem; width: 24px; text-align: center; }
        #content {
            width: calc(100% - 280px); min-height: 100vh; transition: all 0.3s;
            margin-left: 280px; display: flex; flex-direction: column;
        }
        .main-content-area { padding: 2.5rem; flex-grow: 1; }
        .card { border: 0; border-radius: 0.75rem; box-shadow: var(--shadow-sm); }
        .action-btn { transition: all 0.2s ease-in-out; }
        .action-btn:hover { transform: scale(1.1); }
    </style>
</head>

<body>
    <div class="wrapper">
        {{-- SIDEBAR --}}
        <nav id="sidebar">
            <div class="sidebar-header p-4 text-center"> <h3 class="fw-bold">HRD Panel</h3> </div>
            @auth
            <div class="sidebar-profile d-flex align-items-center p-3 mx-3 bg-white bg-opacity-10 rounded-3 mb-4">
                <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text={{ strtoupper(substr(Auth::user()->username, 0, 1)) }}" class="rounded-circle me-3" alt="Profil">
                <div>
                    <h5 class="mb-0 fs-6">{{ Auth::user()->hrd->nama_hr ?? Auth::user()->username }}</h5>
                    <p class="small text-white-50 mb-0">{{ Str::ucfirst(Auth::user()->role) }}</p>
                </div>
            </div>
            @endauth
            <ul class="list-unstyled components px-3">
                <li><a href="{{ route('hrd.dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li><a href="{{ route('hrd.lowongan.index') }}" class="nav-link"><i class="bi bi-file-earmark-plus-fill"></i>Kelola Lowongan</a></li>
                <li><a href="{{ route('hrd.dokumen.index') }}" class="nav-link"><i class="bi bi-patch-check-fill"></i>Validasi Dokumen</a></li>
                <li><a href="{{ route('hrd.datawawancara.index') }}" class="nav-link"><i class="bi bi-calendar2-check-fill"></i>Jadwal Wawancara</a></li>
                <li><a href="{{ route('hrd.laporan.index') }}" class="nav-link active"><i class="bi bi-file-earmark-bar-graph-fill"></i>Hasil Rekrutmen</a></li>
            </ul>
            <div class="sidebar-footer p-3 mt-auto">
                <form action="{{ route('logout') }}" method="POST"> @csrf <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left me-2"></i>Logout</button> </form>
            </div>
        </nav>

        {{-- KONTEN UTAMA --}}
        <div id="content">
            <main class="main-content-area">
                <div class="container-fluid">
                    {{-- Notifikasi Sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Header Halaman --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 fw-bold">Hasil Rekrutmen</h1>
                            <p class="text-muted">Kelola hasil akhir rekrutmen untuk para kandidat.</p>
                        </div>
                        <div>
                            <button id="download-pdf-btn" class="btn btn-primary">
                                <i class="bi bi-download me-2"></i>Download Laporan (PDF)
                            </button>
                        </div>
                    </div>

                    {{-- Tabel Interaktif (yang dilihat pengguna) --}}
                    <div class="card">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Daftar Kandidat</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Kandidat</th>
                                            <th>Posisi Dilamar</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($daftarLamaran as $lamaran)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $lamaran->pelamar->nama_lengkap ?? 'Data Dihapus' }}</div>
                                                    <div class="small text-muted">{{ $lamaran->pelamar->user->email ?? '' }}</div>
                                                </td>
                                                <td>{{ $lamaran->lowongan->nama_posisi ?? 'Data Dihapus' }}</td>
                                                <td class="text-center">
                                                    @php
                                                        $statusInfo = match($lamaran->status_lamaran) {
                                                            'diterima' => ['class' => 'text-bg-success', 'icon' => 'bi-check-circle-fill'],
                                                            'wawancara' => ['class' => 'text-bg-info', 'icon' => 'bi-person-video3'],
                                                            default => ['class' => 'text-bg-secondary', 'icon' => 'bi-hourglass-split'],
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $statusInfo['class'] }} text-capitalize fs-6">
                                                        <i class="bi {{ $statusInfo['icon'] }} me-1"></i> {{ $lamaran->status_lamaran }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if ($lamaran->status_lamaran == 'wawancara')
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-success btn-sm action-btn" data-bs-toggle="modal" data-bs-target="#actionModal" data-action-url="{{ route('hrd.laporan.updateStatus', $lamaran->id_lamaran) }}" data-status="diterima" data-kandidat-nama="{{ $lamaran->pelamar->nama_lengkap }}">
                                                                <i class="bi bi-check-lg"></i> Terima
                                                            </button>
                                                            <button class="btn btn-danger btn-sm action-btn" data-bs-toggle="modal" data-bs-target="#actionModal" data-action-url="{{ route('hrd.laporan.updateStatus', $lamaran->id_lamaran) }}" data-status="ditolak" data-kandidat-nama="{{ $lamaran->pelamar->nama_lengkap }}">
                                                                <i class="bi bi-x-lg"></i> Tolak
                                                            </button>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5">
                                                    <i class="bi bi-person-x fs-1 text-muted"></i>
                                                    <h5 class="mt-3">Tidak ada kandidat</h5>
                                                    <p class="text-muted">Saat ini tidak ada kandidat pada tahap wawancara atau diterima.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    {{-- MODAL KONFIRMASI AKSI --}}
    <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">Konfirmasi Tindakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="actionForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p id="modal-body-text"></p>
                        <input type="hidden" name="status" id="modal-status-input">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn" id="modal-confirm-button">Ya, Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- LOGIKA MODAL KONFIRMASI ---
            const actionModal = document.getElementById('actionModal');
            if (actionModal) {
                actionModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const actionUrl = button.getAttribute('data-action-url');
                    const status = button.getAttribute('data-status');
                    const kandidatNama = button.getAttribute('data-kandidat-nama');
                    
                    const form = actionModal.querySelector('#actionForm');
                    const modalBody = actionModal.querySelector('#modal-body-text');
                    const statusInput = actionModal.querySelector('#modal-status-input');
                    const confirmButton = actionModal.querySelector('#modal-confirm-button');

                    form.action = actionUrl;
                    statusInput.value = status;
                    
                    if (status === 'diterima') {
                        modalBody.innerHTML = `Anda yakin ingin mengubah status untuk kandidat <strong>${kandidatNama}</strong> menjadi <strong>DITERIMA</strong>?`;
                        confirmButton.className = 'btn btn-success';
                    } else {
                        modalBody.innerHTML = `Anda yakin ingin mengubah status untuk kandidat <strong>${kandidatNama}</strong> menjadi <strong>DITOLAK</strong>?`;
                        confirmButton.className = 'btn btn-danger';
                    }
                });
            }

            // --- LOGIKA GENERATE PDF DENGAN AUTOTABLE ---
            const downloadButton = document.getElementById('download-pdf-btn');
            if(downloadButton) {
                downloadButton.addEventListener('click', function () {
                    const { jsPDF } = window.jspdf;
                    const doc = new jsPDF();

                    // 1. Siapkan Judul Dokumen
                    doc.setFontSize(18);
                    doc.text('Laporan Hasil Rekrutmen', 105, 20, { align: 'center' });
                    doc.setFontSize(12);
                    doc.text('PT Cipta Asa Nawasena', 105, 28, { align: 'center' });
                    doc.setFontSize(10);
                    doc.setTextColor(150);
                    doc.text('Dicetak pada: {{ now()->isoFormat('D MMMM YYYY') }}', 105, 34, { align: 'center' });

                    // 2. Siapkan data untuk tabel dari Blade
                    const tableData = [
                        @forelse ($daftarLamaran as $lamaran)
                            [
                                "{{ $loop->iteration }}",
                                `{!! str_replace("'", "\'", $lamaran->pelamar->nama_lengkap ?? 'N/A') !!}`,
                                `{!! str_replace("'", "\'", $lamaran->lowongan->nama_posisi ?? 'N/A') !!}`,
                                "{{ Str::ucfirst($lamaran->status_lamaran) }}"
                            ],
                        @empty
                            // Baris kosong jika tidak ada data
                            ['', 'Tidak ada data', '', '']
                        @endforelse
                    ];

                    // 3. Buat Tabel menggunakan AutoTable
                    doc.autoTable({
                        startY: 40,
                        head: [['#', 'Nama Kandidat', 'Posisi Dilamar', 'Status']],
                        body: tableData,
                        theme: 'grid',
                        headStyles: {
                            fillColor: [8, 34, 97] // Warna biru gelap (var --biru-gelap)
                        },
                        didDrawPage: function(data) {
                            // Footer halaman
                            let footerStr = "Halaman " + doc.internal.getNumberOfPages();
                            doc.setFontSize(10);
                            doc.text(footerStr, data.settings.margin.left, doc.internal.pageSize.height - 10);
                        }
                    });

                    // 4. Simpan PDF
                    doc.save('Laporan-Hasil-Rekrutmen-{{ now()->format("Y-m-d") }}.pdf');
                });
            }
        });
    </script>
</body>

</html>