@extends('layouts.app')

@section('title', 'Member Zahra Bursa Kerudung')

@section('content')
@php
    $isMember = $user->hasActiveMembership();

    // Tab awal tidak langsung menetapkan status. Pengguna harus memilih
    // terlebih dahulu apakah sudah punya member atau belum.
    $activeTab = old('member_action');
    if ($activeTab === null) {
        $activeTab = $isMember ? 'card' : 'intro';
    }
    if ($isMember) {
        $activeTab = 'card';
    }
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    <nav class="flex items-center gap-2 text-xs text-neutral-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#1C1917] transition">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('member.profile') }}" class="hover:text-[#1C1917] transition">Akun Saya</a>
        <span aria-hidden="true">/</span>
        <span class="font-semibold text-[#1C1917]">Keanggotaan</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.2em] text-[#6F4E37] font-bold">Keanggotaan Digital</p>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#1C1917] mt-2">Member Zahra Bursa Kerudung</h1>
            <p class="text-sm text-[#5C6460] mt-2 max-w-2xl">Kelola keanggotaan digital Anda untuk mendapatkan diskon khusus member secara otomatis saat berbelanja.</p>
        </div>
        <a href="{{ route('member.profile') }}" class="inline-flex items-center gap-2 self-start px-4 py-2.5 rounded-xl border border-[#D8CFC4] bg-white text-sm font-semibold text-[#3E2723] hover:bg-[#FAF7F3] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
            Profil Saya
        </a>
    </div>

    @if($isMember)
        {{-- Member aktif: kartu digital premium --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 space-y-5">
                <div class="bg-white rounded-2xl border border-[#E7DDD2] p-6 sm:p-7 shadow-[0_10px_30px_-18px_rgba(28,25,23,0.25)]">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-start gap-4 min-w-0">
                            @if($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-[#F4EDE4] shrink-0">
                            @else
                                <div class="w-12 h-12 rounded-full bg-[#1C1917] text-white flex items-center justify-center text-lg font-bold shrink-0">
                                    {{ $user->initials }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-xs uppercase tracking-[0.16em] text-[#6F4E37] font-bold">Keanggotaan Digital</p>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Member Aktif
                                    </span>
                                </div>
                                <h2 class="text-xl sm:text-2xl font-bold text-[#1C1917] mt-2 truncate">{{ $user->name }}</h2>
                                <p class="text-sm text-neutral-500 mt-1">Nikmati potongan harga otomatis di setiap transaksi.</p>
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <p class="text-[11px] uppercase tracking-wider text-neutral-500 font-semibold">Diskon Member</p>
                            <p class="text-2xl font-extrabold text-[#6F4E37] leading-none mt-1">{{ (int) $user->membership->discount_rate }}%</p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] p-4">
                            <p class="text-[11px] uppercase tracking-wider text-neutral-500 font-semibold">ID Member</p>
                            <div class="mt-2 flex items-center gap-2">
                                <p id="member-code-text" class="font-mono text-lg sm:text-xl font-bold tracking-wide text-[#1C1917]">{{ $user->membership->member_code }}</p>
                                <button type="button" id="copy-member-code" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#DCCEBF] text-[#6F4E37] hover:bg-white transition cursor-pointer" title="Salin ID Member" aria-label="Salin ID Member">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"/></svg>
                                </button>
                            </div>
                            <p id="copy-member-feedback" class="text-[11px] text-emerald-700 mt-2 hidden">ID Member disalin.</p>
                        </div>
                        <div class="rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] p-4">
                            <p class="text-[11px] uppercase tracking-wider text-neutral-500 font-semibold">Bergabung Sejak</p>
                            <p class="mt-2 text-base font-semibold text-[#1C1917]">{{ $user->membership->joined_at?->format('d M Y') ?? now()->format('d M Y') }}</p>
                            <p class="text-xs text-neutral-500 mt-1">Status keanggotaan tersimpan di akun Anda.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4 sm:p-5">
                        <div class="flex items-center gap-2 text-[#6F4E37] mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/></svg>
                            <p class="text-xs font-semibold text-neutral-500">Total Penghematan</p>
                        </div>
                        <p class="text-xl sm:text-2xl font-bold text-[#1C1917]">Rp {{ number_format($totalDiscountSaved, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-neutral-500 mt-1">Akumulasi diskon pesanan lunas.</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4 sm:p-5">
                        <div class="flex items-center gap-2 text-[#6F4E37] mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                            <p class="text-xs font-semibold text-neutral-500">Transaksi Member</p>
                        </div>
                        <p class="text-xl sm:text-2xl font-bold text-[#1C1917]">{{ $memberOrdersCount }} <span class="text-sm font-semibold text-neutral-500">Pesanan</span></p>
                        <p class="text-[11px] text-neutral-500 mt-1">Pesanan yang memakai benefit member.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-4">
                <div class="bg-white rounded-2xl border border-[#E5E5E5] p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#1C1917]">Kartu Member Digital</p>
                            <p class="text-xs text-neutral-500 mt-1">Tunjukkan QR/kode ini saat verifikasi jika diperlukan.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#F4EDE4] text-[#6F4E37] text-[10px] font-bold uppercase tracking-wider">ZBK</span>
                    </div>

                    <div class="mt-5 rounded-2xl border border-[#EAE2D9] bg-gradient-to-br from-[#FCFAF7] to-[#F4EDE4] p-5">
                        <div class="flex items-center gap-4">
                            <div class="bg-white p-2.5 rounded-xl border border-[#E7DDD2] shrink-0">
                                <svg class="w-16 h-16 sm:w-20 sm:h-20" viewBox="0 0 60 60" fill="#1C1917" aria-hidden="true">
                                    <rect x="4" y="4" width="16" height="16"/><rect x="7" y="7" width="10" height="10" fill="#fff"/><rect x="10" y="10" width="4" height="4"/>
                                    <rect x="40" y="4" width="16" height="16"/><rect x="43" y="7" width="10" height="10" fill="#fff"/><rect x="46" y="10" width="4" height="4"/>
                                    <rect x="4" y="40" width="16" height="16"/><rect x="7" y="43" width="10" height="10" fill="#fff"/><rect x="10" y="46" width="4" height="4"/>
                                    <rect x="26" y="8" width="8" height="8"/><rect x="26" y="24" width="10" height="10"/>
                                    <rect x="8" y="26" width="10" height="6"/><rect x="40" y="26" width="12" height="8"/>
                                    <rect x="38" y="40" width="16" height="16"/><rect x="26" y="40" width="6" height="6"/><rect x="26" y="50" width="6" height="6"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] uppercase tracking-wider text-neutral-500 font-semibold">Kode Member</p>
                                <p class="font-mono text-base sm:text-lg font-bold text-[#1C1917] mt-1 break-all">{{ $user->membership->member_code }}</p>
                                <p class="text-xs text-neutral-500 mt-2 leading-relaxed">Gunakan kode ini untuk verifikasi member saat dibutuhkan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#FAF7F3] rounded-2xl border border-[#EAE2D9] p-5">
                    <p class="text-sm font-semibold text-[#1C1917]">Benefit Member</p>
                    <ul class="mt-3 space-y-2 text-sm text-[#5C6460]">
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-[#6F4E37] shrink-0"></span><span>Diskon khusus member <strong class="text-[#3E2723]">10%</strong> untuk pembelian yang memenuhi syarat.</span></li>
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-[#6F4E37] shrink-0"></span><span>ID member unik yang terhubung ke akun Anda.</span></li>
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-[#6F4E37] shrink-0"></span><span>Riwayat pesanan dan profil dapat dikelola dari menu akun.</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const btn = document.getElementById('copy-member-code');
                const codeEl = document.getElementById('member-code-text');
                const feedback = document.getElementById('copy-member-feedback');
                if (!btn || !codeEl) return;
                btn.addEventListener('click', async function () {
                    const text = codeEl.textContent.trim();
                    try {
                        await navigator.clipboard.writeText(text);
                    } catch (e) {
                        const ta = document.createElement('textarea');
                        ta.value = text; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
                    }
                    if (feedback) {
                        feedback.classList.remove('hidden');
                        setTimeout(() => feedback.classList.add('hidden'), 1800);
                    }
                });
            })();
        </script>
    @else
        {{-- Belum member: pertanyaan status + alur pendaftaran/verifikasi --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 space-y-5">
                <div class="bg-white rounded-2xl border border-neutral-200/90 p-6 sm:p-7">
                    <h2 class="text-lg sm:text-xl font-bold text-[#1C1917]">Apakah Anda sudah memiliki keanggotaan member?</h2>
                    <p class="text-sm text-neutral-500 mt-1">Pilih salah satu opsi di bawah ini supaya kami dapat menampilkan langkah yang sesuai.</p>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <button type="button" data-member-tab="belum" class="member-tab-card text-left rounded-xl border p-5 transition cursor-pointer {{ $activeTab === 'belum' || $activeTab === 'register' ? 'border-[#6F4E37] bg-[#FAF7F3] ring-1 ring-[#D8CFC4]' : 'border-[#E5E5E5] bg-white hover:border-[#D8CFC4] hover:bg-[#FCFAF8]' }}">
                            <div class="w-10 h-10 rounded-xl bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
                            </div>
                            <p class="font-semibold text-[#1C1917]">Belum Memiliki Member</p>
                            <p class="text-xs text-neutral-500 mt-1.5 leading-relaxed">Lihat keuntungan member lalu daftar untuk mendapatkan ID member.</p>
                        </button>

                        <button type="button" data-member-tab="sudah" class="member-tab-card text-left rounded-xl border p-5 transition cursor-pointer {{ $activeTab === 'sudah' || $activeTab === 'verify' ? 'border-[#6F4E37] bg-[#FAF7F3] ring-1 ring-[#D8CFC4]' : 'border-[#E5E5E5] bg-white hover:border-[#D8CFC4] hover:bg-[#FCFAF8]' }}">
                            <div class="w-10 h-10 rounded-xl bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                            </div>
                            <p class="font-semibold text-[#1C1917]">Sudah Memiliki Member</p>
                            <p class="text-xs text-neutral-500 mt-1.5 leading-relaxed">Masukkan ID member yang sudah terdaftar untuk verifikasi.</p>
                        </button>
                    </div>
                </div>

                {{-- Placeholder sebelum memilih --}}
                <div id="member-panel-intro" class="member-panel bg-[#FAF7F3] rounded-2xl border border-dashed border-[#D8CFC4] p-6 text-center {{ $activeTab === 'intro' ? '' : 'hidden' }}">
                    <p class="text-sm font-semibold text-[#1C1917]">Pilih status keanggotaan Anda di atas</p>
                    <p class="text-xs text-neutral-500 mt-1">Kami akan menampilkan formulir yang sesuai setelah Anda memilih salah satu opsi.</p>
                </div>

                {{-- Panel: Belum punya member -> benefit + tombol daftar + form --}}
                <div id="member-panel-belum" class="member-panel bg-white rounded-2xl border border-[#E5E5E5] p-6 sm:p-7 {{ in_array($activeTab, ['belum', 'register'], true) ? '' : 'hidden' }}">
                    <div id="member-register-intro" class="{{ in_array($activeTab, ['register'], true) ? 'hidden' : '' }}">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-lg sm:text-xl font-bold text-[#1C1917]">Keuntungan Menjadi Member</h2>
                                <p class="text-sm text-neutral-500 mt-1">Daftar sekali, nikmati benefit member untuk setiap pembelian Anda.</p>
                            </div>
                            <span class="shrink-0 px-3 py-1 rounded-full bg-[#F4EDE4] text-[#6F4E37] text-[11px] font-bold">Diskon 10%</span>
                        </div>

                        <ul class="mt-5 space-y-3">
                            <li class="flex items-start gap-3 rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] p-3.5">
                                <span class="w-8 h-8 rounded-lg bg-white text-[#6F4E37] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span class="text-sm text-[#404040]"><strong class="text-[#1C1917]">Diskon otomatis 10%</strong> untuk transaksi yang memenuhi syarat.</span>
                            </li>
                            <li class="flex items-start gap-3 rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] p-3.5">
                                <span class="w-8 h-8 rounded-lg bg-white text-[#6F4E37] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span class="text-sm text-[#404040]"><strong class="text-[#1C1917]">ID member unik</strong> yang terhubung langsung ke akun Anda.</span>
                            </li>
                            <li class="flex items-start gap-3 rounded-xl bg-[#FAF7F3] border border-[#EFE7DD] p-3.5">
                                <span class="w-8 h-8 rounded-lg bg-white text-[#6F4E37] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span class="text-sm text-[#404040]"><strong class="text-[#1C1917]">Kartu member digital</strong> yang bisa ditunjukkan kapan saja.</span>
                            </li>
                        </ul>

                        <button type="button" id="member-register-open"
                                class="mt-5 inline-flex items-center justify-center gap-2 h-11 px-6 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition cursor-pointer">
                            Daftar Member
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>

                    <div id="member-register-form" class="{{ in_array($activeTab, ['register'], true) ? '' : 'hidden' }}">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-lg sm:text-xl font-bold text-[#1C1917]">Form Pendaftaran Member</h2>
                                <p class="text-sm text-neutral-500 mt-1">Lengkapi data berikut. Data profil Anda akan diisi otomatis jika sudah tersedia.</p>
                            </div>
                            <span class="shrink-0 px-3 py-1 rounded-full bg-[#F4EDE4] text-[#6F4E37] text-[11px] font-bold">Diskon 10%</span>
                        </div>

                        <form method="POST" action="{{ route('member.register') }}" class="mt-6 space-y-4">
                            @csrf
                            <input type="hidden" name="member_action" value="register">

                            <div>
                                <label for="reg_name" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Lengkap</label>
                                <input id="reg_name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                            </div>

                            <div>
                                <label for="reg_phone" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">No. WhatsApp / HP</label>
                                <input id="reg_phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10" placeholder="Contoh: 08xxxxxxxxxx">
                            </div>

                            <div>
                                <label for="reg_address" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Alamat (Opsional)</label>
                                <textarea id="reg_address" name="address" rows="2" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10" placeholder="Alamat pengiriman utama">{{ old('address', $user->address) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="reg_city" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kota / Kabupaten</label>
                                    <input id="reg_city" type="text" name="city" value="{{ old('city', $user->city) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                                </div>
                                <div>
                                    <label for="reg_postal_code" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Kode Pos</label>
                                    <input id="reg_postal_code" type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                                </div>
                            </div>

                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                <button type="submit" class="inline-flex items-center justify-center h-11 px-6 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm transition cursor-pointer">
                                    Daftar Member Sekarang
                                </button>
                                <button type="button" id="member-register-back" class="h-11 px-5 rounded-xl border border-[#D4D4D4] bg-white text-sm font-semibold text-[#404040] hover:bg-neutral-50 transition cursor-pointer">
                                    Kembali
                                </button>
                            </div>
                            <p class="text-xs text-neutral-500">ID member akan dibuat otomatis setelah pendaftaran berhasil.</p>
                        </form>
                    </div>
                </div>

                {{-- Panel: Sudah punya member -> verifikasi ID --}}
                <div id="member-panel-sudah" class="member-panel bg-white rounded-2xl border border-[#E5E5E5] p-6 sm:p-7 {{ in_array($activeTab, ['sudah', 'verify'], true) ? '' : 'hidden' }}">
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-[#1C1917]">Verifikasi ID Member</h2>
                        <p class="text-sm text-neutral-500 mt-1">Masukkan ID member yang sudah Anda miliki. Sistem akan memvalidasinya ke database.</p>
                    </div>

                    <form method="POST" action="{{ route('member.verify') }}" class="mt-6 space-y-4">
                        @csrf
                        <input type="hidden" name="member_action" value="verify">
                        <div>
                            <label for="member_code" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">ID Member</label>
                            <input id="member_code" type="text" name="member_code" value="{{ old('member_code') }}" required placeholder="Contoh: ZBK-2026-0001" class="w-full rounded-xl border {{ $errors->has('member_code') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-3 text-sm font-mono tracking-wide focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10 uppercase">
                            @error('member_code')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-xs text-neutral-500">ID Member harus sesuai dengan akun yang sedang login.</p>
                        </div>

                        <button type="submit" class="inline-flex items-center justify-center h-11 px-6 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm transition cursor-pointer">
                            Verifikasi &amp; Lihat Member
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-4">
                <div class="bg-[#1C1917] rounded-2xl p-6 sm:p-7 text-white overflow-hidden relative">
                    <div class="absolute -top-10 -right-10 w-36 h-36 rounded-full bg-white/5"></div>
                    <div class="absolute -bottom-8 -left-8 w-28 h-28 rounded-full bg-[#D4B89B]/10"></div>
                    <p class="text-[11px] uppercase tracking-[0.2em] text-[#D4B89B] font-bold">Keuntungan Member</p>
                    <h3 class="font-display text-xl sm:text-2xl font-bold mt-2">Belanja lebih hemat dengan member</h3>
                    <p class="text-sm text-neutral-300 mt-3 leading-relaxed">Daftar sekali, nikmati benefit member untuk pembelian Anda di Zahra Bursa Kerudung.</p>
                    <div class="mt-6 space-y-3">
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-[#D4B89B]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold">Diskon khusus 10%</p>
                                <p class="text-xs text-neutral-400 mt-0.5">Potongan harga member untuk transaksi yang memenuhi syarat.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-[#D4B89B]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold">ID member unik</p>
                                <p class="text-xs text-neutral-400 mt-0.5">Setiap akun mendapatkan kode member yang berbeda.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0 text-[#D4B89B]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold">Terhubung ke akun Anda</p>
                                <p class="text-xs text-neutral-400 mt-0.5">Data member tersimpan aman dan mudah dicek kapan saja.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5E5E5] p-5">
                    <p class="text-sm font-semibold text-[#1C1917]">Catatan</p>
                    <p class="text-xs text-neutral-500 mt-2 leading-relaxed">Jika Anda sudah pernah mendaftar member sebelumnya, pilih <strong>Sudah Memiliki Member</strong> lalu masukkan ID member untuk verifikasi. Status member hanya aktif setelah pendaftaran atau verifikasi berhasil.</p>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const tabs = Array.from(document.querySelectorAll('[data-member-tab]'));
                const panels = {
                    intro: document.getElementById('member-panel-intro'),
                    belum: document.getElementById('member-panel-belum'),
                    sudah: document.getElementById('member-panel-sudah'),
                };
                const registerIntro = document.getElementById('member-register-intro');
                const registerForm = document.getElementById('member-register-form');

                function setTab(name) {
                    tabs.forEach((tab) => {
                        const selected = tab.dataset.memberTab === name;
                        const activeClasses = ['border-[#6F4E37]', 'bg-[#FAF7F3]', 'ring-1', 'ring-[#D8CFC4]'];
                        const idleClasses = ['border-[#E5E5E5]', 'bg-white'];

                        activeClasses.forEach((cls) => tab.classList.toggle(cls, selected));
                        idleClasses.forEach((cls) => tab.classList.toggle(cls, !selected));
                    });

                    Object.keys(panels).forEach((key) => {
                        if (panels[key]) panels[key].classList.toggle('hidden', key !== name);
                    });
                }

                tabs.forEach((tab) => {
                    tab.addEventListener('click', () => setTab(tab.dataset.memberTab));
                });

                const openRegister = document.getElementById('member-register-open');
                const backRegister = document.getElementById('member-register-back');

                if (openRegister && registerIntro && registerForm) {
                    openRegister.addEventListener('click', () => {
                        registerIntro.classList.add('hidden');
                        registerForm.classList.remove('hidden');
                        registerForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                }

                if (backRegister && registerIntro && registerForm) {
                    backRegister.addEventListener('click', () => {
                        registerForm.classList.add('hidden');
                        registerIntro.classList.remove('hidden');
                        registerIntro.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                }
            })();
        </script>
    @endif
</div>
@endsection
