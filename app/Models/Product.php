<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'description',
        'price',
        'original_price',
        'condition_percent',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:0',
        'original_price' => 'decimal:0',
        'condition_percent' => 'integer',
    ];

    /**
     * Get the seller (user) who owns this product
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Get the category of this product
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all images for this product
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Get the thumbnail image
     */
    public function thumbnail()
    {
        return $this->hasOne(ProductImage::class)->where('is_thumbnail', 1);
    }

    /**
     * Get all order items (for counting orders)
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get all orders through order_items
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    /**
     * Get reviews for this product (if you have reviews table)
     */
    //public function reviews()
    //{
    //    return $this->hasMany(Review::class);
    //}

    /**
     * Scope: Active products only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Digital products
     */
    public function scopeDigital($query)
    {
        return $query->whereHas('category', function($q) {
            $q->where('slug', 'digital');
        });
    }

    /**
     * Scope: Physical products
     */
    public function scopePhysical($query)
    {
        return $query->whereHas('category', function($q) {
            $q->where('slug', 'physical');
        });
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentAttribute()
    {
        if ($this->original_price && $this->original_price > $this->price) {
            return round((($this->original_price - $this->price) / $this->original_price) * 100);
        }
        return 0;
    }

    /**
     * Check if product is new (within 7 days)
     */
    public function getIsNewAttribute()
    {
        return $this->created_at->diffInDays(now()) <= 7;
    }

    /**
     * Check if product is hot (many orders)
     */
    public function getIsHotAttribute()
    {
        return $this->orderItems()->count() > 100;
    }
    public function getImageUrlAttribute()
{
    // Ưu tiên lấy ảnh thumbnail, nếu không có thì lấy ảnh đầu tiên
    $image = $this->thumbnail ?? $this->images->first();
    return $image ? asset('storage/' . $image->image_url) : asset('images/default-product.png');
}
}
