<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Chưa đăng nhập -> Đá ra trang login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vui lòng đăng nhập để tiếp tục!');
        }

        // 2. Đã đăng nhập nhưng sai quyền (VD: Khách hàng đòi vào trang Admin) -> Chặn lại báo lỗi 403
        if (Auth::user()->role !== $role) {
            abort(403, 'Khu vực cấm! Bạn không có quyền truy cập trang này.');
        }

        // 3. Đúng người đúng tội (quyền) -> Cho phép đi tiếp
        return $next($request);
    }
}