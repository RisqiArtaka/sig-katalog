<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem - SIG Batik Pesindon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/chili-spice.css') }}">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-chili-deep text-white text-center py-4 px-3">
                    <h4 class="fw-bold mb-1">SIG-Katalog Batik Pesindon</h4>
                    <p class="small text-chili-soft mb-0">Portal Pengurus Paguyuban & Pemilik UMKM</p>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger small">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@pesindon.id" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" placeholder="********" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">Ingat sesi saya</label>
                        </div>
                        <button type="submit" class="btn btn-chili w-100 py-2">Masuk ke Dashboard</button>
                    </form>

                    <hr class="my-4">
                    <div class="text-center small">
                        Pengrajin / Pemilik Toko Batik Pesindon? <br>
                        <a href="{{ route('register') }}" class="text-chili-primary fw-bold text-decoration-none">Daftar Akun UMKM Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>