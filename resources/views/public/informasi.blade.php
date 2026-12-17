@extends('layouts.public')

@section('title', 'Informasi & Event Paguyuban Batik Pesindon')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-chili-deep mb-1">Informasi & Agenda Event Paguyuban</h2>
            <p class="text-muted mb-0">Jadwal event mendatang beserta daftar UMKM peserta, serta berita terbaru Kampung Batik Pesindon.</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('public.informasi') }}" class="btn btn-outline-dark btn-sm {{ !request('tipe') ? 'active' : '' }}">Semua</a>
            <a href="{{ route('public.informasi', ['tipe' => 'event']) }}" class="btn btn-outline-danger btn-sm {{ request('tipe') === 'event' ? 'active' : '' }}">Event Mendatang</a>
            <a href="{{ route('public.informasi', ['tipe' => 'berita']) }}" class="btn btn-outline-secondary btn-sm {{ request('tipe') === 'berita' ? 'active' : '' }}">Berita Umum</a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($informations as $info)
            <div class="col-md-4">
                <div class="card card-batik h-100 bg-white">
                    @if($info->gambar)
                        <div class="ratio ratio-16x9">
                            <img src="{{ asset('storage/' . $info->gambar) }}" class="object-fit-cover" alt="{{ $info->judul }}">
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            @if($info->tipe === 'event')
                                <span class="badge bg-chili-primary">
                                    <i class="bi bi-calendar-event me-1"></i> Event Mendatang
                                </span>
                                <small class="text-success fw-semibold">{{ $info->attendingUmkms->count() }} UMKM Ikut</small>
                            @else
                                <span class="badge badge-chili-soft">Berita</span>
                                <small class="text-muted">{{ $info->created_at->translatedFormat('d F Y') }}</small>
                            @endif
                        </div>

                        <h5 class="fw-bold text-chili-deep mt-1">{{ $info->judul }}</h5>

                        @if($info->tipe === 'event')
                            <div class="p-2 rounded bg-light small mb-2">
                                <div><i class="bi bi-geo-alt-fill text-chili-primary me-1"></i> {{ $info->lokasi_event }}</div>
                                <div><i class="bi bi-calendar3 text-chili-primary me-1"></i> {{ $info->tanggal_event?->translatedFormat('d F Y') }} ({{ $info->waktu_event }})</div>
                            </div>
                        @endif

                        <p class="text-muted small">{{ Str::limit(strip_tags($info->konten), 120) }}</p>
                        <a href="{{ route('public.informasi.detail', $info->slug) }}" class="btn btn-outline-chili btn-sm mt-auto w-fit">
                            {{ $info->tipe === 'event' ? 'Lihat Detail & Peserta UMKM' : 'Baca Selengkapnya' }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">Belum ada informasi atau jadwal event yang diterbitkan.</div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $informations->links() }}
    </div>
</div>
@endsection