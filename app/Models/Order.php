<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'delivery_method',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'courier',
        'shipping_service',
        'tracking_number',
        'subtotal',
        'member_discount_rate',
        'discount_amount',
        'shipping_cost',
        'shipping_fee_amount',
        'shipping_fee_status',
        'shipping_fee_notified_at',
        'shipping_fee_paid_at',
        'shipping_fee_note',
        'total_amount',
        'member_code_used',
        'status',
        'payment_status',
        'notes',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'member_discount_rate' => 'decimal:2',
            'discount_amount' => 'integer',
            'shipping_cost' => 'integer',
            'shipping_fee_amount' => 'integer',
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
            'shipping_fee_notified_at' => 'datetime',
            'shipping_fee_paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $countToday = static::whereDate('created_at', now()->toDateString())->count() + 1;

        do {
            $number = sprintf('INV-ZBK-%s-%04d', $date, $countToday);
            $exists = static::where('order_number', $number)->exists();
            $countToday++;
        } while ($exists);

        return $number;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_payment' => 'Menunggu Pembayaran Produk',
            'awaiting_shipping_fee' => 'Menunggu Informasi Ongkir',
            'awaiting_shipping_payment' => 'Menunggu Pembayaran Ongkir',
            'shipping_fee_confirmed' => 'Pembayaran Ongkir Dikonfirmasi',
            'processing' => 'Sedang Diproses',
            'ready_for_pickup' => 'Siap Diambil',
            'shipped' => 'Dalam Pengiriman',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Lunas',
            'pending' => 'Menunggu Pembayaran',
            'unpaid' => 'Belum Dibayar',
            'failed' => 'Gagal',
            'expired' => 'Kedaluwarsa',
            'refunded' => 'Dikembalikan',
            default => ucfirst($this->payment_status),
        };
    }

    public function shippingFeeStatusLabel(): string
    {
        return match ($this->shipping_fee_status) {
            'not_applicable' => 'Tidak Berlaku',
            'uninformed' => 'Belum Diinformasikan',
            'waiting_payment' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'cancelled' => 'Dibatalkan',
            default => ucfirst((string) $this->shipping_fee_status),
        };
    }

    public function isPickup(): bool
    {
        return $this->delivery_method === 'pickup';
    }

    public function isShipping(): bool
    {
        return $this->delivery_method === 'shipping';
    }

    public function canInputTrackingNumber(): bool
    {
        return $this->isShipping()
            && $this->payment_status === 'paid'
            && $this->shipping_fee_status === 'paid';
    }
}

