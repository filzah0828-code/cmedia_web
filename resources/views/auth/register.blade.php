<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Antique Network</title>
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

        .auth-stage {
            position: relative;
            width: 100%;
            max-width: 1000px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(21, 50, 166, 0.08);
            padding: 2rem 2rem;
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

        .btn-auth-dark {
            background-color: #1f2937;
            border-color: #1f2937;
            color: #ffffff;
            font-weight: 600;
            padding: 0.65rem;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .btn-auth-dark:hover {
            background-color: #1532a6;
            border-color: #1532a6;
            color: #ffffff;
        }

        .illust-left {
            position: absolute;
            left: 20px;
            bottom: 20px;
            width: 240px;
            z-index: 1;
            pointer-events: none;
        }

        .illust-right {
            position: absolute;
            right: 10px;
            bottom: 20px;
            width: 265px;
            z-index: 1;
            pointer-events: none;
        }
    </style>
</head>

<body>

    <div class="auth-stage">
        @include('partials.auth_illustration')

        <!-- Kartu Register Tengah -->
        <div class="auth-card">
            <div class="text-center mb-4">
                <a href="{{ route('catalog.index') }}" class="d-inline-block mb-2">
                    <img src="{{ asset('images/logo-antique.jpeg') }}" alt="Antique Network" style="max-height: 44px;">
                </a>
                <h4 class="fw-bold text-dark mb-1">Buat Akun Baru</h4>
                <p class="text-muted small mb-0">Daftar sebagai pelanggan untuk mulai berlangganan</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama Lengkap -->
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-dark">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="form-control" placeholder="Nama lengkap sesuai KTP" required autofocus>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-dark">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="form-control" placeholder="nama@email.com" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" id="password" name="password"
                            class="form-control" placeholder="Minimal 6 karakter" required>
                        <button class="btn btn-outline-secondary border-start-0 border-secondary-subtle bg-white text-muted toggle-pw"
                            type="button" data-target="password" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-semibold text-dark">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control" placeholder="Ulangi password" required>
                        <button class="btn btn-outline-secondary border-start-0 border-secondary-subtle bg-white text-muted toggle-pw"
                            type="button" data-target="password_confirmation" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Tombol Daftar -->
                <button type="submit" class="btn btn-auth-dark w-100 mb-3">
                    Daftar Sekarang
                </button>
            </form>

            <div class="d-flex justify-content-between align-items-center small text-muted mt-3 pt-2 border-top">
                <a href="{{ route('catalog.index') }}" class="text-decoration-none text-muted">
                    <i class="bi bi-arrow-left me-1"></i>Beranda
                </a>
                <div>
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-bold text-dark text-decoration-none">Login</a>
                </div>
            </div>
        </div>

        @include('partials.auth_illustration')
    </div>

    <script>
        document.querySelectorAll('.toggle-pw').forEach(btn => {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                const isPw = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPw ? 'text' : 'password');
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            });
        });
    </script>
</body>

</html>
