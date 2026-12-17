@extends('layouts.dashboard')

@section('title', 'Dashboard Admin Paguyuban')

@section('content')
<h3 class="fw-bold text-chili-deep mb-4">Dashboard Pengurus Paguyuban</h3>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-success">
            <small class="text-muted">UMKM Terverifikasi</small>
            <h2 class="fw-bold mb-0">{{ $stats['umkm_approved'] }}</h2>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-warning">
            <small class="text-muted">Menunggu Validasi</small>
            <h2 class="fw-bold mb-0 text-warning">{{ $stats['umkm_pending'] }}</h2>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-danger">
            <small class="text-muted">Total Produk Katalog</small>
            <h2 class="fw-bold mb-0 text-chili-primary">{{ $stats['total_products'] }}</h2>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-dark">
            <small class="text-muted">Kategori Batik</small>
            <h2 class="fw-bold mb-0">{{ $stats['total_categories'] }}</h2>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Permintaan Validasi Akun UMKM Terbaru</h5>
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-chili btn-sm">Kelola Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Toko</th>
                    <th>Pemilik</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingUmkms as $u)
                    <tr>
                        <td class="fw-bold">{{ $u->umkmProfile->nama_toko ?? '-' }}</td>
                        <td>{{ $u->name }}<br><small class="text-muted">{{ $u->email }}</small></td>
                        <td>{{ $u->umkmProfile->alamat ?? '-' }}</td>
                        <td>
                            <form action="{{ route('admin.umkm.approve', $u) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-success btn-sm">Setujui</button>
                            </form>
                            <form action="{{ route('admin.umkm.reject', $u) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-outline-danger btn-sm">Tolak</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada antrean validasi UMKM baru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection