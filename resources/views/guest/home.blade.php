@extends('guest.layout')

@section('title', 'Home')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold text-primary">Selamat Datang di Portal Utama</h1>
    <p class="col-md-12 fs-4 text-secondary">Aplikasi management system berbasis Laravel dengan pembatasan hak akses guest dan administrator.</p>
    <hr class="my-4">
    @guest
        <a class="btn btn-primary btn-lg px-4 me-2" href="{{ route('login') }}" role="button">Masuk Akun</a>
        <a class="btn btn-outline-secondary btn-lg px-4" href="{{ route('register') }}" role="button">Daftar Baru</a>
    @else
        <a class="btn btn-success btn-lg px-4" href="{{ route('admin.dashboard') }}" role="button">Kembali ke Dashboard</a>
    @endguest
</div>
@endsection