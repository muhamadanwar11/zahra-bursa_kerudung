@extends('layouts.app')

@section('title', 'Zahra Bursa Kerudung — E-Commerce Resmi Garut')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#1B4332] via-[#224F3B] to-[#2D6A4F] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-semibold tracking-wide text-[#F3DFC1]">
                    <span>Resmi • Ruko IBC Blok B.9 &amp; B.36 Garut</span>
                </div>
                <h1 class="font-display text-3xl sm:text-5xl font-bold leading-tight">
                    Keanggunan Busana Muslimah &amp; Kerudung Syar'i Pilihan
                </h1>
                <p class="text-[#D8E2DC] text-base sm:text-lg max-w-2xl leading-relaxed">
                    Belanja koleksi pashmina, segi empat, khimar, gamis, dan mukena Zahra Bursa Kerudung secara online. Cek ketersediaan stok warna secara real-time, dapatkan <strong class="text-[#F3DFC1]">diskon 10% otomatis dengan Member Digital</strong>, dan bayar praktis via Payment Gateway.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('catalog.index') }}" class="px-6 py-3.5 rounded-xl bg-[#E8C59B] hover:bg-[#DFB584] text-[#1B4332] font-bold text-sm shadow-lg transition">
                        Jelajahi Katalog Produk
                    </a>
                    <a href="{{ route('member.index') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                        Kartu Member Digital (-10%)
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-white/15 max-w-lg text-xs sm:text-sm">
                    <div>
                        <p class="font-bold text-lg text-[#E8C59B]">Real-Time</p>
                        <p class="text-[#CBE0D3]">Stok &amp; Warna Produk</p>
                    </div>
                    <div>
                        <p class="font-bold text-lg text-[#E8C59B]">Diskon 10%</p>
                        <p class="text-[#CBE0D3]">Member Digital</p>
                    </div>
                    <div>
                        <p class="font-bold text-lg text-[#E8C59B]">Otomatis</p>
                        <p class="text-[#CBE0D3]">Payment Gateway</p>
                    </div>
                </div>
            </div>

            {{-- Right Showcase Card --}}
            <div class="lg:col-span-5">
                <div class="bg-[#FAF7F2] text-[#1F2421] rounded-3xl p-6 shadow-2xl border border-[#E6DDD0] space-y-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-[#8C6D46] font-bold">Keunggulan Sistem</p>
                            <h2 class="font-display text-xl font-bold text-[#1B4332]">Solusi Belanja Tanpa Antre</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#E8EFEA] text-[#1B4332] text-xs font-bold">Online 24 Jam</span>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="p-3.5 rounded-2xl bg-white border border-[#EAE2D6]">
                            <p class="font-semibold text-[#1B4332]">1. Cek Ketersediaan Warna Langsung</p>
                            <p class="text-xs text-[#5C6460] mt-1">Tidak perlu tanya admin via WhatsApp—jumlah stok setiap warna langsung tampil akurat.</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-[#EAE2D6]">
                            <p class="font-semibold text-[#1B4332]">2. Kartu Member Digital (Diskon 10%)</p>
                            <p class="text-xs text-[#5C6460] mt-1">Tidak khawatir kartu fisik tertinggal. Potongan 10% langsung terhitung saat checkout.</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-[#EAE2D6]">
                            <p class="font-semibold text-[#1B4332]">3. Payment Gateway Terintegrasi</p>
                            <p class="text-xs text-[#5C6460] mt-1">Mendukung Virtual Account, QRIS, e-Wallet, dan verifikasi status otomatis.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <p class="text-xs uppercase tracking-widest text-[#8C6D46] font-bold">Kategori Pilihan</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#1B4332]">Koleksi Zahra Bursa Kerudung</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-[#1B4332] hover:text-[#B5835A] transition">
                Lihat Semua Produk &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5">
            @foreach($categories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="group bg-white rounded-2xl p-4 border border-[#E6DDD0] hover:border-[#1B4332] hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-xl bg-[#F3ECE1] group-hover:bg-[#1B4332] text-[#1B4332] group-hover:text-white flex items-center justify-center font-display font-bold text-lg mb-3 transition">
                        {{ Str::substr($category->name, 0, 1) }}
                    </div>
                    <h3 class="font-semibold text-sm text-[#1F2421] group-hover:text-[#1B4332] leading-snug">
                        {{ $category->name }}
                    </h3>
                    <p class="text-xs text-[#6B7280] mt-1">{{ $category->products_count }} produk</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Products --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <p class="text-xs uppercase tracking-widest text-[#8C6D46] font-bold">Favorit Pelanggan</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#1B4332]">Produk Unggulan</h2>
            </div>
            <a href="{{ route('catalog.index', ['in_stock' => 1]) }}" class="text-sm font-semibold text-[#1B4332] hover:text-[#B5835A] transition">
                Filter Stok Tersedia &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- Digital Membership Banner --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="rounded-3xl bg-gradient-to-r from-[#264635] to-[#1B4332] text-white p-8 sm:p-10 flex flex-col lg:flex-row items-center justify-between gap-8 shadow-xl">
            <div class="max-w-xl space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-[#E8C59B]/20 text-[#E8C59B] text-xs font-bold tracking-wider uppercase">
                    Program Keanggotaan Digital
                </span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold">
                    Hemat 10% di Setiap Transaksi dengan Kartu Member Digital
                </h2>
                <p class="text-sm sm:text-base text-[#D8E2DC] leading-relaxed">
                    Daftar atau aktifkan keanggotaan digital Anda secara gratis melalui akun website. Diskon 10% otomatis aktif saat Anda berbelanja di website maupun saat menunjukkan kode member di toko Ruko IBC Garut.
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('member.index') }}" class="inline-flex items-center px-6 py-3.5 rounded-xl bg-[#E8C59B] hover:bg-[#DFB584] text-[#1B4332] font-bold text-sm shadow-md transition">
                    Aktifkan / Lihat Kartu Member
                </a>
            </div>
        </div>
    </section>

    {{-- Latest Products --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <p class="text-xs uppercase tracking-widest text-[#8C6D46] font-bold">Koleksi Terbaru</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#1B4332]">Baru Masuk di Toko Garut</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
@endsection

