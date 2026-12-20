{{-- Field form produk (dipakai create & edit). $katalog = model Eloquent atau null --}}
<div class="row g-3">
    <div class="col-md-6">
        <label for="nama" class="form-label">Nama produk <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $katalog?->nama) }}"
               class="form-control @error('nama') is-invalid @enderror">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $katalog?->kategori_id) == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($kategoris->isEmpty())
            <div class="form-text text-danger">Belum ada kategori. <a href="{{ route('kategori.create') }}">Buat kategori dulu</a>.</div>
        @endif
    </div>
    <div class="col-md-4">
        <label for="tipe" class="form-label">Tipe</label>
        <input type="text" id="tipe" name="tipe" value="{{ old('tipe', $katalog?->tipe) }}"
               class="form-control @error('tipe') is-invalid @enderror" placeholder="mis. Tas, Footwear">
        @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $katalog?->harga) }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_coret" class="form-label">Harga coret (Rp)</label>
        <input type="number" id="harga_coret" name="harga_coret" min="0" value="{{ old('harga_coret', $katalog?->harga_coret) }}"
               class="form-control @error('harga_coret') is-invalid @enderror">
        @error('harga_coret') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Opsional, harus lebih besar dari harga.</div>
    </div>
    <div class="col-md-4">
        <label for="label" class="form-label">Label</label>
        <select id="label" name="label" class="form-select @error('label') is-invalid @enderror">
            <option value="">Tanpa label</option>
            @foreach (\App\Models\Katalog::LABEL as $l)
                <option value="{{ $l }}" @selected(old('label', $katalog?->label) === $l)>{{ $l }}</option>
            @endforeach
        </select>
        @error('label') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label for="gambar_url" class="form-label">URL gambar (opsional)</label>
        <input type="url" id="gambar_url" name="gambar_url" value="{{ old('gambar_url', $katalog?->gambar_url) }}"
               class="form-control @error('gambar_url') is-invalid @enderror" placeholder="https://...">
        @error('gambar_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="images" class="form-label">Upload Gambar Produk (Multiple File)</label>
        <input type="file" id="images" name="images[]" multiple accept="image/*"
               class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
        <div class="form-text">Bisa pilih lebih dari 1 gambar sekaligus. Format: JPG, JPEG, PNG, WEBP (maks. 2 MB per file).</div>
        @error('images') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        @error('images.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

        @if ($katalog && $katalog->images->isNotEmpty())
            <div class="mt-3">
                <div class="form-label mb-2">Gambar tersimpan saat ini (centang untuk menghapus):</div>
                <div class="d-flex flex-wrap gap-3">
                    @foreach ($katalog->images as $img)
                        <label class="border rounded p-2 text-center bg-light" style="cursor:pointer;width:110px">
                            <img src="{{ $img->url() }}" alt="{{ $katalog->nama }}" class="rounded mb-2" style="width:90px;height:75px;object-fit:cover">
                            <div class="form-check d-flex justify-content-center align-items-center gap-1 m-0">
                                <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="form-check-input m-0">
                                <span class="small text-danger">Hapus</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
<hr>
