@extends('layouts.dashboard')

@section('title', 'Moderasi Katalog Produk')

@section('content')
<h3 class="fw-bold text-chili-deep mb-4">Moderasi Katalog Produk UMKM</h3>

<div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Semua Status Moderasi</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif (Tampil Publik)</option>
                <option value="disembunyikan" {{ request('status') == 'disembunyikan' ? 'selected' : '' }}>Disembunyikan</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-chili w-100">Filter Produk</button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4 p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Toko UMKM</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi Moderasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                <tr>
                    <td class="fw-bold">{{ $p->nama_produk }}</td>
                    <td>{{ $p->umkmProfile->nama_toko }}</td>
                    <td>{{ $p->category->nama_kategori }}</td>
                    <td>{{ $p->formatted_harga }}</td>
                    <td>
                        @if($p->status_moderasi === 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Disembunyikan</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.products.toggle', $p) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $p->status_moderasi === 'aktif' ? 'btn-warning' : 'btn-success' }}">
                                {{ $p->status_moderasi === 'aktif' ? 'Sembunyikan' : 'Tampilkan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection