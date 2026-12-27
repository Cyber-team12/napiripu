<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    public const PAID_STATUSES = ['confirmed', 'processing', 'shipped', 'delivered', 'completed'];

    protected $fillable = [
        'user_id', 'order_number', 'status', 'subtotal', 'shipping_cost',
        'discount_amount', 'total', 'shipping_name', 'shipping_phone',
        'shipping_address', 'shipping_city', 'shipping_province',
        'shipping_postal_code', 'shipping_area_id', 'shipping_courier', 'shipping_service',
        'notes', 'promotion_id', 'promotion_slot',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'subtotal' => 'integer',
            'shipping_cost' => 'integer',
            'discount_amount' => 'integer',
            'total' => 'integer',
            'promotion_slot' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Order $order): void {
            if ($order->isDirty('status') && in_array($order->status, ['cancelled', 'refunded'], true)) {
                $order->promotion_slot = null;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function hasConfirmedPayment(): bool
    {
        // Older confirmed orders may predate the separate payment record.
        return in_array($this->status, self::PAID_STATUSES, true)
            && (! $this->payment || $this->payment->status === 'paid');
    }

    public function allowedAdminStatuses(): array
    {
        if ($this->status === 'pending') {
            return ! $this->payment || $this->payment->status === 'pending' ? ['cancelled'] : [];
        }

        if (! $this->hasConfirmedPayment()) {
            return [];
        }

        return array_values(array_diff([...self::PAID_STATUSES, 'cancelled', 'refunded'], [$this->status]));
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->whereIn('orders.status', self::PAID_STATUSES)
            ->whereDoesntHave('payment', fn ($payment) => $payment->where('status', '!=', 'paid'));
    }

    public function scopeReadyToShip(Builder $query): Builder
    {
        return $query->paid()->whereIn('orders.status', ['confirmed', 'processing']);
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    /**
     * Generate a unique order number in NPR-XXXXXX format.
     */
    public static function generateOrderNumber(): string
    {
        do {
            $number = 'NPR-'.strtoupper(Str::random(6));
        } while (static::where('order_number', $number)->exists());

        return $number;
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['cancelled', 'completed']);
    }
}
