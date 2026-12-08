@extends('layouts.app')

@section('title', 'Keanggotaan Digital (Diskon 10%) — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div>
        <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold">Kartu Member Elektronik</p>
        <h1 class="font-display text-3xl font-bold text-[#1C1917]">Keanggotaan Digital Zahra Bursa Kerudung</h1>
        <p class="text-sm text-[#5C6460] mt-1">Gunakan kartu member digital Anda tanpa khawatir tertinggal kartu fisik untuk mendapatkan potongan harga 10%.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Digital Member Card --}}
        <div class="lg:col-span-6 space-y-5">
            @if($user->hasActiveMembership())
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1C1917] via-[#245540] to-[#143023] text-white p-7 shadow-2xl border border-[#D4A373]/40">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.22em] text-[#D4B89B] font-bold">Zahra Bursa Kerudung</p>
                            <h2 class="font-display text-2xl font-bold mt-1">DIGITAL MEMBER CARD</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#D4B89B] text-[#1C1917] text-xs font-extrabold">
                            DISKON {{ (int) $user->membership->discount_rate }}% AKTIF
                        </span>
                    </div>

                    <div class="my-8 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs text-[#B7E4C7]">Kode Anggota Digital</p>
                            <p class="font-mono text-2xl sm:text-3xl font-bold tracking-wider text-[#F3DFC1] mt-1">
                                {{ $user->membership->member_code }}
                            </p>
                        </div>
                        {{-- Mini QR Visual --}}
                        <div class="bg-white p-2 rounded-xl shrink-0">
                            <svg class="w-16 h-16" viewBox="0 0 60 60" fill="#1C1917">
                                <rect x="4" y="4" width="16" height="16"/><rect x="7" y="7" width="10" height="10" fill="#fff"/><rect x="10" y="10" width="4" height="4"/>
                                <rect x="40" y="4" width="16" height="16"/><rect x="43" y="7" width="10" height="10" fill="#fff"/><rect x="46" y="10" width="4" height="4"/>
                                <rect x="4" y="40" width="16" height="16"/><rect x="7" y="43" width="10" height="10" fill="#fff"/><rect x="10" y="46" width="4" height="4"/>
                                <rect x="26" y="8" width="8" height="8"/><rect x="26" y="24" width="10" height="10"/>
                                <rect x="8" y="26" width="10" height="6"/><rect x="40" y="26" width="12" height="8"/>
                                <rect x="38" y="40" width="16" height="16"/>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-end justify-between text-xs border-t border-white/15 pt-4">
                        <div>
                            <p class="text-[#B7E4C7]">Nama Pemegang Kartu</p>
                            <p class="text-base font-bold text-white">{{ $user->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[#B7E4C7]">Bergabung Sejak</p>
                            <p class="font-semibold">{{ $user->membership->joined_at?->format('d M Y') ?? now()->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
                        <p class="text-xs text-[#6B7280]">Total Penghematan Diskon</p>
                        <p class="text-xl font-bold text-[#1C1917] mt-1">Rp {{ number_format($totalDiscountSaved, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
                        <p class="text-xs text-[#6B7280]">Transaksi Pakai Member</p>
                        <p class="text-xl font-bold text-[#1C1917] mt-1">{{ $memberOrdersCount }} Pesanan</p>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-3xl border border-[#E5E5E5] p-8 space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#FAF3E8] text-[#8C5B28] text-xs font-bold">
                        Belum Terdaftar Member Digital
                    </span>
                    <h2 class="font-display text-2xl font-bold text-[#1C1917]">Aktifkan Member Digital Anda Sekarang</h2>
                    <p class="text-sm text-[#5C6460] leading-relaxed">
                        Dengan keanggotaan digital Zahra Bursa Kerudung, Anda langsung memperoleh <strong>potongan harga 10% otomatis</strong> setiap kali berbelanja di website maupun saat berbelanja langsung di Ruko IBC Garut cukup dengan menunjukkan kode member di HP Anda.
                    </p>
                    <form method="POST" action="{{ route('member.activate') }}">
                        @csrf
                        <button type="submit" class="px-6 py-3.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm shadow-md transition cursor-pointer">
                            Aktifkan Kartu Member Digital Gratis
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Profile & Default Address Form --}}
        <div class="lg:col-span-6 bg-white rounded-3xl border border-[#E5E5E5] p-6 sm:p-8 space-y-5">
            <h2 class="font-display text-xl font-bold text-[#1C1917]">Profil &amp; Alamat Pelanggan</h2>
            <form method="POST" action="{{ route('member.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">No. WhatsApp / HP</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Alamat Pengiriman Utama</label>
                    <textarea id="address" name="address" rows="2" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kota / Kabupaten</label>
                        <input id="city" type="text" name="city" value="{{ old('city', $user->city) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="postal_code" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kode Pos</label>
                        <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <button type="submit" class="px-5 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm transition cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

