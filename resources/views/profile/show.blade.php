@extends('layouts.app')

@section('title', 'Hồ sơ của tôi - SMART-DOCS')

@section('content')

<!-- Profile Dashboard -->
<div class="profile-container">
    <!-- Profile Header Banner -->
    <div class="profile-header">
        <div class="profile-banner">
            <div class="banner-overlay"></div>
            <div class="container">
                <div class="profile-header-content">
                    <!-- Avatar Section -->
                    <div class="profile-avatar-section">
                        <div class="profile-avatar-wrapper">
                            <div class="profile-avatar">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ECC815&color=162326&bold=true&size=200" 
                                         alt="{{ auth()->user()->name }}">
                                @endif
                            </div>
                            @if(auth()->user()->is_verified)
                                <div class="verified-badge">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="profile-info">
                            <h1 class="profile-name">
                                {{ auth()->user()->name }}
                                @if(auth()->user()->is_verified)
                                    <span class="verified-label">
                                        <i class="fa-solid fa-certificate"></i>
                                        Đã xác thực
                                    </span>
                                @endif
                            </h1>
                            <p class="profile-email">
                                <i class="fa-solid fa-envelope me-2"></i>
                                {{ auth()->user()->email }}
                            </p>
                            @if(auth()->user()->student_id)
                                <p class="profile-student-id">
                                    <i class="fa-solid fa-id-badge me-2"></i>
                                    MSSV: {{ auth()->user()->student_id }}
                                </p>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="profile-actions">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                            <i class="fa-solid fa-pen me-2"></i>
                            Chỉnh sửa hồ sơ
                        </a>
                        @if(!auth()->user()->is_verified)
                            <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#verifyModal">
                                <i class="fa-solid fa-shield-check me-2"></i>
                                Xác thực tài khoản
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container py-5">
        <div class="row g-4">
            <!-- Left Column - Wallet & Stats -->
            <div class="col-lg-4">
                <!-- Wallet Card -->
                <div class="wallet-card">
                    <div class="wallet-header">
                        <div class="wallet-icon">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <h3 class="wallet-title">Ví điện tử</h3>
                    </div>
                    
                    <div class="wallet-balance">
                        <p class="balance-label">Số dư khả dụng</p>
                        <h2 class="balance-amount" data-balance="{{ auth()->user()->wallet_balance }}">
                            {{ number_format(auth()->user()->wallet_balance, 0, ',', '.') }}<span>đ</span>
                        </h2>
                    </div>
                    
                    <div class="wallet-actions">
                        <button class="btn btn-wallet-primary">
                            <i class="fa-solid fa-plus me-2"></i>
                            Nạp tiền
                        </button>
                        <button class="btn btn-wallet-secondary">
                            <i class="fa-solid fa-arrow-right-arrow-left me-2"></i>
                            Rút tiền
                        </button>
                    </div>
                    
                    <div class="wallet-footer">
                        <a href="{{ route('transactions.index') }}">
                            Xem lịch sử giao dịch 
                            <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="stats-card mt-4">
                    <h4 class="stats-title">Thống kê nhanh</h4>
                    
                    <div class="stat-item">
                        <div class="stat-icon-wrapper">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <div class="stat-content">
                            <p class="stat-label">Tài liệu đã đăng</p>
                            <h3 class="stat-value">{{ auth()->user()->products()->count() }}</h3>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-icon-wrapper">
                            <i class="fa-solid fa-shopping-cart"></i>
                        </div>
                        <div class="stat-content">
                            <p class="stat-label">Đơn hàng</p>
                            <h3 class="stat-value">{{ auth()->user()->orders()->count() }}</h3>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-icon-wrapper">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="stat-content">
                            <p class="stat-label">Đánh giá trung bình</p>
                            <h3 class="stat-value">{{ number_format(auth()->user()->rating_avg ?? 5.0, 1) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Info & Activity -->
            <div class="col-lg-8">
                <!-- Personal Information Card -->
                <div class="info-card mb-4">
                    <div class="info-card-header">
                        <h4 class="info-card-title">
                            <i class="fa-solid fa-user-circle me-2"></i>
                            Thông tin cá nhân
                        </h4>
                        <a href="{{ route('profile.edit') }}" class="btn-edit-info">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                    </div>
                    
                    <div class="info-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">
                                        <i class="fa-solid fa-user me-2"></i>
                                        Họ và tên
                                    </label>
                                    <p class="info-value">{{ auth()->user()->name }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">
                                        <i class="fa-solid fa-envelope me-2"></i>
                                        Email
                                    </label>
                                    <p class="info-value">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">
                                        <i class="fa-solid fa-phone me-2"></i>
                                        Số điện thoại
                                    </label>
                                    <p class="info-value">{{ auth()->user()->phone ?? 'Chưa cập nhật' }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">
                                        <i class="fa-solid fa-id-badge me-2"></i>
                                        MSSV
                                    </label>
                                    <p class="info-value">{{ auth()->user()->student_id ?? 'Chưa cập nhật' }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">
                                        <i class="fa-solid fa-calendar me-2"></i>
                                        Ngày tham gia
                                    </label>
                                    <p class="info-value">{{ auth()->user()->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">
                                        <i class="fa-solid fa-shield-check me-2"></i>
                                        Trạng thái xác thực
                                    </label>
                                    <p class="info-value">
                                        @if(auth()->user()->is_verified)
                                            <span class="badge badge-verified">
                                                <i class="fa-solid fa-check-circle me-1"></i>
                                                Đã xác thực
                                            </span>
                                        @else
                                            <span class="badge badge-unverified">
                                                <i class="fa-solid fa-clock me-1"></i>
                                                Chưa xác thực
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- My Documents Card -->
                <div class="documents-card mb-4">
                    <div class="documents-card-header">
                        <h4 class="documents-card-title">
                            <i class="fa-solid fa-folder-open me-2"></i>
                            Tài liệu của tôi
                        </h4>
                        <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-plus me-2"></i>
                            Đăng tài liệu mới
                        </a>
                    </div>
                    
                    <div class="documents-list">
                        @forelse(auth()->user()->products()->latest()->take(3)->get() as $product)
                            <div class="document-item">
                                <div class="document-thumbnail">
                                    @if($product->images->isNotEmpty())
                                        <img src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
                                             alt="{{ $product->name }}">
                                    @else
                                        <div class="document-placeholder">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="document-info">
                                    <h6 class="document-title">{{ Str::limit($product->name, 40) }}</h6>
                                    <div class="document-meta">
                                        <span class="document-price">
                                            <i class="fa-solid fa-tag me-1"></i>
                                            {{ number_format($product->price, 0, ',', '.') }}đ
                                        </span>
                                        <span class="document-views">
                                            <i class="fa-solid fa-eye me-1"></i>
                                            {{ $product->views_count ?? 0 }} lượt xem
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="document-actions">
                                    <a href="{{ route('products.show', $product->id) }}" 
                                       class="btn-action" 
                                       title="Xem">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product->id) }}" 
                                       class="btn-action" 
                                       title="Sửa">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fa-solid fa-inbox mb-3"></i>
                                <p class="mb-3">Bạn chưa đăng tài liệu nào</p>
                                <a href="{{ route('products.create') }}" class="btn btn-primary">
                                    <i class="fa-solid fa-plus me-2"></i>
                                    Đăng tài liệu đầu tiên
                                </a>
                            </div>
                        @endforelse
                    </div>
                    
                    @if(auth()->user()->products()->count() > 3)
                        <div class="documents-footer">
                            <a href="{{ route('dashboard.my-documents') }}">
                                Xem tất cả {{ auth()->user()->products()->count() }} tài liệu 
                                <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    @endif
                </div>
                
                <!-- Recent Transactions -->
                <div class="transactions-card">
                    <div class="transactions-card-header">
                        <h4 class="transactions-card-title">
                            <i class="fa-solid fa-clock-rotate-left me-2"></i>
                            Giao dịch gần đây
                        </h4>
                        <a href="{{ route('transactions.index') }}" class="btn-link">
                            Xem tất cả
                        </a>
                    </div>
                    
                    <div class="transactions-list">
                        @forelse(auth()->user()->transactions()->latest()->take(5)->get() as $transaction)
                            <div class="transaction-item">
                                <div class="transaction-icon {{ $transaction->type }}">
                                    @if($transaction->type === 'deposit')
                                        <i class="fa-solid fa-arrow-down"></i>
                                    @elseif($transaction->type === 'withdraw')
                                        <i class="fa-solid fa-arrow-up"></i>
                                    @else
                                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                                    @endif
                                </div>
                                
                                <div class="transaction-info">
                                    <h6 class="transaction-title">
                                        @if($transaction->type === 'deposit')
                                            Nạp tiền vào ví
                                        @elseif($transaction->type === 'withdraw')
                                            Rút tiền từ ví
                                        @elseif($transaction->type === 'payment')
                                            Thanh toán đơn hàng #{{ $transaction->order_id }}
                                        @else
                                            {{ $transaction->description }}
                                        @endif
                                    </h6>
                                    <p class="transaction-date">
                                        {{ $transaction->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                
                                <div class="transaction-amount {{ $transaction->type }}">
                                    @if(in_array($transaction->type, ['deposit', 'receive_money']))
                                        +{{ number_format($transaction->amount, 0, ',', '.') }}đ
                                    @else
                                        -{{ number_format($transaction->amount, 0, ',', '.') }}đ
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-state small">
                                <i class="fa-solid fa-inbox mb-2"></i>
                                <p class="mb-0">Chưa có giao dịch nào</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verify Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="fa-solid fa-shield-check me-2 text-yale-blue"></i>
                    Xác thực tài khoản
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-4">
                    Upload thẻ sinh viên của bạn để được xác thực và nhận huy hiệu "Verified Student"
                </p>
                
                <form action="{{ route('profile.verify') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="file-upload-area-modal" id="modalUploadArea">
                        <input type="file" name="student_id_card" id="modal_student_id_card" accept="image/*" required>
                        <div class="file-upload-content">
                            <i class="fa-solid fa-id-card mb-3"></i>
                            <h6>Upload thẻ sinh viên</h6>
                            <p class="text-muted">JPG, PNG tối đa 5MB</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 mt-3">
                        <i class="fa-solid fa-upload me-2"></i>
                        Gửi yêu cầu xác thực
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ========================================
   PROFILE VIEW STYLES
   ======================================== */

.profile-container {
    background: #f8f9fa;
    min-height: 100vh;
}

/* Profile Header Banner */
.profile-header {
    position: relative;
    margin-bottom: 60px;
}

.profile-banner {
    background: linear-gradient(135deg, var(--yale-blue) 0%, var(--carolina-blue) 100%);
    padding: 80px 0 120px;
    position: relative;
    overflow: hidden;
}

.banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 50%, rgba(236, 200, 21, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(119, 180, 228, 0.15) 0%, transparent 50%);
}

.profile-header-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
}

/* Avatar Section */
.profile-avatar-section {
    display: flex;
    gap: 24px;
    align-items: flex-end;
}

.profile-avatar-wrapper {
    position: relative;
}

.profile-avatar {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    border: 6px solid white;
    padding: 4px;
    background: white;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.verified-badge {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 48px;
    height: 48px;
    background: var(--jonquil);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 4px solid white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.verified-badge i {
    font-size: 1.5rem;
    color: var(--yale-blue);
}

/* Profile Info */
.profile-info {
    color: white;
}

.profile-name {
    font-size: 2.25rem;
    font-weight: 900;
    color: white;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.verified-label {
    font-size: 0.875rem;
    background: rgba(236, 200, 21, 0.2);
    padding: 6px 12px;
    border-radius: 50px;
    color: var(--jonquil);
    font-weight: 700;
    border: 1px solid rgba(236, 200, 21, 0.3);
}

.profile-email,
.profile-student-id {
    font-size: 1rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 8px;
}

/* Profile Actions */
.profile-actions {
    display: flex;
    gap: 12px;
}

/* Wallet Card */
.wallet-card {
    background: linear-gradient(135deg, var(--yale-blue) 0%, var(--carolina-blue) 100%);
    border-radius: var(--radius-xl);
    padding: 32px;
    color: white;
    box-shadow: 0 12px 40px rgba(20, 93, 145, 0.3);
    position: relative;
    overflow: hidden;
}

.wallet-card::before {
    content: "";
    position: absolute;
    top: -50%;
    right: -30%;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(236, 200, 21, 0.2), transparent);
    border-radius: 50%;
}

.wallet-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
}

.wallet-icon {
    width: 48px;
    height: 48px;
    background: rgba(236, 200, 21, 0.2);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--jonquil);
}

.wallet-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin: 0;
}

.wallet-balance {
    margin-bottom: 32px;
}

.balance-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 8px;
}

.balance-amount {
    font-size: 3rem;
    font-weight: 900;
    color: var(--jonquil);
    margin: 0;
    font-family: var(--font-secondary);
}

.balance-amount span {
    font-size: 1.75rem;
    font-weight: 700;
}

.wallet-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 24px;
}

.btn-wallet-primary,
.btn-wallet-secondary {
    padding: 14px;
    border-radius: var(--radius-md);
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-wallet-primary {
    background: var(--jonquil);
    color: var(--text-dark);
}

.btn-wallet-primary:hover {
    background: #f4d35e;
    transform: translateY(-2px);
}

.btn-wallet-secondary {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.btn-wallet-secondary:hover {
    background: rgba(255, 255, 255, 0.25);
}

.wallet-footer {
    text-align: center;
    padding-top: 24px;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.wallet-footer a {
    color: var(--jonquil);
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.wallet-footer a:hover {
    color: white;
}

/* Stats Card */
.stats-card {
    background: white;
    border-radius: var(--radius-lg);
    padding: 24px;
    box-shadow: var(--shadow-sm);
}

.stats-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 24px;
}

.stat-item {
    display: flex;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid #e5e7eb;
}

.stat-item:last-child {
    border-bottom: none;
}

.stat-icon-wrapper {
    width: 48px;
    height: 48px;
    background: rgba(20, 93, 145, 0.1);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: var(--yale-blue);
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-label {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 4px;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 900;
    color: var(--yale-blue);
    margin: 0;
}

/* Info Card */
.info-card {
    background: white;
    border-radius: var(--radius-lg);
    padding: 32px;
    box-shadow: var(--shadow-sm);
}

.info-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    padding-bottom: 16px;
    border-bottom: 2px solid #e5e7eb;
}

.info-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-dark);
    margin: 0;
}

.btn-edit-info {
    width: 40px;
    height: 40px;
    background: var(--yale-blue);
    color: white;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-edit-info:hover {
    background: var(--carolina-blue);
    transform: translateY(-2px);
}

.info-item {
    margin-bottom: 16px;
}

.info-label {
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 600;
    display: block;
    margin-bottom: 8px;
}

.info-value {
    font-size: 1rem;
    color: var(--text-dark);
    font-weight: 500;
    margin: 0;
}

.badge-verified {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 700;
}

.badge-unverified {
    background: rgba(249, 115, 22, 0.1);
    color: #ea580c;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 700;
}

/* Documents Card */
.documents-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
}

.documents-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 32px;
    border-bottom: 2px solid #e5e7eb;
}

.documents-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-dark);
    margin: 0;
}

