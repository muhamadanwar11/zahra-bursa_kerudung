@extends('layouts.app')

@section('title', 'Invoice ' . $order->order_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="mb-4 flex justify-between items-center no-print">
        <a href="{{ route('orders.show', $order) }}" class="text-xs font-semibold text-[#1C1917] hover:underline">&larr; Kembali</a>
        <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#1C1917] text-white text-xs font-bold cursor-pointer">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-[#E5E5E5] p-8 space-y-6">
        <div class="flex justify-between items-start border-b border-[#E5E5E5] pb-6">
            <div>
                <h1 class="font-display text-2xl font-bold text-[#1C1917]">ZAHRA BURSA KERUDUNG</h1>
                <p class="text-xs text-[#5C6460] max-w-sm mt-1">{{ config('payment.store.address') }}</p>
                <p class="text-xs text-[#5C6460]">Telp/WA: {{ config('payment.store.phone') }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold">INVOICE</p>
                <p class="font-mono font-bold text-[#1C1917]">{{ $order->order_number }}</p>
                <p class="text-xs text-[#6B7280] mt-1">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ strtoupper($order->paymentStatusLabel()) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs">
            <div>
                <p class="font-bold text-[#1C1917] uppercase mb-1">Kepada Pelanggan:</p>
                <p class="font-semibold text-sm">{{ $order->customer_name }}</p>
                <p>{{ $order->customer_phone }} • {{ $order->customer_email }}</p>
                <p class="text-[#5C6460] mt-0.5">{{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-[#1C1917] uppercase mb-1">Pengiriman &amp; Pembayaran:</p>
                <p>{{ $order->courier }}</p>
                <p>{{ $order->latestPayment?->channelLabel() ?? '-' }}</p>
                @if($order->member_code_used)
                    <p class="text-emerald-700 font-semibold mt-1">Member: {{ $order->member_code_used }}</p>
                @endif
            </div>
        </div>

        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="border-y border-[#E5E5E5] text-left text-xs uppercase text-[#6B7280]">
                    <th class="py-2.5">Produk</th>
                    <th class="py-2.5">Warna</th>
                    <th class="py-2.5 text-center">Qty</th>
                    <th class="py-2.5 text-right">Harga</th>
                    <th class="py-2.5 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @foreach($order->items as $item)
                    <tr>
                        <td class="py-3 font-medium">{{ $item->product_name }}</td>
                        <td class="py-3 text-[#5C6460]">{{ $item->color_name }}</td>
                        <td class="py-3 text-center">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="py-3 text-right font-semibold">Rp {{ number_format($item->line_total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-[#E5E5E5] pt-4 space-y-1.5 text-sm max-w-xs ml-auto">
            <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            @if($order->discount_amount > 0)
                <div class="flex justify-between text-emerald-700"><span>Diskon Member (10%)</span><span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
            @endif
            <div class="flex justify-between"><span>Ongkos Kirim</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
            <div class="flex justify-between font-bold text-base text-[#1C1917] pt-2 border-t border-[#E5E5E5]">
                <span>Total Bayar</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

