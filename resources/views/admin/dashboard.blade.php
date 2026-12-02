@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Total Paket</span>
                <h2 class="fw-bold text-primary mb-0 mt-1">{{ $totalProduk }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Area Wilayah</span>
                <h2 class="fw-bold text-info mb-0 mt-1">{{ $totalWilayah }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Kategori</span>
                <h2 class="fw-bold text-success mb-0 mt-1">{{ $totalKategori }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Pendaftar Baru</span>
                <h2 class="fw-bold text-warning mb-0 mt-1">{{ $totalDaftarBaru }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">5 Pendaftaran Pelanggan Terbaru</h6>
        <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Pelanggan</th>
                    <th>No. WA</th>
                    <th>Paket & Wilayah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentRegs as $reg)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $reg->nama_pelanggan }}</td>
                        <td>{{ $reg->no_wa }}</td>
                        <td>{{ $reg->product->nama_produk ?? '-' }} <span class="text-muted small">({{ $reg->region->nama_wilayah ?? '-' }})</span></td>
                        <td><span class="badge bg-primary">{{ $reg->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada pendaftaran masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
