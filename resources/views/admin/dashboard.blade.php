<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    @include('partials.navbar')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @include('partials.alerts')
                <div class="p-5 bg-white rounded-3 shadow-sm border-0">
                    <h2 class="fw-bold text-dark mb-3">Selamat Datang di Halaman Admin, {{ Auth::user()->name }}!</h2>
                    <p class="text-secondary">Ini adalah area administrator dilindungi auth guard sistem yang berhasil dilewati melalui autentikasi valid.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>