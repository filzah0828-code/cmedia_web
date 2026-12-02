@extends('layouts.public')

@section('title', 'Riwayat Pengajuan - Antique Network')

@section('header_hero')
    @include('partials.navbar_public')
@endsection

@section('content')
<div class="container py-3 py-md-4">
    @include('partials.alerts')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-cmedia-blue mb-0">Riwayat Pengajuan Pemasangan Saya</h5>
            <a href="{{ route('catalog.index') }}#katalog" class="btn btn-sm bg-cmedia-blue text-white fw-semibold d-none d-sm-inline-block">
                <i class="bi bi-plus-lg me-1"></i> Ajukan Baru
            </a>
        </div>

        <!-- Tampilan Tabel (Khusus Layar Tablet & Desktop) -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Paket Layanan</th>
                        <th>Wilayah</th>
                        <th>Alamat Pemasangan</th>
                        <th class="pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $reg)
                        @php
                            $badge = match ($reg->status) {
                                'Baru' => 'bg-warning text-dark',
                                'Diproses' => 'bg-info text-dark',
                                'Terpasang' => 'bg-success',
                                'Batal' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 small text-muted">{{ $reg->created_at->format('d M Y, H:i') }}</td>
                            <td class="fw-bold text-cmedia-blue">{{ $reg->product->nama_produk ?? '-' }}</td>
                            <td>{{ $reg->region->nama_wilayah ?? '-' }}</td>
                            <td class="small">{{ $reg->alamat_pemasangan }}</td>
                            <td class="pe-4"><span class="badge {{ $badge }}">{{ $reg->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Anda belum memiliki riwayat pengajuan pemasangan. <a href="{{ route('catalog.index') }}" class="fw-semibold">Pilih paket sekarang</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tampilan Kartu Rapi (Khusus Layar HP agar Tidak Terpotong) -->
        <div class="d-md-none p-3 bg-light">
            @forelse($registrations as $reg)
                @php
                    $badge = match ($reg->status) {
                        'Baru' => 'bg-warning text-dark',
                        'Diproses' => 'bg-info text-dark',
                        'Terpasang' => 'bg-success',
                        'Batal' => 'bg-danger',
                        default => 'bg-secondary',
                    };
                @endphp
                <div class="card border-0 shadow-sm mb-3 rounded-3">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="small text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $reg->created_at->format('d M Y, H:i') }}</span>
                            <span class="badge {{ $badge }}">{{ $reg->status }}</span>
                        </div>
                        <h6 class="fw-bold text-cmedia-blue mb-1">{{ $reg->product->nama_produk ?? '-' }}</h6>
                        <div class="small fw-medium text-cmedia-pink mb-2">
                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $reg->region->nama_wilayah ?? '-' }}
                        </div>
                        <p class="small text-muted mb-0 bg-light p-2 rounded">
                            <strong>Alamat:</strong> {{ $reg->alamat_pemasangan }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-muted small">
                    Anda belum memiliki riwayat pengajuan pemasangan. <br>
                    <a href="{{ route('catalog.index') }}" class="btn btn-sm bg-cmedia-blue text-white mt-2">Pilih Paket Sekarang</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
