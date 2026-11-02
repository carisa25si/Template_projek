{{-- Partial: tombol halaman sebelumnya / berikutnya. Variabel: $paginator --}}
@if ($paginator->hasPages())
    <div style="display:flex;justify-content:center;align-items:center;gap:16px;margin-top:28px">
        @if ($paginator->onFirstPage())
            <span class="btn btn-sm" style="opacity:.4;pointer-events:none"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}#products" class="btn btn-sm"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</a>
        @endif

        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}#products" class="btn btn-sm">Berikutnya <i class="fa-solid fa-arrow-right"></i></a>
        @else
            <span class="btn btn-sm" style="opacity:.4;pointer-events:none">Berikutnya <i class="fa-solid fa-arrow-right"></i></span>
        @endif
    </div>
@endif
