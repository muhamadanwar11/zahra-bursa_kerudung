@props(['product', 'showActions' => true])

@php
    $activeVariants = $product->variants->where('is_active', true);
    $totalStock = (int) $activeVariants->sum('stock');
    $productUrl = route('catalog.show', $product->slug);
@endphp

<article class="group bg-white rounded-2xl border border-neutral-200/80 overflow-hidden hover:border-[#C8A98E] transition-colors duration-300 flex flex-col {{ $showActions ? '' : 'relative cursor-pointer' }}">
    @unless($showActions)
        <a href="{{ $productUrl }}" class="absolute inset-0 z-10" aria-label="Lihat detail {{ $product->name }}"></a>
    @endunless

    <div class="relative block aspect-[4/4.4] bg-[#F7F7F7] overflow-hidden">
        @if($showActions)
            <a href="{{ $productUrl }}" class="block w-full h-full">
        @endif
        <img
            src="{{ $product->image_url }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500 ease-out"
        >
        @if($showActions)
            </a>
        @endif

        @if($totalStock === 0)
            <span class="absolute top-3 left-3 z-20 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-neutral-600 pointer-events-none">
                Habis
            </span>
        @endif
    </div>

    <div class="p-5 flex-1 flex flex-col">
        <p class="text-[11px] uppercase tracking-[0.14em] font-semibold text-[#6F4E37] mb-1.5">
            {{ $product->category?->name ?? 'Koleksi' }}
        </p>

        @if($showActions)
            <a href="{{ $productUrl }}" class="font-semibold text-[15px] text-[#1C1917] group-hover:text-[#6F4E37] transition line-clamp-2 leading-snug mb-3">
                {{ $product->name }}
            </a>
        @else
            <h3 class="font-semibold text-[15px] text-[#1C1917] group-hover:text-[#6F4E37] transition line-clamp-2 leading-snug mb-3">
                {{ $product->name }}
            </h3>
        @endif

        <div class="flex items-center gap-1.5 flex-wrap mb-4">
            @foreach($activeVariants->take(5) as $variant)
                <span
                    title="{{ $variant->color_name }}"
                    class="w-3.5 h-3.5 rounded-full border border-black/15 inline-block {{ $variant->stock === 0 ? 'opacity-25' : '' }}"
                    style="background-color: {{ $variant->color_hex }}">
                </span>
            @endforeach
            @if($activeVariants->count() > 5)
                <span class="text-[11px] text-neutral-400">+{{ $activeVariants->count() - 5 }}</span>
            @endif
        </div>

        <div class="mt-auto pt-3 border-t border-neutral-100 {{ $showActions ? '' : 'relative z-0' }}">
            <div class="flex items-center justify-between gap-2 {{ $showActions ? 'mb-3' : '' }}">
                <p class="text-base font-bold text-[#1C1917]">{{ $product->formatted_price }}</p>
                @if($showActions)
                    <a href="{{ $productUrl }}" class="text-xs font-semibold text-[#6F4E37] hover:text-[#1C1917] transition inline-flex items-center gap-1">
                        Detail <span aria-hidden="true">&rarr;</span>
                    </a>
                @endif
            </div>

            @if($showActions)
                @php $defaultVariant = $activeVariants->firstWhere('stock', '>', 0); @endphp
                @if($defaultVariant)
                    <div class="grid grid-cols-2 gap-2">
                        <form method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="variant_id" value="{{ $defaultVariant->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full px-2 py-2 rounded-xl border border-[#D4D4D4] text-[11px] font-semibold text-[#1C1917] hover:bg-[#FAF8F5] transition">+ Keranjang</button>
                        </form>
                        <form method="POST" action="{{ route('cart.buy-now') }}">
                            @csrf
                            <input type="hidden" name="variant_id" value="{{ $defaultVariant->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full px-2 py-2 rounded-xl bg-[#1C1917] text-white text-[11px] font-semibold hover:bg-[#6F4E37] transition">Beli Sekarang</button>
                        </form>
                    </div>
                    <p class="mt-2 text-[10px] text-[#7A6A5D]">*Dari kartu: varian default {{ $defaultVariant->color_name }}. Pilih varian lain di detail.</p>
                @else
                    <p class="text-xs font-semibold text-red-600">Stok sedang habis</p>
                @endif
            @endif
        </div>
    </div>
</article>
