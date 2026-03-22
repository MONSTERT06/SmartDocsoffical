@extends('layouts.app')

@section('title', 'Chỉnh sửa hồ sơ - SMART-DOCS')

@section('content')

<!-- Profile Edit Page -->
<div class="edit-profile-container">
    <div class="container py-5">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-user-pen me-3 text-yale-blue"></i>
                        Chỉnh sửa hồ sơ
                    </h1>
                    <p class="page-subtitle">Cập nhật thông tin cá nhân và tài khoản của bạn</p>
                </div>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    Quay lại
                </a>
            </div>
        </div>
        
        <!-- Edit Form -->
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="editProfileForm">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <!-- Left Column - Avatar & Verification -->
                <div class="col-lg-4">
                    <!-- Avatar Upload Card -->
                    <div class="upload-card">
                        <h5 class="upload-card-title">
                            <i class="fa-solid fa-image me-2"></i>
                            Ảnh đại diện
                        </h5>
                        
                        <div class="avatar-upload-section">
                            <div class="avatar-edit-wrapper">
                                <div class="avatar-edit-preview">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" 
                                             alt="{{ auth()->user()->name }}"
                                             id="avatarEditImage">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ECC815&color=162326&bold=true&size=300" 
                                             alt="{{ auth()->user()->name }}"
                                             id="avatarEditImage">
                                    @endif
                                    
                                    @if(auth()->user()->is_verified)
                                        <div class="verified-badge-edit">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <input type="file" 
                                       name="avatar" 
                                       id="avatarEditInput" 
                                       accept="image/*"
                                       onchange="previewAvatarEdit(event)">
                                
                                <div class="avatar-edit-actions">
                                    <button type="button" 
                                            class="btn btn-upload"
                                            onclick="document.getElementById('avatarEditInput').click()">
                                        <i class="fa-solid fa-camera me-2"></i>
                                        Đổi ảnh
                                    </button>
                                    @if(auth()->user()->avatar)
                                        <button type="button" class="btn btn-remove" onclick="removeAvatar()">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="upload-hints">
                                <p class="hint-item">
                                    <i class="fa-solid fa-info-circle me-2"></i>
                                    Kích thước tối đa: 5MB
                                </p>
                                <p class="hint-item">
                                    <i class="fa-solid fa-check me-2"></i>
                                    Định dạng: JPG, PNG, GIF
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Student ID Card Upload -->
                    @if(!auth()->user()->is_verified)
                        <div class="upload-card mt-4">
                            <h5 class="upload-card-title">
                                <i class="fa-solid fa-id-card me-2"></i>
                                Thẻ sinh viên
                            </h5>
                            
                            <div class="student-card-upload">
                                <div class="card-upload-area" id="cardUploadArea">
                                    <input type="file" 
                                           name="student_id_card" 
                                           id="studentCardInput" 
                                           accept="image/*"
                                           onchange="handleCardUpload(event)">
                                    
                                    <div class="card-upload-content" id="cardUploadContent">
                                        <div class="upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </div>
                                        <h6>Kéo thả ảnh vào đây</h6>
                                        <p class="text-muted">hoặc nhấn để chọn</p>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary mt-3"
                                                onclick="document.getElementById('studentCardInput').click()">
                                            <i class="fa-solid fa-file-image me-2"></i>
                                            Chọn file
                                        </button>
                                    </div>
                                    
                                    <div class="card-preview" id="cardPreview" style="display: none;">
                                        <img src="" alt="Preview" id="cardPreviewImage">
                                        <button type="button" 
                                                class="btn-remove-card" 
                                                onclick="removeCard()">
                                            <i class="fa-solid fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="verification-info">
                                    <div class="info-badge">
                                        <i class="fa-solid fa-shield-check me-2"></i>
                                        Nhận huy hiệu xác thực
                                    </div>
                                    <p class="info-text">
                                        Upload thẻ sinh viên để được xác thực và nhận các ưu đãi đặc biệt
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="verified-status-card mt-4">
                            <div class="verified-icon">
                                <i class="fa-solid fa-certificate"></i>
                            </div>
                            <h6>Tài khoản đã xác thực</h6>
                            <p class="mb-0">Bạn đã là thành viên được xác thực của SmartDocs</p>
                        </div>
                    @endif
                </div>
                
                <!-- Right Column - Form Fields -->
                <div class="col-lg-8">
                    <!-- Personal Information Card -->
                    <div class="form-card">
                        <div class="form-card-header">
                            <h5 class="form-card-title">
                                <i class="fa-solid fa-user-circle me-2"></i>
                                Thông tin cá nhân
                            </h5>
                        </div>
                        
                        <div class="form-card-body">
                            <div class="row g-3">
                                <!-- Full Name -->
                                <div class="col-12">
                                    <div class="form-group-edit">
                                        <label for="name" class="form-label-edit">
                                            <i class="fa-solid fa-user me-2"></i>
                                            Họ và tên
                                            <span class="required">*</span>
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               class="form-control-edit @error('name') is-invalid @enderror" 
                                               id="name"
                                               value="{{ old('name', auth()->user()->name) }}"
                                               required>
                                        @error('name')
                                            <div class="error-message">
                                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-group-edit">
                                        <label for="email" class="form-label-edit">
                                            <i class="fa-solid fa-envelope me-2"></i>
                                            Email
                                            <span class="required">*</span>
                                        </label>
                                        <input type="email" 
                                               name="email" 
                                               class="form-control-edit @error('email') is-invalid @enderror" 
                                               id="email"
                                               value="{{ old('email', auth()->user()->email) }}"
                                               required>
                                        @error('email')
                                            <div class="error-message">
                                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Phone -->
                                <div class="col-md-6">
                                    <div class="form-group-edit">
                                        <label for="phone" class="form-label-edit">
                                            <i class="fa-solid fa-phone me-2"></i>
                                            Số điện thoại
                                        </label>
                                        <input type="tel" 
                                               name="phone" 
                                               class="form-control-edit @error('phone') is-invalid @enderror" 
                                               id="phone"
                                               value="{{ old('phone', auth()->user()->phone) }}"
                                               placeholder="0123456789">
                                        @error('phone')
                                            <div class="error-message">
                                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Student ID -->
                                <div class="col-md-6">
                                    <div class="form-group-edit">
                                        <label for="student_id" class="form-label-edit">
                                            <i class="fa-solid fa-id-badge me-2"></i>
                                            Mã số sinh viên
                                        </label>
                                        <input type="text" 
                                               name="student_id" 
                                               class="form-control-edit" 
                                               id="student_id"
                                               value="{{ old('student_id', auth()->user()->student_id) }}"
                                               placeholder="MSSV của bạn">
                                    </div>
                                </div>
                                
                                <!-- University -->
                                <div class="col-md-6">
                                    <div class="form-group-edit">
                                        <label for="university" class="form-label-edit">
                                            <i class="fa-solid fa-building-columns me-2"></i>
                                            Trường học
                                        </label>
                                        <input type="text" 
                                               name="university" 
                                               class="form-control-edit" 
                                               id="university"
                                               value="{{ old('university', auth()->user()->university ?? '') }}"
                                               placeholder="Tên trường đại học">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Security Settings Card -->
                    <div class="form-card mt-4">
                        <div class="form-card-header">
                            <h5 class="form-card-title">
                                <i class="fa-solid fa-lock me-2"></i>
                                Đổi mật khẩu
                            </h5>
                            <p class="form-card-subtitle">Để trống nếu không muốn thay đổi</p>
                        </div>
                        
                        <div class="form-card-body">
                            <div class="row g-3">
                                <!-- Current Password -->
                                <div class="col-12">
                                    <div class="form-group-edit">
                                        <label for="current_password" class="form-label-edit">
                                            <i class="fa-solid fa-key me-2"></i>
                                            Mật khẩu hiện tại
                                        </label>
                                        <div class="password-input-wrapper">
                                            <input type="password" 
                                                   name="current_password" 
                                                   class="form-control-edit @error('current_password') is-invalid @enderror" 
                                                   id="current_password"
                                                   placeholder="Nhập mật khẩu hiện tại">
                                            <button type="button" 
                                                    class="password-toggle-edit" 
                                                    onclick="togglePasswordEdit('current_password')">
                                                <i class="fa-solid fa-eye" id="current_password-icon"></i>
                                            </button>
                                        </div>
                                        @error('current_password')
                                            <div class="error-message">
                                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- New Password -->
                                <div class="col-md-6">
                                    <div class="form-group-edit">
                                        <label for="password" class="form-label-edit">
                                            <i class="fa-solid fa-lock me-2"></i>
                                            Mật khẩu mới
                                        </label>
                                        <div class="password-input-wrapper">
                                            <input type="password" 
                                                   name="password" 
                                                   class="form-control-edit @error('password') is-invalid @enderror" 
                                                   id="password"
                                                   placeholder="Mật khẩu mới">
                                            <button type="button" 
                                                    class="password-toggle-edit" 
                                                    onclick="togglePasswordEdit('password')">
                                                <i class="fa-solid fa-eye" id="password-icon"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="error-message">
                                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Confirm Password -->
                                <div class="col-md-6">
                                    <div class="form-group-edit">
                                        <label for="password_confirmation" class="form-label-edit">
                                            <i class="fa-solid fa-lock me-2"></i>
                                            Xác nhận mật khẩu
                                        </label>
                                        <div class="password-input-wrapper">
                                            <input type="password" 
                                                   name="password_confirmation" 
                                                   class="form-control-edit" 
                                                   id="password_confirmation"
                                                   placeholder="Nhập lại mật khẩu mới">
                                            <button type="button" 
                                                    class="password-toggle-edit" 
                                                    onclick="togglePasswordEdit('password_confirmation')">
                                                <i class="fa-solid fa-eye" id="password_confirmation-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Actions -->
                    <div class="form-actions mt-4">
                        <button type="submit" class="btn btn-primary btn-save">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Lưu thay đổi
                        </button>
                        <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                            <i class="fa-solid fa-times me-2"></i>
                            Hủy bỏ
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ========================================
   PROFILE EDIT STYLES
   ======================================== */

