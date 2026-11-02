@extends('layouts.admin.app')

@section('title', 'Kategori')
@section('subtitle', 'CRUD dengan Query Builder (leftJoin ke jumlah produk di tabel katalogs)')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
            <form action="{{ route('kategori.index') }}" method="GET" class="d-flex gap-2">
                <input type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Cari nama / slug...">
                <button class="btn btn-light border" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('kategori.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Kategori</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>#</th><th>Gambar</th><th>Nama</th><th>Slug</th><th class="text-center">Jumlah produk</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($kategoris as $k)
                    <tr>
                        <td>{{ $kategoris->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($k->gambar_url)
                                <img src="{{ $k->gambar_url }}" alt="{{ $k->nama }}" width="56" height="42" style="object-fit:cover;border-radius:6px">
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $k->nama }}<div class="small text-secondary fw-normal">{{ $k->deskripsi }}</div></td>
                        <td><code>{{ $k->slug }}</code></td>
                        <td class="text-center"><span class="badge text-bg-secondary">{{ $k->jumlah_produk }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-sm btn-success" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm(@js('Hapus kategori ' . $k->nama . '?'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada kategori.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $kategoris->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
