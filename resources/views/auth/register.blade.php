<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi UMKM - SIG Batik Pesindon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/chili-spice.css') }}">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-chili-deep text-white text-center py-4 px-3">
                    <h4 class="fw-bold mb-1">Pendaftaran Anggota UMKM Batik</h4>
                    <p class="small text-chili-soft mb-0">Kampung Batik Pesindon Pekalongan</p>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf
                        <h6 class="fw-bold text-chili-primary mb-3">1. Data Pemilik Usaha</h6>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap Pemilik</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Aktif</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kata Sandi (Min. 8 Karakter)</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Konfirmasi Kata Sandi</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <h6 class="fw-bold text-chili-primary mt-2 mb-3">2. Identitas Toko / Showroom</h6>
                        <div class="mb-3">
                            <label class="form-label">Nama Toko / Galeri Batik</label>
                            <input type="text" name="nama_toko" value="{{ old('nama_toko') }}" class="form-control" placeholder="Contoh: Batik Tulis Pesindon Jaya" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp Aktif</label>
                            <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}" class="form-control" placeholder="081234567890" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap di Kampung Batik Pesindon</label>
                            <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-chili w-100 py-2 mt-2">Ajukan Pendaftaran UMKM</button>
                    </form>

                    <div class="text-center small mt-3">
                        Sudah memiliki akun terverifikasi? <a href="{{ route('login') }}" class="text-chili-primary fw-bold text-decoration-none">Login di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>