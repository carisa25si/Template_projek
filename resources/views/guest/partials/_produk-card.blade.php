{{-- Partial: satu kartu produk. Variabel: $item (model Katalog, relasi kategori sudah di-eager load) --}}
<article class="product-card">
    <div class="product-image">
        <img src="{{ $item->gambar_url ?: asset('guestassets/images/joymaker.png') }}" alt="{{ $item->nama }}">
        @if ($item->label)
            <span class="tag {{ $item->label === 'Baru' ? 'new' : '' }}">{{ $item->label }}</span>
        @endif
        <button class="heart" aria-label="Favorit"><i class="fa-regular fa-heart"></i></button>
    </div>
    <div class="product-info">
        <div class="product-type">{{ $item->tipe ?: $item->kategori->nama }}</div>
        <h3 class="product-name">{{ $item->nama }}</h3>
        <div class="price">{{ $item->harga_rupiah }}
            @if ($item->harga_coret_rupiah)
                <span class="old-price">{{ $item->harga_coret_rupiah }}</span>
            @endif
        </div>
        <button class="add-btn">Tambah ke keranjang</button>
    </div>
</article>
