@extends('layouts.app')

@section('title', 'Đăng tài liệu mới - SmartDocs')

@section('content')

<!-- ============================================
     PRODUCT CREATE PAGE
     Upload tài liệu với Drag & Drop
     ============================================ -->
<div class="create-product-container">
    <div class="container py-5">
        
        <!-- Page Header -->
        <div class="page-header mb-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="page-title">
                        <i class="fa-solid fa-cloud-arrow-up me-3"></i>
                        Đăng tài liệu mới
                    </h1>
                    <p class="page-subtitle">
                        Chia sẻ kiến thức của bạn với cộng đồng sinh viên
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        Quay lại
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <form action="{{ route('products.store') }}" 
              method="POST" 
              enctype="multipart/form-data" 
              id="productCreateForm"
              class="product-form">
            @csrf

            <div class="row g-4">
                
                <!-- ============================================
                     LEFT COLUMN - IMAGE UPLOAD
                     ============================================ -->
                <div class="col-lg-5">
                    <div class="upload-section">
                        <h5 class="section-title">
                            <i class="fa-solid fa-images me-2"></i>
                            Hình ảnh tài liệu
                        </h5>

                        <!-- Drag & Drop Zone -->
                        <div class="drag-drop-zone" id="dragDropZone">
                            <input type="file" 
                                   name="images[]" 
                                   id="imageInput" 
                                   multiple 
                                   accept="image/*"
                                   hidden>
                            
                            <div class="drop-zone-content" id="dropZoneContent">
                                <div class="upload-icon">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <h4>Kéo thả ảnh vào đây</h4>
                                <p>hoặc</p>
                                <button type="button" 
                                        class="btn btn-upload" 
                                        onclick="document.getElementById('imageInput').click()">
                                    <i class="fa-solid fa-folder-open me-2"></i>
                                    Chọn ảnh từ máy tính
                                </button>
                                <div class="upload-hints">
                                    <p>
                                        <i class="fa-solid fa-info-circle me-2"></i>
                                        Hỗ trợ: JPG, PNG, GIF (Tối đa 5MB/ảnh)
                                    </p>
                                    <p>
                                        <i class="fa-solid fa-check-circle me-2"></i>
                                        Ảnh đầu tiên sẽ là ảnh bìa
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Image Preview Grid -->
                        <div class="preview-grid" id="previewGrid" style="display: none;">
                            <!-- Preview items will be inserted here by JavaScript -->
                        </div>

                        <!-- Error message for images -->
                        @error('images')
                            <div class="error-message mt-3">
                                <i class="fa-solid fa-circle-exclamation me-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        @error('images.*')
                            <div class="error-message mt-3">
                                <i class="fa-solid fa-circle-exclamation me-2"></i>
                                {{ $message }}
                            </div>
                        @enderror

                        <!-- Upload Tips -->
                        <div class="upload-tips mt-4">
                            <h6><i class="fa-solid fa-lightbulb me-2"></i>Mẹo chụp ảnh tốt:</h6>
                            <ul>
                                <li>Đảm bảo ảnh rõ nét, đủ sáng</li>
                                <li>Chụp toàn bộ trang, không bị cắt</li>
                                <li>Nên chụp từng trang riêng để dễ xem</li>
                                <li>Ảnh bìa nên là trang đầu tiên</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- ============================================
                     RIGHT COLUMN - PRODUCT INFORMATION
                     ============================================ -->
                <div class="col-lg-7">
                    
                    <!-- Basic Information Section -->
                    <div class="info-section mb-4">
                        <h5 class="section-title">
                            <i class="fa-solid fa-file-lines me-2"></i>
                            Thông tin cơ bản
                        </h5>

                        <!-- Product Name -->
                        <div class="form-group-modern mb-4">
                            <label for="name" class="form-label-modern">
                                Tên tài liệu
                                <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control-modern @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}"
                                   placeholder="VD: Giáo trình Lập trình Web - Laravel Framework"
                                   required>
                            @error('name')
                                <div class="error-message">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="form-group-modern mb-4">
                            <label for="category_id" class="form-label-modern">
                                Danh mục
                                <span class="required">*</span>
                            </label>
                            <select class="form-select-modern @error('category_id') is-invalid @enderror" 
                                    id="category_id" 
                                    name="category_id" 
                                    required>
                                <option value="" disabled selected>Chọn danh mục</option>
                                @foreach($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="error-message">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Grid 2 columns for Price & Condition -->
                        <div class="row g-3 mb-4">
                            <!-- Price -->
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="price" class="form-label-modern">
                                        Giá bán
                                        <span class="required">*</span>
                                    </label>
                                    <div class="input-with-unit">
                                        <input type="number" 
                                               class="form-control-modern @error('price') is-invalid @enderror" 
                                               id="price" 
                                               name="price" 
                                               value="{{ old('price') }}"
                                               placeholder="50000"
                                               min="0"
                                               step="1000"
                                               required>
                                        <span class="input-unit">VNĐ</span>
                                    </div>
                                    @error('price')
                                        <div class="error-message">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Condition -->
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label for="condition_percent" class="form-label-modern">
                                        Tình trạng
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-select-modern @error('condition_percent') is-invalid @enderror" 
                                            id="condition_percent" 
                                            name="condition_percent" 
                                            required>
                                        <option value="" disabled selected>Chọn tình trạng</option>
                                        <option value="100" {{ old('condition_percent') == 100 ? 'selected' : '' }}>
                                            Mới 100%
                                        </option>
                                        <option value="95" {{ old('condition_percent') == 95 ? 'selected' : '' }}>
                                            Như mới 95%
                                        </option>
                                        <option value="90" {{ old('condition_percent') == 90 ? 'selected' : '' }}>
                                            Rất tốt 90%
                                        </option>
                                        <option value="80" {{ old('condition_percent') == 80 ? 'selected' : '' }}>
                                            Tốt 80%
                                        </option>
                                        <option value="70" {{ old('condition_percent') == 70 ? 'selected' : '' }}>
                                            Khá 70%
                                        </option>
                                    </select>
                                    @error('condition_percent')
                                        <div class="error-message">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="form-group-modern mb-4">
                            <label for="description" class="form-label-modern">
                                Mô tả chi tiết
                            </label>
                            <textarea class="form-textarea-modern @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="6"
                                      placeholder="Mô tả chi tiết về tài liệu: nội dung, tình trạng, lý do bán...">{{ old('description') }}</textarea>
                            <div class="textarea-counter">
                                <span id="charCount">0</span>/500 ký tự
                            </div>
                            @error('description')
                                <div class="error-message">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Additional Options -->
                    <div class="info-section mb-4">
                        <h5 class="section-title">
                            <i class="fa-solid fa-sliders me-2"></i>
                            Tùy chọn bổ sung
                        </h5>

                        <!-- Original Price (Optional) -->
                        <div class="form-group-modern mb-4">
                            <label for="original_price" class="form-label-modern">
                                Giá gốc (Tùy chọn)
                            </label>
                            <div class="input-with-unit">
                                <input type="number" 
                                       class="form-control-modern @error('original_price') is-invalid @enderror" 
                                       id="original_price" 
                                       name="original_price" 
                                       value="{{ old('original_price') }}"
                                       placeholder="100000"
                                       min="0"
                                       step="1000">
                                <span class="input-unit">VNĐ</span>
                            </div>
                            <small class="form-hint">
                                <i class="fa-solid fa-info-circle me-1"></i>
                                Hiển thị giá gạch ngang để tạo hiệu ứng giảm giá
                            </small>
                            @error('original_price')
                                <div class="error-message">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Tags/Keywords -->
                        <div class="form-group-modern mb-4">
                            <label for="tags" class="form-label-modern">
                                Tags (Từ khóa)
                            </label>
                            <input type="text" 
                                   class="form-control-modern" 
                                   id="tags" 
                                   name="tags" 
                                   value="{{ old('tags') }}"
                                   placeholder="Laravel, PHP, Web Development">
                            <small class="form-hint">
                                <i class="fa-solid fa-tag me-1"></i>
                                Phân cách bằng dấu phẩy để dễ tìm kiếm
                            </small>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-action">
                            <i class="fa-solid fa-paper-plane me-2"></i>
                            Đăng tài liệu
                        </button>
                        <button type="button" class="btn btn-secondary btn-action" onclick="window.history.back()">
                            <i class="fa-solid fa-times me-2"></i>
                            Hủy bỏ
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ============================================
   PRODUCT CREATE PAGE STYLES
   ============================================ */

/* Import Fonts */
@import url('https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

/* Container */
.create-product-container {
    background: #f8f9fa;
    min-height: 100vh;
    padding-bottom: 60px;
}

/* ============================================
   PAGE HEADER
   ============================================ */
.page-header {
    background: white;
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.page-title {
    font-family: 'Lexend', sans-serif;
    font-size: 2.25rem;
    font-weight: 800;
    color: var(--yale-blue);
    margin-bottom: 12px;
}

.page-subtitle {
    font-family: 'Outfit', sans-serif;
    font-size: 1.1rem;
    color: #6c757d;
    margin: 0;
}

/* ============================================
   SECTIONS
   ============================================ */
.upload-section,
.info-section {
    background: white;
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.section-title {
    font-family: 'Lexend', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--yale-blue);
    margin-bottom: 24px;
    padding-bottom: 12px;
    border-bottom: 2px solid #e9ecef;
}

/* ============================================
   DRAG & DROP ZONE
   ============================================ */
.drag-drop-zone {
    border: 3px dashed var(--carolina-blue);
    border-radius: 16px;
    background: rgba(86, 166, 221, 0.05);
    padding: 60px 40px;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    margin-bottom: 24px;
}

.drag-drop-zone:hover {
    border-color: var(--yale-blue);
    background: rgba(86, 166, 221, 0.1);
    transform: translateY(-2px);
}

.drag-drop-zone.dragover {
    border-color: var(--jonquil);
    background: rgba(236, 200, 21, 0.1);
    transform: scale(1.02);
}

.drop-zone-content {
    pointer-events: none;
}

/* Upload Icon */
.upload-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, var(--yale-blue), var(--carolina-blue));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: pulse 2s ease-in-out infinite;
}

.upload-icon i {
    font-size: 3rem;
    color: white;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(20, 93, 145, 0.4);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 0 0 20px rgba(20, 93, 145, 0);
    }
}

