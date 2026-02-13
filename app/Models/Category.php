<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * Tên bảng trong database
     */
    protected $table = 'categories';

    /**
     * Các cột được phép mass assignment
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
    ];

    /**
     * Relationship: Category có nhiều Product
     * 
     * @return HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Đếm số lượng sản phẩm active trong category
     * 
     * @return int
     */
    public function getActiveProductsCountAttribute(): int
    {
        return $this->products()->where('status', 'active')->count();
    }
}