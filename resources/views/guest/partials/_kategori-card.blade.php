{{-- Partial: satu kartu kategori. Variabel: $kategori (objek dari Query Builder) --}}
<a href="{{ route('home', ['kategori' => $kategori->slug]) }}#products" class="category-card">
    <img src="{{ $kategori->gambar_url ?: asset('guestassets/images/joymaker.png') }}" alt="{{ $kategori->nama }}">
    <div class="category-label">
        <small>{{ $kategori->deskripsi ?: $kategori->jumlah_produk . ' produk' }}</small>
        <h3>{{ $kategori->nama }}</h3>
    </div>
</a>
