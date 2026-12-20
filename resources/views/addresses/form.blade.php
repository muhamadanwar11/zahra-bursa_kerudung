@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Alamat' : 'Tambah Alamat Baru') . ' - Zahra Bursa Kerudung')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
        <a href="{{ $backUrl }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#6F4E37] hover:text-[#1C1917]">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
            Kembali
        </a>
        <p class="text-xs uppercase tracking-widest text-[#6F4E37] font-bold mt-4">{{ $isEdit ? 'Buku Alamat' : 'Buku Alamat' }}</p>
        <h1 class="font-display text-3xl font-bold text-[#1C1917] mt-1">{{ $isEdit ? 'Ubah Alamat' : 'Tambah Alamat Baru' }}</h1>
        <p class="text-sm text-[#5C6460] mt-2">Lengkapi data alamat pengiriman agar pesanan dapat dikirim dengan tepat.</p>
    </div>

    <div class="bg-white rounded-3xl border border-[#E5E5E5] p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ $formAction }}" class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif
            <input type="hidden" name="redirect_to" value="{{ old('redirect_to', $redirectTo) }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Penerima <span class="text-red-500">*</span></label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name', $address->recipient_name ?? auth()->user()->name) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('recipient_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $address->phone ?? auth()->user()->phone) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]" placeholder="08xxxxxxxxxx">
                    @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Label Alamat <span class="text-red-500">*</span></label>
                    <select name="label" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-[#1C1917]">
                        @foreach(['Rumah','Kantor','Kos'] as $label)
                            <option value="{{ $label }}" @selected(old('label', $address->label ?? 'Rumah') === $label)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('label')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Provinsi <span class="text-red-500">*</span></label>
                    <input type="text" name="province" value="{{ old('province', $address->province ?? 'Jawa Barat') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('province')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kabupaten/Kota <span class="text-red-500">*</span></label>
                    <input type="text" name="city" value="{{ old('city', $address->city ?? (auth()->user()->city ?? 'Kabupaten Garut')) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('city')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kecamatan <span class="text-red-500">*</span></label>
                    <input type="text" name="district" value="{{ old('district', $address->district ?? '') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('district')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kelurahan/Desa <span class="text-red-500">*</span></label>
                    <input type="text" name="village" value="{{ old('village', $address->village ?? '') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('village')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kode Pos <span class="text-red-500">*</span></label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code ?? auth()->user()->postal_code) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('postal_code')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Jalan <span class="text-red-500">*</span></label>
                <input type="text" name="street_name" value="{{ old('street_name', $address->street_name ?? '') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]" placeholder="Contoh: Jl. Cimanuk">
                @error('street_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nomor Rumah <span class="text-red-500">*</span></label>
                    <input type="text" name="house_number" value="{{ old('house_number', $address->house_number ?? '') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('house_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">RT/RW <span class="text-red-500">*</span></label>
                    <input type="text" name="rt_rw" value="{{ old('rt_rw', $address->rt_rw ?? '') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]" placeholder="Contoh: 02/05">
                    @error('rt_rw')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Blok / Detail Lain <span class="text-red-500">*</span></label>
                    <input type="text" name="block_detail" value="{{ old('block_detail', $address->block_detail ?? '') }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]">
                    @error('block_detail')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Catatan untuk Kurir (Opsional)</label>
                <textarea name="courier_note" rows="3" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1C1917]" placeholder="Patokan, warna rumah, waktu terbaik menerima paket, dll">{{ old('courier_note', $address->courier_note ?? '') }}</textarea>
                @error('courier_note')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-[#404040]">
                <input type="checkbox" name="is_default" value="1" class="rounded border-[#D4D4D4] text-[#1C1917] focus:ring-[#6F4E37]" @checked(old('is_default', $address->is_default ?? $defaultShouldBeChecked ?? false))>
                Jadikan Alamat Utama
            </label>

            <div class="pt-4 border-t border-[#EFE7DC] flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <a href="{{ $backUrl }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-[#D4D4D4] text-sm font-semibold text-[#5C6460] hover:bg-[#FAF8F5] transition">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold shadow-md transition">Simpan Alamat</button>
            </div>
        </form>
    </div>
</div>
@endsection
