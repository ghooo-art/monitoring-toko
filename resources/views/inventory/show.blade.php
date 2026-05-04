@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="p-2 bg-white border border-slate-200 text-slate-400 hover:text-indigo-600 rounded-xl transition-all">
                <i data-lucide="chevron-left" class="w-6 h-6"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $product->name }}</h1>
                <p class="text-slate-500 mt-1">Detail riwayat pergerakan stok barang.</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-sm font-bold">
                Kategori: {{ $product->category->name }}
            </span>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Harga Master</p>
            <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Stok Saat Ini</p>
                <h3 class="text-4xl font-bold {{ $product->stock < 10 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $product->stock }}</h3>
            </div>
            <div class="p-4 rounded-2xl {{ $product->stock < 10 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                <i data-lucide="{{ $product->stock < 10 ? 'alert-triangle' : 'check-circle' }}" class="w-8 h-8"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Total Penjualan</p>
            <h3 class="text-2xl font-bold text-amber-600">{{ $product->transactions->where('type', 'out')->sum('pivot.quantity') }} Unit</h3>
        </div>
    </div>

    <!-- Transaction Log -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50">
            <h2 class="text-xl font-bold text-slate-800">Log Transaksi Produk</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 text-left font-bold">Waktu</th>
                        <th class="px-6 py-4 text-left font-bold">Tipe</th>
                        <th class="px-6 py-4 text-right font-bold">Qty</th>
                        <th class="px-6 py-4 text-right font-bold">Harga Transaksi</th>
                        <th class="px-6 py-4 text-right font-bold">Subtotal</th>
                        <th class="px-6 py-4 text-left font-bold">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($product->transactions as $transaction)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <p class="text-sm font-semibold text-slate-700">{{ $transaction->transaction_date->format('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest {{ $transaction->type == 'in' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $transaction->type == 'in' ? 'Masuk (+)' : 'Keluar (-)' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-slate-800">
                            {{ $transaction->pivot->quantity }}
                        </td>
                        <td class="px-6 py-4 text-right text-slate-600">
                            Rp {{ number_format($transaction->pivot->price_at_transaction, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-slate-800">
                            Rp {{ number_format($transaction->pivot->quantity * $transaction->pivot->price_at_transaction, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs text-slate-500 italic">{{ $transaction->notes ?? '-' }}</p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="p-4 bg-slate-50 text-slate-300 rounded-full">
                                    <i data-lucide="history" class="w-10 h-10"></i>
                                </div>
                                <p class="text-slate-400 font-medium">Belum ada riwayat transaksi untuk produk ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
