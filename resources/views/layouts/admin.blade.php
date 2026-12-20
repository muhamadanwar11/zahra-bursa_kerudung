<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — Zahra Bursa Kerudung')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F3EE] text-[#1C1917] antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar --}}
        <aside class="w-full lg:w-64 bg-[#1C1917] text-[#E6ECE8] shrink-0 flex flex-col">
            <div class="p-5 border-b border-[#6F4E37]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-xl bg-[#FAF8F5] p-1.5 flex items-center justify-center shrink-0 shadow-sm ring-1 ring-[#D4B89B]/40">
                        <img src="{{ asset('images/logo-zahra.png') }}" alt="Logo Zahra Bursa Kerudung" class="w-full h-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <p class="font-display font-bold text-white leading-tight truncate">Zahra Bursa Kerudung</p>
                        <p class="text-[11px] text-[#DCC9A8] truncate">Panel Pengelola Toko</p>
                    </div>
                </a>
            </div>

            <nav class="p-3 flex lg:flex-col gap-1.5 overflow-x-auto no-scrollbar flex-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition whitespace-nowrap shrink-0 {{ request()->routeIs('admin.dashboard') ? 'bg-[#6F4E37] text-white font-semibold' : 'hover:bg-[#245540] text-[#E5E5E5]' }}">
                    Dashboard Ringkasan
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition whitespace-nowrap shrink-0 {{ request()->routeIs('admin.categories.*') ? 'bg-[#6F4E37] text-white font-semibold' : 'hover:bg-[#245540] text-[#E5E5E5]' }}">
                    Kategori Produk
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition whitespace-nowrap shrink-0 {{ request()->routeIs('admin.products.*') ? 'bg-[#6F4E37] text-white font-semibold' : 'hover:bg-[#245540] text-[#E5E5E5]' }}">
                    Produk &amp; Varian Warna
                </a>
                <a href="{{ route('admin.stock.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition whitespace-nowrap shrink-0 {{ request()->routeIs('admin.stock.*') ? 'bg-[#6F4E37] text-white font-semibold' : 'hover:bg-[#245540] text-[#E5E5E5]' }}">
                    Manajemen Stok
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition whitespace-nowrap shrink-0 {{ request()->routeIs('admin.orders.*') ? 'bg-[#6F4E37] text-white font-semibold' : 'hover:bg-[#245540] text-[#E5E5E5]' }}">
                    Pesanan &amp; Pembayaran
                </a>
                <a href="{{ route('admin.members.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition whitespace-nowrap shrink-0 {{ request()->routeIs('admin.members.*') ? 'bg-[#6F4E37] text-white font-semibold' : 'hover:bg-[#245540] text-[#E5E5E5]' }}">
                    Keanggotaan Digital
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition whitespace-nowrap shrink-0 {{ request()->routeIs('admin.reports.*') ? 'bg-[#6F4E37] text-white font-semibold' : 'hover:bg-[#245540] text-[#E5E5E5]' }}">
                    Laporan Penjualan
                </a>
            </nav>

            <div class="p-4 border-t border-[#6F4E37] flex lg:block gap-2 text-xs">
                <a href="{{ route('home') }}" class="flex-1 lg:w-full lg:mb-2 text-center py-2 px-3 rounded-lg bg-[#FAF8F5]/10 hover:bg-[#FAF8F5]/20 text-white font-medium transition whitespace-nowrap">
                    Lihat Etalase Toko
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1 lg:w-full">
                    @csrf
                    <button type="submit" class="w-full py-2 px-3 rounded-lg bg-red-900/40 hover:bg-red-900/70 text-red-100 font-medium transition cursor-pointer whitespace-nowrap">
                        Keluar ({{ auth()->user()->name }})
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-[#E5E5E5] px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
                <h1 class="font-display text-lg sm:text-xl lg:text-2xl font-bold text-[#1C1917] truncate">
                    @yield('header', 'Panel Pengelola')
                </h1>
                <span class="hidden sm:inline-flex text-xs px-3 py-1 rounded-full bg-[#F4EDE4] text-[#1C1917] font-semibold shrink-0">
                    {{ strtoupper(auth()->user()->role) }} • {{ auth()->user()->name }}
                </span>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 flex-1">
                @if(session('success'))
                    <div role="status" class="mb-4 flex items-start gap-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        </span>
                        <p class="flex-1 leading-relaxed">{{ session('success') }}</p>
                        <button type="button" onclick="this.closest('[role=status]').remove()" class="text-emerald-600/70 hover:text-emerald-800 transition cursor-pointer shrink-0" aria-label="Tutup notifikasi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" class="mb-4 flex items-start gap-3 rounded-xl bg-red-50 border border-red-200 text-red-900 px-4 py-3 text-sm">
                        <span class="w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM12 3.75a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/></svg>
                        </span>
                        <p class="flex-1 leading-relaxed">{{ session('error') }}</p>
                        <button type="button" onclick="this.closest('[role=alert]').remove()" class="text-red-500/70 hover:text-red-700 transition cursor-pointer shrink-0" aria-label="Tutup notifikasi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif
                @if($errors->any())
                    <div role="alert" class="mb-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 px-4 py-3 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM12 3.75a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/></svg>
                            </span>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

