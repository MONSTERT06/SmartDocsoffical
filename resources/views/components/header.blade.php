{{-- resources/views/components/header.blade.php --}}
{{-- ĐỒNG BỘ 100% VỚI smartdocs-brand.css & typography-system.css --}}

<header class="header-v3">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" style="background-color: var(--yale-blue); border-bottom: 2px solid var(--carolina-blue);">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-logo" style="color: var(--jonquil); font-family: 'Outfit', sans-serif; font-weight: 900; font-size: 1.85rem; letter-spacing: -1.5px;">smartdocs</span>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">Tài liệu số</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('products.index', ['type' => 'physical']) }}">Sách cũ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('exchange.index') }}">Trao đổi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('about') }}">Giới thiệu</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    <form action="{{ route('products.search') }}" class="d-none d-xl-flex position-relative">
                        <input class="form-control rounded-pill border-0 ps-4 shadow-none" type="search" placeholder="Tìm tài liệu..." style="width: 180px; font-size: 0.9rem;">
                        <button class="btn position-absolute end-0 top-0 border-0 text-yale-blue" type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>

                    <a class="nav-link position-relative px-2" href="{{ route('cart.index') }}">
                        <i class="fa-solid fa-cart-shopping fs-5"></i>
                        @auth
                            @php
                                $cartCount = \App\Models\OrderItem::whereHas('order', function($q) {
                                    $q->where('buyer_id', auth()->id())->where('status', 'pending');
                                })->sum('quantity');
                            @endphp
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--jonquil); color: var(--dark-jungle-green); font-size: 0.65rem;">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        @endauth
                    </a>
                    
                    @auth
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 border-0" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=ECC815&color=162326&bold=true' }}" 
                                 class="rounded-circle border border-2 border-warning" width="34" height="34">
                            <span class="d-none d-lg-inline fw-bold small text-white">{{ Str::limit(auth()->user()->name, 12) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-0 overflow-hidden" style="min-width: 240px; border-radius: 12px;">
                            <li class="p-3 border-bottom" style="background-color: #f8f9fa;">
                                <small class="text-muted d-block mb-1">Số dư khả dụng</small>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fw-bold text-yale-blue fs-5">{{ number_format(auth()->user()->wallet_balance, 0, ',', '.') }}đ</span>
                                    <i class="fa-solid fa-wallet text-jonquil fs-4"></i>
                                </div>
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge-high me-2 text-muted"></i> Dashboard</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="fa-solid fa-user-gear me-2 text-muted"></i> Hồ sơ</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('orders.index') }}"><i class="fa-solid fa-basket-shopping me-2 text-muted"></i> Đơn hàng</a></li>
                            <li><hr class="dropdown-divider m-0"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger fw-bold"><i class="fa-solid fa-power-off me-2"></i> Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    
                    <a class="btn btn-warning rounded-pill px-4 fw-bold text-dark shadow-sm d-none d-md-block" href="{{ route('products.create') }}" style="background-color: var(--jonquil); border: none;">
                        <i class="fa-solid fa-plus me-1"></i> Đăng bán
                    </a>
                    
                    @else
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-light btn-sm rounded-pill px-3 fw-bold" href="{{ route('login') }}">Đăng nhập</a>
                        <a class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark" href="{{ route('register') }}" style="background-color: var(--jonquil); border: none;">Đăng ký</a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<style>
    /* Typography & Effects Sync */
    .nav-link { 
        font-family: 'Be Vietnam Pro', sans-serif;
        font-weight: 600 !important;
        transition: all 0.2s ease;
    }
    .nav-link:hover { color: var(--jonquil) !important; }
    .nav-link.active { color: var(--jonquil) !important; position: relative; }
    
    .hover-jonquil:hover { color: var(--jonquil) !important; }
    .dropdown-item { font-size: 0.9rem; font-weight: 500; transition: 0.2s; }
    .dropdown-item:hover { background-color: rgba(20, 93, 145, 0.05); color: var(--yale-blue); padding-left: 1.5rem; }
    
    /* Custom Scroll Effect */
    .header-v3 .navbar { transition: all 0.3s ease; }
    .header-v3 .navbar.scrolled { padding: 0.5rem 0; background-color: rgba(20, 93, 145, 0.98) !important; backdrop-filter: blur(10px); }
</style>