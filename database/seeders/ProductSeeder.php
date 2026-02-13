<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Chạy seeder để tạo dữ liệu mẫu cho bảng products
     *
     * @return void
     */
   public function run()
{
    // 1. Tắt kiểm tra khóa ngoại để có thể dọn dẹp bảng
    \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

    // 2. Xóa dữ liệu cũ (Chỉ làm 1 lần ở đầu hàm)
    DB::table('product_images')->truncate();
    DB::table('products')->truncate();
    DB::table('categories')->truncate();
    DB::table('users')->truncate();

    // 3. Bật lại kiểm tra khóa ngoại sau khi đã dọn dẹp sạch sẽ
    \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

    // 4. Tạo user mẫu (seller)
    $sellerId = DB::table('users')->insertGetId([
        'name' => 'Nguyễn Văn A',
        'email' => 'seller@student.edu.vn',
        'password' => bcrypt('password123'),
        'role' => 'seller',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // 5. Tạo danh mục mẫu
    $categories = [
        ['name' => 'Đồ công nghệ', 'slug' => 'do-cong-nghe', 'icon' => 'bi bi-laptop'],
        ['name' => 'Sách & Giáo trình', 'slug' => 'sach-giao-trinh', 'icon' => 'bi bi-book'],
        ['name' => 'Đồ gia dụng', 'slug' => 'do-gia-dung', 'icon' => 'bi bi-house-door'],
        ['name' => 'Thời trang', 'slug' => 'thoi-trang', 'icon' => 'bi bi-bag'],
    ];

    $categoryIds = [];
    foreach ($categories as $category) {
        $categoryIds[] = DB::table('categories')->insertGetId([
            'name' => $category['name'],
            'slug' => $category['slug'],
            'icon' => $category['icon'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // 6. Danh sách 8 sản phẩm mẫu
    $products = [
        [
            'name' => 'MacBook Air M1 2020 - 8GB RAM 256GB SSD',
            'description' => 'MacBook Air M1 còn mới 95%, pin chai 5%, không móp méo, full box. Lý do bán: Đã lên đời MacBook Pro.',
            'price' => 15500000,
            'original_price' => 27990000,
            'condition_percent' => 95,
            'category_id' => $categoryIds[0],
            'thumbnail' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&h=400&fit=crop',
        ],
        // ... (Bạn giữ nguyên các sản phẩm còn lại trong code của bạn ở đây)
    ];

    // 7. Lưu sản phẩm và hình ảnh vào Database
    foreach ($products as $productData) {
        $thumbnail = $productData['thumbnail'];
        unset($productData['thumbnail']);

        $productId = DB::table('products')->insertGetId([
            'seller_id' => $sellerId,
            'category_id' => $productData['category_id'],
            'name' => $productData['name'],
            'description' => $productData['description'],
            'price' => $productData['price'],
            'original_price' => $productData['original_price'],
            'condition_percent' => $productData['condition_percent'],
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('product_images')->insert([
            'product_id' => $productId,
            'image_url' => $thumbnail,
            'is_thumbnail' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    echo "✅ Đã nạp dữ liệu mẫu thành công!\n";
}
}