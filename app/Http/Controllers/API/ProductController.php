<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // =======================================================
    // TASK 4: API XUẤT DANH SÁCH SẢN PHẨM RA TRANG CHỦ & BỘ LỌC
    // =======================================================
    public function index(Request $request)
    {
        // 1. Lấy sản phẩm đang "active" (dùng scopeActive trong Model của bạn), kèm danh mục và ảnh
        $query = Product::with(['category', 'images'])->active();

        // 2. TÌM KIẾM THEO TÊN (VD: Gõ "chuột", "bàn phím")
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 3. BỘ LỌC THEO GIÁ
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // 4. BỘ LỌC THEO ĐỘ MỚI (Dựa vào cột condition_percent của bạn)
        if ($request->has('min_condition')) {
            $query->where('condition_percent', '>=', $request->min_condition);
        }

        // 5. SẮP XẾP
        $sort = $request->get('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        // 6. PHÂN TRANG (12 món/trang)
        $products = $query->paginate(12);

        // 7. Gắn thêm link ảnh và các thuộc tính bạn đã định nghĩa trong Model
        $products->getCollection()->transform(function ($product) {
            $product->append('image_url');
            $product->append('discount_percent');
            $product->append('is_new');
            return $product;
        });

        return response()->json([
            'status' => true,
            'message' => 'Lấy danh sách sản phẩm thành công',
            'data' => $products
        ], 200);
    }

    // =======================================================
    // TASK 1: API ĐĂNG BÁN SẢN PHẨM (Mới tạo khung cơ bản)
    // =======================================================
    // =======================================================
    // TASK 1: API ĐĂNG BÁN SẢN PHẨM (Upload nhiều ảnh)
    // =======================================================
    public function store(Request $request)
    {
        // 1. Kiểm tra dữ liệu (Bắt buộc phải có mảng ảnh đi kèm)
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id', 
            'condition_percent' => 'required|integer|min:1|max:100',
            'description' => 'nullable|string',
            'images' => 'required|array', // Phải là một mảng chứa file
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048' // Tối đa 2MB/ảnh
        ]);

        // 2. Lưu thông tin cơ bản của sản phẩm vào DB trước
        $product = Product::create([
            'seller_id' => Auth::id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'condition_percent' => $request->condition_percent,
            'status' => 'active'
        ]);

        // 3. Xử lý lô hàng file ảnh
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                // Lưu ảnh vào ổ cứng máy chủ (thư mục storage/app/public/products)
                $path = $image->store('products', 'public');

                // Ghi đường dẫn vào bảng product_images
                \App\Models\ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $path,
                    'is_thumbnail' => $index === 0 ? 1 : 0 // Mặc định ảnh đầu tiên sẽ làm ảnh đại diện (thumbnail)
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Đăng bán sản phẩm kèm ảnh thành công!',
            'data' => $product->load('images') // Trả về thông tin món đồ kèm theo danh sách ảnh vừa up
        ], 201);
    }
}