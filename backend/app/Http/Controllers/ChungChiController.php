<?php

namespace App\Http\Controllers;

use App\Models\ChungChi;
use App\Models\HocVien;
use App\Models\DangKyKhoa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChungChiController extends Controller
{
    /**
     * Lấy danh sách toàn bộ chứng chỉ cho quản trị viên (Admin) kèm tìm kiếm và phân trang
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $search = $request->query('search', '');

            $query = ChungChi::with(['dangKyKhoa.hocVien', 'dangKyKhoa.khoaHoc']);

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('id_chung_chi', 'like', "%{$search}%")
                      ->orWhereHas('dangKyKhoa.hocVien', function ($qh) use ($search) {
                          $qh->where('ho_va_ten', 'like', "%{$search}%")
                            ->orWhere('id_hoc_vien', 'like', "%{$search}%");
                      })
                      ->orWhereHas('dangKyKhoa.khoaHoc', function ($qk) use ($search) {
                          $qk->where('ten_khoa', 'like', "%{$search}%")
                            ->orWhere('id_khoa', 'like', "%{$search}%");
                      });
                });
            }

            $chungChis = $query->orderBy('id', 'desc')->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách chứng chỉ thành công.',
                'data'    => $chungChis,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Cập nhật thành tích của chứng chỉ (chỉ được sửa khi chưa đồng bộ Blockchain: is_block = 0)
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'thanh_tich' => 'nullable|string|in:Xuất Sắc,Giỏi,Tốt,Khá,Trung Bình',
        ], [
            'thanh_tich.in' => 'Thành tích học tập không hợp lệ.',
        ]);

        try {
            $chungChi = ChungChi::findOrFail($id);

            // Kiểm tra trạng thái is_block
            if ((int)$chungChi->is_block === 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chứng chỉ đã được đồng bộ Blockchain và bị khóa quyền chỉnh sửa.',
                ], 400);
            }

            // Gán giá trị rỗng/trống về null
            $thanhTich = !empty($request->thanh_tich) ? $request->thanh_tich : null;

            $chungChi->update([
                'thanh_tich' => $thanhTich,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thành tích của chứng chỉ thành công.',
                'data'    => $chungChi->load(['dangKyKhoa.hocVien', 'dangKyKhoa.khoaHoc']),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy chứng chỉ.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi cập nhật chứng chỉ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Lấy danh sách chứng chỉ của học viên đang đăng nhập
     */
    public function getCertificatesByHocVien(): JsonResponse
    {
        try {
            /** @var HocVien $hocVien */
            $hocVien = Auth::guard('hoc_vien')->user() ?: Auth::guard('sanctum')->user();
            if (!$hocVien || !($hocVien instanceof HocVien)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Học viên chưa đăng nhập.',
                ], 401);
            }

            $chungChis = ChungChi::with(['dangKyKhoa.khoaHoc', 'nftVanBangs'])
                ->whereHas('dangKyKhoa', function ($q) use ($hocVien) {
                    $q->where('id_hoc_vien', $hocVien->id);
                })
                ->orderBy('id', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách chứng chỉ học viên thành công.',
                'data'    => $chungChis,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }
}
