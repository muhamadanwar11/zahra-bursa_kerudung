@extends('layouts.admin')

@section('title', 'Tambah Anggota Member — Admin Zahra Bursa Kerudung')
@section('header', 'Tambah Anggota Member (Offline/Online)')

@section('content')
<div class="max-w-4xl space-y-5">
    <a href="{{ route('admin.members.index') }}" class="inline-flex items-center gap-2 text-sm text-[#6B7280] hover:text-[#1C1917]">
        <span aria-hidden="true">&larr;</span> Kembali ke daftar member
    </a>

    <form method="POST" action="{{ route('admin.members.store') }}" class="bg-white rounded-2xl border border-[#E5E5E5] p-5 sm:p-6 space-y-6">
        @csrf

        <div>
            <h2 class="font-display text-lg font-bold text-[#1C1917]">Data Anggota</h2>
            <p class="text-xs text-[#6B7280] mt-1">Gunakan form ini untuk mendaftarkan pelanggan yang datang langsung ke toko (offline) atau input manual.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="member_name" value="{{ old('member_name') }}" required class="w-full rounded-xl border {{ $errors->has('member_name') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                @error('member_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nomor HP <span class="text-red-500">*</span></label>
                <input type="text" name="member_phone" value="{{ old('member_phone') }}" required placeholder="08xxxxxxxxxx" class="w-full rounded-xl border {{ $errors->has('member_phone') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                @error('member_phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Email (opsional)</label>
                <input type="email" name="member_email" value="{{ old('member_email') }}" class="w-full rounded-xl border {{ $errors->has('member_email') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                @error('member_email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Alamat</label>
                <textarea name="member_address" rows="2" class="w-full rounded-xl border {{ $errors->has('member_address') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">{{ old('member_address') }}</textarea>
            </div>
        </div>

        <div class="border-t border-[#F1EAE0] pt-5">
            <h3 class="font-semibold text-[#1C1917]">Data Membership</h3>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">ID Member (opsional)</label>
                    <input type="text" name="member_code" value="{{ old('member_code') }}" placeholder="Kosongkan untuk otomatis (ZBK-...)" class="w-full rounded-xl border {{ $errors->has('member_code') ? 'border-red-400' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:border-[#6F4E37]">
                    <p class="mt-1 text-[11px] text-[#6B7280]">Isi manual jika pelanggan punya nomor member lama.</p>
                    @error('member_code')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Sumber Pendaftaran <span class="text-red-500">*</span></label>
                    <select name="registration_source" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                        <option value="offline" @selected(old('registration_source','offline') === 'offline')>Offline / Daftar di Toko</option>
                        <option value="online" @selected(old('registration_source') === 'online')>Online</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Tanggal Pendaftaran <span class="text-red-500">*</span></label>
                    <input type="date" name="joined_at" value="{{ old('joined_at', now()->toDateString()) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                    @error('joined_at')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Tanggal Berakhir (opsional)</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                    <p class="mt-1 text-[11px] text-[#6B7280]">Kosongkan untuk otomatis 1 tahun dari tanggal pendaftaran.</p>
                    @error('expires_at')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="border-t border-[#F1EAE0] pt-5">
            <h3 class="font-semibold text-[#1C1917]">Pembayaran Pendaftaran (Rp 200.000)</h3>
            <p class="text-xs text-[#6B7280] mt-1">Membership hanya aktif jika pembayaran dikonfirmasi lunas.</p>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Status Pembayaran <span class="text-red-500">*</span></label>
                    <select name="payment_status" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                        <option value="paid" @selected(old('payment_status','paid') === 'paid')>Lunas (konfirmasi & aktifkan)</option>
                        <option value="pending" @selected(old('payment_status') === 'pending')>Menunggu Pembayaran</option>
                        <option value="failed" @selected(old('payment_status') === 'failed')>Gagal / Dibatalkan</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nominal (Rp)</label>
                    <input type="number" name="payment_amount" value="{{ old('payment_amount', 200000) }}" min="0" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Metode Pembayaran</label>
                    <select name="payment_method" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                        <option value="">Pilih metode</option>
                        <option value="tunai" @selected(old('payment_method')==='tunai')>Tunai</option>
                        <option value="transfer_bank" @selected(old('payment_method')==='transfer_bank')>Transfer Bank</option>
                        <option value="qris" @selected(old('payment_method')==='qris')>QRIS</option>
                        <option value="lainnya" @selected(old('payment_method')==='lainnya')>Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                </div>
            </div>
        </div>

        <div class="border-t border-[#F1EAE0] pt-5">
            <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Catatan (opsional)</label>
            <textarea name="notes" rows="2" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]" placeholder="Contoh: daftar langsung di toko, kartu fisik sudah diserahkan.">{{ old('notes') }}</textarea>
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition cursor-pointer">Simpan Anggota Member</button>
            <a href="{{ route('admin.members.index') }}" class="px-5 py-3 rounded-xl border border-[#D4D4D4] text-sm font-semibold text-[#404040] hover:bg-neutral-50">Batal</a>
        </div>
    </form>
</div>
@endsection
