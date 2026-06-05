<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk/obat klinik.
     */
    public function index()
    {
        $products = Product::query()->orderBy('created_at', 'desc')->get();

        // Get unique categories for filter dropdown
        $categories = Product::query()->pluck('kategori')->unique()->values();

        // Statistik ringkasan
        $stats = [
            'totalProduk'   => Product::query()->count('*'),
            'totalKategori' => $categories->count(),
            'stokMinim'     => Product::query()->where('stok', '<=', 50)->count(),
        ];

        return view('product', compact('products', 'stats', 'categories'));
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        // Guard access: only admin can CRUD
        if ($request->user()->role !== 'admin') {
            abort(403, 'Aksi ini tidak diizinkan.');
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['nama_produk', 'kategori', 'harga', 'stok']);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = $path;
        }

        Product::create($data);

        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Mengupdate produk di database.
     */
    public function update(Request $request, int $id)
    {
        // Guard access: only admin can CRUD
        if ($request->user()->role !== 'admin') {
            abort(403, 'Aksi ini tidak diizinkan.');
        }

        $product = Product::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['nama_produk', 'kategori', 'harga', 'stok']);

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }

            $path = $request->file('gambar')->store('products', 'public');
            $data['gambar'] = $path;
        }

        $product->update($data);

        return redirect()->route('product.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dari database beserta gambarnya.
     */
    public function destroy(Request $request, int $id)
    {
        // Guard access: only admin can CRUD
        if ($request->user()->role !== 'admin') {
            abort(403, 'Aksi ini tidak diizinkan.');
        }

        $product = Product::findOrFail($id);

        // Delete image if exists
        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('product.index')->with('success', 'Produk berhasil dihapus.');
    }
}
