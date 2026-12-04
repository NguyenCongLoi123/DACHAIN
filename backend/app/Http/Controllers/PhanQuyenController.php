<?php

namespace App\Http\Controllers;

use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PhanQuyenController extends Controller
{
    public function getDataPhanQuyen(): JsonResponse
    {
        $data = PhanQuyen::join('chuc_nangs', 'phan_quyens.id_chuc_nang', 'chuc_nangs.id')
            ->join('chuc_vus', 'phan_quyens.id_chuc_vu', 'chuc_vus.id')
            ->select(
                'phan_quyens.id',
                'phan_quyens.id_chuc_vu as chuc_vu_id',
                'phan_quyens.id_chuc_nang as chuc_nang_id',
                'chuc_nangs.ten_chuc_nang',
                'chuc_vus.ten_chuc_vu'
            )
            ->get();
            
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu phân quyền thành công',
            'data' => $data,
        ]);
    }

    public function createPhanQuyen(Request $request): JsonResponse
    {
        $chucVuId = $request->chuc_vu_id;
        
        if ($chucVuId == 1) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể thay đổi quyền của Super Admin.',
            ]);
        }

        PhanQuyen::create([
            'id_chuc_vu' => $chucVuId,
            'id_chuc_nang' => $request->chuc_nang_id,
        ]);
        
        return response()->json([
            'status' => true,
            'message' => 'Thêm mới phân quyền thành công',
        ]);
    }

    public function deletePhanQuyen(Request $request): JsonResponse
    {
        $id = $request->id;
        
        // Tìm quyền hạn bằng ID hoặc tìm kiếm bằng chuc_vu_id và chuc_nang_id
        if ($id) {
            $phanQuyen = PhanQuyen::findOrFail($id);
        } else {
            $phanQuyen = PhanQuyen::where('id_chuc_vu', $request->chuc_vu_id)
                ->where('id_chuc_nang', $request->chuc_nang_id)
                ->firstOrFail();
        }
        
        if ($phanQuyen->id_chuc_vu == 1) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể xoá quyền của Super Admin.',
            ]);
        }

        $phanQuyen->delete();
        
        return response()->json([
            'status' => true,
            'message' => 'Xoá phân quyền thành công',
        ]);
    }
}
