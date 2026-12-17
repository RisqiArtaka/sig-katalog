<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $profile = Auth::user()->umkmProfile;
        $products = $profile->products()->with('category')->latest()->paginate(10);
        return view('umkm.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('umkm.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto_produk' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $request->file('foto_produk')->store('products', 'public');

        Auth::user()->umkmProfile->products()->create([
            'category_id' => $validated['category_id'],
            'nama_produk' => $validated['nama_produk'],
            'slug' => Str::slug($validated['nama_produk']) . '-' . Str::random(5),
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'],
            'foto_produk' => $imagePath,
            'status_moderasi' => 'aktif',
        ]);

        return redirect()->route('umkm.products.index')->with('success', 'Produk batik baru berhasil ditambahkan ke katalog.');
    }

    public function edit(Product $product)
    {
        if ($product->umkm_profile_id !== Auth::user()->umkmProfile->id) {
            abort(403);
        }

        $categories = Category::orderBy('nama_kategori')->get();
        return view('umkm.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->umkm_profile_id !== Auth::user()->umkmProfile->id) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_produk')) {
            if ($product->foto_produk) {
                Storage::disk('public')->delete($product->foto_produk);
            }
            $validated['foto_produk'] = $request->file('foto_produk')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('umkm.products.index')->with('success', 'Data produk batik berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->umkm_profile_id !== Auth::user()->umkmProfile->id) {
            abort(403);
        }

        if ($product->foto_produk) {
            Storage::disk('public')->delete($product->foto_produk);
        }
        $product->delete();

        return back()->with('success', 'Produk batik berhasil dihapus.');
    }
}