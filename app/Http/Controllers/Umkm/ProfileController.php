<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Auth::user()->umkmProfile;
        return view('umkm.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Auth::user()->umkmProfile;

        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'no_whatsapp' => 'required|string|max:20',
            'link_shopee' => 'nullable|url|max:255',
            'foto_toko' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_toko')) {
            if ($profile->foto_toko) {
                Storage::disk('public')->delete($profile->foto_toko);
            }
            $validated['foto_toko'] = $request->file('foto_toko')->store('stores', 'public');
        }

        $profile->update($validated);

        return back()->with('success', 'Profil usaha, koordinat lokasi peta, dan tautan kontak berhasil disimpan!');
    }
}