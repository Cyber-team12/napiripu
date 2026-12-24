<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_number', 'status', 'subtotal', 'shipping_cost',
        'discount_amount', 'total', 'shipping_name', 'shipping_phone',
        'shipping_address', 'shipping_city', 'shipping_province',
        'shipping_postal_code', 'shipping_courier', 'shipping_service',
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

    /* ------------------------------------------------------------------ */
    /*  Relationships                                                     */
    /* ------------------------------------------------------------------ */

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

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    /* ------------------------------------------------------------------ */
    /*  Static Methods                                                    */
    /* ------------------------------------------------------------------ */

    /**
     * Generate a unique order number in NPR-XXXXXX format.
     */
    public static function generateOrderNumber(): string
    {
        do {
            $number = 'NPR-' . strtoupper(Str::random(6));
        } while (static::where('order_number', $number)->exists());

        return $number;
    }

    /* ------------------------------------------------------------------ */
    /*  Scopes                                                            */
    /* ------------------------------------------------------------------ */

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
