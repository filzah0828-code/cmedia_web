<header class="pt-2 pb-2 sticky-top" style="z-index: 1030;">
    <div class="container">
        <!-- Baris Sosmed & Power By (Desktop) -->
        <div class="d-none d-lg-flex justify-content-between align-items-center py-2 px-1 small">
            <div class="d-flex gap-3 fs-6">
                <a href="https://www.facebook.com/share/1CYkcZdNry/?mibextid=wwXIfr" target="_blank" class="text-cmedia-blue"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/antiquenetwork?avpt=eG56Mzc0cmxhczdo" target="_blank" class="text-cmedia-blue"><i class="bi bi-instagram"></i></a>
                <a href="https://wa.me/6285280559996" target="_blank" class="text-cmedia-blue"><i class="bi bi-whatsapp"></i></a>
            </div>
            <div class="fw-semibold text-cmedia-blue">Power By <span class="text-cmedia-pink">CMedia Nusantara</span></div>
        </div>

        <!-- Navbar Utama -->
        <div class="bg-white rounded shadow-sm border">
            <div class="row g-0 align-items-stretch">
                <!-- Kolom Logo & Kontrol Mobile -->
                <div class="col-lg-3 d-flex align-items-center justify-content-between px-3 px-lg-4 py-2 border-end">
                    <a href="{{ route('catalog.index') }}">
                        <img src="{{ asset('images/logo-antique.jpeg') }}" alt="Antique Network" style="max-height: 50px; width: auto;">
                    </a>

                    <!-- Tombol Cepat Mobile (Keranjang + Akun + Hamburger) -->
                    <div class="d-flex align-items-center gap-2 d-lg-none">
                        @if (Auth::check() && Auth::user()->role === 'pelanggan')
                            @php $totalItem = collect(session('cart', []))->sum('qty'); @endphp
                            <a href="{{ route('cart.index') }}" class="text-cmedia-blue position-relative p-1" title="Keranjang">
                                <i class="bi bi-cart3 fs-4"></i>
                                @if ($totalItem > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 9px;">{{ $totalItem }}</span>
                                @endif
                            </a>
                        @endif

                        @auth
                            @if (Auth::user()->role === 'pelanggan')
                                <a href="{{ route('catalog.history') }}" class="text-cmedia-blue p-1" title="Riwayat Saya"><i class="bi bi-person-check-fill fs-4"></i></a>
                            @else
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm bg-cmedia-blue text-white fw-semibold px-2 py-1" style="font-size: 11px;">Panel</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="text-cmedia-blue p-1" title="Login"><i class="bi bi-person-circle fs-4"></i></a>
                        @endauth

                        <button class="btn border-0 p-1 text-cmedia-blue" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuAntique" aria-controls="menuAntique">
                            <i class="bi bi-list fs-1"></i>
                        </button>
                    </div>
                </div>

                <!-- Menu Kanan (Desktop) & Drawer Putih Bersih (Mobile) -->
                <div class="col-lg-9 offcanvas-lg offcanvas-end d-lg-flex flex-column" tabindex="-1" id="menuAntique">
                    <!-- Header Drawer Mobile -->
                    <div class="offcanvas-header d-lg-none px-4 py-3 border-bottom bg-light justify-content-between align-items-center">
                        <img src="{{ asset('images/logo-antique.jpeg') }}" alt="Antique Network" style="max-height: 38px;">
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" data-bs-target="#menuAntique" aria-label="Close"></button>
                    </div>

                    <!-- Isi Menu -->
                    <div class="offcanvas-body p-0 d-flex flex-column flex-grow-1">
                        <!-- Baris Atas Desktop (Submenu Pink & Akun) -->
                        <div class="px-4 py-2 border-bottom d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 small bg-light bg-lg-transparent">
                            <div class="d-none d-lg-flex gap-4 fw-medium">
                                <a href="{{ route('catalog.index') }}#katalog" class="text-cmedia-pink text-decoration-none">Home Basic</a>
                                <a href="{{ route('catalog.index') }}#katalog" class="text-cmedia-pink text-decoration-none">Sewa Modem</a>
                                <a href="{{ route('catalog.index') }}#lokasi" class="text-cmedia-pink text-decoration-none">Area Layanan</a>
                            </div>

                            <!-- Info Akun (Tampil di Atas pada HP & di Kanan Atas pada Desktop) -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between justify-content-lg-end gap-3 fw-semibold py-1 py-lg-0">
                                @auth
                                    @if (Auth::user()->role === 'pelanggan')
                                        <a href="{{ route('catalog.history') }}" class="text-cmedia-blue text-decoration-none"><i class="bi bi-clock-history me-1"></i> Riwayat Saya</a>
                                    @else
                                        <a href="{{ route('admin.dashboard') }}" class="text-cmedia-blue text-decoration-none"><i class="bi bi-speedometer2 me-1"></i> Panel {{ ucfirst(Auth::user()->role) }}</a>
                                    @endif
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button class="btn btn-link btn-sm text-danger text-decoration-none p-0 fw-semibold">
                                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                                        </button>
                                    </form>
                                @else
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('login') }}" class="text-cmedia-blue text-decoration-none"><i class="bi bi-person me-1"></i> Login</a>
                                        <span class="text-muted">|</span>
                                        <a href="{{ route('register') }}" class="text-cmedia-pink text-decoration-none">Daftar Akun</a>
                                    </div>
                                @endauth
                            </div>
                        </div>

                        <!-- Baris Bawah Desktop (Menu Utama + Keranjang + Helpdesk) -->
                        <div class="d-flex flex-column flex-lg-row align-items-stretch justify-content-between flex-grow-1">
                            <!-- Navigasi Utama -->
                            <nav class="d-flex flex-column flex-lg-row align-items-lg-center gap-0 gap-lg-4 px-4 py-2 fw-semibold small text-uppercase">
                                <a href="{{ route('catalog.index') }}" class="text-cmedia-blue text-decoration-none py-2 border-bottom border-lg-0">Home</a>
                                <a href="{{ route('catalog.index') }}#katalog" class="text-cmedia-blue text-decoration-none py-2 border-bottom border-lg-0 nav-close-mobile">Paket Internet</a>
                                <a href="{{ route('catalog.index') }}#bantuan" class="text-cmedia-blue text-decoration-none py-2 border-bottom border-lg-0 nav-close-mobile">Support</a>
                                <a href="{{ route('catalog.index') }}#faqAntique" class="text-cmedia-blue text-decoration-none py-2 border-bottom border-lg-0 nav-close-mobile">Syarat & Ketentuan</a>
                                <a href="{{ route('catalog.index') }}#lokasi" class="text-cmedia-blue text-decoration-none py-2 nav-close-mobile">Lokasi</a>
                            </nav>

                            <!-- Submenu Layanan (Khusus Mobile agar Tersusun Rapi) -->
                            <div class="d-flex d-lg-none flex-column px-4 py-2 bg-light border-top border-bottom small fw-semibold gap-2">
                                <span class="text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Layanan Cepat</span>
                                <a href="{{ route('catalog.index') }}#katalog" class="text-cmedia-pink text-decoration-none nav-close-mobile"><i class="bi bi-wifi me-2"></i>Home Basic</a>
                                <a href="{{ route('catalog.index') }}#katalog" class="text-cmedia-pink text-decoration-none nav-close-mobile"><i class="bi bi-router me-2"></i>Sewa Modem</a>
                                <a href="{{ route('catalog.index') }}#lokasi" class="text-cmedia-pink text-decoration-none nav-close-mobile"><i class="bi bi-geo-alt me-2"></i>Area Layanan</a>
                            </div>

                            <!-- Keranjang Desktop & Tombol Help Desk -->
                            <div class="d-flex flex-column flex-lg-row align-items-stretch ms-lg-auto mt-auto mt-lg-0 p-3 p-lg-0 gap-2 gap-lg-0">
                                @if (Auth::check() && Auth::user()->role === 'pelanggan')
                                    @php $totalItem = collect(session('cart', []))->sum('qty'); @endphp
                                    <div class="d-none d-lg-flex align-items-center px-3 border-start position-relative">
                                        <a href="{{ route('cart.index') }}" class="text-cmedia-blue position-relative p-2" title="Keranjang">
                                            <i class="bi bi-cart3 fs-4"></i>
                                            @if ($totalItem > 0)
                                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">{{ $totalItem }}</span>
                                            @endif
                                        </a>
                                        @if ($totalItem > 0 && !request()->routeIs('cart.index'))
                                            <div class="gelembung-cart">Pesan di sini</div>
                                        @endif
                                    </div>
                                @endif

                                <!-- Tombol Help Desk (Teks Putih Jelas) -->
                                <a href="https://wa.me/6285280559996?text={{ urlencode('Halo Help Desk Antique Network, saya butuh bantuan informasi layanan.') }}" target="_blank"
                                    class="btn-helpdesk-nav text-white text-decoration-none d-flex align-items-center justify-content-center gap-3 px-4 py-3 rounded-3 rounded-lg-0">
                                    <i class="bi bi-telephone-fill fs-4 text-white"></i>
                                    <div style="line-height: 1.2;">
                                        <div class="text-white" style="font-size: 10px; opacity: 0.85;">HELP DESK</div>
                                        <div class="fw-bold text-white" style="font-size: 15px;">0852 8055 9996</div>
                                    </div>
                                </a>

                                <!-- Sosmed Mobile -->
                                <div class="d-flex d-lg-none justify-content-center gap-4 pt-2 pb-1 fs-5">
                                    <a href="https://www.facebook.com/share/1CYkcZdNry/?mibextid=wwXIfr" target="_blank" class="text-cmedia-blue"><i class="bi bi-facebook"></i></a>
                                    <a href="https://www.instagram.com/antiquenetwork?avpt=eG56Mzc0cmxhczdo" target="_blank" class="text-cmedia-blue"><i class="bi bi-instagram"></i></a>
                                    <a href="https://wa.me/6285280559996" target="_blank" class="text-cmedia-blue"><i class="bi bi-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
