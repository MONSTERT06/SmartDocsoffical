@extends('layouts.app')

@section('title', 'Trang chủ - SMART-DOCS')

@section('content')

<!-- Hero Section - Yale Blue Background -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <!-- Hero Content -->
            <div class="col-lg-7">
                <!-- Badge -->
                <div class="hero-badge mb-4">
                    <i class="fa-solid fa-sparkles me-2"></i>SinhVien-Powered Platform
                </div>
                
                <!-- Main Heading -->
                <h1 class="hero-title">
                    Tri thức <span class="text-accent">sẻ chia</span>,<br>
                    Tương lai <span class="text-accent">bền vững</span>
                </h1>
                
                <!-- Subtitle -->
                <p class="hero-subtitle">
                    Nền tảng mua bán & trao đổi tài liệu học tập dành riêng cho 
                    cộng đồng sinh viên Việt Nam. Kết nối tri thức, tiết kiệm chi phí.
                </p>
                
                <!-- Search Bar -->
                <form action="{{ route('products.search') }}" method="GET" class="search-bar-hero mb-4">
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-white ps-4">
                            <i class="fa-solid fa-magnifying-glass" style="color: var(--yale-blue); font-size: 1.2rem;"></i>
                        </span>
                        <input type="text" 
                               name="q" 
                               class="form-control border-0" 
                               placeholder="Tìm giáo trình, đề thi, ghi chú, sách cũ..." 
                               value="{{ request('q') }}">
                        <button class="btn btn-primary" type="submit">
                            Tìm kiếm <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>

                <!-- Quick Stats -->
                <div class="row hero-stats">
                    <div class="col-4 text-center">
                        <h3 class="counter" data-target="{{ $stats['total_products'] ?? 12500 }}">0</h3>
                        <p>Tài liệu</p>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="counter" data-target="{{ $stats['total_users'] ?? 8300 }}">0</h3>
                        <p>Người dùng</p>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="counter" data-target="{{ $stats['satisfaction_rate'] ?? 95 }}">0</h3>
                        <p>% Hài lòng</p>
                    </div>
                </div>
            </div>
            
            <!-- Hero Illustration -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="position-relative" style="z-index: 10;">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80" 
                         alt="Students" 
                         class="img-fluid rounded-4 shadow-aero"
                         style="border: 4px solid var(--carolina-blue);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="row g-4">
            <!-- Feature 1 -->
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Tài liệu số</h5>
                    <p class="text-muted">
                        PDF, DOCX - Thanh toán và tải về ngay lập tức. 
                        Hơn 10,000+ tài liệu chất lượng cao.
                    </p>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Sách giáo trình</h5>
                    <p class="text-muted">
                        Giao dịch trực tiếp O2O, kiểm tra tình trạng. 
                        Tiết kiệm và bền vững với môi trường.
                    </p>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-repeat"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Trao đổi (Barter)</h5>
                    <p class="text-muted">
                        Đổi tài liệu với nhau, không cần dùng tiền. 
                        Cộng đồng chia sẻ tri thức.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AI Recommendations Section -->
<section class="container my-5 py-5">
    <div class="section-header">
        <div class="section-badge">
            <i class="fa-solid fa-wand-magic-sparkles me-2"></i>AI Recommendations
        </div>
        <h2>Tài liệu được gợi ý cho bạn</h2>
        <p>
            @auth
                Dựa trên chuyên ngành và lịch sử xem của bạn
            @else
                Đăng nhập để nhận gợi ý cá nhân hóa từ AI
            @endauth
        </p>
    </div>

    <div class="row g-4">
        @forelse($featured_products as $product)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="doc-card">
                <!-- Card Image -->
                <div class="doc-card-image">
                    @if($product->images->isNotEmpty())
                        <span class="badge-type">
                            {{ $product->category->slug === 'digital' ? 'PDF' : 'Sách Giấy' }}
                        </span>
                        
                        @if($product->created_at->diffInDays(now()) < 7)
                            <span class="badge-hot">MỚI</span>
                        @elseif($product->orders_count > 100)
                            <span class="badge-hot">HOT</span>
                        @endif
                        
                        <img src="{{ asset('storage/' . $product->images->where('is_thumbnail', 1)->first()->image_url) }}" 
                             alt="{{ $product->name }}" 
                             onerror="this.src='https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=400&q=80'">
                    @else
                        <img src="https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=400&q=80" 
                             alt="{{ $product->name }}">
                    @endif
                    
                    <!-- Hover Overlay -->
                    <div class="card-overlay">
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-light rounded-pill">
                            <i class="fa-solid fa-eye me-2"></i>Xem chi tiết
                        </a>
                    </div>
                </div>
                
                <!-- Card Body -->
                <div class="doc-card-body">
                    <h6 class="doc-title">
                        <a href="{{ route('products.show', $product->id) }}">
                            {{ Str::limit($product->name, 55) }}
                        </a>
                    </h6>
                    
                    <p class="doc-author">
                        <i class="fa-solid fa-user-circle"></i> 
                        {{ Str::limit($product->seller->name, 20) }}
                    </p>
                    
                    <div class="doc-stats">
                        <span>
                            <i class="fa-solid fa-download"></i> 
                            {{ number_format($product->orders_count ?? 0) }}
                        </span>
                        <span>
                            <i class="fa-solid fa-star"></i> 
                            {{ number_format($product->rating_avg ?? 4.8, 1) }}
                        </span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="doc-price">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                        </span>
                        <button class="btn btn-primary btn-sm add-to-cart" 
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $product->name }}"
                                data-product-price="{{ $product->price }}">
                            <i class="fa-solid fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fa-solid fa-inbox mb-3" style="font-size: 4rem; color: var(--carolina-blue); opacity: 0.5;"></i>
            <p class="text-muted">Chưa có tài liệu nào</p>
            <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">
                <i class="fa-solid fa-plus me-2"></i>Đăng tài liệu đầu tiên
            </a>
        </div>
        @endforelse
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">
            Xem tất cả tài liệu <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, rgba(119, 180, 228, 0.05) 100%);">
    <div class="container">
        <div class="section-header">
            <h2>Danh mục phổ biến</h2>
            <p>Tìm tài liệu theo chuyên ngành của bạn</p>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-card">
                    <div class="category-icon" style="background: {{ $category->color ?? 'linear-gradient(135deg, var(--yale-blue), var(--carolina-blue))' }};">
                        <i class="{{ $category->icon ?? 'fa-solid fa-folder' }}"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ $category->name }}</h5>
                    <p class="text-muted mb-3">{{ number_format($category->products_count ?? 0) }} tài liệu</p>
                    <span class="category-arrow">→</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How it Works Section -->
