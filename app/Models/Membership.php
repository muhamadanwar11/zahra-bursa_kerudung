<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    protected $fillable = [
        'user_id',
        'member_name',
        'member_phone',
        'member_email',
        'member_address',
        'member_code',
        'status',
        'registration_source',
        'payment_status',
        'payment_amount',
        'payment_method',
        'payment_date',
        'processed_by',
        'discount_rate',
        'joined_at',
        'expires_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'discount_rate' => 'decimal:2',
            'payment_amount' => 'integer',
            'joined_at' => 'datetime',
            'expires_at' => 'datetime',
            'payment_date' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    public function displayName(): string
    {
        return $this->user?->name ?? $this->member_name ?? '-';
    }

    public function displayEmail(): ?string
    {
        return $this->user?->email ?? $this->member_email;
    }

    public function displayPhone(): ?string
    {
        return $this->user?->phone ?? $this->member_phone;
    }

    public function registrationSourceLabel(): string
    {
        return $this->registration_source === 'offline' ? 'Offline / Toko' : 'Online';
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Lunas',
            'pending' => 'Menunggu',
            'failed' => 'Gagal',
            default => ucfirst((string) $this->payment_status),
        };
    }

    public static function generateCode(): string
    {
        $year = now()->format('Y');
        $lastId = (int) (static::max('id') ?? 0) + 1;

        do {
            $code = sprintf('ZBK-%s-%04d', $year, $lastId);
            $exists = static::where('member_code', $code)->exists();
            $lastId++;
        } while ($exists);

        return $code;
    }
}

