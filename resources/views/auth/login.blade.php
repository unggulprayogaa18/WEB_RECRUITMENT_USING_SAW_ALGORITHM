<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - Cipta Asa Nawasena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- Root Variables --- */
        :root {
            --biru-utama: #0A2B7A;
            --biru-gelap: #082261;
            --biru-terang: #0d3a9e;
            --putih: #FFFFFF;
            --latar-abu: #f0f2f5;
            --teks-utama: #212529;
            --teks-sekunder: #6c757d;
            --border-color: #dee2e6;
        }

        /* --- Animations --- */
        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* --- Base Styles --- */
        body,
        html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background-color: var(--latar-abu);
        }

        .login-wrapper {
            min-height: 100vh;
            width: 100%;
        }

        /* --- Branding Panel (Left Side) --- */
        .login-branding {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--putih);
            padding: 3rem;
            text-align: center;
            /* Animated Gradient Background */
            background: linear-gradient(-45deg, var(--biru-utama), var(--biru-terang), #1a5fb4, var(--biru-gelap));
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
        }

        .login-branding .logo-img {
            width: 290px;
            height: auto;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
        }
.logo-img2 {
            width: 150px;
            height: auto;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
        }
        .login-branding h1 {
            font-weight: 700;
            font-size: 2.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .login-branding p {
            font-size: 1.1rem;
            max-width: 450px;
            opacity: 0.9;
        }

        /* --- Form Panel (Right Side) --- */
        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-form-container {
            max-width: 450px;
            width: 100%;
            padding: 3rem;
            background-color: var(--putih);
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.8s ease-out forwards;
        }

        .login-form-container h2 {
            font-weight: 700;
            color: var(--teks-utama);
        }

        /* --- Form Elements Styling --- */
        .form-control {
            border-radius: 0.5rem;
            padding: 0.9rem 1.1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--biru-utama);
            box-shadow: 0 0 0 0.25rem rgba(10, 43, 122, 0.15);
        }

        .btn-primary {
            background-image: linear-gradient(45deg, var(--biru-terang) 0%, var(--biru-utama) 100%);
            border: none;
            font-weight: 600;
            padding: 0.9rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(10, 43, 122, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(10, 43, 122, 0.3);
        }

        .btn-primary:active {
            transform: translateY(-1px);
            box-shadow: 0 2px 10px rgba(10, 43, 122, 0.3);
        }

        .input-group-text {
            background-color: transparent;
            border-left: none;
            cursor: pointer;
        }

        .form-control:focus+.input-group-text {
            border-color: var(--biru-utama);
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c2c7;
            color: #842029;
        }
        .form-switch-btn {
            background: none;
            border: none;
            color: var(--biru-utama);
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            margin-left: 0.5rem;
        }
        .form-switch-btn:hover {
            text-decoration: underline;
        }
        /* Hide/Show forms */
        .form-section {
            display: none;
        }
        .form-section.active {
            display: block;
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="container-fluid g-0 h-100">
            <div class="row g-0 vh-100">
                <div class="col-lg-7 d-none d-lg-flex login-branding">
                    <img src="{{ asset('images/bg2.png') }}" class="logo-img" alt="Logo perusahaan">
                    <h1>CIPTA ASA NAWASENA</h1>
                    <p class="mt-2">Sebuah perusahaan konstruksi anak dari PT. IMIP yang menangani proses perekrutan
                        tenaga kerja.</p>
                </div>

                <div class="col-lg-5 col-md-12 login-form-panel">
                    <div class="login-form-container">
                        <div class="text-center mb-4 d-lg-none" style="background: rgb(5, 30, 141); height: auto; width: 100%; padding-top: 30px; border-radius: 20px; ">
                             <img src="{{ asset('images/bg2.png') }}"  class="logo-img2" alt="Logo perusahaan">
                        </div>
                        <h2 class="text-center text-lg-start mb-2" id="form-title">Selamat Datang!</h2>
                        <p class="text-muted text-center text-lg-start mb-4" id="form-subtitle">Silakan mendaftar untuk melanjutkan.</p>

                        {{-- Alert untuk error validasi (dari Register atau Login) --}}
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Terjadi kesalahan. Silakan periksa input Anda.
                            </div>
                        @endif
                        {{-- Global errors (e.g. from redirect()->back()->withErrors) --}}
                        @if (session('error'))
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- Form Register --}}
                        <div id="register-section" class="form-section {{ $defaultActiveTab == 'register' ? 'active' : '' }}">
                            <form method="POST" action="{{ route('register') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="register_username" class="form-label fw-semibold">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="register_username" name="username"
                                            value="{{ old('username') }}" placeholder="Pilih username" required>
                                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="register_email" class="form-label fw-semibold">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="register_email" name="email"
                                            value="{{ old('email') }}" placeholder="Masukkan email" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="register_password" class="form-label fw-semibold">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="register_password" name="password"
                                            placeholder="Buat password" required>
                                        <span class="input-group-text toggle-password" data-target="register_password" style="cursor: pointer;"><i class="bi bi-eye"></i></span>
                                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="register_password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="register_password_confirmation" name="password_confirmation"
                                            placeholder="Konfirmasi password" required>
                                        <span class="input-group-text toggle-password" data-target="register_password_confirmation" style="cursor: pointer;"><i class="bi bi-eye"></i></span>
                                    </div>
                                </div>
                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg">Daftar</button>
                                </div>
                            </form>
                            <p class="text-center text-muted small mt-3">Sudah punya akun? 
                                <button type="button" class="form-switch-btn" data-target-form="login">Masuk di sini</button>
                            </p>
                        </div>

                        {{-- Form Login --}}
                        <div id="login-section" class="form-section {{ $defaultActiveTab == 'login' ? 'active' : '' }}">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="login_username" class="form-label fw-semibold">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="login_username" name="username"
                                            value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="login_password" class="form-label fw-semibold">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="login_password" name="password"
                                            placeholder="Masukkan password" required>
                                        <span class="input-group-text toggle-password" data-target="login_password" style="cursor: pointer;">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg">Masuk</button>
                                </div>
                            </form>
                            <p class="text-center text-muted small mt-3">Belum punya akun? 
                                <button type="button" class="form-switch-btn" data-target-form="register">Daftar di sini</button>
                            </p>
                        </div>
                        
                        <div class="text-center mt-5">
                            <p class="text-muted small">&copy; {{ date('Y') }} Cipta Asa Nawasena. All Rights Reserved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const formTitle = document.getElementById('form-title');
            const formSubtitle = document.getElementById('form-subtitle');
            const registerSection = document.getElementById('register-section');
            const loginSection = document.getElementById('login-section');
            const togglePasswordButtons = document.querySelectorAll('.toggle-password');
            const formSwitchButtons = document.querySelectorAll('.form-switch-btn');

            // Initial state based on PHP variable
            const defaultTab = "{{ $defaultActiveTab }}";
            if (defaultTab === 'login') {
                showLoginForm();
            } else {
                showRegisterForm();
            }

            // Function to show Login Form
            function showLoginForm() {
                formTitle.textContent = 'Selamat Datang Kembali!';
                formSubtitle.textContent = 'Silakan masuk untuk melanjutkan.';
                registerSection.classList.remove('active');
                loginSection.classList.add('active');
            }

            // Function to show Register Form
            function showRegisterForm() {
                formTitle.textContent = 'Ayo Bergabung!';
                formSubtitle.textContent = 'Silakan mendaftar untuk membuat akun baru.';
                loginSection.classList.remove('active');
                registerSection.classList.add('active');
            }

            // Toggle password visibility
            togglePasswordButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.dataset.target;
                    const passwordInput = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    icon.classList.toggle('bi-eye');
                    icon.classList.toggle('bi-eye-slash');
                });
            });

            // Switch between forms
            formSwitchButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetForm = this.dataset.targetForm;
                    if (targetForm === 'login') {
                        showLoginForm();
                    } else if (targetForm === 'register') {
                        showRegisterForm();
                    }
                });
            });

            // Handle old input for form switching after validation errors
            // This is crucial for remembering which form was active after a redirect back
            @if($errors->any())
                // We assume if there are any validation errors, the form should be displayed.
                // We rely on the `defaultActiveTab` passed from the controller, which
                // tries to infer whether the error came from login or register attempt.
                const activeTabFromController = "{{ $defaultActiveTab }}";
                if (activeTabFromController === 'login') {
                    showLoginForm();
                } else {
                    showRegisterForm();
                }
            @endif
        });
    </script>
</body>

</html>