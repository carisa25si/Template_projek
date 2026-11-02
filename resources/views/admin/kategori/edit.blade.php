@extends('layouts.admin.app')

@section('title', 'Edit Kategori')
@section('subtitle', 'CRUD Query Builder')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.kategori._form', ['kategori' => $kategori])
            <a href="{{ route('kategori.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Perbarui</button>
        </form>
    </div>
</div>
@endsection
