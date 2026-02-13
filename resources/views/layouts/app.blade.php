<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'smartdocs - Nền tảng trao đổi tài liệu sinh viên')</title>
    
    <!-- Fonts - Outfit & Lexend -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Lexend:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/typography.css') }}">
    @stack('styles')
</head>
<body>

    <!-- Navbar - Yale Blue Background -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <!-- Logo - Jonquil Yellow on Yale Blue -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-logo">smartdocs</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Main Navigation -->
                <ul class="navbar-nav mx-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            Tài liệu số
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index', ['type' => 'physical']) }}">
                            Sách cũ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('exchange.index') }}">
                            Trao đổi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">
                            Về chúng tôi
                        </a>
                    </li>
                </ul>
                
                <!-- Right Side Navigation -->
                <ul class="navbar-nav align-items-center ms-auto">
                    <!-- Shopping Cart -->
                    <li class="nav-item position-relative me-3">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="fa-solid fa-cart-shopping" style="font-size: 1.3rem;"></i>
                            @auth
                                @php
                                    $cartCount = \App\Models\OrderItem::whereHas('order', function($q) {
                                        $q->where('buyer_id', auth()->id())
                                          ->where('status', 'pending');
                                    })->sum('quantity');
                                @endphp
                                @if($cartCount > 0)
                                    <span class="cart-badge">{{ $cartCount }}</span>
                                @endif
                            @else
                                <span class="cart-badge" style="display: none;">0</span>
                            @endauth
                        </a>
                    </li>
                    
                    @auth
                    <!-- User Dropdown Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" 
                                     alt="Avatar" 
                                     class="rounded-circle me-2" 
                                     width="36" 
                                     height="36"
                                     style="border: 2px solid var(--jonquil);">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ECC815&color=162326&bold=true" 
                                     alt="Avatar" 
                                     class="rounded-circle me-2" 
                                     width="36" 
                                     height="36"
                                     style="border: 2px solid var(--jonquil);">
                            @endif
                            <span class="d-none d-lg-inline fw-bold">{{ Str::limit(auth()->user()->name, 15) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="border: 2px solid var(--carolina-blue);">
                            <!-- Wallet Balance -->
                            <li class="dropdown-item-text" style="background: rgba(20, 93, 145, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Số dư ví</small>
                                        <strong class="text-yale-blue" style="font-size: 1.1rem; font-family: 'Lexend', sans-serif;">
                                            {{ number_format(auth()->user()->wallet_balance, 0, ',', '.') }}đ
                                        </strong>
                                    </div>
                                    <i class="fa-solid fa-wallet text-jonquil" style="font-size: 1.5rem;"></i>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            
                            <!-- Menu Items -->
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-gauge me-2 text-yale-blue"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fa-solid fa-user me-2 text-yale-blue"></i>Hồ sơ
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="fa-solid fa-shopping-bag me-2 text-yale-blue"></i>Đơn hàng
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard.my-documents') }}">
                                    <i class="fa-solid fa-file-lines me-2 text-yale-blue"></i>Tài liệu của tôi
                                </a>
                            </li>
                            
                            @if(auth()->user()->role === 'admin')
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="fa-solid fa-shield-halved me-2" style="color: #ef4444;"></i>
                                    <strong>Admin Panel</strong>
                                </a>
                            </li>
                            @endif
                            
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- Upload Button -->
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary" href="{{ route('products.create') }}">
                            <i class="fa-solid fa-plus me-2"></i>Đăng bán
                        </a>
                    </li>
                    
                    @else
                    <!-- Guest Buttons -->
                    <li class="nav-item me-2">
                        <a class="btn btn-secondary" href="{{ route('login') }}">
                            Đăng nhập
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="{{ route('register') }}">
                            <i class="fa-solid fa-user-plus me-2"></i>Đăng ký
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="alert alert-dismissible fade show m-0" role="alert" 
         style="background: var(--jonquil); color: var(--text-dark); border: none; border-radius: 0; border-bottom: 3px solid var(--yale-blue);">
        <div class="container d-flex align-items-center justify-content-between">
            <div>
                <i class="fa-solid fa-check-circle me-2"></i>
                <strong>{{ session('success') }}</strong>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: brightness(0);"></button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-dismissible fade show m-0" role="alert" 
         style="background: #ef4444; color: white; border: none; border-radius: 0;">
        <div class="container d-flex align-items-center justify-content-between">
            <div>
                <i class="fa-solid fa-exclamation-circle me-2"></i>
                <strong>{{ session('error') }}</strong>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-dismissible fade show m-0" role="alert" 
         style="background: #ef4444; color: white; border: none; border-radius: 0;">
        <div class="container">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <i class="fa-solid fa-exclamation-triangle me-2"></i>
                    <strong>Có lỗi xảy ra:</strong>
                    <ul class="mb-0 mt-2 ps-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer - Yale Blue Background -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <!-- Brand Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="mb-4">
                        <span class="brand-logo d-block mb-3">smartdocs</span>
                        <p class="mb-4" style="color: rgba(255, 255, 255, 0.8); line-height: 1.8;">
                            Nền tảng trao đổi tài liệu học tập hàng đầu dành cho sinh viên Việt Nam. 
                            Kết nối tri thức, chia sẻ tương lai.
                        </p>
                    </div>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" aria-label="Twitter">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Sản phẩm</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('products.index') }}">Tài liệu số</a></li>
                        <li><a href="{{ route('products.index', ['type' => 'physical']) }}">Sách cũ</a></li>
                        <li><a href="{{ route('exchange.index') }}">Trao đổi</a></li>
                        <li><a href="#">Khuyến mãi</a></li>
                    </ul>
                </div>
                
                <!-- Support -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Hỗ trợ</h6>
                    <ul class="footer-links">
                        <li><a href="#">Hướng dẫn sử dụng</a></li>
                        <li><a href="#">Câu hỏi thường gặp</a></li>
                        <li><a href="#">Chính sách</a></li>
                        <li><a href="#">Liên hệ</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="fw-bold mb-3">Đăng ký nhận tin</h6>
                    <p class="mb-3" style="color: rgba(255, 255, 255, 0.8); font-size: 0.95rem;">
                        Nhận thông báo về tài liệu mới và ưu đãi đặc biệt
                    </p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="email" 
                                   name="email" 
                                   class="form-control" 
                                   placeholder="Email của bạn" 
                                   required
                                   style="border: 2px solid var(--carolina-blue); padding: 12px 20px;">
                            <button class="btn btn-primary" type="submit" style="padding: 12px 24px;">
                                <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.2); border-width: 2px;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0" style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem;">
                        © 2026 <strong style="color: var(--jonquil);">smartdocs</strong>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <a href="#" class="me-3" style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; text-decoration: none;">Điều khoản</a>
                    <a href="#" class="me-3" style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; text-decoration: none;">Bảo mật</a>
                    <a href="#" style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; text-decoration: none;">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Back to top button
        const backToTopBtn = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });
        
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Navbar scroll effect
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>