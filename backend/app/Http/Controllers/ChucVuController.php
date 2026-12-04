<?php

namespace App\Http\Controllers;

use App\Models\ChucVu;
use App\Http\Requests\StoreChucVuRequest;
use App\Http\Requests\UpdateChucVuRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChucVuController extends Controller
{
    public function getDataChucVu(): JsonResponse
    {
        $chucVus = ChucVu::all();
        return response()->json([
            'status' => true,
            'message' => 'Lấy danh sách chức vụ thành công',
            'data'    => $chucVus
        ]);
    }

    public function createChucVu(StoreChucVuRequest $request): JsonResponse
    {
        ChucVu::create($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Thêm chức vụ thành công'
        ]);
    }

    public function updateChucVu(UpdateChucVuRequest $request, int $id): JsonResponse
    {
        $chucVu = ChucVu::findOrFail($id);
        $chucVu->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật chức vụ thành công'
        ]);
    }

    public function deleteChucVu(int $id): JsonResponse
    {
        $chucVu = ChucVu::find($id);
        if (!$chucVu) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy chức vụ.'
            ], 404);
        }
        
        // Không cho phép xóa Super Admin
        if ($chucVu->id === 1) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể xóa chức vụ Super Admin hệ thống.'
            ], 400);
        }

        // Ràng buộc khóa ngoại: Nhân viên tham chiếu
        if ($chucVu->nhanViens()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể xóa chức vụ này vì đã có nhân viên được gán chức vụ này.'
            ], 400);
        }

        $chucVu->delete();

        return response()->json([
            'status' => true,
            'message' => 'Xóa chức vụ thành công'
        ]);
    }

    public function getDataChucVuAllowed(): JsonResponse
    {
        $data = ChucVu::where('id', '!=', 1)->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function changeStatusChucVu(Request $request): JsonResponse
    {
        $chucVu = ChucVu::findOrFail($request->id);
        
        if ($chucVu->id === 1) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể thay đổi trạng thái của Super Admin.'
            ]);
        }

        $chucVu->trang_thai = $request->trang_thai;
        $chucVu->save();
        
        return response()->json([
            'status' => true,
            'message' => 'Đã cập nhật trạng thái chức vụ thành công',
        ]);
    }

    public function searchChucVu(Request $request): JsonResponse
    {
        $keyword = $request->keyword;
        $data = ChucVu::where('ten_chuc_vu', 'like', '%' . $keyword . '%')->get();

        return response()->json([
            'status' => true,
            'message' => 'Tìm kiếm chức vụ thành công',
            'data' => $data
        ]);
    }
}
