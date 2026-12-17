<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = Auth::user()->umkmProfile;
        $totalProducts = $profile->products()->count();
        $activeProducts = $profile->products()->where('status_moderasi', 'aktif')->count();
        $hiddenProducts = $profile->products()->where('status_moderasi', 'disembunyikan')->count();
        $recentProducts = $profile->products()->with('category')->latest()->take(5)->get();

        return view('umkm.dashboard', compact(
            'profile',
            'totalProducts',
            'activeProducts',
            'hiddenProducts',
            'recentProducts'
        ));
    }
}