{{-- REFERENSI TEMPLATE (Dasher / Bootstrap 5): bagian Tables -> .table, .table-hover, .table-responsive, .btn-sm (aksi), pagination
     File template: public/adminassets/scss/theme/components/_table.scss, _button.scss, _card.scss --}}
@extends('layouts.admin.app')

@section('title', 'Data Kategori')
@section('subtitle', 'List data seluruh kategori (Query Builder)')

@section('content')
<nav aria-label="breadcrumb" class="d-none d-md-inline-block">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door"></i></a></li>
        <li class="breadcrumb-item active" aria-current="page">Kategori</li>
    </ol>
</nav>

<div class="d-flex justify-content-between w-100 flex-wrap mb-4">
    <div class="mb-3 mb-lg-0">
        <h1 class="h4">Data Kategori</h1>
        <p class="mb-0 text-secondary">List data seluruh kategori</p>
    </div>
    <div>
        <a href="{{ route('categories.create') }}" class="btn btn-success text-white"><i class="bi bi-plus-lg me-1"></i> Tambah Kategori</a>
    </div>
</div>

<form method="GET" action="{{ route('categories.index') }}" class="d-flex gap-2 mb-3" style="max-width: 440px">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau slug...">
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
    @if (request('q'))
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>

<div class="panel">
    <div class="table-responsive">
        <table id="table-category" class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Post</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataCategory as $item)
                    <tr>
                        <td>{{ $dataCategory->firstItem() + $loop->index }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->slug }}</td>
                        {{-- posts_count berasal dari LEFT JOIN + COUNT di controller --}}
                        <td><span class="badge-soft bg-soft-green">{{ $item->posts_count }}</span></td>
                        {{-- Query Builder mengembalikan string biasa, jadi diubah ke Carbon dulu --}}
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('categories.edit', $item->id) }}" class="btn btn-info btn-sm text-white">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </a>
                            <form action="{{ route('categories.destroy', $item->id) }}" method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $dataCategory->links() }}</div>
@endsection
