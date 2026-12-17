@extends('layouts.dashboard')

@section('title', 'Katalog Produk Batik Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-chili-deep mb-0">Katalog Produk Batik Saya</h3>
    <a href="{{ route('umkm.products.create') }}" class="btn btn-chili">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk Batik
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status Moderasi</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td>
                        @if($p->foto_produk)
                            <img src="{{ asset('storage/' . $p->foto_produk) }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <span class="text-muted small">No Image</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $p->nama_produk }}</td>
                    <td>{{ $p->category->nama_kategori }}</td>
                    <td>{{ $p->formatted_harga }}</td>
                    <td>
                        @if($p->status_moderasi === 'aktif')
                            <span class="badge bg-success">Aktif Tayang</span>
                        @else
                            <span class="badge bg-danger">Disembunyikan Admin</span>
                            <small class="d-block text-muted">{{ $p->catatan_moderasi }}</small>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('umkm.products.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('umkm.products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada produk batik di katalog Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection