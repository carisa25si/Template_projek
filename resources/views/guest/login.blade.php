@extends('layouts.guest.app')

@section('title', 'Login')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <div class="eyebrow">Akun</div>
            <h1>Login</h1>
            <p class="sub">Masuk untuk membuka dashboard admin.</p>

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autofocus>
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
                <button type="submit" class="btn btn-block">Login</button>
            </form>

            <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
        </div>
    </div>
</section>
@endsection
