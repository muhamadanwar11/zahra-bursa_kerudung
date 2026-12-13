@extends('layouts.app')

@section('title', 'Profil Saya — Zahra Bursa Kerudung')

@section('content')
@php
    $isMember = $user->hasActiveMembership();
    $showEditForm = $errors->any();
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-neutral-500 mb-5" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#1C1917] transition">Beranda</a>
        <span aria-hidden="true">/</span>
        <span class="font-semibold text-[#1C1917]">Akun Saya</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Sidebar akun --}}
        <div class="lg:col-span-4 xl:col-span-3">
            <x-account-sidebar :user="$user" />
        </div>

        {{-- Konten profil --}}
        <div class="lg:col-span-8 xl:col-span-9 space-y-5">
            {{-- Kartu header profil --}}
            <section class="bg-white rounded-2xl border border-neutral-200/90 overflow-hidden">
                <div class="h-24 sm:h-28 bg-gradient-to-r from-[#1C1917] via-[#3E2723] to-[#6F4E37] relative">
                    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 20%, #fff 1px, transparent 1px); background-size: 22px 22px;"></div>
                </div>
                <div class="px-5 sm:px-7 pb-6">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 -mt-10 sm:-mt-12">
                        <div class="flex items-end gap-4 min-w-0">
                            <div class="relative shrink-0">
                                @if($user->avatar_url)
                                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover ring-4 ring-white bg-[#F4EDE4] shadow-md">
                                @else
                                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-[#1C1917] text-white ring-4 ring-white shadow-md flex items-center justify-center text-2xl sm:text-3xl font-bold">
                                        {{ $user->initials }}
                                    </div>
                                @endif
                                @if($isMember)
                                    <span class="absolute bottom-1 right-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-bold ring-2 ring-white">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        MEMBER
                                    </span>
                                @endif
                            </div>
                            <div class="min-w-0 pb-1">
                                <h1 class="text-xl sm:text-2xl font-bold text-[#1C1917] truncate">{{ $user->name }}</h1>
                                <p class="text-sm text-neutral-500 truncate mt-0.5">{{ $user->email }}</p>
                                <p class="text-[11px] text-neutral-400 mt-1">Bergabung sejak {{ $user->created_at?->format('d M Y') ?? '-' }}</p>
                            </div>
                        </div>

                        <button type="button" id="profile-edit-open"
                                class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-semibold transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                            </svg>
                            Edit Profil
                        </button>
                    </div>

                    {{-- Ringkasan singkat --}}
                    <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div class="rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] px-4 py-3">
                            <p class="text-[10px] uppercase tracking-wider text-neutral-500 font-bold">Total Pesanan</p>
                            <p class="text-lg font-bold text-[#1C1917] mt-1">{{ $ordersCount }}</p>
                        </div>
                        <div class="rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] px-4 py-3">
                            <p class="text-[10px] uppercase tracking-wider text-neutral-500 font-bold">Pesanan Selesai</p>
                            <p class="text-lg font-bold text-[#1C1917] mt-1">{{ $completedOrdersCount }}</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1 rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] px-4 py-3">
                            <p class="text-[10px] uppercase tracking-wider text-neutral-500 font-bold">Total Belanja</p>
                            <p class="text-lg font-bold text-[#6F4E37] mt-1">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Mode tampilan --}}
            <div id="profile-view" class="{{ $showEditForm ? 'hidden' : '' }} space-y-5">
                <section class="bg-white rounded-2xl border border-neutral-200/90 p-5 sm:p-7">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-neutral-100">
                        <div>
                            <h2 class="text-lg font-bold text-[#1C1917]">Informasi Pribadi</h2>
                            <p class="text-xs text-neutral-500 mt-0.5">Data ini digunakan untuk mempercepat proses checkout.</p>
                        </div>
                        <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full bg-neutral-100 text-neutral-500 text-[10px] font-bold uppercase tracking-wider">Akun Pelanggan</span>
                    </div>

                    <dl class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                        <div class="min-w-0">
                            <dt class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Nama Lengkap</dt>
                            <dd class="text-sm font-semibold text-[#1C1917] mt-1 break-words">{{ $user->name }}</dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Email</dt>
                            <dd class="text-sm font-semibold text-[#1C1917] mt-1 break-all">{{ $user->email }}</dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Nomor HP / WhatsApp</dt>
                            <dd class="text-sm font-semibold text-[#1C1917] mt-1">{{ $user->phone ?: 'Belum diisi' }}</dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Kota / Kabupaten</dt>
                            <dd class="text-sm font-semibold text-[#1C1917] mt-1">{{ $user->city ?: 'Belum diisi' }}</dd>
                        </div>
                        <div class="sm:col-span-2 min-w-0">
                            <dt class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Alamat Lengkap</dt>
                            <dd class="text-sm text-[#404040] mt-1 leading-relaxed">
                                {{ $user->address ?: 'Alamat pengiriman belum diisi. Tambahkan alamat agar checkout lebih cepat.' }}
                            </dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Kode Pos</dt>
                            <dd class="text-sm font-semibold text-[#1C1917] mt-1">{{ $user->postal_code ?: 'Belum diisi' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="bg-white rounded-2xl border border-neutral-200/90 p-5 sm:p-7">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-neutral-100">
                        <div>
                            <h2 class="text-lg font-bold text-[#1C1917]">Informasi Akun</h2>
                            <p class="text-xs text-neutral-500 mt-0.5">Status akun dan keanggotaan Anda di Zahra Bursa Kerudung.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl border border-neutral-200/80 p-4">
                            <p class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Status Keanggotaan</p>
                            @if($isMember)
                                <span class="inline-flex items-center gap-1.5 mt-2 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Member Aktif &middot; Diskon {{ (int) $user->membership->discount_rate }}%
                                </span>
                            @else
                                <span class="inline-flex items-center mt-2 px-2.5 py-1 rounded-full bg-neutral-100 text-neutral-500 text-[11px] font-bold">
                                    Pelanggan Biasa
                                </span>
                            @endif
                        </div>
                        <div class="rounded-xl border border-neutral-200/80 p-4">
                            <p class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">ID Member</p>
                            <p class="font-mono text-sm font-bold text-[#1C1917] mt-2 break-all">{{ $user->membership?->member_code ?? '-' }}</p>
                            @if(! $isMember)
                                <a href="{{ route('member.index') }}" class="inline-block text-xs font-semibold text-[#6F4E37] hover:underline mt-2">Daftar / verifikasi member &rarr;</a>
                            @endif
                        </div>
                        <div class="rounded-xl border border-neutral-200/80 p-4">
                            <p class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Bergabung Sejak</p>
                            <p class="text-sm font-semibold text-[#1C1917] mt-2">{{ $user->created_at?->format('d F Y') ?? '-' }}</p>
                        </div>
                        <div class="rounded-xl border border-neutral-200/80 p-4">
                            <p class="text-[11px] uppercase tracking-wider text-neutral-400 font-bold">Terakhir Diperbarui</p>
                            <p class="text-sm font-semibold text-[#1C1917] mt-2">{{ $user->updated_at?->format('d M Y, H:i') ?? '-' }}</p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Mode edit --}}
            <div id="profile-edit" class="{{ $showEditForm ? '' : 'hidden' }}">
                <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data"
                      class="bg-white rounded-2xl border border-neutral-200/90 p-5 sm:p-7 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-neutral-100">
                        <div>
                            <h2 class="text-lg font-bold text-[#1C1917]">Edit Profil</h2>
                            <p class="text-xs text-neutral-500 mt-0.5">Perubahan akan langsung tersimpan ke akun Anda.</p>
                        </div>
                        <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full bg-[#F4EDE4] text-[#6F4E37] text-[10px] font-bold uppercase tracking-wider">Data Pribadi</span>
                    </div>

                    {{-- Foto profil --}}
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                        <div class="relative shrink-0">
                            <img id="avatar-preview" src="{{ $user->avatar_url ?? '' }}" alt="Pratinjau foto profil"
                                 class="w-20 h-20 rounded-full object-cover ring-4 ring-[#F4EDE4] bg-[#F7F7F7] {{ $user->avatar_url ? '' : 'hidden' }}">
                            <div id="avatar-fallback" class="w-20 h-20 rounded-full bg-[#1C1917] text-white ring-4 ring-[#F4EDE4] flex items-center justify-center text-2xl font-bold {{ $user->avatar_url ? 'hidden' : '' }}">
                                {{ $user->initials }}
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <label for="avatar" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Foto Profil</label>
                            <input id="avatar" type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                                   class="block w-full text-sm text-neutral-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#F4EDE4] file:text-[#3E2723] hover:file:bg-[#E7DDD2] cursor-pointer">
                            <p class="text-[11px] text-neutral-500 mt-1.5">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                            @error('avatar')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-1">
                            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                            @error('name')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                            @error('email')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">No. WhatsApp / HP</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="Contoh: 08xxxxxxxxxx"
                                   class="w-full rounded-xl border {{ $errors->has('phone') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                            @error('phone')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label for="city" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kota / Kabupaten</label>
                            <input id="city" type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="Contoh: Garut"
                                   class="w-full rounded-xl border {{ $errors->has('city') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                            @error('city')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Alamat Lengkap</label>
                            <textarea id="address" name="address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan"
                                      class="w-full rounded-xl border {{ $errors->has('address') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label for="postal_code" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kode Pos</label>
                            <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" placeholder="Contoh: 44151"
                                   class="w-full rounded-xl border {{ $errors->has('postal_code') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                            @error('postal_code')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-2 border-t border-neutral-100">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Simpan Perubahan
                        </button>
                        <button type="button" id="profile-edit-cancel"
                                class="inline-flex items-center justify-center h-11 px-6 rounded-xl border border-[#D4D4D4] bg-white text-sm font-semibold text-[#404040] hover:bg-neutral-50 transition cursor-pointer">
                            Batal
                        </button>
                        <p class="text-[11px] text-neutral-400 sm:ml-auto">Perubahan hanya berlaku untuk akun Anda sendiri.</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const view = document.getElementById('profile-view');
        const edit = document.getElementById('profile-edit');
        const openBtn = document.getElementById('profile-edit-open');
        const cancelBtn = document.getElementById('profile-edit-cancel');

        function showEdit() {
            if (!view || !edit) return;
            view.classList.add('hidden');
            edit.classList.remove('hidden');
            edit.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function showView() {
            if (!view || !edit) return;
            edit.classList.add('hidden');
            view.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        if (openBtn) openBtn.addEventListener('click', showEdit);
        if (cancelBtn) cancelBtn.addEventListener('click', showView);

        const input = document.getElementById('avatar');
        const preview = document.getElementById('avatar-preview');
        const fallback = document.getElementById('avatar-fallback');

        if (input && preview) {
            input.addEventListener('change', function () {
                const file = input.files && input.files[0];
                if (!file) return;

                const url = URL.createObjectURL(file);
                preview.src = url;
                preview.classList.remove('hidden');
                if (fallback) fallback.classList.add('hidden');
            });
        }
    })();
</script>
@endsection
