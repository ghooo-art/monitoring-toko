<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Menampilkan daftar produk dengan Kategori, Stok Awal, dan Terjual.
     */
    public function index()
    {
        // Mengambil produk beserta kategorinya
        $products = Product::with('category')->get()->map(function($product) {
            // Hitung total barang keluar (Terjual)
            $product->total_sold = DB::table('product_transaction')
                ->join('transactions', 'transactions.id', '=', 'product_transaction.transaction_id')
                ->where('product_id', $product->id)
                ->where('transactions.type', 'out')
                ->sum('quantity');

            return $product;
        });

        // Ambil kategori untuk filter atau form jika diperlukan
        $categories = Category::all();

        // Ambil 5 transaksi terakhir untuk ditampilkan di dashboard
        $recentTransactions = Transaction::with('products')
            ->orderBy('transaction_date', 'desc')
            ->take(5)
            ->get();
        
        return view('inventory.index', compact('products', 'categories', 'recentTransactions'));
    }

    /**
     * Menampilkan riwayat seluruh transaksi secara global.
     */
    public function history()
    {
        $transactions = Transaction::with('products')
            ->orderBy('transaction_date', 'desc')
            ->paginate(15);

        return view('inventory.history', compact('transactions'));
    }

    /**
     * Menampilkan detail riwayat transaksi per produk.
     */
    public function show(Product $product)
    {
        $product->load(['transactions' => function($query) {
            $query->orderBy('transaction_date', 'desc');
        }]);

        return view('inventory.show', compact('product'));
    }

    /**
     * Menyimpan transaksi stok baru (Mendukung Multi-Produk).
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Mendukung array 'items')
        $validated = $request->validate([
            'items'   => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.price'      => 'required|numeric|min:0',
            'type'    => 'required|in:in,out',
            'notes'   => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                
                $totalTransactionPrice = 0;
                $itemsToAttach = [];

                // Looping untuk validasi stok dan perhitungan total
                foreach ($validated['items'] as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    
                    // Cek stok jika tipe transaksi adalah 'keluar'
                    if ($validated['type'] === 'out' && $product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi! Sisa: {$product->stock}");
                    }

                    $totalTransactionPrice += ($item['quantity'] * $item['price']);

                    // Siapkan data untuk tabel pivot
                    $itemsToAttach[$item['product_id']] = [
                        'quantity'             => $item['quantity'],
                        'price_at_transaction' => $item['price'],
                    ];
                }

                // A. Simpan Header Transaksi
                $transaction = Transaction::create([
                    'total_price'      => $totalTransactionPrice,
                    'transaction_date' => now(),
                    'type'             => $validated['type'],
                    'notes'            => $validated['notes'] ?? 'Transaksi Multi-Produk (' . $validated['type'] . ')',
                ]);

                // B. Simpan Rincian ke Tabel Pivot
                $transaction->products()->attach($itemsToAttach);

                // C. Update Stok Fisik di Tabel Products
                foreach ($validated['items'] as $item) {
                    $product = Product::find($item['product_id']);
                    if ($validated['type'] === 'in') {
                        $product->increment('stock', $item['quantity']);
                    } else {
                        $product->decrement('stock', $item['quantity']);
                    }
                }
            });

            return redirect()->back()->with('success', 'Transaksi multi-produk berhasil dicatat!');

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}