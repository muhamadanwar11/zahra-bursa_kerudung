@extends('layouts.admin')

@section('title', 'Kelola Pesanan ' . $order->order_number)
@section('header', 'Detail & Pengelolaan Pesanan: ' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-6 space-y-4">
            <h2 class="font-display font-bold text-lg text-[#1C1917]">Informasi Pelanggan &amp; Pengiriman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div><span class="text-xs text-[#6B7280] block">Nama Pelanggan</span><strong>{{ $order->customer_name }}</strong></div>
                <div><span class="text-xs text-[#6B7280] block">No. HP / Email</span>{{ $order->customer_phone }} • {{ $order->customer_email }}</div>
                <div><span class="text-xs text-[#6B7280] block">Metode / Kurir</span>{{ $order->delivery_method === 'pickup' ? 'Ambil di Toko Garut' : $order->courier }}</div>
                <div><span class="text-xs text-[#6B7280] block">Member Digital</span>{{ $order->member_code_used ?? 'Non-Member' }}</div>
                <div class="sm:col-span-2"><span class="text-xs text-[#6B7280] block">Alamat</span>{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</div>
                @if($order->notes)
                    <div class="sm:col-span-2"><span class="text-xs text-[#6B7280] block">Catatan</span>{{ $order->notes }}</div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E5E5E5] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E5E5E5]">
                <h2 class="font-display font-bold text-lg text-[#1C1917]">Item Pesanan</h2>
            </div>
            <div class="divide-y divide-[#F1EAE0]">
                @foreach($order->items as $item)
                    <div class="px-6 py-3.5 flex justify-between items-center text-sm">
                        <div>
                            <p class="font-semibold">{{ $item->product_name }}</p>
                            <p class="text-xs text-[#6B7280]">Warna: {{ $item->color_name }} • {{ $item->quantity }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-bold text-[#1C1917]">Rp {{ number_format($item->line_total, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
            <div class="bg-[#FAF8F5] px-6 py-4 space-y-1 text-sm border-t border-[#E5E5E5]">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-semibold"><span>Diskon Member (10%)</span><span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
                @endif
                <div class="flex justify-between"><span>Ongkos Kirim</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold text-base text-[#1C1917] pt-2 border-t border-[#E5E5E5]">
                    <span>Total Bayar</span><span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-6 space-y-4">
            <h2 class="font-display font-bold text-lg text-[#1C1917]">Perbarui Status Pesanan</h2>
            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Status Pesanan</label>
                    <select name="status" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm bg-white">
                        <option value="pending_payment" @selected($order->status === 'pending_payment')>Menunggu Pembayaran</option>
                        <option value="processing" @selected($order->status === 'processing')>Sedang Diproses</option>
                        <option value="shipped" @selected($order->status === 'shipped')>Dalam Pengiriman</option>
                        <option value="completed" @selected($order->status === 'completed')>Selesai</option>
                        <option value="cancelled" @selected($order->status === 'cancelled')>Dibatalkan (Kembalikan Stok)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Nomor Resi Pengiriman</label>
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: JNE12345678" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm cursor-pointer">
                    Simpan Status Pesanan
                </button>
            </form>
        </div>

        @if($order->latestPayment)
            <div class="bg-white rounded-2xl border border-[#E5E5E5] p-6 space-y-3 text-sm">
                <h2 class="font-display font-bold text-lg text-[#1C1917]">Log Payment Gateway</h2>
                <p><strong>Provider:</strong> {{ $order->latestPayment->gateway_provider }}</p>
                <p><strong>Kanal:</strong> {{ $order->latestPayment->channelLabel() }}</p>
                <p><strong>Referensi:</strong> <span class="font-mono text-xs">{{ $order->latestPayment->payment_reference }}</span></p>
                <p><strong>Status Gateway:</strong> <span class="uppercase font-bold">{{ $order->latestPayment->transaction_status }}</span></p>
                @if($order->latestPayment->payload_callback)
                    <div>
                        <p class="text-xs font-bold text-[#6B7280] mb-1">Payload Callback:</p>
                        <pre class="text-[11px] bg-[#FAF8F5] p-3 rounded-xl border border-[#E5E5E5] overflow-x-auto">{{ json_encode($order->latestPayment->payload_callback, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

