<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Zahra Bursa Kerudung — Busana Muslimah & Hijab Syar\'i Garut')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-[#1C1917] antialiased">

    {{-- Clean Minimalist Header / Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-neutral-200/80 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 sm:h-20 gap-4 sm:gap-8">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-9 h-9 rounded-full bg-[#1C1917] text-white flex items-center justify-center text-base font-bold tracking-tight group-hover:bg-[#6F4E37] transition-colors">
                        Z
                    </div>
                    <div>
                        <span class="text-base sm:text-lg font-bold tracking-tight text-[#1C1917] block leading-none">
                            Zahra Bursa Kerudung
                        </span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-[#6F4E37] font-semibold mt-1 block">
                            Garut • Fashion Syar'i
                        </span>
                    </div>
                </a>

                {{-- Desktop Search Menu ("Cari") --}}
                <div class="hidden md:block flex-1 max-w-md">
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
                            placeholder="Cari produk kerudung, gamis, mukena..."
                            aria-label="Cari produk"
                            class="w-full h-10 pl-10 pr-20 rounded-full bg-[#F7F7F7] border border-neutral-200 text-sm text-[#1C1917] placeholder:text-neutral-400 focus:bg-white focus:border-[#6F4E37] focus:outline-none transition"
                        >
                        <button
                            type="submit"
                            class="absolute right-1 h-8 px-4 rounded-full bg-[#1C1917] hover:bg-[#6F4E37] text-white text-xs font-semibold transition cursor-pointer"
                        >
                            Cari
                        </button>
                    </form>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center px-3 py-2 rounded-full bg-[#F4EDE4] text-[#3E2723] text-xs font-semibold hover:bg-[#E7DDD2] transition">
                                Admin
                            </a>
                        @endif
                    @endauth

                    <a href="{{ route('cart.index') }}"
                       class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-white border border-neutral-200 hover:border-[#1C1917] hover:bg-[#FAF7F3] text-[#1C1917] transition"
                       title="Keranjang Belanja"
                       aria-label="Keranjang belanja, {{ $globalCartCount ?? 0 }} produk">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        @if(($globalCartCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full text-[10px] font-bold bg-[#1C1917] text-white ring-2 ring-white">
                                {{ $globalCartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="relative" id="account-menu">
                            <button
                                type="button"
                                id="account-menu-button"
                                class="h-10 inline-flex items-center gap-2 px-3 sm:px-3.5 rounded-full text-xs font-semibold text-[#3E2723] bg-[#F4EDE4] hover:bg-[#E7DDD2] transition cursor-pointer max-w-[160px] sm:max-w-[200px]"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="account-menu-dropdown"
                            >
                                @if(auth()->user()->avatar_url)
                                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-6 h-6 rounded-full object-cover shrink-0">
                                @else
                                    <span class="w-6 h-6 rounded-full bg-[#1C1917] text-white flex items-center justify-center text-[10px] font-bold shrink-0">
                                        {{ auth()->user()->initials }}
                                    </span>
                                @endif
                                <span class="hidden sm:inline truncate">{{ Str::limit(auth()->user()->name, 14) }}</span>
                                <svg class="hidden sm:block w-3.5 h-3.5 text-[#6F4E37] shrink-0 transition-transform" id="account-menu-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div
                                id="account-menu-dropdown"
                                class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl border border-neutral-200/90 shadow-[0_12px_30px_-10px_rgba(28,25,23,0.25)] py-2 z-50"
                                role="menu"
                                aria-labelledby="account-menu-button"
                            >
                                <div class="px-4 py-3 border-b border-neutral-100 mb-1 flex items-center gap-3">
                                    @if(auth()->user()->avatar_url)
                                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover shrink-0 ring-2 ring-[#F4EDE4]">
                                    @else
                                        <span class="w-9 h-9 rounded-full bg-[#1C1917] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                            {{ auth()->user()->initials }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-[#1C1917] truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-[11px] text-neutral-500 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>

                                <a href="{{ route('member.profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-neutral-700 hover:bg-[#FAF7F3] hover:text-[#1C1917] transition" role="menuitem">
                                    <span class="w-8 h-8 rounded-lg bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                    </span>
                                    <span class="font-medium">Profil Saya</span>
                                </a>

                                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-neutral-700 hover:bg-[#FAF7F3] hover:text-[#1C1917] transition" role="menuitem">
                                    <span class="w-8 h-8 rounded-lg bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                    </span>
                                    <span class="font-medium">Pesanan Saya</span>
                                </a>

                                <a href="{{ route('member.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-neutral-700 hover:bg-[#FAF7F3] hover:text-[#1C1917] transition" role="menuitem">
                                    <span class="w-8 h-8 rounded-lg bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-medium leading-tight">Member</p>
                                        <p class="text-[10px] text-neutral-400 leading-tight mt-0.5">Keanggotaan digital</p>
                                    </div>
                                </a>

                                <div class="my-1 border-t border-neutral-100"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition cursor-pointer" role="menuitem">
                                        <span class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                            </svg>
                                        </span>
                                        <span class="font-medium">Keluar</span>
                                    </button>
                                </form>
                            </div>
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
            </div>
        </div>
    </header>

    {{-- Flash Alerts --}}
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-5 no-print space-y-3">
            @if(session('success'))
                <div role="status" class="flex items-start gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3.5 text-sm shadow-sm">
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
                <div role="alert" class="flex items-start gap-3 rounded-2xl bg-red-50 border border-red-200 text-red-900 px-4 py-3.5 text-sm shadow-sm">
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
                <div role="alert" class="rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 px-4 py-3.5 text-sm shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM12 3.75a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/></svg>
                        </span>
                        <div class="flex-1">
                            <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Minimalist Footer --}}
    <footer class="bg-[#1C1917] text-neutral-300 mt-24 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-5 space-y-3">
                <h3 class="text-lg font-bold text-white tracking-tight">Zahra Bursa Kerudung</h3>
                <p class="text-sm text-neutral-400 leading-relaxed max-w-sm">
                    Koleksi hijab dan busana muslimah pilihan di Kabupaten Garut. Sederhana, nyaman, dan mudah dipesan secara online.
                </p>
                <div class="flex flex-wrap gap-2 pt-2 text-xs text-[#D4B89B]">
                    <span>Instagram: {{ config('payment.store.instagram') }}</span>
                    <span class="text-neutral-600">•</span>
                    <span>TikTok: {{ config('payment.store.tiktok') }}</span>
                </div>
            </div>

            <div class="md:col-span-4 space-y-2.5">
                <h4 class="text-xs font-semibold text-white uppercase tracking-[0.16em]">Kontak &amp; Toko</h4>
                <p class="text-sm text-neutral-400 leading-relaxed">
                    {{ config('payment.store.address') }}
                </p>
                <p class="text-sm text-[#D4B89B]">
                    {{ config('payment.store.hours') }}
                </p>
            </div>

            <div class="md:col-span-3 space-y-2.5">
                <h4 class="text-xs font-semibold text-white uppercase tracking-[0.16em]">Tautan</h4>
                <ul class="space-y-2 text-sm text-neutral-400">
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-white transition">Semua Produk</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Keranjang Belanja</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Akun</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 px-4 text-center text-xs text-neutral-500">
            &copy; {{ date('Y') }} Zahra Bursa Kerudung Garut. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    @auth
        <script>
            (function () {
                const menu = document.getElementById('account-menu');
                const button = document.getElementById('account-menu-button');
                const dropdown = document.getElementById('account-menu-dropdown');
                const chevron = document.getElementById('account-menu-chevron');
                if (!menu || !button || !dropdown) return;

                function openMenu() {
                    dropdown.classList.remove('hidden');
                    button.setAttribute('aria-expanded', 'true');
                    if (chevron) chevron.classList.add('rotate-180');
                }
                function closeMenu() {
                    dropdown.classList.add('hidden');
                    button.setAttribute('aria-expanded', 'false');
                    if (chevron) chevron.classList.remove('rotate-180');
                }
                function toggleMenu() {
                    if (dropdown.classList.contains('hidden')) openMenu();
                    else closeMenu();
                }

                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleMenu();
                });

                document.addEventListener('click', function (e) {
                    if (!dropdown.classList.contains('hidden') && !menu.contains(e.target)) {
                        closeMenu();
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') closeMenu();
                });
            })();
        </script>
    @endauth
</body>
</html>
