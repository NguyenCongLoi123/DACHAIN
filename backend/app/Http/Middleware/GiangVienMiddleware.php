<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GiangVienMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('giang_vien')->user() ?: Auth::guard('sanctum')->user();

        if (!$user || !$user->tokenCan('giang_vien')) {
            return response()->json([
                'status' => false,
                'message' => 'Bạn không có quyền truy cập chức năng này.'
            ], 403);
        }

        if ($user->trang_thai == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản giảng viên của bạn đã bị khóa hoặc tạm dừng.'
            ], 403);
        }

        return $next($request);
    }
}
