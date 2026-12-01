@extends('layouts.app')

@section('title', 'Katalog Produk — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-widest text-[#8C6D46] font-bold">Etalase Real-Time</p>
        <h1 class="font-display text-3xl font-bold text-[#1B4332]">Katalog Kerudung &amp; Busana Muslimah</h1>
        <p class="text-sm text-[#5C6460] mt-1">
            Cari produk, filter kategori, dan periksa ketersediaan warna secara langsung sebelum memesan.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Filter Sidebar --}}
        <aside class="lg:col-span-3">
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-white rounded-2xl border border-[#E6DDD0] p-5 space-y-5 sticky top-24">
                <div>
                    <label for="q" class="block text-xs font-bold uppercase tracking-wider text-[#1B4332] mb-2">Cari Produk</label>
                    <input
                        id="q"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Pashmina, voal, gamis..."
                        class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1B4332]"
                    >
                </div>

                <div>
                    <label for="category" class="block text-xs font-bold uppercase tracking-wider text-[#1B4332] mb-2">Kategori</label>
                    <select id="category" name="category" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-[#1B4332]">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="color" class="block text-xs font-bold uppercase tracking-wider text-[#1B4332] mb-2">Warna Tersedia</label>
                    <select id="color" name="color" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-[#1B4332]">
                        <option value="">Semua Warna</option>
                        @foreach($availableColors as $color)
                            <option value="{{ $color->color_name }}" @selected(request('color') === $color->color_name)>
                                {{ $color->color_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sort" class="block text-xs font-bold uppercase tracking-wider text-[#1B4332] mb-2">Urutkan</label>
                    <select id="sort" name="sort" class="w-full rounded-xl border border-[#D8CEC0] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-[#1B4332]">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                        <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A-Z</option>
                    </select>
                </div>

                <label class="flex items-center gap-2.5 text-sm text-[#34403A] cursor-pointer">
                    <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded border-[#D8CEC0] text-[#1B4332]">
                    <span>Hanya tampilkan stok tersedia</span>
                </label>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold transition cursor-pointer">
                        Terapkan
                    </button>
                    <a href="{{ route('catalog.index') }}" class="px-3.5 py-2.5 rounded-xl border border-[#D8CEC0] text-sm font-medium text-[#5C6460] hover:bg-[#F3ECE1] transition">
                        Reset
                    </a>
                </div>
            </form>
        </aside>

        {{-- Product Grid --}}
        <div class="lg:col-span-9">
            <div class="flex items-center justify-between mb-4 text-sm text-[#5C6460]">
                <p>Menampilkan <strong class="text-[#1F2421]">{{ $products->total() }}</strong> produk</p>
            </div>

            @if($products->isEmpty())
                <div class="bg-white rounded-2xl border border-[#E6DDD0] p-12 text-center space-y-3">
                    <p class="font-display text-xl font-bold text-[#1B4332]">Produk Tidak Ditemukan</p>
                    <p class="text-sm text-[#5C6460]">Coba ubah kata kunci pencarian atau reset filter kategori &amp; warna.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-[#1B4332] text-white text-sm font-semibold">
                        Tampilkan Semua Produk
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

