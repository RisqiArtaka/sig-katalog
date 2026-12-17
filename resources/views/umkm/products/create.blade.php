@extends('layouts.dashboard')

@section('title', 'Tambah Produk Batik')

@section('content')
<h3 class="fw-bold text-chili-deep mb-4">Tambah Produk Batik Baru</h3>

<div class="card border-0 shadow-sm rounded-4 p-4 col-lg-8">
    <form action="{{ route('umkm.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk Batik</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" class="form-control" placeholder="Contoh: Kain Batik Tulis Jlamprang Sutra" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jenis Batik (Kategori)</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Jenis Batik --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga') }}" class="form-control" min="0" placeholder="250000" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Foto Produk Batik</label>
            <input type="file" name="foto_produk" class="form-control" accept="image/*" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi Lengkap (Bahan, Ukuran, Motif)</label>
            <textarea name="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi') }}</textarea>
        </div>
        <button type="submit" class="btn btn-chili px-4">Simpan Produk</button>
        <a href="{{ route('umkm.products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection