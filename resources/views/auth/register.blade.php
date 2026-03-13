<x-guest-layout>
    <form id="registerForm">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
<script>
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        // 1. Chặn hành động tự động load lại trang của Form
        e.preventDefault(); 

        // 2. Gom dữ liệu từ các ô nhập liệu
        const nameValue = document.getElementById('name').value;
        const emailValue = document.getElementById('email').value;
        const passwordValue = document.getElementById('password').value;

        try {
            // 3. Gọi Fetch API để bắn dữ liệu vào Backend
            const response = await fetch('http://localhost:8000/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: nameValue,
                    email: emailValue,
                    password: passwordValue
                })
            });

            // 4. Bắt kết quả trả về
            const result = await response.json();

            // 5. Phân tích kết quả
            if (result.status === true) {
                alert('Tuyệt vời! Đăng ký thành công qua API nhé Leader!');
                
                // Lưu Token vào LocalStorage để đánh dấu là đã đăng nhập
                localStorage.setItem('auth_token', result.token);
                
                // Đá người dùng về trang chủ
                window.location.href = '/'; 
            } else {
                // Báo lỗi nếu trùng email hoặc mật khẩu quá ngắn
                alert('Đăng ký thất bại: ' + (result.message || 'Dữ liệu không hợp lệ'));
                console.log(result.errors); // In lỗi chi tiết ra F12 để Leader dễ check
            }

        } catch (error) {
            console.error('Lỗi kết nối API:', error);
            alert('Máy chủ Backend đang ngủ hoặc bị lỗi kết nối!');
        }
    });
</script>