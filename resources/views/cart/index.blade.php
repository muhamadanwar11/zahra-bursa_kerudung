@extends('layouts.app')

@section('title', 'Keranjang Belanja — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="font-display text-3xl font-bold text-[#1B4332] mb-2">Keranjang Belanja</h1>
    <p class="text-sm text-[#5C6460] mb-8">Periksa produk dan warna pilihan Anda sebelum melanjutkan ke pembayaran.</p>

    @if($summary['items']->isEmpty())
        <div class="bg-white rounded-3xl border border-[#E6DDD0] p-12 text-center space-y-4">
            <h2 class="font-display text-2xl font-bold text-[#1B4332]">Keranjang Masih Kosong</h2>
            <p class="text-sm text-[#5C6460] max-w-md mx-auto">
                Jelajahi koleksi pashmina, segi empat, khimar, gamis, dan mukena dengan pengecekan stok warna real-time.
            </p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-bold transition">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Cart Items --}}
            <div class="lg:col-span-8 space-y-4">
                @foreach($summary['items'] as $item)
                    <div class="bg-white rounded-2xl border border-[#E6DDD0] p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-20 h-24 object-cover rounded-xl bg-[#F3ECE1] shrink-0">

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('catalog.show', $item->product->slug) }}" class="font-semibold text-[#1B4332] hover:underline block">
                                {{ $item->product->name }}
                            </a>
                            <div class="flex items-center gap-2 mt-1 text-xs text-[#5C6460]">
                                <span class="w-3.5 h-3.5 rounded-full border border-black/15 inline-block" style="background-color: {{ $item->variant->color_hex }}"></span>
                                <span>Warna: <strong>{{ $item->variant->color_name }}</strong></span>
                                <span>•</span>
                                <span>Stok tersisa: {{ $item->variant->stock }}</span>
                            </div>
                            <p class="text-sm font-bold text-[#1F2421] mt-2">
                                Rp {{ number_format($item->product->price, 0, ',', '.') }} / pcs
                            </p>
                        </div>

                        <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input
                                    type="number"
                                    name="quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    max="{{ $item->variant->stock }}"
                                    class="w-16 rounded-lg border border-[#D8CEC0] px-2 py-1.5 text-sm text-center font-semibold"
                                >
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#F3ECE1] hover:bg-[#EAE0D0] text-[#1B4332] text-xs font-semibold cursor-pointer">
                                    Ubah
                                </button>
                            </form>

                            <div class="text-right min-w-[100px]">
                                <p class="text-sm font-bold text-[#1B4332]">
                                    Rp {{ number_format($item->line_total, 0, ',', '.') }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('cart.remove', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-4">
                <div class="bg-white rounded-3xl border border-[#E6DDD0] p-6 space-y-4 sticky top-24">
                    <h2 class="font-display text-xl font-bold text-[#1B4332]">Ringkasan Belanja</h2>

                    <div class="space-y-2.5 text-sm border-b border-[#EAE2D6] pb-4">
                        <div class="flex justify-between">
                            <span class="text-[#5C6460]">Subtotal ({{ $summary['total_quantity'] }} barang)</span>
                            <span class="font-semibold">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</span>
                        </div>

                        @if($summary['is_member'])
                            <div class="flex justify-between text-emerald-700">
                                <span>Diskon Member Digital ({{ (int) $summary['discount_rate'] }}%)</span>
                                <span class="font-bold">- Rp {{ number_format($summary['discount_amount'], 0, ',', '.') }}</span>
                            </div>
                            <p class="text-xs px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                                Kode Member Aktif: <strong>{{ $summary['member_code'] }}</strong>
                            </p>
                        @else
                            <div class="p-3 rounded-xl bg-[#FAF3E8] border border-[#E8D5B7] text-xs text-[#6E4921]">
                                @auth
                                    <p class="font-semibold text-[#1B4332]">Belum jadi Member Digital?</p>
                                    <p class="mt-0.5">Aktifkan gratis untuk langsung hemat 10% (Rp {{ number_format((int) round($summary['subtotal'] * 0.1), 0, ',', '.') }})!</p>
                                    <a href="{{ route('member.index') }}" class="inline-block mt-2 font-bold text-[#1B4332] underline">
                                        Aktifkan Member Digital &rarr;
                                    </a>
                                @else
                                    <p class="font-semibold text-[#1B4332]">Punya Member Digital?</p>
                                    <p class="mt-0.5">Masuk atau daftar akun member untuk otomatis menikmati potongan 10%.</p>
                                    <a href="{{ route('login') }}" class="inline-block mt-2 font-bold text-[#1B4332] underline">
                                        Masuk Akun &rarr;
                                    </a>
                                @endauth
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-between items-baseline">
                        <span class="text-sm font-semibold text-[#34403A]">Estimasi Total</span>
                        <span class="text-2xl font-bold text-[#1B4332]">
                            Rp {{ number_format($summary['total_after_discount'], 0, ',', '.') }}
                        </span>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}" class="block w-full text-center py-3.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white font-bold text-sm shadow-md transition">
                            Lanjut ke Checkout &amp; Pembayaran
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center py-3.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white font-bold text-sm shadow-md transition">
                            Masuk untuk Checkout
                        </a>
                    @endauth

                    <a href="{{ route('catalog.index') }}" class="block w-full text-center py-2.5 rounded-xl border border-[#D8CEC0] text-xs font-semibold text-[#5C6460] hover:bg-[#F3ECE1] transition">
                        Tambah Produk Lain
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

