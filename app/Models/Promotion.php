<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
        'value',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'usage_count',
        'per_user_limit',
        'starts_at',
        'ends_at',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'min_purchase' => 'integer',
            'max_discount' => 'integer',
            'usage_limit' => 'integer',
            'usage_count' => 'integer',
            'per_user_limit' => 'integer',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope to active promotions within their optional date range.
     */
    public function scopeActive(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    /**
     * Check whether this promotion is currently active and within quota limits.
     */
    public function isValid(?int $userId = null): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = Carbon::now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }
        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }
        if ($this->usage_limit !== null && $this->usage_count >= $this->usage_limit) {
            return false;
        }

        if ($userId !== null && $this->per_user_limit > 0) {
            $userUses = $this->orders()
                ->where('user_id', $userId)
                ->where('status', '!=', 'cancelled')
                ->count();

            if ($userUses >= $this->per_user_limit) {
                return false;
            }
        }

        return true;
    }

    /**
     * Calculate discount amount applicable for a cart subtotal and shipping cost.
     */
    public function calculateDiscount(int $subtotal, int $shippingCost = 0): int
    {
        if ($subtotal < (int) $this->min_purchase) {
            return 0;
        }

        $discount = match ($this->type) {
            'percentage' => (int) min(
                round($subtotal * (int) $this->value / 100),
                $this->max_discount ?? PHP_INT_MAX
            ),
            'fixed' => (int) $this->value,
            'free_shipping' => (int) $this->value > 0
                ? min($shippingCost, (int) $this->value)
                : $shippingCost,
            'bundle' => (int) $this->value,
            default => 0,
        };

        $cap = $this->type === 'free_shipping' ? ($subtotal + $shippingCost) : $subtotal;

        return max(0, min($discount, $cap));
    }
}
