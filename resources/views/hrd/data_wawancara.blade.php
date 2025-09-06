<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wawancara - HRD Panel Cipta Asa Nawasena</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Aset CSS, Fonts, dan Style --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Style kustom --}}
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
            color: var(--teks-utama);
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
            color: white;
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
            color: white;
        }

        #sidebar .nav-link.active {
            background-color: var(--biru-utama);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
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
            transition: all 0.3s ease-in-out;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
        }

        .main-content-area {
            padding: 2.5rem;
            flex-grow: 1;
        }

        .card {
            border: 0;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-sm);
        }

        .card-wawancara {
            transition: all 0.2s ease-in-out;
        }

        .card-wawancara:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .blockquote {
            font-size: 0.9rem;
            background-color: #f1f3f5;
            border-left: 4px solid #ced4da;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        /* Penyesuaian untuk badge status wawancara */
        .wawancara-status-badge {
            font-size: 0.85em;
            padding: 0.4em 0.8em;
            border-radius: 0.5rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .bg-info-dark { background-color: #0d6efd !important; color: white !important;} /* custom color for dijadwalkan */
        .bg-danger-dark { background-color: #dc3545 !important; color: white !important;} /* custom color for dibatalkan */
        .bg-success-dark { background-color: #198754 !important; color: white !important;} /* custom color for selesai */
        .bg-warning-dark { background-color: #ffc107 !important; color: #212529 !important;} /* custom color for ditunda */
    </style>
</head>

<body>
    <div class="wrapper">
        {{-- SIDEBAR KONSISTEN --}}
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
                <li><a href="{{ route('hrd.dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li><a href="{{ route('hrd.lowongan.index') }}" class="nav-link"><i class="bi bi-file-earmark-plus-fill"></i>Kelola Lowongan</a></li>
                <li><a href="{{ route('hrd.dokumen.index') }}" class="nav-link"><i class="bi bi-patch-check-fill"></i>Validasi Dokumen</a></li>
                <li><a href="{{ route('hrd.datawawancara.index') }}" class="nav-link active"><i class="bi bi-calendar2-check-fill"></i>Jadwal Wawancara</a></li>
              <li><a href="{{ route('hrd.laporan.index') }}" class="nav-link "><i class="bi bi-file-earmark-bar-graph-fill"></i>Hasil Rekrutmen</a></li>
        
            </ul>
            <div class="sidebar-footer p-3 mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
                </form>
            </div>
        </nav>

        {{-- KONTEN UTAMA --}}
        <div id="content">
            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="mb-4">
                        <h1 class="h3 fw-bold">Jadwal Wawancara</h1>
                        <p class="text-muted">Monitor semua jadwal wawancara yang telah diatur untuk para kandidat.</p>
                    </div>

                    {{-- Pesan Sukses/Error --}}
                    <div id="alert-container"></div>
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif


                    <div class="row g-4" id="wawancara-list">
                        @forelse ($wawancaras as $wawancara)
                            <div class="col-md-6 col-lg-4" id="wawancara-card-{{ $wawancara->id_wawancara }}">
                                <div class="card h-100 card-wawancara">
                                    <div class="card-header bg-white d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img src="https://placehold.co/40x40/0A2B7A/FFFFFF?text={{ strtoupper(substr($wawancara->lamaran->pelamar->nama_lengkap ?? 'P', 0, 1)) }}"
                                                alt="Avatar" class="rounded-circle me-3">
                                            <div>
                                                <h5 class="card-title mb-0 fw-bold fs-6">
                                                    {{ $wawancara->lamaran->pelamar->nama_lengkap ?? 'Pelamar Dihapus' }}
                                                </h5>
                                                <p class="text-muted small mb-0">Posisi:
                                                    {{ $wawancara->lamaran->lowongan->nama_posisi ?? 'Lowongan Dihapus' }}</p>
                                            </div>
                                        </div>
                                        @php
                                            $statusClass = match ($wawancara->status_wawancara) {
                                                'dijadwalkan' => 'bg-info-dark',
                                                'selesai' => 'bg-success-dark',
                                                'dibatalkan' => 'bg-danger-dark',
                                                'ditunda' => 'bg-warning-dark',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <span class="badge wawancara-status-badge {{ $statusClass }}">
                                            {{ Str::title($wawancara->status_wawancara) }}
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-2 d-flex"><i class="bi bi-calendar-check me-3 text-primary"
                                                    style="font-size: 1.2rem;"></i><span>{{ \Carbon\Carbon::parse($wawancara->tanggal_wawancara)->isoFormat('dddd, D MMMM YYYY') }}</span>
                                            </li>
                                            <li class="mb-2 d-flex"><i class="bi bi-clock me-3 text-primary"
                                                    style="font-size: 1.2rem;"></i><span>Pukul
                                                    <strong>{{ \Carbon\Carbon::parse($wawancara->tanggal_wawancara)->isoFormat('HH:mm') }}
                                                        WIB</strong></span></li>
                                            <li class="d-flex"><i class="bi bi-camera-video me-3 text-primary"
                                                    style="font-size: 1.2rem;"></i><span>Metode: <strong
                                                        class="text-capitalize">{{ $wawancara->metode_wawancara }}</strong></span>
                                            </li>
                                        </ul>
                                        <hr>

                                        <p class="small text-muted mb-1">Lokasi / Tautan:</p>
                                        <p class="fw-semibold text-break">{{ $wawancara->lokasi ?? '-' }}</p>

                                        @if($wawancara->deskripsi)
                                            <p class="small text-muted mb-1 mt-3">Catatan Hasil:</p>
                                            <blockquote class="blockquote p-3 rounded">
                                                <p class="mb-0">{{ $wawancara->deskripsi }}</p>
                                            </blockquote>
                                        @endif

                                    </div>
                                    <div class="card-footer bg-transparent text-center d-flex justify-content-center gap-2">
                                        <button type="button" class="btn btn-outline-warning btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#editWawancaraModal"
                                            data-wawancara="{{ json_encode($wawancara) }}">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#deleteWawancaraModal-{{ $wawancara->id_wawancara }}">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Konfirmasi Hapus Wawancara (per item) --}}
                            <div class="modal fade" id="deleteWawancaraModal-{{ $wawancara->id_wawancara }}" tabindex="-1" aria-labelledby="deleteWawancaraModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteWawancaraModalLabel">Konfirmasi Hapus Wawancara</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Anda yakin ingin menghapus jadwal wawancara untuk <strong>{{ $wawancara->lamaran->pelamar->nama_lengkap ?? 'Pelamar Dihapus' }}</strong> (Posisi: <strong>{{ $wawancara->lamaran->lowongan->nama_posisi ?? 'Lowongan Dihapus' }}</strong>)?
                                            <br>Tindakan ini akan **membatalkan jadwal** dan mengembalikan status lamaran ke **"Diajukan"**.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('hrd.wawancara.destroy', $wawancara->id_wawancara) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Ya, Hapus Jadwal</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12" id="empty-wawancara">
                                <div class="card text-center py-5 border-2 border-dashed">
                                    <div class="card-body">
                                        <i class="bi bi-calendar2-x fs-1 text-muted"></i>
                                        <h5 class="mt-3">Data Wawancara Kosong</h5>
                                        <p class="text-muted">Saat ini belum ada jadwal wawancara yang diatur.</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    @if ($wawancaras->hasPages())
                        <div class="d-flex justify-content-center mt-5">
                            {{ $wawancaras->links() }}
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    {{-- MODAL UNTUK EDIT WAWANCARA --}}
    <div class="modal fade" id="editWawancaraModal" tabindex="-1" aria-labelledby="editWawancaraModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editWawancaraModalLabel">Edit Jadwal Wawancara</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editWawancaraForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <input type="hidden" id="edit-wawancara-id-form"> {{-- Untuk menyimpan ID wawancara untuk form submit --}}
                        <p>Pelamar: <strong id="edit-pelamar-nama"></strong></p>
                        <p>Posisi: <strong id="edit-posisi-nama"></strong></p>

                        <div class="mb-3">
                            <label for="edit_tanggal_wawancara" class="form-label">Tanggal & Waktu</label>
                            <input type="datetime-local" class="form-control" id="edit_tanggal_wawancara" name="tanggal_wawancara" required>
                            <div class="invalid-feedback" id="edit_tanggal_wawancara-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_metode_wawancara" class="form-label">Metode</label>
                            <select class="form-select" id="edit_metode_wawancara" name="metode_wawancara" required>
                                <option value="online">Online</option>
                                <option value="offline">Offline</option>
                            </select>
                            <div class="invalid-feedback" id="edit_metode_wawancara-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_lokasi" class="form-label">Lokasi / Link Wawancara</label>
                            <textarea class="form-control" id="edit_lokasi" name="lokasi" rows="3"></textarea>
                            <div class="invalid-feedback" id="edit_lokasi-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_status_wawancara" class="form-label">Status Wawancara</label>
                            <select class="form-select" id="edit_status_wawancara" name="status_wawancara" required>
                                <option value="dijadwalkan">Dijadwalkan</option>
                                <option value="selesai">Selesai</option>
                                <option value="dibatalkan">Dibatalkan</option>
                                <option value="ditunda">Ditunda</option> {{-- Tambahkan opsi ini jika ada di DB --}}
                            </select>
                            <div class="invalid-feedback" id="edit_status_wawancara-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_deskripsi" class="form-label">Catatan / Deskripsi Hasil</label>
                            <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                            <div class="invalid-feedback" id="edit_deskripsi-feedback"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const alertContainer = document.getElementById('alert-container');

            function showAlert(message, type = 'success') {
                alertContainer.innerHTML = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }

            // Fungsi untuk membersihkan feedback validasi di modal edit
            function clearValidationFeedback(formId) {
                const form = document.getElementById(formId);
                if (form) {
                    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
                }
            }
            
            // --- MODAL EDIT WAWANCARA ---
            const editWawancaraModalEl = document.getElementById('editWawancaraModal');
            if (editWawancaraModalEl) {
                const editWawancaraForm = document.getElementById('editWawancaraForm');

                editWawancaraModalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const wawancara = JSON.parse(button.getAttribute('data-wawancara'));
                    
                    clearValidationFeedback('editWawancaraForm'); // Bersihkan feedback lama

                    // Isi data ke form modal
                    document.getElementById('edit-wawancara-id-form').value = wawancara.id_wawancara;
                    document.getElementById('edit-pelamar-nama').textContent = wawancara.lamaran.pelamar.nama_lengkap;
                    document.getElementById('edit-posisi-nama').textContent = wawancara.lamaran.lowongan.nama_posisi;
                    
                    // Format tanggal untuk input datetime-local (YYYY-MM-DDTHH:mm)
                    const tanggalWawancara = new Date(wawancara.tanggal_wawancara);
                    const formattedDate = tanggalWawancara.getFullYear() + '-' + 
                                          String(tanggalWawancara.getMonth() + 1).padStart(2, '0') + '-' + 
                                          String(tanggalWawancara.getDate()).padStart(2, '0') + 'T' + 
                                          String(tanggalWawancara.getHours()).padStart(2, '0') + ':' + 
                                          String(tanggalWawancara.getMinutes()).padStart(2, '0');
                    document.getElementById('edit_tanggal_wawancara').value = formattedDate;

                    document.getElementById('edit_metode_wawancara').value = wawancara.metode_wawancara || '';
                    document.getElementById('edit_lokasi').value = wawancara.lokasi || '';
                    document.getElementById('edit_status_wawancara').value = wawancara.status_wawancara || '';
                    document.getElementById('edit_deskripsi').value = wawancara.deskripsi || '';

                    // Set URL untuk form PATCH (update)
                    editWawancaraForm.action = `{{ route('hrd.wawancara.update', '') }}/${wawancara.id_wawancara}`;
                });

                editWawancaraForm.addEventListener('submit', function (event) {
                    event.preventDefault();

                    const submitButton = this.querySelector('button[type="submit"]');
                    submitButton.disabled = true;
                    submitButton.innerHTML = `<span class="spinner-border spinner-border-sm"></span> Menyimpan...`;
                    clearValidationFeedback('editWawancaraForm'); // Bersihkan feedback sebelum submit

                    const formData = new FormData(this);
                    const url = this.action;

                    fetch(url, {
                        method: 'POST', // Menggunakan POST
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-HTTP-Method-Override': 'PATCH', // Agar Laravel mengenalinya sebagai PATCH
                            'Accept': 'application/json',
                        },
                        body: formData,
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(errorData => {
                                throw errorData; // Lempar error data untuk ditangkap di catch
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            showAlert(data.message, 'success');
                            bootstrap.Modal.getInstance(editWawancaraModalEl).hide();
                            location.reload(); // Reload halaman untuk melihat perubahan
                        } else {
                            // Ini seharusnya tidak terpanggil jika server kirim 422
                            showAlert('Gagal memperbarui data. ' + (data.message || ''), 'danger');
                        }
                    })
                    .catch(errorData => {
                        console.error('Error:', errorData);
                        if (errorData.errors) {
                            // Tampilkan error validasi dari Laravel
                            for (const field in errorData.errors) {
                                const inputElement = document.getElementById(`edit_${field}`); // Asumsi ID input edit_kolom_nama
                                const feedbackElement = document.getElementById(`edit_${field}-feedback`);
                                if (inputElement) {
                                    inputElement.classList.add('is-invalid');
                                }
                                if (feedbackElement) {
                                    feedbackElement.textContent = errorData.errors[field][0];
                                }
                            }
                            showAlert('Terdapat kesalahan input. Silakan periksa formulir.', 'danger');
                        } else {
                            showAlert('Terjadi kesalahan koneksi atau server.', 'danger');
                        }
                    })
                    .finally(() => {
                        submitButton.disabled = false;
                        submitButton.innerHTML = 'Simpan Perubahan';
                    });
                });
            }

            // --- MODAL HAPUS WAWANCARA (Sudah ada, hanya pastikan scriptnya bekerja) ---
            document.querySelectorAll('.modal.fade').forEach(modalEl => {
                modalEl.addEventListener('submit', function(event) {
                    // Hanya tangani form penghapusan wawancara
                    if (event.target.matches('form[action*="/hrd/wawancara/"][action*="/delete"]')) {
                        event.preventDefault();
                        const form = event.target;
                        const submitButton = form.querySelector('button[type="submit"]');
                        submitButton.disabled = true;
                        submitButton.innerHTML = `<span class="spinner-border spinner-border-sm"></span> Menghapus...`;

                        fetch(form.action, {
                            method: 'POST', // Method will be overridden by _method('DELETE')
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: new FormData(form),
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showAlert(data.message, 'success');
                                bootstrap.Modal.getInstance(modalEl).hide();
                                location.reload(); // Reload halaman setelah berhasil
                            } else {
                                showAlert('Gagal menghapus: ' + (data.message || ''), 'danger');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showAlert('Terjadi kesalahan koneksi saat menghapus.', 'danger');
                        })
                        .finally(() => {
                            submitButton.disabled = false;
                            submitButton.innerHTML = 'Ya, Hapus Jadwal';
                        });
                    }
                });
            });

            // Optional: Tooltip initialization (if any tooltips are present)
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        });
    </script>
</body>

</html>