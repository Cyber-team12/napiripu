<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'discount_percentage', 'discount_amount', 'min_purchase',
        'is_active', 'starts_at', 'ends_at', 'applicable_products', 'usage_limit',
        'used_count',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'discount_amount' => 'integer',
            'min_purchase' => 'integer',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope to only active promotions within their valid date range.
     */
    public function scopeActive(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query->where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now);
    }

    /**
     * Check if this promotion is currently valid.
     */
    public function isValid(): bool
    {
        $now = Carbon::now();

        return $this->is_active
            && $now->between($this->starts_at, $this->ends_at)
            && ($this->usage_limit === null || $this->used_count < $this->usage_limit);
    }
}
