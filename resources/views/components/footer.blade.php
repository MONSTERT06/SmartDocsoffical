{{-- resources/views/components/footer.blade.php --}}
{{-- GIỮ NGUYÊN 100% STYLING TỪ SOURCE CODE GỐC --}}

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
