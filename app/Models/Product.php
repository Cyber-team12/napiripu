<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price', 'sale_price', 'original_price',
        'stock', 'low_stock_threshold', 'sku', 'images', 'thumbnail', 'status',
        'is_featured', 'is_flash_sale', 'flash_sale_ends_at', 'weight', 'dimensions',
        'variants', 'tags', 'sold_count', 'view_count', 'rating_avg', 'rating_count',
        'group_name', 'variant', 'badge', 'rating', 'is_active', 'is_preorder',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'sale_price' => 'integer',
            'original_price' => 'integer',
            'is_active' => 'boolean',
            'is_preorder' => 'boolean',
            'is_featured' => 'boolean',
            'is_flash_sale' => 'boolean',
            'images' => 'array',
            'variants' => 'array',
            'tags' => 'array',
            'rating' => 'decimal:1',
            'rating_avg' => 'decimal:1',
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  Relationships                                                     */
    /* ------------------------------------------------------------------ */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /* ------------------------------------------------------------------ */
    /*  Accessors                                                         */
    /* ------------------------------------------------------------------ */

    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp ' . number_format($this->price, 0, ',', '.'),
        );
    }

    protected function discountPercentage(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->original_price
                ? round((($this->original_price - $this->price) / $this->original_price) * 100)
                : 0,
        );
    }

    protected function isLowStock(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock > 0 && $this->stock <= 15,
        );
    }

    protected function isOutOfStock(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock === 0,
        );
    }

    /* ------------------------------------------------------------------ */
    /*  Scopes                                                            */
    /* ------------------------------------------------------------------ */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByGroup(Builder $query, string $groupName): Builder
    {
        return $query->where('group_name', $groupName);
    }
}
