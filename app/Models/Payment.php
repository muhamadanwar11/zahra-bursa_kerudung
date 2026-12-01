<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'gateway_provider',
        'payment_reference',
        'payment_channel',
        'va_or_payment_code',
        'amount',
        'transaction_status',
        'snap_token',
        'payload_request',
        'payload_callback',
        'expired_at',
        'settled_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'payload_request' => 'array',
            'payload_callback' => 'array',
            'expired_at' => 'datetime',
            'settled_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function channelLabel(): string
    {
        return match ($this->payment_channel) {
            'va_bca' => 'Virtual Account BCA',
            'va_bni' => 'Virtual Account BNI',
            'va_bri' => 'Virtual Account BRI',
            'va_mandiri' => 'Mandiri Bill / VA',
            'qris' => 'QRIS (Semua E-Wallet & Mobile Banking)',
            'gopay' => 'GoPay',
            'dana' => 'DANA',
            'credit_card' => 'Kartu Kredit / Debit',
            default => strtoupper(str_replace('_', ' ', $this->payment_channel)),
        };
    }
}

