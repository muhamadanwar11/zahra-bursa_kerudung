@extends('layouts.app')

@section('title', 'Pembayaran ' . $order->order_number . ' — Zahra Bursa Kerudung')

@section('content')
@php
    $payment = $order->latestPayment;
@endphp

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest text-[#8C6D46] font-bold">Payment Gateway Terintegrasi</p>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#1B4332]">Pembayaran Pesanan {{ $order->order_number }}</h1>
        </div>
        <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-xl border border-[#D8CEC0] text-sm font-semibold text-[#1B4332] hover:bg-[#F3ECE1] transition">
            Lihat Detail Pesanan
        </a>
    </div>

    {{-- Status Card --}}
    <div class="bg-white rounded-3xl border border-[#E6DDD0] p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-[#EAE2D6]">
            <div>
                <p class="text-xs text-[#6B7280]">Total Pembayaran</p>
                <p class="text-3xl font-bold text-[#1B4332]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                @if($order->discount_amount > 0)
                    <p class="text-xs text-emerald-700 font-semibold mt-1">
                        Sudah termasuk Diskon Member {{ (int) $order->member_discount_rate }}% (-Rp {{ number_format($order->discount_amount, 0, ',', '.') }})
                    </p>
                @endif
            </div>

            <div class="text-left sm:text-right space-y-1">
                <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($order->payment_status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                    Status Pembayaran: {{ $order->paymentStatusLabel() }}
                </span>
                <p class="text-xs text-[#5C6460]">Status Pesanan: <strong>{{ $order->statusLabel() }}</strong></p>
            </div>
        </div>

        @if($payment)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-xs text-[#6B7280]">Metode / Kanal Pembayaran</p>
                        <p class="font-bold text-[#1B4332] text-base">{{ $payment->channelLabel() }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#6B7280]">Referensi Transaksi</p>
                        <p class="font-mono text-xs bg-[#FAF7F2] px-3 py-1.5 rounded-lg border border-[#EAE2D6] inline-block">{{ $payment->payment_reference }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#6B7280]">Nomor Virtual Account / Kode Bayar</p>
                        <p class="font-mono text-lg font-bold text-[#1B4332] tracking-wider">{{ $payment->va_or_payment_code }}</p>
                    </div>
                    @if($payment->expired_at && $order->payment_status === 'pending')
                        <p class="text-xs text-[#6B7280]">
                            Batas Waktu Pembayaran: <strong>{{ $payment->expired_at->format('d M Y, H:i') }} WIB</strong>
                        </p>
                    @endif
                    @if($payment->settled_at)
                        <p class="text-xs text-emerald-700 font-semibold">
                            Dibayar pada: {{ $payment->settled_at->format('d M Y, H:i') }} WIB
                        </p>
                    @endif
                </div>

                <div class="bg-[#FAF7F2] rounded-2xl border border-[#EAE2D6] p-5 text-center space-y-3">
                    @if($payment->payment_channel === 'qris')
                        {{-- Clean SVG QR Representation --}}
                        <svg class="w-36 h-36 mx-auto bg-white p-2 rounded-xl border border-[#D8CEC0]" viewBox="0 0 100 100" fill="#1B4332">
                            <rect x="8" y="8" width="24" height="24" rx="2"/>
                            <rect x="13" y="13" width="14" height="14" fill="#FFF"/>
                            <rect x="17" y="17" width="6" height="6"/>
                            <rect x="68" y="8" width="24" height="24" rx="2"/>
                            <rect x="73" y="13" width="14" height="14" fill="#FFF"/>
                            <rect x="77" y="17" width="6" height="6"/>
                            <rect x="8" y="68" width="24" height="24" rx="2"/>
                            <rect x="13" y="73" width="14" height="14" fill="#FFF"/>
                            <rect x="17" y="77" width="6" height="6"/>
                            <rect x="40" y="10" width="8" height="8"/><rect x="52" y="16" width="8" height="8"/>
                            <rect x="40" y="40" width="18" height="18" rx="3"/><rect x="14" y="42" width="12" height="10"/>
                            <rect x="68" y="44" width="14" height="8"/><rect x="44" y="68" width="10" height="10"/>
                            <rect x="66" y="66" width="22" height="22" rx="2"/>
                        </svg>
                        <p class="text-xs text-[#5C6460]">Scan QRIS di atas melalui aplikasi Mobile Banking / E-Wallet Anda.</p>
                    @else
                        <p class="text-xs uppercase tracking-wider font-bold text-[#8C6D46]">Instruksi Transfer Otomatis</p>
                        <p class="text-xs text-[#5C6460] leading-relaxed">
                            Masukkan nomor Virtual Account <strong>{{ $payment->va_or_payment_code }}</strong> pada menu pembayaran {{ $payment->channelLabel() }} dengan nominal tepat <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>.
                        </p>
                    @endif
                </div>
            </div>

            {{-- Sandbox Payment Gateway Webhook Simulator --}}
            @if($order->payment_status === 'pending')
                <div class="mt-4 p-5 rounded-2xl bg-[#EEF5F0] border border-[#C6DEC9] space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-xs uppercase tracking-wider font-bold text-[#1B4332]">Sandbox Simulator Payment Gateway</p>
                            <p class="text-xs text-[#3D5A47]">Uji notifikasi callback payment gateway untuk memperbarui status pembayaran secara otomatis (Endpoint Webhook: <code>POST /payment-gateway/webhook</code>).</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <form method="POST" action="{{ route('payment.simulate', $order) }}">
                            @csrf
                            <input type="hidden" name="transaction_status" value="settlement">
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                Simulasikan Bayar Lunas (Settlement)
                            </button>
                        </form>

                        <form method="POST" action="{{ route('payment.simulate', $order) }}">
                            @csrf
                            <input type="hidden" name="transaction_status" value="expire">
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition cursor-pointer">
                                Simulasikan Kedaluwarsa (Expire)
                            </button>
                        </form>

                        <form method="POST" action="{{ route('payment.simulate', $order) }}">
                            @csrf
                            <input type="hidden" name="transaction_status" value="cancel">
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                                Simulasikan Batal (Cancel)
                            </button>
                        </form>
                    </div>
                </div>
            @elseif($order->payment_status === 'paid')
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-emerald-900">
                        Pembayaran telah diterima dan terverifikasi otomatis. Pesanan Anda sedang diproses oleh tim Zahra Bursa Kerudung.
                    </p>
                    <a href="{{ route('orders.invoice', $order) }}" class="px-4 py-2 rounded-xl bg-[#1B4332] text-white text-xs font-bold">
                        Cetak Invoice
                    </a>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

