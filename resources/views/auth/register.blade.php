@extends('layouts.app')

@section('title', 'Daftar Akun & Member Digital — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 sm:p-8 shadow-sm">
        <div class="text-center mb-6">
            <h1 class="font-display text-2xl font-bold text-[#1C1917]">Buat Akun Pelanggan</h1>
            <p class="text-sm text-[#5C6460] mt-1">Nikmati kemudahan pemesanan online dan kartu member digital.</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">No. WhatsApp / HP</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Alamat Lengkap</label>
                <textarea id="address" name="address" rows="2" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">{{ old('address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Konfirmasi Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                </div>
            </div>

            <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-[#FAF3E8] border border-[#E8D5B7] cursor-pointer">
                <input type="checkbox" name="join_member" value="1" @checked(old('join_member')) class="mt-0.5 rounded border-[#D4D4D4] text-[#1C1917]">
                <span class="text-xs text-[#6E4921] leading-relaxed">
                    <strong class="block text-sm text-[#1C1917]">Daftar Kartu Member Digital (Opsional, Diskon 10%)</strong>
                    Centang jika Anda ingin langsung menjadi member. Anda juga dapat mendaftar nanti melalui halaman Keanggotaan.
                </span>
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm transition cursor-pointer">
                Daftar &amp; Mulai Belanja
            </button>
        </form>

        <p class="text-center text-sm text-[#5C6460] mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#1C1917] hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection

