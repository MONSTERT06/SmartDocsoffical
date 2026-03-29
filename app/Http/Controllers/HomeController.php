<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
{
    // Lấy sản phẩm nổi bật
    // Chú ý: Bỏ 'category' và 'images' khỏi with() vì giờ chúng là cột bình thường
    $featured_products = Product::with(['seller']) 
        ->where('status', 'available') // Migration mới dùng 'available'
        ->orderBy('created_at', 'desc')
        ->take(8)
        ->get();

    // Lấy danh mục và đếm sản phẩm
    $categories = Category::withCount('products')
        ->orderBy('name')
        ->get()
        ->map(function($category) {
            $categoryStyles = [
                'công-nghệ-tt' => ['color' => '#145D91', 'icon' => 'fa-solid fa-laptop-code'],
                'kinh-tế' => ['color' => '#ECC815', 'icon' => 'fa-solid fa-chart-line'],
                'toán-lý' => ['color' => '#56A6DD', 'icon' => 'fa-solid fa-calculator'],
                'ngoại-ngữ' => ['color' => '#10b981', 'icon' => 'fa-solid fa-language'],
                'y-dược' => ['color' => '#ef4444', 'icon' => 'fa-solid fa-briefcase-medical'],
                'luật' => ['color' => '#8b5cf6', 'icon' => 'fa-solid fa-gavel'],
            ];
            
            $slug = \Str::slug($category->name); // Tạo slug từ tên nếu chưa có
            $style = $categoryStyles[$slug] ?? ['color' => '#145D91', 'icon' => 'fa-solid fa-folder'];
            
            $category->color = $style['color'];
            $category->icon = $style['icon'];
            
            return $category;
        });

    $stats = [
        'total_products' => Product::where('status', 'available')->count(),
        'total_users' => \App\Models\User::count(),
        'total_orders' => \App\Models\Order::where('status', 'completed')->count(),
        'satisfaction_rate' => 95,
    ];

    $testimonials = [
        ['name' => 'Nguyễn Minh Tuấn', 'school' => 'ĐHBK TP.HCM', 'content' => 'Tài liệu rất chi tiết...', 'avatar' => 'https://i.pravatar.cc/100?img=12'],
        ['name' => 'Trần Thị Mai', 'school' => 'ĐHQG TP.HCM', 'content' => 'Nền tảng rất tiện lợi...', 'avatar' => 'https://i.pravatar.cc/100?img=20'],
    ];

    return view('index', compact('featured_products', 'categories', 'stats', 'testimonials'));
}
    /**
     * Show the about page
     */
    public function about()
    {
        $stats = [
            'total_products' => Product::where('status', 'active')->count(),
            'total_users' => User::where('role', 'student')->count(),
            'total_orders' => Order::where('status', 'completed')->count(),
            'satisfaction_rate' => 95,
        ];

        return view('about', compact('stats'));
    }

    /**
     * Search products
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $products = Product::with(['seller', 'category', 'images'])
            ->where('status', 'active')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->withCount('orders')
            ->withAvg('reviews as rating_avg', 'rating')
            ->paginate(12);

        return view('products.index', [
            'products' => $products,
            'search_query' => $query
        ]);
    }
}