@extends('layouts.app')

@section('title', 'Pendaftaran Member - Zahra Bursa Kerudung')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <nav class="flex items-center gap-2 text-xs text-neutral-500 mb-8" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#1C1917] transition">Beranda</a>
        <span class="text-neutral-300">/</span>
        <a href="{{ route('member.index') }}" class="hover:text-[#1C1917] transition">Keanggotaan</a>
        <span class="text-neutral-300">/</span>
        <span class="text-[#1C1917]">Pendaftaran</span>
    </nav>

    <a href="{{ route('member.index') }}" class="inline-flex items-center gap-2 text-sm text-neutral-500 hover:text-[#1C1917] transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        <span>Kembali ke Keanggotaan</span>
    </a>

    <div class="mt-6 max-w-2xl">
        <p class="text-[11px] font-semibold tracking-[0.22em] uppercase text-[#8A6A4F]">Pendaftaran</p>
        <h1 class="mt-3 font-display text-3xl sm:text-4xl font-semibold text-[#1C1917] tracking-tight">Pendaftaran Member</h1>
        <div class="mt-4 h-px w-16 bg-[#C9A97A]"></div>
        <p class="mt-5 text-sm sm:text-[15px] text-neutral-600 leading-relaxed">Lengkapi data Anda untuk menikmati keuntungan member di setiap pembelian.</p>
    </div>

    <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <div class="lg:col-span-7">
            <form method="POST" action="{{ route('member.register') }}" class="bg-white border border-neutral-200/90 rounded-[20px] p-6 sm:p-8 shadow-[0_6px_24px_-18px_rgba(28,25,23,0.14)]">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label for="name" class="block text-[13px] font-medium text-[#3E2723] mb-2">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full h-11 rounded-xl border border-[#DCD2C6] bg-[#FFFDFB] px-4 text-sm text-[#1C1917] placeholder:text-neutral-400 focus:border-[#8A6A4F] focus:outline-none focus:ring-2 focus:ring-[#8A6A4F]/10 transition">
                        @error('name')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-[13px] font-medium text-[#3E2723] mb-2">No. WhatsApp / HP</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="08xxxxxxxxxx" class="w-full h-11 rounded-xl border border-[#DCD2C6] bg-[#FFFDFB] px-4 text-sm text-[#1C1917] placeholder:text-neutral-400 focus:border-[#8A6A4F] focus:outline-none focus:ring-2 focus:ring-[#8A6A4F]/10 transition">
                        @error('phone')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="address" class="block text-[13px] font-medium text-[#3E2723] mb-2">Alamat <span class="font-normal text-neutral-400">(opsional)</span></label>
                        <textarea id="address" name="address" rows="3" placeholder="Alamat pengiriman" class="w-full rounded-xl border border-[#DCD2C6] bg-[#FFFDFB] px-4 py-3 text-sm text-[#1C1917] placeholder:text-neutral-400 focus:border-[#8A6A4F] focus:outline-none focus:ring-2 focus:ring-[#8A6A4F]/10 transition">{{ old('address', $user->address) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="city" class="block text-[13px] font-medium text-[#3E2723] mb-2">Kota / Kabupaten</label>
                            <input id="city" type="text" name="city" value="{{ old('city', $user->city) }}" class="w-full h-11 rounded-xl border border-[#DCD2C6] bg-[#FFFDFB] px-4 text-sm text-[#1C1917] focus:border-[#8A6A4F] focus:outline-none focus:ring-2 focus:ring-[#8A6A4F]/10 transition">
                        </div>
                        <div>
                            <label for="postal_code" class="block text-[13px] font-medium text-[#3E2723] mb-2">Kode pos</label>
                            <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" class="w-full h-11 rounded-xl border border-[#DCD2C6] bg-[#FFFDFB] px-4 text-sm text-[#1C1917] focus:border-[#8A6A4F] focus:outline-none focus:ring-2 focus:ring-[#8A6A4F]/10 transition">
                        </div>
                    </div>

                    <div class="pt-1">
                        <label for="payment_channel" class="block text-[13px] font-medium text-[#3E2723] mb-2">Metode pembayaran</label>
                        <select id="payment_channel" name="payment_channel" required class="w-full h-11 rounded-xl border border-[#DCD2C6] bg-[#FFFDFB] px-4 text-sm text-[#1C1917] focus:border-[#8A6A4F] focus:outline-none focus:ring-2 focus:ring-[#8A6A4F]/10 transition">
                            <option value="">Pilih metode pembayaran</option>
                            <option value="va_bca" @selected(old('payment_channel')==='va_bca')>Virtual Account BCA</option>
                            <option value="va_bni" @selected(old('payment_channel')==='va_bni')>Virtual Account BNI</option>
                            <option value="va_bri" @selected(old('payment_channel')==='va_bri')>Virtual Account BRI</option>
                            <option value="va_mandiri" @selected(old('payment_channel')==='va_mandiri')>Mandiri Bill / VA</option>
                            <option value="qris" @selected(old('payment_channel')==='qris')>QRIS</option>
                            <option value="gopay" @selected(old('payment_channel')==='gopay')>GoPay</option>
                            <option value="dana" @selected(old('payment_channel')==='dana')>DANA</option>
                            <option value="credit_card" @selected(old('payment_channel')==='credit_card')>Kartu Kredit / Debit</option>
                        </select>
                        @error('payment_channel')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-neutral-100 flex items-center gap-4">
                    <button type="submit" class="inline-flex items-center justify-center min-w-[190px] h-11 px-6 rounded-xl bg-[#1C1917] text-white text-sm font-medium hover:bg-[#6F4E37] transition duration-200 cursor-pointer">
                        Lanjutkan Pembayaran
                    </button>
                    <p class="text-xs text-neutral-500">Data Anda aman dan tersimpan di akun.</p>
                </div>
            </form>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-[#F8F4EE] border border-[#E3D8C9] rounded-[20px] p-6 sm:p-7">
                <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-[#8A6A4F]">Ringkasan</p>
                <h2 class="mt-2 font-display text-xl font-semibold text-[#1C1917]">Keanggotaan Zahra</h2>

                <div class="mt-6 py-5 border-y border-[#DDD1C2]">
                    <p class="text-xs text-neutral-500">Biaya pendaftaran</p>
                    <p class="mt-2 font-display text-3xl font-semibold text-[#1C1917] tracking-tight">Rp 200.000</p>
                    <p class="mt-1 text-xs text-neutral-500">Pembayaran satu kali</p>
                </div>

                <dl class="mt-5 space-y-4">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-sm text-neutral-500">Masa berlaku</dt>
                        <dd class="text-sm font-medium text-[#1C1917]">1 tahun</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-sm text-neutral-500">Diskon member</dt>
                        <dd class="text-sm font-medium text-[#1C1917]">10% setiap pembelian</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-sm text-neutral-500">Kartu digital</dt>
                        <dd class="text-sm font-medium text-[#1C1917]">Aktif setelah verifikasi</dd>
                    </div>
                </dl>

                <div class="mt-6 pt-5 border-t border-[#DDD1C2]">
                    <p class="text-xs text-neutral-500 leading-relaxed">Diskon member berlaku otomatis pada transaksi yang memenuhi syarat selama masa keanggotaan aktif.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
