<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\KhoaHoc;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DanhMucController extends Controller
{
    /**
     * Lấy danh sách danh mục (có hỗ trợ tìm kiếm và phân trang) cho Admin
     */
    public function getDataDanhMuc(Request $request): JsonResponse
    {
        try {
            $search = $request->query('search', '');
            $query = DanhMuc::orderBy('id', 'desc');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('id_danh_muc', 'like', "%{$search}%")
                      ->orWhere('ten_danh_muc', 'like', "%{$search}%");
                });
            }

            // Nếu truyền query per_page = -1 thì lấy toàn bộ (dùng cho dropdowns)
            if ($request->query('per_page') == -1) {
                $danhMucs = $query->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Lấy danh sách danh mục thành công.',
                    'data' => $danhMucs,
                ], 200);
            }

            $danhMucs = $query->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách danh mục thành công.',
                'data' => $danhMucs,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Đã xảy ra lỗi hệ thống: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Thêm mới danh mục
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'ten_danh_muc' => 'required|string|max:255|unique:danh_mucs,ten_danh_muc',
                'trang_thai'   => 'required|in:0,1',
            ], [
                'ten_danh_muc.required' => 'Tên danh mục không được để trống.',
                'ten_danh_muc.unique'   => 'Tên danh mục đã tồn tại.',
                'trang_thai.required'   => 'Trạng thái không được để trống.'
            ]);

            $danhMuc = DanhMuc::create([
                'ten_danh_muc' => $request->ten_danh_muc,
                'trang_thai'   => $request->trang_thai,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thêm danh mục thành công.',
                'data'    => $danhMuc
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi thêm danh mục: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cập nhật danh mục
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $danhMuc = DanhMuc::findOrFail($id);

            $request->validate([
                'ten_danh_muc' => 'required|string|max:255|unique:danh_mucs,ten_danh_muc,' . $id,
                'trang_thai'   => 'required|in:0,1',
            ], [
                'ten_danh_muc.required' => 'Tên danh mục không được để trống.',
                'ten_danh_muc.unique'   => 'Tên danh mục đã tồn tại.',
                'trang_thai.required'   => 'Trạng thái không được để trống.'
            ]);

            $danhMuc->update([
                'ten_danh_muc' => $request->ten_danh_muc,
                'trang_thai'   => $request->trang_thai,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật danh mục thành công.',
                'data'    => $danhMuc
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi cập nhật danh mục: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa danh mục (Soft Delete)
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $danhMuc = DanhMuc::findOrFail($id);

            // Kiểm tra ràng buộc với các khóa học
            $hasCourses = KhoaHoc::where('id_danh_muc', $danhMuc->id_danh_muc)->exists();
            if ($hasCourses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa danh mục này vì có khóa học đang liên kết.'
                ], 400);
            }

            $danhMuc->delete();

            return response()->json([
                'success' => true,
                'message' => 'Xóa danh mục thành công.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi xóa danh mục: ' . $e->getMessage()
            ], 500);
        }
    }
}
