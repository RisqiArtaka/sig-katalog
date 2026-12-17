@extends('layouts.public')

@section('title', 'Peta SIG & Katalog UMKM Batik Pesindon Pekalongan')

@section('content')
<!-- Hero Section -->
<section class="hero-pesindon py-5">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge badge-chili-soft rounded-pill fs-6 px-4 py-2 mb-3 shadow-sm">
                    <i class="bi bi-geo-alt-fill me-1"></i>Kampung Wisata Batik Pekalongan
                </span>
                <h1 class="display-5 fw-bold mb-3">Jelajahi Sentra Pengrajin Kampung Batik Pesindon</h1>
                <p class="lead text-white-50 mb-4">Temukan titik lokasi galeri batik secara presisi, navigasi rute langsung ke toko, serta telusuri katalog batik tulis dan cap asli Pekalongan.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#peta-interaktif" class="btn btn-chili btn-lg px-4">
                        <i class="bi bi-map-fill me-2"></i>Eksplorasi Peta SIG
                    </a>
                    <a href="{{ route('public.katalog') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-bag-fill me-2"></i>Lihat Katalog Produk
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="p-4 rounded-4 shadow-sm" style="background-color: rgba(56, 0, 10, 0.35); border: 1px solid rgba(255, 168, 150, 0.35);">
                            <h2 class="display-6 fw-bold mb-1 text-white">{{ $totalUmkm }}</h2>
                            <small class="text-chili-soft fw-semibold">UMKM Terverifikasi</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 shadow-sm" style="background-color: rgba(56, 0, 10, 0.35); border: 1px solid rgba(255, 168, 150, 0.35);">
                            <h2 class="display-6 fw-bold mb-1 text-white">{{ $totalProduk }}</h2>
                            <small class="text-chili-soft fw-semibold">Koleksi Batik</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Peta Interaktif SIG (GeoJSON) -->
<section id="peta-interaktif" class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
            <div>
                <h2 class="fw-bold text-chili-deep mb-1">Peta Persebaran Lokasi UMKM Batik Pesindon</h2>
                <p class="text-muted mb-0">Klik pada pin merah di peta untuk melihat profil toko, katalog produk, dan rute Google Maps.</p>
            </div>
            <span class="badge bg-chili-primary px-3 py-2 mt-2 mt-md-0">
                <i class="bi bi-geo-alt-fill me-1"></i> Kampung Batik Pesindon, Pekalongan
            </span>
        </div>

        <div class="card border-0 shadow-sm p-2 rounded-4">
            <div id="map-sig"></div>
        </div>
    </div>
</section>

<!-- Kategori Jenis Batik -->
<section class="py-4 bg-white">
    <div class="container">
        <h4 class="fw-bold text-chili-deep mb-3">Telusuri Berdasarkan Jenis Batik</h4>
        <div class="row g-3">
            @foreach($categories as $cat)
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('public.katalog', ['kategori' => $cat->id]) }}" class="text-decoration-none">
                        <div class="card card-batik h-100 p-3 text-center bg-chili-soft border-0">
                            <h6 class="fw-bold text-chili-deep mb-1">{{ $cat->nama_kategori }}</h6>
                            <small class="text-muted">{{ $cat->products_count }} Produk</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Produk Terbaru -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-chili-deep mb-0">Koleksi Batik Terbaru</h3>
            <a href="{{ route('public.katalog') }}" class="btn btn-outline-chili btn-sm">Lihat Semua Katalog &rarr;</a>
        </div>

        <div class="row g-4">
            @forelse($featuredProducts as $product)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card card-batik h-100 bg-white">
                        <div class="ratio ratio-4x3 bg-light">
                            @if($product->foto_produk)
                                <img src="{{ asset('storage/' . $product->foto_produk) }}" class="object-fit-cover" alt="{{ $product->nama_produk }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge badge-chili-soft w-fit mb-2">{{ $product->category->nama_kategori }}</span>
                            <h6 class="fw-bold text-dark mb-1">{{ Str::limit($product->nama_produk, 45) }}</h6>
                            <small class="text-muted mb-2"><i class="bi bi-shop me-1"></i>{{ $product->umkmProfile->nama_toko }}</small>
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-chili-primary">{{ $product->formatted_harga }}</span>
                                <a href="{{ route('public.produk.detail', $product->slug) }}" class="btn btn-chili btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-muted">Belum ada produk katalog yang ditampilkan.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Informasi & Event Paguyuban -->
