<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Antique Network</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-antique.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        html,
        body {
            background-color: #f4f6fb;
            overflow-x: clip !important;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .sidebar {
            width: 260px;
            min-width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1532a6 0%, #0d2175 100%);
            transition: left 0.28s ease;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 11px 18px;
            border-radius: 10px;
            margin: 3px 12px;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .admin-main-area {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            z-index: 1045;
            backdrop-filter: blur(2px);
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .profile-pill-btn,
        .profile-pill-btn:hover,
        .profile-pill-btn:focus,
        .profile-pill-btn:active,
        .profile-pill-btn.show {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border-color: #e2e8f0 !important;
        }

        .profile-pill-btn:hover {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: -265px;
                top: 0;
                bottom: 0;
                z-index: 1050;
                overflow-y: auto;
            }

            .sidebar.show {
                left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Backdrop Mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleAdminSidebar(false)"></div>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        @include('partials.sidebar_admin')

        <!-- Area Konten Utama -->
        <div class="admin-main-area">
            <!-- Header Topbar Sticky -->
            <header
                class="bg-white border-bottom px-3 px-md-4 py-2 py-md-3 d-flex justify-content-between align-items-center sticky-top shadow-sm"
                style="z-index: 1030;">
                <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
                    <button class="btn btn-sm bg-cmedia-blue text-white d-lg-none px-2 py-1" type="button"
                        onclick="toggleAdminSidebar(true)" aria-label="Menu">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <h6 class="mb-0 fw-bold text-cmedia-blue text-truncate">@yield('title')</h6>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                    <a href="{{ route('catalog.index') }}" target="_blank"
                        class="btn btn-sm btn-outline-primary fw-semibold" title="Lihat Katalog Publik">
                        <i class="bi bi-box-arrow-up-right me-1"></i><span class="d-none d-sm-inline">Katalog
                            Publik</span>
                    </a>

                    <!-- Dropdown Akun Interaktif + Foto Profil -->
                    <div class="dropdown">
                        <button
                            class="btn profile-pill-btn btn-sm d-flex align-items-center gap-2 px-2 px-md-3 py-1 rounded-pill border shadow-sm dropdown-toggle"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profil"
                                    class="rounded-circle object-fit-cover border" style="width: 26px; height: 26px;">
                            @else
                                <span
                                    class="rounded-circle bg-cmedia-blue text-white d-inline-flex align-items-center justify-content-center fw-bold"
                                    style="width: 26px; height: 26px; font-size: 12px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="small fw-semibold text-dark d-none d-md-inline">{{ Auth::user()->name }}</span>
                            <span class="badge bg-cmedia-pink text-white"
                                style="font-size: 10px;">{{ ucfirst(Auth::user()->role) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2"
                            style="min-width: 225px;">
                            <li class="px-3 py-2 border-bottom d-flex align-items-center gap-2">
                                @if (Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profil"
                                        class="rounded-circle object-fit-cover border flex-shrink-0"
                                        style="width: 38px; height: 38px;">
                                @else
                                    <span
                                        class="rounded-circle bg-cmedia-blue text-white d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                        style="width: 38px; height: 38px; font-size: 15px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <div class="fw-bold small text-dark text-truncate">{{ Auth::user()->name }}</div>
                                    <div class="text-muted text-truncate" style="font-size: 11px;">
                                        {{ Auth::user()->email }}</div>
                                </div>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item small py-2" data-bs-toggle="modal"
                                    data-bs-target="#modalGantiFoto">
                                    <i class="bi bi-camera me-2 text-cmedia-pink"></i>Ganti Foto Profil
                                </button>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-cmedia-blue"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="{{ route('catalog.index') }}"
                                    target="_blank">
                                    <i class="bi bi-globe me-2 text-cmedia-blue"></i>Halaman Katalog
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-1">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item small py-2 text-danger fw-semibold">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="p-3 p-md-4 flex-grow-1">
                @include('partials.alerts')
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top text-center text-muted small py-3 px-3">
                © {{ date('Y') }} <strong>Antique Network</strong> • Power By <span
                    class="text-cmedia-pink fw-semibold">CMedia Nusantara</span>
            </footer>
        </div>
    </div>

    <!-- Modal Ganti Foto Profil -->
    <div class="modal fade" id="modalGantiFoto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-bold text-cmedia-blue">Ganti Foto Profil</h6>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.profile.avatar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body text-center pt-3">
                        <div class="mb-3">
                            <img id="previewAvatarImg"
                                src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('images/logo-antique.jpeg') }}"
                                alt="Preview" class="rounded-circle object-fit-cover border shadow-sm"
                                style="width: 96px; height: 96px;">
                        </div>
                        <input type="file" name="avatar" id="inputAvatarFile" accept="image/*"
                            class="form-control form-control-sm" required
                            onchange="document.getElementById('previewAvatarImg').src = window.URL.createObjectURL(this.files[0])">
                        <div class="form-text mt-1" style="font-size: 11px;">Format JPG, PNG, WebP (Maks. 2MB)</div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn bg-cmedia-blue text-white btn-sm fw-semibold px-3">Simpan
                            Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleAdminSidebar(forceState) {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!sidebar) return;

            const shouldShow = typeof forceState === 'boolean' ? forceState : !sidebar.classList.contains('show');
            sidebar.classList.toggle('show', shouldShow);
            if (backdrop) backdrop.classList.toggle('show', shouldShow);
        }
    </script>
    @stack('scripts')
</body>

</html>
