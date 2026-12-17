@extends('layouts.dashboard')

@section('title', 'Tulis Informasi / Event Baru')

@section('content')
<h3 class="fw-bold text-chili-deep mb-4">Tulis Informasi Publik atau Event Mendatang</h3>

<div class="card border-0 shadow-sm rounded-4 p-4 col-lg-9">
    <form action="{{ route('admin.informations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Konten</label>
            <select name="tipe" id="tipeSelect" class="form-select" required>
                <option value="berita" {{ old('tipe') === 'berita' ? 'selected' : '' }}>Berita / Pengumuman Umum</option>
                <option value="event" {{ old('tipe') === 'event' ? 'selected' : '' }}>Event Mendatang (Dapat Diikuti UMKM)</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Berita / Nama Event</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="form-control" placeholder="Contoh: Pekan Batik Nusantara Kampung Pesindon 2026" required>
        </div>

        <!-- Form Khusus Event Mendatang -->
        <div id="eventFieldsBox" class="p-3 rounded-3 bg-chili-soft mb-3" style="display: none;">
            <h6 class="fw-bold text-chili-deep mb-3">
                <i class="bi bi-calendar-event-fill text-chili-primary me-1"></i> Detail Jadwal & Lokasi Event
            </h6>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label fw-semibold small">Tempat / Lokasi Pelaksanaan</label>
                    <input type="text" name="lokasi_event" value="{{ old('lokasi_event') }}" class="form-control" placeholder="Contoh: Sepanjang Jl. Hayam Wuruk, Kampung Batik Pesindon">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal_event" value="{{ old('tanggal_event') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Jam / Waktu Pelaksanaan</label>
                    <input type="text" name="waktu_event" value="{{ old('waktu_event') }}" class="form-control" placeholder="Contoh: 08.00 - 16.00 WIB">
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Poster / Gambar Ilustrasi (Opsional)</label>
            <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG, atau WEBP (Maksimal ukuran 5 MB).</small>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi / Isi Konten</label>
            <textarea name="konten" rows="7" class="form-control" required>{{ old('konten') }}</textarea>
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="is_published" value="1" class="form-check-input" id="pub" checked>
            <label class="form-check-label" for="pub">Langsung terbitkan di dashboard UMKM dan halaman pengunjung</label>
        </div>

        <button type="submit" class="btn btn-chili px-4">Simpan & Terbitkan</button>
        <a href="{{ route('admin.informations.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipeSelect = document.getElementById('tipeSelect');
    const eventFieldsBox = document.getElementById('eventFieldsBox');

    function toggleEventFields() {
        eventFieldsBox.style.display = tipeSelect.value === 'event' ? 'block' : 'none';
    }

    toggleEventFields();
    tipeSelect.addEventListener('change', toggleEventFields);
});
</script>
@endpush