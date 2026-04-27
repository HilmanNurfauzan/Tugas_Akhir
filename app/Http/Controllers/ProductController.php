<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk/obat klinik beserta relasi category dan brand.
     */
    public function index()
    {
        // Ambil semua produk sekaligus relasi category dan brand
        $products = Product::with(['category', 'brand'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Statistik ringkasan
        $stats = [
            'totalProduk'  => Product::count(),
            'totalKategori' => Category::count(),
            'totalBrand'   => Brand::count(),
            'stokMinim'    => Product::where('stok', '<=', 50)->count(),
        ];

        // Data untuk filter dropdown
        $categories = Category::all();
        $brands     = Brand::all();

        return view('product', compact('products', 'stats', 'categories', 'brands'));
    }
}
