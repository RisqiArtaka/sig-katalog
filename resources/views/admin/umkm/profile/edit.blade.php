@extends('layouts.dashboard')

@section('title', 'Profil Toko & Titik Koordinat Peta')

@section('content')
<h3 class="fw-bold text-chili-deep mb-4">Profil Usaha, Lokasi Peta SIG & Tautan Kontak</h3>

<form action="{{ route('umkm.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold text-chili-primary mb-3">1. Informasi Toko & E-Commerce</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Toko / Showroom</label>
                    <input type="text" name="nama_toko" value="{{ old('nama_toko', $profile->nama_toko) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Singkat Usaha</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $profile->deskripsi) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $profile->alamat) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor WhatsApp (Contoh: 081234567890)</label>
                    <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $profile->no_whatsapp) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tautan Toko Shopee (URL Lengkap)</label>
                    <input type="url" name="link_shopee" value="{{ old('link_shopee', $profile->link_shopee) }}" class="form-control" placeholder="https://shopee.co.id/nama_toko_anda">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Depan Toko (Opsional)</label>
                    <input type="file" name="foto_toko" class="form-control" accept="image/*">
                    @if($profile->foto_toko)
                        <img src="{{ asset('storage/' . $profile->foto_toko) }}" class="img-thumbnail mt-2" style="max-height: 120px;">
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold text-chili-primary mb-1">2. Penentuan Titik Lokasi pada Peta</h5>
                <p class="small text-muted mb-3">Klik pada peta atau geser pin marker tepat ke lokasi showroom/rumah produksi Anda di Kampung Batik Pesindon.</p>

                <div id="picker-map" style="height: 350px; width: 100%; border-radius: 12px;" class="mb-3 border"></div>

                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $profile->latitude) }}" class="form-control bg-light" readonly required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $profile->longitude) }}" class="form-control bg-light" readonly required>
                    </div>
                </div>

                <button type="submit" class="btn btn-chili w-100 py-2 mt-4">
                    <i class="bi bi-save me-2"></i>Simpan Profil & Titik Lokasi
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const initialLat = parseFloat(document.getElementById('latitude').value) || -6.8906;
    const initialLng = parseFloat(document.getElementById('longitude').value) || 109.6713;

    const map = L.map('picker-map').setView([initialLat, initialLng], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

    function updateInputs(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(8);
        document.getElementById('longitude').value = lng.toFixed(8);
    }

    marker.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        updateInputs(pos.lat, pos.lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateInputs(e.latlng.lat, e.latlng.lng);
    });
});
</script>
@endpush