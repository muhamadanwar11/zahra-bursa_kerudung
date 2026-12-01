@extends('layouts.app')

@section('title', 'Checkout Pemesanan — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-widest text-[#8C6D46] font-bold">Langkah Terakhir</p>
        <h1 class="font-display text-3xl font-bold text-[#1B4332]">Checkout &amp; Pilih Pembayaran</h1>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf

        <div class="lg:col-span-7 space-y-6">
            {{-- Customer Info --}}
            <div class="bg-white rounded-3xl border border-[#E6DDD0] p-6 space-y-4">
                <h2 class="font-display text-xl font-bold text-[#1B4332]">1. Data Penerima</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-[#34403A] mb-1.5">Nama Lengkap</label>
                        <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" required class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1B4332]">
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-xs font-bold uppercase tracking-wider text-[#34403A] mb-1.5">No. HP / WhatsApp</label>
                        <input id="customer_phone" type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" required class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1B4332]">
                    </div>
                </div>
            </div>

            {{-- Delivery Method --}}
            <div class="bg-white rounded-3xl border border-[#E6DDD0] p-6 space-y-4">
                <h2 class="font-display text-xl font-bold text-[#1B4332]">2. Metode Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-start gap-3 p-4 rounded-2xl border border-[#D8CEC0] cursor-pointer hover:border-[#1B4332]">
                        <input type="radio" name="delivery_method" value="shipping" @checked(old('delivery_method', 'shipping') === 'shipping') class="mt-1 text-[#1B4332] delivery-radio">
                        <div>
                            <p class="font-semibold text-sm text-[#1B4332]">Kirim via Ekspedisi / Kurir</p>
                            <p class="text-xs text-[#5C6460]">Dikirim ke alamat rumah Anda.</p>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-4 rounded-2xl border border-[#D8CEC0] cursor-pointer hover:border-[#1B4332]">
                        <input type="radio" name="delivery_method" value="pickup" @checked(old('delivery_method') === 'pickup') class="mt-1 text-[#1B4332] delivery-radio">
                        <div>
                            <p class="font-semibold text-sm text-[#1B4332]">Ambil di Toko (Gratis Ongkir)</p>
                            <p class="text-xs text-[#5C6460]">Ruko IBC Blok B.9 &amp; B.36, Garut.</p>
                        </div>
                    </label>
                </div>

                <div id="shipping-fields" class="space-y-4 pt-2">
                    <div>
                        <label for="courier" class="block text-xs font-bold uppercase tracking-wider text-[#34403A] mb-1.5">Pilih Kurir</label>
                        <select id="courier" name="courier" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-[#1B4332]">
                            @foreach($couriers as $courierName => $cost)
                                <option value="{{ $courierName }}" data-cost="{{ $cost }}" @selected(old('courier', 'JNE Reguler') === $courierName)>
                                    {{ $courierName }} — Rp {{ number_format($cost, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="shipping_address" class="block text-xs font-bold uppercase tracking-wider text-[#34403A] mb-1.5">Alamat Pengiriman</label>
                        <textarea id="shipping_address" name="shipping_address" rows="2" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1B4332]">{{ old('shipping_address', $user->address) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="shipping_city" class="block text-xs font-bold uppercase tracking-wider text-[#34403A] mb-1.5">Kota / Kabupaten</label>
                            <input id="shipping_city" type="text" name="shipping_city" value="{{ old('shipping_city', $user->city ?? 'Kabupaten Garut') }}" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1B4332]">
                        </div>
                        <div>
                            <label for="shipping_postal_code" class="block text-xs font-bold uppercase tracking-wider text-[#34403A] mb-1.5">Kode Pos</label>
                            <input id="shipping_postal_code" type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code) }}" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1B4332]">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-[#34403A] mb-1.5">Catatan Pesanan (Opsional)</label>
                    <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Bungkus rapi untuk kado" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1B4332]">
                </div>
            </div>

            {{-- Payment Gateway Channels --}}
            <div class="bg-white rounded-3xl border border-[#E6DDD0] p-6 space-y-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#1B4332]">3. Metode Pembayaran (Payment Gateway)</h2>
                    <p class="text-xs text-[#5C6460] mt-1">Status pembayaran akan terverifikasi otomatis setelah transaksi diselesaikan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($channels as $code => $label)
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#D8CEC0] cursor-pointer hover:border-[#1B4332] bg-[#FAF7F2]/50">
                            <input type="radio" name="payment_channel" value="{{ $code }}" @checked(old('payment_channel', 'va_bca') === $code) class="text-[#1B4332]" required>
                            <span class="text-sm font-medium text-[#1F2421]">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl border border-[#E6DDD0] p-6 space-y-4 sticky top-24">
                <h2 class="font-display text-xl font-bold text-[#1B4332]">Ringkasan Pesanan</h2>

                <div class="divide-y divide-[#F1EAE0] max-h-72 overflow-y-auto pr-1">
                    @foreach($summary['items'] as $item)
                        <div class="py-3 flex justify-between gap-3 text-sm">
                            <div>
                                <p class="font-semibold text-[#1F2421]">{{ $item->product->name }}</p>
                                <p class="text-xs text-[#5C6460]">{{ $item->variant->color_name }} &times; {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold text-[#1B4332] shrink-0">
                                Rp {{ number_format($item->line_total, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2 text-sm border-t border-[#EAE2D6] pt-4">
                    <div class="flex justify-between">
                        <span class="text-[#5C6460]">Subtotal Produk</span>
                        <span class="font-semibold">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</span>
                    </div>

                    @if($summary['is_member'])
                        <div class="flex justify-between text-emerald-700">
                            <span>Diskon Member Digital ({{ (int) $summary['discount_rate'] }}%)</span>
                            <span class="font-bold">- Rp {{ number_format($summary['discount_amount'], 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between">
                        <span class="text-[#5C6460]">Ongkos Kirim</span>
                        <span id="shipping-cost-display" class="font-semibold">Rp 15.000</span>
                    </div>
                </div>

                <div class="flex justify-between items-baseline border-t border-[#EAE2D6] pt-4">
                    <span class="font-semibold text-[#34403A]">Total Tagihan</span>
                    <span id="grand-total-display" class="text-2xl font-bold text-[#1B4332]">
                        Rp {{ number_format($summary['total_after_discount'] + 15000, 0, ',', '.') }}
                    </span>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white font-bold text-sm shadow-md transition cursor-pointer">
                    Buat Pesanan &amp; Lanjut Bayar
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    (function () {
        const baseAfterDiscount = {{ (int) $summary['total_after_discount'] }};
        const deliveryRadios = document.querySelectorAll('.delivery-radio');
        const shippingFields = document.getElementById('shipping-fields');
        const courierSelect = document.getElementById('courier');
        const shippingDisplay = document.getElementById('shipping-cost-display');
        const totalDisplay = document.getElementById('grand-total-display');

        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function refreshTotals() {
            const method = document.querySelector('.delivery-radio:checked')?.value || 'shipping';
            let shippingCost = 0;

            if (method === 'pickup') {
                shippingFields.classList.add('hidden');
                shippingCost = 0;
            } else {
                shippingFields.classList.remove('hidden');
                const opt = courierSelect.options[courierSelect.selectedIndex];
                shippingCost = parseInt(opt?.dataset.cost || '15000', 10);
            }

            shippingDisplay.textContent = shippingCost === 0 ? 'Gratis (Ambil di Toko)' : formatRupiah(shippingCost);
            totalDisplay.textContent = formatRupiah(baseAfterDiscount + shippingCost);
        }

        deliveryRadios.forEach((r) => r.addEventListener('change', refreshTotals));
        courierSelect?.addEventListener('change', refreshTotals);
        refreshTotals();
    })();
</script>
@endsection

