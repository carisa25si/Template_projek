@extends('layouts.admin.app')

@section('title', 'Edit Produk')
@section('subtitle', 'CRUD Eloquent · perubahan langsung tampil di halaman Guest')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('katalog.update', $katalog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.katalog._form', ['katalog' => $katalog])
            <a href="{{ route('katalog.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Perbarui</button>
        </form>
    </div>
</div>
@endsection
