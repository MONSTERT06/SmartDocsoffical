@extends('layouts.app')

@section('title', 'Danh sách tài liệu - SmartDocs')

@section('content')

<!-- ============================================
     PRODUCTS LISTING PAGE
     Sidebar Filter + Product Grid + Pagination
     ============================================ -->
<div class="products-listing-container">
    <div class="container py-5">
        
        <!-- Page Header -->
        <div class="page-header mb-4">
            <h1 class="page-title">
                <i class="fa-solid fa-book me-3"></i>
                Khám phá tài liệu
            </h1>
            <p class="page-subtitle">
                Hàng nghìn tài liệu học tập chất lượng cao từ cộng đồng sinh viên
            </p>
        </div>

        <div class="row g-4">
            
            <!-- ============================================
                 LEFT SIDEBAR - FILTER SECTION
                 ============================================ -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    
                    <!-- Filter Form -->
                    <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                        
                        <!-- Filter Header -->
                        <div class="filter-header">
                            <h5 class="filter-title">
                                <i class="fa-solid fa-sliders me-2"></i>
                                Bộ lọc tìm kiếm
                            </h5>
                            
                            <!-- Clear Filter Button -->
                            @if(request()->hasAny(['search', 'category', 'min_price', 'max_price', 'condition', 'sort']))
                                <a href="{{ route('products.index') }}" class="btn-clear-filter">
                                    <i class="fa-solid fa-times-circle me-1"></i>
                                    Xóa bộ lọc
                                </a>
                            @endif
                        </div>

                        <!-- Search Box -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>
                                Tìm kiếm
                            </label>
                            <div class="search-input-wrapper">
                                <input type="text" 
                                       name="search" 
                                       class="form-control search-input" 
                                       placeholder="Nhập từ khóa..."
                                       value="{{ request('search') }}">
                                <i class="fa-solid fa-search search-icon"></i>
                            </div>
                        </div>

                        <!-- Category Filter -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fa-solid fa-folder-open me-2"></i>
                                Danh mục
                            </label>
                            <div class="category-list">
                                <div class="category-item">
                                    <input type="radio" 
                                           name="category" 
                                           value="" 
                                           id="cat-all"
                                           class="category-radio"
                                           {{ request('category') == '' ? 'checked' : '' }}>
                                    <label for="cat-all" class="category-label">
                                        <i class="fa-solid fa-border-all me-2"></i>
                                        Tất cả danh mục
                                    </label>
                                </div>
                                
                                <div class="category-item">
                                    <input type="radio" 
                                           name="category" 
                                           value="Công nghệ thông tin" 
                                           id="cat-it"
                                           class="category-radio"
                                           {{ request('category') == 'Công nghệ thông tin' ? 'checked' : '' }}>
                                    <label for="cat-it" class="category-label">
                                        <i class="fa-solid fa-laptop-code me-2"></i>
                                        Công nghệ thông tin
                                    </label>
                                </div>
                                
                                <div class="category-item">
                                    <input type="radio" 
                                           name="category" 
                                           value="Kinh tế" 
                                           id="cat-business"
                                           class="category-radio"
                                           {{ request('category') == 'Kinh tế' ? 'checked' : '' }}>
                                    <label for="cat-business" class="category-label">
                                        <i class="fa-solid fa-chart-line me-2"></i>
                                        Kinh tế
                                    </label>
                                </div>
                                
                                <div class="category-item">
                                    <input type="radio" 
                                           name="category" 
                                           value="Ngoại ngữ" 
                                           id="cat-language"
                                           class="category-radio"
                                           {{ request('category') == 'Ngoại ngữ' ? 'checked' : '' }}>
                                    <label for="cat-language" class="category-label">
                                        <i class="fa-solid fa-language me-2"></i>
                                        Ngoại ngữ
                                    </label>
                                </div>
                                
                                <div class="category-item">
                                    <input type="radio" 
                                           name="category" 
                                           value="Kỹ năng mềm" 
                                           id="cat-soft-skills"
                                           class="category-radio"
                                           {{ request('category') == 'Kỹ năng mềm' ? 'checked' : '' }}>
                                    <label for="cat-soft-skills" class="category-label">
                                        <i class="fa-solid fa-users me-2"></i>
                                        Kỹ năng mềm
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fa-solid fa-dollar-sign me-2"></i>
                                Khoảng giá
                            </label>
                            
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <input type="number" 
                                           name="min_price" 
                                           class="form-control price-input" 
                                           placeholder="Từ"
                                           value="{{ request('min_price') }}"
                                           min="0"
                                           step="10000">
                                    <small class="text-muted">VNĐ</small>
                                </div>
                                <div class="col-6">
                                    <input type="number" 
                                           name="max_price" 
                                           class="form-control price-input" 
                                           placeholder="Đến"
                                           value="{{ request('max_price') }}"
                                           min="0"
                                           step="10000">
                                    <small class="text-muted">VNĐ</small>
                                </div>
                            </div>
                            
                            <!-- Quick Price Filters -->
                            <div class="quick-price-filters">
                                <button type="button" 
                                        class="btn-quick-price {{ request('min_price') == 0 && request('max_price') == 50000 ? 'active' : '' }}"
                                        onclick="setPrice(0, 50000)">
                                    Dưới 50k
                                </button>
                                <button type="button" 
                                        class="btn-quick-price {{ request('min_price') == 50000 && request('max_price') == 100000 ? 'active' : '' }}"
                                        onclick="setPrice(50000, 100000)">
                                    50k - 100k
                                </button>
                                <button type="button" 
                                        class="btn-quick-price {{ request('min_price') == 100000 && request('max_price') == 200000 ? 'active' : '' }}"
                                        onclick="setPrice(100000, 200000)">
                                    100k - 200k
                                </button>
                                <button type="button" 
                                        class="btn-quick-price {{ request('min_price') == 200000 ? 'active' : '' }}"
                                        onclick="setPrice(200000, '')">
                                    Trên 200k
                                </button>
                            </div>
                        </div>

                        <!-- Condition Filter -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fa-solid fa-star me-2"></i>
                                Tình trạng
                            </label>
                            <div class="condition-list">
                                <div class="condition-item">
                                    <input type="checkbox" 
                                           name="condition[]" 
                                           value="new" 
                                           id="cond-new"
                                           class="condition-checkbox"
                                           {{ in_array('new', request('condition', [])) ? 'checked' : '' }}>
                                    <label for="cond-new" class="condition-label">
                                        <i class="fa-solid fa-certificate me-2 text-warning"></i>
                                        Mới 90% trở lên
                                    </label>
                                </div>
                                
                                <div class="condition-item">
                                    <input type="checkbox" 
                                           name="condition[]" 
                                           value="good" 
                                           id="cond-good"
                                           class="condition-checkbox"
                                           {{ in_array('good', request('condition', [])) ? 'checked' : '' }}>
                                    <label for="cond-good" class="condition-label">
                                        <i class="fa-solid fa-check-circle me-2 text-success"></i>
                                        Tốt 70% - 90%
                                    </label>
                                </div>
                                
                                <div class="condition-item">
                                    <input type="checkbox" 
                                           name="condition[]" 
                                           value="digital" 
                                           id="cond-digital"
                                           class="condition-checkbox"
                                           {{ in_array('digital', request('condition', [])) ? 'checked' : '' }}>
                                    <label for="cond-digital" class="condition-label">
                                        <i class="fa-solid fa-file-pdf me-2 text-primary"></i>
                                        File Digital (PDF)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Actions -->
                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary btn-filter w-100 mb-2">
                                <i class="fa-solid fa-filter me-2"></i>
                                Áp dụng bộ lọc
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fa-solid fa-rotate-right me-2"></i>
                                Đặt lại
                            </a>
                        </div>
                        
                    </form>
                    
                    <!-- Filter Tips -->
                    <div class="filter-tips mt-4">
                        <h6><i class="fa-solid fa-lightbulb me-2"></i>Mẹo tìm kiếm</h6>
                        <ul>
                            <li>Sử dụng từ khóa cụ thể để tìm chính xác</li>
                            <li>Kết hợp nhiều bộ lọc để thu hẹp kết quả</li>
                            <li>Lọc theo giá để tìm tài liệu phù hợp túi tiền</li>
                        </ul>
                    </div>
                    
                </div>
            </div>

            <!-- ============================================
                 RIGHT CONTENT - PRODUCT LISTING
                 ============================================ -->
            <div class="col-lg-9">
                
                <!-- Listing Header -->
                <div class="listing-header">
                    <div class="listing-info">
                        <h5 class="results-count">
                            <i class="fa-solid fa-book-open me-2"></i>
                            Tìm thấy <strong>{{ $products->total() }}</strong> tài liệu
                        </h5>
                        
                        <!-- Active Filters Tags -->
                        @if(request()->hasAny(['search', 'category', 'min_price', 'max_price', 'condition']))
                            <div class="active-filters">
                                @if(request('search'))
                                    <span class="filter-tag">
                                        Từ khóa: "{{ request('search') }}"
                                        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="remove-tag">
                                            <i class="fa-solid fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('category'))
                                    <span class="filter-tag">
                                        Danh mục: {{ request('category') }}
                                        <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="remove-tag">
                                            <i class="fa-solid fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                                
                                @if(request('min_price') || request('max_price'))
                                    <span class="filter-tag">
                                        Giá: {{ number_format(request('min_price', 0)) }}đ - {{ number_format(request('max_price', 999999)) }}đ
                                        <a href="{{ request()->fullUrlWithQuery(['min_price' => null, 'max_price' => null]) }}" class="remove-tag">
                                            <i class="fa-solid fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                    
                    <!-- Sort Dropdown -->
                    <div class="listing-sort">
                        <label class="sort-label">Sắp xếp:</label>
                        <select name="sort" 
                                class="form-select sort-select" 
                                onchange="applySort(this.value)">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                Mới nhất
                            </option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                Giá tăng dần
                            </option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                Giá giảm dần
                            </option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>
                                Phổ biến nhất
                            </option>
                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>
                                Đánh giá cao
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="products-grid">
                    @forelse($products as $product)
                        <!-- Sử dụng component có sẵn -->
                        <x-product-card :product="$product" />
                    @empty
                        <!-- Empty State -->
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div>
                            <h3>Không tìm thấy tài liệu nào</h3>
                            <p>Hãy thử điều chỉnh bộ lọc hoặc tìm kiếm với từ khóa khác</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-rotate-right me-2"></i>
                                Xem tất cả tài liệu
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                    <div class="pagination-wrapper">
                        {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                @endif
                
            </div>
            
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ============================================
   PRODUCTS LISTING PAGE STYLES
   ============================================ */

/* Import Google Font */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

/* Global Typography */
body {
    font-family: 'Inter', sans-serif;
}

/* Container */
.products-listing-container {
    background: #f8f9fa;
    min-height: 100vh;
}

/* ============================================
   PAGE HEADER
   ============================================ */
.page-header {
    background: white;
    padding: 32px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.page-title {
    font-size: 2rem;
    font-weight: 800;
    color: #1e40af;
    margin-bottom: 8px;
}

.page-subtitle {
    font-size: 1rem;
    color: #6b7280;
    margin: 0;
}

/* ============================================
   FILTER SIDEBAR
   ============================================ */
.filter-sidebar {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    position: sticky;
    top: 20px;
}

/* Filter Header */
.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid #e5e7eb;
}

.filter-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e40af;
    margin: 0;
}

