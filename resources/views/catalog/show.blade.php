@extends('layouts.app')

@section('title', $product->name . ' — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb --}}
    <nav class="text-xs text-[#6B7280] mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-[#1B4332]">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.index', ['category' => $product->category?->slug]) }}" class="hover:text-[#1B4332]">
            {{ $product->category?->name ?? 'Katalog' }}
        </a>
        <span>/</span>
        <span class="text-[#1B4332] font-semibold">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-[#E6DDD0] p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
        {{-- Product Image --}}
        <div class="lg:col-span-5">
            <div class="aspect-[4/4.6] rounded-2xl bg-[#F3ECE1] overflow-hidden border border-[#EAE2D6]">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Product Info & Real-Time Variant Selector --}}
        <div class="lg:col-span-7 flex flex-col">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full bg-[#E8EFEA] text-[#1B4332] text-xs font-bold">
                    {{ $product->category?->name }}
                </span>
                <span class="text-xs text-[#6B7280]">SKU: {{ $product->sku }}</span>
            </div>

            <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#1B4332] leading-snug">
                {{ $product->name }}
            </h1>

            <div class="mt-4 flex flex-wrap items-baseline gap-4">
                <p class="text-2xl sm:text-3xl font-bold text-[#1B4332]">
                    {{ $product->formatted_price }}
                </p>
                <div class="px-3 py-1.5 rounded-xl bg-[#FAF3E8] border border-[#E8D5B7] text-xs font-semibold text-[#8C5B28]">
                    Harga Member Digital (-10%): Rp {{ number_format((int) round($product->price * 0.9), 0, ',', '.') }}
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mt-5 p-4 rounded-2xl bg-[#FAF7F2] border border-[#EDE5D9] text-sm">
                <div>
                    <span class="text-xs text-[#6B7280] block">Bahan</span>
                    <span class="font-semibold text-[#1F2421]">{{ $product->material ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-[#6B7280] block">Ukuran</span>
                    <span class="font-semibold text-[#1F2421]">{{ $product->size ?: '-' }}</span>
                </div>
            </div>

            @if($product->description)
                <p class="text-sm text-[#4B5563] leading-relaxed mt-5">
                    {{ $product->description }}
                </p>
            @endif

            {{-- Add to Cart Form with Per-Color Stock Selector --}}
            @php
                $firstAvailable = $product->variants->firstWhere('stock', '>', 0);
            @endphp

            <form method="POST" action="{{ route('cart.add') }}" class="mt-6 pt-6 border-t border-[#EAE2D6] space-y-5">
                @csrf

                <div>
                    <div class="flex items-center justify-between mb-2.5">
                        <label class="text-sm font-bold text-[#1B4332]">Pilih Warna &amp; Cek Ketersediaan Stok</label>
                        <span id="selected-stock-badge" class="text-xs font-semibold text-[#2D6A4F]">
                            @if($firstAvailable)
                                {{ $firstAvailable->color_name }}: Tersedia {{ $firstAvailable->stock }} pcs
                            @else
                                Semua varian warna sedang habis
                            @endif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($product->variants as $variant)
                            @php
                                $isSelected = $firstAvailable && $firstAvailable->id === $variant->id;
                            @endphp
                            <label class="relative flex items-center justify-between gap-3 p-3 rounded-xl border cursor-pointer transition {{ $variant->stock > 0 ? 'hover:border-[#1B4332] bg-white' : 'bg-gray-50 opacity-60 cursor-not-allowed' }} {{ $isSelected ? 'border-[#1B4332] ring-2 ring-[#1B4332]/15' : 'border-[#D8CEC0]' }}">
                                <div class="flex items-center gap-2.5">
                                    <input
                                        type="radio"
                                        name="variant_id"
                                        value="{{ $variant->id }}"
                                        data-color="{{ $variant->color_name }}"
                                        data-stock="{{ $variant->stock }}"
                                        @checked($isSelected)
                                        @disabled($variant->stock <= 0)
                                        class="variant-radio text-[#1B4332] focus:ring-[#1B4332]"
                                        required
                                    >
                                    <span class="w-5 h-5 rounded-full border border-black/20 shrink-0" style="background-color: {{ $variant->color_hex }}"></span>
                                    <span class="text-sm font-medium text-[#1F2421]">{{ $variant->color_name }}</span>
                                </div>
                                <span class="text-xs font-semibold {{ $variant->stock > 5 ? 'text-emerald-700' : ($variant->stock > 0 ? 'text-amber-700' : 'text-red-600') }}">
                                    {{ $variant->stock > 0 ? "Stok: {$variant->stock}" : 'Habis' }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <div>
                        <label for="quantity" class="block text-xs font-semibold text-[#5C6460] mb-1">Jumlah</label>
                        <input
                            id="quantity"
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="{{ $firstAvailable ? $firstAvailable->stock : 1 }}"
                            class="w-24 rounded-xl border border-[#D8CEC0] px-3 py-2.5 text-sm font-semibold text-center focus:outline-none focus:border-[#1B4332]"
                        >
                    </div>

                    <div class="flex-1 pt-5">
                        <button
                            type="submit"
                            @disabled(! $firstAvailable)
                            class="w-full py-3.5 px-6 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold text-sm shadow-md transition cursor-pointer"
                        >
                            {{ $firstAvailable ? '+ Tambah ke Keranjang Belanja' : 'Stok Sedang Habis' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
        <section class="mt-14">
            <h2 class="font-display text-2xl font-bold text-[#1B4332] mb-6">Produk Serupa Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
    document.querySelectorAll('.variant-radio').forEach((radio) => {
        radio.addEventListener('change', (e) => {
            const stock = parseInt(e.target.dataset.stock || '1', 10);
            const color = e.target.dataset.color || '';
            const badge = document.getElementById('selected-stock-badge');
            const qtyInput = document.getElementById('quantity');

            if (badge) {
                badge.textContent = `${color}: Tersedia ${stock} pcs`;
            }
            if (qtyInput) {
                qtyInput.max = stock;
                if (parseInt(qtyInput.value, 10) > stock) {
                    qtyInput.value = stock;
                }
            }

            document.querySelectorAll('.variant-radio').forEach((r) => {
                const label = r.closest('label');
                if (r.checked) {
                    label.classList.add('border-[#1B4332]', 'ring-2', 'ring-[#1B4332]/15');
                    label.classList.remove('border-[#D8CEC0]');
                } else {
                    label.classList.remove('border-[#1B4332]', 'ring-2', 'ring-[#1B4332]/15');
                    label.classList.add('border-[#D8CEC0]');
                }
            });
        });
    });
</script>
@endsection

