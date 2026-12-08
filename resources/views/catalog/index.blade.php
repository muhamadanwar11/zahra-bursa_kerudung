@extends('layouts.app')

@section('title', 'Katalog Produk — Zahra Bursa Kerudung')

@section('content')
<div class="bg-[#F7F7F7] border-b border-neutral-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#6F4E37] font-bold mb-1">Etalase Real-Time</p>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#141715]">
                    @if(request('q'))
                        Hasil Pencarian: "{{ request('q') }}"
                    @else
                        Katalog Kerudung &amp; Busana Muslimah
                    @endif
                </h1>
                <p class="text-sm text-neutral-600 mt-1.5">
                    Temukan produk favorit, filter kategori atau warna, dan cek ketersediaan stok secara langsung.
                </p>
            </div>
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                <a href="{{ route('catalog.index') }}" class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-semibold transition {{ !request('category') ? 'bg-[#141715] text-white' : 'bg-white border border-neutral-200 text-neutral-700 hover:border-[#141715]' }}">
                    Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}" class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-semibold transition {{ request('category') === $category->slug ? 'bg-[#141715] text-white' : 'bg-white border border-neutral-200 text-neutral-700 hover:border-[#141715]' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Filter Sidebar --}}
        <aside class="lg:col-span-3">
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-white rounded-2xl border border-neutral-200/90 p-5 space-y-5 sticky top-24 shadow-2xs">
                <div>
                    <label for="q" class="block text-[11px] font-bold uppercase tracking-[0.16em] text-[#141715] mb-2">Kata Kunci</label>
                    <input
                        id="q"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Pashmina, voal, gamis..."
                        class="w-full rounded-xl border border-neutral-200 bg-[#F7F7F7] px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#1C1917]"
                    >
                </div>

                <div>
                    <label for="category" class="block text-[11px] font-bold uppercase tracking-[0.16em] text-[#141715] mb-2">Kategori</label>
                    <select id="category" name="category" class="w-full rounded-xl border border-neutral-200 bg-[#F7F7F7] px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#1C1917]">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="color" class="block text-[11px] font-bold uppercase tracking-[0.16em] text-[#141715] mb-2">Warna Tersedia</label>
                    <select id="color" name="color" class="w-full rounded-xl border border-neutral-200 bg-[#F7F7F7] px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#1C1917]">
                        <option value="">Semua Warna</option>
                        @foreach($availableColors as $color)
                            <option value="{{ $color->color_name }}" @selected(request('color') === $color->color_name)>
                                {{ $color->color_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sort" class="block text-[11px] font-bold uppercase tracking-[0.16em] text-[#141715] mb-2">Urutkan</label>
                    <select id="sort" name="sort" class="w-full rounded-xl border border-neutral-200 bg-[#F7F7F7] px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#1C1917]">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                        <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A-Z</option>
                    </select>
                </div>

                <label class="flex items-center gap-2.5 text-sm text-neutral-700 cursor-pointer">
                    <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded border-neutral-300 text-[#1C1917]">
                    <span>Hanya stok tersedia</span>
                </label>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-full bg-[#141715] hover:bg-[#1C1917] text-white text-xs font-semibold tracking-wide transition cursor-pointer">
                        Terapkan
                    </button>
                    <a href="{{ route('catalog.index') }}" class="px-4 py-2.5 rounded-full border border-neutral-200 text-xs font-semibold text-neutral-600 hover:bg-neutral-100 transition">
                        Reset
                    </a>
                </div>
            </form>
        </aside>

        {{-- Product Grid --}}
        <div class="lg:col-span-9">
            <div class="flex items-center justify-between mb-5 text-sm text-neutral-500">
                <p>Menampilkan <strong class="text-[#141715]">{{ $products->total() }}</strong> produk</p>
                @if(request()->hasAny(['q', 'category', 'color', 'in_stock']))
                    <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-[#1C1917] hover:underline">
                        Hapus semua filter
                    </a>
                @endif
            </div>

            @if($products->isEmpty())
                <div class="bg-[#F7F7F7] rounded-3xl border border-neutral-200/80 p-12 text-center space-y-3">
                    <p class="font-display text-2xl font-bold text-[#141715]">Produk Tidak Ditemukan</p>
                    <p class="text-sm text-neutral-600 max-w-md mx-auto">Coba ubah kata kunci pencarian di menu Cari atau reset filter kategori &amp; warna.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-2.5 rounded-full bg-[#141715] text-white text-xs font-semibold">
                        Tampilkan Semua Produk
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
