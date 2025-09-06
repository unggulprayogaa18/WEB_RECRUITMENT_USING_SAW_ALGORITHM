<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola HRD - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --biru-utama: #0A2B7A;
            --biru-gelap: #082261;
            --putih: #FFFFFF;
            --latar-abu: #f8f9fa;
            --teks-utama: #212529;
            --border-color: #e9ecef;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--latar-abu);
            overflow-x: hidden; /* Mencegah horizontal scroll */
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
            transition: all 0.3s;
            position: fixed;
            height: 100vh;
            z-index: 999;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            text-align: center;
        }

        .sidebar-header h3 {
            color: var(--putih);
            font-weight: 800;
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

        #sidebar ul.components {
            padding: 1rem 0;
            flex-grow: 1;
        }

        .sidebar-profile {
            text-align: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            margin-bottom: 1rem;
        }

        .sidebar-profile img {
            width: 50px;
            height: 50px;
            object-fit: cover;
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
            transition: all 0.3s;
        }
        
        /* Navigasi atas pada konten */
        .content-navbar {
            padding: 1rem 2rem;
            background-color: var(--putih);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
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
            border-radius: 0.75rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .table-avatar {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
        }
        
        /* == PENTING: Style untuk Mobile & Responsif == */
        @media (max-width: 992px) {
            #sidebar {
                margin-left: -280px; /* Sembunyikan sidebar ke kiri */
            }
            #sidebar.active {
                margin-left: 0; /* Tampilkan sidebar */
            }
            #content {
                width: 100%;
                margin-left: 0;
            }
            .sidebar-toggler {
                display: block; /* Tampilkan tombol hamburger di mobile */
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
            <div class="sidebar-profile d-flex align-items-center p-3 mx-3 bg-white bg-opacity-10 rounded-3 mb-4">
                {{-- Asumsi user admin sudah login --}}
                <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text={{ strtoupper(substr('Admin', 0, 1)) }}"
                    class="rounded-circle me-3" alt="Profil">
                <div>
                    <h5 class="mb-0 fs-6">Admin Username</h5>
                    <p class="small text-white-50 mb-0">Admin Role</p>
                </div>
            </div>
            <ul class="list-unstyled components px-3">
                <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li class="active"><a href="{{ route('admin.hrds.index') }}" class="nav-link"><i class="bi bi-person-fill"></i>Kelola HRD</a></li>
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
            </nav>
            
            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <div>
                            <h1 class="h3 fw-bold">Kelola Data HRD</h1>
                            <p class="text-muted mb-0">Tambah, edit, atau hapus akun HRD dan informasi perusahaan.</p>
                        </div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#hrdModal" data-action="create">
                            <i class="bi bi-plus-circle-fill me-2"></i>Tambah HRD Baru
                        </button>
                    </div>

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

                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Nama HRD</th>
                                            <th>Perusahaan</th>
                                            <th>Email</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Contoh Data --}}
                                        <tr>
                                            <td>1</td>
                                            <td>
                                                <div class="fw-bold">Budi HRD</div>
                                                <small class="text-muted">budihrd</small>
                                            </td>
                                            <td>PT. Maju Mundur</td>
                                            <td>budi.hrd@example.com</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-warning me-1" data-bs-toggle="modal"
                                                    data-bs-target="#hrdModal" data-action="edit"
                                                    data-url="#"
                                                    data-hrd-user="{{ json_encode(['id_users' => 1, 'username' => 'budihrd', 'email' => 'budi.hrd@example.com', 'hrd' => ['nama_hr' => 'Budi HRD', 'nomer_tlphr' => '08123456789', 'nama_perusahaan' => 'PT. Maju Mundur', 'alamat_perusahaan' => 'Jl. Pahlawan No. 10']]) }}">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteHrdModal-1">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="deleteHrdModal-1" tabindex="-1" aria-labelledby="deleteHrdModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteHrdModalLabel">Konfirmasi Hapus HRD</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menghapus akun HRD <strong>budihrd</strong> dari perusahaan <strong>PT. Maju Mundur</strong>? Tindakan ini tidak dapat dibatalkan.
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <form action="#" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {{-- Akhir Contoh Data --}}

                                        @forelse ($hrds as $hrdUser)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $hrdUser->hrd->nama_hr ?? $hrdUser->username }}</div>
                                                    <small class="text-muted">{{ $hrdUser->username }}</small>
                                                </td>
                                                <td>{{ $hrdUser->hrd->nama_perusahaan ?? '-' }}</td>
                                                <td>{{ $hrdUser->email }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning me-1" data-bs-toggle="modal"
                                                        data-bs-target="#hrdModal" data-action="edit"
                                                        data-url="{{ route('admin.hrds.update', $hrdUser->id_users) }}"
                                                        data-hrd-user="{{ json_encode($hrdUser->load('hrd')) }}">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#deleteHrdModal-{{ $hrdUser->id_users }}">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="deleteHrdModal-{{ $hrdUser->id_users }}" tabindex="-1" aria-labelledby="deleteHrdModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteHrdModalLabel">Konfirmasi Hapus HRD</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Apakah Anda yakin ingin menghapus akun HRD <strong>{{ $hrdUser->username }}</strong> dari perusahaan <strong>{{ $hrdUser->hrd->nama_perusahaan ?? '-' }}</strong>?
                                                            Tindakan ini tidak dapat dibatalkan.
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <form action="{{ route('admin.hrds.destroy', $hrdUser->id_users) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center p-4">Tidak ada data HRD yang ditemukan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 d-flex justify-content-center">
                                {{-- {{ $hrds->links('pagination::bootstrap-5') }} --}}
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="hrdModal" tabindex="-1" aria-labelledby="hrdModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hrdModalLabel">Tambah HRD Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="hrdForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div id="methodField"></div>
                    <div class="modal-body">
                        <h6>Informasi Akun</h6>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <div class="invalid-feedback" id="username-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback" id="email-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah. Minimal 8 karakter.</small>
                            <div class="invalid-feedback" id="password-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                        
                        <hr class="my-4">
                        <h6>Informasi HRD & Perusahaan</h6>
                        <div class="mb-3">
                            <label for="nama_hr" class="form-label">Nama Lengkap HRD</label>
                            <input type="text" class="form-control" id="nama_hr" name="nama_hr" required>
                            <div class="invalid-feedback" id="nama_hr-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="nomer_tlphr" class="form-label">Nomor Telepon HRD</label>
                            <input type="text" class="form-control" id="nomer_tlphr" name="nomer_tlphr">
                            <div class="invalid-feedback" id="nomer_tlphr-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                            <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan">
                            <div class="invalid-feedback" id="nama_perusahaan-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="alamat_perusahaan" class="form-label">Alamat Perusahaan</label>
                            <textarea class="form-control" id="alamat_perusahaan" name="alamat_perusahaan" rows="3"></textarea>
                            <div class="invalid-feedback" id="alamat_perusahaan-feedback"></div>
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


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // == PENTING: Script untuk Toggle Sidebar ==
            const sidebar = document.getElementById('sidebar');
            const sidebarCollapse = document.getElementById('sidebarCollapse');

            if (sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                });
            }

            const hrdModalEl = document.getElementById('hrdModal');
            if (hrdModalEl) {
                const hrdModal = new bootstrap.Modal(hrdModalEl);
                const hrdForm = document.getElementById('hrdForm');
                const modalTitle = document.getElementById('hrdModalLabel');
                const methodField = document.getElementById('methodField');
                const passwordInput = document.getElementById('password');
                const passwordConfirmationInput = document.getElementById('password_confirmation');

                function clearValidationFeedback() {
                    document.querySelectorAll('.form-control').forEach(el => {
                        el.classList.remove('is-invalid');
                    });
                    document.querySelectorAll('.invalid-feedback').forEach(el => {
                        el.textContent = '';
                    });
                }

                hrdModalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const action = button.getAttribute('data-action');
                    
                    hrdForm.reset();
                    clearValidationFeedback();
                    methodField.innerHTML = '';
                    passwordInput.setAttribute('required', 'required');
                    passwordConfirmationInput.setAttribute('required', 'required');

                    if (action === 'edit') {
                        modalTitle.textContent = 'Edit Data HRD';
                        const hrdUserData = JSON.parse(button.getAttribute('data-hrd-user'));
                        const updateUrl = button.getAttribute('data-url');

                        hrdForm.action = updateUrl;
                        methodField.innerHTML = `<input type="hidden" name="_method" value="PUT">`;
                        passwordInput.removeAttribute('required'); // Password tidak wajib saat edit
                        passwordConfirmationInput.removeAttribute('required');

                        // Isi form
                        document.getElementById('username').value = hrdUserData.username;
                        document.getElementById('email').value = hrdUserData.email;
                        if(hrdUserData.hrd){
                             document.getElementById('nama_hr').value = hrdUserData.hrd.nama_hr || '';
                             document.getElementById('nomer_tlphr').value = hrdUserData.hrd.nomer_tlphr || '';
                             document.getElementById('nama_perusahaan').value = hrdUserData.hrd.nama_perusahaan || '';
                             document.getElementById('alamat_perusahaan').value = hrdUserData.hrd.alamat_perusahaan || '';
                        }
                       
                    } else { 
                        modalTitle.textContent = 'Tambah HRD Baru';
                        // Pastikan URL store di-set dengan benar jika Anda menggunakan Laravel
                        hrdForm.action = "{{-- route('admin.hrds.store') --}}"; // Ganti dengan URL yang benar
                        document.getElementById('username').value = '';
                        document.getElementById('email').value = '';
                    }
                });

                // Script untuk menangani error validasi dari Laravel, jika ada.
                @if($errors->any())
                    hrdModal.show();
                    const oldInput = @json(old());
                    if (oldInput) {
                        for (const key in oldInput) {
                            if (document.getElementById(key)) {
                                document.getElementById(key).value = oldInput[key];
                            }
                        }
                    }
                    @foreach($errors->messages() as $key => $messages)
                        const inputElement = document.getElementById('{{ $key }}');
                        if (inputElement) {
                            inputElement.classList.add('is-invalid');
                            const feedbackElement = document.getElementById('{{ $key }}-feedback');
                            if (feedbackElement) {
                                feedbackElement.textContent = '{{ $messages[0] }}';
                            }
                        }
                    @endforeach
                @endif
            }
        });
    </script>
</body>
</html>