<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAddress extends Model
{
    protected $fillable = [
        'user_id', 'label', 'recipient_name', 'phone', 'province', 'city', 'district',
        'village', 'postal_code', 'street_name', 'house_number', 'rt_rw', 'block_detail',
        'courier_note', 'is_default',
    ];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->street_name,
            $this->house_number ? 'No. ' . $this->house_number : null,
            $this->rt_rw ? 'RT/RW ' . $this->rt_rw : null,
            $this->block_detail,
            $this->village ? 'Kel/Desa ' . $this->village : null,
            $this->district ? 'Kec. ' . $this->district : null,
            $this->city,
            $this->province,
            $this->postal_code,
        ]);

        return implode(', ', $parts);
    }
}
