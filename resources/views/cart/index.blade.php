@extends('layouts.app')

@section('title', 'Keranjang Belanja - Zahra Bursa Kerudung')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold">Belanja</p>
        <h1 class="font-display text-3xl font-bold text-[#1C1917] mt-1">Keranjang Belanja</h1>
        <p class="text-sm text-[#5C6460] mt-2">Pilih produk yang ingin dibeli sekarang. Produk yang tidak dipilih tetap tersimpan di keranjang.</p>
    </div>

    @if($summary['items']->isEmpty())
        <div class="bg-white rounded-3xl border border-[#E5E5E5] p-12 text-center space-y-4">
            <h2 class="font-display text-2xl font-bold text-[#1C1917]">Keranjang Masih Kosong</h2>
            <p class="text-sm text-[#5C6460] max-w-md mx-auto">
                Jelajahi koleksi pashmina, segi empat, khimar, gamis, dan mukena dengan pengecekan stok warna real-time.
            </p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition">
                Mulai Belanja
            </a>
        </div>
    @else
        <form method="GET" action="{{ route('checkout.index') }}" id="cart-selection-form" class="space-y-6">
            {{-- Pilih Semua --}}
            <div class="bg-white rounded-2xl border border-[#E5E5E5] px-5 py-4 flex items-center justify-between gap-4">
                <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" id="select-all" class="w-4.5 h-4.5 rounded border-[#C9B9A6] text-[#6F4E37] focus:ring-[#6F4E37]" checked>
                    <span class="text-sm font-semibold text-[#1C1917]">Pilih Semua</span>
                </label>
                <span class="text-xs text-[#7A6A5D]"><span id="selected-count-label">{{ $summary['items']->count() }}</span> / {{ $summary['items']->count() }} produk dipilih</span>
            </div>

            {{-- Daftar Produk --}}
            <div class="space-y-4">
                @foreach($summary['items'] as $item)
                    <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4 sm:p-5 cart-item-row" data-item-id="{{ $item->id }}" data-line-total="{{ $item->line_total }}" data-qty="{{ $item->quantity }}">
                        <div class="flex items-start gap-3 sm:gap-4">
                            <div class="pt-1">
                                <input type="checkbox" name="selected_items[]" value="{{ $item->id }}" class="item-select w-4.5 h-4.5 rounded border-[#C9B9A6] text-[#6F4E37] focus:ring-[#6F4E37]" checked aria-label="Pilih {{ $item->product->name }}">
                            </div>
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-20 h-24 sm:w-24 sm:h-28 object-cover rounded-xl bg-[#F4EDE4] shrink-0">

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ route('catalog.show', $item->product->slug) }}" class="font-semibold text-[#1C1917] hover:underline block">
                                            {{ $item->product->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-1.5 text-xs text-[#5C6460] flex-wrap">
                                            <span class="w-3.5 h-3.5 rounded-full border border-black/15 inline-block shrink-0" style="background-color: {{ $item->variant->color_hex }}"></span>
                                            <span>Warna: <strong class="text-[#404040]">{{ $item->variant->color_name }}</strong></span>
                                            <span class="text-[#CFC6BA]">|</span>
                                            <span>Stok tersisa: {{ $item->variant->stock }}</span>
                                        </div>
                                        <p class="text-sm font-semibold text-[#6F4E37] mt-2">
                                            Rp {{ number_format($item->product->price, 0, ',', '.') }} <span class="text-xs font-normal text-[#7A6A5D]">/ pcs</span>
                                        </p>
                                    </div>

                                    <button type="submit" form="remove-item-{{ $item->id }}" class="text-xs text-red-600 hover:text-red-800 font-semibold cursor-pointer px-1 py-1 shrink-0">
                                        Hapus
                                    </button>
                                </div>

                                <div class="mt-4 pt-3 border-t border-[#F1EAE0] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div class="flex items-center gap-2">
                                        <label class="text-xs text-[#5C6460]">Jumlah</label>
                                        <input
                                            type="number"
                                            name="quantity"
                                            form="update-item-{{ $item->id }}"
                                            value="{{ $item->quantity }}"
                                            min="1"
                                            max="{{ $item->variant->stock }}"
                                            class="w-20 rounded-lg border border-[#D4D4D4] px-2 py-2 text-sm text-center font-semibold focus:outline-none focus:border-[#1C1917]"
                                        >
                                        <button type="submit" form="update-item-{{ $item->id }}" class="px-3.5 py-2 rounded-lg bg-[#F4EDE4] hover:bg-[#EAE0D0] text-[#1C1917] text-xs font-semibold cursor-pointer transition">
                                            Ubah
                                        </button>
                                    </div>

                                    <div class="text-left sm:text-right">
                                        <p class="text-[11px] uppercase tracking-wide text-[#7A6A5D]">Total</p>
                                        <p class="text-base font-bold text-[#1C1917]">
                                            Rp {{ number_format($item->line_total, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Belanja --}}
            <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 sm:p-7 space-y-5">
                <div>
                    <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold">Pembayaran</p>
                    <h2 class="font-display text-xl font-bold text-[#1C1917] mt-1">Ringkasan Belanja</h2>
                    <p class="text-xs text-[#7A6A5D] mt-1">Dihitung dari produk yang dipilih.</p>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <span class="text-[#5C6460]">Subtotal (<span id="summary-qty">{{ $summary['total_quantity'] }}</span> barang)</span>
                        <span class="font-semibold text-[#1C1917]" id="summary-subtotal">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</span>
                    </div>

                    @if($summary['is_member'])
                        <div class="flex justify-between gap-4 text-emerald-700" id="summary-discount-row">
                            <span>Diskon Member Digital ({{ (int) $summary['discount_rate'] }}%)</span>
                            <span class="font-bold" id="summary-discount">- Rp {{ number_format($summary['discount_amount'], 0, ',', '.') }}</span>
                        </div>
                        <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
                            Kode Member Aktif: <strong>{{ $summary['member_code'] }}</strong>
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-[#FAF3E8] border border-[#E8D5B7] text-xs text-[#6E4921]">
                            @auth
                                <p class="font-semibold text-[#1C1917]">Belum jadi Member Digital?</p>
                                <p class="mt-0.5 leading-relaxed">Aktifkan gratis untuk langsung hemat 10% dari produk yang Anda pilih.</p>
                                <a href="{{ route('member.index') }}" class="inline-block mt-2 font-bold text-[#1C1917] underline">
                                    Aktifkan Member Digital &rarr;
                                </a>
                            @else
                                <p class="font-semibold text-[#1C1917]">Punya Member Digital?</p>
                                <p class="mt-0.5 leading-relaxed">Masuk atau daftar akun member untuk otomatis menikmati potongan 10%.</p>
                                <a href="{{ route('login') }}" class="inline-block mt-2 font-bold text-[#1C1917] underline">
                                    Masuk Akun &rarr;
                                </a>
                            @endauth
                        </div>
                    @endif
                </div>

                <div class="flex justify-between items-baseline gap-4 border-t border-[#E5E5E5] pt-4">
                    <span class="text-sm font-semibold text-[#404040]">Estimasi Total</span>
                    <span class="text-2xl font-bold text-[#1C1917]" id="summary-total">
                        Rp {{ number_format($summary['total_after_discount'], 0, ',', '.') }}
                    </span>
                </div>

                <p id="selection-warning" class="hidden text-xs text-red-600">Pilih produk yang ingin dibeli terlebih dahulu.</p>

                <div class="space-y-3 pt-1">
                    @auth
                        <button type="submit" id="checkout-btn" class="block w-full text-center py-3.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm shadow-md transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Checkout (<span id="checkout-count">{{ $summary['items']->count() }}</span> Produk)
                        </button>
                    @else
                        <a href="{{ route('login') }}" id="checkout-login-btn" class="block w-full text-center py-3.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm shadow-md transition">
                            Masuk untuk Checkout
                        </a>
                    @endauth

                    <a href="{{ route('catalog.index') }}" class="block w-full text-center py-3 rounded-xl border border-[#D4D4D4] text-sm font-semibold text-[#5C6460] hover:bg-[#FAF8F5] transition">
                        Tambah Produk Lain
                    </a>
                </div>
            </div>
        </form>

        {{-- Hidden per-item forms (kept outside checkout form to avoid nesting) --}}
        @foreach($summary['items'] as $item)
            <form id="update-item-{{ $item->id }}" method="POST" action="{{ route('cart.update', $item) }}" class="hidden">
                @csrf
                @method('PATCH')
            </form>
            <form id="remove-item-{{ $item->id }}" method="POST" action="{{ route('cart.remove', $item) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <script>
        (function () {
            const selectAll = document.getElementById('select-all');
            const checkboxes = Array.from(document.querySelectorAll('.item-select'));
            const rows = Array.from(document.querySelectorAll('.cart-item-row'));
            const countLabel = document.getElementById('selected-count-label');
            const checkoutCount = document.getElementById('checkout-count');
            const checkoutBtn = document.getElementById('checkout-btn');
            const warning = document.getElementById('selection-warning');
            const qtyEl = document.getElementById('summary-qty');
            const subtotalEl = document.getElementById('summary-subtotal');
            const discountEl = document.getElementById('summary-discount');
            const totalEl = document.getElementById('summary-total');
            const isMember = {{ $summary['is_member'] ? 'true' : 'false' }};
            const discountRate = {{ (float) $summary['discount_rate'] }};

            function fmt(n) { return 'Rp ' + Math.max(0, Math.round(n)).toLocaleString('id-ID'); }

            function recalc() {
                let subtotal = 0;
                let qty = 0;
                let count = 0;
                rows.forEach((row) => {
                    const cb = row.querySelector('.item-select');
                    if (cb && cb.checked) {
                        subtotal += parseInt(row.dataset.lineTotal || '0', 10);
                        qty += parseInt(row.dataset.qty || '0', 10);
                        count += 1;
                    }
                });
                const discount = isMember ? Math.round(subtotal * (discountRate / 100)) : 0;
                const total = Math.max(0, subtotal - discount);

                if (countLabel) countLabel.textContent = String(count);
                if (checkoutCount) checkoutCount.textContent = String(count);
                if (qtyEl) qtyEl.textContent = String(qty);
                if (subtotalEl) subtotalEl.textContent = fmt(subtotal);
                if (discountEl) discountEl.textContent = '- ' + fmt(discount);
                if (totalEl) totalEl.textContent = fmt(total);

                const all = checkboxes.length > 0 && checkboxes.every(c => c.checked);
                const some = checkboxes.some(c => c.checked);
                if (selectAll) { selectAll.checked = all; selectAll.indeterminate = some && !all; }
                if (checkoutBtn) checkoutBtn.disabled = !some;
                if (warning) warning.classList.toggle('hidden', some);
            }

            if (selectAll) {
                selectAll.addEventListener('change', () => {
                    checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
                    recalc();
                });
            }
            checkboxes.forEach(cb => cb.addEventListener('change', recalc));

            const form = document.getElementById('cart-selection-form');
            if (form) {
                form.addEventListener('submit', (e) => {
                    const some = checkboxes.some(c => c.checked);
                    if (!some) {
                        e.preventDefault();
                        if (warning) warning.classList.remove('hidden');
                    }
                });
            }

            recalc();
        })();
        </script>
    @endif
</div>
@endsection
