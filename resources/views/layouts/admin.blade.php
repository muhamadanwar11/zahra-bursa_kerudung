<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — Zahra Bursa Kerudung')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F3EE] text-[#1F2421] antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar --}}
        <aside class="w-full lg:w-64 bg-[#1B4332] text-[#E6ECE8] shrink-0 flex flex-col">
            <div class="p-5 border-b border-[#2D6A4F]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#E8C59B] text-[#1B4332] flex items-center justify-center font-display font-bold text-lg">
                        Z
                    </div>
                    <div>
                        <p class="font-display font-bold text-white leading-tight">Zahra Admin</p>
                        <p class="text-[11px] text-[#B7E4C7]">Pengelola Toko Garut</p>
                    </div>
                </a>
            </div>

            <nav class="p-3 space-y-1 flex-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#2D6A4F] text-white font-semibold' : 'hover:bg-[#245540] text-[#D8E2DC]' }}">
                    Dashboard Ringkasan
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#2D6A4F] text-white font-semibold' : 'hover:bg-[#245540] text-[#D8E2DC]' }}">
                    Kategori Produk
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-[#2D6A4F] text-white font-semibold' : 'hover:bg-[#245540] text-[#D8E2DC]' }}">
                    Produk &amp; Varian Warna
                </a>
                <a href="{{ route('admin.stock.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.stock.*') ? 'bg-[#2D6A4F] text-white font-semibold' : 'hover:bg-[#245540] text-[#D8E2DC]' }}">
                    Manajemen Stok
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#2D6A4F] text-white font-semibold' : 'hover:bg-[#245540] text-[#D8E2DC]' }}">
                    Pesanan &amp; Pembayaran
                </a>
                <a href="{{ route('admin.members.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.members.*') ? 'bg-[#2D6A4F] text-white font-semibold' : 'hover:bg-[#245540] text-[#D8E2DC]' }}">
                    Keanggotaan Digital
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#2D6A4F] text-white font-semibold' : 'hover:bg-[#245540] text-[#D8E2DC]' }}">
                    Laporan Penjualan
                </a>
            </nav>

            <div class="p-4 border-t border-[#2D6A4F] space-y-2 text-xs">
                <a href="{{ route('home') }}" class="block w-full text-center py-2 rounded-lg bg-[#FAF7F2]/10 hover:bg-[#FAF7F2]/20 text-white font-medium transition">
                    Lihat Etalase Toko
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg bg-red-900/40 hover:bg-red-900/70 text-red-100 font-medium transition cursor-pointer">
                        Keluar ({{ auth()->user()->name }})
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-[#E6DDD0] px-6 py-4 flex items-center justify-between gap-4">
                <h1 class="font-display text-xl sm:text-2xl font-bold text-[#1B4332]">
                    @yield('header', 'Panel Pengelola')
                </h1>
                <span class="text-xs px-3 py-1 rounded-full bg-[#E8EFEA] text-[#1B4332] font-semibold">
                    {{ strtoupper(auth()->user()->role) }} • {{ auth()->user()->name }}
                </span>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 flex-1">
                @if(session('success'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-900 px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

