<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Information;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InformationController extends Controller
{
    public function index()
    {
        $informations = Information::with(['user', 'attendingUmkms'])
            ->latest()
            ->paginate(10);

        return view('admin.informations.index', compact('informations'));
    }

    public function create()
    {
        return view('admin.informations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe' => 'required|in:berita,event',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'lokasi_event' => 'required_if:tipe,event|nullable|string|max:255',
            'tanggal_event' => 'required_if:tipe,event|nullable|date',
            'waktu_event' => 'required_if:tipe,event|nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_published' => 'boolean',
        ], [
            'tipe.required' => 'Jenis konten wajib dipilih.',
            'judul.required' => 'Judul berita atau nama event wajib diisi.',
            'konten.required' => 'Deskripsi atau isi konten wajib diisi.',
            'lokasi_event.required_if' => 'Lokasi pelaksanaan wajib diisi untuk tipe Event Mendatang.',
            'tanggal_event.required_if' => 'Tanggal pelaksanaan wajib diisi untuk tipe Event Mendatang.',
            'waktu_event.required_if' => 'Jam / waktu pelaksanaan wajib diisi untuk tipe Event Mendatang.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus berupa JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran file poster/gambar maksimal 5 MB. Silakan kompres gambar terlebih dahulu.',
        ]);

        $imagePath = null;
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('informations', 'public');
        }

        $isEvent = $validated['tipe'] === 'event';

        Information::create([
            'user_id' => Auth::id(),
            'tipe' => $validated['tipe'],
            'judul' => $validated['judul'],
            'slug' => Str::slug($validated['judul']) . '-' . Str::random(5),
            'konten' => $validated['konten'],
            'lokasi_event' => $isEvent ? $validated['lokasi_event'] : null,
            'tanggal_event' => $isEvent ? $validated['tanggal_event'] : null,
            'waktu_event' => $isEvent ? $validated['waktu_event'] : null,
            'gambar' => $imagePath,
            'is_published' => $request->boolean('is_published', true),
        ]);

        $label = $isEvent ? 'Event mendatang' : 'Informasi publik';
        return redirect()->route('admin.informations.index')->with('success', "{$label} berhasil diterbitkan.");
    }

    public function edit(Information $information)
    {
        return view('admin.informations.edit', compact('information'));
    }

    public function update(Request $request, Information $information)
    {
        $validated = $request->validate([
            'tipe' => 'required|in:berita,event',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'lokasi_event' => 'required_if:tipe,event|nullable|string|max:255',
            'tanggal_event' => 'required_if:tipe,event|nullable|date',
            'waktu_event' => 'required_if:tipe,event|nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'tipe.required' => 'Jenis konten wajib dipilih.',
            'judul.required' => 'Judul berita atau nama event wajib diisi.',
            'konten.required' => 'Deskripsi atau isi konten wajib diisi.',
            'lokasi_event.required_if' => 'Lokasi pelaksanaan wajib diisi untuk tipe Event Mendatang.',
            'tanggal_event.required_if' => 'Tanggal pelaksanaan wajib diisi untuk tipe Event Mendatang.',
            'waktu_event.required_if' => 'Jam / waktu pelaksanaan wajib diisi untuk tipe Event Mendatang.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus berupa JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran file poster/gambar maksimal 5 MB. Silakan kompres gambar terlebih dahulu.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($information->gambar) {
                Storage::disk('public')->delete($information->gambar);
            }
            $information->gambar = $request->file('gambar')->store('informations', 'public');
        }

        $isEvent = $validated['tipe'] === 'event';

        $information->update([
            'tipe' => $validated['tipe'],
            'judul' => $validated['judul'],
            'konten' => $validated['konten'],
            'lokasi_event' => $isEvent ? $validated['lokasi_event'] : null,
            'tanggal_event' => $isEvent ? $validated['tanggal_event'] : null,
            'waktu_event' => $isEvent ? $validated['waktu_event'] : null,
            'gambar' => $information->gambar,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.informations.index')->with('success', 'Informasi / event berhasil diperbarui.');
    }

    public function destroy(Information $information)
    {
        if ($information->gambar) {
            Storage::disk('public')->delete($information->gambar);
        }
        $information->delete();

        return back()->with('success', 'Informasi publik berhasil dihapus.');
    }
}