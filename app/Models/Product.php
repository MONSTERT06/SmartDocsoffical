<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Cho phép lưu nhanh tất cả các trường
    protected $guarded = [];

    protected $casts = [
        'images' => 'array',      // QUAN TRỌNG: Để Laravel tự biến JSON thành Mảng khi dùng
        'price' => 'decimal:0',
      'original_price' => 'decimal:0',
    ];

    /**
     * Kết nối với người dùng (Dùng user_id thay cho seller_id cũ)
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Vì bạn ông dùng cột 'category' dạng chuỗi trực tiếp trong bảng products,
     * nên quan hệ này sẽ nối dựa trên Tên danh mục thay vì ID.
     */
    public function category_relation()
    {
        return $this->belongsTo(Category::class, 'category', 'name');
    }

    /**
     * Hàm lấy ảnh đại diện: Lấy cái ảnh đầu tiên trong mảng JSON
     */
    public function getImageUrlAttribute()
    {
        if ($this->images && is_array($this->images) && count($this->images) > 0) {
            return asset('storage/' . $this->images[0]);
        }
        return asset('images/default-product.png');
    }
    /**
     * Định dạng giá bán: 50.000 VNĐ
     */
    public function getFormattedPriceAttribute() 
    {
        return number_format($this->price, 0, ',', '.') . ' VNĐ';
    }

    /**
     * Định dạng giá gốc để gạch đi (nếu có)
     */
    public function getFormattedOriginalPriceAttribute() 
    {
        return $this->original_price ? number_format($this->original_price, 0, ',', '.') . ' VNĐ' : null;
    }

    /**
     * Logic đếm đơn hàng (giữ lại nếu cần)
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items');
    }

    /**
     * Scope lấy sản phẩm đang sẵn hàng
     */
    public function scopeActive($query)
    {
        // migration mới dùng 'available' thay cho 'active'
        return $query->where('status', 'available');
    }
}