.edit-profile-container {
    background: #f8f9fa;
    min-height: 100vh;
}

/* Page Header */
.page-header {
    background: white;
    padding: 32px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
}

.page-title {
    font-size: 2rem;
    font-weight: 900;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.page-subtitle {
    color: #6b7280;
    font-size: 1rem;
    margin: 0;
}

/* Upload Card */
.upload-card {
    background: white;
    border-radius: var(--radius-lg);
    padding: 32px;
    box-shadow: var(--shadow-sm);
}

.upload-card-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid #e5e7eb;
}

/* Avatar Edit Section */
.avatar-upload-section {
    text-align: center;
}

.avatar-edit-wrapper {
    margin-bottom: 24px;
}

.avatar-edit-preview {
    width: 200px;
    height: 200px;
    margin: 0 auto 24px;
    border-radius: 50%;
    border: 6px solid var(--jonquil);
    padding: 6px;
    background: white;
    position: relative;
    box-shadow: var(--shadow-md);
}

.avatar-edit-preview img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.verified-badge-edit {
    position: absolute;
    bottom: 12px;
    right: 12px;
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

.verified-badge-edit i {
    font-size: 1.5rem;
    color: var(--yale-blue);
}

.avatar-edit-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.btn-upload {
    flex: 1;
    max-width: 200px;
    padding: 12px 24px;
    background: var(--yale-blue);
    color: white;
    border: none;
    border-radius: var(--radius-md);
    font-weight: 700;
    transition: all 0.3s ease;
}

.btn-upload:hover {
    background: var(--carolina-blue);
    transform: translateY(-2px);
}

.btn-remove {
    width: 48px;
    height: 48px;
    background: #ef4444;
    color: white;
    border: none;
    border-radius: var(--radius-md);
    transition: all 0.3s ease;
}

.btn-remove:hover {
    background: #dc2626;
    transform: translateY(-2px);
}

.upload-hints {
    margin-top: 24px;
    padding: 16px;
    background: rgba(86, 166, 221, 0.05);
    border-radius: var(--radius-md);
    border-left: 4px solid var(--carolina-blue);
}

.hint-item {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 8px;
}

.hint-item:last-child {
    margin-bottom: 0;
}

/* Student Card Upload */
.student-card-upload {
    margin-top: 16px;
}

.card-upload-area {
    position: relative;
    border: 2px dashed var(--carolina-blue);
    border-radius: var(--radius-lg);
    padding: 40px 20px;
    text-align: center;
    transition: all 0.3s ease;
    background: rgba(86, 166, 221, 0.03);
    cursor: pointer;
}

.card-upload-area:hover {
    border-color: var(--yale-blue);
    background: rgba(86, 166, 221, 0.08);
}

.card-upload-area input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.upload-icon {
    font-size: 3rem;
    color: var(--carolina-blue);
    margin-bottom: 16px;
}

.card-upload-content h6 {
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.card-preview {
    position: relative;
}

.card-preview img {
    width: 100%;
    max-height: 300px;
    object-fit: contain;
    border-radius: var(--radius-md);
}

.btn-remove-card {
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

.btn-remove-card:hover {
    background: #dc2626;
    transform: scale(1.1);
}

.verification-info {
    margin-top: 20px;
    padding: 16px;
    background: rgba(20, 93, 145, 0.05);
    border-radius: var(--radius-md);
}

.info-badge {
    display: inline-block;
    background: var(--jonquil);
    color: var(--text-dark);
    padding: 6px 12px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.875rem;
    margin-bottom: 12px;
}

.info-text {
    font-size: 0.875rem;
    color: #6b7280;
    margin: 0;
}

/* Verified Status Card */
.verified-status-card {
    background: linear-gradient(135deg, var(--yale-blue) 0%, var(--carolina-blue) 100%);
    padding: 32px;
    border-radius: var(--radius-lg);
    text-align: center;
    color: white;
}

.verified-icon {
    width: 80px;
    height: 80px;
    background: rgba(236, 200, 21, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 2.5rem;
    color: var(--jonquil);
}

.verified-status-card h6 {
    font-size: 1.25rem;
    font-weight: 900;
    margin-bottom: 12px;
}

.verified-status-card p {
    color: rgba(255, 255, 255, 0.9);
}

/* Form Card */
.form-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
}

.form-card-header {
    padding: 32px 32px 0;
    margin-bottom: 24px;
}

.form-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.form-card-subtitle {
    font-size: 0.875rem;
    color: #6b7280;
    margin: 0;
}

.form-card-body {
    padding: 0 32px 32px;
}

/* Form Group */
.form-group-edit {
    margin-bottom: 24px;
}

.form-label-edit {
    font-size: 0.9rem;
    font-weight: 600;
    color: #4b5563;
    margin-bottom: 8px;
    display: block;
}

.required {
    color: #ef4444;
    margin-left: 4px;
}

.form-control-edit {
    width: 100%;
    height: 52px;
    padding: 12px 20px;
    border: 2px solid #e5e7eb;
    border-radius: var(--radius-md);
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f9fafb;
}

.form-control-edit:focus {
    border-color: var(--carolina-blue);
    background: white;
    box-shadow: 0 0 0 4px rgba(86, 166, 221, 0.1);
    outline: none;
}

.form-control-edit.is-invalid {
    border-color: #ef4444;
}

.error-message {
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 8px;
    display: flex;
    align-items: center;
}

/* Password Input */
.password-input-wrapper {
    position: relative;
}

.password-toggle-edit {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9ca3af;
    cursor: pointer;
    padding: 8px;
    transition: all 0.3s ease;
}

.password-toggle-edit:hover {
    color: var(--yale-blue);
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
}

.btn-save {
    min-width: 180px;
    padding: 14px 32px;
    font-size: 1.05rem;
    font-weight: 700;
    border-radius: var(--radius-md);
}

/* Responsive */
@media (max-width: 991px) {
    .page-header {
        padding: 24px;
    }
    
    .page-title {
        font-size: 1.75rem;
    }
    
    .upload-card,
    .form-card {
        padding: 24px;
    }
    
    .form-card-body {
        padding: 0 24px 24px;
    }
    
    .avatar-edit-preview {
        width: 160px;
        height: 160px;
    }
}

@media (max-width: 575px) {
    .form-actions {
        flex-direction: column-reverse;
    }
    
    .form-actions .btn {
        width: 100%;
    }
    
    .avatar-edit-actions {
        flex-direction: column;
    }
    
    .btn-upload {
        max-width: 100%;
    }
}
</style>
@endpush

@push('scripts')
<script>
function previewAvatarEdit(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarEditImage').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

function removeAvatar() {
    if (confirm('Bạn có chắc muốn xóa ảnh đại diện?')) {
        document.getElementById('avatarEditInput').value = '';
        const defaultAvatar = 'https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ECC815&color=162326&bold=true&size=300';
        document.getElementById('avatarEditImage').src = defaultAvatar;
    }
}

function handleCardUpload(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('cardPreviewImage').src = e.target.result;
            document.getElementById('cardUploadContent').style.display = 'none';
            document.getElementById('cardPreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}

function removeCard() {
    document.getElementById('studentCardInput').value = '';
    document.getElementById('cardUploadContent').style.display = 'block';
    document.getElementById('cardPreview').style.display = 'none';
}

function togglePasswordEdit(inputId) {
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

// Drag and drop for student card
const cardUploadArea = document.getElementById('cardUploadArea');

if (cardUploadArea) {
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        cardUploadArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        cardUploadArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        cardUploadArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        cardUploadArea.style.borderColor = 'var(--yale-blue)';
        cardUploadArea.style.background = 'rgba(86, 166, 221, 0.15)';
    }

    function unhighlight() {
        cardUploadArea.style.borderColor = 'var(--carolina-blue)';
        cardUploadArea.style.background = 'rgba(86, 166, 221, 0.03)';
    }

    cardUploadArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length) {
            document.getElementById('studentCardInput').files = files;
            handleCardUpload({ target: { files: files } });
        }
    }
}

// Success notification
document.getElementById('editProfileForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('.btn-save');
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Đang lưu...';
    submitBtn.disabled = true;
});
</script>
@endpush