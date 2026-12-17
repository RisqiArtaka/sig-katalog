@extends('layouts.dashboard')

@section('title', 'Dashboard Pemilik UMKM')

@section('content')
<h3 class="fw-bold text-chili-deep mb-1">Halo, {{ $profile->nama_toko }}!</h3>
<p class="text-muted mb-4">Kelola titik koordinat peta showroom dan katalog produk batik Anda.</p>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-danger">
            <small class="text-muted">Total Produk Terdaftar</small>
            <h2 class="fw-bold mb-0 text-chili-primary">{{ $totalProducts }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-success">
            <small class="text-muted">Produk Tayang Publik</small>
            <h2 class="fw-bold mb-0 text-success">{{ $activeProducts }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-warning">
            <small class="text-muted">Disembunyikan Admin</small>
            <h2 class="fw-bold mb-0 text-warning">{{ $hiddenProducts }}</h2>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Produk Batik Terbaru Anda</h5>
        <a href="{{ route('umkm.products.create') }}" class="btn btn-chili btn-sm">+ Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProducts as $p)
                    <tr>
                        <td class="fw-bold">{{ $p->nama_produk }}</td>
                        <td>{{ $p->category->nama_kategori }}</td>
                        <td>{{ $p->formatted_harga }}</td>
                        <td>
                            <span class="badge {{ $p->status_moderasi === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($p->status_moderasi) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Anda belum mengunggah produk batik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection