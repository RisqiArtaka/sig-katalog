@extends('layouts.dashboard')

@section('title', 'Validasi Anggota UMKM')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="fw-bold text-chili-deep mb-0">Validasi Keanggotaan UMKM</h3>
    <div class="btn-group">
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline-dark btn-sm {{ !request('status') ? 'active' : '' }}">Semua</a>
        <a href="{{ route('admin.umkm.index', ['status' => 'pending']) }}" class="btn btn-outline-warning btn-sm {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('admin.umkm.index', ['status' => 'approved']) }}" class="btn btn-outline-success btn-sm {{ request('status') == 'approved' ? 'active' : '' }}">Disetujui</a>
        <a href="{{ route('admin.umkm.index', ['status' => 'rejected']) }}" class="btn btn-outline-danger btn-sm {{ request('status') == 'rejected' ? 'active' : '' }}">Ditolak</a>
    </div>
</div>

@if(session('wa_notify_url'))
<div class="alert alert-light border border-success border-2 shadow-sm rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; flex-shrink: 0;">
            <i class="bi bi-whatsapp fs-5"></i>
        </div>
        <div>
            <strong class="text-dark d-block">Kirim Pemberitahuan Instan via WhatsApp</strong>
            <small class="text-muted">Klik tombol di samping untuk mengirim pesan aktivasi akun langsung ke WhatsApp <strong>{{ session('wa_notify_store') }}</strong>.</small>
        </div>
    </div>
    <a href="{{ session('wa_notify_url') }}" target="_blank" class="btn btn-success fw-semibold px-4">
        <i class="bi bi-whatsapp me-2"></i>Kirim Pesan WhatsApp
    </a>
</div>
@endif

<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Toko</th>
                    <th>Pemilik & Kontak</th>
                    <th>Alamat</th>
                    <th class="text-center" style="width: 130px;">Status</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($umkms as $u)
                <tr>
                    <td class="fw-bold text-dark">{{ $u->umkmProfile->nama_toko ?? '-' }}</td>
                    <td>
                        <div class="fw-medium">{{ $u->name }}</div>
                        <small class="text-muted">{{ $u->email }} | WA: {{ $u->umkmProfile->no_whatsapp ?? '-' }}</small>
                    </td>
                    <td>{{ $u->umkmProfile->alamat ?? '-' }}</td>
                    <td class="text-center text-nowrap">
                        @if($u->status === 'approved')
                            <span class="badge rounded-pill bg-success px-3 py-2">Disetujui</span>
                        @elseif($u->status === 'pending')
                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">Menunggu</span>
                        @else
                            <span class="badge rounded-pill bg-danger px-3 py-2">Ditolak</span>
                        @endif
                    </td>
                    <td class="text-center text-nowrap">
                        <button type="button"
                                class="btn btn-outline-chili btn-sm rounded-3 px-3"
                                data-bs-toggle="modal"
                                data-bs-target="#validasiModal{{ $u->id }}"
                                title="Tinjau & Validasi UMKM">
                            <i class="bi bi-eye-fill"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Tidak ada data UMKM pada kategori status ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($umkms->hasPages())
        <div class="mt-3">
            {{ $umkms->links() }}
        </div>
    @endif
</div>

@foreach($umkms as $u)
@php
    $namaTokoModal = $u->umkmProfile->nama_toko ?? $u->name;
    $pesanWaModal = "Halo Bapak/Ibu *{$u->name}*,\n\n"
        . "Selamat! Pendaftaran akun UMKM *{$namaTokoModal}* di sistem *SIG-Katalog Kampung Batik Pesindon* telah *DISETUJUI* oleh Admin Paguyuban.\n\n"
        . "Silakan login menggunakan email terdaftar (*{$u->email}*) untuk mengatur titik lokasi toko di peta dan mengunggah katalog produk batik Anda melalui tautan berikut:\n"
        . route('login') . "\n\n"
        . "Terima kasih,\n_Pengurus Paguyuban Kampung Batik Pesindon_";
    $waLinkModal = ($u->umkmProfile && $u->umkmProfile->whatsapp_url)
        ? $u->umkmProfile->whatsapp_url . '?text=' . urlencode($pesanWaModal)
        : null;
@endphp

<div class="modal fade" id="validasiModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-white border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header bg-chili-deep text-white">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-shop me-2 text-chili-soft"></i>Tinjau & Validasi UMKM
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                    <div>
                        <small class="text-muted d-block">Nama Toko / Showroom</small>
                        <h5 class="fw-bold text-chili-deep mb-0">{{ $u->umkmProfile->nama_toko ?? '-' }}</h5>
                    </div>
                    <div>
                        @if($u->status === 'approved')
                            <span class="badge rounded-pill bg-success px-3 py-2">Disetujui</span>
                        @elseif($u->status === 'pending')
                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">Menunggu</span>
                        @else
                            <span class="badge rounded-pill bg-danger px-3 py-2">Ditolak</span>
                        @endif
                    </div>
                </div>

                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Nama Pemilik</span>
                        <span class="fw-semibold text-dark">{{ $u->name }}</span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">No. WhatsApp</span>
                        <span class="fw-semibold text-dark">{{ $u->umkmProfile->no_whatsapp ?? '-' }}</span>
                    </div>
                    <div class="col-12">
                        <span class="text-muted d-block">Email Terdaftar</span>
                        <span class="fw-semibold text-dark">{{ $u->email }}</span>
                    </div>
                    <div class="col-12">
                        <span class="text-muted d-block">Alamat Lengkap</span>
                        <span class="fw-semibold text-dark">{{ $u->umkmProfile->alamat ?? '-' }}</span>
                    </div>
                    @if($u->umkmProfile && $u->umkmProfile->deskripsi)
                    <div class="col-12">
                        <span class="text-muted d-block">Deskripsi Usaha</span>
                        <p class="mb-0 text-dark">{{ $u->umkmProfile->deskripsi }}</p>
                    </div>
                    @endif
                    @if($u->umkmProfile)
                    <div class="col-12">
                        <span class="text-muted d-block">Titik Koordinat SIG</span>
                        <span class="text-dark">{{ $u->umkmProfile->latitude }}, {{ $u->umkmProfile->longitude }}</span>
                        <a href="{{ $u->umkmProfile->google_maps_route }}" target="_blank" class="ms-2 text-chili-primary fw-semibold text-decoration-none">
                            <i class="bi bi-geo-alt-fill"></i> Cek di Maps
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer bg-light d-flex flex-wrap justify-content-between gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                <div class="d-flex flex-wrap gap-2">
                    @if($u->status === 'approved' && $waLinkModal)
                        <a href="{{ $waLinkModal }}" target="_blank" class="btn btn-success btn-sm px-3 d-inline-flex align-items-center gap-1">
                            <i class="bi bi-whatsapp"></i> Kirim Info WA
                        </a>
                    @endif
                    @if($u->status !== 'rejected')
                        <form action="{{ route('admin.umkm.reject', $u) }}" method="POST" class="m-0">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger btn-sm px-3 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-x-lg"></i> Tolak
                            </button>
                        </form>
                    @endif
                    @if($u->status !== 'approved')
                        <form action="{{ route('admin.umkm.approve', $u) }}" method="POST" class="m-0">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm px-3 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-check-lg"></i> Setujui
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection