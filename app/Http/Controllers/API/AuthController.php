<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // ==========================================
    // API ĐĂNG KÝ
    // ==========================================
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false, 
                'message' => 'Lỗi dữ liệu đầu vào',
                'errors' => $validator->errors()
            ], 422);
        }

        // Tạo user mới với role mặc định là student và ví 0đ
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student', 
            'wallet_balance' => 0
        ]);

        // Cấp token để user đăng nhập luôn
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true, 
            'message' => 'Đăng ký tài khoản thành công!', 
            'data' => $user, 
            'token' => $token
        ], 201);
    }

    // ==========================================
    // API ĐĂNG NHẬP
    // ==========================================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email', 
            'password' => 'required'
        ]);
        
        $user = User::where('email', $request->email)->first();

        // Kiểm tra xem có user không và mật khẩu có đúng không
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false, 
                'message' => 'Sai email hoặc mật khẩu!'
            ], 401);
        }

        // Xóa các token cũ để bảo mật, sau đó cấp token mới
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true, 
            'message' => 'Đăng nhập thành công!', 
            'data' => $user, 
            'token' => $token
        ]);
    }
}