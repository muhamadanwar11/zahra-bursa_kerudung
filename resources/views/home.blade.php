@extends('layouts.app')

@section('title', 'Zahra Bursa Kerudung — E-Commerce Resmi Garut')

@section('content')
    @php
        $lookbookSlides = [
            [
                'image' => asset('images/hero/lookbook-voal.jpg'),
                'tag' => 'Segi Empat Voal',
                'title' => 'Voal Ultrafine Sand Latte',
                'subtitle' => 'Tegak di dahi, ringan & nyaman seharian',
                'url' => route('catalog.index', ['category' => 'segi-empat']),
            ],
            [
                'image' => asset('images/hero/lookbook-pashmina.jpg'),
                'tag' => 'Pashmina Signature',
                'title' => 'Pashmina Ceruty Babydoll',
                'subtitle' => 'Lembut, jatuh sempurna untuk harian maupun acara',
                'url' => route('catalog.index', ['category' => 'pashmina']),
            ],
        ];
    @endphp

    {{-- Clean Editorial Hero Banner (Monochrome & Warm Brown, inspired by k-walk.co.id) --}}
    <section class="bg-[#F5F1EC] border-b border-neutral-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Left Editorial Copy --}}
            <div class="lg:col-span-6 space-y-5">
                <p class="text-[11px] uppercase tracking-[0.22em] font-bold text-[#6F4E37]">
                    Zahra Official • Ruko IBC Garut
                </p>

                <h1 class="font-display text-3xl sm:text-5xl font-bold text-[#1C1917] leading-[1.12] tracking-tight">
                    Anggun di Setiap Langkah, Nyaman Sepanjang Hari
                </h1>

                <p class="text-neutral-600 text-sm sm:text-base max-w-lg leading-relaxed">
                    Koleksi pashmina, segi empat, khimar syar'i, gamis, dan mukena dengan stok warna real-time serta <strong class="text-[#3E2723]">diskon 10% Member Digital</strong>.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#1C1917] hover:bg-[#6F4E37] text-white font-semibold text-sm transition">
                        <span>Belanja Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('member.index') }}" class="inline-flex items-center px-6 py-3.5 rounded-full bg-white border border-neutral-300 hover:border-[#6F4E37] text-[#1C1917] font-semibold text-sm transition">
                        Member Digital -10%
                    </a>
                </div>
            </div>

            {{-- Right Editorial Model Lookbook Slider --}}
            <div class="lg:col-span-6">
                <div class="relative rounded-3xl overflow-hidden shadow-xl border border-neutral-200 bg-white group" id="hero-spotlight">
                    {{-- Slide Indicator Dots --}}
                    <div class="absolute top-4 right-4 z-20 flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-[#1C1917]/50 backdrop-blur-md" id="hero-slide-dots">
                        @foreach($lookbookSlides as $idx => $slide)
                            <button
                                type="button"
                                data-slide-target="{{ $idx }}"
                                aria-label="Slide {{ $idx + 1 }}"
                                class="hero-dot h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-6 bg-[#D4B89B]' : 'w-2 bg-white/50 hover:bg-white/80' }}"
                            ></button>
                        @endforeach
                    </div>

                    {{-- Lookbook Model Slides --}}
                    <div class="relative aspect-[4/4.3] max-h-[480px] w-full overflow-hidden">
                        @foreach($lookbookSlides as $idx => $slide)
                            <div class="hero-slide {{ $idx === 0 ? 'block' : 'hidden' }} w-full h-full relative" data-slide-index="{{ $idx }}">
                                <img
                                    src="{{ $slide['image'] }}"
                                    alt="{{ $slide['title'] }}"
                                    class="w-full h-full object-cover object-top transition duration-700 group-hover:scale-[1.02]"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-[#1C1917]/85 via-[#1C1917]/15 to-transparent"></div>

                                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 flex items-end justify-between gap-4">
                                    <div>
                                        <p class="text-[10px] uppercase tracking-[0.2em] text-[#D4B89B] font-bold">
                                            {{ $slide['tag'] }}
                                        </p>
                                        <h2 class="font-display text-xl sm:text-2xl font-bold text-white leading-tight mt-0.5">
                                            {{ $slide['title'] }}
                                        </h2>
                                        <p class="text-xs text-neutral-200 mt-1">
                                            {{ $slide['subtitle'] }}
                                        </p>
                                    </div>
                                    <a href="{{ $slide['url'] }}" class="shrink-0 px-4 py-2.5 rounded-full bg-white hover:bg-[#D4B89B] text-[#1C1917] text-xs font-bold shadow-md transition">
                                        Lihat Koleksi
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Produk Terlaris --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#6F4E37] font-bold mb-1">Pilihan Favorit</p>
                <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#1C1917]">Produk Terlaris</h2>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('catalog.index', ['in_stock' => 1]) }}" class="px-4 py-2 rounded-full bg-[#F7F7F7] hover:bg-[#1C1917] hover:text-white text-xs font-semibold text-[#1C1917] transition">
                    Stok Ready
                </a>
                <a href="{{ route('catalog.index') }}" class="px-4 py-2 rounded-full border border-neutral-300 hover:border-[#1C1917] text-xs font-semibold text-[#1C1917] transition">
                    Lihat Semua &rarr;
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Zahra Series / Kategori Belanja --}}
    <section class="bg-[#F7F7F7] py-14 border-y border-neutral-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.2em] text-[#6F4E37] font-bold mb-1">Zahra Series</p>
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#1C1917]">Pilih Kategori Produk</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-xs font-semibold uppercase tracking-wider text-[#1C1917] hover:text-[#6F4E37] transition">
                    Semua Kategori &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                @foreach($categories as $category)
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="group bg-white hover:bg-[#3E2723] rounded-2xl p-6 border border-neutral-200 hover:border-[#3E2723] transition-all duration-300 flex items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="inline-block text-[11px] uppercase tracking-widest font-semibold text-[#6F4E37] group-hover:text-[#D4B89B] transition-colors">
                                {{ $category->products_count }} Produk
                            </span>
                            <h3 class="font-display text-xl font-bold text-[#1C1917] group-hover:text-white transition-colors">
                                {{ $category->name }}
                            </h3>
                            @if($category->description)
                                <p class="text-xs text-neutral-500 group-hover:text-neutral-300 line-clamp-2 transition-colors">
                                    {{ $category->description }}
                                </p>
                            @endif
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#F7F7F7] group-hover:bg-white/15 text-[#1C1917] group-hover:text-white flex items-center justify-center shrink-0 transition">
                            <span class="text-base group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Simple Member Digital Banner (Warm Espresso Brown) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-4">
        <div class="rounded-3xl bg-[#2C1E16] text-white p-8 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="max-w-xl space-y-2">
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#D4B89B] font-bold">
                    Kartu Member Digital
                </p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold">
                    Hemat 10% Otomatis di Setiap Pembelian
                </h2>
                <p class="text-sm text-neutral-300 leading-relaxed">
                    Aktifkan keanggotaan digital Anda secara gratis. Diskon langsung terhitung saat checkout online maupun di Toko Ruko IBC Garut.
                </p>
            </div>
            <a href="{{ route('member.index') }}" class="shrink-0 px-7 py-3.5 rounded-full bg-[#D4B89B] hover:bg-white text-[#1C1917] font-bold text-sm transition">
                Aktifkan Member -10%
            </a>
        </div>
    </section>

    {{-- Koleksi Terbaru --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#6F4E37] font-bold mb-1">Baru Masuk</p>
                <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#1C1917]">Koleksi Terbaru</h2>
            </div>
            <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="text-xs font-semibold uppercase tracking-wider text-[#1C1917] hover:text-[#6F4E37] transition">
                Lihat Terbaru &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const slides = Array.from(document.querySelectorAll('.hero-slide'));
            const dots = Array.from(document.querySelectorAll('.hero-dot'));
            if (slides.length <= 1) return;

            let current = 0;
            const showSlide = (index) => {
                current = index;
                slides.forEach((slide, i) => {
                    slide.classList.toggle('hidden', i !== index);
                    slide.classList.toggle('block', i === index);
                });
                dots.forEach((dot, i) => {
                    dot.classList.toggle('w-6', i === index);
                    dot.classList.toggle('bg-[#D4B89B]', i === index);
                    dot.classList.toggle('w-2', i !== index);
                    dot.classList.toggle('bg-white/50', i !== index);
                });
            };

            dots.forEach((dot, idx) => {
                dot.addEventListener('click', () => showSlide(idx));
            });

            setInterval(() => {
                showSlide((current + 1) % slides.length);
            }, 5000);
        });
    </script>
@endsection
