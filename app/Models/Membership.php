<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    protected $fillable = [
        'user_id',
        'member_code',
        'status',
        'discount_rate',
        'joined_at',
        'expires_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'discount_rate' => 'decimal:2',
            'joined_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