.documents-list {
    padding: 0;
}

.document-item {
    display: flex;
    gap: 16px;
    padding: 20px 32px;
    border-bottom: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.document-item:hover {
    background: rgba(86, 166, 221, 0.05);
}

.document-thumbnail {
    width: 80px;
    height: 80px;
    border-radius: var(--radius-md);
    overflow: hidden;
    flex-shrink: 0;
}

.document-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.document-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--yale-blue), var(--carolina-blue));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
}

.document-info {
    flex: 1;
}

.document-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.document-meta {
    display: flex;
    gap: 16px;
    font-size: 0.875rem;
    color: #6b7280;
}

.document-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.btn-action {
    width: 36px;
    height: 36px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(20, 93, 145, 0.1);
    color: var(--yale-blue);
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-action:hover {
    background: var(--yale-blue);
    color: white;
}

.documents-footer {
    padding: 20px 32px;
    text-align: center;
    background: rgba(86, 166, 221, 0.05);
}

.documents-footer a {
    color: var(--yale-blue);
    font-weight: 700;
    text-decoration: none;
}

/* Transactions Card */
.transactions-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
}

.transactions-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 32px;
    border-bottom: 2px solid #e5e7eb;
}

.transactions-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-dark);
    margin: 0;
}

.btn-link {
    color: var(--yale-blue);
    font-weight: 700;
    text-decoration: none;
}

