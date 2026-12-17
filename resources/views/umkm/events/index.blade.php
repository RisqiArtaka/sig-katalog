@extends('layouts.dashboard')

@section('title', 'Informasi & Event Paguyuban')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold text-chili-deep mb-1">Agenda Event Mendatang & Informasi Paguyuban</h3>
    <p class="text-muted mb-0">Konfirmasikan keikutsertaan toko batik Anda pada event yang diselenggarakan oleh Paguyuban Kampung Batik Pesindon.</p>
</div>

<h5 class="fw-bold text-chili-primary mb-3">
    <i class="bi bi-calendar-event-fill me-2"></i>Event Mendatang
</h5>

<div class="row g-4 mb-5">
    @forelse($events as $event)
        @php
            $currentStatus = $myResponses[$event->id] ?? null;
        @endphp
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                @if($event->gambar)
                    <div class="ratio ratio-16x9 bg-light">
                        <img src="{{ asset('storage/' . $event->gambar) }}" class="object-fit-cover" alt="{{ $event->judul }}">
                    </div>
                @endif
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="badge bg-chili-primary px-3 py-2">Event Paguyuban</span>
                        @if($currentStatus === 'mengikuti')
                            <span class="badge rounded-pill bg-success px-3 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i>Anda Mengikuti
                            </span>
                        @elseif($currentStatus === 'tidak_mengikuti')
                            <span class="badge rounded-pill bg-secondary px-3 py-2">
                                <i class="bi bi-x-circle-fill me-1"></i>Tidak Mengikuti
                            </span>
                        @else
                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">Belum Konfirmasi</span>
                        @endif
                    </div>

                    <h5 class="fw-bold text-chili-deep mb-3">{{ $event->judul }}</h5>

                    <div class="p-3 rounded-3 bg-light mb-3 small">
                        <div class="mb-1">
                            <i class="bi bi-geo-alt-fill text-chili-primary me-2"></i>
                            <strong>Tempat:</strong> {{ $event->lokasi_event }}
                        </div>
                        <div class="mb-1">
                            <i class="bi bi-calendar3 text-chili-primary me-2"></i>
                            <strong>Tanggal:</strong> {{ $event->tanggal_event?->translatedFormat('l, d F Y') }}
                        </div>
                        <div>
                            <i class="bi bi-clock-fill text-chili-primary me-2"></i>
                            <strong>Jam:</strong> {{ $event->waktu_event }}
                        </div>
                    </div>

                    <p class="text-muted small mb-3" style="white-space: pre-line;">{{ Str::limit($event->konten, 220) }}</p>

                    <div class="small text-muted mb-3">
                        <i class="bi bi-shop text-success me-1"></i>
                        <strong>{{ $event->attendingUmkms->count() }} UMKM</strong> telah mengonfirmasi ikut berpartisipasi.
                    </div>

                    <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2">
                        <form action="{{ route('umkm.events.respond', $event) }}" method="POST" class="flex-fill">
                            @csrf
                            <input type="hidden" name="status" value="mengikuti">
                            <button type="submit" class="btn {{ $currentStatus === 'mengikuti' ? 'btn-success' : 'btn-outline-success' }} w-100 fw-semibold">
                                <i class="bi bi-check-lg me-1"></i> Mengikuti
                            </button>
                        </form>

                        <form action="{{ route('umkm.events.respond', $event) }}" method="POST" class="flex-fill">
                            @csrf
                            <input type="hidden" name="status" value="tidak_mengikuti">
                            <button type="submit" class="btn {{ $currentStatus === 'tidak_mengikuti' ? 'btn-danger' : 'btn-outline-danger' }} w-100 fw-semibold">
                                <i class="bi bi-x-lg me-1"></i> Tidak Mengikuti
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted">
                Belum ada jadwal event mendatang yang diterbitkan oleh Admin Paguyuban.
            </div>
        </div>
    @endforelse
</div>

@if($news->count() > 0)
<h5 class="fw-bold text-chili-deep mb-3">
    <i class="bi bi-newspaper me-2"></i>Berita & Pengumuman Terbaru
</h5>
<div class="row g-3">
    @foreach($news as $item)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <small class="text-muted">{{ $item->created_at->translatedFormat('d F Y') }}</small>
                <h6 class="fw-bold text-chili-deep mt-1">{{ $item->judul }}</h6>
                <p class="small text-muted mb-2">{{ Str::limit(strip_tags($item->konten), 120) }}</p>
                <a href="{{ route('public.informasi.detail', $item->slug) }}" target="_blank" class="small text-chili-primary fw-semibold text-decoration-none mt-auto">
                    Baca Selengkapnya &rarr;
                </a>
            </div>
        </div>
    @endforeach
</div>
@endif
@endsection