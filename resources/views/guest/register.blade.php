@extends('layouts.guest.app')

@section('title', 'Register')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <div class="eyebrow">Akun baru</div>
            <h1>Register</h1>
            <p class="sub">Buat akun untuk masuk ke dashboard.</p>

            <form action="{{ route('register.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" autofocus>
                    @error('name')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-text">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-block">Register</button>
            </form>

            <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
</section>
@endsection