.btn-clear-filter {
    font-size: 0.875rem;
    color: #dc2626;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-clear-filter:hover {
    color: #991b1b;
}

/* Filter Group */
.filter-group {
    margin-bottom: 28px;
    padding-bottom: 24px;
    border-bottom: 1px solid #e5e7eb;
}

.filter-group:last-of-type {
    border-bottom: none;
}

.filter-label {
    font-size: 0.95rem;
    font-weight: 700;
    color: #374151;
    margin-bottom: 12px;
    display: block;
}

/* Search Input */
.search-input-wrapper {
    position: relative;
}

.search-input {
    padding-left: 40px;
    padding-right: 16px;
    height: 44px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}

.search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    pointer-events: none;
}

/* Category List */
.category-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.category-item {
    position: relative;
}

.category-radio {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.category-label {
    display: block;
    padding: 12px 16px;
    background: #f9fafb;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    font-weight: 500;
    color: #4b5563;
}

.category-radio:checked + .category-label {
    background: #eff6ff;
    border-color: #3b82f6;
    color: #1e40af;
    font-weight: 600;
}

.category-label:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
}

/* Price Input */
.price-input {
    height: 40px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.price-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}

/* Quick Price Filters */
.quick-price-filters {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}

.btn-quick-price {
    padding: 8px 12px;
    border: 2px solid #e5e7eb;
    border-radius: 6px;
    background: white;
    font-size: 0.85rem;
    font-weight: 600;
    color: #4b5563;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-quick-price:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
}

.btn-quick-price.active {
    background: #eff6ff;
    border-color: #3b82f6;
    color: #1e40af;
}

/* Condition List */
.condition-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.condition-item {
    display: flex;
    align-items: center;
}

.condition-checkbox {
    width: 18px;
    height: 18px;
    border: 2px solid #d1d5db;
    border-radius: 4px;
    cursor: pointer;
    accent-color: #3b82f6;
}

.condition-label {
    margin-left: 12px;
    font-size: 0.9rem;
    color: #4b5563;
    cursor: pointer;
    user-select: none;
}

/* Filter Actions */
.filter-actions {
    margin-top: 24px;
}

.btn-filter {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 700;
    transition: all 0.3s ease;
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(30, 64, 175, 0.3);
}

/* Filter Tips */
.filter-tips {
    background: #eff6ff;
    padding: 16px;
    border-radius: 8px;
    border-left: 4px solid #3b82f6;
}

.filter-tips h6 {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e40af;
    margin-bottom: 12px;
}

.filter-tips ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.filter-tips li {
    font-size: 0.85rem;
    color: #4b5563;
    padding: 4px 0;
    padding-left: 20px;
    position: relative;
}

.filter-tips li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #3b82f6;
    font-weight: 700;
}

/* ============================================
   LISTING HEADER
   ============================================ */
