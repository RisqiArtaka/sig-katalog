<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIG-Katalog UMKM Batik Pesindon Pekalongan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/chili-spice.css') }}">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-chili-deep sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('public.index') }}">
                <span class="badge bg-chili-primary px-2 py-1">SIG</span>
                <span>Batik Pesindon</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav ms-auto gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.index') ? 'active fw-semibold text-chili-soft' : '' }}" href="{{ route('public.index') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i> Peta Lokasi SIG
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.katalog*') ? 'active fw-semibold text-chili-soft' : '' }}" href="{{ route('public.katalog') }}">
                            <i class="bi bi-grid-fill me-1"></i> Katalog Batik
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.informasi*') ? 'active fw-semibold text-chili-soft' : '' }}" href="{{ route('public.informasi') }}">
                            <i class="bi bi-newspaper me-1"></i> Informasi Paguyuban
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-chili-deep text-white py-4 mt-5">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-md-7">
                    <h6 class="fw-bold mb-1 text-chili-soft">SIG-Katalog UMKM Batik Pesindon</h6>
                    <p class="small text-white-50 mb-0">Platform Sistem Informasi Geografis Pemetaan dan Katalog Digital Paguyuban Pengrajin Kampung Batik Pesindon, Kota Pekalongan.</p>
                </div>
                <div class="col-md-5 text-md-end small text-white-50">
                    &copy; {{ date('Y') }} Paguyuban Kampung Batik Pesindon Pekalongan.
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>