@extends('layouts.admin')
@section('title', 'Kelola Area Wilayah')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Wilayah Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.regions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">Nama Wilayah</label>
                        <input type="text" name="nama_wilayah" class="form-control" placeholder="Contoh: Bengkalis" required>
                    </div>
                    <button class="btn btn-primary w-100">Simpan Wilayah</button>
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
                            <th>Nama Wilayah</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($regions as $index => $region)
                            <tr>
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $region->nama_wilayah }}</td>
                                <td class="text-end pe-3">
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editReg{{ $region->id }}"><i class="bi bi-pencil"></i></button>
                                    <form action="{{ route('admin.regions.destroy', $region) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus wilayah ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>

                            @include('partials.modal_form', [
                                'id'     => 'editReg' . $region->id,
                                'title'  => 'Edit Wilayah',
                                'action' => route('admin.regions.update', $region),
                                'method' => 'PUT',
                                'body'   => '<label class="form-label small">Nama Wilayah</label>
                                             <input type="text" name="nama_wilayah" class="form-control" value="'.e($region->nama_wilayah).'" required>'
                            ])
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