.listing-header {
    background: white;
    padding: 20px 24px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.results-count {
    font-size: 1.1rem;
    font-weight: 600;
    color: #374151;
    margin: 0;
}

.results-count strong {
    color: #1e40af;
    font-weight: 800;
}

/* Active Filters Tags */
.active-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 12px;
}

.filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 20px;
    font-size: 0.85rem;
    color: #1e40af;
    font-weight: 600;
}

.remove-tag {
    color: #dc2626;
    text-decoration: none;
    transition: all 0.3s ease;
}

.remove-tag:hover {
    color: #991b1b;
    transform: scale(1.2);
}

/* Sort Dropdown */
.listing-sort {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sort-label {
    font-size: 0.95rem;
    font-weight: 600;
    color: #6b7280;
    margin: 0;
}

.sort-select {
    width: auto;
    min-width: 180px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 0.9rem;
    font-weight: 600;
    color: #374151;
    cursor: pointer;
    transition: all 0.3s ease;
}

.sort-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}

/* ============================================
   PRODUCTS GRID
   ============================================ */
.products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-bottom: 32px;
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.empty-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-icon i {
    font-size: 3rem;
    color: #3b82f6;
}

.empty-state h3 {
    font-size: 1.5rem;
    font-weight: 800;
    color: #1e40af;
    margin-bottom: 12px;
}

