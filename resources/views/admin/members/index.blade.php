@extends('layouts.admin')

@section('title', 'Keanggotaan Digital — Admin Zahra Bursa Kerudung')
@section('header', 'Pelanggan & Keanggotaan Digital (Diskon 10%)')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap gap-2.5 items-center">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, HP, atau kode member..." class="rounded-xl border border-[#D8CEC0] bg-white px-3.5 py-2 text-sm w-72">
        <select name="member_status" class="rounded-xl border border-[#D8CEC0] bg-white px-3 py-2 text-sm">
            <option value="">Semua Pelanggan</option>
            <option value="active" @selected(request('member_status') === 'active')>Member Aktif (10%)</option>
            <option value="inactive" @selected(request('member_status') === 'inactive')>Member Nonaktif</option>
            <option value="none" @selected(request('member_status') === 'none')>Belum Member</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#1B4332] text-white text-sm font-semibold cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#E6DDD0] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-[#6B7280]">
                <tr>
                    <th class="px-4 py-3 text-left">Pelanggan</th>
                    <th class="px-4 py-3 text-left">Kode Member Digital</th>
                    <th class="px-4 py-3 text-center">Diskon</th>
                    <th class="px-4 py-3 text-center">Total Pesanan</th>
                    <th class="px-4 py-3 text-center">Status Member</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @foreach($customers as $customer)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#1B4332]">{{ $customer->name }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $customer->email }} • {{ $customer->phone ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono font-bold text-xs">
                            {{ $customer->membership?->member_code ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-center font-semibold">
                            {{ $customer->membership && $customer->membership->isActive() ? (int) $customer->membership->discount_rate . '%' : '0%' }}
                        </td>
                        <td class="px-4 py-3 text-center">{{ $customer->orders_count }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($customer->membership && $customer->membership->status === 'active')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                            @elseif($customer->membership)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Nonaktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Belum Member</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.members.toggle', $customer) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer {{ $customer->membership?->status === 'active' ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-[#E8EFEA] text-[#1B4332] hover:bg-[#D5E3DA]' }}">
                                    @if(! $customer->membership)
                                        Terbitkan Member 10%
                                    @elseif($customer->membership->status === 'active')
                                        Nonaktifkan
                                    @else
                                        Aktifkan Kembali
                                    @endif
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $customers->links() }}
</div>
@endsection

