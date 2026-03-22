@extends('layouts.guest')

@section('title', 'Đăng nhập - SmartDocs')

@section('content')

<!-- ============================================
     SPLIT-SCREEN LOGIN (50/50 Layout)
     Left: Branding with Abstract Shapes
     Right: Clean Login Form
     ============================================ -->
<div class="login-container">
    <div class="row g-0 h-100">
        
        <!-- ============================================
             LEFT COLUMN - BRANDING SIDE
             Dark gradient + Abstract shapes + Glassmorphism
             ============================================ -->
        <div class="col-lg-6 d-none d-lg-flex branding-side">
            <!-- Gradient Background -->
            <div class="branding-overlay"></div>
            
            <!-- Abstract Shapes (CSS Blobs) -->
            <div class="abstract-shapes">
                <div class="blob blob-1"></div>
                <div class="blob blob-2"></div>
                <div class="blob blob-3"></div>
            </div>
            
            <!-- Content -->
            <div class="branding-content">
                <!-- Logo/Brand -->
                <div class="brand-logo mb-5">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <h1>SmartDocs</h1>
                </div>
                
                <!-- Slogan -->
                <h2 class="slogan">
                    Quản trị tri thức số<br>
                    <span class="highlight">thời đại mới</span>
                </h2>
                
                <!-- Glassmorphism Card -->
                <div class="glass-card">
                    <div class="glass-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h4>Bảo mật tuyệt đối</h4>
                    <p>
                        Mã hóa AES-256 và xác thực đa yếu tố đảm bảo 
                        an toàn tuyệt đối cho dữ liệu của bạn.
                    </p>
                </div>
                
                <!-- Decorative Quote -->
                <div class="quote">
                    <i class="fa-solid fa-quote-left"></i>
                    <p>Tri thức là sức mạnh, quản lý tri thức là chiến lược</p>
                </div>
            </div>
        </div>
        
        <!-- ============================================
             RIGHT COLUMN - LOGIN FORM
             Clean white background
             ============================================ -->
        <div class="col-lg-6 form-side">
            <div class="form-container">
                
                <!-- Mobile Logo (visible only on mobile) -->
                <div class="mobile-logo d-lg-none text-center mb-4">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <h3>SmartDocs</h3>
                </div>
                
                <!-- Form Header -->
                <div class="form-header">
                    <h2>Chào mừng trở lại!</h2>
                    <p>Đăng nhập để tiếp tục quản lý tài liệu của bạn</p>
                </div>
                
                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="login-form" id="loginForm">
                    @csrf
                    
                    <!-- Email Input -->
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope input-icon"></i>
                            <input type="email" 
                                   class="form-control input-with-icon @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   placeholder="example@university.edu.vn"
                                   required 
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="error-message">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <!-- Password Input -->
                    <div class="form-group mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="password" class="form-label mb-0">Mật khẩu</label>
                            <a href="{{--{{ route('password.request') }}--}}#   " class="forgot-password">
                                Quên mật khẩu?
                            </a>
                        </div>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input type="password" 
                                   class="form-control input-with-icon @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Nhập mật khẩu của bạn"
                                   required>
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fa-solid fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="error-message">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <!-- Remember Me Checkbox -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="remember" 
                               name="remember"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Ghi nhớ đăng nhập
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary btn-login w-100 mb-4">
                        <span>Đăng nhập</span>
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>
                    
                    <!-- Divider -->
                    <div class="divider">
                        <span>Hoặc đăng nhập với</span>
                    </div>
                    
                    <!-- Social Login Buttons -->
                    <div class="social-login mb-4">
                        <button type="button" class="btn btn-social btn-google">
                            <i class="fa-brands fa-google"></i>
                            <span>Google</span>
                        </button>
                        <button type="button" class="btn btn-social btn-microsoft">
                            <i class="fa-brands fa-microsoft"></i>
                            <span>Microsoft</span>
                        </button>
                    </div>
                    
                    <!-- Register Link -->
                    <div class="text-center register-link">
                        <p>
                            Chưa có tài khoản? 
                            <a href="{{ route('register') }}">Đăng ký ngay</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>

@endsection

@push('styles')
<style>
/* ============================================
   SPLIT-SCREEN LOGIN STYLES
   ============================================ */

/* Container */
.login-container {
    min-height: 100vh;
    width: 100%;
    overflow: hidden;
}

.login-container .row {
    min-height: 100vh;
}

/* ============================================
   LEFT SIDE - BRANDING
   ============================================ */
.branding-side {
    position: relative;
    background: linear-gradient(135deg, var(--yale-blue) 0%, var(--dark-blue) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px;
    overflow: hidden;
}

/* Overlay for depth */
.branding-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 30% 50%, rgba(255, 195, 0, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

/* Abstract Shapes (CSS Blobs) */
.abstract-shapes {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    overflow: hidden;
    pointer-events: none;
}

.blob {
    position: absolute;
    border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
    background: rgba(255, 195, 0, 0.15);
    backdrop-filter: blur(60px);
    filter: blur(40px);
    animation: blob-float 20s ease-in-out infinite;
}

.blob-1 {
    width: 400px;
    height: 400px;
    top: -100px;
    left: -100px;
    animation-delay: 0s;
}

.blob-2 {
    width: 500px;
    height: 500px;
    bottom: -150px;
    right: -150px;
    animation-delay: 5s;
}

.blob-3 {
    width: 350px;
    height: 350px;
    top: 40%;
    right: 10%;
    animation-delay: 10s;
}

@keyframes blob-float {
    0%, 100% {
        transform: translate(0, 0) rotate(0deg);
    }
    33% {
        transform: translate(30px, -30px) rotate(120deg);
    }
    66% {
        transform: translate(-20px, 20px) rotate(240deg);
    }
}

/* Branding Content */
.branding-content {
    position: relative;
    z-index: 2;
    max-width: 500px;
    color: var(--text-light);
}

/* Brand Logo */
.brand-logo {
    display: flex;
    align-items: center;
    gap: 16px;
}

.brand-logo i {
    font-size: 3rem;
    color: var(--accent-gold);
}

.brand-logo h1 {
    font-size: 2.5rem;
    font-weight: 900;
    margin: 0;
    letter-spacing: -1px;
}

/* Slogan */
.slogan {
    font-size: 2.5rem;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 40px;
}

.slogan .highlight {
    color: var(--accent-gold);
    font-weight: 900;
}

/* Glassmorphism Card */
.glass-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: var(--radius-lg);
    padding: 32px;
    margin-bottom: 40px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.glass-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 195, 0, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
}

.glass-icon i {
    font-size: 1.75rem;
    color: var(--accent-gold);
}

.glass-card h4 {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.glass-card p {
    font-size: 0.95rem;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.85);
    margin: 0;
}

/* Quote */
.quote {
    display: flex;
    gap: 16px;
    align-items: start;
    padding: 20px 0;
}

.quote i {
    font-size: 1.5rem;
    color: var(--accent-gold);
    opacity: 0.5;
}

.quote p {
    font-size: 1.1rem;
    font-style: italic;
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* ============================================
   RIGHT SIDE - LOGIN FORM
   ============================================ */
.form-side {
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.form-container {
    width: 100%;
    max-width: 480px;
    padding: 20px;
}

/* Mobile Logo */
.mobile-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    color: var(--yale-blue);
}

.mobile-logo i {
    font-size: 2rem;
}

.mobile-logo h3 {
    font-size: 1.75rem;
    font-weight: 900;
    margin: 0;
}

/* Form Header */
.form-header {
    margin-bottom: 40px;
    text-align: center;
}

.form-header h2 {
    font-size: 2rem;
    font-weight: 900;
    color: var(--yale-blue);
    margin-bottom: 12px;
}

.form-header p {
    font-size: 1rem;
    color: #6c757d;
    margin: 0;
}

/* Form Styles */
.login-form {
    margin-top: 32px;
}

.form-group {
    margin-bottom: 24px;
}

.form-label {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 8px;
}

/* Input with Icon */
.input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #adb5bd;
    font-size: 1.1rem;
    pointer-events: none;
    z-index: 2;
}

.input-with-icon {
    padding-left: 48px;
    padding-right: 48px;
    height: 52px;
    border: 2px solid var(--border-light);
    border-radius: var(--radius-md);
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.input-with-icon:focus {
    border-color: var(--yale-blue);
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(0, 53, 102, 0.1);
}

.input-with-icon.is-invalid {
    border-color: #dc3545;
    padding-right: 48px;
}

/* Toggle Password Button */
.toggle-password {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #adb5bd;
    cursor: pointer;
    padding: 8px;
    z-index: 2;
    transition: color 0.3s ease;
}

.toggle-password:hover {
    color: var(--yale-blue);
}

/* Forgot Password Link */
.forgot-password {
    font-size: 0.875rem;
    color: var(--yale-blue);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.forgot-password:hover {
    color: var(--dark-blue);
    text-decoration: underline;
}

/* Error Message */
.error-message {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Checkbox */
.form-check-input {
    width: 20px;
    height: 20px;
    border: 2px solid var(--border-light);
    border-radius: 4px;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: var(--yale-blue);
    border-color: var(--yale-blue);
}

.form-check-label {
    font-size: 0.9rem;
    color: var(--text-dark);
    cursor: pointer;
    margin-left: 8px;
}

/* Login Button */
.btn-login {
    height: 52px;
    background: linear-gradient(135deg, var(--yale-blue) 0%, var(--dark-blue) 100%);
    border: none;
    border-radius: var(--radius-md);
    font-size: 1.05rem;
    font-weight: 700;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-login::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-login:hover::before {
    left: 100%;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 53, 102, 0.3);
}

/* Divider */
.divider {
    position: relative;
    text-align: center;
    margin: 32px 0;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    height: 1px;
    background: var(--border-light);
}

.divider span {
    position: relative;
    background: white;
    padding: 0 16px;
    font-size: 0.875rem;
    color: #6c757d;
    z-index: 1;
}

/* Social Login Buttons */
.social-login {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.btn-social {
    height: 48px;
    border: 2px solid var(--border-light);
    border-radius: var(--radius-md);
    background: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.btn-social i {
    font-size: 1.25rem;
}

.btn-google {
    color: #ea4335;
    border-color: #ea4335;
}

.btn-google:hover {
    background: #ea4335;
    color: white;
}

.btn-microsoft {
    color: #00a4ef;
    border-color: #00a4ef;
}

.btn-microsoft:hover {
    background: #00a4ef;
    color: white;
}

/* Register Link */
.register-link {
    margin-top: 24px;
}

.register-link p {
    color: #6c757d;
    margin: 0;
}

.register-link a {
    color: var(--yale-blue);
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.register-link a:hover {
    color: var(--dark-blue);
    text-decoration: underline;
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

/* Tablet & Below */
@media (max-width: 991px) {
    .form-container {
        max-width: 500px;
    }
}

/* Mobile */
@media (max-width: 575px) {
    .form-side {
        padding: 30px 20px;
    }
    
    .form-header h2 {
        font-size: 1.75rem;
    }
    
    .social-login {
        grid-template-columns: 1fr;
    }
    
    .input-with-icon {
        height: 48px;
        font-size: 0.95rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
/* ============================================
   PASSWORD TOGGLE FUNCTIONALITY
   ============================================ */
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

/* ============================================
   FORM VALIDATION ENHANCEMENT
   ============================================ */
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    
    // Add input animation on focus
    const inputs = document.querySelectorAll('.input-with-icon');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('.input-icon').style.color = '#003566';
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.querySelector('.input-icon').style.color = '#adb5bd';
            }
        });
    });
    
    // Form submit handling
    loginForm.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.btn-login');
        const btnText = submitBtn.querySelector('span');
        const btnIcon = submitBtn.querySelector('i');
        
        // Change button text and icon
        btnText.textContent = 'Đang đăng nhập...';
        btnIcon.classList.remove('fa-arrow-right');
        btnIcon.classList.add('fa-spinner', 'fa-spin');
        
        // Disable button
        submitBtn.disabled = true;
    });
});
</script>
@endpush