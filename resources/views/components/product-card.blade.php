{{-- resources/views/components/product-card.blade.php --}}
{{-- GIỮ NGUYÊN 100% STYLING TỪ SOURCE CODE GỐC --}}
{{-- Nhận props: $product --}}

@props(['product'])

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
