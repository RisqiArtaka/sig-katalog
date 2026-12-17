@extends('layouts.dashboard')

@section('title', 'Manajemen Informasi Publik & Event')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="fw-bold text-chili-deep mb-0">Informasi Publik & Agenda Event</h3>
    <a href="{{ route('admin.informations.create') }}" class="btn btn-chili">
        <i class="bi bi-plus-lg me-1"></i> Tulis Informasi / Event Baru
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tipe</th>
                    <th>Judul & Jadwal Event</th>
                    <th class="text-center">Partisipasi UMKM</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($informations as $info)
                <tr>
                    <td>
                        @if($info->tipe === 'event')
                            <span class="badge bg-chili-primary px-3 py-2">
                                <i class="bi bi-calendar-event me-1"></i> Event
                            </span>
                        @else
                            <span class="badge badge-chili-soft px-3 py-2">
                                <i class="bi bi-newspaper me-1"></i> Berita
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $info->judul }}</div>
                        @if($info->tipe === 'event')
                            <small class="text-muted d-block mt-1">
                                <i class="bi bi-geo-alt-fill text-chili-primary"></i> {{ $info->lokasi_event }} |
                                <i class="bi bi-calendar3"></i> {{ $info->tanggal_event?->translatedFormat('d F Y') }} |
                                <i class="bi bi-clock"></i> {{ $info->waktu_event }}
                            </small>
                        @else
                            <small class="text-muted">Diterbitkan: {{ $info->created_at->translatedFormat('d F Y') }}</small>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($info->tipe === 'event')
                            <button type="button"
                                    class="btn btn-outline-success btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#pesertaModal{{ $info->id }}">
                                <i class="bi bi-shop me-1"></i> {{ $info->attendingUmkms->count() }} UMKM Ikut
                            </button>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $info->is_published ? 'bg-success' : 'bg-secondary' }}">
                            {{ $info->is_published ? 'Terbit' : 'Draft' }}
                        </span>
                    </td>
                    <td class="text-center text-nowrap">
                        <div class="d-inline-flex align-items-center justify-content-center gap-2">
                            <a href="{{ route('admin.informations.edit', $info) }}" class="btn btn-warning btn-sm px-3">Edit</a>
                            <form action="{{ route('admin.informations.destroy', $info) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus informasi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm px-3">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada informasi publik maupun agenda event.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($informations->hasPages())
        <div class="mt-3">{{ $informations->links() }}</div>
    @endif
</div>

<!-- Modal Daftar Peserta UMKM untuk Setiap Event -->
@foreach($informations as $info)
    @if($info->tipe === 'event')
    <div class="modal fade" id="pesertaModal{{ $info->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-white border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header bg-chili-deep text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-shop me-2 text-chili-soft"></i>UMKM Peserta Event
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <h6 class="fw-bold text-chili-deep mb-3">{{ $info->judul }}</h6>
                    @if($info->attendingUmkms->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($info->attendingUmkms as $umkm)
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $umkm->nama_toko }}</div>
                                        <small class="text-muted">{{ $umkm->alamat }}</small>
                                    </div>
                                    <span class="badge bg-success">Mengikuti</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center my-3">Belum ada UMKM yang mengonfirmasi keikutsertaan pada event ini.</p>
                    @endif
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach
@endsection