<section class="container my-5 py-5">
    <div class="section-header">
        <h2>Cách hoạt động</h2>
        <p>Chỉ 3 bước đơn giản để bắt đầu</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="text-center" style="padding: 40px 20px;">
                <div style="width: 80px; height: 80px; background: var(--jonquil); color: var(--text-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 2rem; font-weight: 900; box-shadow: var(--shadow-md);">
                    1
                </div>
                <h5 class="fw-bold mb-3">Đăng ký tài khoản</h5>
                <p class="text-muted">Tạo tài khoản miễn phí chỉ trong 30 giây. Xác thực email và bắt đầu ngay.</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="text-center" style="padding: 40px 20px;">
                <div style="width: 80px; height: 80px; background: var(--jonquil); color: var(--text-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 2rem; font-weight: 900; box-shadow: var(--shadow-md);">
                    2
                </div>
                <h5 class="fw-bold mb-3">Tìm kiếm tài liệu</h5>
                <p class="text-muted">Sử dụng AI để tìm tài liệu phù hợp nhất. Lọc theo giá, đánh giá, và danh mục.</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="text-center" style="padding: 40px 20px;">
                <div style="width: 80px; height: 80px; background: var(--jonquil); color: var(--text-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 2rem; font-weight: 900; box-shadow: var(--shadow-md);">
                    3
                </div>
                <h5 class="fw-bold mb-3">Mua & Tải về</h5>
                <p class="text-muted">Thanh toán an toàn và tải về ngay lập tức. Hỗ trợ nhiều phương thức.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5" style="background: rgba(20, 93, 145, 0.03);">
    <div class="container">
        <div class="section-header">
            <h2>Sinh viên nói gì về chúng tôi</h2>
            <p>Hơn {{ number_format($stats['total_users'] ?? 8000) }} sinh viên đã tin tưởng sử dụng</p>
        </div>

        <div class="row g-4">
            @foreach($testimonials ?? [] as $testimonial)
            <div class="col-md-4">
                <div style="background: white; border-radius: var(--radius-lg); padding: 32px; box-shadow: var(--shadow-sm); height: 100%; border: 2px solid rgba(86, 166, 221, 0.2);">
                    <div class="mb-3" style="color: var(--jonquil);">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa-solid fa-star"></i>
                        @endfor
                    </div>
                    <p class="mb-4" style="font-style: italic; color: var(--text-dark); line-height: 1.7;">
                        "{{ $testimonial['content'] }}"
                    </p>
                    <div class="d-flex align-items-center">
                        <img src="{{ $testimonial['avatar'] ?? 'https://i.pravatar.cc/60?img=1' }}" 
                             alt="{{ $testimonial['name'] }}" 
                             class="rounded-circle me-3" 
                             width="50"
                             height="50"
                             style="border: 3px solid var(--carolina-blue);">
                        <div>
                            <h6 class="mb-0 fw-bold" style="color: var(--yale-blue);">{{ $testimonial['name'] }}</h6>
                            <small class="text-muted">{{ $testimonial['school'] }}</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 my-5">
    <div class="container">
        <div style="background: linear-gradient(135deg, var(--yale-blue) 0%, var(--carolina-blue) 100%); 
                    border-radius: var(--radius-xl); 
                    padding: 80px 40px; 
                    box-shadow: var(--shadow-xl); 
                    text-align: center; 
                    color: white;
                    position: relative;
                    overflow: hidden;
                    border: 3px solid var(--carolina-blue);">
            
            <div style="position: relative; z-index: 2;">
                <h2 class="display-5 fw-bold mb-3">
                    Bắt đầu chia sẻ tri thức ngay hôm nay
                </h2>
                <p class="lead mb-4" style="color: rgba(255, 255, 255, 0.95);">
                    Tham gia cộng đồng hơn {{ number_format($stats['total_users'] ?? 8000) }} sinh viên 
                    đang sử dụng <strong style="color: var(--jonquil);">smartdocs</strong>
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-user-plus me-2"></i>Đăng ký miễn phí
                    </a>
                    @endguest
                    <a href="{{ route('products.create') }}" class="btn btn-secondary btn-lg">
                        <i class="fa-solid fa-upload me-2"></i>Đăng tài liệu
                    </a>
                </div>
            </div>
            
            <!-- Decorative elements -->
            <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(236, 200, 21, 0.2), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -80px; left: -80px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(86, 166, 221, 0.2), transparent); border-radius: 50%;"></div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Counter Animation
    function animateCounter() {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            let current = 0;
            const increment = target / 100;
            const duration = 2000; // 2 seconds
            const stepTime = duration / 100;
            
            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.textContent = Math.floor(current).toLocaleString();
                    setTimeout(updateCounter, stepTime);
                } else {
                    counter.textContent = target.toLocaleString();
                }
            };
            
            updateCounter();
        });
    }

    // Run counter animation on page load
    window.addEventListener('load', animateCounter);

    // Add to Cart Functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const productId = this.dataset.productId;
            const productName = this.dataset.productName;
            const productPrice = this.dataset.productPrice;
            
            // Send to backend
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Update cart badge
                    const badge = document.querySelector('.cart-badge');
                    if(badge) {
                        badge.textContent = data.cart_count;
                        badge.style.display = 'flex';
                    }
                    
                    // Show notification
                    showNotification('Đã thêm vào giỏ hàng!', 'success');
                    
                    // Button feedback
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fa-solid fa-check"></i>';
                    this.style.background = 'var(--success-color)';
                    
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.style.background = '';
                    }, 1500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
            });
        });
    });
    
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 30px;
            background: ${type === 'success' ? 'var(--jonquil)' : '#ef4444'};
            color: ${type === 'success' ? 'var(--text-dark)' : 'white'};
            padding: 16px 28px;
            border-radius: 50px;
            box-shadow: var(--shadow-xl);
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            animation: slideInRight 0.4s ease;
            border: 2px solid ${type === 'success' ? 'var(--yale-blue)' : '#dc2626'};
        `;
        
        notification.innerHTML = `
            <i class="fa-solid fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.4s ease';
            setTimeout(() => notification.remove(), 400);
        }, 3000);
    }
</script>
@endpush