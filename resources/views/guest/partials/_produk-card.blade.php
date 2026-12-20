{{-- Partial: satu kartu produk. Variabel: $item (model Katalog, relasi kategori & images sudah di-eager load) --}}
@php($urls = $item->allImageUrls())
<article class="product-card">
    <div class="product-image" data-gallery>
        @foreach ($urls as $idx => $url)
            <img src="{{ $url }}"
                 alt="{{ $item->nama }} ({{ $idx + 1 }})"
                 class="gallery-slide {{ $idx === 0 ? 'active' : '' }}"
                 data-index="{{ $idx }}">
        @endforeach

        @if ($item->label)
            <span class="tag {{ $item->label === 'Baru' ? 'new' : '' }}">{{ $item->label }}</span>
        @endif

        @if (count($urls) > 1)
            <span class="gallery-count" data-gallery-count>1/{{ count($urls) }}</span>
            <button type="button" class="gallery-nav prev" data-gallery-prev aria-label="Gambar sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="gallery-nav next" data-gallery-next aria-label="Gambar berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
            <div class="gallery-dots">
                @foreach ($urls as $idx => $url)
                    <button type="button" class="gallery-dot {{ $idx === 0 ? 'active' : '' }}" data-gallery-dot="{{ $idx }}" aria-label="Gambar {{ $idx + 1 }}"></button>
                @endforeach
            </div>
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
