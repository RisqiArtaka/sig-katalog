@extends('layouts.public')

@section('title', 'Katalog Produk Batik Pesindon')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold text-chili-deep">Katalog Digital UMKM Batik Pesindon</h2>
        <p class="text-muted">Cari motif batik pilihan Anda berdasarkan nama produk, jenis batik, atau nama toko pengrajin.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4">
        <form action="{{ route('public.katalog') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Cari Nama Produk / Motif</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Contoh: Jlamprang, Buketan...">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Jenis Batik</label>
                <select name="kategori" class="form-select">
                    <option value="">-- Semua Jenis Batik --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Nama Toko UMKM</label>
                <select name="toko" class="form-select">
                    <option value="">-- Semua Toko --</option>
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}" {{ request('toko') == $store->id ? 'selected' : '' }}>
                            {{ $store->nama_toko }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-chili w-100">Filter</button>
                @if(request()->hasAny(['search', 'kategori', 'toko']))
                    <a href="{{ route('public.katalog') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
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
                        <h6 class="fw-bold text-dark mb-1">{{ $product->nama_produk }}</h6>
                        <small class="text-muted mb-2"><i class="bi bi-shop me-1"></i>{{ $product->umkmProfile->nama_toko }}</small>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-chili-primary">{{ $product->formatted_harga }}</span>
                            <a href="{{ route('public.produk.detail', $product->slug) }}" class="btn btn-chili btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center py-4">
                    Produk batik yang Anda cari tidak ditemukan. Silakan ubah kata kunci atau filter pencarian.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection