<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Information;
use App\Models\Product;
use App\Models\UmkmProfile;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $totalUmkm = UmkmProfile::whereHas('user', fn($q) => $q->where('status', 'approved'))->count();
        $totalProduk = Product::where('status_moderasi', 'aktif')
            ->whereHas('umkmProfile.user', fn($q) => $q->where('status', 'approved'))
            ->count();
        $categories = Category::withCount(['products' => function ($q) {
            $q->where('status_moderasi', 'aktif')
              ->whereHas('umkmProfile.user', fn($u) => $u->where('status', 'approved'));
        }])->get();

        $featuredProducts = Product::with(['category', 'umkmProfile'])
            ->where('status_moderasi', 'aktif')
            ->whereHas('umkmProfile.user', fn($q) => $q->where('status', 'approved'))
            ->latest()
            ->take(8)
            ->get();

        $latestInformations = Information::with('attendingUmkms')
            ->where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('public.index', compact(
            'totalUmkm',
            'totalProduk',
            'categories',
            'featuredProducts',
            'latestInformations'
        ));
    }

    public function geojsonUmkm()
    {
        $umkms = UmkmProfile::withCount(['products' => function ($q) {
                $q->where('status_moderasi', 'aktif');
            }])
            ->whereHas('user', fn($q) => $q->where('status', 'approved'))
            ->get();

        $features = $umkms->map(function ($umkm) {
            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        (float) $umkm->longitude,
                        (float) $umkm->latitude,
                    ],
                ],
                'properties' => [
                    'id' => $umkm->id,
                    'nama_toko' => $umkm->nama_toko,
                    'alamat' => $umkm->alamat,
                    'deskripsi' => $umkm->deskripsi ?? 'UMKM Batik Kampung Pesindon Pekalongan',
                    'jumlah_produk' => $umkm->products_count,
                    'foto_toko' => $umkm->foto_toko ? asset('storage/' . $umkm->foto_toko) : null,
                    'google_maps_url' => $umkm->google_maps_route,
                    'katalog_url' => route('public.katalog', ['toko' => $umkm->id]),
                    'whatsapp_url' => $umkm->whatsapp_url,
                ],
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    public function katalog(Request $request)
    {
        $query = Product::with(['category', 'umkmProfile'])
            ->where('status_moderasi', 'aktif')
            ->whereHas('umkmProfile.user', fn($q) => $q->where('status', 'approved'));

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('toko')) {
            $query->where('umkm_profile_id', $request->toko);
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::orderBy('nama_kategori')->get();
        $stores = UmkmProfile::whereHas('user', fn($q) => $q->where('status', 'approved'))
            ->orderBy('nama_toko')
            ->get();

        return view('public.katalog', compact('products', 'categories', 'stores'));
    }

    public function detailProduk(string $slug)
    {
        $product = Product::with(['category', 'umkmProfile.user'])
            ->where('slug', $slug)
            ->where('status_moderasi', 'aktif')
            ->whereHas('umkmProfile.user', fn($q) => $q->where('status', 'approved'))
            ->firstOrFail();

        $relatedProducts = Product::with(['category', 'umkmProfile'])
            ->where('umkm_profile_id', $product->umkm_profile_id)
            ->where('id', '!=', $product->id)
            ->where('status_moderasi', 'aktif')
            ->take(4)
            ->get();

        return view('public.detail-produk', compact('product', 'relatedProducts'));
    }

    public function informasi(Request $request)
    {
        $query = Information::with(['user', 'attendingUmkms'])
            ->where('is_published', true);

        if ($request->filled('tipe') && in_array($request->tipe, ['berita', 'event'])) {
            $query->where('tipe', $request->tipe);
        }

        $informations = $query->latest()->paginate(9)->withQueryString();

        return view('public.informasi', compact('informations'));
    }

    public function detailInformasi(string $slug)
    {
        $information = Information::with(['user', 'attendingUmkms'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('public.detail-informasi', compact('information'));
    }
}