@extends('layouts.admin')
@section('title', 'Kelola Pengguna & Karyawan')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Akun -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Akun Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Rina Teknisi" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Email Login</label>
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="rina@antiquenetwork.id" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Role / Hak Akses</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="karyawan">Karyawan (Teknisi / CS)</option>
                            <option value="admin">Admin (Akses Penuh)</option>
                            <option value="pelanggan">Pelanggan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Password Awal</label>
                        <input type="password" name="password" class="form-control form-control-sm" placeholder="Minimal 6 karakter" required>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">Simpan Akun</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Pengguna -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Nama & Email</th>
                            <th>Role</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </td>
                                <td>
                                    @php
                                        $badge = match($user->role) {
                                            'admin'    => 'bg-danger',
                                            'karyawan' => 'bg-primary',
                                            default    => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ ucfirst($user->role) }}</span>
                                </td>
                                <td class="text-end pe-3">
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUser{{ $user->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    @if($user->id !== Auth::id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Akun (Di Luar Tabel) -->
@foreach($users as $user)
    @include('partials.modal_form', [
        'id'     => 'editUser' . $user->id,
        'title'  => 'Edit Akun: ' . $user->name,
        'action' => route('admin.users.update', $user),
        'method' => 'PUT',
        'body'   => '
            <div class="mb-2">
                <label class="form-label small">Nama Lengkap</label>
                <input type="text" name="name" class="form-control form-control-sm" value="'.e($user->name).'" required>
            </div>
            <div class="mb-2">
                <label class="form-label small">Email Login</label>
                <input type="email" name="email" class="form-control form-control-sm" value="'.e($user->email).'" required>
            </div>
            <div class="mb-2">
                <label class="form-label small">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="karyawan" '.($user->role == 'karyawan' ? 'selected' : '').'>Karyawan</option>
                    <option value="admin" '.($user->role == 'admin' ? 'selected' : '').'>Admin</option>
                    <option value="pelanggan" '.($user->role == 'pelanggan' ? 'selected' : '').'>Pelanggan</option>
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label small">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="form-control form-control-sm">
            </div>'
    ])
@endforeach
@endsection
