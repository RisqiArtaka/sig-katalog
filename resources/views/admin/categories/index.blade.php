@extends('layouts.dashboard')

@section('title', 'Manajemen Kategori Jenis Batik')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="fw-bold text-chili-deep mb-0">Manajemen Kategori Jenis Batik</h3>
    <button type="button" class="btn btn-chili" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center" style="width: 150px;">Jumlah Produk</th>
                    <th class="text-center" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="fw-bold text-dark">{{ $cat->nama_kategori }}</td>
                    <td>{{ $cat->deskripsi ?? '-' }}</td>
                    <td class="text-center text-nowrap">
                        <span class="badge rounded-pill badge-chili-soft px-3 py-2">{{ $cat->products_count }} Produk</span>
                    </td>
                    <td class="text-center text-nowrap">
                        <div class="d-inline-flex align-items-center justify-content-center gap-2">
                            <button type="button"
                                    class="btn btn-warning btn-sm px-3 d-inline-flex align-items-center gap-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editCat{{ $cat->id }}">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm px-3 d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada data kategori jenis batik.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($categories as $cat)
<div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-white border-0 shadow rounded-4 overflow-hidden">
            <form action="{{ route('admin.categories.update', $cat) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header bg-chili-deep text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-pencil-square me-2 text-chili-soft"></i>Edit Kategori Batik
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" value="{{ $cat->nama_kategori }}" class="form-control" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control">{{ $cat->deskripsi }}</textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-chili btn-sm px-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-white border-0 shadow rounded-4 overflow-hidden">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-chili-deep text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-tags-fill me-2 text-chili-soft"></i>Tambah Kategori Batik Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Batik Sutra" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-chili btn-sm px-3">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection