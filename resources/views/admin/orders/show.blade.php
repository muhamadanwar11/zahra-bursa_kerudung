@extends('layouts.admin')

@section('title', 'Kelola Pesanan ' . $order->order_number)
@section('header', 'Detail & Pengelolaan Pesanan: ' . $order->order_number)

@section('content')
@php
    $rupiah = fn($value) => 'Rp ' . number_format((int) $value, 0, ',', '.');
    $dash = fn($value) => filled($value) ? $value : '—';

    $payment = $order->latestPayment;
    $gatewayStatus = strtolower((string) ($payment?->transaction_status ?? ''));
    $paymentConfirmed = $order->payment_status === 'paid' || in_array($gatewayStatus, ['settlement', 'capture'], true);

    $statusOptions = [
        'pending_payment' => 'Menunggu Pembayaran',
        'processing' => 'Sedang Diproses',
        'shipped' => 'Dalam Pengiriman',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan (Kembalikan Stok)',
    ];

    $flow = ['pending_payment', 'processing', 'shipped', 'completed'];
    if ($order->status === 'cancelled') {
        $allowedStatuses = ['cancelled'];
    } elseif ($paymentConfirmed) {
        $currentIndex = array_search($order->status, $flow, true);
        $currentIndex = $currentIndex === false ? 1 : $currentIndex;
        $allowedStatuses = array_slice($flow, max(1, $currentIndex));
        $allowedStatuses[] = 'cancelled';
    } elseif ($order->status === 'pending_payment') {
        $allowedStatuses = ['pending_payment', 'cancelled'];
    } else {
        $allowedStatuses = [$order->status, 'cancelled'];
    }

    $selectedStatus = old('status', $order->status);
    if (! in_array($selectedStatus, $allowedStatuses, true)) {
        $selectedStatus = $allowedStatuses[0];
    }

    $statusBadge = [
        'pending_payment' => 'bg-amber-50 text-amber-800 border-amber-200',
        'processing' => 'bg-sky-50 text-sky-800 border-sky-200',
        'shipped' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
        'completed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'cancelled' => 'bg-neutral-100 text-neutral-700 border-neutral-200',
    ][$order->status] ?? 'bg-neutral-100 text-neutral-700 border-neutral-200';

    $paymentBadge = [
        'paid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
        'unpaid' => 'bg-neutral-100 text-neutral-700 border-neutral-200',
        'failed' => 'bg-red-50 text-red-800 border-red-200',
        'expired' => 'bg-orange-50 text-orange-800 border-orange-200',
        'refunded' => 'bg-violet-50 text-violet-800 border-violet-200',
    ][$order->payment_status] ?? 'bg-neutral-100 text-neutral-700 border-neutral-200';

    $memberRate = rtrim(rtrim(number_format((float) $order->member_discount_rate, 2, '.', ''), '0'), '.');
    $address = trim(($order->shipping_address ?? '') . ' ' . ($order->shipping_city ?? '') . ' ' . ($order->shipping_postal_code ?? ''));
    $courier = $order->delivery_method === 'pickup' ? 'Ambil di Toko Garut' : $dash($order->courier);
    $memberCode = $order->member_code_used ?: ($order->user?->membership?->member_code ?: 'Non-Member');
    $channel = $payment && $payment->payment_channel ? strtoupper(str_replace('_', ' ', $payment->payment_channel)) : '—';
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] p-5 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">01</span>
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#8A6A4F]">Detail Pesanan</p>
                </div>
                <h2 class="font-display mt-2 text-2xl sm:text-3xl font-bold text-[#2B1A14] break-all">{{ $order->order_number }}</h2>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-semibold {{ $statusBadge }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $order->statusLabel() }}
                    </span>
                    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $paymentBadge }}">
                        Pembayaran: {{ $order->paymentStatusLabel() }}
                    </span>
                </div>
                @if($order->created_at)
                    <p class="mt-3 text-sm text-[#7A6A5D]">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }}</p>
                @endif
            </div>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#D8C6AC] bg-[#FAF7F2] px-4 py-2.5 text-sm font-semibold text-[#3E2723] transition hover:bg-[#F4EDE4] shrink-0">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EFE7DC]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">02</span>
                <h2 class="font-display text-lg font-bold text-[#2B1A14]">Informasi Pelanggan &amp; Pengiriman</h2>
            </div>
        </div>
        <dl class="px-5 sm:px-6 py-2 text-sm divide-y divide-[#F1EAE0]">
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Nama Pelanggan</dt>
                <dd class="font-semibold text-[#2B1A14] break-words sm:text-right">{{ $dash($order->customer_name) }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">No. HP / Email</dt>
                <dd class="text-[#3E2723] break-words sm:text-right">{{ $dash($order->customer_phone) }} • {{ $dash($order->customer_email) }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Alamat Lengkap</dt>
                <dd class="text-[#3E2723] leading-relaxed break-words sm:text-right sm:max-w-md">{{ $dash($address) }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Metode Pengiriman</dt>
                <dd class="font-semibold text-[#3E2723] sm:text-right">{{ $order->delivery_method === 'pickup' ? 'Ambil di Toko' : 'Dikirim' }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Kurir</dt>
                <dd class="text-[#3E2723] sm:text-right">{{ $courier }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">ID Member</dt>
                <dd class="font-mono text-xs font-semibold text-[#6F4E37] break-all sm:text-right">{{ $memberCode }}</dd>
            </div>
            @if($order->notes)
                <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                    <dt class="text-xs text-[#7A6A5D]">Catatan Pelanggan</dt>
                    <dd class="text-[#3E2723] leading-relaxed break-words sm:text-right sm:max-w-md">{{ $order->notes }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EFE7DC]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">03</span>
                <h2 class="font-display text-lg font-bold text-[#2B1A14]">Item Pesanan</h2>
            </div>
        </div>
        <div class="divide-y divide-[#F1EAE0]">
            @forelse($order->items as $item)
                @php($itemImage = $item->product?->image_url ?: asset('images/products/pashmina-ceruty.svg'))
                <div class="px-5 sm:px-6 py-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex min-w-0 gap-3">
                            <img src="{{ $itemImage }}" alt="{{ $item->product_name }}" class="w-16 h-16 rounded-xl border border-[#E7E1D8] object-cover bg-[#FAF7F2] shrink-0">
                            <div class="min-w-0">
                                <p class="font-semibold text-[#2B1A14] break-words">{{ $item->product_name }}</p>
                                <p class="mt-1 text-xs text-[#7A6A5D]">Warna: {{ $dash($item->color_name) }}</p>
                                <p class="mt-1 text-xs text-[#7A6A5D]">{{ $item->quantity }} &times; {{ $rupiah($item->unit_price) }} / item</p>
                            </div>
                        </div>
                        <div class="sm:text-right sm:shrink-0">
                            <p class="font-bold text-[#2B1A14]">{{ $rupiah($item->line_total) }}</p>
                            <p class="mt-1 text-xs text-[#7A6A5D]">Subtotal item</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="px-5 sm:px-6 py-6 text-sm text-[#7A6A5D]">Tidak ada item pada pesanan ini.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EFE7DC]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">04</span>
                <h2 class="font-display text-lg font-bold text-[#2B1A14]">Rincian Pembayaran</h2>
            </div>
        </div>
        <div class="px-5 sm:px-6 py-5">
            <dl class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-[#7A6A5D]">Subtotal Produk</dt>
                    <dd class="font-semibold text-[#3E2723]">{{ $rupiah($order->subtotal) }}</dd>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-[#7A6A5D]">Diskon Member ({{ $memberRate }}%)</dt>
                        <dd class="font-semibold text-emerald-700">- {{ $rupiah($order->discount_amount) }}</dd>
                    </div>
                @endif
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-[#7A6A5D]">Diskon Promo</dt>
                    <dd class="text-[#9A8F84]">&mdash;</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-[#7A6A5D]">Ongkos Kirim</dt>
                    <dd class="font-semibold text-[#3E2723]">{{ $rupiah($order->shipping_cost) }}</dd>
                </div>
            </dl>
            <div class="mt-5 rounded-xl border border-[#D8C6AC] bg-[#FAF7F2] px-5 py-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8A6A4F]">Total Pembayaran</p>
                    <p class="mt-1 text-xs text-[#7A6A5D]">Nominal final yang dibayarkan pelanggan</p>
                </div>
                <p class="font-display text-2xl sm:text-3xl font-bold text-[#3E2723]">{{ $rupiah($order->total_amount) }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EFE7DC]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">05</span>
                <h2 class="font-display text-lg font-bold text-[#2B1A14]">Informasi Pembayaran</h2>
            </div>
        </div>
        <dl class="px-5 sm:px-6 py-2 text-sm divide-y divide-[#F1EAE0]">
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Metode Pembayaran</dt>
                <dd class="font-semibold text-[#3E2723] break-words sm:text-right">{{ $payment ? $payment->channelLabel() : '—' }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Provider Pembayaran</dt>
                <dd class="text-[#3E2723] sm:text-right">{{ $dash($payment?->gateway_provider) }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Kanal Pembayaran</dt>
                <dd class="font-mono text-xs text-[#3E2723] break-all sm:text-right">{{ $channel }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Referensi Transaksi</dt>
                <dd class="font-mono text-xs text-[#3E2723] break-all sm:text-right">{{ $dash($payment?->payment_reference) }}</dd>
            </div>
            <div class="py-3.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <dt class="text-xs text-[#7A6A5D]">Status Gateway</dt>
                <dd class="sm:text-right">
                    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold uppercase {{ $paymentBadge }}">
                        {{ $dash($payment?->transaction_status) }}
                    </span>
                </dd>
            </div>
        </dl>
        <p class="px-5 sm:px-6 pb-5 text-xs text-[#7A6A5D]">Status pembayaran mengikuti callback gateway terakhir.</p>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EFE7DC]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">06</span>
                <h2 class="font-display text-lg font-bold text-[#2B1A14]">Pengelolaan Pesanan</h2>
            </div>
        </div>
        <div class="px-5 sm:px-6 py-5">
            @if($paymentConfirmed)
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    Pembayaran telah dikonfirmasi gateway. Status menunggu pembayaran tidak tersedia untuk pesanan ini.
                </div>
            @endif
            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-[0.14em] text-[#404040] mb-1.5">Status Pesanan</label>
                    <select id="status" name="status" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37] focus:ring-2 focus:ring-[#C9A97A]/30">
                        @foreach($allowedStatuses as $status)
                            <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $statusOptions[$status] ?? $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tracking_number" class="block text-xs font-bold uppercase tracking-[0.14em] text-[#404040] mb-1.5">Nomor Resi Pengiriman</label>
                    <input id="tracking_number" type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: JNE12345678" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37] focus:ring-2 focus:ring-[#C9A97A]/30">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#3E2723] hover:bg-[#6F4E37] text-white font-bold text-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EFE7DC]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">07</span>
                <h2 class="font-display text-lg font-bold text-[#2B1A14]">Riwayat Status Pesanan</h2>
            </div>
        </div>
        <div class="px-5 sm:px-6 py-5">
            @if($order->statusHistories->isEmpty())
                <p class="text-sm text-[#7A6A5D]">Belum ada riwayat perubahan status yang tercatat.</p>
            @else
                <div class="space-y-3">
                    @foreach($order->statusHistories as $history)
                        <div class="flex items-start gap-3 text-sm">
                            <span class="mt-1.5 w-2 h-2 rounded-full bg-[#C9A97A] shrink-0"></span>
                            <div class="min-w-0">
                                <p class="text-[#2B1A14]">
                                    <span class="font-semibold">{{ $history->from_status ? \App\Models\Order::make(['status' => $history->from_status])->statusLabel() : 'Awal' }}</span>
                                    <span class="text-[#8A7A6A]">&rarr;</span>
                                    <span class="font-semibold">{{ \App\Models\Order::make(['status' => $history->to_status])->statusLabel() }}</span>
                                </p>
                                <p class="text-xs text-[#7A6A5D] mt-0.5">{{ $history->created_at?->format('d M Y, H:i') }}@if($history->user) • oleh {{ $history->user->name }} @endif @if($history->note) • {{ $history->note }} @endif</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E1D8] shadow-[0_6px_24px_-18px_rgba(62,39,35,0.28)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EFE7DC]">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center font-display font-bold text-sm shrink-0">08</span>
                <h2 class="font-display text-lg font-bold text-[#2B1A14]">Log Payment Gateway</h2>
            </div>
        </div>
        @if($payment)
            <div class="px-5 sm:px-6 py-5 space-y-4 text-sm">
                <dl class="space-y-3">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                        <dt class="text-xs text-[#7A6A5D]">Provider</dt>
                        <dd class="font-semibold text-[#3E2723] sm:text-right">{{ $dash($payment->gateway_provider) }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                        <dt class="text-xs text-[#7A6A5D]">Referensi Pembayaran</dt>
                        <dd class="font-mono text-xs text-[#3E2723] break-all sm:text-right">{{ $dash($payment->payment_reference) }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                        <dt class="text-xs text-[#7A6A5D]">Status Gateway</dt>
                        <dd class="sm:text-right"><span class="font-mono text-xs font-bold uppercase text-[#3E2723]">{{ $dash($payment->transaction_status) }}</span></dd>
                    </div>
                </dl>

                @if($payment->payload_callback)
                    <details class="group rounded-xl border border-[#E7E1D8] bg-[#FAF8F5] overflow-hidden">
                        <summary class="cursor-pointer list-none px-4 py-3 flex items-center justify-between gap-3 text-sm font-semibold text-[#3E2723]">
                            <span>Payload Callback</span>
                            <span class="text-xs font-normal text-[#7A6A5D] group-open:hidden">Lihat JSON</span>
                            <span class="hidden text-xs font-normal text-[#7A6A5D] group-open:inline">Sembunyikan JSON</span>
                        </summary>
                        <div class="border-t border-[#E7E1D8] px-4 py-3">
                            <pre class="max-h-80 overflow-auto whitespace-pre-wrap break-words font-mono text-[11px] leading-relaxed text-[#4B3A30]">{{ json_encode($payment->payload_callback, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>
                    </details>
                @else
                    <p class="text-sm text-[#7A6A5D]">Belum ada payload callback yang tersimpan.</p>
                @endif
            </div>
        @else
            <p class="px-5 sm:px-6 py-6 text-sm text-[#7A6A5D]">Belum ada transaksi pembayaran untuk pesanan ini.</p>
        @endif
    </div>
</div>
@endsection
