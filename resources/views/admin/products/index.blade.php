@extends('layouts.admin')
@section('title', 'Kelola Produk & Harga')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama paket..." value="{{ request('search') }}">
        <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-secondary">Cari</button>
    </form>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
        <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Banner</th>
                    <th>Nama Paket & Kategori</th>
                    <th>Tarif Per Wilayah</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="ps-3">
                            @if($product->gambar)
                                <img src="{{ asset('storage/' . $product->gambar) }}" width="60" height="45" class="rounded object-fit-cover">
                            @else
                                <span class="badge bg-light text-muted border">No Image</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $product->nama_produk }}</div>
                            <span class="badge bg-info text-dark">{{ $product->category->nama_kategori ?? '-' }}</span>
                        </td>
                        <td class="small">
                            @foreach($regions as $reg)
                                @php $p = $product->prices->firstWhere('region_id', $reg->id); @endphp
                                <span class="d-inline-block me-2 mb-1 badge bg-light text-dark border">
                                    {{ $reg->nama_wilayah }}: <strong>Rp {{ number_format($p->harga ?? 0, 0, ',', '.') }}</strong>
                                </span>
                            @endforeach
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $product->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus paket ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data paket produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit Produk (Di Luar Tabel) -->
@foreach($products as $product)
    <div class="modal fade" id="modalEdit{{ $product->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="modal-content bg-white shadow border-0">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Paket: {{ $product->nama_produk }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    @include('partials.form_product', ['product' => $product])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="modal-content bg-white shadow border-0">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Paket Internet Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-start">
                @include('partials.form_product', ['product' => null])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection
