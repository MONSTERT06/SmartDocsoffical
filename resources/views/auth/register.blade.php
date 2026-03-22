@extends('layouts.app')

@section('title', 'Đăng ký - SMART-DOCS')

@section('content')

<!-- Register Page - Centered Card Design -->
<div class="auth-container-register">
    <div class="container py-5">
        <!-- Register Card -->
        <div class="register-card">
            <div class="row g-0">
                <!-- Left Side - Form -->
                <div class="col-lg-8">
                    <div class="register-form-wrapper">
                        <!-- Header -->
                        <div class="register-header mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div>
                                    <h2 class="register-title">Tạo tài khoản mới</h2>
                                    <p class="register-subtitle">Tham gia cộng đồng 8,300+ sinh viên</p>
                                </div>
                                <div class="text-end d-none d-md-block">
                                    <span class="brand-logo-dark" style="font-size: 2rem;">smartdocs</span>
                                </div>
                            </div>
                            
                            <!-- Progress Steps -->
                            <div class="progress-steps mb-4">
                                <div class="progress-step active" data-step="1">
                                    <div class="step-circle">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <span class="step-label">Thông tin</span>
                                </div>
                                <div class="progress-line"></div>
                                <div class="progress-step" data-step="2">
                                    <div class="step-circle">
                                        <i class="fa-solid fa-id-card"></i>
                                    </div>
                                    <span class="step-label">Xác thực</span>
                                </div>
                                <div class="progress-line"></div>
                                <div class="progress-step" data-step="3">
                                    <div class="step-circle">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <span class="step-label">Hoàn tất</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Register Form -->
                        <form action="{{ route('register') }}" method="POST" class="register-form" id="registerForm">
                            @csrf
                            
                            <!-- Step 1: Basic Info -->
                            <div class="form-step active" id="step-1">
                                <h5 class="step-title mb-4">
                                    <i class="fa-solid fa-user-circle me-2 text-yale-blue"></i>
                                    Thông tin cơ bản
                                </h5>
                                
                                <div class="row g-3">
                                    <!-- Full Name -->
                                    <div class="col-12">
                                        <div class="form-floating-custom">
                                            <div class="input-icon-wrapper">
                                                <i class="fa-solid fa-user input-icon"></i>
                                                <input type="text" 
                                                       name="name" 
                                                       class="form-control form-control-custom @error('name') is-invalid @enderror" 
                                                       id="name"
                                                       placeholder="Họ và tên"
                                                       value="{{ old('name') }}"
                                                       required>
                                                <label for="name">Họ và tên</label>
                                            </div>
                                            @error('name')
                                                <div class="invalid-feedback-custom">
                                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Email -->
                                    <div class="col-12">
                                        <div class="form-floating-custom">
                                            <div class="input-icon-wrapper">
                                                <i class="fa-solid fa-envelope input-icon"></i>
                                                <input type="email" 
                                                       name="email" 
                                                       class="form-control form-control-custom @error('email') is-invalid @enderror" 
                                                       id="email"
                                                       placeholder="Email sinh viên"
                                                       value="{{ old('email') }}"
                                                       required>
                                                <label for="email">Email sinh viên</label>
                                            </div>
                                            <small class="form-text-hint">
                                                <i class="fa-solid fa-info-circle me-1"></i>
                                                Sử dụng email @edu.vn hoặc email trường
                                            </small>
                                            @error('email')
                                                <div class="invalid-feedback-custom">
                                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Phone -->
                                    <div class="col-md-6">
                                        <div class="form-floating-custom">
                                            <div class="input-icon-wrapper">
                                                <i class="fa-solid fa-phone input-icon"></i>
                                                <input type="tel" 
                                                       name="phone" 
                                                       class="form-control form-control-custom @error('phone') is-invalid @enderror" 
                                                       id="phone"
                                                       placeholder="Số điện thoại"
                                                       value="{{ old('phone') }}">
                                                <label for="phone">Số điện thoại</label>
                                            </div>
                                            @error('phone')
                                                <div class="invalid-feedback-custom">
                                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Student ID -->
                                    <div class="col-md-6">
                                        <div class="form-floating-custom">
                                            <div class="input-icon-wrapper">
                                                <i class="fa-solid fa-id-badge input-icon"></i>
                                                <input type="text" 
                                                       name="student_id" 
                                                       class="form-control form-control-custom" 
                                                       id="student_id"
                                                       placeholder="Mã số sinh viên"
                                                       value="{{ old('student_id') }}">
                                                <label for="student_id">MSSV (Tùy chọn)</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Password -->
                                    <div class="col-md-6">
                                        <div class="form-floating-custom">
                                            <div class="input-icon-wrapper">
                                                <i class="fa-solid fa-lock input-icon"></i>
                                                <input type="password" 
                                                       name="password" 
                                                       class="form-control form-control-custom @error('password') is-invalid @enderror" 
                                                       id="password"
                                                       placeholder="Mật khẩu"
                                                       required>
                                                <label for="password">Mật khẩu</label>
                                                <button type="button" 
                                                        class="password-toggle" 
                                                        onclick="togglePassword('password')">
                                                    <i class="fa-solid fa-eye" id="password-icon"></i>
                                                </button>
                                            </div>
                                            @error('password')
                                                <div class="invalid-feedback-custom">
                                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Confirm Password -->
                                    <div class="col-md-6">
                                        <div class="form-floating-custom">
                                            <div class="input-icon-wrapper">
                                                <i class="fa-solid fa-lock input-icon"></i>
                                                <input type="password" 
                                                       name="password_confirmation" 
                                                       class="form-control form-control-custom" 
                                                       id="password_confirmation"
                                                       placeholder="Xác nhận mật khẩu"
                                                       required>
                                                <label for="password_confirmation">Xác nhận mật khẩu</label>
                                                <button type="button" 
                                                        class="password-toggle" 
                                                        onclick="togglePassword('password_confirmation')">
                                                    <i class="fa-solid fa-eye" id="password_confirmation-icon"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-primary btn-auth px-5" onclick="nextStep()">
                                        Tiếp tục <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Step 2: Verification -->
                            <div class="form-step" id="step-2">
                                <h5 class="step-title mb-4">
                                    <i class="fa-solid fa-shield-check me-2 text-yale-blue"></i>
                                    Xác thực sinh viên
                                </h5>
                                
                                <!-- Avatar Upload -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Ảnh đại diện</label>
                                    <div class="avatar-upload-wrapper">
                                        <div class="avatar-preview" id="avatarPreview">
                                            <img src="https://ui-avatars.com/api/?name=User&background=ECC815&color=162326&bold=true" 
                                                 alt="Avatar" 
                                                 id="avatarImage">
                                        </div>
                                        <div class="avatar-upload-btn">
                                            <input type="file" 
                                                   name="avatar" 
                                                   id="avatar" 
                                                   accept="image/*"
                                                   onchange="previewAvatar(event)">
                                            <label for="avatar">
                                                <i class="fa-solid fa-camera me-2"></i>
                                                Chọn ảnh
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Student ID Card Upload -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Thẻ sinh viên (Tùy chọn)</label>
                                    <div class="file-upload-area" id="studentCardArea">
                                        <input type="file" 
                                               name="student_id_card" 
                                               id="student_id_card" 
                                               accept="image/*"
                                               onchange="handleFileSelect(event)">
                                        <div class="file-upload-content">
                                            <i class="fa-solid fa-cloud-arrow-up mb-3"></i>
                                            <h6>Kéo thả ảnh thẻ sinh viên vào đây</h6>
                                            <p class="text-muted mb-3">hoặc nhấn để chọn file</p>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('student_id_card').click()">
                                                <i class="fa-solid fa-file-image me-2"></i>
                                                Chọn file
                                            </button>
                                            <p class="file-hint mt-3">
                                                <i class="fa-solid fa-info-circle me-1"></i>
                                                JPG, PNG tối đa 5MB
                                            </p>
                                        </div>
                                        <div class="file-preview" id="filePreview" style="display: none;">
                                            <img src="" alt="Preview" id="previewImage">
                                            <button type="button" class="btn-remove-file" onclick="removeFile()">
                                                <i class="fa-solid fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="form-text-hint">
                                        <i class="fa-solid fa-shield-check me-1"></i>
                                        Upload thẻ sinh viên để được xác thực và nhận huy hiệu
                                    </small>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary px-4" onclick="prevStep()">
                                        <i class="fa-solid fa-arrow-left me-2"></i>
                                        Quay lại
                                    </button>
                                    <button type="button" class="btn btn-primary btn-auth px-5" onclick="nextStep()">
                                        Tiếp tục <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Step 3: Terms & Submit -->
                            <div class="form-step" id="step-3">
                                <h5 class="step-title mb-4">
                                    <i class="fa-solid fa-file-contract me-2 text-yale-blue"></i>
                                    Điều khoản và Hoàn tất
                                </h5>
                                
                                <!-- Terms Box -->
                                <div class="terms-box mb-4">
                                    <h6 class="fw-bold mb-3">Điều khoản sử dụng</h6>
                                    <div class="terms-content">
                                        <p>Bằng cách đăng ký tài khoản, bạn đồng ý với:</p>
                                        <ul>
                                            <li>Điều khoản sử dụng dịch vụ SmartDocs</li>
                                            <li>Chính sách bảo mật thông tin cá nhân</li>
                                            <li>Quy định về giao dịch và thanh toán</li>
                                            <li>Cam kết không vi phạm bản quyền tài liệu</li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <!-- Agreements -->
                                <div class="mb-4">
                                    <div class="form-check-custom mb-3">
                                        <input type="checkbox" 
                                               class="form-check-input-custom" 
                                               name="terms" 
                                               id="terms"
                                               required>
                                        <label class="form-check-label-custom" for="terms">
                                            Tôi đồng ý với 
                                            <a href="#" class="text-yale-blue fw-bold">Điều khoản sử dụng</a> 
                                            và 
                                            <a href="#" class="text-yale-blue fw-bold">Chính sách bảo mật</a>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check-custom">
                                        <input type="checkbox" 
                                               class="form-check-input-custom" 
                                               name="newsletter" 
                                               id="newsletter">
                                        <label class="form-check-label-custom" for="newsletter">
                                            Nhận thông báo về tài liệu mới và ưu đãi đặc biệt
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary px-4" onclick="prevStep()">
                                        <i class="fa-solid fa-arrow-left me-2"></i>
                                        Quay lại
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-auth px-5">
                                        <i class="fa-solid fa-check me-2"></i>
                                        Hoàn tất đăng ký
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Login Link -->
                        <div class="auth-footer mt-4">
                            <p class="mb-0">
                                Đã có tài khoản? 
                                <a href="{{ route('login') }}" class="auth-link">
                                    Đăng nhập ngay <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Benefits -->
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="register-benefits">
                        <h5 class="benefits-title mb-4">Tại sao nên tham gia?</h5>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div class="benefit-content">
                                <h6>Kho tài liệu khổng lồ</h6>
                                <p>12,500+ tài liệu từ mọi chuyên ngành</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div class="benefit-content">
                                <h6>An toàn & Bảo mật</h6>
                                <p>Giao dịch được bảo vệ 100%</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fa-solid fa-repeat"></i>
                            </div>
                            <div class="benefit-content">
                                
                                <h6>Trao đổi miễn phí</h6>
                                <p>Đổi tài liệu không cần dùng tiền</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div class="benefit-content">
                                <h6>Cộng đồng 8,300+</h6>
                                <p>Kết nối với sinh viên toàn quốc</p>
                            </div>
                        </div>
                        
                        <div class="benefit-cta mt-4">
                            <div class="cta-badge">
                                <i class="fa-solid fa-gift me-2"></i>
                                Ưu đãi đăng ký mới
                            </div>
                            <h6 class="mt-3 mb-2">Tặng 50,000đ vào ví</h6>
                            <p class="mb-0">Khi hoàn tất xác thực sinh viên</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ========================================
   REGISTER PAGE STYLES
   ======================================== */

.auth-container-register {
    min-height: 100vh;
    background: linear-gradient(135deg, rgba(20, 93, 145, 0.03) 0%, rgba(119, 180, 228, 0.05) 100%);
    padding: 60px 0;
}

.register-card {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    border: 2px solid rgba(86, 166, 221, 0.1);
}

.register-form-wrapper {
    padding: 60px;
}

.register-header {
    margin-bottom: 40px;
}

.register-title {
    font-size: 2rem;
    font-weight: 900;
    color: var(--yale-blue);
    margin-bottom: 8px;
}

.register-subtitle {
    color: #6b7280;
    font-size: 1rem;
    margin: 0;
}

/* Progress Steps */
.progress-steps {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px;
    background: rgba(86, 166, 221, 0.05);
    border-radius: var(--radius-lg);
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    flex: 0 0 auto;
}

.step-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e5e7eb;
    color: #9ca3af;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    transition: all 0.3s ease;
}

.progress-step.active .step-circle {
    background: linear-gradient(135deg, var(--yale-blue), var(--carolina-blue));
    color: white;
}

.progress-step.completed .step-circle {
    background: var(--jonquil);
    color: var(--text-dark);
}

.step-label {
    font-size: 0.875rem;
    color: #9ca3af;
    font-weight: 600;
}

.progress-step.active .step-label {
    color: var(--yale-blue);
}

.progress-line {
    flex: 1;
    height: 2px;
    background: #e5e7eb;
    margin: 0 12px;
}

/* Form Steps */
.form-step {
    display: none;
}

.form-step.active {
    display: block;
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.step-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-dark);
    padding-bottom: 16px;
    border-bottom: 2px solid #e5e7eb;
}

.form-text-hint {
    display: block;
    color: #6b7280;
    font-size: 0.825rem;
    margin-top: 6px;
}

/* Avatar Upload */
.avatar-upload-wrapper {
    display: flex;
    align-items: center;
    gap: 24px;
}

.avatar-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid var(--jonquil);
    padding: 4px;
    background: white;
    box-shadow: var(--shadow-md);
}

.avatar-preview img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-upload-btn input[type="file"] {
    display: none;
}

.avatar-upload-btn label {
    display: inline-block;
    padding: 12px 24px;
    background: var(--yale-blue);
    color: white;
    border-radius: var(--radius-md);
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.avatar-upload-btn label:hover {
    background: var(--carolina-blue);
    transform: translateY(-2px);
}

/* File Upload Area */
.file-upload-area {
    position: relative;
    border: 2px dashed var(--carolina-blue);
    border-radius: var(--radius-lg);
    padding: 40px;
    text-align: center;
    transition: all 0.3s ease;
    background: rgba(86, 166, 221, 0.03);
}

.file-upload-area:hover {
    border-color: var(--yale-blue);
    background: rgba(86, 166, 221, 0.08);
}

.file-upload-area input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.file-upload-content i {
    font-size: 3rem;
    color: var(--carolina-blue);
}

.file-upload-content h6 {
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.file-hint {
    color: #9ca3af;
    font-size: 0.825rem;
    margin: 0;
}

.file-preview {
    position: relative;
}

.file-preview img {
    width: 100%;
    max-height: 300px;
    object-fit: contain;
    border-radius: var(--radius-md);
}

.btn-remove-file {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 36px;
    height: 36px;
    background: #ef4444;
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-remove-file:hover {
    background: #dc2626;
    transform: scale(1.1);
}

/* Terms Box */
.terms-box {
    background: rgba(20, 93, 145, 0.05);
    border-radius: var(--radius-lg);
    padding: 24px;
    border-left: 4px solid var(--yale-blue);
}

.terms-content {
    max-height: 200px;
    overflow-y: auto;
    font-size: 0.925rem;
    color: #4b5563;
}

.terms-content ul {
    padding-left: 20px;
}

.terms-content li {
    margin-bottom: 8px;
}

/* Benefits Sidebar */
.register-benefits {
    background: linear-gradient(135deg, var(--yale-blue) 0%, var(--carolina-blue) 100%);
    padding: 60px 40px;
    height: 100%;
    color: white;
}

.benefits-title {
    font-size: 1.5rem;
    font-weight: 900;
    color: var(--jonquil);
}

.benefit-item {
    display: flex;
    gap: 16px;
    margin-bottom: 32px;
    padding-bottom: 32px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.benefit-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.benefit-icon {
    width: 48px;
    height: 48px;
    background: rgba(236, 200, 21, 0.2);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--jonquil);
    flex-shrink: 0;
}

.benefit-content h6 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.benefit-content p {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.85);
    margin: 0;
}

.benefit-cta {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: var(--radius-lg);
    padding: 24px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.cta-badge {
    display: inline-block;
    background: var(--jonquil);
    color: var(--text-dark);
    padding: 8px 16px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.875rem;
}

.benefit-cta h6 {
    font-size: 1.25rem;
    font-weight: 900;
    color: var(--jonquil);
}

.benefit-cta p {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.9);
}

/* Responsive */
@media (max-width: 991px) {
    .register-form-wrapper {
        padding: 40px 24px;
    }
    
    .register-title {
        font-size: 1.75rem;
    }
    
    .progress-steps {
        padding: 16px;
    }
    
    .step-circle {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .step-label {
        font-size: 0.75rem;
    }
}

@media (max-width: 575px) {
    .avatar-upload-wrapper {
        flex-direction: column;
    }
    
    .step-label {
        display: none;
    }
}
</style>
@endpush

@push('scripts')
<script>
let currentStep = 1;

function nextStep() {
    if (validateStep(currentStep)) {
        // Hide current step
        document.getElementById('step-' + currentStep).classList.remove('active');
        document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.remove('active');
        document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.add('completed');
        
        // Show next step
        currentStep++;
        document.getElementById('step-' + currentStep).classList.add('active');
        document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.add('active');
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function prevStep() {
    // Hide current step
    document.getElementById('step-' + currentStep).classList.remove('active');
    document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.remove('active');
    
    // Show previous step
    currentStep--;
    document.getElementById('step-' + currentStep).classList.add('active');
    document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.remove('completed');
    document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.add('active');
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function validateStep(step) {
    if (step === 1) {
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        
        if (!name || !email || !password || !passwordConfirm) {
            alert('Vui lòng điền đầy đủ thông tin bắt buộc');
            return false;
        }
        
        if (password !== passwordConfirm) {
            alert('Mật khẩu xác nhận không khớp');
            return false;
        }
    }
    
    return true;
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + '-icon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarImage').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.querySelector('.file-upload-content').style.display = 'none';
            document.getElementById('filePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}

function removeFile() {
    document.getElementById('student_id_card').value = '';
    document.querySelector('.file-upload-content').style.display = 'block';
    document.getElementById('filePreview').style.display = 'none';
}

// Drag and drop
const uploadArea = document.getElementById('studentCardArea');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    uploadArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    uploadArea.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    uploadArea.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
    uploadArea.style.borderColor = 'var(--yale-blue)';
    uploadArea.style.background = 'rgba(86, 166, 221, 0.15)';
}

function unhighlight(e) {
    uploadArea.style.borderColor = 'var(--carolina-blue)';
    uploadArea.style.background = 'rgba(86, 166, 221, 0.03)';
}

uploadArea.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    
    if (files.length) {
        document.getElementById('student_id_card').files = files;
        handleFileSelect({ target: { files: files } });
    }
}
</script>
@endpush