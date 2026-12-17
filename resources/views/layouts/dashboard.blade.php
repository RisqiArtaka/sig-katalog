<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - SIG Batik Pesindon')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/chili-spice.css') }}">
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar-dashboard collapse p-3" id="sidebarMenu">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom border-secondary">
                <span class="fw-bold fs-5 text-white">SIG <span class="text-chili-soft">Pesindon</span></span>
            </div>

            <div class="mb-3" style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 168, 150, 0.18); border-radius: 8px; padding: 12px 14px;">
                <small class="text-white-50 d-block" style="font-size: 0.75rem;">Masuk sebagai:</small>
                <div class="fw-semibold text-white lh-sm mt-1 mb-2" style="font-size: 0.92rem;">{{ Auth::user()->name }}</div>
                <span class="badge bg-chili-primary d-block text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em; padding: 6px 10px; border-radius: 6px;">
                    {{ Auth::user()->role }}
                </span>
            </div>

            <ul class="nav flex-column">
                @if(Auth::user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}" href="{{ route('admin.umkm.index') }}">
                            <i class="bi bi-person-check me-2"></i> Validasi UMKM
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                            <i class="bi bi-tags me-2"></i> Kategori Batik
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                            <i class="bi bi-shield-check me-2"></i> Moderasi Katalog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.informations.*') ? 'active' : '' }}" href="{{ route('admin.informations.index') }}">
                            <i class="bi bi-megaphone me-2"></i> Informasi Publik
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('umkm.dashboard') ? 'active' : '' }}" href="{{ route('umkm.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('umkm.profile.*') ? 'active' : '' }}" href="{{ route('umkm.profile.edit') }}">
                            <i class="bi bi-shop me-2"></i> Profil & Lokasi Peta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('umkm.products.*') ? 'active' : '' }}" href="{{ route('umkm.products.index') }}">
                            <i class="bi bi-box-seam me-2"></i> Katalog Produk Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('umkm.events.*') ? 'active' : '' }}" href="{{ route('umkm.events.index') }}">
                            <i class="bi bi-calendar-event me-2"></i> Informasi & Event
                        </a>
                    </li>
                @endif

                <li class="nav-item mt-3 pt-3 border-top border-secondary">
                    <a class="nav-link" href="{{ route('public.index') }}" target="_blank">
                        <i class="bi bi-box-arrow-up-right me-2"></i> Lihat Web Publik
                    </a>
                </li>
                <li class="nav-item mt-1">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent text-chili-soft">
                            <i class="bi bi-box-arrow-left me-2"></i> Keluar (Logout)
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-3 d-md-none">
                <span class="fw-bold text-chili-deep">SIG Batik Pesindon</span>
                <button class="btn btn-chili btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                    <i class="bi bi-list"></i> Menu
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@stack('scripts')
</body>
</html>