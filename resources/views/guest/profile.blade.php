@extends('layouts.guest.app')

@section('title', $tab === 'settings' ? 'Settings' : 'My Profile')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="profile-card">
            <div class="profile-card-head">
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:1px solid var(--line)">
                <div>
                    <h1 style="font-size:28px;margin-bottom:2px">{{ $user->name }}</h1>
                    <div style="color:var(--muted);font-size:14px">{{ $user->email }}</div>
                    <span class="profile-role-badge">{{ $user->role ?? 'guest' }}</span>
                    <div style="color:var(--muted);font-size:12px;margin-top:6px">Last login: {{ $lastLogin ?? '-' }}</div>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="avatar">Update Photo Profile</label>
                    <input type="file" id="avatar" name="avatar" accept="image/*" class="form-control @error('avatar') is-invalid @enderror">
                    @error('avatar')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password Baru (opsional)</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                </div>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px">
                    <button type="submit" class="btn">Simpan Perubahan</button>
                    <a href="{{ route('home') }}" class="btn" style="background:var(--ink)">Kembali ke Home</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
