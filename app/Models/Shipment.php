<?php

namespace App\Models;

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
}
