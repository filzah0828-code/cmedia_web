<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Antique Network</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-antique.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        .login-stage {
            position: relative;
            width: 100%;
            max-width: 980px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(21, 50, 166, 0.08);
            padding: 2.25rem 2rem;
            position: relative;
            z-index: 2;
        }

        .input-group-text {
            background-color: #ffffff;
            border-right: 0;
            color: #6c757d;
        }

        .form-control {
            border-left: 0;
            padding-left: 0.25rem;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #ced4da;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(21, 50, 166, 0.15);
            border-radius: 0.375rem;
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #1532a6;
        }

        .btn-login-dark {
            background-color: #1f2937;
            border-color: #1f2937;
            color: #ffffff;
            font-weight: 600;
            padding: 0.65rem;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .btn-login-dark:hover {
            background-color: #1532a6;
            border-color: #1532a6;
            color: #ffffff;
        }

        .illust-left {
            position: absolute;
            left: 25px;
            bottom: 20px;
            width: 240px;
            z-index: 1;
            pointer-events: none;
        }

        .illust-right {
            position: absolute;
            right: 15px;
            bottom: 20px;
            width: 265px;
            z-index: 1;
            pointer-events: none;
        }
    </style>
</head>

<body>

    <div class="login-stage">

        @include('partials.auth_illustration')

        <!-- Kartu Login Tengah -->
        <div class="login-card">
            <div class="text-center mb-4">
                <a href="{{ route('catalog.index') }}" class="d-inline-block mb-3">
                    <img src="{{ asset('images/logo-antique.jpeg') }}" alt="Antique Network" style="max-height: 44px;">
                </a>
                <h4 class="fw-bold text-dark mb-1">Masuk ke Platform Kami</h4>
                <p class="text-muted small mb-0">Login Pelanggan, Admin, maupun Karyawan</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success py-2 px-3 small rounded-3">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-dark">Email Anda</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="form-control" placeholder="nama@email.com" required autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-dark">Password Anda</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="••••••••" required>
                        <button
                            class="btn btn-outline-secondary border-start-0 border-secondary-subtle bg-white text-muted"
                            type="button" id="togglePassword" tabindex="-1">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Back to Home -->
                <div class="d-flex justify-content-between align-items-center mb-4 small">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label text-muted" for="remember_me">Ingat saya</label>
                    </div>
                    <a href="{{ route('catalog.index') }}" class="text-decoration-none text-muted">
                        <i class="bi bi-arrow-left me-1"></i>Beranda
                    </a>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-login-dark w-100 mb-3">
                    Sign in
                </button>
            </form>

            <div class="text-center small text-muted mt-3 pt-2 border-top">
                Belum punya akun pelanggan?
                <a href="{{ route('register') }}" class="fw-bold text-dark text-decoration-none">Daftar akun</a>
            </div>
        </div>

        @include('partials.auth_illustration')
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('bi-eye');
            eyeIcon.classList.toggle('bi-eye-slash');
        });
    </script>
</body>

</html>
