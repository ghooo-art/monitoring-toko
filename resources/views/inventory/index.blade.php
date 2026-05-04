@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-800 tracking-tight">Dashboard Ringkasan</h1>
            <p class="text-slate-500 mt-1">Pantau stok dan inventaris toko Anda secara real-time.</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('transaction-modal').classList.remove('hidden')" class="flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-200 transition-all active:scale-[0.98]">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                <span>Catat Transaksi</span>
            </button>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Inventory Section (Left/Main) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="package" class="w-5 h-5 text-indigo-600"></i>
                        Inventaris Barang
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50/50 text-slate-500 text-[10px] uppercase tracking-widest font-bold">
                                <th class="px-6 py-4 text-left">Produk</th>
                                <th class="px-6 py-4 text-right">Harga</th>
                                <th class="px-6 py-4 text-center">Stok</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($products as $product)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-800">{{ $product->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-semibold">{{ $product->category->name }}</p>
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-slate-600">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 rounded-lg text-xs font-bold {{ $product->stock < 10 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('stock.show', $product->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg inline-block transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Transactions Section (Right/Sidebar) -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="history" class="w-5 h-5 text-indigo-600"></i>
                        Transaksi Terakhir
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        @forelse($recentTransactions as $transaction)
                        <div class="flex items-start gap-4 relative">
                            @if(!$loop->last)
                            <div class="absolute top-10 left-5 bottom-0 w-px bg-slate-100"></div>
                            @endif
                            <div class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center {{ $transaction->type === 'in' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                <i data-lucide="{{ $transaction->type === 'in' ? 'arrow-down-left' : 'arrow-up-right' }}" class="w-5 h-5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-bold text-slate-800 truncate">
                                        {{ $transaction->type === 'in' ? 'Restock' : 'Penjualan' }}
                                    </p>
                                    <span class="text-[10px] font-bold text-slate-400 shrink-0">
                                        {{ $transaction->transaction_date->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    @foreach($transaction->products as $p)
                                        {{ $p->name }}{{ !$loop->last ? ',' : '' }}
                                    @endforeach
                                </p>
                                <p class="text-xs font-bold text-slate-700 mt-2">
                                    Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <p class="text-sm text-slate-400 italic">Belum ada transaksi</p>
                        </div>
                        @endforelse
                    </div>
                    <div class="mt-8">
                        <a href="{{ route('stock.history') }}" class="block w-full py-3 bg-slate-50 hover:bg-slate-100 text-slate-600 text-center text-sm font-bold rounded-2xl transition-colors">
                            Lihat Semua Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Modal (Hidden by default) -->
<div id="transaction-modal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-800">Catat Transaksi Baru</h3>
                <button onclick="document.getElementById('transaction-modal').classList.add('hidden')" class="p-2 text-slate-400 hover:bg-slate-50 rounded-xl transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            
            <form action="{{ route('stock.store') }}" method="POST" id="transaction-form" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="p-6 overflow-y-auto flex-1 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-2xl">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Tipe Transaksi</label>
                            <select name="type" class="w-full p-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="out">Barang Keluar (Penjualan)</option>
                                <option value="in">Barang Masuk (Restock)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Catatan</label>
                            <input type="text" name="notes" placeholder="Opsional..." class="w-full p-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-slate-800">Item Transaksi</h4>
                            <button type="button" id="add-item" class="flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 font-bold rounded-xl transition-colors text-sm">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                <span>Tambah Item</span>
                            </button>
                        </div>
                        
                        <div id="items-container" class="space-y-3">
                            <!-- Items will be injected here -->
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-lg font-bold text-slate-800">
                        Total: <span id="grand-total" class="text-indigo-600">Rp 0</span>
                    </div>
                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <button type="button" onclick="document.getElementById('transaction-modal').classList.add('hidden')" class="flex-1 md:flex-none px-6 py-3 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition-colors">Batal</button>
                        <button type="submit" class="flex-1 md:flex-none px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-100 transition-all active:scale-[0.98]">Simpan Transaksi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Template for JS -->
<template id="item-row-template">
    <div class="item-row group relative flex flex-wrap md:flex-nowrap gap-4 items-end bg-white p-4 rounded-2xl border border-slate-100 shadow-sm transition-all hover:shadow-md">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Produk</label>
            <select name="items[INDEX][product_id]" class="product-select w-full p-2.5 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
                <option value="" disabled selected>Pilih Produk</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-32">
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Harga</label>
            <input type="number" name="items[INDEX][price]" class="price-input w-full p-2.5 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
        </div>
        <div class="w-24">
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Qty</label>
            <input type="number" name="items[INDEX][quantity]" min="1" value="1" class="qty-input w-full p-2.5 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-bold" required>
        </div>
        <div class="w-32 text-right">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Subtotal</p>
            <p class="subtotal font-bold text-slate-700 text-sm">Rp 0</p>
        </div>
        <button type="button" class="remove-item p-2 text-rose-400 hover:bg-rose-50 rounded-lg transition-colors">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
        </button>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        let rowCount = 0;
        const container = document.getElementById('items-container');
        const template = document.getElementById('item-row-template').innerHTML;
        const grandTotalDisplay = document.getElementById('grand-total');

        function addItem() {
            const html = template.replace(/INDEX/g, rowCount);
            const div = document.createElement('div');
            div.innerHTML = html;
            container.appendChild(div.firstElementChild);
            rowCount++;
            lucide.createIcons();
            updateTotal();
        }

        function updateTotal() {
            let grandTotal = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const subtotal = price * qty;
                row.querySelector('.subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                grandTotal += subtotal;
            });
            grandTotalDisplay.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }

        container.addEventListener('change', (e) => {
            if (e.target.classList.contains('product-select')) {
                const price = e.target.options[e.target.selectedIndex].dataset.price;
                const row = e.target.closest('.item-row');
                row.querySelector('.price-input').value = price;
                updateTotal();
            }
            if (e.target.classList.contains('price-input') || e.target.classList.contains('qty-input')) {
                updateTotal();
            }
        });

        container.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.remove-item');
            if (removeBtn) {
                removeBtn.closest('.item-row').remove();
                updateTotal();
            }
        });

        document.getElementById('add-item').addEventListener('click', addItem);
        addItem(); // Add first row
    });
</script>
@endsection