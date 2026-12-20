@extends('layouts.admin.app')

@section('title', $tab === 'settings' ? 'Settings' : 'My Profile')
@section('subtitle', 'Informasi akun dan pengaturan pengguna')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-body text-center">
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" width="88" height="88" class="rounded-circle object-fit-cover border mb-3">
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <div class="text-secondary small mb-2">{{ $user->email }}</div>
                <span class="badge-soft bg-soft-blue">{{ $user->role ?? 'guest' }}</span>
                <hr class="my-3">
                <div class="text-start small text-secondary">
                    <div class="mb-1"><strong>Last Login:</strong></div>
                    <div>{{ $lastLogin ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-body">
                <h5 class="fw-bold mb-3">{{ $tab === 'settings' ? 'Pengaturan Akun' : 'Detail Profil' }}</h5>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="avatar" class="form-label">Update Photo Profile</label>
                        <input type="file" id="avatar" name="avatar" accept="image/*" class="form-control @error('avatar') is-invalid @enderror">
                        <div class="form-text">Format: JPG, JPEG, PNG, WEBP (maks. 2 MB).</div>
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-2">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
