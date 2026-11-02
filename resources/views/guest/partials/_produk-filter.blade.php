{{-- Partial: filter kategori + kotak cari. Variabel: $kategoris, $slug, $cari --}}
<div class="filters" role="group" aria-label="Filter produk">
    <a href="{{ route('home', array_filter(['q' => $cari])) }}#products" class="filter-btn {{ $slug ? '' : 'active' }}">Semua</a>
    @foreach ($kategoris as $k)
        <a href="{{ route('home', array_filter(['kategori' => $k->slug, 'q' => $cari])) }}#products"
           class="filter-btn {{ $slug === $k->slug ? 'active' : '' }}">{{ $k->nama }}</a>
    @endforeach
</div>
