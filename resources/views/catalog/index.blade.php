@extends('layouts.public')

@push('styles')
    <style>
        .card-paket {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-radius: 14px;
            overflow: hidden;
        }

        .card-paket:hover {
            transform: translateY(-5px);
        }
    </style>
@endpush

@section('header_hero')
    <div class="position-relative border-bottom bg-light"
        style="background: linear-gradient(180deg, rgba(238,242,249,0.92) 0%, rgba(244,246,251,0.95) 100%);">
        <div class="position-absolute start-0 top-0 w-100 h-100"
            style="background-image: url('{{ asset('images/bg-teknisi.jpeg') }}'); background-size: cover; background-position: center 30%; filter: grayscale(100%); opacity: 0.14; pointer-events: none; z-index: 1;">
        </div>

        <div class="position-relative" style="z-index: 2;">
            @include('partials.navbar_public')
            <div class="container mt-2">@include('partials.alerts')</div>

            <!-- Hero Section -->
            <section class="pt-3 pt-lg-5 pb-0">
                <div class="container">
                    <div class="row align-items-end g-4">
                        <div class="col-lg-6 text-center text-lg-start pb-lg-5">
                            <span class="badge rounded-pill bg-danger bg-opacity-10 text-cmedia-pink px-3 py-2 mb-3">
                                100% Fiber Optic & Unlimited Tanpa FUP
                            </span>
                            <h1 class="fw-bold text-cmedia-blue fs-1 mb-3">Internet Cepat & Stabil dari Antique Network</h1>
                            <p class="text-muted mb-4">
                                Pilih lokasi wilayah pemasangan Anda di bawah ini untuk mengecek ketersediaan jaringan dan
                                tarif paket terbaru.
                            </p>

                            <form action="{{ route('catalog.index') }}#katalog" method="GET"
                                class="bg-white p-2 rounded-4 shadow-sm border mx-auto mx-lg-0" style="max-width: 520px;">
                                <div class="d-flex align-items-center px-2 py-1">
                                    <i class="bi bi-geo-alt-fill text-cmedia-blue fs-5 me-2"></i>
                                    <select name="wilayah" onchange="this.form.submit()"
                                        class="form-select border-0 shadow-none fw-medium">
                                        <option value="">-- Pilih Wilayah Pemasangan --</option>
                                        @foreach ($regions as $region)
                                            <option value="{{ $region->id }}"
                                                {{ $selectedRegion == $region->id ? 'selected' : '' }}>
                                                {{ $region->nama_wilayah }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-6 text-center">
                            <img src="{{ asset('images/cowotampan.png') }}" alt="Teknisi Antique Network" class="img-fluid"
                                style="max-height: 410px;">
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@section('content')
    <!-- Katalog Section -->
    <section id="katalog" class="py-5">
        <div class="container">
            @if (!$activeRegion)
                <div class="card border-0 shadow-sm text-center py-5 px-3 mx-auto" style="max-width: 650px;">
                    <div class="card-body">
                        <i class="bi bi-map display-4 text-cmedia-blue mb-3 d-block"></i>
                        <h4 class="fw-bold">Silakan Pilih Wilayah Terlebih Dahulu</h4>
                        <p class="text-muted mb-4">Setiap area cakupan jaringan Antique Network memiliki penyesuaian tarif
                            dan paket layanan yang berbeda.</p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @forelse($regions as $reg)
                                <a href="{{ route('catalog.index', ['wilayah' => $reg->id]) }}#katalog"
                                    class="btn btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-geo-alt me-1"></i> {{ $reg->nama_wilayah }}
                                </a>
                            @empty
                                <span class="text-muted small">Belum ada wilayah terdaftar di database.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm p-3 p-md-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <span class="text-muted small d-block">Wilayah Terpilih:</span>
                            <h5 class="fw-bold text-cmedia-blue mb-0"><i class="bi bi-geo-alt-fill me-1"></i>
                                {{ $activeRegion->nama_wilayah }}</h5>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('cart.index') }}" class="btn btn-sm btn-warning fw-semibold">
                                <i class="bi bi-cart3 me-1"></i> Keranjang ({{ count(session('cart', [])) }})
                            </a>
                            <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-outline-secondary">Ganti
                                Wilayah</a>
                        </div>
                    </div>
                    <hr class="my-2">
                    <div class="mt-2">
                        <label class="fw-bold small text-uppercase text-secondary d-block mb-2">Filter Kategori
                            Layanan:</label>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('catalog.index', ['wilayah' => $selectedRegion, 'kategori' => 0]) }}#katalog"
                                class="btn btn-sm rounded-pill px-3 {{ $selectedCategory == 0 ? 'btn-dark' : 'btn-outline-secondary' }}">Semua
                                Paket</a>
                            @foreach ($categories as $cat)
                                <a href="{{ route('catalog.index', ['wilayah' => $selectedRegion, 'kategori' => $cat->id]) }}#katalog"
                                    class="btn btn-sm rounded-pill px-3 {{ $selectedCategory == $cat->id ? 'btn-dark' : 'btn-outline-secondary' }}">{{ $cat->nama_kategori }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse($products as $product)
                        @php $hargaWilayah = $product->prices->first()->harga ?? 0; @endphp
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card card-paket border-0 shadow-sm h-100 d-flex flex-column">
                                @if ($product->gambar)
                                    <img src="{{ asset('storage/' . $product->gambar) }}"
                                        class="card-img-top object-fit-cover" style="height: 180px;">
                                @else
                                    <div class="bg-primary bg-opacity-10 text-cmedia-blue d-flex align-items-center justify-content-center"
                                        style="height: 180px;">
                                        <i class="bi bi-router display-3"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column flex-grow-1">
                                    <span
                                        class="badge bg-info text-dark align-self-start mb-2">{{ $product->category->nama_kategori ?? 'Internet' }}</span>
                                    <h5 class="fw-bold mb-2">{{ $product->nama_produk }}</h5>
                                    <p class="text-muted small flex-grow-1">
                                        {{ $product->deskripsi ?? 'Koneksi fiber optic cepat dan stabil.' }}</p>
                                    <hr>
                                    <div class="mb-3">
                                        <span class="text-muted small d-block">Biaya Langganan Wilayah
                                            {{ $activeRegion->nama_wilayah }}</span>
                                        <h3 class="fw-bold text-cmedia-blue mb-0">
                                            Rp {{ number_format($hargaWilayah, 0, ',', '.') }}<small
                                                class="fs-6 text-muted fw-normal">/bln</small>
                                        </h3>
                                    </div>

                                    @auth
                                        @if (Auth::user()->role === 'pelanggan')
                                            <form action="{{ route('cart.add') }}" method="POST" class="mt-2">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="region_id" value="{{ $selectedRegion }}">
                                                <button type="submit" class="btn text-white bg-cmedia-blue w-100 fw-semibold">
                                                    <i class="bi bi-cart-plus me-1"></i> Masukkan Keranjang
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary w-100" disabled>Login sebagai Pelanggan untuk
                                                Mendaftar</button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 fw-semibold">Login
                                            Pelanggan untuk Daftar</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning text-center py-4">
                                Belum ada paket dengan tarif aktif pada wilayah
                                <strong>{{ $activeRegion->nama_wilayah }}</strong>.
                            </div>
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </section>

    <!-- Section Kami Siap Membantu -->
    <section id="bantuan" class="py-5 bg-white border-top">
        <div class="container py-2">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-6">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-sm-6">
                            <div class="rounded-4 overflow-hidden shadow-sm mb-3"
                                style="height: 200px; background: linear-gradient(135deg, #1641b5, #0dcaf0);">
                                <div
                                    class="h-100 d-flex flex-column justify-content-center align-items-center text-white p-4 text-center">
                                    <i class="bi bi-router display-3 mb-2"></i>
                                    <div class="fw-bold">Koneksi Fiber Stabil</div>
                                    <small class="opacity-75">Unlimited Tanpa FUP</small>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm p-4 rounded-4">
                                <a href="#katalog"
                                    class="text-decoration-none small fw-semibold mb-1 text-cmedia-pink d-inline-block">Lihat
                                    Layanan →</a>
                                <div class="fw-bold fs-4 text-cmedia-blue text-nowrap">Rp. 100.000,- <span
                                        class="fs-6 fw-normal text-muted">/bln</span></div>
                                <small class="text-muted">Paket Home Basic Terjangkau</small>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 position-relative">
                            <div class="position-absolute top-50 start-0 translate-middle d-none d-sm-flex flex-column align-items-center justify-content-center rounded-circle text-white shadow"
                                style="width: 86px; height: 86px; background-color: #f01869; z-index: 10; line-height: 1.15;">
                                <span style="font-size: 11px;">Paket</span>
                                <strong style="font-size: 15px;">HEMAT</strong>
                            </div>
                            <div class="rounded-4 overflow-hidden shadow-sm d-flex flex-column justify-content-center align-items-center text-center p-4 bg-light border"
                                style="min-height: 320px;">
                                <i class="bi bi-headset display-1 text-cmedia-blue mb-3"></i>
                                <h5 class="fw-bold text-cmedia-blue">Layanan Responsif</h5>
                                <p class="text-muted small mb-0">Tim teknisi lokal siap melayani pemasangan & perbaikan
                                    jaringan di area Batu Belah dan sekitarnya.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="fw-semibold small mb-1 text-cmedia-pink">Get started</div>
                    <h2 class="fw-bold mb-3 text-cmedia-blue">Kami Siap Membantu</h2>
                    <p class="text-muted mb-4" style="line-height: 1.7;">
                        Punya pertanyaan seputar paket internet atau area jangkauan ODP? Di sini Anda dapat memilih paket
                        sesuai wilayah, mengecek syarat berlangganan, atau langsung terhubung dengan tim <strong>Antique
                            Network</strong> melalui WhatsApp Center.
                    </p>
                    <div class="d-flex flex-column gap-3">
                        <a href="https://www.facebook.com/share/1CYkcZdNry/?mibextid=wwXIfr" target="_blank"
                            class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border text-decoration-none fw-semibold text-cmedia-blue">
                            <span
                                class="rounded-circle bg-cmedia-blue text-white d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 38px; height: 38px;"><i class="bi bi-facebook"></i></span>
                            <span>Antique Network (Facebook Resmi)</span>
                        </a>
                        <a href="https://wa.me/6285280559996" target="_blank"
                            class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border text-decoration-none fw-semibold text-cmedia-blue">
                            <span
                                class="rounded-circle bg-cmedia-blue text-white d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 38px; height: 38px;"><i class="bi bi-telephone-fill"></i></span>
                            <span>0852 8055 9996 (WA Center & Gangguan)</span>
                        </a>
                        <a href="#faqAntique"
                            class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border text-decoration-none fw-semibold text-cmedia-blue">
                            <span
                                class="rounded-circle bg-cmedia-blue text-white d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 38px; height: 38px;"><i class="bi bi-question-lg"></i></span>
                            <span>FAQs – Syarat & Ketentuan Berlangganan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.faq_lokasi')
@endsection
