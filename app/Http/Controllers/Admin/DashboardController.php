<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Information;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'umkm_approved' => User::where('role', 'umkm')->where('status', 'approved')->count(),
            'umkm_pending' => User::where('role', 'umkm')->where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'hidden_products' => Product::where('status_moderasi', 'disembunyikan')->count(),
            'total_categories' => Category::count(),
            'total_informations' => Information::count(),
        ];

        $pendingUmkms = User::with('umkmProfile')
            ->where('role', 'umkm')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingUmkms'));
    }
}