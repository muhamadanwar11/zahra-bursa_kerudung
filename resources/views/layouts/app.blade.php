<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Zahra Bursa Kerudung — Busana Muslimah & Hijab Syar\'i Garut')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-[#1C1917] antialiased">

    {{-- Top Info Bar (Monochrome Black & Warm Sand) --}}
    <div class="bg-[#1C1917] text-[#F5F5F4] text-[11px] sm:text-xs py-2 px-4 no-print">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-1 text-center sm:text-left">
            <p class="tracking-wide">
                <span class="font-semibold text-[#D4B89B]">Member Digital Diskon 10%</span> untuk seluruh koleksi kerudung &amp; busana muslimah
            </p>
            <p class="text-neutral-400 hidden md:block">
                Ruko IBC Blok B.9 &amp; B.36, Jl. Pramuka No. 9, Garut • {{ config('payment.store.hours') }}
            </p>
        </div>
    </div>

    {{-- Minimalist White Header / Navbar (k-walk.co.id style) --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-neutral-200 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[74px] gap-3 sm:gap-6">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-10 h-10 rounded-full bg-[#3E2723] text-white flex items-center justify-center font-display text-lg font-bold tracking-tight group-hover:bg-[#1C1917] transition-colors">
                        Z
                    </div>
                    <div>
                        <span class="font-display text-base sm:text-xl font-bold tracking-tight text-[#1C1917] block leading-none">
                            Zahra Bursa Kerudung
                        </span>
                        <span class="text-[10px] uppercase tracking-[0.22em] text-[#6F4E37] font-semibold mt-1 block">
                            Garut • Fashion Syar'i
                        </span>
                    </div>
                </a>

                {{-- Desktop Search Menu ("Cari") --}}
                <div class="hidden md:block flex-1 max-w-xl relative" id="navbar-search-wrapper">
                    <form method="GET" action="{{ route('catalog.index') }}" class="relative flex items-center">
                        <span class="absolute left-3.5 text-neutral-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.04 6.04a7.5 7.5 0 0 0 10.61 10.61Z" />
                            </svg>
                        </span>
                        <input
                            id="navbar-search-input"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            autocomplete="off"
                            placeholder="Cari pashmina, segi empat, khimar, gamis, atau bahan..."
                            aria-label="Cari produk"
                            class="w-full h-11 pl-10 pr-24 rounded-full bg-[#F7F7F7] border border-neutral-200 text-sm text-[#1C1917] placeholder:text-neutral-400 focus:bg-white focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10 transition"
                        >
                        <button
                            type="submit"
                            class="absolute right-1.5 h-8 px-4 rounded-full bg-[#1C1917] hover:bg-[#6F4E37] text-white text-xs font-semibold tracking-wide transition cursor-pointer"
                        >
                            Cari
                        </button>
                    </form>

                    {{-- Quick Search Dropdown Menu --}}
                    <div
                        id="navbar-search-dropdown"
                        class="hidden absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl border border-neutral-200 shadow-xl p-4 z-50"
                    >
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[11px] uppercase tracking-widest font-bold text-neutral-400">Pencarian Populer</span>
                            <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-[#6F4E37] hover:underline">
                                Semua Produk &rarr;
                            </a>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Pashmina', 'Segi Empat', 'Khimar', 'Gamis', 'Mukena', 'Ciput'] as $keyword)
                                <a
                                    href="{{ route('catalog.index', ['q' => $keyword]) }}"
                                    class="px-3 py-1.5 rounded-full bg-[#F7F7F7] hover:bg-[#1C1917] hover:text-white text-xs font-medium text-[#1C1917] transition"
                                >
                                    {{ $keyword }}
                                </a>
                            @endforeach
                            <a
                                href="{{ route('catalog.index', ['in_stock' => 1]) }}"
                                class="px-3 py-1.5 rounded-full bg-[#F4EDE4] hover:bg-[#6F4E37] hover:text-white text-xs font-semibold text-[#3E2723] transition"
                            >
                                Stok Siap Kirim
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    @auth
                        <a href="{{ route('orders.index') }}" class="hidden lg:inline-flex items-center px-3 py-2 rounded-full text-xs font-semibold text-neutral-700 hover:bg-neutral-100 transition {{ request()->routeIs('orders.*') ? 'bg-neutral-100 text-[#1C1917]' : '' }}">
                            Pesanan
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center px-3 py-2 rounded-full bg-[#F4EDE4] text-[#3E2723] text-xs font-bold hover:bg-[#E7DDD2] transition">
                                Admin
                            </a>
                        @endif
                    @endauth

                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 h-10 px-3.5 rounded-full bg-white border border-neutral-200 hover:border-[#1C1917] text-sm font-medium text-[#1C1917] transition">
                        <svg class="w-4.5 h-4.5 text-[#1C1917]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span class="hidden sm:inline text-xs font-semibold">Keranjang</span>
                        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full text-[11px] font-bold bg-[#1C1917] text-white">
                            {{ $globalCartCount ?? 0 }}
                        </span>
                    </a>

                    @auth
                        <div class="hidden sm:flex items-center gap-1.5">
                            <a href="{{ route('member.index') }}" class="h-10 inline-flex items-center px-3.5 rounded-full text-xs font-semibold text-[#3E2723] bg-[#F4EDE4] hover:bg-[#E7DDD2] transition">
                                {{ Str::limit(auth()->user()->name, 14) }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="h-10 px-3 rounded-full text-xs font-medium text-neutral-500 hover:text-red-700 hover:bg-red-50 transition cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="h-10 inline-flex items-center px-3.5 rounded-full text-xs sm:text-sm font-semibold text-[#1C1917] hover:bg-neutral-100 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center h-10 px-5 rounded-full text-xs sm:text-sm font-semibold bg-[#1C1917] text-white hover:bg-[#6F4E37] transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Mobile Search Menu ("Cari") --}}
            <div class="md:hidden pb-3 pt-0.5 space-y-2">
                <form method="GET" action="{{ route('catalog.index') }}" class="relative flex items-center">
                    <span class="absolute left-3.5 text-neutral-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.04 6.04a7.5 7.5 0 0 0 10.61 10.61Z" />
                        </svg>
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari produk kerudung, gamis, mukena..."
                        aria-label="Cari produk"
                        class="w-full h-10 pl-9 pr-18 rounded-full bg-[#F7F7F7] border border-neutral-200 text-xs text-[#1C1917] placeholder:text-neutral-400 focus:bg-white focus:border-[#6F4E37] focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="absolute right-1 h-8 px-3.5 rounded-full bg-[#1C1917] text-white text-xs font-semibold"
                    >
                        Cari
                    </button>
                </form>

                @auth
                    <div class="flex items-center gap-3 text-xs font-medium text-neutral-600 overflow-x-auto no-scrollbar">
                        <a href="{{ route('orders.index') }}" class="whitespace-nowrap hover:text-[#1C1917]">Pesanan Saya</a>
                        <a href="{{ route('member.index') }}" class="whitespace-nowrap hover:text-[#1C1917]">Profil &amp; Member</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap text-[#6F4E37] font-bold">Panel Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="whitespace-nowrap text-red-700">Keluar</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    {{-- Flash Alerts --}}
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 no-print">
            @if(session('success'))
                <div class="mb-3 rounded-2xl bg-[#F4EDE4] border border-[#D4B89B] text-[#3E2723] px-4 py-3 text-sm flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-3 rounded-2xl bg-red-50 border border-red-200 text-red-900 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-3 rounded-2xl bg-[#F4EDE4] border border-[#C8A98E] text-[#3E2723] px-4 py-3 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Clean Monochrome & Brown Footer --}}
    <footer class="bg-[#1C1917] text-neutral-200 mt-20 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#6F4E37] text-white flex items-center justify-center font-display text-lg font-bold">
                        Z
                    </div>
                    <h3 class="font-display text-xl font-bold text-white">Zahra Bursa Kerudung</h3>
                </div>
                <p class="text-sm text-neutral-400 leading-relaxed max-w-md">
                    Pusat hijab syar'i &amp; busana muslimah di Kabupaten Garut. Belanja mudah dengan stok warna real-time, kartu member digital diskon 10%, dan pembayaran otomatis.
                </p>
                <div class="flex flex-wrap gap-2 pt-1 text-xs">
                    <span class="px-3 py-1.5 rounded-full bg-white/10 text-[#D4B89B] font-medium">IG: {{ config('payment.store.instagram') }}</span>
                    <span class="px-3 py-1.5 rounded-full bg-white/10 text-[#D4B89B] font-medium">TikTok: {{ config('payment.store.tiktok') }}</span>
                </div>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h4 class="font-semibold text-white text-xs uppercase tracking-[0.18em]">Lokasi Toko Offline</h4>
                <p class="text-sm text-neutral-400 leading-relaxed">
                    {{ config('payment.store.address') }}
                </p>
                <p class="text-sm text-[#D4B89B] font-medium">
                    Jam Operasional: {{ config('payment.store.hours') }}
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="font-semibold text-white text-xs uppercase tracking-[0.18em]">Navigasi Cepat</h4>
                <ul class="space-y-2.5 text-sm text-neutral-400">
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-white transition">Semua Koleksi &amp; Cari Produk</a></li>
                    <li><a href="{{ route('catalog.index', ['in_stock' => 1]) }}" class="hover:text-white transition">Produk Stok Tersedia</a></li>
                    <li><a href="{{ route('member.index') }}" class="hover:text-white transition">Keanggotaan Digital (-10%)</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Keranjang Belanja</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 px-4 text-center text-xs text-neutral-500">
            &copy; {{ date('Y') }} Zahra Bursa Kerudung Garut. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.getElementById('navbar-search-wrapper');
            const input = document.getElementById('navbar-search-input');
            const dropdown = document.getElementById('navbar-search-dropdown');

            if (wrapper && input && dropdown) {
                input.addEventListener('focus', () => {
                    dropdown.classList.remove('hidden');
                });

                document.addEventListener('click', (event) => {
                    if (!wrapper.contains(event.target)) {
                        dropdown.classList.add('hidden');
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        dropdown.classList.add('hidden');
                        input.blur();
                    }
                });
            }
        });
    </script>
</body>
</html>
