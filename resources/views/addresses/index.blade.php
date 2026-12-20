@extends('layouts.app')

@section('title', 'Buku Alamat - Zahra Bursa Kerudung')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-start justify-between gap-4 mb-8">
        <div>
            <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold">Akun Saya</p>
            <h1 class="font-display text-3xl font-bold text-[#1C1917]">Buku Alamat</h1>
            <p class="text-sm text-[#5C6460] mt-2">Kelola alamat pengiriman untuk mempercepat checkout.</p>
        </div>
        <a href="{{ route('addresses.create') }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold shadow-sm transition">
            + Tambah Alamat Baru
        </a>
    </div>

    @if($addresses->isEmpty())
        <div class="bg-white rounded-3xl border border-dashed border-[#D4C4B2] p-10 text-center">
            <div class="mx-auto w-14 h-14 rounded-full bg-[#FAF3E8] text-[#6F4E37] flex items-center justify-center mb-4">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
            </div>
            <h2 class="font-display text-xl font-bold text-[#1C1917]">Belum ada alamat tersimpan</h2>
            <p class="text-sm text-[#5C6460] mt-2 max-w-md mx-auto">Tambahkan alamat utama Anda agar proses checkout lebih cepat dan aman.</p>
            <a href="{{ route('addresses.create') }}" class="mt-5 inline-flex items-center px-5 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition">Tambah Alamat Baru</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($addresses as $address)
                <div class="bg-white rounded-3xl border {{ $address->is_default ? 'border-[#C9A96A] shadow-sm' : 'border-[#E5E5E5]' }} p-5 sm:p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="text-sm font-bold text-[#1C1917]">{{ $address->recipient_name }}</p>
                                <span class="text-sm text-[#5C6460]">{{ $address->phone }}</span>
                                @if($address->is_default)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#1C1917] text-white text-[10px] font-bold uppercase tracking-wide">Alamat Utama</span>
                                @endif
                                <span class="px-2.5 py-0.5 rounded-full bg-[#F4EDE4] text-[#6F4E37] text-[10px] font-bold uppercase">{{ $address->label }}</span>
                            </div>
                            <p class="text-sm text-[#404040] mt-2 leading-relaxed">{{ $address->full_address }}</p>
                            @if($address->courier_note)
                                <p class="text-xs text-[#7A6A5D] mt-2">Catatan kurir: {{ $address->courier_note }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-[#F1EAE0] flex flex-wrap items-center gap-2">
                        <a href="{{ route('addresses.edit', $address) }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-[#D4D4D4] text-xs font-semibold text-[#1C1917] hover:bg-[#FAF8F5] transition">Ubah</a>
                        @if(! $address->is_default)
                            <form method="POST" action="{{ route('addresses.make-default', $address) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl border border-[#D4D4D4] text-xs font-semibold text-[#6F4E37] hover:bg-[#FAF8F5] transition">Jadikan Utama</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl border border-[#F0D6D6] text-xs font-semibold text-[#B42318] hover:bg-[#FFF7F7] transition">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
