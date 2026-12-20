@extends('layouts.admin.app')

@section('title', 'Produk Katalog')
@section('subtitle', 'CRUD dengan Eloquent ORM (relasi belongsTo Kategori)')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
            <form action="{{ route('katalog.index') }}" method="GET" class="d-flex gap-2">
                <input type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Cari produk / tipe / kategori...">
                <button class="btn btn-light border" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <div class="d-flex gap-2">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-light border"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Guest</a>
                <a href="{{ route('katalog.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Produk</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>#</th><th>Gambar</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Label</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($katalogs as $p)
                    <tr>
                        <td>{{ $katalogs->firstItem() + $loop->index }}</td>
                        <td>
                            @php($jumlahFoto = $p->images->count())
                            @if ($jumlahFoto > 0 || $p->gambar_url)
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $p->primaryImageUrl() }}" alt="{{ $p->nama }}" width="48" height="48" style="object-fit:cover;border-radius:6px">
                                    @if ($jumlahFoto > 1)
                                        <span class="badge text-bg-secondary">+{{ $jumlahFoto - 1 }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $p->nama }}<div class="small text-secondary fw-normal">{{ $p->tipe }}</div></td>
                        <td><span class="badge text-bg-light border">{{ $p->kategori->nama }}</span></td>
                        <td>
                            {{ $p->harga_rupiah }}
                            @if ($p->harga_coret_rupiah)
                                <div class="small text-secondary text-decoration-line-through">{{ $p->harga_coret_rupiah }}</div>
                            @endif
                        </td>
                        <td>{{ $p->label ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('katalog.edit', $p) }}" class="btn btn-sm btn-success" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('katalog.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm(@js('Hapus produk ' . $p->nama . '?'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada produk.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $katalogs->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
