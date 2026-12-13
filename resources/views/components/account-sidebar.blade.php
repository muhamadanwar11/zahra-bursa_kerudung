@props(['user'])

@php
    $isActiveMember = $user->hasActiveMembership();
    $menu = [
        [
            'label' => 'Profil Saya',
            'description' => 'Data akun & alamat',
            'route' => 'member.profile',
            'active' => request()->routeIs('member.profile'),
            'icon' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
        ],
        [
            'label' => 'Pesanan Saya',
            'description' => 'Riwayat & status pesanan',
            'route' => 'orders.index',
            'active' => request()->routeIs('orders.*'),
            'icon' => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
        ],
        [
            'label' => 'Keanggotaan',
            'description' => 'Kartu member digital',
            'route' => 'member.index',
            'active' => request()->routeIs('member.index'),
            'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
        ],
        [
            'label' => 'Keranjang',
            'description' => 'Lanjutkan belanja',
            'route' => 'cart.index',
            'active' => request()->routeIs('cart.*'),
            'icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z',
        ],
    ];
@endphp

<aside class="space-y-4">
    <div class="bg-white rounded-2xl border border-neutral-200/90 p-5">
        <div class="flex items-center gap-3.5">
            <div class="relative shrink-0">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}" class="w-14 h-14 rounded-full object-cover ring-2 ring-white shadow-sm bg-[#F4EDE4]">
                @else
                    <div class="w-14 h-14 rounded-full bg-[#1C1917] text-white flex items-center justify-center text-lg font-bold">
                        {{ $user->initials }}
                    </div>
                @endif
                @if($isActiveMember)
                    <span class="absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full bg-emerald-500 border-2 border-white" title="Member aktif"></span>
                @endif
            </div>
            <div class="min-w-0">
                <p class="font-semibold text-[#1C1917] truncate">{{ $user->name }}</p>
                <p class="text-xs text-neutral-500 truncate mt-0.5">{{ $user->email }}</p>
                @if($isActiveMember)
                    <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Member Aktif
                    </span>
                @else
                    <span class="inline-flex items-center mt-1.5 px-2 py-0.5 rounded-full bg-neutral-100 text-neutral-500 text-[10px] font-bold">
                        Pelanggan
                    </span>
                @endif
            </div>
        </div>
    </div>

    <nav class="bg-white rounded-2xl border border-neutral-200/90 p-2">
        @foreach($menu as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $item['active'] ? 'bg-[#F4EDE4] text-[#3E2723]' : 'text-neutral-600 hover:bg-[#FAF7F3] hover:text-[#1C1917]' }}">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 {{ $item['active'] ? 'bg-white text-[#6F4E37]' : 'bg-[#F7F7F7] text-neutral-500' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold leading-tight">{{ $item['label'] }}</span>
                    <span class="block text-[11px] text-neutral-400 leading-tight mt-0.5">{{ $item['description'] }}</span>
                </span>
            </a>
        @endforeach

        <div class="my-1 border-t border-neutral-100"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-600 hover:bg-red-50 transition cursor-pointer">
                <span class="w-9 h-9 rounded-lg bg-red-50 text-red-500 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                </span>
                <span class="text-sm font-semibold">Keluar</span>
            </button>
        </form>
    </nav>
</aside>
