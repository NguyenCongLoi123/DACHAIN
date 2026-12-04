<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\KhoaHoc;
use Illuminate\Http\JsonResponse;

class HomePageController extends Controller
{
    /**
     * Lấy danh sách danh mục đang hoạt động (trang_thai = 1)
     */
    public function getDataDanhMuc(): JsonResponse
    {
        try {
            $danhMucs = DanhMuc::where('trang_thai', 1)->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách danh mục thành công.',
                'data' => $danhMucs,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Đã xảy ra lỗi hệ thống.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Lấy danh sách khóa học đang hoạt động hoặc sắp bắt đầu (trang_thai = 1 hoặc 2) kèm theo thông tin giảng viên
     */
    public function getDataKhoaHoc(): JsonResponse
    {
        try {
            $khoaHocs = KhoaHoc::with(['giangVien'])
                ->where('trang_thai', 2) // Chỉ lấy khóa học "Sắp bắt đầu" (cho phép đăng ký)
                ->orderBy('id', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách khóa học thành công.',
                'data' => $khoaHocs,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Đã xảy ra lỗi hệ thống.',
                'data' => null,
            ], 500);
        }
    }
}
