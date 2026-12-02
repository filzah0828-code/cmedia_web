@extends('layouts.admin')
@section('title', 'Data Pendaftaran Pelanggan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Pelanggan</th>
                    <th>No. WhatsApp</th>
                    <th>Paket & Wilayah</th>
                    <th>Alamat Pemasangan</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $reg)
                    @php
                        // Format otomatis nomor WA pelanggan (08xx -> 628xx)
                        $waClean = preg_replace('/[^0-9]/', '', $reg->no_wa);
                        if (str_starts_with($waClean, '0')) {
                            $waClean = '62' . substr($waClean, 1);
                        }

                        $paketNama = $reg->product->nama_produk ?? '-';
                        $wilayahNama = $reg->region->nama_wilayah ?? '-';

                        $pesanFollowUp = "Halo Kak *{$reg->nama_pelanggan}*, kami dari tim *Antique Network* ingin mengonfirmasi pendaftaran pemasangan internet:\n\n"
                                       . "• Paket: *{$paketNama}*\n"
                                       . "• Wilayah: {$wilayahNama}\n"
                                       . "• Alamat: {$reg->alamat_pemasangan}\n"
                                       . "• Status Saat Ini: *{$reg->status}*\n\n"
                                       . "Mohon konfirmasi waktu yang tepat untuk jadwal survey / pemasangan teknisi kami. Terima kasih.";

                        $statusColor = match($reg->status) {
                            'Baru'      => 'border-primary text-primary',
                            'Diproses'  => 'border-warning text-dark',
                            'Terpasang' => 'border-success text-success',
                            'Batal'     => 'border-danger text-danger',
                            default     => ''
                        };
                    @endphp
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold">{{ $reg->nama_pelanggan }}</div>
                            <small class="text-muted">{{ $reg->created_at->format('d M Y, H:i') }}</small>
                        </td>
                        <td class="text-nowrap">
                            <div class="d-flex align-items-center gap-2">
                                <span>{{ $reg->no_wa }}</span>
                                <a href="https://wa.me/{{ $waClean }}?text={{ urlencode($pesanFollowUp) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-success py-0 px-2"
                                   title="Follow-Up Pelanggan via WhatsApp">
                                    <i class="bi bi-whatsapp"></i> Chat
                                </a>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $paketNama }}</div>
                            <span class="badge bg-light text-dark border">{{ $wilayahNama }}</span>
                        </td>
                        <td class="small">{{ $reg->alamat_pemasangan }}</td>
                        <td>
                            <form action="{{ route('admin.registrations.update', $reg) }}" method="POST">
                                @csrf @method('PUT')
                                <select name="status" class="form-select form-select-sm fw-semibold {{ $statusColor }}" onchange="this.form.submit()">
                                    @foreach(['Baru', 'Diproses', 'Terpasang', 'Batal'] as $st)
                                        <option value="{{ $st }}" {{ $reg->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="text-end pe-3">
                            <form action="{{ route('admin.registrations.destroy', $reg) }}" method="POST" onsubmit="return confirm('Hapus data pendaftaran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data pendaftaran pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
