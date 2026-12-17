<?php

namespace App\Http\Controllers;

use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('umkm.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user->role === 'umkm') {
                if ($user->status === 'pending') {
                    Auth::logout();
                    return back()->with('error', 'Pendaftaran akun UMKM Anda masih menunggu validasi dari Admin Paguyuban.');
                }
                if ($user->status === 'rejected') {
                    Auth::logout();
                    return back()->with('error', 'Maaf, pendaftaran akun UMKM Anda ditolak oleh Admin Paguyuban.');
                }
                return redirect()->intended(route('umkm.dashboard'));
            }
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nama_toko' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama lengkap pemilik wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar di sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal harus terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok dengan kata sandi yang dimasukkan.',
            'nama_toko.required' => 'Nama toko atau galeri batik wajib diisi.',
            'alamat.required' => 'Alamat lengkap toko wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'umkm',
                'status' => 'pending',
            ]);

            UmkmProfile::create([
                'user_id' => $user->id,
                'nama_toko' => $validated['nama_toko'],
                'alamat' => $validated['alamat'],
                'no_whatsapp' => $validated['no_whatsapp'],
                'latitude' => -6.89060000,
                'longitude' => 109.67130000,
            ]);
        });

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan tunggu validasi akun dari Pengurus Paguyuban (Admin) sebelum dapat login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}