<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/search', [HomeController::class, 'search'])->name('products.search');


// Products Routes
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create')->middleware('auth');
    Route::post('/', [ProductController::class, 'store'])->name('store')->middleware('auth');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit')->middleware('auth');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update')->middleware('auth');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy')->middleware('auth');
});

// Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::put('/{item}', [CartController::class, 'update'])->name('update');
    Route::delete('/{item}', [CartController::class, 'remove'])->name('remove');
    Route::post('/apply-voucher', [CartController::class, 'applyVoucher'])->name('apply-voucher');
});

// Checkout Routes
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('/checkout/process', [OrderController::class, 'process'])->name('checkout.process')->middleware('auth');

// Order Routes
Route::prefix('orders')->name('orders.')->middleware('auth')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
    Route::post('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    Route::get('/{order}/download', [OrderController::class, 'download'])->name('download');
});

// Exchange Routes
Route::prefix('exchange')->name('exchange.')->group(function () {
    Route::get('/', [ExchangeController::class, 'index'])->name('index');
    Route::post('/', [ExchangeController::class, 'store'])->name('store')->middleware('auth');
    Route::post('/{exchange}/accept', [ExchangeController::class, 'accept'])->name('accept')->middleware('auth');
    Route::post('/{exchange}/reject', [ExchangeController::class, 'reject'])->name('reject')->middleware('auth');
});

// User Dashboard Routes
Route::prefix('dashboard')->name('dashboard.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/my-documents', [DashboardController::class, 'myDocuments'])->name('my-documents');
    Route::get('/earnings', [DashboardController::class, 'earnings'])->name('earnings');
    Route::post('/withdraw', [DashboardController::class, 'withdraw'])->name('withdraw');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});

// Newsletter Subscription
Route::post('/newsletter/subscribe', function(\Illuminate\Http\Request $request) {
    // Store email in database or send to mailing service
    return back()->with('success', 'Đăng ký nhận tin thành công!');
})->name('newsletter.subscribe');

// Quick Links
Route::get('/dashboard', function() {
    return redirect()->route('dashboard.index');
})->middleware('auth')->name('dashboard');

Route::get('/profile/edit', function() {
    return redirect()->route('dashboard.profile');
})->middleware('auth')->name('profile.edit');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// --- KHU VỰC CẦN BẢO VỆ NGHIÊM NGẶT ---

// 1. Cửa dành riêng cho Admin (Phải đăng nhập VÀ có quyền admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return "Chào mừng sếp Admin! Khu vực này an toàn tuyệt đối.";
    });
});

// 2. Cửa dành riêng cho Seller (Phải đăng nhập VÀ có quyền seller)
Route::middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/seller/dashboard', function () {
        return "Khu vực quản lý cửa hàng của Seller!";
    });
});