.empty-state p {
    font-size: 1rem;
    color: #6b7280;
    margin-bottom: 24px;
}

/* ============================================
   PAGINATION
   ============================================ */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 32px;
}

/* Customize Bootstrap Pagination */
.pagination {
    gap: 8px;
}

.page-link {
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    color: #374151;
    font-weight: 600;
    padding: 10px 16px;
    transition: all 0.3s ease;
}

.page-link:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
    color: #1e40af;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    border-color: #1e40af;
    color: white;
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

/* Tablet */
@media (max-width: 1199px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Mobile Landscape */
@media (max-width: 991px) {
    .filter-sidebar {
        position: static;
        margin-bottom: 24px;
    }
    
    .listing-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .listing-sort {
        width: 100%;
        justify-content: space-between;
    }
    
    .sort-select {
        flex: 1;
    }
}

/* Mobile Portrait */
@media (max-width: 767px) {
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .quick-price-filters {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@push('scripts')
<script>
/* ============================================
   PRODUCTS LISTING JAVASCRIPT
   ============================================ */

/**
 * Apply Sort
 * Tự động submit form khi thay đổi sort
 */
function applySort(sortValue) {
    // Get current URL
    const url = new URL(window.location.href);
    
    // Set sort parameter
    url.searchParams.set('sort', sortValue);
    
    // Remove page parameter (reset to page 1)
    url.searchParams.delete('page');
    
    // Redirect
    window.location.href = url.toString();
}

/**
 * Set Price Range
 * Quick price filter buttons
 */
function setPrice(min, max) {
    // Set input values
    document.querySelector('input[name="min_price"]').value = min;
    document.querySelector('input[name="max_price"]').value = max;
    
    // Submit form
    document.getElementById('filterForm').submit();
}

/**
 * Auto Submit on Category Change
 * Submit form khi chọn category
 */
document.querySelectorAll('.category-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        // Optional: Auto submit on category change
        // Uncomment below line to enable
        // document.getElementById('filterForm').submit();
    });
});

/**
 * Clear Individual Filter
 * Xóa từng filter tag
 */
document.querySelectorAll('.remove-tag').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = this.href;
    });
});

/**
 * Mobile Filter Toggle
 * Show/hide filter on mobile
 */
if (window.innerWidth < 992) {
    // Create toggle button for mobile
    const filterToggle = document.createElement('button');
    filterToggle.className = 'btn btn-outline-primary w-100 mb-3';
    filterToggle.innerHTML = '<i class="fa-solid fa-filter me-2"></i>Hiển thị bộ lọc';
    filterToggle.type = 'button';
    
    // Insert before filter sidebar
    const filterSidebar = document.querySelector('.filter-sidebar');
    filterSidebar.parentElement.insertBefore(filterToggle, filterSidebar);
    
    // Hide filter by default on mobile
    filterSidebar.style.display = 'none';
    
    // Toggle on click
    filterToggle.addEventListener('click', function() {
        if (filterSidebar.style.display === 'none') {
            filterSidebar.style.display = 'block';
            this.innerHTML = '<i class="fa-solid fa-times me-2"></i>Ẩn bộ lọc';
        } else {
            filterSidebar.style.display = 'none';
            this.innerHTML = '<i class="fa-solid fa-filter me-2"></i>Hiển thị bộ lọc';
        }
    });
}

/**
 * Scroll to Top on Pagination Click
 */
document.querySelectorAll('.pagination a').forEach(link => {
    link.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

/**
 * Price Input Formatting
 * Format price inputs on blur
 */
document.querySelectorAll('.price-input').forEach(input => {
    input.addEventListener('blur', function() {
        if (this.value) {
            // Round to nearest 1000
            const value = Math.round(this.value / 1000) * 1000;
            this.value = value;
        }
    });
});

/**
 * Search Input Auto-focus
 * Focus search input on Ctrl+K / Cmd+K
 */
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.querySelector('.search-input').focus();
    }
});
</script>
@endpush