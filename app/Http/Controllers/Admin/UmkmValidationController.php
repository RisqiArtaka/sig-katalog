<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\UmkmValidationMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UmkmValidationController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('umkmProfile')->where('role', 'umkm');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $umkms = $query->latest()->paginate(10)->withQueryString();
        return view('admin.umkm.index', compact('umkms'));
    }

    public function approve(User $user)
    {
        if ($user->role !== 'umkm') {
            abort(404);
        }

        $user->load('umkmProfile');
        $user->update(['status' => 'approved']);

        $namaToko = $user->umkmProfile->nama_toko ?? $user->name;

        $emailStatusMsg = 'Notifikasi email berhasil dikirim ke ' . $user->email . '.';
        try {
            Mail::to($user->email)->send(new UmkmValidationMail($user, 'approved'));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email validasi UMKM: ' . $e->getMessage());
            $emailStatusMsg = 'Namun notifikasi email gagal terkirim (periksa koneksi internet atau konfigurasi SMTP).';
        }

        $waUrl = null;
        if ($user->umkmProfile && $user->umkmProfile->whatsapp_url) {
            $pesanWa = "Halo Bapak/Ibu *{$user->name}*,\n\n"
                . "Selamat! Pendaftaran akun UMKM *{$namaToko}* di sistem *SIG-Katalog Kampung Batik Pesindon* telah *DISETUJUI* oleh Admin Paguyuban.\n\n"
                . "Silakan login menggunakan email terdaftar (*{$user->email}*) untuk mengatur titik lokasi toko di peta dan mengunggah katalog produk batik Anda melalui tautan berikut:\n"
                . route('login') . "\n\n"
                . "Terima kasih,\n_Pengurus Paguyuban Kampung Batik Pesindon_";

            $waUrl = $user->umkmProfile->whatsapp_url . '?text=' . urlencode($pesanWa);
        }

        return back()
            ->with('success', "Akun UMKM {$namaToko} berhasil disetujui. {$emailStatusMsg}")
            ->with('wa_notify_url', $waUrl)
            ->with('wa_notify_store', $namaToko);
    }

    public function reject(User $user)
    {
        if ($user->role !== 'umkm') {
            abort(404);
        }

        $user->load('umkmProfile');
        $user->update(['status' => 'rejected']);

        $namaToko = $user->umkmProfile->nama_toko ?? $user->name;

        $emailStatusMsg = 'Notifikasi email telah dikirim ke ' . $user->email . '.';
        try {
            Mail::to($user->email)->send(new UmkmValidationMail($user, 'rejected'));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email penolakan UMKM: ' . $e->getMessage());
            $emailStatusMsg = 'Namun notifikasi email gagal terkirim (periksa koneksi internet/SMTP).';
        }

        return back()->with('success', "Pendaftaran UMKM {$namaToko} telah ditolak. {$emailStatusMsg}");
    }
}