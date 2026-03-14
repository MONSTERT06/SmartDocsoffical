<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    
    // 1. Tạo 10 tài khoản sinh viên giả
    \App\Models\User::factory(10)->create();

    // 2. Tạo 5 danh mục và 50 bài đăng đồ cũ 
    // (Bỏ dấu // ở đầu 2 dòng dưới nếu project của ông đã được code sẵn file Factory cho tụi nó)
    // \App\Models\Category::factory(5)->create();
    // \App\Models\Product::factory(50)->create();

    }
}
