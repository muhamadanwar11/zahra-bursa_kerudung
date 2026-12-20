@extends('layouts.admin')

@section('title', 'Detail Member — Admin Zahra Bursa Kerudung')
@section('header', 'Detail Keanggotaan')

@section('content')
@php
    $isActive = $membership->isActive();
    $expired = $membership->expires_at && $membership->expires_at->isPast();
@endphp
<div class="max-w-5xl space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.members.index') }}" class="inline-flex items-center gap-2 text-sm text-[#6B7280] hover:text-[#1C1917]">
            <span aria-hidden="true">&larr;</span> Kembali ke daftar member
        </a>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.members.toggle', $membership) }}" onsubmit="return confirm('{{ $membership->status === 'active' ? 'Nonaktifkan membership ini?' : 'Aktifkan membership ini? Pastikan pembayaran sudah lunas.' }}')">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $membership->status === 'active' ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                    {{ $membership->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-1 space-y-5">
            <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#8A6A4F]">Kartu Member</p>
                <p class="font-mono text-xl font-bold text-[#1C1917] mt-3 break-all">{{ $membership->member_code }}</p>
                <p class="text-sm font-semibold text-[#3E2723] mt-2">{{ $membership->displayName() }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $isActive ? 'bg-emerald-100 text-emerald-800' : ($membership->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-700') }}">{{ $isActive ? 'Aktif' : ucfirst($membership->status) }}</span>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $membership->registration_source === 'offline' ? 'bg-[#F4EDE4] text-[#6F4E37]' : 'bg-sky-50 text-sky-700' }}">{{ $membership->registrationSourceLabel() }}</span>
                </div>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-[#6B7280]">Diskon</dt><dd class="font-semibold text-[#1C1917]">{{ (int) $membership->discount_rate }}%</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#6B7280]">Bergabung</dt><dd class="font-medium text-[#1C1917]">{{ $membership->joined_at?->format('d M Y') ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#6B7280]">Berakhir</dt><dd class="font-medium {{ $expired ? 'text-red-600' : 'text-[#1C1917]' }}">{{ $membership->expires_at?->format('d M Y') ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#6B7280]">Pembayaran</dt><dd class="font-medium text-[#1C1917]">{{ $membership->paymentStatusLabel() }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#6B7280]">Nominal</dt><dd class="font-medium text-[#1C1917]">{{ $membership->payment_amount ? 'Rp '.number_format($membership->payment_amount,0,',','.') : '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#6B7280]">Metode</dt><dd class="font-medium text-[#1C1917]">{{ $membership->payment_method ? str_replace('_',' ', ucfirst($membership->payment_method)) : '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-[#6B7280]">Diproses oleh</dt><dd class="font-medium text-[#1C1917] text-right">{{ $membership->processor?->name ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
                <h3 class="font-semibold text-[#1C1917]">Hubungkan ke Akun Website</h3>
                <p class="text-xs text-[#6B7280] mt-1">Gunakan jika pelanggan offline nanti membuat akun online. ID member tetap sama.</p>
                <div class="mt-4 text-sm space-y-2">
                    <p><span class="text-[#6B7280]">Akun saat ini:</span>
                        @if($membership->user)
                            <span class="font-semibold text-[#1C1917]">{{ $membership->user->name }}</span>
                            <span class="text-[#6B7280]">({{ $membership->user->email }})</span>
                        @else
                            <span class="text-[#6B7280]">Belum terhubung</span>
                        @endif
                    </p>
                </div>
                <form method="POST" action="{{ route('admin.members.link-user', $membership) }}" class="mt-4 space-y-3" onsubmit="return confirm('Hubungkan membership ini ke akun yang dipilih?')">
                    @csrf
                    <select name="user_id" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                        <option value="">Pilih akun pelanggan...</option>
                        @foreach($linkableUsers as $u)
                            <option value="{{ $u->id }}" @selected(old('user_id', $membership->user_id) == $u->id)>{{ $u->name }} — {{ $u->email }}</option>
                        @endforeach
                    </select>
                    @error('user_id')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                    <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-[#F4EDE4] text-[#1C1917] text-sm font-semibold hover:bg-[#E7DDD2] cursor-pointer">Simpan Tautan Akun</button>
                </form>
                @if($membership->user_id)
                    <form method="POST" action="{{ route('admin.members.unlink-user', $membership) }}" class="mt-2" onsubmit="return confirm('Lepas tautan akun dari membership ini? Data member tetap aman.')">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 rounded-xl border border-red-200 text-red-700 text-xs font-semibold hover:bg-red-50 cursor-pointer">Lepas Tautan Akun</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('admin.members.update', $membership) }}" class="bg-white rounded-2xl border border-[#E5E5E5] p-5 sm:p-6 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <h2 class="font-display text-lg font-bold text-[#1C1917]">Edit Data Member</h2>
                    <p class="text-xs text-[#6B7280] mt-1">Perbarui data, perpanjang masa berlaku, atau konfirmasi pembayaran offline.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Lengkap</label>
                        <input type="text" name="member_name" value="{{ old('member_name', $membership->member_name ?: $membership->user?->name) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nomor HP</label>
                        <input type="text" name="member_phone" value="{{ old('member_phone', $membership->member_phone ?: $membership->user?->phone) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Email</label>
                        <input type="email" name="member_email" value="{{ old('member_email', $membership->member_email ?: $membership->user?->email) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Alamat</label>
                        <textarea name="member_address" rows="2" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6F4E37]">{{ old('member_address', $membership->member_address ?: $membership->user?->address) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">ID Member</label>
                        <input type="text" name="member_code" value="{{ old('member_code', $membership->member_code) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:border-[#6F4E37]">
                        @error('member_code')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Sumber Pendaftaran</label>
                        <select name="registration_source" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm">
                            <option value="offline" @selected(old('registration_source', $membership->registration_source) === 'offline')>Offline / Toko</option>
                            <option value="online" @selected(old('registration_source', $membership->registration_source) === 'online')>Online</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Tanggal Bergabung</label>
                        <input type="date" name="joined_at" value="{{ old('joined_at', optional($membership->joined_at)->toDateString()) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Tanggal Berakhir</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at', optional($membership->expires_at)->toDateString()) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Status Membership</label>
                        <select name="status" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm">
                            <option value="active" @selected(old('status', $membership->status) === 'active')>Aktif</option>
                            <option value="pending" @selected(old('status', $membership->status) === 'pending')>Pending</option>
                            <option value="inactive" @selected(old('status', $membership->status) === 'inactive')>Nonaktif</option>
                        </select>
                        @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Status Pembayaran</label>
                        <select name="payment_status" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm">
                            <option value="paid" @selected(old('payment_status', $membership->payment_status) === 'paid')>Lunas</option>
                            <option value="pending" @selected(old('payment_status', $membership->payment_status) === 'pending')>Menunggu</option>
                            <option value="failed" @selected(old('payment_status', $membership->payment_status) === 'failed')>Gagal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nominal Pembayaran (Rp)</label>
                        <input type="number" name="payment_amount" value="{{ old('payment_amount', $membership->payment_amount ?? 200000) }}" min="0" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2.5 text-sm">
                            @php $pm = old('payment_method', $membership->payment_method); @endphp
                            <option value="">Pilih metode</option>
                            <option value="tunai" @selected($pm==='tunai')>Tunai</option>
                            <option value="transfer_bank" @selected($pm==='transfer_bank')>Transfer Bank</option>
                            <option value="qris" @selected($pm==='qris')>QRIS</option>
                            <option value="lainnya" @selected($pm==='lainnya')>Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Tanggal Pembayaran</label>
                        <input type="date" name="payment_date" value="{{ old('payment_date', optional($membership->payment_date)->toDateString()) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Catatan</label>
                        <textarea name="notes" rows="3" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">{{ old('notes', $membership->notes) }}</textarea>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-[#F1EAE0]">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold cursor-pointer">Simpan Perubahan</button>
                    <p class="text-xs text-[#6B7280]">Untuk perpanjang: ubah tanggal berakhir & pastikan pembayaran lunas.</p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
