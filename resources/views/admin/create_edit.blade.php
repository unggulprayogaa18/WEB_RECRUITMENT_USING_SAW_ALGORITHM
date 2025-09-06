<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($hrdUser) ? 'Edit HRD' : 'Tambah HRD Baru' }} - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        /* CSS yang sama dengan kelola_hrd.blade.php, atau jika Anda memiliki layout master, gunakan itu */
        :root {
            --biru-utama: #0A2B7A; --biru-gelap: #082261; --putih: #FFFFFF; --latar-abu: #f8f9fa; --teks-utama: #212529; --border-color: #e9ecef; --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--latar-abu); }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        #sidebar { min-width: 280px; max-width: 280px; background: var(--biru-gelap); color: var(--putih); position: fixed; height: 100vh; z-index: 999; display: flex; flex-direction: column; }
        .sidebar-header { border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 1.5rem; text-align: center; }
        .sidebar-header h3 { color: var(--putih); font-weight: 800; }
        #sidebar .nav-link { display: flex; align-items: center; padding: 0.8rem 1.25rem; color: rgba(255, 255, 255, 0.7); border-radius: 0.5rem; transition: all 0.2s ease-in-out; font-weight: 500; margin-bottom: 0.25rem; }
        #sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.1); color: var(--putih); }
        #sidebar .nav-link.active { background-color: var(--biru-utama); color: var(--putih); font-weight: 600; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); }
        #sidebar .nav-link i { font-size: 1.2rem; margin-right: 1rem; width: 24px; text-align: center; }
        #sidebar ul.components { padding: 1rem 0; flex-grow: 1; }
        .sidebar-profile { text-align: center; padding: 1.5rem 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.1); position: relative; margin-bottom: 1rem; }
        .sidebar-profile img { width: 50px; height: 50px; object-fit: cover; }
        .sidebar-footer { padding: 1.5rem; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        #content { width: calc(100% - 280px); min-height: 100vh; margin-left: 280px; display: flex; flex-direction: column; }
        .main-content-area { padding: 2rem; flex-grow: 1; }
        .card { border-radius: 0.75rem; box-shadow: var(--shadow-sm); }
        /* .logo-preview-container img { max-width: 200px; height: auto; border: 1px solid #ddd; padding: 5px; background-color: #fff; } */ /* HAPUS INI */
    </style>
</head>
<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header p-4 text-center"><h3>Admin Panel</h3></div>
            <div class="sidebar-profile d-flex align-items-center p-3 mx-3 bg-white bg-opacity-10 rounded-3 mb-4">
                <img src="https://placehold.co/50x50/FFFFFF/0A2B7A?text={{ strtoupper(substr(Auth::user()->username, 0, 1)) }}" class="rounded-circle me-3" alt="Profil">
                <div><h5 class="mb-0 fs-6">{{ Auth::user()->username }}</h5><p class="small text-white-50 mb-0">{{ Str::ucfirst(Auth::user()->role) }}</p></div>
            </div>
            <ul class="list-unstyled components px-3">
                <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a></li>
                <li class="active"><a href="{{ route('admin.hrds.index') }}" class="nav-link"><i class="bi bi-person-fill"></i>Kelola HRD</a></li>
            </ul>
            <div class="sidebar-footer p-3 mt-auto">
                <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left me-2"></i>Logout</button></form>
            </div>
        </nav>

        <div id="content">
            <main class="main-content-area">
                <div class="container-fluid">
                    <div class="mb-4">
                        <a href="{{ route('admin.hrds.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                            <i class="bi bi-arrow-left"></i> Kembali ke Kelola HRD
                        </a>
                        <h1 class="h3 fw-bold">{{ isset($hrdUser) ? 'Edit Data HRD' : 'Tambah HRD Baru' }}</h1>
                        <p class="text-muted">Lengkapi formulir di bawah untuk {{ isset($hrdUser) ? 'mengedit' : 'menambah' }} data HRD.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi kesalahan:</strong>
                            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <form action="{{ isset($hrdUser) ? route('admin.hrds.update', $hrdUser->id_users) : route('admin.hrds.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(isset($hrdUser)) @method('PUT') @endif

                                <h6>Informasi Akun</h6>
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $hrdUser->username ?? '') }}" required>
                                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $hrdUser->email ?? '') }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" {{ isset($hrdUser) ? '' : 'required' }}>
                                    <small class="form-text text-muted">Minimal 8 karakter. {{ isset($hrdUser) ? 'Biarkan kosong jika tidak ingin mengubah password.' : '' }}</small>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" {{ isset($hrdUser) ? '' : 'required' }}>
                                </div>
                                
                                <hr class="my-4">
                                <h6>Informasi HRD & Perusahaan</h6>
                                <div class="mb-3">
                                    <label for="nama_hr" class="form-label">Nama Lengkap HRD</label>
                                    <input type="text" class="form-control @error('nama_hr') is-invalid @enderror" id="nama_hr" name="nama_hr" value="{{ old('nama_hr', $hrdUser->hrd->nama_hr ?? '') }}" required>
                                    @error('nama_hr')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="nomer_tlphr" class="form-label">Nomor Telepon HRD</label>
                                    <input type="text" class="form-control @error('nomer_tlphr') is-invalid @enderror" id="nomer_tlphr" name="nomer_tlphr" value="{{ old('nomer_tlphr', $hrdUser->hrd->nomer_tlphr ?? '') }}">
                                    @error('nomer_tlphr')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                                    <input type="text" class="form-control @error('nama_perusahaan') is-invalid @enderror" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $hrdUser->hrd->nama_perusahaan ?? '') }}">
                                    @error('nama_perusahaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="alamat_perusahaan" class="form-label">Alamat Perusahaan</label>
                                    <textarea class="form-control @error('alamat_perusahaan') is-invalid @enderror" id="alamat_perusahaan" name="alamat_perusahaan" rows="3">{{ old('alamat_perusahaan', $hrdUser->hrd->alamat_perusahaan ?? '') }}</textarea>
                                    @error('alamat_perusahaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                {{-- Kolom logo_perusahaan telah dihapus dari database, jadi tidak perlu di sini --}}
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Logika untuk menampilkan pesan error validasi pada form modal saat ada kesalahan
            const hrdModalEl = document.getElementById('hrdModal');
            if (hrdModalEl) {
                const hrdModal = new bootstrap.Modal(hrdModalEl);
                const hrdForm = document.getElementById('hrdForm');
                const modalTitle = document.getElementById('hrdModalLabel');
                const methodField = document.getElementById('methodField');
                const passwordInput = document.getElementById('password');
                const passwordConfirmationInput = document.getElementById('password_confirmation');
                
                // Fungsi untuk membersihkan feedback validasi
                function clearValidationFeedback() {
                    document.querySelectorAll('.form-control').forEach(el => {
                        el.classList.remove('is-invalid');
                    });
                    document.querySelectorAll('.invalid-feedback').forEach(el => {
                        el.textContent = '';
                    });
                }

                // Event listener saat modal ditampilkan
                hrdModalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget; // Tombol yang memicu modal
                    const action = button.getAttribute('data-action');
                    
                    // Reset form dan feedback
                    hrdForm.reset();
                    clearValidationFeedback();
                    methodField.innerHTML = '';
                    passwordInput.setAttribute('required', 'required'); // Password required by default for create
                    passwordConfirmationInput.setAttribute('required', 'required');


                    if (action === 'edit') {
                        modalTitle.textContent = 'Edit Data HRD';
                        const hrdUserData = JSON.parse(button.getAttribute('data-hrd-user'));
                        const updateUrl = button.getAttribute('data-url');

                        hrdForm.action = updateUrl;
                        methodField.innerHTML = `<input type="hidden" name="_method" value="PUT">`;
                        passwordInput.removeAttribute('required'); // Password tidak wajib saat edit
                        passwordConfirmationInput.removeAttribute('required');

                        // Isi form dengan data HRD
                        document.getElementById('username').value = hrdUserData.username;
                        document.getElementById('email').value = hrdUserData.email;
                        document.getElementById('nama_hr').value = hrdUserData.hrd.nama_hr || '';
                        document.getElementById('nomer_tlphr').value = hrdUserData.hrd.nomer_tlphr || '';
                        document.getElementById('nama_perusahaan').value = hrdUserData.hrd.nama_perusahaan || '';
                        document.getElementById('alamat_perusahaan').value = hrdUserData.hrd.alamat_perusahaan || '';
                        
                    } else { // Action is 'create'
                        modalTitle.textContent = 'Tambah HRD Baru';
                        hrdForm.action = "{{ route('admin.hrds.store') }}";
                        document.getElementById('username').value = '';
                        document.getElementById('email').value = '';
                    }
                });

                // Tampilkan modal jika ada error validasi dari request sebelumnya
                // Ini akan mengisi ulang form dengan data lama dan menampilkan error
                @if($errors->any())
                    hrdModal.show();
                    // Isi kembali form dengan old input jika ada error
                    const oldInput = @json(old());
                    if (oldInput) {
                        for (const key in oldInput) {
                            const inputElement = document.getElementById(key);
                            if (inputElement) {
                                inputElement.value = oldInput[key];
                            }
                        }
                    }
                    // Tampilkan pesan error pada field yang sesuai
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