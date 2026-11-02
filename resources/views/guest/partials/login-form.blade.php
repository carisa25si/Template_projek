<form action="{{ route('login.attempt') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="username" required autofocus>
        @error('email') <div class="invalid-text">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
        @error('password') <div class="invalid-text">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-block">Login</button>
</form>
