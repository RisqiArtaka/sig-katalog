@extends('layouts.public')

@section('title', $product->nama_produk . ' - Batik Pesindon')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('public.index') }}" class="text-chili-primary text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('public.katalog') }}" class="text-chili-primary text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item active">{{ $product->nama_produk }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-5">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="ratio ratio-1x1 rounded-3 overflow-hidden bg-light border">
                    @if($product->foto_produk)
                        <img src="{{ asset('storage/' . $product->foto_produk) }}" class="object-fit-cover" alt="{{ $product->nama_produk }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center text-muted">
                            <i class="bi bi-image display-1"></i>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-7 d-flex flex-column">
                <span class="badge badge-chili-soft w-fit px-3 py-2 mb-2">{{ $product->category->nama_kategori }}</span>
                <h2 class="fw-bold text-chili-deep mb-2">{{ $product->nama_produk }}</h2>
                <h3 class="fw-bold text-chili-primary mb-3">{{ $product->formatted_harga }}</h3>

                <h6 class="fw-bold text-dark">Deskripsi Produk</h6>
                <p class="text-muted" style="white-space: pre-line;">{{ $product->deskripsi }}</p>

                <div class="p-3 rounded-3 bg-chili-soft mt-auto">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <small class="text-uppercase fw-bold text-chili-dark">Diproduksi & Dijual Oleh:</small>
                            <h5 class="fw-bold text-chili-deep mb-1">{{ $product->umkmProfile->nama_toko }}</h5>
                            <p class="small text-dark mb-0"><i class="bi bi-geo-alt-fill text-chili-primary me-1"></i>{{ $product->umkmProfile->alamat }}</p>
                        </div>
                        <a href="{{ $product->umkmProfile->google_maps_route }}" target="_blank" class="btn btn-dark btn-sm">
                            <i class="bi bi-cursor-fill me-1"></i> Dapatkan Rute Toko
                        </a>
                    </div>

                    <div class="row g-2">
                        @if($product->umkmProfile->whatsapp_url)
                            <div class="col-sm-6">
                                <a href="{{ $product->umkmProfile->whatsapp_url }}?text={{ urlencode('Halo ' . $product->umkmProfile->nama_toko . ', saya tertarik dengan produk ' . $product->nama_produk . ' di SIG-Katalog Batik Pesindon.') }}"
                                   target="_blank"
                                   class="btn btn-success w-100 py-2 fw-bold">
                                    <i class="bi bi-whatsapp me-2"></i>Hubungi Penjual
                                </a>
                            </div>
                        @endif

                        @if($product->umkmProfile->link_shopee)
                            <div class="col-sm-6">
                                <a href="{{ $product->umkmProfile->link_shopee }}"
                                   target="_blank"
                                   class="btn btn-chili w-100 py-2 fw-bold">
                                    <i class="bi bi-bag-check-fill me-2"></i>Toko Shopee
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->count() > 0)
        <h4 class="fw-bold text-chili-deep mb-3">Koleksi Lain dari {{ $product->umkmProfile->nama_toko }}</h4>
        <div class="row g-4">
            @foreach($relatedProducts as $rel)
                <div class="col-6 col-md-3">
                    <div class="card card-batik h-100">
                        <div class="ratio ratio-4x3 bg-light">
                            @if($rel->foto_produk)
                                <img src="{{ asset('storage/' . $rel->foto_produk) }}" class="object-fit-cover" alt="{{ $rel->nama_produk }}">
                            @endif
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold text-dark">{{ Str::limit($rel->nama_produk, 40) }}</h6>
                            <p class="fw-bold text-chili-primary mb-2">{{ $rel->formatted_harga }}</p>
                            <a href="{{ route('public.produk.detail', $rel->slug) }}" class="btn btn-outline-chili btn-sm w-100">Lihat</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection