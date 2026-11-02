<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'courier_code', 'courier_service', 'tracking_number', 'shipping_cost',
        'estimated_days', 'status', 'shipped_at', 'delivered_at', 'tracking_history', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'integer',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'biteship_response' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