@if($latestInformations->count() > 0)
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-chili-deep mb-0">Informasi & Event Paguyuban</h3>
            <a href="{{ route('public.informasi') }}" class="btn btn-outline-chili btn-sm">Semua Informasi & Event &rarr;</a>
        </div>
        <div class="row g-4">
            @foreach($latestInformations as $info)
                <div class="col-md-4">
                    <div class="card card-batik h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                @if($info->tipe === 'event')
                                    <span class="badge bg-chili-primary">Event Mendatang</span>
                                    <small class="text-success fw-semibold">{{ $info->attendingUmkms->count() }} UMKM Ikut</small>
                                @else
                                    <span class="badge badge-chili-soft">Berita</span>
                                    <small class="text-muted">{{ $info->created_at->translatedFormat('d F Y') }}</small>
                                @endif
                            </div>
                            <h5 class="fw-bold text-chili-deep mt-1">{{ $info->judul }}</h5>
                            @if($info->tipe === 'event')
                                <small class="text-dark d-block mb-2">
                                    <i class="bi bi-geo-alt-fill text-chili-primary"></i> {{ $info->lokasi_event }} &bull;
                                    {{ $info->tanggal_event?->translatedFormat('d M Y') }} ({{ $info->waktu_event }})
                                </small>
                            @endif
                            <p class="text-muted small">{{ Str::limit(strip_tags($info->konten), 110) }}</p>
                            <a href="{{ route('public.informasi.detail', $info->slug) }}" class="text-chili-primary fw-semibold text-decoration-none small mt-auto">
                                {{ $info->tipe === 'event' ? 'Lihat Jadwal & UMKM Peserta' : 'Baca Selengkapnya' }} &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const mapContainer = document.getElementById('map-sig');
    if (!mapContainer) return;

    if (typeof L === 'undefined') {
        mapContainer.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-danger fw-semibold">Pustaka peta gagal dimuat. Periksa koneksi internet Anda lalu muat ulang halaman.</div>';
        return;
    }

    // Inisialisasi Peta berpusat di Kampung Batik Pesindon, Pekalongan
    const map = L.map('map-sig').setView([-6.8906, 109.6713], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap | SIG Kampung Batik Pesindon'
    }).addTo(map);

    setTimeout(() => {
        map.invalidateSize();
    }, 200);

    // Custom Marker Merah Chili Spice (#CD1C18)
    const chiliIcon = L.divIcon({
        className: 'custom-pin',
        html: `<div style="background-color:#CD1C18; width:28px; height:28px; border-radius:50% 50% 50% 0; transform:rotate(-45deg); border:3px solid #FFFFFF; box-shadow:0 3px 8px rgba(0,0,0,0.4);"></div>`,
        iconSize: [28, 28],
        iconAnchor: [14, 28],
        popupAnchor: [0, -28]
    });

    // Muat data spasial GeoJSON secara asynchronous
    fetch("{{ route('api.geojson.umkm') }}")
        .then(response => {
            if (!response.ok) throw new Error('HTTP status ' + response.status);
            return response.json();
        })
        .then(geojsonData => {
            const geoJsonLayer = L.geoJSON(geojsonData, {
                pointToLayer: function (feature, latlng) {
                    return L.marker(latlng, { icon: chiliIcon });
                },
                onEachFeature: function (feature, layer) {
                    const p = feature.properties;
                    const popupHtml = `
                        <div style="min-width: 230px;">
                            <h6 class="fw-bold mb-1" style="color:#38000A;">${p.nama_toko}</h6>
                            <p class="small text-muted mb-2">${p.alamat}</p>
                            <span class="badge mb-2" style="background-color:#FFA896; color:#38000A;">${p.jumlah_produk} Produk Batik</span>
                            <div class="d-grid gap-1 mt-2">
                                <a href="${p.google_maps_url}" target="_blank" class="btn btn-sm text-white" style="background-color:#CD1C18;">
                                    <i class="bi bi-cursor-fill"></i> Dapatkan Rute (Google Maps)
                                </a>
                                <a href="${p.katalog_url}" class="btn btn-sm btn-outline-dark">
                                    Lihat Katalog Toko
                                </a>
                            </div>
                        </div>
                    `;
                    layer.bindPopup(popupHtml);
                }
            }).addTo(map);

            if (geojsonData.features && geojsonData.features.length > 0) {
                map.fitBounds(geoJsonLayer.getBounds(), { padding: [40, 40], maxZoom: 17 });
            }
        })
        .catch(err => console.error('Gagal memuat GeoJSON UMKM:', err));
});
</script>
@endpush