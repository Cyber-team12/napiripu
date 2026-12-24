<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'courier_code',
        'courier_name',
        'courier_service',
        'tracking_number',
        'biteship_order_id',
        'biteship_tracking_id',
        'tracking_url',
        'shipping_cost',
        'weight',
        'origin_postal_code',
        'destination_area_id',
        'estimated_days',
        'status',
        'shipped_at',
        'delivered_at',
        'tracking_history',
        'biteship_response',
        'notes',
    ];

    protected $hidden = [
        'biteship_response',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'integer',
            'weight' => 'integer',
            'estimated_days' => 'integer',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'tracking_history' => 'array',
            'biteship_response' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public static function sanitizeTrackingUrl(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        $cleaned = preg_replace('/([?&])environment=[^&#]*(&|$)/i', '$1', $trimmed) ?? $trimmed;
        $cleaned = rtrim($cleaned, '?&');

        return $cleaned !== '' ? $cleaned : null;
    }

    protected function trackingUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => self::sanitizeTrackingUrl($value),
            set: fn (?string $value) => self::sanitizeTrackingUrl($value),
        );
    }
}
