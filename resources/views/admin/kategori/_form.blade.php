{{-- Field form kategori (dipakai create & edit). $kategori = object dari Query Builder atau null --}}
<div class="mb-3">
    <label for="nama" class="form-label">Nama kategori <span class="text-danger">*</span></label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori?->nama) }}"
           class="form-control @error('nama') is-invalid @enderror" placeholder="mis. Women's">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @error('slug') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    <div class="form-text">Slug dibuat otomatis dari nama dan dipakai di URL filter halaman Guest.</div>
</div>
<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi singkat</label>
    <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $kategori?->deskripsi) }}"
           class="form-control @error('deskripsi') is-invalid @enderror" placeholder="mis. Koleksi terbaru">
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Tampil sebagai teks kecil di kartu kategori halaman Guest.</div>
</div>
<div class="mb-3">
    <label for="gambar_url" class="form-label">URL gambar</label>
    <input type="url" id="gambar_url" name="gambar_url" value="{{ old('gambar_url', $kategori?->gambar_url) }}"
           class="form-control @error('gambar_url') is-invalid @enderror" placeholder="https://...">
    @error('gambar_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
