<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // =======================================================
    // TASK 4: API XUẤT DANH SÁCH SẢN PHẨM RA TRANG CHỦ & BỘ LỌC
    // =======================================================
    public function index(Request $request)
    {
        // 1. Chỉ lấy seller (User). KHÔNG lấy 'category' và 'images' vì chúng là cột thường, lấy sẽ lỗi.
        $query = Product::with(['seller'])->active();

        // 2. TÌM KIẾM THEO TÊN HOẶC MÔ TẢ
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // 3. BỘ LỌC THEO GIÁ
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // 4. BỘ LỌC THEO DANH MỤC (Nếu lọc chính xác từ sidebar)
        if ($request->filled('category')) {
            $query->where('category', $request->category);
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

        // 7. Gắn thêm các Accessor từ Model (image_url lấy từ mảng JSON)
        $products->getCollection()->transform(function ($product) {
            $product->append(['image_url', 'discount_percent', 'is_new']);
            return $product;
        });

       // Nếu là yêu cầu lấy dữ liệu thô (API/Mobile)
if ($request->wantsJson()) {
    return response()->json(['status' => true, 'data' => $products]);
}

// Nếu là người dùng vào bằng trình duyệt (Web) -> Hiện giao diện xanh mượt
return view('products.index', compact('products'));
    }

    // =======================================================
    // TASK 1: API ĐĂNG BÁN SẢN PHẨM (Upload nhiều ảnh & Lưu JSON)
    // =======================================================
    public function store(Request $request)
    {
        // 1. VALIDATE: Kiểm tra dữ liệu đầu vào khắt khe
        $request->validate([
            'name' => 'required|min:5|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120', // Mỗi ảnh tối đa 5MB
        ]);

        // Sử dụng Transaction để đảm bảo dữ liệu luôn toàn vẹn
        DB::beginTransaction();

        $imagePaths = [];
        try {
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    // Lưu vào storage/app/public/products và lấy path
                    $path = $image->store('products', 'public');
                    $imagePaths[] = $path;
                }
            }

            // 2. TẠO SẢN PHẨM
            Product::create([
                'user_id'     => Auth::id() ?? 1, // Luôn ưu tiên user đang login
                'name'        => $request->name,
                'description' => $request->description,
                'price'       => $request->price,
                'original_price' => $request->original_price,
                'category'       => $request->category_id,
                'condition'   => $request->condition ?? 'new',
                'images'      => $imagePaths, // Tự động cast sang JSON nhờ Model
                'status'      => 'available'
            ]);

            DB::commit(); // Mọi thứ OK thì mới lưu vào DB
            
            return redirect()->route('home')->with('success', 'Đăng tài liệu thành công!');

        } catch (\Exception $e) {
            DB::rollBack(); // Lỗi thì hủy bỏ hết
            
            // Xóa ảnh đã lỡ upload để tránh rác server
            foreach ($imagePaths as $path) {
                Storage::disk('public')->delete($path);
            }

            return back()->withErrors(['error' => 'Lỗi hệ thống: ' . $e->getMessage()])->withInput();
        }
    }
}