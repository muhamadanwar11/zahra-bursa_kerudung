@extends('layouts.app')

@section('title', 'Pembayaran Pendaftaran Member - Zahra Bursa Kerudung')

@section('content')
@php
    $channelLabels = [
        'va_bca' => 'Virtual Account BCA',
        'va_bni' => 'Virtual Account BNI',
        'va_bri' => 'Virtual Account BRI',
        'va_mandiri' => 'Mandiri Bill / VA',
        'qris' => 'QRIS',
        'gopay' => 'GoPay',
        'dana' => 'DANA',
        'credit_card' => 'Kartu Kredit / Debit',
    ];
    $channelLabel = $channelLabels[$registration['payment_channel']] ?? strtoupper($registration['payment_channel']);
    $status = $registration['status'] ?? 'pending';
    $statusLabel = match($status) {
        'paid' => 'Pembayaran berhasil',
        'expired' => 'Kedaluwarsa',
        'failed' => 'Dibatalkan / Gagal',
        default => 'Menunggu pembayaran',
    };
    $isPending = $status === 'pending';
    $isPaid = $status === 'paid';
    $isFailed = in_array($status, ['expired','failed'], true);
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <nav class="flex items-center gap-2 text-xs text-neutral-500 mb-8" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#1C1917] transition">Beranda</a>
        <span class="text-neutral-300">/</span>
        <a href="{{ route('member.index') }}" class="hover:text-[#1C1917] transition">Keanggotaan</a>
        <span class="text-neutral-300">/</span>
        <span class="text-[#1C1917]">Pembayaran</span>
    </nav>

    <a href="{{ route('member.register.show') }}" class="inline-flex items-center gap-2 text-sm text-neutral-500 hover:text-[#1C1917] transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        <span>Kembali ke Pendaftaran</span>
    </a>

    <div class="mt-6 max-w-2xl">
        <p class="text-[11px] font-semibold tracking-[0.22em] uppercase text-[#8A6A4F]">Pembayaran</p>
        <h1 class="mt-3 font-display text-3xl sm:text-4xl font-semibold text-[#1C1917] tracking-tight">Status Pendaftaran Member</h1>
        <div class="mt-4 h-px w-16 bg-[#C9A97A]"></div>
        <p class="mt-5 text-sm sm:text-[15px] text-neutral-600 leading-relaxed">Keanggotaan akan aktif setelah pembayaran terkonfirmasi berhasil.</p>
    </div>

    <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <div class="lg:col-span-7">
            <div class="bg-white border border-neutral-200/90 rounded-[20px] p-6 sm:p-8 shadow-[0_6px_24px_-18px_rgba(28,25,23,0.14)]">
                <div class="flex items-start justify-between gap-6 pb-6 border-b border-neutral-100">
                    <div>
                        <p class="text-xs text-neutral-500">Total pembayaran</p>
                        <p class="mt-2 font-display text-3xl font-semibold text-[#1C1917] tracking-tight">Rp {{ number_format($registration['amount'], 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] tracking-[0.14em] uppercase text-neutral-400">Status</p>
                        <p class="mt-2 inline-flex items-center px-3 py-1 rounded-full border text-xs font-medium {{ $isPaid ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : ($isFailed ? 'bg-red-50 border-red-200 text-red-700' : 'bg-[#F8F4EE] border-[#E6DDD1] text-[#6F4E37]') }}">{{ $statusLabel }}</p>
                    </div>
                </div>

                <dl class="mt-6 space-y-0">
                    <div class="flex items-start justify-between gap-6 py-4 border-b border-neutral-100">
                        <dt class="text-sm text-neutral-500">Nama pendaftar</dt>
                        <dd class="text-sm font-medium text-[#1C1917] text-right">{{ $registration['name'] }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6 py-4 border-b border-neutral-100">
                        <dt class="text-sm text-neutral-500">Metode pembayaran</dt>
                        <dd class="text-sm font-medium text-[#1C1917] text-right">{{ $channelLabel }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6 py-4 border-b border-neutral-100">
                        <dt class="text-sm text-neutral-500">Nomor referensi</dt>
                        <dd class="font-mono text-xs text-[#1C1917] text-right break-all">{{ $registration['reference'] }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6 py-4 border-b border-neutral-100">
                        <dt class="text-sm text-neutral-500">Kode bayar / VA</dt>
                        <dd class="font-mono text-sm font-semibold tracking-[0.04em] text-[#1C1917] text-right break-all">{{ $registration['payment_code'] }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6 py-4">
                        <dt class="text-sm text-neutral-500">Batas waktu pembayaran</dt>
                        <dd class="text-sm font-medium text-[#1C1917] text-right">{{ !empty($registration['expires_at']) ? \Carbon\Carbon::parse($registration['expires_at'])->format('d M Y, H:i') . ' WIB' : '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-6 pt-5 border-t border-neutral-100 space-y-3">
                    @if($isPending)
                        <p class="text-sm text-[#3E2723]">Silakan selesaikan pembayaran sebesar <strong>Rp 200.000</strong> menggunakan metode {{ $channelLabel }}. Setelah pembayaran terkonfirmasi, membership akan aktif otomatis.</p>
                        <p class="text-xs text-neutral-500 leading-relaxed">Pilih metode pembayaran saja tidak mengaktifkan membership. Diskon 10% berlaku setelah pembayaran berhasil diverifikasi.</p>
                    @elseif($isPaid)
                        <p class="text-sm text-emerald-800">Pembayaran berhasil diverifikasi. Membership Anda aktif.</p>
                        <a href="{{ route('member.index') }}" class="inline-flex items-center justify-center h-10 px-5 rounded-xl bg-[#1C1917] text-white text-sm font-medium hover:bg-[#6F4E37] transition">Lihat Kartu Member</a>
                    @else
                        <p class="text-sm text-red-700">Pembayaran belum berhasil. Membership belum diaktifkan.</p>
                        <a href="{{ route('member.register.show') }}" class="inline-flex items-center justify-center h-10 px-5 rounded-xl border border-[#3E2723] text-[#3E2723] text-sm font-medium hover:bg-[#FAF7F3] transition">Daftar / Bayar Ulang</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-[#F8F4EE] border border-[#E3D8C9] rounded-[20px] p-6 sm:p-7">
                <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-[#8A6A4F]">Aksi</p>
                <h2 class="mt-2 text-base font-semibold text-[#1C1917]">Periksa Status Pembayaran</h2>
                <p class="mt-2 text-xs text-neutral-500 leading-relaxed">Gunakan tombol di bawah untuk memeriksa/memperbarui status transaksi pendaftaran Anda.</p>

                <div class="mt-6 space-y-3">
                    <form method="POST" action="{{ route('member.payment.simulate') }}">
                        @csrf
                        <input type="hidden" name="transaction_status" value="pending">
                        <button type="submit" class="w-full h-11 rounded-xl border border-[#D6CABB] bg-white text-[#3E2723] text-sm font-medium hover:bg-[#FBF8F4] transition duration-200 cursor-pointer">Periksa Status Pembayaran</button>
                    </form>

                    <div class="pt-3 border-t border-[#DDD1C2]">
                        <p class="text-[11px] text-neutral-500 mb-3">Simulasi konfirmasi gateway (pengujian):</p>
                        <form method="POST" action="{{ route('member.payment.simulate') }}">
                            @csrf
                            <input type="hidden" name="transaction_status" value="settlement">
                            <button type="submit" class="w-full h-11 rounded-xl bg-[#1C1917] text-white text-sm font-medium hover:bg-[#6F4E37] transition duration-200 cursor-pointer">Simulasikan Pembayaran Berhasil</button>
                        </form>
                        <div class="mt-3 grid grid-cols-2 gap-3">
                            <form method="POST" action="{{ route('member.payment.simulate') }}">
                                @csrf
                                <input type="hidden" name="transaction_status" value="expire">
                                <button type="submit" class="w-full h-10 rounded-xl border border-[#E2D7CA] bg-transparent text-neutral-600 text-xs font-medium hover:bg-white transition duration-200 cursor-pointer">Simulasikan Kedaluwarsa</button>
                            </form>
                            <form method="POST" action="{{ route('member.payment.simulate') }}">
                                @csrf
                                <input type="hidden" name="transaction_status" value="cancel">
                                <button type="submit" class="w-full h-10 rounded-xl border border-[#E8D7D5] bg-transparent text-[#8B4B47] text-xs font-medium hover:bg-white transition duration-200 cursor-pointer">Simulasikan Gagal</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
