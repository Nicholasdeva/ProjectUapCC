<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun - InventarisKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-sm-5">
                        <div class="text-center mb-4">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width: 48px; height: 48px; background: #101b35; color: #fff; font-size: 1.4rem;">
                                <i class="bi bi-boxes"></i>
                            </span>
                            <h1 class="h4 fw-bold mb-1">Buat Akun Baru</h1>
                            <p class="text-muted small mb-0">Daftar sebagai petugas gudang InventarisKu</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-medium">Nama Lengkap</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama lengkap" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label fw-medium">Username</label>
                                <input id="username" type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Huruf, angka, atau underscore" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-medium">Password</label>
                                <input id="password" type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                            </div>

                            <button type="submit" class="btn w-100 text-white fw-semibold py-2" style="background: #101b35;">
                                <i class="bi bi-person-plus me-1"></i> Daftar
                            </button>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
