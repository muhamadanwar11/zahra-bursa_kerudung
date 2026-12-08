@props(['product'])

@php
    $activeVariants = $product->variants->where('is_active', true);
    $totalStock = (int) $activeVariants->sum('stock');
    $readyColors = $activeVariants->where('stock', '>', 0);
@endphp

<article class="group bg-white rounded-2xl border border-neutral-200 overflow-hidden hover:border-[#C8A98E] hover:shadow-[0_14px_30px_-14px_rgba(28,25,23,0.16)] transition-all duration-300 flex flex-col">
    <a href="{{ route('catalog.show', $product->slug) }}" class="relative block aspect-[4/4.6] bg-[#F7F7F7] overflow-hidden">
        <img
            src="{{ $product->image_url }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500 ease-out"
        >

        {{-- Top Badges --}}
        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
            <div class="flex flex-wrap gap-1.5">
                @if($product->is_featured)
                    <span class="px-2.5 py-1 rounded-full text-[10px] uppercase tracking-wider font-bold bg-[#1C1917] text-white">
                        Terlaris
                    </span>
                @endif
            </div>

            @if($totalStock === 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-neutral-500 backdrop-blur-xs shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-neutral-400"></span>
                    Habis
                </span>
            @elseif($totalStock <= 5)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-[#6F4E37] backdrop-blur-xs shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C8A98E]"></span>
                    Sisa {{ $totalStock }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-[#1C1917] backdrop-blur-xs shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#6F4E37]"></span>
                    Stok {{ $totalStock }}
                </span>
            @endif
        </div>

        {{-- Hover CTA --}}
        <div class="absolute inset-x-3 bottom-3 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 pointer-events-none">
            <span class="block w-full text-center py-2 rounded-full bg-[#1C1917]/90 backdrop-blur-xs text-white text-xs font-semibold tracking-wide shadow-md">
                Pilih Warna &amp; Beli
            </span>
        </div>
    </a>

    <div class="p-4 sm:p-5 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 mb-1.5">
            <p class="text-[10px] uppercase tracking-[0.16em] font-semibold text-[#6F4E37]">
                {{ $product->category?->name ?? 'Koleksi Muslimah' }}
            </p>
            @if($product->material)
                <span class="text-[11px] text-neutral-400 truncate max-w-[120px]">{{ $product->material }}</span>
            @endif
        </div>

        <a href="{{ route('catalog.show', $product->slug) }}" class="font-semibold text-[15px] text-[#1C1917] group-hover:text-[#6F4E37] transition line-clamp-2 leading-snug mb-3">
            {{ $product->name }}
        </a>

        {{-- Real-time Color Swatches --}}
        <div class="flex items-center gap-1.5 flex-wrap mb-4">
            @foreach($activeVariants->take(5) as $variant)
                <span
                    title="{{ $variant->color_name }}: {{ $variant->stock > 0 ? $variant->stock . ' pcs' : 'Habis' }}"
                    class="w-4 h-4 rounded-full border border-black/15 inline-block transition-transform hover:scale-110 {{ $variant->stock === 0 ? 'opacity-30 ring-1 ring-neutral-400' : '' }}"
                    style="background-color: {{ $variant->color_hex }}">
                </span>
            @endforeach
            @if($activeVariants->count() > 5)
                <span class="text-[11px] text-neutral-400 font-medium">+{{ $activeVariants->count() - 5 }}</span>
            @endif
            <span class="text-[11px] text-neutral-500 ml-1">
                {{ $readyColors->count() }} warna ready
            </span>
        </div>

        <div class="mt-auto pt-3 border-t border-neutral-100 flex items-end justify-between gap-2">
            <div>
                <p class="text-base font-bold text-[#1C1917] tracking-tight">{{ $product->formatted_price }}</p>
                <p class="text-[11px] text-[#6F4E37] font-medium">
                    Member: Rp {{ number_format((int) round($product->price * 0.9), 0, ',', '.') }}
                </p>
            </div>
            <a href="{{ route('catalog.show', $product->slug) }}" class="text-xs font-semibold text-neutral-500 group-hover:text-[#1C1917] transition inline-flex items-center gap-1">
                Beli <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>
