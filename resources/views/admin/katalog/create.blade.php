@extends('layouts.admin.app')

@section('title', 'Tambah Produk')
@section('subtitle', 'CRUD Eloquent · produk akan tampil di halaman Guest')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('katalog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.katalog._form', ['katalog' => null])
            <a href="{{ route('katalog.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
        </form>
    </div>
</div>
@endsection
