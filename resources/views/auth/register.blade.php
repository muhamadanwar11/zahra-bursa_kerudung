@extends('layouts.app')

@section('title', 'Daftar Akun — Zahra Bursa Kerudung')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 sm:p-8 shadow-sm">
        <div class="text-center mb-6">
            <h1 class="font-display text-2xl font-bold text-[#1C1917]">Buat Akun Pelanggan</h1>
            <p class="text-sm text-[#5C6460] mt-1">Daftar untuk memudahkan pemesanan dan pantau pesanan Anda.</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">No. WhatsApp / HP</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required autocomplete="tel" class="w-full rounded-xl border {{ $errors->has('phone') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('phone')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Alamat Lengkap</label>
                <textarea id="address" name="address" rows="2" autocomplete="street-address" class="w-full rounded-xl border {{ $errors->has('address') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">{{ old('address') }}</textarea>
                @error('address')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 pr-11 text-sm focus:outline-none focus:border-[#1C1917]">
                        <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 my-auto inline-flex w-11 items-center justify-center text-[#7A6A5D] hover:text-[#1C1917] cursor-pointer" aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <svg data-eye-open class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg data-eye-closed class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Konfirmasi Sandi</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 pr-11 text-sm focus:outline-none focus:border-[#1C1917]">
                        <button type="button" id="toggle-password-confirmation" class="absolute inset-y-0 right-0 my-auto inline-flex w-11 items-center justify-center text-[#7A6A5D] hover:text-[#1C1917] cursor-pointer" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
                            <svg data-eye-open class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg data-eye-closed class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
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

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const bindToggle = (inputId, buttonId, showLabel, hideLabel) => {
            const input = document.getElementById(inputId);
            const toggle = document.getElementById(buttonId);
            if (!input || !toggle) return;
            const eyeOpen = toggle.querySelector('[data-eye-open]');
            const eyeClosed = toggle.querySelector('[data-eye-closed]');
            toggle.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                eyeOpen?.classList.toggle('hidden', show);
                eyeClosed?.classList.toggle('hidden', !show);
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggle.setAttribute('aria-label', show ? hideLabel : showLabel);
            });
        };
        bindToggle('password', 'toggle-password', 'Tampilkan kata sandi', 'Sembunyikan kata sandi');
        bindToggle('password_confirmation', 'toggle-password-confirmation', 'Tampilkan konfirmasi kata sandi', 'Sembunyikan konfirmasi kata sandi');
    });
</script>
@endsection

