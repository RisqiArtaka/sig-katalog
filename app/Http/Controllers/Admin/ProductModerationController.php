<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductModerationController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['umkmProfile', 'category']);

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status_moderasi', $request->status);
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function toggleVisibility(Request $request, Product $product)
    {
        $newStatus = $product->status_moderasi === 'aktif' ? 'disembunyikan' : 'aktif';

        $product->update([
            'status_moderasi' => $newStatus,
            'catatan_moderasi' => $newStatus === 'disembunyikan'
                ? ($request->input('catatan_moderasi') ?? 'Disembunyikan oleh Admin karena melanggar ketentuan paguyuban.')
                : null,
        ]);

        $msg = $newStatus === 'disembunyikan'
            ? 'Produk berhasil disembunyikan dari katalog publik.'
            : 'Produk berhasil dipulihkan ke katalog publik.';

        return back()->with('success', $msg);
    }

    public function destroy(Product $product)
    {
        if ($product->foto_produk) {
            Storage::disk('public')->delete($product->foto_produk);
        }
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus permanen oleh Admin.');
    }
}