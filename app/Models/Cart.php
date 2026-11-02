<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Calculate the total price of all items in the cart.
     */
    public function totalPrice(): int
    {
        return $this->cartItems->sum(fn (CartItem $item) => $item->product->price * $item->quantity);
    }

    /**
     * Calculate the total weight of all items in the cart.
     */
    public function totalWeight(): int
    {
        return $this->cartItems->sum(fn (CartItem $item) => ($item->product->weight ?? 0) * $item->quantity);
    }

    /**
     * Get the total quantity of all items in the cart.
     */
    public function itemCount(): int
    {
        return $this->cartItems->sum('quantity');
    }
}