.transactions-list {
    padding: 0;
}

.transaction-item {
    display: flex;
    gap: 16px;
    padding: 20px 32px;
    border-bottom: 1px solid #e5e7eb;
    align-items: center;
}

.transaction-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.transaction-icon.deposit {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
}

.transaction-icon.withdraw,
.transaction-icon.payment {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
}

.transaction-info {
    flex: 1;
}

.transaction-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 4px;
}

.transaction-date {
    font-size: 0.825rem;
    color: #9ca3af;
    margin: 0;
}

.transaction-amount {
    font-size: 1.125rem;
    font-weight: 900;
    font-family: var(--font-secondary);
}

.transaction-amount.deposit,
.transaction-amount.receive_money {
    color: #16a34a;
}

.transaction-amount.withdraw,
.transaction-amount.payment {
    color: #dc2626;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #9ca3af;
}

.empty-state i {
    font-size: 4rem;
    opacity: 0.5;
}

.empty-state.small {
    padding: 40px 20px;
}

.empty-state.small i {
    font-size: 2.5rem;
}

/* Responsive */
@media (max-width: 991px) {
    .profile-header-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 24px;
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
    }
    
    .profile-name {
        font-size: 1.75rem;
    }
    
    .balance-amount {
        font-size: 2.5rem;
    }
}

@media (max-width: 575px) {
    .profile-avatar-section {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .wallet-actions {
        grid-template-columns: 1fr;
    }
    
    .profile-actions {
        width: 100%;
        flex-direction: column;
    }
    
    .profile-actions .btn {
        width: 100%;
    }
}
</style>
@endpush