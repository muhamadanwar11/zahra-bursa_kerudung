@props(['product'])

@php
    $activeVariants = $product->variants->where('is_active', true);
    $totalStock = (int) $activeVariants->sum('stock');
    $readyColors = $activeVariants->where('stock', '>', 0);
@endphp

<article class="group bg-white rounded-2xl border border-[#E6DDD0] overflow-hidden hover:shadow-lg hover:border-[#CBBBA4] transition duration-300 flex flex-col">
    <a href="{{ route('catalog.show', $product->slug) }}" class="relative block aspect-[4/4.6] bg-[#F3ECE1] overflow-hidden">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if($product->is_featured)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#1B4332] text-white shadow-xs">
                    Unggulan
                </span>
            @endif
            @if($totalStock === 0)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-600 text-white">
                    Stok Habis
                </span>
            @elseif($totalStock <= 5)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500 text-white">
                    Sisa {{ $totalStock }}
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/90 text-[#1B4332] backdrop-blur-xs">
                    Stok {{ $totalStock }} pcs
                </span>
            @endif
        </div>
    </a>

    <div class="p-4 flex-1 flex flex-col">
        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#8C6D46] mb-1">
            {{ $product->category?->name ?? 'Koleksi Muslimah' }}
        </p>

        <a href="{{ route('catalog.show', $product->slug) }}" class="font-semibold text-[#1F2421] group-hover:text-[#1B4332] transition line-clamp-2 leading-snug mb-2">
            {{ $product->name }}
        </a>

        @if($product->material)
            <p class="text-xs text-[#6B7280] mb-3">{{ $product->material }}</p>
        @endif

        {{-- Color Swatches Real-Time --}}
        <div class="flex items-center gap-1.5 flex-wrap mb-4">
            @foreach($activeVariants->take(5) as $variant)
                <span
                    title="{{ $variant->color_name }}: {{ $variant->stock > 0 ? $variant->stock . ' pcs' : 'Habis' }}"
                    class="w-4 h-4 rounded-full border border-black/15 inline-block {{ $variant->stock === 0 ? 'opacity-35 ring-1 ring-red-400' : '' }}"
                    style="background-color: {{ $variant->color_hex }}">
                </span>
            @endforeach
            @if($activeVariants->count() > 5)
                <span class="text-[11px] text-[#6B7280]">+{{ $activeVariants->count() - 5 }}</span>
            @endif
            <span class="text-[11px] text-[#5C6460] ml-1">
                ({{ $readyColors->count() }} warna ready)
            </span>
        </div>

        <div class="mt-auto pt-3 border-t border-[#F1EAE0] flex items-center justify-between gap-2">
            <div>
                <p class="text-base font-bold text-[#1B4332]">{{ $product->formatted_price }}</p>
                <p class="text-[11px] text-[#B5835A] font-medium">
                    Member: Rp {{ number_format((int) round($product->price * 0.9), 0, ',', '.') }} (-10%)
                </p>
            </div>
            <a href="{{ route('catalog.show', $product->slug) }}" class="px-3 py-2 rounded-xl bg-[#F3ECE1] hover:bg-[#1B4332] hover:text-white text-[#1B4332] text-xs font-semibold transition">
                Pilih Warna
            </a>
        </div>
    </div>
</article>

