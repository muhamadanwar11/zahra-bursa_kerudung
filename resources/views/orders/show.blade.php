@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-[#6F4E37] hover:underline">&larr; Kembali ke Pesanan Saya</a>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#1C1917] mt-1">Pesanan {{ $order->order_number }}</h1>
            <p class="text-xs text-[#6B7280]">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>

        <div class="flex gap-2">
            @if($order->payment_status === 'pending')
                <a href="{{ route('payment.show', $order) }}" class="px-4 py-2.5 rounded-xl bg-[#1C1917] text-white text-xs font-bold">
                    Halaman Pembayaran
                </a>
            @endif
            <a href="{{ route('orders.invoice', $order) }}" class="px-4 py-2.5 rounded-xl border border-[#D4D4D4] text-xs font-semibold text-[#1C1917] hover:bg-[#F4EDE4]">
                Lihat / Cetak Invoice
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5 space-y-2 text-sm">
            <h2 class="font-display font-bold text-[#1C1917] text-lg">Informasi Pengiriman</h2>
            <p><strong>Penerima:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</p>
            <p><strong>Metode:</strong> {{ $order->delivery_method === 'pickup' ? 'Ambil di Toko Garut' : 'Pengiriman Ekspedisi' }} — {{ $order->courier }}</p>
            <p><strong>Alamat:</strong> {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</p>
            @if($order->tracking_number)
                <p><strong>Nomor Resi:</strong> <span class="font-mono font-bold text-[#1C1917]">{{ $order->tracking_number }}</span></p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5 space-y-2 text-sm">
            <h2 class="font-display font-bold text-[#1C1917] text-lg">Status Transaksi</h2>
            <p><strong>Status Pesanan:</strong> {{ $order->statusLabel() }}</p>
            <p><strong>Status Pembayaran:</strong> {{ $order->paymentStatusLabel() }}</p>
            @if($order->latestPayment)
                <p><strong>Kanal Bayar:</strong> {{ $order->latestPayment->channelLabel() }}</p>
                <p><strong>Referensi Gateway:</strong> <span class="font-mono text-xs">{{ $order->latestPayment->payment_reference }}</span></p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E5E5E5] overflow-hidden">
        <div class="p-5 border-b border-[#E5E5E5]">
            <h2 class="font-display font-bold text-[#1C1917] text-lg">Rincian Produk</h2>
        </div>
        <div class="divide-y divide-[#F1EAE0]">
            @foreach($order->items as $item)
                <div class="p-4 sm:px-6 flex justify-between items-center text-sm">
                    <div>
                        <p class="font-semibold text-[#1C1917]">{{ $item->product_name }}</p>
                        <p class="text-xs text-[#5C6460]">Warna: {{ $item->color_name }} • {{ $item->quantity }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-[#1C1917]">Rp {{ number_format($item->line_total, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
        <div class="bg-[#FAF8F5] p-5 space-y-1.5 text-sm border-t border-[#E5E5E5]">
            <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            @if($order->discount_amount > 0)
                <div class="flex justify-between text-emerald-700 font-semibold">
                    <span>Diskon Member Digital ({{ (int) $order->member_discount_rate }}% • {{ $order->member_code_used }})</span>
                    <span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between"><span>Ongkos Kirim</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-lg font-bold text-[#1C1917] pt-2 border-t border-[#E5E5E5]">
                <span>Total</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

