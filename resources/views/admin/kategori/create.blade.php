@extends('layouts.admin.app')

@section('title', 'Tambah Kategori')
@section('subtitle', 'CRUD Query Builder')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            @include('admin.kategori._form', ['kategori' => null])
            <a href="{{ route('kategori.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
        </form>
    </div>
</div>
@endsection
