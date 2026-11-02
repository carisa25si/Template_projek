{{-- REFERENSI TEMPLATE (Dasher / Bootstrap 5): bagian Tables -> .table, .table-hover, .table-responsive, .btn-sm (aksi), pagination
     File template: public/adminassets/scss/theme/components/_table.scss, _button.scss, _card.scss --}}
@extends('layouts.admin.app')

@section('title', 'Data Post')
@section('subtitle', 'List data seluruh post (Eloquent ORM)')

@section('content')
<nav aria-label="breadcrumb" class="d-none d-md-inline-block">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door"></i></a></li>
        <li class="breadcrumb-item active" aria-current="page">Post</li>
    </ol>
</nav>

<div class="d-flex justify-content-between w-100 flex-wrap mb-4">
    <div class="mb-3 mb-lg-0">
        <h1 class="h4">Data Post</h1>
        <p class="mb-0 text-secondary">List data seluruh post</p>
    </div>
    <div>
        <a href="{{ route('posts.create') }}" class="btn btn-success text-white"><i class="bi bi-plus-lg me-1"></i> Tambah Post</a>
    </div>
</div>

<form method="GET" action="{{ route('posts.index') }}" class="d-flex gap-2 mb-3" style="max-width: 440px">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau kategori...">
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
    @if (request('q'))
        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>

<div class="panel">
    <div class="table-responsive">
        <table id="table-post" class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Post</th>
                    <th>Kategori</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPost as $item)
                    <tr>
                        <td>{{ $dataPost->firstItem() + $loop->index }}</td>
                        <td>{{ $item->title }}</td>
                        {{-- relasi Eloquent: $item->category dipanggil seperti properti --}}
                        <td><span class="badge-soft bg-soft-blue">{{ $item->category->name }}</span></td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('posts.edit', $item->id) }}" class="btn btn-info btn-sm text-white">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </a>
                            <form action="{{ route('posts.destroy', $item->id) }}" method="POST" style="display:inline"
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
                        <td colspan="5" class="text-center text-secondary py-4">Belum ada data post.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $dataPost->links() }}</div>
@endsection
