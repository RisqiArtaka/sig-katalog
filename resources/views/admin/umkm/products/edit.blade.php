@extends('layouts.dashboard')

@section('title', 'Edit Produk Batik')

@section('content')
<h3 class="fw-bold text-chili-deep mb-4">Edit Data Produk Batik</h3>

<div class="card border-0 shadow-sm rounded-4 p-4 col-lg-8">
    <form action="{{ route('umkm.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk Batik</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" class="form-control" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jenis Batik (Kategori)</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" class="form-control" min="0" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Ganti Foto Produk (Biarkan kosong jika tidak diganti)</label>
            <input type="file" name="foto_produk" class="form-control" accept="image/*">
            @if($product->foto_produk)
                <img src="{{ asset('storage/' . $product->foto_produk) }}" class="img-thumbnail mt-2" style="max-height: 120px;">
            @endif
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi Lengkap</label>
            <textarea name="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
        </div>
        <button type="submit" class="btn btn-chili px-4">Perbarui Produk</button>
        <a href="{{ route('umkm.products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection