@extends('layouts.public')

@section('title', 'Keranjang Pemasangan - Antique Network')

@section('header_hero')
    @include('partials.navbar_public')
@endsection

@section('content')
<dpetiv class="container py-3 py-md-4">
    @include('partials.alerts')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="fw-bold text-cmedia-blue mb-0"><i class="bi bi-cart3 me-2"></i>Keranjang Layanan</h4>
        <a href="{{ route('catalog.index') }}#katalog" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Tambah Paket Lain
        </a>
    </div>

    @if (empty($cart))
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <i class="bi bi-cart-x display-3 text-muted mb-3 d-block"></i>
                <p class="text-muted mb-3">Keranjang pemasangan Anda masih kosong.</p>
                <a href="{{ route('catalog.index') }}#katalog" class="btn bg-cmedia-blue text-white btn-sm px-4 fw-semibold">Lihat Katalog Paket</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <!-- Daftar Paket di Keranjang -->
            <div class="col-lg-7">
                <!-- Tampilan Tabel (Desktop & Tablet) -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3 d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Paket & Wilayah</th>
                                    <th>Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th>Subtotal</th>
                                    <th class="pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart as $key => $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-cmedia-blue">{{ $item['nama_produk'] }}</div>
                                            <small class="text-cmedia-pink"><i class="bi bi-geo-alt-fill"></i> {{ $item['nama_wilayah'] }}</small>
                                        </td>
                                        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $item['qty'] }}</td>
                                        <td class="fw-bold">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                                        <td class="text-end pe-4">
                                            <form action="{{ route('cart.remove', $key) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total Rincian:</th>
                                    <th colspan="2" class="text-cmedia-blue fs-6">Rp {{ number_format($total, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Tampilan Kartu (Khusus Layar HP agar Tidak Terpotong) -->
                <div class="d-md-none mb-3">
                    @foreach ($cart as $key => $item)
                        <div class="card border-0 shadow-sm rounded-3 mb-2">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-bold text-cmedia-blue">{{ $item['nama_produk'] }}</div>
                                        <small class="text-cmedia-pink d-block mb-2"><i class="bi bi-geo-alt-fill"></i> {{ $item['nama_wilayah'] }}</small>
                                    </div>
                                    <form action="{{ route('cart.remove', $key) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                                    <span class="text-muted">Rp {{ number_format($item['harga'], 0, ',', '.') }} × {{ $item['qty'] }}</span>
                                    <span class="fw-bold text-cmedia-blue fs-6">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="card border-0 bg-white shadow-sm rounded-3 p-3 d-flex flex-row justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Total Rincian:</span>
                        <span class="fw-bold text-cmedia-blue fs-5">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Info Ketentuan Pemasangan Baru -->
                <div class="alert alert-info border-0 shadow-sm rounded-4 small mb-0">
                    <div class="fw-bold mb-1"><i class="bi bi-info-circle-fill me-1"></i> Catatan Pemasangan Baru:</div>
                    <ul class="mb-0 ps-3">
                        <li>Pemasangan baru dikenakan <strong>Biaya Sewa Modem</strong> (Rp 250.000 untuk area Batu Belah dsk, atau Rp 350.000 untuk area Sungai Tonang & Muara Jalai).</li>
                        <li>Gratis kabel fiber optik maksimal <strong>100 meter</strong> dari ODP (kelebihan kabel Rp 1.500/meter).</li>
                        <li>Sistem <strong>Pascabayar</strong> (jatuh tempo setiap tanggal 9) dan wajib melampirkan <strong>Foto KTP</strong> di WhatsApp setelah checkout.</li>
                    </ul>
                </div>
            </div>

            <!-- Form Data Pelanggan & Checkout WA -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 px-4 fw-bold text-cmedia-blue">Data Pemasangan & Checkout</div>
                    <div class="card-body p-4">
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Lengkap Pelanggan (Sesuai KTP)</label>
                                <input type="text" name="nama_pelanggan" class="form-control"
                                    value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nomor WhatsApp Aktif</label>
                                <input type="tel" name="no_wa" class="form-control"
                                    placeholder="Contoh: 081234567890" required>
                                <div class="form-text" style="font-size: 11px;">Nomor ini akan didaftarkan sebagai kontak resmi pelayanan & laporan gangguan.</div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Alamat Lengkap Pemasangan</label>
                                <textarea name="alamat_pemasangan" rows="3" class="form-control"
                                    placeholder="Dusun, RT/RW, Desa, patokan rumah..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                                <i class="bi bi-whatsapp me-1"></i> Checkout & Kirim Rincian ke WA
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</dpetiv>
@endsection