.drop-zone-content h4 {
    font-family: 'Lexend', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--yale-blue);
    margin-bottom: 12px;
}

.drop-zone-content > p {
    font-family: 'Outfit', sans-serif;
    color: #6c757d;
    margin-bottom: 20px;
}

/* Upload Button */
.btn-upload {
    background: var(--jonquil);
    color: var(--text-dark);
    border: none;
    padding: 14px 32px;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    pointer-events: all;
}

.btn-upload:hover {
    background: #f4d35e;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(236, 200, 21, 0.3);
}

/* Upload Hints */
.upload-hints {
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #e9ecef;
}

.upload-hints p {
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 8px;
}

/* ============================================
   PREVIEW GRID
   ============================================ */
.preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 16px;
    margin-top: 24px;
}

.preview-item {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #f8f9fa;
    aspect-ratio: 1;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.preview-item:hover {
    border-color: var(--carolina-blue);
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.preview-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Cover Badge */
.cover-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: var(--jonquil);
    color: var(--text-dark);
    padding: 4px 12px;
    border-radius: 20px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.75rem;
    font-weight: 700;
    z-index: 2;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

/* Remove Button */
.remove-btn {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 32px;
    height: 32px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 2;
    opacity: 0;
}

.preview-item:hover .remove-btn {
    opacity: 1;
}

.remove-btn:hover {
    background: #c82333;
    transform: scale(1.1);
}

/* ============================================
   UPLOAD TIPS
   ============================================ */
.upload-tips {
    background: rgba(20, 93, 145, 0.05);
    border-radius: 12px;
    padding: 20px;
    border-left: 4px solid var(--carolina-blue);
}

.upload-tips h6 {
    font-family: 'Lexend', sans-serif;
    font-weight: 700;
    color: var(--yale-blue);
    margin-bottom: 12px;
}

.upload-tips ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.upload-tips li {
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    color: #495057;
    padding: 6px 0;
    padding-left: 24px;
    position: relative;
}

.upload-tips li::before {
    content: '\f058';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    left: 0;
    color: var(--carolina-blue);
}

/* ============================================
   FORM CONTROLS MODERN
   ============================================ */
.form-group-modern {
    margin-bottom: 24px;
}

.form-label-modern {
    font-family: 'Lexend', sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
    color: #212529;
    margin-bottom: 8px;
    display: block;
}

.required {
    color: #dc3545;
    margin-left: 4px;
}

/* Text Input */
.form-control-modern {
    width: 100%;
    padding: 14px 20px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control-modern:focus {
    border-color: var(--carolina-blue);
    background: white;
    box-shadow: 0 0 0 4px rgba(86, 166, 221, 0.1);
    outline: none;
}

.form-control-modern.is-invalid {
    border-color: #dc3545;
}

/* Select Dropdown */
.form-select-modern {
    width: 100%;
    padding: 14px 20px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
    cursor: pointer;
}

.form-select-modern:focus {
    border-color: var(--carolina-blue);
    background: white;
    box-shadow: 0 0 0 4px rgba(86, 166, 221, 0.1);
    outline: none;
}

.form-select-modern.is-invalid {
    border-color: #dc3545;
}

/* Input with Unit (VNĐ) */
.input-with-unit {
    position: relative;
}

.input-with-unit input {
    padding-right: 60px;
}

.input-unit {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-family: 'Lexend', sans-serif;
    font-weight: 700;
    color: var(--yale-blue);
    pointer-events: none;
}

/* Textarea */
.form-textarea-modern {
    width: 100%;
    padding: 14px 20px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
    resize: vertical;
}

.form-textarea-modern:focus {
    border-color: var(--carolina-blue);
    background: white;
    box-shadow: 0 0 0 4px rgba(86, 166, 221, 0.1);
    outline: none;
}

.form-textarea-modern.is-invalid {
    border-color: #dc3545;
}

.textarea-counter {
    text-align: right;
    font-family: 'Outfit', sans-serif;
    font-size: 0.875rem;
    color: #6c757d;
    margin-top: 8px;
}

/* Form Hints */
.form-hint {
    font-family: 'Outfit', sans-serif;
    font-size: 0.875rem;
    color: #6c757d;
    margin-top: 8px;
    display: block;
}

/* Error Message */
.error-message {
    color: #dc3545;
    font-family: 'Outfit', sans-serif;
    font-size: 0.875rem;
    margin-top: 8px;
    display: flex;
    align-items: center;
    animation: shake 0.4s ease;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

/* ============================================
   ACTION BUTTONS
   ============================================ */
.form-actions {
    display: flex;
    gap: 16px;
    margin-top: 32px;
}

.btn-action {
    padding: 14px 32px;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    border: none;
}

.btn-action.btn-primary {
    background: var(--jonquil);
    color: var(--text-dark);
}

.btn-action.btn-primary:hover {
    background: #f4d35e;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(236, 200, 21, 0.3);
}

.btn-action.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-action.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */
@media (max-width: 991px) {
    .upload-section {
        margin-bottom: 24px;
    }
    
    .page-title {
        font-size: 1.875rem;
    }
    
    .drag-drop-zone {
        padding: 40px 20px;
    }
    
    .upload-icon {
        width: 80px;
        height: 80px;
    }
    
    .upload-icon i {
        font-size: 2.5rem;
    }
}

@media (max-width: 575px) {
    .form-actions {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
    }
    
    .preview-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endpush

@push('scripts')
<script>
/* ============================================
   IMAGE UPLOAD & PREVIEW MANAGEMENT
   ============================================ */

// Global variables
let selectedFiles = []; // Mảng lưu trữ files đã chọn
const maxFileSize = 5 * 1024 * 1024; // 5MB
const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

// DOM Elements
const dragDropZone = document.getElementById('dragDropZone');
const dropZoneContent = document.getElementById('dropZoneContent');
const imageInput = document.getElementById('imageInput');
const previewGrid = document.getElementById('previewGrid');

/* ============================================
   DRAG & DROP HANDLERS
   ============================================ */

// Prevent default drag behaviors
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dragDropZone.addEventListener(eventName, preventDefaults, false);
    document.body.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

// Highlight drop zone when item is dragged over it
['dragenter', 'dragover'].forEach(eventName => {
    dragDropZone.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dragDropZone.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
    dragDropZone.classList.add('dragover');
}

function unhighlight(e) {
    dragDropZone.classList.remove('dragover');
}

// Handle dropped files
dragDropZone.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    handleFiles(files);
}

/* ============================================
   FILE INPUT CHANGE HANDLER
   ============================================ */
imageInput.addEventListener('change', function(e) {
    handleFiles(this.files);
});

/* ============================================
   MAIN FILE HANDLING FUNCTION
   Xử lý files được chọn hoặc kéo thả
   ============================================ */
function handleFiles(files) {
    // Convert FileList to Array
    const filesArray = Array.from(files);
    
    // Validate and add files
    filesArray.forEach(file => {
        // Check file type
        if (!allowedTypes.includes(file.type)) {
            alert(`File ${file.name} không đúng định dạng. Chỉ chấp nhận JPG, PNG, GIF, WEBP.`);
            return;
        }
        
        // Check file size
        if (file.size > maxFileSize) {
            alert(`File ${file.name} quá lớn. Kích thước tối đa 5MB.`);
            return;
        }
        
        // Add to selectedFiles array
        selectedFiles.push(file);
    });
    
    // Update preview
    updatePreview();
    
    // Hide drop zone, show preview grid
    if (selectedFiles.length > 0) {
        dropZoneContent.style.display = 'none';
        previewGrid.style.display = 'grid';
    }
}

/* ============================================
   UPDATE PREVIEW GRID
   Hiển thị grid preview cho tất cả ảnh đã chọn
   ============================================ */
function updatePreview() {
    // Clear preview grid
    previewGrid.innerHTML = '';
    
    // Update file input với DataTransfer API
    const dataTransfer = new DataTransfer();
    
    selectedFiles.forEach((file, index) => {
        // Add to DataTransfer
        dataTransfer.items.add(file);
        
        // Create preview item
        const previewItem = document.createElement('div');
        previewItem.className = 'preview-item';
        
        // Create image element
        const img = document.createElement('img');
        const reader = new FileReader();
        
        reader.onload = function(e) {
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Add cover badge for first image
        if (index === 0) {
            const coverBadge = document.createElement('div');
            coverBadge.className = 'cover-badge';
            coverBadge.innerHTML = '<i class="fa-solid fa-star me-1"></i>Ảnh bìa';
            previewItem.appendChild(coverBadge);
        }
        
        // Create remove button
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'remove-btn';
        removeBtn.innerHTML = '<i class="fa-solid fa-times"></i>';
        removeBtn.onclick = function() {
            removeFile(index);
        };
        
        // Append elements
        previewItem.appendChild(img);
        previewItem.appendChild(removeBtn);
        previewGrid.appendChild(previewItem);
    });
    
    // Update input files
    imageInput.files = dataTransfer.files;
    
    // If no files, show drop zone again
    if (selectedFiles.length === 0) {
        dropZoneContent.style.display = 'block';
        previewGrid.style.display = 'none';
    }
}

/* ============================================
   REMOVE FILE FUNCTION
   Xóa file khỏi mảng và cập nhật preview
   ============================================ */
function removeFile(index) {
    // Remove from array
    selectedFiles.splice(index, 1);
    
    // Update preview
    updatePreview();
}

/* ============================================
   DESCRIPTION CHARACTER COUNTER
   ============================================ */
const descriptionTextarea = document.getElementById('description');
const charCount = document.getElementById('charCount');

if (descriptionTextarea && charCount) {
    descriptionTextarea.addEventListener('input', function() {
        const currentLength = this.value.length;
        charCount.textContent = currentLength;
        
        if (currentLength > 500) {
            charCount.style.color = '#dc3545';
        } else {
            charCount.style.color = '#6c757d';
        }
    });
    
    // Initialize counter
    charCount.textContent = descriptionTextarea.value.length;
}

/* ============================================
   FORM VALIDATION BEFORE SUBMIT
   ============================================ */
const productForm = document.getElementById('productCreateForm');

productForm.addEventListener('submit', function(e) {
    // Check if at least one image is selected
    if (selectedFiles.length === 0) {
        e.preventDefault();
        alert('Vui lòng chọn ít nhất một ảnh cho tài liệu!');
        return false;
    }
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const btnText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Đang đăng...';
    submitBtn.disabled = true;
    
    // Allow form to submit
    return true;
});

/* ============================================
   PRICE FORMATTING
   Tự động format số tiền khi nhập
   ============================================ */
const priceInput = document.getElementById('price');
const originalPriceInput = document.getElementById('original_price');

function formatPrice(input) {
    if (!input) return;
    
    input.addEventListener('blur', function() {
        if (this.value) {
            // Remove any non-numeric characters
            let value = this.value.replace(/[^0-9]/g, '');
            
            // Round to nearest 1000
            value = Math.round(value / 1000) * 1000;
            
            this.value = value;
        }
    });
}

formatPrice(priceInput);
formatPrice(originalPriceInput);

/* ============================================
   CATEGORY SELECT ENHANCEMENT
   ============================================ */
const categorySelect = document.getElementById('category_id');

if (categorySelect) {
    categorySelect.addEventListener('change', function() {
        if (this.value) {
            this.style.color = '#212529';
        }
    });
}
</script>
@endpush