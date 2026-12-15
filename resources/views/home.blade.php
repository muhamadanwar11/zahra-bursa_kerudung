@extends('layouts.app')

@section('title', 'Zahra Bursa Kerudung — Busana Muslimah & Hijab Garut')

@section('content')
    @php
        $lookbookSlides = [
            [
                'image' => asset('images/hero/lookbook-voal.jpg'),
                'tag' => 'Segi Empat Voal',
                'title' => 'Voal Ultrafine Sand Latte',
                'url' => route('catalog.index', ['category' => 'segi-empat']),
            ],
            [
                'image' => asset('images/hero/lookbook-pashmina.jpg'),
                'tag' => 'Pashmina Signature',
                'title' => 'Pashmina Ceruty Babydoll',
                'url' => route('catalog.index', ['category' => 'pashmina']),
            ],
        ];
    @endphp

    {{-- Hero Section: Clean, Modern, Generous Whitespace --}}
    <section class="bg-[#F7F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            {{-- Left Copy --}}
            <div class="lg:col-span-6 space-y-6">
                <p class="text-xs uppercase tracking-[0.2em] font-semibold text-[#6F4E37]">
                    Zahra Bursa Kerudung • Garut
                </p>

                <h1 class="text-3xl sm:text-5xl font-bold text-[#1C1917] leading-[1.15] tracking-tight">
                    Hijab &amp; Busana Muslimah yang Nyaman untuk Setiap Hari
                </h1>

                <p class="text-neutral-600 text-base sm:text-lg max-w-md leading-relaxed">
                    Pilihan bahan lembut, potongan rapi, dan warna lengkap yang dapat dipesan langsung dengan mudah.
                </p>

                <div class="pt-2">
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-[#1C1917] hover:bg-[#6F4E37] text-white font-semibold text-sm transition">
                        <span>Belanja Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Right Clean Model Visual Slider --}}
            <div class="lg:col-span-6">
                <div class="relative rounded-3xl overflow-hidden bg-white border border-neutral-200/80 shadow-sm group" id="hero-spotlight">
                    <div class="absolute top-4 right-4 z-20 flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-[#1C1917]/45 backdrop-blur-sm" id="hero-slide-dots">
                        @foreach($lookbookSlides as $idx => $slide)
                            <button
                                type="button"
                                data-slide-target="{{ $idx }}"
                                aria-label="Slide {{ $idx + 1 }}"
                                class="hero-dot h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-6 bg-[#D4B89B]' : 'w-2 bg-white/60 hover:bg-white' }}"
                            ></button>
                        @endforeach
                    </div>

                    <div class="relative aspect-[4/4.3] max-h-[500px] w-full overflow-hidden">
                        @foreach($lookbookSlides as $idx => $slide)
                            <div class="hero-slide {{ $idx === 0 ? 'block' : 'hidden' }} w-full h-full relative" data-slide-index="{{ $idx }}">
                                <img
                                    src="{{ $slide['image'] }}"
                                    alt="{{ $slide['title'] }}"
                                    class="w-full h-full object-cover object-top"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-[#1C1917]/75 via-transparent to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-6 flex items-end justify-between gap-4">
                                    <div>
                                        <p class="text-[11px] uppercase tracking-[0.18em] text-[#D4B89B] font-semibold">
                                            {{ $slide['tag'] }}
                                        </p>
                                        <p class="text-lg sm:text-xl font-bold text-white mt-0.5">
                                            {{ $slide['title'] }}
                                        </p>
                                    </div>
                                    <a href="{{ $slide['url'] }}" class="shrink-0 px-4 py-2 rounded-full bg-white hover:bg-[#D4B89B] text-[#1C1917] text-xs font-semibold transition">
                                        Lihat
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- Banner Promo Membership --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12">
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
        <style>
            .zb-membership-banner {
                background:
                    radial-gradient(ellipse at 78% 18%, rgba(201,169,122,.22) 0%, rgba(201,169,122,0) 45%),
                    radial-gradient(ellipse at 8% 92%, rgba(201,169,122,.12) 0%, rgba(201,169,122,0) 42%),
                    linear-gradient(135deg, #3B241B 0%, #2A1712 52%, #3A231A 100%);
            }
            .zb-membership-banner .zb-serif { font-family: 'Cormorant Garamond', Georgia, 'Times New Roman', serif; }
            .zb-membership-banner .zb-frame { box-shadow: inset 0 0 0 1px rgba(201,169,122,.38), inset 0 0 0 6px rgba(201,169,122,.07); }
            .zb-membership-banner .zb-ornament { pointer-events:none; }
        </style>
        <div class="zb-membership-banner relative isolate overflow-hidden rounded-[28px] border border-[#C9A97A]/35 shadow-[0_24px_65px_-32px_rgba(43,26,20,.7)]">
            <svg class="zb-ornament absolute -right-10 -top-12 h-56 w-56 text-[#C9A97A]/20 sm:h-72 sm:w-72" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="100" cy="100" r="78" stroke="currentColor"/>
                <circle cx="100" cy="100" r="62" stroke="currentColor" stroke-opacity=".55"/>
                <path d="M100 22c18 14 28 32 28 54 0 20-12 34-28 48-16-14-28-28-28-48 0-22 10-40 28-54Z" stroke="currentColor"/>
                <path d="M100 76c14 0 24 10 24 24s-10 24-24 24-24-10-24-24 10-24 24-24Z" stroke="currentColor"/>
                <path d="M48 100c0 28 23 52 52 52s52-24 52-52" stroke="currentColor" stroke-opacity=".6"/>
                <path d="M64 138c18-6 32-18 40-36 8 18 22 30 40 36" stroke="currentColor" stroke-opacity=".45"/>
            </svg>

            <div class="relative grid grid-cols-1 lg:grid-cols-12">
                <div class="relative z-10 px-6 py-8 sm:px-10 sm:py-10 lg:col-span-7 lg:px-12 lg:py-12">
                    <div class="flex items-center gap-3">
                        <span class="h-px w-9 bg-[#C9A97A]"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C9A97A]"></span>
                        <p class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.26em] text-[#E3D0AE]">Membership Zahra</p>
                    </div>

                    <h2 class="zb-serif mt-5 max-w-xl text-3xl sm:text-4xl lg:text-[42px] font-semibold leading-[1.08] tracking-tight text-[#F8F3EA]">
                        Diskon 10% untuk Member Zahra Bursa Kerudung
                    </h2>

                    <p class="mt-5 max-w-lg text-sm sm:text-base leading-relaxed text-[#E8DCC9]">
                        Daftar sebagai member dan nikmati potongan harga otomatis di setiap pembelian.
                    </p>

                    <div class="mt-8">
                        <a href="{{ route('member.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#C9A97A] px-7 py-3 text-sm font-semibold text-[#2A1712] shadow-[0_10px_24px_-12px_rgba(0,0,0,.65)] transition hover:bg-[#E3D0AE] focus:outline-none focus:ring-4 focus:ring-[#C9A97A]/35">
                            <span>Lihat Membership</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="relative min-h-[210px] sm:min-h-[250px] lg:col-span-5 lg:min-h-[320px]">
                    <img src="{{ asset('images/hero/lookbook-pashmina.jpg') }}" alt="Pashmina signature Zahra Bursa Kerudung" class="absolute inset-0 h-full w-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#3B241B] via-[#3B241B]/35 to-transparent lg:via-[#3B241B]/20"></div>
                    <div class="zb-frame absolute inset-3 rounded-[20px] sm:inset-4 lg:inset-5"></div>
                    <p class="zb-serif absolute bottom-6 right-7 text-right text-xl font-semibold text-[#F8F3EA] drop-shadow sm:bottom-8 sm:right-9 sm:text-2xl">
                        Eksklusif untuk member Zahra
                    </p>
                </div>
            </div>
        </div>
    </section>
    {{-- Showcase Produk Pilihan --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="flex items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs uppercase tracking-[0.18em] text-[#6F4E37] font-semibold mb-1.5">Koleksi Pilihan</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1C1917]">Produk Terlaris</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-[#1C1917] hover:text-[#6F4E37] transition">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($featuredProducts->take(6) as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Koleksi Terbaru --}}
    <section class="border-t border-neutral-100 pt-16 sm:pt-20 pb-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs uppercase tracking-[0.18em] text-[#6F4E37] font-semibold mb-1.5">Baru Masuk</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1C1917]">Koleksi Terbaru</h2>
            </div>
            <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="text-sm font-semibold text-[#1C1917] hover:text-[#6F4E37] transition">
                Jelajahi Katalog &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($latestProducts->take(3) as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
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
                    dot.classList.toggle('bg-white/60', i !== index);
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
