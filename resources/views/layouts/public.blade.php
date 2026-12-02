<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Antique Network')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-antique.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    @yield('header_hero')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white pt-5 pb-4 border-top mt-auto">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <h6 class="fw-bold text-cmedia-blue mb-3">Sekilas Antique Network</h6>
                    <p class="text-muted small mb-3" style="line-height: 1.7;">
                        Penyedia layanan internet fiber optik lokal (Power By CMedia Nusantara) yang melayani internet
                        rumah tangga dengan harga terjangkau dan teknisi cepat tanggap di wilayah Kampar.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/share/1CYkcZdNry/?mibextid=wwXIfr" target="_blank"
                            class="btn btn-sm btn-light text-cmedia-blue"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/antiquenetwork?avpt=eG56Mzc0cmxhczdo" target="_blank"
                            class="btn btn-sm btn-light text-cmedia-blue"><i class="bi bi-instagram"></i></a>
                        <a href="https://wa.me/6285280559996" target="_blank"
                            class="btn btn-sm btn-light text-cmedia-blue"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <h6 class="fw-bold text-cmedia-blue mb-3">Kontak Antique Network</h6>
                    <ul class="list-unstyled text-muted small d-flex flex-column gap-2">
                        <li class="d-flex gap-2"><i class="bi bi-geo-alt-fill text-cmedia-blue mt-1"></i><span>Jalan
                                Utama Dusun IV Desa Batu Belah (Samping Masjid At-Taqwa), Kec. Kampar, Riau</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-clock-fill text-cmedia-blue"></i><span>Layanan
                                Gangguan: 09.00 – 15.30 WIB</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-telephone-fill text-cmedia-blue"></i><span>0852 8055
                                9996</span></li>
                    </ul>
                </div>

                <div class="col-6 col-md-6 col-lg-2">
                    <h6 class="fw-bold text-cmedia-blue mb-3">Navigation</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('catalog.index') }}" class="text-secondary text-decoration-none">Home</a>
                        </li>
                        <li><a href="{{ route('catalog.index') }}#katalog"
                                class="text-secondary text-decoration-none">Paket Internet</a></li>
                        <li><a href="{{ route('catalog.index') }}#bantuan"
                                class="text-secondary text-decoration-none">Support</a></li>
                        <li><a href="{{ route('catalog.index') }}#faqAntique"
                                class="text-secondary text-decoration-none">Syarat & Ketentuan</a></li>
                        <li><a href="{{ route('login') }}" class="text-secondary text-decoration-none">Member Area</a>
                        </li>
                    </ul>
                </div>

                <div class="col-6 col-md-6 col-lg-3">
                    <h6 class="fw-bold text-cmedia-blue mb-3">Area Layanan</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('catalog.index') }}#katalog"
                                class="text-secondary text-decoration-none">Desa Batu Belah & Sekitarnya</a></li>
                        <li><a href="{{ route('catalog.index') }}#katalog"
                                class="text-secondary text-decoration-none">Desa Sungai Tonang</a></li>
                        <li><a href="{{ route('catalog.index') }}#katalog"
                                class="text-secondary text-decoration-none">Desa Muara Jalai</a></li>
                        <li><a href="https://maps.app.goo.gl/7Bq8VtJSAcFNTB4S9" target="_blank"
                                class="text-cmedia-blue fw-semibold text-decoration-none"><i class="bi bi-map me-1"></i>
                                Lihat di Google Maps</a></li>
                    </ul>
                </div>
            </div>

            <div
                class="border-top pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 text-center text-sm-start">
                <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
                    <img src="{{ asset('images/logo-antique.jpeg') }}" alt="Antique Network" style="max-height: 40px;">
                    <div class="vr d-none d-sm-block" style="height: 28px;"></div>
                    <div class="text-muted small" style="line-height: 1.4;">
                        <div>© {{ date('Y') }} All Right Reserved.</div>
                        <div>Power By <strong>CMedia Nusantara</strong></div>
                    </div>
                </div>
                <div class="d-flex gap-4 small">
                    <a href="{{ route('catalog.index') }}#faqAntique"
                        class="text-secondary text-decoration-none">Privacy</a>
                    <a href="https://maps.app.goo.gl/7Bq8VtJSAcFNTB4S9" target="_blank"
                        class="text-secondary text-decoration-none">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.nav-close-mobile').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                const hashIndex = href ? href.indexOf('#') : -1;

                // Jika link menuju section (#katalog, #bantuan, #lokasi, dll)
                if (hashIndex !== -1) {
                    const targetId = href.substring(hashIndex);
                    const targetEl = document.querySelector(targetId);

                    if (targetEl) {
                        e.preventDefault();
                        const menuEl = document.getElementById('menuAntique');
                        const bsOffcanvas = bootstrap.Offcanvas.getInstance(menuEl);

                        if (bsOffcanvas) {
                            // Tunggu laci menu benar-benar tertutup, baru scroll ke tujuan
                            menuEl.addEventListener('hidden.bs.offcanvas', function onHidden() {
                                menuEl.removeEventListener('hidden.bs.offcanvas', onHidden);
                                targetEl.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'start'
                                });
                            });
                            bsOffcanvas.hide();
                        } else {
                            targetEl.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>
