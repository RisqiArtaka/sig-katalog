<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\EventParticipant;
use App\Models\Information;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $profile = Auth::user()->umkmProfile;

        $events = Information::with('attendingUmkms')
            ->where('is_published', true)
            ->where('tipe', 'event')
            ->orderBy('tanggal_event', 'asc')
            ->get();

        $news = Information::where('is_published', true)
            ->where('tipe', 'berita')
            ->latest()
            ->take(6)
            ->get();

        $myResponses = EventParticipant::where('umkm_profile_id', $profile->id)
            ->pluck('status', 'information_id')
            ->toArray();

        return view('umkm.events.index', compact('events', 'news', 'myResponses'));
    }

    public function respond(Request $request, Information $information)
    {
        if ($information->tipe !== 'event' || !$information->is_published) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => 'required|in:mengikuti,tidak_mengikuti',
        ]);

        $profile = Auth::user()->umkmProfile;

        EventParticipant::updateOrCreate(
            [
                'information_id' => $information->id,
                'umkm_profile_id' => $profile->id,
            ],
            [
                'status' => $validated['status'],
            ]
        );

        $msg = $validated['status'] === 'mengikuti'
            ? "Konfirmasi berhasil! Toko Anda terdaftar sebagai peserta pada event \"{$information->judul}\"."
            : "Status keikutsertaan diperbarui menjadi Tidak Mengikuti untuk event \"{$information->judul}\".";

        return back()->with('success', $msg);
    }
}