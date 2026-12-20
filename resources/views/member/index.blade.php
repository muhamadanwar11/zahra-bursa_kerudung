@extends('layouts.app')

@section('title', 'Keanggotaan - Zahra Bursa Kerudung')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    .member-espresso .serif { font-family: 'Cormorant Garamond', Georgia, 'Times New Roman', serif; }
    .member-espresso .gold-rule { height:1px; background:linear-gradient(90deg,#B8905A,#D8C29A,#B8905A); opacity:.9; }
    .member-espresso .card-espresso {
        background:
            radial-gradient(ellipse at 85% 15%, rgba(201,169,122,.20) 0%, rgba(201,169,122,0) 42%),
            radial-gradient(ellipse at 12% 85%, rgba(201,169,122,.12) 0%, rgba(201,169,122,0) 38%),
            linear-gradient(145deg, #3B241B 0%, #2A1712 45%, #3A231A 100%);
    }
    .member-espresso .card-ornament { position:absolute; inset:0; pointer-events:none; width:100%; height:100%; }
    .member-espresso .card-border { position:absolute; inset:12px; border:1px solid rgba(201,169,122,.38); border-radius:16px; pointer-events:none; }
    .member-espresso .card-border::before { content:''; position:absolute; inset:5px; border:1px solid rgba(201,169,122,.16); border-radius:11px; }
    .member-espresso .card-espresso,
    .member-espresso .card-espresso::before,
    .member-espresso .card-espresso::after,
    .member-espresso .card-espresso *,
    .member-espresso .card-espresso *::before,
    .member-espresso .card-espresso *::after { color:#F8F3EA; }
    .member-espresso .card-espresso .label-gold {
        color:#E7D2AF;
        font-size:10px;
        font-weight:600;
        letter-spacing:0.18em;
        text-transform:uppercase;
        line-height:1.2;
    }
    .member-espresso .card-espresso .card-gold { color:#E7D2AF; }
    .member-espresso .card-espresso .value-ivory,
    .member-espresso .card-espresso .card-ivory { color:#FBF7F1; }
    .member-espresso .card-espresso .card-on-light,
    .member-espresso .card-espresso .card-on-light * { color:#3E2723; }
    .member-espresso .card-espresso p,
    .member-espresso .card-espresso span,
    .member-espresso .card-espresso dt,
    .member-espresso .card-espresso dd { text-shadow: 0 1px 1px rgba(0,0,0,0.08); }

    @media (max-width: 420px) {
        .member-espresso .card-border { inset:10px; }
    }
    @media print {
        body * { visibility: hidden !important; }
        #member-card-area, #member-card-area * { visibility: visible !important; }
        #member-card-area { position: fixed; left: 50%; top: 24px; transform: translateX(-50%); width: 760px; max-width: 94vw; box-shadow: none !important; }
        .no-print { display: none !important; }
    }
</style>

<div class="member-espresso bg-[#FAF7F2] overflow-x-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-[#7A6A5D] mb-8 no-print" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#3E2723] transition">Beranda</a>
            <span class="text-[#CBBBA8]">/</span>
            <a href="{{ route('member.profile') }}" class="hover:text-[#3E2723] transition">Akun Saya</a>
            <span class="text-[#CBBBA8]">/</span>
            <span class="text-[#3E2723]">Keanggotaan</span>
        </nav>

        @if($user->hasActiveMembership())
            @php
                $membership = $user->membership;
                $verifyUrl = route('member.card.verify', $membership->member_code);
                $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=0&color=2A1712&bgcolor=F6F1E8&data=' . urlencode($verifyUrl);
                $isActive = $membership->isActive();
                $statusLabel = $isActive ? 'Aktif' : 'Tidak Aktif';
            @endphp

            <div class="max-w-2xl no-print">
                <p class="text-[11px] font-semibold tracking-[0.26em] uppercase text-[#8A6A4F]">Keanggotaan Eksklusif</p>
                <h1 class="serif mt-3 text-4xl sm:text-5xl font-semibold text-[#2B1A14] tracking-tight leading-[1.05]">Member Zahra Bursa Kerudung</h1>
                <div class="mt-5 flex items-center gap-3">
                    <span class="gold-rule block w-14"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C9A97A]"></span>
                    <span class="gold-rule block w-14"></span>
                </div>
                <p class="mt-5 text-sm sm:text-[15px] text-[#6A5D52] leading-relaxed max-w-xl">Nikmati pengalaman berbelanja yang lebih istimewa dengan keuntungan khusus untuk member Zahra Bursa Kerudung.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8 items-start">
                <div class="lg:col-span-7 min-w-0">
                    <div id="member-card-area" class="card-espresso relative overflow-hidden rounded-[24px] p-6 sm:p-8 lg:p-9 shadow-[0_18px_50px_-20px_rgba(43,26,20,0.55)]">
                        <div class="card-border"></div>
                        <svg class="card-ornament" viewBox="0 0 720 440" preserveAspectRatio="xMaxYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <g stroke="#C9A97A" stroke-width="1">
                                <path d="M590 40c-40 10-70 35-88 72 36-8 66-30 88-72Z" fill="rgba(201,169,122,0.07)"/>
                                <path d="M640 78c-48 4-86 26-112 68 44-2 84-24 112-68Z" fill="rgba(201,169,122,0.05)"/>
                                <path d="M548 132c-28 18-46 44-52 78 30-14 50-40 52-78Z" fill="rgba(201,169,122,0.05)"/>
                                <path d="M660 132c-30 18-50 44-58 78 34-14 56-40 58-78Z" fill="rgba(201,169,122,0.04)"/>
                                <path d="M500 46c54 10 98 40 128 96" />
                                <path d="M676 150c-20 56-58 98-118 126" />
                                <path d="M610 18c8 18 12 38 10 60" />
                                <path d="M700 86c-18 10-36 16-58 16" />
                                <circle cx="604" cy="108" r="2.5" fill="#C9A97A"/>
                                <circle cx="632" cy="58" r="2" fill="#C9A97A"/>
                                <circle cx="572" cy="156" r="2" fill="#C9A97A"/>
                            </g>
                            <g stroke="#C9A97A" stroke-width="1" opacity=".75">
                                <path d="M130 400c40-10 70-35 88-72-36 8-66 30-88 72Z" fill="rgba(201,169,122,0.05)"/>
                                <path d="M80 362c48-4 86-26 112-68-44 2-84 24-112 68Z" fill="rgba(201,169,122,0.04)"/>
                                <path d="M172 308c28-18 46-44 52-78-30 14-50 40-52 78Z" fill="rgba(201,169,122,0.04)"/>
                                <path d="M220 394c-54-10-98-40-128-96" />
                                <path d="M44 290c20-56 58-98 118-126" />
                                <circle cx="116" cy="332" r="2.5" fill="#C9A97A"/>
                                <circle cx="88" cy="382" r="2" fill="#C9A97A"/>
                            </g>
                            <path d="M360 24c22 0 40 18 40 40 0 28-24 44-40 62-16-18-40-34-40-62 0-22 18-40 40-40Z" stroke="#C9A97A" stroke-opacity=".16" />
                            <path d="M360 40c12 0 22 10 22 22 0 16-13 25-22 36-9-11-22-20-22-36 0-12 10-22 22-22Z" stroke="#C9A97A" stroke-opacity=".12" />
                        </svg>

                        <div class="relative min-w-0">
                            <div class="flex flex-wrap items-start justify-between gap-5">
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="card-on-light w-14 h-14 rounded-full border border-[#C9A97A]/55 bg-[#F6F1E8]/96 flex items-center justify-center shrink-0 shadow-[0_0_0_4px_rgba(201,169,122,0.08)]">
                                        <img src="{{ asset('images/logo-zahra.png') }}" alt="Zahra Bursa Kerudung" class="h-9 w-auto object-contain">
                                    </div>
                                    <div class="min-w-0">
                                        <p class="serif text-[28px] sm:text-[32px] leading-none font-semibold text-[#F7F2E9] tracking-wide">Zahra</p>
                                        <p class="card-gold mt-1.5 text-[9px] sm:text-[10px] tracking-[0.28em] uppercase text-[#DCC8A4]">Bursa Kerudung</p>
                                    </div>
                                </div>
                                <div class="text-left sm:text-right shrink-0">
                                    <p class="card-gold text-[9px] tracking-[0.22em] uppercase text-[#D6C29C]">Membership Card</p>
                                    <div class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-[#C9A97A]/45 bg-[#C9A97A]/10">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $isActive ? 'bg-[#DCC68F]' : 'bg-neutral-400' }}"></span>
                                        <span class="card-ivory text-[10px] font-semibold tracking-[0.14em] uppercase text-[#F0E6D5]">{{ $statusLabel }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-9 sm:mt-11 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-7">
                                <div class="min-w-0 flex-1">
                                    <p class="label-gold">Nama Anggota</p>
                                    <p class="serif mt-2 text-[30px] sm:text-[40px] leading-[1.08] font-semibold value-ivory tracking-tight break-words">{{ $user->name }}</p>

                                    <div class="mt-6">
                                        <p class="label-gold">ID Member</p>
                                        <p class="card-gold mt-2 font-mono text-[15px] sm:text-lg tracking-[0.14em] text-[#F3EBDD] break-all">{{ $membership->member_code }}</p>
                                    </div>
                                </div>

                                <div class="shrink-0 self-start sm:self-end">
                                    <div class="card-on-light bg-[#F7F2E9] p-2.5 rounded-xl border border-[#DCCBAF] shadow-[0_8px_20px_-10px_rgba(0,0,0,0.45)]">
                                        <img src="{{ $qrUrl }}" alt="QR Code member {{ $membership->member_code }}" class="block w-[104px] h-[104px] sm:w-[116px] sm:h-[116px] object-contain" loading="lazy">
                                    </div>
                                    <p class="card-gold mt-2.5 text-[9px] text-center tracking-[0.14em] uppercase text-[#DCC8A4]">Scan Verifikasi</p>
                                </div>
                            </div>

                            <div class="mt-8 pt-5 border-t border-[#C9A97A]/30 grid grid-cols-2 sm:grid-cols-4 gap-x-5 gap-y-5">
                                <div class="min-w-0">
                                    <p class="label-gold">Diskon</p>
                                    <p class="card-gold serif mt-1.5 text-[28px] leading-none font-semibold text-[#EDDCA8]">{{ (int) $membership->discount_rate }}%</p>
                                </div>
                                <div class="min-w-0">
                                    <p class="label-gold">Bergabung</p>
                                    <p class="mt-2 text-sm leading-snug value-ivory">{{ $membership->joined_at?->format('d M Y') ?? '-' }}</p>
                                </div>
                                <div class="min-w-0">
                                    <p class="label-gold">Berlaku Hingga</p>
                                    <p class="mt-2 text-sm leading-snug value-ivory">{{ $membership->expires_at?->format('d M Y') ?? 'Masa berlaku aktif' }}</p>
                                </div>
                                <div class="min-w-0">
                                    <p class="label-gold">Status</p>
                                    <p class="mt-2 text-sm leading-snug value-ivory">{{ $statusLabel }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-3 no-print">
                        <button type="button" onclick="window.print()" class="inline-flex items-center justify-center h-10 px-5 rounded-xl border border-[#D8CABB] bg-white text-sm font-medium text-[#3E2723] hover:bg-[#F6F1E8] transition cursor-pointer shadow-sm">
                            Cetak / Simpan Kartu
                        </button>
                        <a href="{{ $verifyUrl }}" target="_blank" class="text-sm text-[#8A6A4F] underline underline-offset-4 decoration-[#D6C6B5] hover:text-[#3E2723] transition">Lihat verifikasi kartu</a>
                        <p class="text-xs text-[#8A7A6A]">QR terhubung ke verifikasi sistem.</p>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-5 no-print min-w-0">
                    <div class="bg-[#FFFDF9] border border-[#E6DDD0] rounded-[20px] p-6 shadow-[0_6px_24px_-18px_rgba(62,39,35,0.16)]">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-px bg-[#C9A97A] shrink-0"></span>
                            <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-[#8A6A4F]">Informasi Keanggotaan</p>
                        </div>
                        <dl class="mt-5">
                            <div class="flex items-start justify-between gap-4 py-3.5 border-b border-[#EFE7DC]">
                                <dt class="text-sm text-[#6A5D52]">Nama anggota</dt>
                                <dd class="text-sm font-semibold text-[#2B1A14] text-right break-words">{{ $user->name }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-3.5 border-b border-[#EFE7DC]">
                                <dt class="text-sm text-[#6A5D52]">ID member</dt>
                                <dd class="font-mono text-xs sm:text-sm font-semibold text-[#2B1A14] text-right break-all">{{ $membership->member_code }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-3.5 border-b border-[#EFE7DC]">
                                <dt class="text-sm text-[#6A5D52]">Status membership</dt>
                                <dd class="inline-flex items-center gap-2 text-sm font-semibold text-[#3E2723] shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isActive ? 'bg-emerald-600' : 'bg-neutral-400' }}"></span>
                                    {{ $statusLabel }}
                                </dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-3.5 border-b border-[#EFE7DC]">
                                <dt class="text-sm text-[#6A5D52]">Masa berlaku</dt>
                                <dd class="text-sm font-semibold text-[#2B1A14] text-right leading-relaxed">{{ $membership->joined_at?->format('d M Y') ?? '-' }} – {{ $membership->expires_at?->format('d M Y') ?? 'Aktif' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-3.5 border-b border-[#EFE7DC]">
                                <dt class="text-sm text-[#6A5D52]">Total penghematan</dt>
                                <dd class="text-sm font-semibold text-[#2B1A14] text-right">Rp {{ number_format($totalDiscountSaved, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-3.5">
                                <dt class="text-sm text-[#6A5D52]">Riwayat transaksi member</dt>
                                <dd class="text-sm font-semibold text-[#2B1A14] text-right">{{ $memberOrdersCount }} pesanan</dd>
                            </div>
                        </dl>
                        <div class="mt-4 pt-4 border-t border-[#EFE7DC]">
                            @if($memberOrdersCount > 0)
                                <p class="text-xs text-[#6A5D52] leading-relaxed">Diskon member telah digunakan pada {{ $memberOrdersCount }} pesanan dengan total penghematan Rp {{ number_format($totalDiscountSaved, 0, ',', '.') }}.</p>
                            @else
                                <p class="text-xs text-[#6A5D52] leading-relaxed">Belum ada riwayat transaksi member. Diskon 10% akan otomatis diterapkan saat Anda berbelanja selama keanggotaan aktif.</p>
                            @endif
                        </div>
                    </div>

                    <div class="bg-[#F6F1E8] border border-[#E3D8C9] rounded-[20px] p-6">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-px bg-[#C9A97A] shrink-0"></span>
                            <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-[#8A6A4F]">Keuntungan Member</p>
                        </div>
                        <ul class="mt-5 space-y-4">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 w-8 h-8 rounded-full border border-[#D8CABB] bg-white/70 flex items-center justify-center text-[#8A6A4F] shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-[#2B1A14]">Diskon khusus 10%</p>
                                    <p class="mt-0.5 text-xs text-[#6A5D52] leading-relaxed">Potongan harga otomatis untuk pembelian yang memenuhi syarat.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 w-8 h-8 rounded-full border border-[#D8CABB] bg-white/70 flex items-center justify-center text-[#8A6A4F] shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-[#2B1A14]">Identitas member eksklusif</p>
                                    <p class="mt-0.5 text-xs text-[#6A5D52] leading-relaxed">ID member unik yang terhubung langsung dengan akun Anda.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 w-8 h-8 rounded-full border border-[#D8CABB] bg-white/70 flex items-center justify-center text-[#8A6A4F] shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-[#2B1A14]">Akses promo member</p>
                                    <p class="mt-0.5 text-xs text-[#6A5D52] leading-relaxed">Dapatkan informasi penawaran khusus yang tersedia untuk member.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @else
            <div class="max-w-2xl">
                <p class="text-[11px] font-semibold tracking-[0.26em] uppercase text-[#8A6A4F]">Keanggotaan</p>
                <h1 class="serif mt-3 text-4xl sm:text-5xl font-semibold text-[#2B1A14] tracking-tight leading-[1.05]">Keanggotaan Zahra Bursa Kerudung</h1>
                <div class="mt-5 flex items-center gap-3">
                    <span class="gold-rule block w-14"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C9A97A]"></span>
                    <span class="gold-rule block w-14"></span>
                </div>
                <p class="mt-5 text-sm sm:text-[15px] text-[#6A5D52] leading-relaxed max-w-xl">Nikmati berbagai keuntungan khusus dengan menjadi bagian dari member Zahra Bursa Kerudung.</p>
            </div>

            <div class="mt-10">
                <p class="text-sm font-medium text-[#2B1A14]">Apakah Anda sudah memiliki kartu member?</p>

                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5 max-w-4xl">
                    <div class="bg-[#FFFDF9] border border-[#E2D8CA] rounded-[22px] p-7 sm:p-8 flex flex-col shadow-[0_8px_28px_-20px_rgba(62,39,35,0.18)]">
                        <div class="w-11 h-11 rounded-full border border-[#D8CABB] bg-[#F8F4EE] flex items-center justify-center text-[#8A6A4F]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3M3.75 5.25h16.5a1.5 1.5 0 0 1 1.5 1.5v10.5a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6.75a1.5 1.5 0 0 1 1.5-1.5Z" />
                            </svg>
                        </div>
                        <p class="mt-6 text-[10px] font-semibold tracking-[0.2em] uppercase text-[#8A6A4F]">Member Lama</p>
                        <h2 class="serif mt-2 text-2xl font-semibold text-[#2B1A14]">Sudah Punya Kartu Member</h2>
                        <p class="mt-3 text-sm text-[#6A5D52] leading-relaxed">Aktifkan kartu member fisik Anda menjadi kartu digital.</p>
                        <div class="mt-8 pt-6 border-t border-[#EBE2D7]">
                            <a href="{{ route('member.activate.show') }}" class="inline-flex items-center justify-center min-w-[170px] h-11 px-6 rounded-xl border border-[#5A3A2E] text-[#3E2723] text-sm font-medium hover:bg-[#3E2723] hover:text-[#F6F1E8] transition duration-200">
                                Aktivasi Member
                            </a>
                        </div>
                    </div>

                    <div class="bg-[#F6F1E8] border border-[#DCCEBB] rounded-[22px] p-7 sm:p-8 flex flex-col shadow-[0_8px_28px_-20px_rgba(62,39,35,0.18)]">
                        <div class="w-11 h-11 rounded-full border border-[#D2C2AE] bg-white/70 flex items-center justify-center text-[#8A6A4F]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </div>
                        <p class="mt-6 text-[10px] font-semibold tracking-[0.2em] uppercase text-[#8A6A4F]">Pendaftaran Baru</p>
                        <h2 class="serif mt-2 text-2xl font-semibold text-[#2B1A14]">Belum Punya Kartu Member</h2>
                        <p class="mt-3 text-sm text-[#6A5D52] leading-relaxed">Daftar menjadi member dan nikmati diskon khusus 10%.</p>
                        <div class="mt-8 pt-6 border-t border-[#D9CCBC]">
                            <a href="{{ route('member.register.show') }}" class="inline-flex items-center justify-center min-w-[170px] h-11 px-6 rounded-xl bg-[#3E2723] text-[#F6F1E8] text-sm font-medium hover:bg-[#2A1712] transition duration-200">
                                Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
