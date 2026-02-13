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
        // Get featured products (AI recommendations)
        $featured_products = Product::with(['seller', 'category', 'images'])
            ->where('status', 'active')
            ->withCount('orders')
            //->withAvg('reviews as rating_avg', 'rating')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Get all categories with product count
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get()
            ->map(function($category) {
                // Assign colors and icons to categories
                $categoryStyles = [
                    'công-nghệ-tt' => ['color' => '#145D91', 'icon' => 'fa-solid fa-laptop-code'],
                    'kinh-tế' => ['color' => '#ECC815', 'icon' => 'fa-solid fa-chart-line'],
                    'toán-lý' => ['color' => '#56A6DD', 'icon' => 'fa-solid fa-calculator'],
                    'ngoại-ngữ' => ['color' => '#10b981', 'icon' => 'fa-solid fa-language'],
                    'y-dược' => ['color' => '#ef4444', 'icon' => 'fa-solid fa-briefcase-medical'],
                    'luật' => ['color' => '#8b5cf6', 'icon' => 'fa-solid fa-gavel'],
                ];
                
                $style = $categoryStyles[$category->slug] ?? ['color' => '#145D91', 'icon' => 'fa-solid fa-folder'];
                $category->color = $style['color'];
                $category->icon = $style['icon'];
                
                return $category;
            });

        // Get platform statistics
        $stats = [
            'total_products' => Product::where('status', 'active')->count(),
            'total_users' => User::where('role', 'student')->count(),
            'total_orders' => Order::where('status', 'completed')->count(),
            'satisfaction_rate' => 95, // Can calculate from reviews
        ];

        // Get testimonials (can be from a testimonials table or hardcoded)
        $testimonials = [
            [
                'name' => 'Nguyễn Minh Tuấn',
                'school' => 'ĐHBK TP.HCM',
                'content' => 'Tài liệu rất chi tiết và đầy đủ. Đề thi được tổng hợp khoa học, có lời giải rõ ràng. Nhờ Smart-Docs mà mình đã đạt 9.5 điểm môn Giải tích!',
                'avatar' => 'https://i.pravatar.cc/100?img=12',
            ],
            [
                'name' => 'Trần Thị Mai',
                'school' => 'ĐHQG TP.HCM',
                'content' => 'Nền tảng rất tiện lợi, giao diện đẹp mắt và dễ sử dụng. Tìm kiếm tài liệu nhanh chóng. Đặc biệt là tính năng trao đổi giúp tiết kiệm chi phí rất nhiều!',
                'avatar' => 'https://i.pravatar.cc/100?img=20',
            ],
            [
                'name' => 'Lê Quang Huy',
                'school' => 'UEH',
                'content' => 'Mình đã bán được nhiều tài liệu cũ của mình trên Smart-Docs. Hệ thống thanh toán nhanh chóng, an toàn. Rất hài lòng với dịch vụ!',
                'avatar' => 'https://i.pravatar.cc/100?img=33',
            ],
        ];

        return view('index', compact(
            'featured_products',
            'categories',
            'stats',
            'testimonials'
        ));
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