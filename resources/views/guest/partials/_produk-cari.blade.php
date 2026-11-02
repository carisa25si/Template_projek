{{-- Partial: form pencarian produk. Variabel: $slug, $cari --}}
<form action="{{ route('home') }}#products" method="GET" style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
    @if ($slug)
        <input type="hidden" name="kategori" value="{{ $slug }}">
    @endif
    <input type="search" name="q" value="{{ $cari }}" placeholder="Cari produk..." aria-label="Cari produk"
           style="flex:1;min-width:200px;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font:inherit">
    <button type="submit" class="btn btn-sm">Cari</button>
</form>
