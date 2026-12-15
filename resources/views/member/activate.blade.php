@extends('layouts.app')

@section('title', 'Aktivasi Kartu Member - Zahra Bursa Kerudung')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <nav class="flex items-center gap-2 text-xs text-neutral-500 mb-8" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#1C1917] transition">Beranda</a>
        <span class="text-neutral-300">/</span>
        <a href="{{ route('member.index') }}" class="hover:text-[#1C1917] transition">Keanggotaan</a>
        <span class="text-neutral-300">/</span>
        <span class="text-[#1C1917]">Aktivasi</span>
    </nav>

    <a href="{{ route('member.index') }}" class="inline-flex items-center gap-2 text-sm text-neutral-500 hover:text-[#1C1917] transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        <span>Kembali ke Keanggotaan</span>
    </a>

    <div class="mt-6 max-w-2xl">
        <p class="text-[11px] font-semibold tracking-[0.22em] uppercase text-[#8A6A4F]">Aktivasi</p>
        <h1 class="mt-3 font-display text-3xl sm:text-4xl font-semibold text-[#1C1917] tracking-tight">Aktivasi Kartu Member</h1>
        <div class="mt-4 h-px w-16 bg-[#C9A97A]"></div>
        <p class="mt-5 text-sm sm:text-[15px] text-neutral-600 leading-relaxed">Masukkan ID yang tertera pada kartu member fisik Anda untuk mengaktifkan kartu digital.</p>
    </div>

    <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <div class="lg:col-span-6">
            <form method="POST" action="{{ route('member.verify') }}" class="bg-white border border-neutral-200/90 rounded-[20px] p-6 sm:p-8 shadow-[0_6px_24px_-18px_rgba(28,25,23,0.14)]">
                @csrf
                <div>
                    <label for="member_code" class="block text-[13px] font-medium text-[#3E2723] mb-2">ID Member</label>
                    <input id="member_code" type="text" name="member_code" value="{{ old('member_code') }}" required placeholder="Contoh: ZBK-2026-0001" class="w-full h-12 rounded-xl border {{ $errors->has('member_code') ? 'border-red-300 bg-red-50/20' : 'border-[#DCD2C6] bg-[#FFFDFB]' }} px-4 text-sm font-mono tracking-[0.06em] text-[#1C1917] placeholder:text-neutral-400 uppercase focus:border-[#8A6A4F] focus:outline-none focus:ring-2 focus:ring-[#8A6A4F]/10 transition">
                    @error('member_code')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-3 text-xs text-neutral-500">ID member dapat dilihat pada kartu fisik yang Anda terima.</p>
                </div>

                <div class="mt-7 pt-6 border-t border-neutral-100">
                    <button type="submit" class="inline-flex items-center justify-center min-w-[180px] h-11 px-6 rounded-xl bg-[#1C1917] text-white text-sm font-medium hover:bg-[#6F4E37] transition duration-200 cursor-pointer">
                        Verifikasi Member
                    </button>
                </div>
            </form>

            <p class="mt-4 text-xs text-neutral-500">Aktivasi ini tidak dikenakan biaya pendaftaran.</p>
        </div>

        <div class="lg:col-span-6">
            <div class="bg-[#F8F4EE] border border-[#E3D8C9] rounded-[20px] p-6 sm:p-8">
                <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-[#8A6A4F]">Contoh Kartu</p>
                <p class="mt-2 text-sm text-neutral-600">Pastikan ID yang dimasukkan sama dengan kode pada kartu Anda.</p>

                <div class="mt-6 relative overflow-hidden rounded-2xl border border-[#DDD1C2] bg-[#FBF8F4] p-6 shadow-[0_8px_24px_-18px_rgba(62,39,35,0.25)]">
                    <div class="absolute -top-8 -right-8 w-24 h-24 rounded-full border border-[#E8DDD0]"></div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[9px] font-semibold tracking-[0.24em] uppercase text-[#8A6A4F]">Zahra Bursa Kerudung</p>
                            <p class="mt-1 text-[10px] tracking-[0.16em] uppercase text-neutral-400">Member Card</p>
                        </div>
                        <p class="font-display text-xl font-semibold text-[#6F4E37]">10%</p>
                    </div>
                    <div class="mt-10">
                        <p class="text-[10px] tracking-[0.14em] uppercase text-neutral-400">ID Member</p>
                        <p class="mt-2 font-mono text-base font-semibold tracking-[0.08em] text-[#1C1917]">ZBK-2026-0001</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#E6DDD1]">
                        <p class="text-[10px] tracking-[0.14em] uppercase text-neutral-400">Nama Pemilik</p>
                        <p class="mt-1.5 text-sm text-[#1C1917]">Nama Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
