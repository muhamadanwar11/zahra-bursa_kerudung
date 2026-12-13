@props(['product'])

@php
    $activeVariants = $product->variants->where('is_active', true);
    $totalStock = (int) $activeVariants->sum('stock');
@endphp

<article class="group bg-white rounded-2xl border border-neutral-200/80 overflow-hidden hover:border-[#C8A98E] transition-colors duration-300 flex flex-col">
    <a href="{{ route('catalog.show', $product->slug) }}" class="relative block aspect-[4/4.4] bg-[#F7F7F7] overflow-hidden">
        <img
            src="{{ $product->image_url }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500 ease-out"
        >

        @if($totalStock === 0)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-neutral-600">
                Habis
            </span>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <p class="text-[11px] uppercase tracking-[0.14em] font-semibold text-[#6F4E37] mb-1.5">
            {{ $product->category?->name ?? 'Koleksi' }}
        </p>

        <a href="{{ route('catalog.show', $product->slug) }}" class="font-semibold text-[15px] text-[#1C1917] group-hover:text-[#6F4E37] transition line-clamp-2 leading-snug mb-3">
            {{ $product->name }}
        </a>

        {{-- Minimal Color Swatches --}}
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

        <div class="mt-auto pt-3 border-t border-neutral-100 flex items-center justify-between gap-2">
            <p class="text-base font-bold text-[#1C1917]">{{ $product->formatted_price }}</p>
            <a href="{{ route('catalog.show', $product->slug) }}" class="text-xs font-semibold text-[#6F4E37] hover:text-[#1C1917] transition inline-flex items-center gap-1">
                Lihat Detail <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>
