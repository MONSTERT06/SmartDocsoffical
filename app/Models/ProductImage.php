<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    /**
     * Tên bảng trong database
     */
    protected $table = 'product_images';

    /**
     * Các cột được phép mass assignment
     */
    protected $fillable = [
        'product_id',
        'image_url',
        'is_thumbnail',
    ];

    /**
     * Các cột kiểu dữ liệu đặc biệt
     */
    protected $casts = [
        'is_thumbnail' => 'boolean',
    ];

    /**
     * Relationship: ProductImage thuộc về một Product
     * 
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}