<?php

namespace App\Models;

use App\Enums\PromoType;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'description', 'type', 'value', 'max_discount', 'min_subtotal',
        'usage_limit', 'starts_at', 'ends_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => PromoType::class,
            'value' => 'integer',
            'max_discount' => 'integer',
            'min_subtotal' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function setCodeAttribute(string $value): void
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    /**
     * Returns null when the promo can be used for this subtotal,
     * or a human-readable reason when it cannot.
     */
    public function rejectionReason(int $subtotal, ?Carbon $now = null): ?string
    {
        $now ??= now();

        return match (true) {
            ! $this->is_active => 'This promo code is not active.',
            $this->starts_at && $now->lt($this->starts_at) => 'This promo code is not valid yet.',
            $this->ends_at && $now->gt($this->ends_at) => 'This promo code has expired.',
            $this->usage_limit !== null && $this->used_count >= $this->usage_limit => 'This promo code has reached its usage limit.',
            $subtotal < $this->min_subtotal => 'Spend at least '.Money::format($this->min_subtotal).' to use this code.',
            default => null,
        };
    }

    public function discountFor(int $subtotal): int
    {
        $discount = $this->type === PromoType::Percent
            ? intdiv($subtotal * $this->value, 100)
            : $this->value;

        if ($this->max_discount !== null) {
            $discount = min($discount, $this->max_discount);
        }

        return min($discount, $subtotal);
    }

    public function label(): string
    {
        return $this->type === PromoType::Percent
            ? $this->value.'% off'
            : Money::format($this->value).' off';
    }
}
