@extends('layouts.admin')

@section('title', 'Dashboard Admin — Zahra Bursa Kerudung')
@section('header', 'Dashboard Pengelola')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Total Penjualan Lunas</p>
            <p class="text-2xl font-bold text-[#1C1917] mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-emerald-700 mt-1">{{ $totalOrders }} total pesanan tercatat</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Perlu Diproses</p>
            <p class="text-2xl font-bold text-amber-700 mt-2">{{ $pendingPaymentOrders + $processingOrders }}</p>
            <p class="text-xs text-[#6B7280] mt-1">{{ $pendingPaymentOrders }} menunggu bayar • {{ $processingOrders }} diproses</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Pengiriman & Selesai</p>
            <p class="text-2xl font-bold text-[#1C1917] mt-2">{{ $shippedOrders + $completedOrders }}</p>
            <p class="text-xs text-[#6B7280] mt-1">{{ $shippedOrders }} dikirim • {{ $completedOrders }} selesai</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Pelanggan & Member</p>
            <p class="text-2xl font-bold text-[#1C1917] mt-2">{{ $totalCustomers }}</p>
            <p class="text-xs text-[#6F4E37] mt-1">{{ $activeMembers }} member aktif (diskon 10%)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Total Produk Aktif</p>
            <p class="text-2xl font-bold text-[#1C1917] mt-2">{{ $totalProducts }} Produk</p>
            <p class="text-xs text-[#6B7280] mt-1">{{ number_format($totalStockUnits) }} pcs total stok varian aktif</p>
        </div>
        <div class="bg-[#FAF8F5] rounded-2xl border border-[#E7DDD2] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Aksi Cepat</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('admin.orders.index', ['status' => 'pending_payment']) }}" class="px-3 py-2 rounded-lg bg-white border border-[#E5E5E5] text-xs font-semibold text-[#1C1917] hover:border-[#6F4E37]">Pesanan Menunggu Bayar</a>
                <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="px-3 py-2 rounded-lg bg-white border border-[#E5E5E5] text-xs font-semibold text-[#1C1917] hover:border-[#6F4E37]">Perlu Diproses</a>
                <a href="{{ route('admin.members.create') }}" class="px-3 py-2 rounded-lg bg-[#1C1917] text-white text-xs font-semibold hover:bg-[#6F4E37]">+ Tambah Member</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E5E5E5] overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E5E5E5] flex items-center justify-between">
                <h2 class="font-display font-bold text-[#1C1917] text-lg">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#1C1917] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6B7280]">
                        <tr>
                            <th class="px-4 py-3 text-left">Order</th>
                            <th class="px-4 py-3 text-left">Pelanggan</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1EAE0]">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-[#FAF8F5]/60">
                                <td class="px-4 py-3 font-mono text-xs font-bold">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-[#1C1917] hover:underline">{{ $order->order_number }}</a>
                                    <p class="text-[11px] text-[#6B7280] mt-0.5">{{ $order->created_at->format('d M Y H:i') }}</p>
                                </td>
                                <td class="px-4 py-3">{{ $order->customer_name }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $order->statusLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-xs text-[#6B7280]">Belum ada transaksi pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#E5E5E5] overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E5E5E5] flex items-center justify-between">
                <h2 class="font-display font-bold text-[#1C1917] text-lg">Peringatan Stok Menipis (&le; 5)</h2>
                <a href="{{ route('admin.stock.index', ['low_stock' => 1]) }}" class="text-xs font-semibold text-[#1C1917] hover:underline">Kelola Stok &rarr;</a>
            </div>
            <div class="divide-y divide-[#F1EAE0]">
                @forelse($lowStockVariants as $variant)
                    <div class="px-5 py-3 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-[#1C1917]">{{ $variant->product->name }}</p>
                            <p class="text-xs text-[#5C6460] flex items-center gap-1.5 mt-0.5">
                                <span class="w-3 h-3 rounded-full inline-block border border-black/15" style="background-color: {{ $variant->color_hex }}"></span>
                                {{ $variant->color_name }}
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $variant->stock === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $variant->stock === 0 ? 'HABIS' : "Sisa {$variant->stock}" }}
                        </span>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-emerald-700">Semua varian warna memiliki stok aman (&gt; 5 pcs).</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
