@extends('layouts.app')

@section('title', 'Checkout Pemesanan - Zahra Bursa Kerudung')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold">Langkah Terakhir</p>
        <h1 class="font-display text-3xl font-bold text-[#1C1917]">Checkout &amp; Pilih Pembayaran</h1>
        @if($isBuyNow)
            <p class="mt-2 text-sm text-[#5C6460]">Anda sedang membeli langsung 1 produk terpilih (tidak termasuk item lain di keranjang).</p>
        @endif
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form" class="space-y-6">
        @csrf
        @if(!empty($selectedItemIds))
            @foreach($selectedItemIds as $sid)
                <input type="hidden" name="selected_items[]" value="{{ $sid }}">
            @endforeach
        @endif

        {{-- 1. Alamat Pengiriman (ringkas ala Shopee) --}}
        <div id="address-section" class="bg-white rounded-3xl border border-[#E5E5E5] p-6 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#FAF3E8] text-[#6F4E37]">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    </span>
                    <h2 class="font-display text-xl font-bold text-[#1C1917]">Alamat Pengiriman</h2>
                </div>
                <button type="button" id="btn-change-address" class="text-sm font-semibold text-[#6F4E37] hover:text-[#1C1917] {{ $addresses->isEmpty() ? 'hidden' : '' }}">Ubah</button>
            </div>

            @if($addresses->isNotEmpty())
                <div id="selected-address-card" class="rounded-2xl border border-[#EADBC8] bg-[#FBF8F3] p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="text-sm font-bold text-[#1C1917]" id="addr-recipient">{{ $defaultAddress->recipient_name }}</p>
                                <span class="text-sm text-[#5C6460]" id="addr-phone">{{ $defaultAddress->phone }}</span>
                                <span id="addr-default-badge" class="px-2 py-0.5 rounded-full bg-[#1C1917] text-white text-[10px] font-bold uppercase tracking-wide {{ $defaultAddress->is_default ? '' : 'hidden' }}">Alamat Utama</span>
                                <span id="addr-label" class="px-2 py-0.5 rounded-full bg-[#F4EDE4] text-[#6F4E37] text-[10px] font-bold uppercase">{{ $defaultAddress->label }}</span>
                            </div>
                            <p class="text-sm text-[#404040] mt-2 leading-relaxed" id="addr-full">{{ $defaultAddress->full_address }}</p>
                            <p class="text-xs text-[#7A6A5D] mt-1 {{ $defaultAddress->courier_note ? '' : 'hidden' }}" id="addr-note">Catatan: {{ $defaultAddress->courier_note }}</p>
                        </div>
                    </div>
                    <input type="hidden" name="address_id" id="address_id" value="{{ old('address_id', $defaultAddress->id) }}">
                </div>
            @else
                <div id="no-address-card" class="rounded-2xl border border-dashed border-[#D4C4B2] bg-[#FBF8F3] p-5">
                    <p class="text-sm font-semibold text-[#1C1917]">Belum ada alamat tersimpan</p>
                    <p class="text-sm text-[#5C6460] mt-1">Tambahkan alamat pengiriman agar pesanan dapat dikirim ke tujuan Anda.</p>
                    <a href="{{ route('addresses.create', ['redirect_to' => url()->full()]) }}" class="mt-3 inline-flex items-center px-4 py-2 rounded-xl bg-[#1C1917] text-white text-xs font-bold hover:bg-[#6F4E37] transition">+ Tambah Alamat</a>
                    <input type="hidden" name="address_id" id="address_id" value="">
                </div>
            @endif

            {{-- Panel pilih alamat (tampil saat Ubah diklik) --}}
            <div id="address-picker" class="hidden space-y-3 pt-1">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-[#1C1917]">Pilih alamat pengiriman</p>
                    <a href="{{ route('addresses.index') }}" class="text-xs font-semibold text-[#6F4E37] hover:text-[#1C1917] underline">Kelola / ubah alamat</a>
                </div>
                <div class="space-y-2.5" id="address-list">
                    @foreach($addresses as $addr)
                        <label class="block rounded-2xl border border-[#D4D4D4] p-4 cursor-pointer hover:border-[#6F4E37] has-[:checked]:border-[#6F4E37] has-[:checked]:bg-[#FAF8F5] transition">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="pick_address" value="{{ $addr->id }}" class="mt-1 pick-address-radio text-[#6F4E37] focus:ring-[#6F4E37]" @checked($addr->id === ($defaultAddress->id ?? null))
                                    data-recipient="{{ e($addr->recipient_name) }}" data-phone="{{ e($addr->phone) }}" data-label="{{ e($addr->label) }}" data-full="{{ e($addr->full_address) }}" data-note="{{ e($addr->courier_note) }}" data-default="{{ $addr->is_default ? '1' : '0' }}">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-sm font-bold text-[#1C1917]">{{ $addr->recipient_name }}</span>
                                        <span class="text-xs text-[#5C6460]">{{ $addr->phone }}</span>
                                        @if($addr->is_default)
                                            <span class="px-2 py-0.5 rounded-full bg-[#1C1917] text-white text-[10px] font-bold uppercase tracking-wide">Alamat Utama</span>
                                        @endif
                                        <span class="px-2 py-0.5 rounded-full bg-[#F4EDE4] text-[#6F4E37] text-[10px] font-bold uppercase">{{ $addr->label }}</span>
                                    </div>
                                    <p class="text-sm text-[#404040] mt-1 leading-relaxed">{{ $addr->full_address }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                <div class="flex flex-wrap gap-2 pt-1">
                    <button type="button" id="btn-use-address" class="px-4 py-2 rounded-xl bg-[#1C1917] text-white text-xs font-bold hover:bg-[#6F4E37] transition">Gunakan Alamat Ini</button>
                    <a href="{{ route('addresses.create', ['redirect_to' => url()->full()]) }}" class="px-4 py-2 rounded-xl border border-[#D4D4D4] text-xs font-semibold text-[#1C1917] hover:bg-[#FAF8F5]">+ Tambah Alamat Baru</a>
                    <button type="button" id="btn-cancel-pick" class="px-4 py-2 rounded-xl border border-[#D4D4D4] text-xs font-semibold text-[#5C6460] hover:bg-[#FAF8F5]">Batal</button>
                </div>
                <p class="text-[11px] text-[#7A6A5D]">Memilih alamat untuk checkout ini tidak mengubah alamat utama akun.</p>
            </div>
        </div>

        {{-- 2. Metode Penerimaan Pesanan --}}
        <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-[#1C1917]">Metode Penerimaan Pesanan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex items-start gap-3 p-4 rounded-2xl border border-[#D4D4D4] cursor-pointer hover:border-[#1C1917] has-[:checked]:border-[#1C1917] has-[:checked]:bg-[#FAF8F5]">
                    <input type="radio" name="delivery_method" value="shipping" @checked(old('delivery_method', 'shipping') === 'shipping') class="mt-1 text-[#1C1917] delivery-radio">
                    <div>
                        <p class="font-semibold text-sm text-[#1C1917]">Diantar ke Alamat</p>
                        <p class="text-xs text-[#5C6460]">Ongkir diinformasikan admin via WhatsApp setelah pembayaran produk.</p>
                    </div>
                </label>
                <label class="flex items-start gap-3 p-4 rounded-2xl border border-[#D4D4D4] cursor-pointer hover:border-[#1C1917] has-[:checked]:border-[#1C1917] has-[:checked]:bg-[#FAF8F5]">
                    <input type="radio" name="delivery_method" value="pickup" @checked(old('delivery_method') === 'pickup') class="mt-1 text-[#1C1917] delivery-radio">
                    <div>
                        <p class="font-semibold text-sm text-[#1C1917]">Ambil di Toko (Gratis Ongkir)</p>
                        <p class="text-xs text-[#5C6460]">Ruko IBC Blok B.9 &amp; B.36, Garut.</p>
                    </div>
                </label>
            </div>

            <div id="shipping-info-box" class="rounded-2xl border border-[#D8C08A]/60 bg-[#FBF6EE] p-4 sm:p-5">
                <p class="text-sm font-bold text-[#3B241B]">Informasi Pengiriman</p>
                <p class="mt-2 text-sm leading-relaxed text-[#5C4033]">Biaya pengiriman <span class="font-semibold">belum termasuk</span> dalam total pembayaran produk. Setelah pembayaran produk berhasil, admin Zahra Bursa Kerudung akan menghubungi Anda melalui WhatsApp untuk menginformasikan nama ekspedisi, biaya ongkir, dan petunjuk pembayaran ongkir.</p>
                <ul class="mt-3 space-y-1.5 text-xs text-[#5C4033] list-disc list-inside">
                    <li>Pembayaran produk dilakukan melalui website.</li>
                    <li>Pembayaran ongkir dilakukan secara terpisah melalui transfer ke rekening resmi toko sesuai informasi dari admin.</li>
                    <li>Pesanan akan dikirim setelah pembayaran ongkir dikonfirmasi oleh admin.</li>
                    <li>Pastikan nomor WhatsApp pelanggan aktif dan dapat dihubungi.</li>
                </ul>
            </div>

            <div id="pickup-contact-box" class="hidden rounded-2xl border border-[#E5E5E5] bg-[#FAFAFA] p-4 sm:p-5 space-y-3">
                <p class="text-sm font-bold text-[#1C1917]">Data Pengambil Pesanan</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Pengambil</label>
                        <input type="text" id="pickup_name_input" value="{{ old('customer_name', $defaultAddress->recipient_name ?? $user->name) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]" placeholder="Nama lengkap">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">No. HP / WhatsApp</label>
                        <input type="text" id="pickup_phone_input" value="{{ old('customer_phone', $defaultAddress->phone ?? $user->phone) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <p class="text-[11px] text-[#7A6A5D]">Nama & nomor ini digunakan untuk konfirmasi saat ambil di toko.</p>
            </div>
        </div>

        {{-- 3. Ringkasan Pesanan --}}
        <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-[#1C1917]">Ringkasan Pesanan</h2>
            <div class="divide-y divide-[#F1EAE0]">
                @foreach($summary['items'] as $item)
                    <div class="py-3 flex justify-between gap-3 text-sm">
                        <div>
                            <p class="font-semibold text-[#1C1917]">{{ $item->product->name }}</p>
                            <p class="text-xs text-[#5C6460]">{{ $item->variant->color_name }} &times; {{ $item->quantity }}</p>
                        </div>
                        <p class="font-semibold text-[#1C1917] shrink-0">Rp {{ number_format($item->line_total, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
            <div class="space-y-2 text-sm border-t border-[#E5E5E5] pt-4">
                <div class="flex justify-between"><span class="text-[#5C6460]">Subtotal Produk</span><span class="font-semibold">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</span></div>
                @if($summary['is_member'])
                    <div class="flex justify-between text-emerald-700"><span>Diskon Member Digital ({{ (int) $summary['discount_rate'] }}%)</span><span class="font-bold">- Rp {{ number_format($summary['discount_amount'], 0, ',', '.') }}</span></div>
                @endif
                <div class="flex justify-between items-start gap-3"><span class="text-[#5C6460]">Ongkos Kirim</span><span id="shipping-cost-display" class="font-semibold text-right">Belum ditentukan (dihubungi via WhatsApp)</span></div>
            </div>
            <div class="flex justify-between items-baseline border-t border-[#E5E5E5] pt-4">
                <span class="font-semibold text-[#404040]">Total Bayar Produk</span>
                <span class="text-2xl font-bold text-[#1C1917]">Rp {{ number_format($summary['total_after_discount'], 0, ',', '.') }}</span>
            </div>
            <p class="text-[11px] text-[#7A6A5D]">Ongkir (jika diantar) diinformasikan admin setelah pembayaran produk berhasil dan dibayar terpisah.</p>
        </div>

        {{-- 4. Metode Pembayaran (ringkas, pilih via modal) --}}
        <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#1C1917]">Metode Pembayaran</h2>
                    <p class="text-xs text-[#5C6460] mt-1">Pembayaran produk diverifikasi otomatis. Ongkir (jika diantar) dibayar terpisah.</p>
                </div>
                <button type="button" id="btn-open-payment" class="shrink-0 text-sm font-semibold text-[#6F4E37] hover:text-[#1C1917]">Pilih</button>
            </div>

            <div class="rounded-2xl border border-[#EADBC8] bg-[#FBF8F3] p-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <span id="payment-icon" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-[#E5E5E5] text-[#6F4E37]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs text-[#7A6A5D]">Metode terpilih</p>
                        <p id="payment-selected-label" class="text-sm font-semibold text-[#1C1917] truncate">Pilih metode pembayaran</p>
                    </div>
                </div>
                <span class="text-xs font-semibold text-[#6F4E37]">Ubah</span>
            </div>
            <p id="payment-error" class="hidden text-xs text-red-600">Pilih metode pembayaran terlebih dahulu.</p>

            @php
                $selectedChannel = old('payment_channel', '');
                $channelGroups = [
                    'Transfer Bank / Virtual Account' => ['va_bca','va_bni','va_bri','va_mandiri'],
                    'QRIS' => ['qris'],
                    'E-Wallet' => ['gopay','dana'],
                    'Kartu Kredit/Debit' => ['credit_card'],
                ];
            @endphp
            <input type="hidden" name="payment_channel" id="payment_channel" value="{{ $selectedChannel }}">

            {{-- Modal pilihan pembayaran --}}
            <div id="payment-modal" class="hidden fixed inset-0 z-[70]" aria-hidden="true">
                <div class="absolute inset-0 bg-black/45" id="payment-modal-backdrop"></div>
                <div class="absolute inset-x-0 bottom-0 sm:inset-0 sm:flex sm:items-center sm:justify-center p-0 sm:p-4">
                    <div class="bg-white rounded-t-3xl sm:rounded-3xl border border-[#E5E5E5] w-full sm:max-w-2xl max-h-[85vh] overflow-hidden shadow-2xl">
                        <div class="px-5 py-4 border-b border-[#EFE7DC] flex items-center justify-between gap-3">
                            <div>
                                <h3 class="font-display text-lg font-bold text-[#1C1917]">Pilih Metode Pembayaran</h3>
                                <p class="text-xs text-[#7A6A5D] mt-0.5">Pilih satu metode untuk pembayaran produk.</p>
                            </div>
                            <button type="button" id="btn-close-payment" class="w-9 h-9 rounded-full border border-[#E5E5E5] text-[#5C6460] hover:bg-[#FAF8F5]">?</button>
                        </div>
                        <div class="p-5 overflow-y-auto max-h-[60vh] space-y-5">
                            @foreach($channelGroups as $groupLabel => $codes)
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#6F4E37] mb-2.5">{{ $groupLabel }}</p>
                                    <div class="space-y-2">
                                        @foreach($codes as $code)
                                            @if(isset($channels[$code]))
                                                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#D4D4D4] cursor-pointer hover:border-[#6F4E37] has-[:checked]:border-[#6F4E37] has-[:checked]:bg-[#FAF8F5] transition">
                                                    <input type="radio" name="payment_channel_choice" value="{{ $code }}" data-label="{{ $channels[$code] }}" class="payment-choice text-[#6F4E37] focus:ring-[#6F4E37]" @checked($selectedChannel === $code)>
                                                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#F7F3EE] border border-[#EAE2D8] text-[#6F4E37] shrink-0">
                                                        @if($code === 'qris')
                                                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h1v1h-1zM17 14h1v1h-1zM14 17h1v1h-1zM17 17h1v1h-1zM11 11h2v2h-2z"/></svg>
                                                        @elseif(str_starts_with($code,'va_'))
                                                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18v9H3zM3 10.5h18M7.5 14.25h3"/></svg>
                                                        @elseif($code === 'credit_card')
                                                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg>
                                                        @else
                                                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0-2.25-6H5.25L3 12"/></svg>
                                                        @endif
                                                    </span>
                                                    <span class="text-sm font-medium text-[#1C1917]">{{ $channels[$code] }}</span>
                                                </label>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="px-5 py-4 border-t border-[#EFE7DC] bg-[#FFFCF8] flex items-center justify-end gap-2">
                            <button type="button" id="btn-cancel-payment" class="px-4 py-2.5 rounded-xl border border-[#D4D4D4] text-sm font-semibold text-[#5C6460] hover:bg-[#FAF8F5]">Batal</button>
                            <button type="button" id="btn-confirm-payment" class="px-5 py-2.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold">Konfirmasi</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. Catatan + Tombol --}}
        <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 space-y-4">
            <div>
                <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Catatan Pesanan (Opsional)</label>
                <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Bungkus rapi untuk kado" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm shadow-md transition cursor-pointer">Buat Pesanan &amp; Lanjut Bayar Produk</button>
        </div>

        {{-- Hidden receiver fields for pickup (synced from chosen address/default) --}}
        <input type="hidden" name="customer_name" id="customer_name_field" value="{{ old('customer_name', $defaultAddress->recipient_name ?? $user->name) }}">
        <input type="hidden" name="customer_phone" id="customer_phone_field" value="{{ old('customer_phone', $defaultAddress->phone ?? $user->phone) }}">
    </form>
</div>

<script>
(function () {
    const deliveryRadios = document.querySelectorAll('.delivery-radio');
    const shippingDisplay = document.getElementById('shipping-cost-display');
    const addressSection = document.getElementById('address-section');
    const shippingInfoBox = document.getElementById('shipping-info-box');
    const addressIdInput = document.getElementById('address_id');
    const pickBtn = document.getElementById('btn-change-address');
    const picker = document.getElementById('address-picker');
    const useBtn = document.getElementById('btn-use-address');
    const cancelPick = document.getElementById('btn-cancel-pick');
    const nameField = document.getElementById('customer_name_field');
    const phoneField = document.getElementById('customer_phone_field');

    const pickupBox = document.getElementById('pickup-contact-box');
    const pickupName = document.getElementById('pickup_name_input');
    const pickupPhone = document.getElementById('pickup_phone_input');

    function syncPickupToHidden() {
        if (pickupName && nameField) nameField.value = pickupName.value.trim();
        if (pickupPhone && phoneField) phoneField.value = pickupPhone.value.trim();
    }

    function refreshDeliveryUI() {
        const method = document.querySelector('.delivery-radio:checked')?.value || 'shipping';
        const isPickup = method === 'pickup';
        if (addressSection) addressSection.classList.toggle('hidden', isPickup);
        if (shippingInfoBox) shippingInfoBox.classList.toggle('hidden', isPickup);
        if (pickupBox) pickupBox.classList.toggle('hidden', !isPickup);
        if (shippingDisplay) shippingDisplay.textContent = isPickup ? 'Gratis (Ambil di Toko)' : 'Belum ditentukan (dihubungi via WhatsApp)';
        if (isPickup) syncPickupToHidden();
    }
    deliveryRadios.forEach((r) => r.addEventListener('change', refreshDeliveryUI));
    refreshDeliveryUI();

    function openPicker() { if (picker) picker.classList.remove('hidden'); }
    function closePicker() { if (picker) picker.classList.add('hidden'); }

    if (pickBtn) pickBtn.addEventListener('click', () => { if (picker && !picker.classList.contains('hidden')) closePicker(); else openPicker(); });
    if (cancelPick) cancelPick.addEventListener('click', closePicker);

    if (useBtn) useBtn.addEventListener('click', () => {
        const picked = document.querySelector('.pick-address-radio:checked');
        if (!picked) return;
        if (addressIdInput) addressIdInput.value = picked.value;
        const r = document.getElementById('addr-recipient'); if (r) r.textContent = picked.dataset.recipient || '';
        const p = document.getElementById('addr-phone'); if (p) p.textContent = picked.dataset.phone || '';
        const l = document.getElementById('addr-label'); if (l) l.textContent = picked.dataset.label || '';
        const f = document.getElementById('addr-full'); if (f) f.textContent = picked.dataset.full || '';
        const n = document.getElementById('addr-note'); if (n) { n.textContent = picked.dataset.note ? ('Catatan: ' + picked.dataset.note) : ''; n.classList.toggle('hidden', !picked.dataset.note); }
        const b = document.getElementById('addr-default-badge'); if (b) b.classList.toggle('hidden', picked.dataset.default !== '1');
        if (nameField) nameField.value = picked.dataset.recipient || nameField.value;
        if (phoneField) phoneField.value = picked.dataset.phone || phoneField.value;
        closePicker();
        const card = document.getElementById('selected-address-card');
        if (card) card.classList.remove('hidden');
        const noCard = document.getElementById('no-address-card');
        if (noCard) noCard.classList.add('hidden');
        const changeBtn = document.getElementById('btn-change-address');
        if (changeBtn) changeBtn.classList.remove('hidden');
    });

    // Payment modal
    const paymentModal = document.getElementById('payment-modal');
    const paymentInput = document.getElementById('payment_channel');
    const paymentLabel = document.getElementById('payment-selected-label');
    const paymentError = document.getElementById('payment-error');
    const openPayment = document.getElementById('btn-open-payment');
    const closePayment = document.getElementById('btn-close-payment');
    const cancelPayment = document.getElementById('btn-cancel-payment');
    const backdropPayment = document.getElementById('payment-modal-backdrop');
    const confirmPayment = document.getElementById('btn-confirm-payment');

    function setPaymentLabel(code, label) {
        if (paymentLabel) paymentLabel.textContent = label || 'Pilih metode pembayaran';
        if (openPayment) openPayment.textContent = (code ? 'Ubah' : 'Pilih');
    }
    function openPaymentModal() {
        if (!paymentModal) return;
        // sync radio with current hidden value
        const current = paymentInput ? paymentInput.value : '';
        document.querySelectorAll('.payment-choice').forEach(r => { r.checked = (r.value === current); });
        paymentModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closePaymentModal() { if (!paymentModal) return; paymentModal.classList.add('hidden'); document.body.style.overflow = ''; }

    if (openPayment) openPayment.addEventListener('click', openPaymentModal);
    // clicking the summary card also opens
    const paymentSummaryCard = paymentLabel ? paymentLabel.closest('.rounded-2xl') : null;
    if (paymentSummaryCard) { paymentSummaryCard.classList.add('cursor-pointer'); paymentSummaryCard.addEventListener('click', openPaymentModal); }
    if (closePayment) closePayment.addEventListener('click', closePaymentModal);
    if (cancelPayment) cancelPayment.addEventListener('click', closePaymentModal);
    if (backdropPayment) backdropPayment.addEventListener('click', closePaymentModal);
    if (confirmPayment) confirmPayment.addEventListener('click', () => {
        const picked = document.querySelector('.payment-choice:checked');
        if (!picked) { if (paymentError) paymentError.classList.remove('hidden'); return; }
        if (paymentInput) paymentInput.value = picked.value;
        setPaymentLabel(picked.value, picked.dataset.label || picked.value);
        if (paymentError) paymentError.classList.add('hidden');
        closePaymentModal();
    });

    // init label from old value
    const initial = paymentInput ? paymentInput.value : '';
    if (initial) {
        const radio = document.querySelector('.payment-choice[value="' + CSS.escape(initial) + '"]');
        if (radio) setPaymentLabel(initial, radio.dataset.label || initial);
    } else {
        setPaymentLabel('', '');
    }

    // validate before submit
    const form = document.getElementById('checkout-form');
    if (form) form.addEventListener('submit', (e) => {
        const method = document.querySelector('.delivery-radio:checked')?.value || 'shipping';
        if (method === 'pickup') {
            syncPickupToHidden();
            if (!nameField.value || !phoneField.value) {
                e.preventDefault();
                alert('Isi nama dan nomor WhatsApp pengambil pesanan.');
                if (pickupName && !pickupName.value.trim()) pickupName.focus(); else if (pickupPhone) pickupPhone.focus();
                return;
            }
        } else {
            const addrId = addressIdInput ? addressIdInput.value : '';
            if (!addrId) {
                e.preventDefault();
                openPicker();
                alert('Pilih alamat pengiriman atau tambah alamat baru terlebih dahulu.');
                return;
            }
        }
        if (!paymentInput || !paymentInput.value) {
            e.preventDefault();
            if (paymentError) paymentError.classList.remove('hidden');
            openPaymentModal();
            return;
        }
    });
})();
</script>
@endsection
