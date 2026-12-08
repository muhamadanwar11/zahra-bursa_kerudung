@extends('layouts.admin')

@section('title', 'Laporan Penjualan — Admin Zahra Bursa Kerudung')
@section('header', 'Laporan Rekapitulasi Penjualan')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white rounded-2xl border border-[#E5E5E5] p-4 flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Dari Tanggal</label>
            <input type="date" name="from" value="{{ $from }}" class="rounded-xl border border-[#D4D4D4] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Sampai Tanggal</label>
            <input type="date" name="to" value="{{ $to }}" class="rounded-xl border border-[#D4D4D4] px-3 py-2 text-sm">
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1C1917] text-white text-sm font-bold cursor-pointer">
            Tampilkan Laporan
        </button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs text-[#6B7280] uppercase font-semibold">Transaksi Lunas</p>
            <p class="text-2xl font-bold text-[#1C1917] mt-1">{{ $summary['paid_orders_count'] }} Pesanan</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs text-[#6B7280] uppercase font-semibold">Penjualan Kotor Produk</p>
            <p class="text-2xl font-bold text-[#1C1917] mt-1">Rp {{ number_format($summary['gross_subtotal'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs text-[#6B7280] uppercase font-semibold">Total Diskon Member (10%)</p>
            <p class="text-2xl font-bold text-[#6F4E37] mt-1">Rp {{ number_format($summary['total_member_discount'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
            <p class="text-xs text-[#6B7280] uppercase font-semibold">Total Pemasukan Bersih</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">Rp {{ number_format($summary['net_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E5E5E5] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6B7280]">
                <tr>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">No. Invoice</th>
                    <th class="px-4 py-3 text-left">Pelanggan</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                    <th class="px-4 py-3 text-right">Diskon Member</th>
                    <th class="px-4 py-3 text-right">Ongkir</th>
                    <th class="px-4 py-3 text-right">Total Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @forelse($orders as $order)
                    <tr>
                        <td class="px-4 py-3 text-xs">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-[#1C1917]">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">{{ $order->customer_name }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right text-emerald-700">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-bold text-[#1C1917]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-xs text-[#6B7280]">Belum ada transaksi lunas pada rentang tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

