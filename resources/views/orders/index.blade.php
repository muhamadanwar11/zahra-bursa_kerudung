@extends('layouts.app')

@section('title', 'Pesanan Saya — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold">Riwayat Transaksi</p>
            <h1 class="font-display text-3xl font-bold text-[#1C1917]">Pesanan Saya</h1>
        </div>

        <form method="GET" action="{{ route('orders.index') }}" class="flex items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="pending_payment" @selected(request('status') === 'pending_payment')>Menunggu Pembayaran</option>
                <option value="processing" @selected(request('status') === 'processing')>Sedang Diproses</option>
                <option value="shipped" @selected(request('status') === 'shipped')>Dalam Pengiriman</option>
                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
            </select>
        </form>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl border border-[#E5E5E5] p-12 text-center space-y-3">
            <p class="font-display text-xl font-bold text-[#1C1917]">Belum Ada Pesanan</p>
            <p class="text-sm text-[#5C6460]">Mulai belanja kerudung &amp; busana muslimah favorit Anda sekarang.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-[#1C1917] text-white text-sm font-semibold">
                Lihat Katalog
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono font-bold text-[#1C1917]">{{ $order->order_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F4EDE4] text-[#1C1917]">
                                {{ $order->statusLabel() }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($order->payment_status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                {{ $order->paymentStatusLabel() }}
                            </span>
                        </div>
                        <p class="text-xs text-[#6B7280]">
                            {{ $order->created_at->format('d M Y, H:i') }} • {{ $order->items->count() }} item • {{ $order->courier }}
                        </p>
                        @if($order->member_code_used)
                            <p class="text-xs text-emerald-700 font-medium">
                                Diskon Member {{ $order->member_code_used }} (-Rp {{ number_format($order->discount_amount, 0, ',', '.') }})
                            </p>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 sm:text-right justify-between sm:justify-end">
                        <div>
                            <p class="text-xs text-[#6B7280]">Total</p>
                            <p class="text-lg font-bold text-[#1C1917]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>

                        <div class="flex gap-2">
                            @if($order->payment_status === 'pending')
                                <a href="{{ route('payment.show', $order) }}" class="px-3.5 py-2 rounded-xl bg-[#1C1917] text-white text-xs font-bold">
                                    Bayar
                                </a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" class="px-3.5 py-2 rounded-xl border border-[#D4D4D4] text-xs font-semibold text-[#1C1917] hover:bg-[#F4EDE4]">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection

