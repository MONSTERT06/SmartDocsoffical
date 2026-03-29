<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'icon',
    ];

    /**
     * Sửa lại quan hệ: Nối bảng qua cột 'category' (chữ) thay vì 'category_id' (số)
     */
    public function products(): HasMany
    {
        // 'category' là cột ở bảng products
        // 'name' là cột ở bảng categories
        return $this->hasMany(Product::class, 'category', 'name');
    }

    /**
     * Đếm số lượng sản phẩm đang sẵn hàng (available)
     */
    public function getActiveProductsCountAttribute(): int
    {
        return $this->products()->where('status', 'available')->count();
    }
}