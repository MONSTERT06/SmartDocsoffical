<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Liên kết với người bán
            $table->string('name'); // Tên món đồ sinh viên bán
            $table->text('description')->nullable(); // Mô tả chi tiết
            $table->decimal('price', 12, 2); // Giá tiền
            $table->enum('condition', ['new', 'used']); // Tình trạng: cũ/mới
            $table->string('category'); // Danh mục (VD: Giáo trình, Đồ điện tử,...)
            $table->json('images')->nullable(); // Lưu đường dẫn nhiều file ảnh
            $table->enum('status', ['available', 'booked', 'sold'])->default('available'); // Trạng thái để làm tính năng Đặt chỗ sau này
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
