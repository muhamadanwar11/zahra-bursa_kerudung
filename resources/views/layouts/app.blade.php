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
<body class="min-h-screen flex flex-col bg-[#FAF7F2] text-[#1F2421] antialiased">

    {{-- Top Info Bar --}}
    <div class="bg-[#1B4332] text-[#F3ECE1] text-xs py-2 px-4 no-print">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-1 text-center sm:text-left">
            <p>
                <span class="font-semibold text-[#E8C59B]">Member Digital Diskon 10%</span> untuk seluruh koleksi kerudung &amp; busana muslimah tanpa kartu fisik
            </p>
            <p class="text-[#D8E2DC]">
                Ruko IBC Blok B.9 &amp; B.36, Jl. Pramuka No. 9, Garut • {{ config('payment.store.hours') }}
            </p>
        </div>
    </div>

    {{-- Header / Navbar --}}
    <header class="sticky top-0 z-40 bg-[#FAF7F2]/95 backdrop-blur border-b border-[#E6DDD0] no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-4">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-[#1B4332] text-[#FAF7F2] flex items-center justify-center font-display text-xl font-bold shadow-sm group-hover:bg-[#2D6A4F] transition">
                        Z
                    </div>
                    <div>
                        <span class="font-display text-lg sm:text-xl font-bold tracking-tight text-[#1B4332] block leading-none">
                            Zahra Bursa Kerudung
                        </span>
                        <span class="text-[11px] uppercase tracking-[0.18em] text-[#8C6D46] font-semibold">
                            Garut • Fashion Syar'i
                        </span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-[#34403A]">
                    <a href="{{ route('home') }}" class="hover:text-[#1B4332] transition {{ request()->routeIs('home') ? 'text-[#1B4332] font-semibold underline underline-offset-8 decoration-[#B5835A] decoration-2' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}" class="hover:text-[#1B4332] transition {{ request()->routeIs('catalog.*') ? 'text-[#1B4332] font-semibold underline underline-offset-8 decoration-[#B5835A] decoration-2' : '' }}">
                        Katalog Produk
                    </a>
                    <a href="{{ route('member.index') }}" class="hover:text-[#1B4332] transition {{ request()->routeIs('member.*') ? 'text-[#1B4332] font-semibold underline underline-offset-8 decoration-[#B5835A] decoration-2' : '' }}">
                        Member Digital 10%
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-[#1B4332] transition {{ request()->routeIs('orders.*') ? 'text-[#1B4332] font-semibold underline underline-offset-8 decoration-[#B5835A] decoration-2' : '' }}">
                            Pesanan Saya
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-[#E8EFEA] text-[#1B4332] font-semibold hover:bg-[#D5E3DA] transition">
                                Panel Admin
                            </a>
                        @endif
                    @endauth
                </nav>

                {{-- Actions --}}
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-[#E6DDD0] hover:border-[#1B4332] text-sm font-medium text-[#1F2421] shadow-2xs transition">
                        <svg class="w-5 h-5 text-[#1B4332]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span class="hidden sm:inline">Keranjang</span>
                        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full text-xs font-bold bg-[#1B4332] text-white">
                            {{ $globalCartCount ?? 0 }}
                        </span>
                    </a>

                    @auth
                        <div class="hidden sm:flex items-center gap-2">
                            <a href="{{ route('member.index') }}" class="px-3 py-2 rounded-xl text-sm font-medium text-[#1B4332] bg-[#F3ECE1] hover:bg-[#EAE0D0] transition">
                                {{ Str::limit(auth()->user()->name, 14) }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-3 py-2 rounded-xl text-sm font-medium text-[#6B7280] hover:text-red-700 hover:bg-red-50 transition cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-[#1B4332] hover:bg-[#F3ECE1] transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex px-4 py-2 rounded-xl text-sm font-semibold bg-[#1B4332] text-white hover:bg-[#2D6A4F] transition shadow-sm">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Mobile Nav --}}
            <div class="md:hidden flex items-center gap-4 overflow-x-auto pb-3 text-xs font-medium text-[#34403A]">
                <a href="{{ route('home') }}" class="whitespace-nowrap hover:text-[#1B4332]">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="whitespace-nowrap hover:text-[#1B4332]">Katalog</a>
                <a href="{{ route('member.index') }}" class="whitespace-nowrap hover:text-[#1B4332]">Member 10%</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="whitespace-nowrap hover:text-[#1B4332]">Pesanan</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap text-[#1B4332] font-bold">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="whitespace-nowrap text-red-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="whitespace-nowrap text-[#1B4332] font-semibold">Daftar Member</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Flash Alerts --}}
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 no-print">
            @if(session('success'))
                <div class="mb-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-3 rounded-xl bg-red-50 border border-red-200 text-red-900 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 px-4 py-3 text-sm">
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

    {{-- Footer --}}
    <footer class="bg-[#1B4332] text-[#E6ECE8] mt-16 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="font-display text-xl font-bold text-white mb-3">Zahra Bursa Kerudung</h3>
                <p class="text-sm text-[#CBE0D3] leading-relaxed">
                    Pusat kerudung dan busana muslimah syar'i di Kabupaten Garut. Menyediakan koleksi pashmina, segi empat, khimar, gamis, dan mukena dengan pengecekan stok warna real-time serta kemudahan member digital.
                </p>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">Lokasi Toko</h4>
                <p class="text-sm text-[#CBE0D3] leading-relaxed">
                    {{ config('payment.store.address') }}
                </p>
                <p class="text-sm text-[#E8C59B] mt-2 font-medium">
                    Jam Operasional: {{ config('payment.store.hours') }}
                </p>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">Layanan &amp; Media Sosial</h4>
                <ul class="space-y-2 text-sm text-[#CBE0D3]">
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-white transition">Cek Stok &amp; Warna Produk</a></li>
                    <li><a href="{{ route('member.index') }}" class="hover:text-white transition">Keanggotaan Digital (Diskon 10%)</a></li>
                    <li>Instagram: <span class="text-white">{{ config('payment.store.instagram') }}</span></li>
                    <li>TikTok: <span class="text-white">{{ config('payment.store.tiktok') }}</span></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-[#2D6A4F] py-4 px-4 text-center text-xs text-[#A3C4B1]">
            &copy; {{ date('Y') }} Zahra Bursa Kerudung Garut. Sistem E-Commerce Terintegrasi (Laravel &amp; MySQL).
        </div>
    </footer>
</body>
</html>

