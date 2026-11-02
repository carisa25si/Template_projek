<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Colo Shop - toko fashion dan lifestyle online">
    <title>@yield('title', 'Joymaker') | Colo Shop</title>

    {{-- Start CSS --}}
    @include('layouts.guest.css')
    {{-- End CSS --}}
</head>
<body>
    {{-- Start Header --}}
    @include('layouts.guest.header')
    {{-- End Header --}}

    {{-- Flash data dari redirect()->with('success'/'error', ...) --}}
    @if (session('success') || session('error'))
        <div class="container flash-wrap">
            @if (session('success'))
                <div class="alert alert-success" role="alert"><i class="fa-solid fa-circle-check"></i> <span>{{ session('success') }}</span></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert"><i class="fa-solid fa-circle-exclamation"></i> <span>{{ session('error') }}</span></div>
            @endif
        </div>
    @endif

    {{-- Start Main Content --}}
    @yield('content')
    {{-- End Main Content --}}

    {{-- Start Footer --}}
    @include('layouts.guest.footer')
    {{-- End Footer --}}

    {{-- Start JS --}}
    @include('layouts.guest.js')
    {{-- End JS --}}
</body>
</html>
