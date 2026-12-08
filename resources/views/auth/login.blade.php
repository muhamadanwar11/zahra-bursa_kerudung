@extends('layouts.app')

@section('title', 'Masuk Akun — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 sm:p-8 shadow-sm">
        <div class="text-center mb-6">
            <h1 class="font-display text-2xl font-bold text-[#1C1917]">Masuk ke Akun Anda</h1>
            <p class="text-sm text-[#5C6460] mt-1">Belanja lebih cepat &amp; gunakan diskon Member Digital 10%.</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
            </div>

            <label class="flex items-center gap-2 text-sm text-[#4B5563]">
                <input type="checkbox" name="remember" class="rounded border-[#D4D4D4] text-[#1C1917]">
                <span>Ingat saya</span>
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm transition cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-[#5C6460] mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#1C1917] hover:underline">Daftar Sekarang</a>
        </p>

        {{-- Demo Credentials Box --}}
        <div class="mt-6 pt-5 border-t border-[#E5E5E5] text-xs text-[#5C6460] space-y-1.5">
            <p class="font-bold text-[#1C1917]">Akun Demo Pengujian:</p>
            <p>Admin/Owner: <code>admin@zahrabursakerudung.id</code> / <code>password</code></p>
            <p>Member (Diskon 10%): <code>member@zahrabursakerudung.id</code> / <code>password</code></p>
            <p>Pelanggan Biasa: <code>pelanggan@zahrabursakerudung.id</code> / <code>password</code></p>
        </div>
    </div>
</div>
@endsection

