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

    {{-- ============================================
         SỬ DỤNG HEADER COMPONENT
         Cú pháp: <x-header />
         ============================================ --}}
    <x-header />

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

    {{-- ============================================
         SỬ DỤNG FOOTER COMPONENT
         Cú pháp: <x-footer />
         ============================================ --}}
    <x-footer />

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

{{-- 
============================================
HƯỚNG DẪN SỬ DỤNG COMPONENTS
============================================

1. HEADER COMPONENT:
   - Tự động hiển thị navbar với logo, menu, cart, user dropdown
   - Không cần truyền data
   - Cú pháp: <x-header />

2. FOOTER COMPONENT:
   - Tự động hiển thị footer với links, newsletter, social
   - Không cần truyền data
   - Cú pháp: <x-footer />

3. PRODUCT CARD COMPONENT:
   - Cần truyền $product object
   - Cú pháp: <x-product-card :product="$product" />
   - Hoặc loop: @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach

============================================
--}}
