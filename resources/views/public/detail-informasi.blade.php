@extends('layouts.public')

@section('title', $information->judul)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="{{ route('public.informasi') }}" class="text-chili-primary text-decoration-none fw-semibold small">&larr; Kembali ke Daftar Informasi & Event</a>

            <div class="mt-3 mb-2">
                @if($information->tipe === 'event')
                    <span class="badge bg-chili-primary px-3 py-2">
                        <i class="bi bi-calendar-event-fill me-1"></i> Event Mendatang
                    </span>
                @else
                    <span class="badge badge-chili-soft px-3 py-2">Berita Paguyuban</span>
                @endif
            </div>

            <h1 class="fw-bold text-chili-deep mb-2">{{ $information->judul }}</h1>
            <p class="text-muted small mb-4">
                Dipublikasikan oleh <strong>{{ $information->user->name }}</strong> pada {{ $information->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>

            @if($information->gambar)
                <img src="{{ asset('storage/' . $information->gambar) }}" class="img-fluid rounded-4 mb-4 shadow-sm w-100" alt="{{ $information->judul }}">
            @endif

            @if($information->tipe === 'event')
                <!-- Box Jadwal & Lokasi Event -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-chili-soft">
                    <h5 class="fw-bold text-chili-deep mb-3">
                        <i class="bi bi-info-circle-fill text-chili-primary me-2"></i>Jadwal & Lokasi Pelaksanaan Event
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Tempat / Lokasi</small>
                            <span class="fw-bold text-dark"><i class="bi bi-geo-alt-fill text-chili-primary me-1"></i>{{ $information->lokasi_event }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Tanggal Pelaksanaan</small>
                            <span class="fw-bold text-dark"><i class="bi bi-calendar3 text-chili-primary me-1"></i>{{ $information->tanggal_event?->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Jam / Waktu</small>
                            <span class="fw-bold text-dark"><i class="bi bi-clock-fill text-chili-primary me-1"></i>{{ $information->waktu_event }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div style="white-space: pre-line; line-height: 1.8;">{{ $information->konten }}</div>
            </div>

            @if($information->tipe === 'event')
                <!-- Daftar UMKM Batik yang Berpartisipasi -->
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-chili-deep mb-0">
                            <i class="bi bi-shop text-chili-primary me-2"></i>UMKM Batik Pesindon yang Berpartisipasi
                        </h5>
                        <span class="badge bg-success rounded-pill px-3 py-2">{{ $information->attendingUmkms->count() }} UMKM</span>
                    </div>

                    @if($information->attendingUmkms->count() > 0)
                        <div class="row g-3">
                            @foreach($information->attendingUmkms as $umkm)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border bg-light h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <h6 class="fw-bold text-chili-deep mb-1">{{ $umkm->nama_toko }}</h6>
                                            <p class="small text-muted mb-3">
                                                <i class="bi bi-geo-alt-fill text-chili-primary me-1"></i>{{ $umkm->alamat }}
                                            </p>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('public.katalog', ['toko' => $umkm->id]) }}" class="btn btn-chili btn-sm">
                                                Lihat Katalog
                                            </a>
                                            <a href="{{ $umkm->google_maps_route }}" target="_blank" class="btn btn-outline-dark btn-sm">
                                                <i class="bi bi-cursor-fill"></i> Rute Toko
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Belum ada UMKM batik yang mengonfirmasi keikutsertaan pada event ini.</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection