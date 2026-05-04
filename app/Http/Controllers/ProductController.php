<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman daftar produk dan kategori.
     */
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('inventory.products', compact('products', 'categories'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'initial_stock' => 'required|integer|min:0',
        ]);

        // Saat produk baru dibuat, stok real-time (stock) sama dengan stok awal
        $validated['stock'] = $validated['initial_stock'];

        Product::create($validated);

        return redirect()->back()->with('success', 'Produk baru berhasil didaftarkan!');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name|max:255',
        ]);

        Category::create($validated);

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }
}
