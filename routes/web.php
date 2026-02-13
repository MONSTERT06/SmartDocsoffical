<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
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

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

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