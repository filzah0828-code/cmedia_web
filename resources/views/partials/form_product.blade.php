<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Nama Paket</label>
        <input type="text" name="nama_produk" class="form-control" value="{{ $product->nama_produk ?? '' }}" placeholder="Contoh: Antique Home 30 Mbps" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Kategori</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ ($product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">Deskripsi / Spesifikasi Kecepatan</label>
        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Unlimited tanpa FUP, Free Instalasi">{{ $product->deskripsi ?? '' }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">{{ isset($product) ? 'Ganti Gambar Banner (Opsional)' : 'Upload Gambar Banner' }}</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <hr class="my-1">
        <strong class="small text-primary">Atur Tarif per Wilayah (Rp) — Isi 0 jika paket tidak tersedia di wilayah tersebut</strong>
    </div>
    @foreach($regions as $reg)
        @php
            $nominal = isset($product) ? ($product->prices->firstWhere('region_id', $reg->id)->harga ?? 0) : 0;
        @endphp
        <div class="col-md-4">
            <label class="form-label small">{{ $reg->nama_wilayah }}</label>
            <input type="number" name="harga[{{ $reg->id }}]" class="form-control form-control-sm" value="{{ $nominal }}" required>
        </div>
    @endforeach
</div>
