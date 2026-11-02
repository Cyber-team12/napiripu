<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'product_name', 'price', 'product_price', 'quantity', 'variant_options', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'product_price' => 'integer',
            'subtotal' => 'integer',
            'variant_options' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
