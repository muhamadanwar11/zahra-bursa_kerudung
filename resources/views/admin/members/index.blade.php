@extends('layouts.admin')

@section('title', 'Keanggotaan — Admin Zahra Bursa Kerudung')
@section('header', 'Pelanggan & Keanggotaan')

@section('content')
<div class="space-y-5">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Total Member</p>
            <p class="mt-1 text-2xl font-bold text-[#1C1917]">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Aktif</p>
            <p class="mt-1 text-2xl font-bold text-emerald-700">{{ $stats['active'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Daftar Offline</p>
            <p class="mt-1 text-2xl font-bold text-[#6F4E37]">{{ $stats['offline'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Menunggu Bayar</p>
            <p class="mt-1 text-2xl font-bold text-amber-700">{{ $stats['pending_payment'] }}</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap gap-2.5 items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, HP, ID member..." class="rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2 text-sm w-72 focus:outline-none focus:border-[#6F4E37]">
            <select name="status" class="rounded-xl border border-[#D4D4D4] bg-white px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <select name="source" class="rounded-xl border border-[#D4D4D4] bg-white px-3 py-2 text-sm">
                <option value="">Semua Sumber</option>
                <option value="online" @selected(request('source') === 'online')>Online</option>
                <option value="offline" @selected(request('source') === 'offline')>Offline / Toko</option>
            </select>
            <select name="payment_status" class="rounded-xl border border-[#D4D4D4] bg-white px-3 py-2 text-sm">
                <option value="">Semua Pembayaran</option>
                <option value="paid" @selected(request('payment_status') === 'paid')>Lunas</option>
                <option value="pending" @selected(request('payment_status') === 'pending')>Menunggu</option>
                <option value="failed" @selected(request('payment_status') === 'failed')>Gagal</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1C1917] text-white text-sm font-semibold cursor-pointer">Filter</button>
            @if(request()->hasAny(['q','status','source','payment_status']))
                <a href="{{ route('admin.members.index') }}" class="px-3 py-2 text-sm text-[#6B7280] hover:text-[#1C1917]">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.members.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Anggota Member
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E5E5E5] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6B7280]">
                <tr>
                    <th class="px-4 py-3 text-left">ID Member</th>
                    <th class="px-4 py-3 text-left">Anggota</th>
                    <th class="px-4 py-3 text-left">Kontak</th>
                    <th class="px-4 py-3 text-center">Sumber</th>
                    <th class="px-4 py-3 text-center">Masa Berlaku</th>
                    <th class="px-4 py-3 text-center">Pembayaran</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @forelse($memberships as $m)
                    @php
                        $active = $m->isActive();
                        $expired = $m->expires_at && $m->expires_at->isPast();
                    @endphp
                    <tr class="hover:bg-[#FAF8F5]/50">
                        <td class="px-4 py-3">
                            <p class="font-mono text-xs font-bold text-[#1C1917]">{{ $m->member_code }}</p>
                            <p class="text-[11px] text-[#6B7280] mt-0.5">Diskon {{ (int) $m->discount_rate }}%</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#1C1917]">{{ $m->displayName() }}</p>
                            <p class="text-[11px] text-[#6B7280] mt-0.5">{{ $m->user ? 'Terhubung ke akun' : 'Belum terhubung akun' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#4B5563]">
                            <p>{{ $m->displayPhone() ?: '-' }}</p>
                            <p class="text-[#6B7280]">{{ $m->displayEmail() ?: '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $m->registration_source === 'offline' ? 'bg-[#F4EDE4] text-[#6F4E37]' : 'bg-sky-50 text-sky-700' }}">
                                {{ $m->registrationSourceLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center text-xs text-[#4B5563]">
                            <p>{{ $m->joined_at?->format('d M Y') ?? '-' }}</p>
                            <p class="{{ $expired ? 'text-red-600 font-medium' : 'text-[#6B7280]' }}">s/d {{ $m->expires_at?->format('d M Y') ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $m->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($m->payment_status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                {{ $m->paymentStatusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $active ? 'bg-emerald-100 text-emerald-800' : ($m->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-600') }}">
                                {{ $active ? 'Aktif' : ($m->status === 'pending' ? 'Pending' : 'Nonaktif') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.members.show', $m) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-[#F4EDE4] text-[#1C1917] text-xs font-bold hover:bg-[#E7DDD2]">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-sm text-[#6B7280]">Belum ada data membership.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $memberships->links() }}
</div>
@endsection
