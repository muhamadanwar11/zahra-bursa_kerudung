@extends('layouts.admin')

@section('title', 'Manajemen Pesanan — Admin Zahra Bursa Kerudung')
@section('header', 'Pesanan & Status Pembayaran')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-2.5 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. invoice / nama pelanggan..." class="rounded-xl border border-[#D8CEC0] bg-white px-3.5 py-2 text-sm w-64">
        <select name="status" class="rounded-xl border border-[#D8CEC0] bg-white px-3 py-2 text-sm">
            <option value="">Semua Status Pesanan</option>
            <option value="pending_payment" @selected(request('status') === 'pending_payment')>Menunggu Pembayaran</option>
            <option value="processing" @selected(request('status') === 'processing')>Sedang Diproses</option>
            <option value="shipped" @selected(request('status') === 'shipped')>Dalam Pengiriman</option>
            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
        </select>
        <select name="payment_status" class="rounded-xl border border-[#D8CEC0] bg-white px-3 py-2 text-sm">
            <option value="">Semua Pembayaran</option>
            <option value="paid" @selected(request('payment_status') === 'paid')>Lunas</option>
            <option value="pending" @selected(request('payment_status') === 'pending')>Pending</option>
            <option value="expired" @selected(request('payment_status') === 'expired')>Kedaluwarsa</option>
            <option value="failed" @selected(request('payment_status') === 'failed')>Gagal</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#1B4332] text-white text-sm font-semibold cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#E6DDD0] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-[#6B7280]">
                <tr>
                    <th class="px-4 py-3 text-left">No. Pesanan</th>
                    <th class="px-4 py-3 text-left">Pelanggan</th>
                    <th class="px-4 py-3 text-left">Pengiriman</th>
                    <th class="px-4 py-3 text-center">Pembayaran</th>
                    <th class="px-4 py-3 text-center">Status Pesanan</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @forelse($orders as $order)
                    <tr class="hover:bg-[#FAF7F2]/50">
                        <td class="px-4 py-3">
                            <p class="font-mono font-bold text-xs text-[#1B4332]">{{ $order->order_number }}</p>
                            <p class="text-[11px] text-[#6B7280]">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $order->customer_name }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $order->customer_phone }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $order->courier }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($order->payment_status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                {{ $order->paymentStatusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F3ECE1] text-[#1B4332]">
                                {{ $order->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-[#1B4332]">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="px-3 py-1.5 rounded-lg bg-[#E8EFEA] text-[#1B4332] text-xs font-bold hover:bg-[#D5E3DA]">
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-xs text-[#6B7280]">Tidak ada pesanan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
</div>
@endsection

