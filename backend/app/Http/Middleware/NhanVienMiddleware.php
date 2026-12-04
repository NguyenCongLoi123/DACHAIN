<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class NhanVienMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('sanctum')->user();
        
        if ($user && $user instanceof \App\Models\NhanVien) {
            // Kiểm tra trạng thái tài khoản nhân viên
            if ($user->trang_thai != 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tài khoản nhân viên của bạn đã bị khóa hoặc tạm ngừng.'
                ], 403);
            }
            
            // Kiểm tra trạng thái hoạt động của chức vụ
            if ($user->chucVu && $user->chucVu->trang_thai != 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Chức vụ đang được bảo trì, vui lòng đăng nhập lại sau.'
                ], 403);
            }

            return $next($request);
        }

        return response()->json([
            'status' => false,
            'message' => 'Bạn không có quyền thực hiện chức năng này.'
        ], 401);
    }
}
