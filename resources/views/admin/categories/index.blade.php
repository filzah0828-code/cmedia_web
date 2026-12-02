@extends('layouts.admin')
@section('title', 'Kelola Kategori Layanan')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Kategori Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Gamer Pro" required>
                    </div>
                    <button class="btn btn-primary w-100">Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Nama Kategori</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $index => $cat)
                            <tr>
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $cat->nama_kategori }}</td>
                                <td class="text-end pe-3">
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}"><i class="bi bi-pencil"></i></button>
                                    <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>

                            @include('partials.modal_form', [
                                'id'     => 'editCat' . $cat->id,
                                'title'  => 'Edit Kategori',
                                'action' => route('admin.categories.update', $cat),
                                'method' => 'PUT',
                                'body'   => '<label class="form-label small">Nama Kategori</label>
                                             <input type="text" name="nama_kategori" class="form-control" value="'.e($cat->nama_kategori).'" required>'
                            ])
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
