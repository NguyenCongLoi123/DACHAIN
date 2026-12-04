<?php

namespace App\Http\Controllers;

use App\Models\BuoiHoc;
use App\Http\Requests\UpdateBuoiHocRequest;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class BuoiHocController extends Controller
{
    /**
     * Lấy danh sách toàn bộ buổi học (Admin)
     */
    public function getDataBuoiHoc(): JsonResponse
    {
        try {
            $buoiHocs = BuoiHoc::with(['khoaHoc.giangVien'])
                ->orderBy('ngay_hoc', 'desc')
                ->orderBy('gio_bat_dau', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách buổi học thành công.',
                'data'    => $buoiHocs,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Đã xảy ra lỗi hệ thống.',
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Cập nhật buổi học (Admin)
     */
    public function updateBuoiHoc(UpdateBuoiHocRequest $request, int $id): JsonResponse
    {
        try {
            $buoiHoc = BuoiHoc::findOrFail($id);
            $khoaHoc = $buoiHoc->khoaHoc;

            if ($khoaHoc) {
                // Kiểm tra trùng lịch giảng dạy của giảng viên
                $conflict = BuoiHoc::whereHas('khoaHoc', function($q) use ($khoaHoc) {
                        $q->where('id_giang_vien', $khoaHoc->id_giang_vien);
                    })
                    ->where('id', '!=', $id)
                    ->where('ngay_hoc', $request->ngay_hoc)
                    ->where(function($query) use ($request) {
                        $query->where('gio_bat_dau', '<', $request->gio_ket_thuc)
                              ->where('gio_ket_thuc', '>', $request->gio_bat_dau);
                    })
                    ->first();

                if ($conflict) {
                    $dateFormatted = Carbon::parse($request->ngay_hoc)->format('d/m/Y');
                    return response()->json([
                        'success' => false,
                        'message' => "Trùng lịch! Giảng viên đã có lịch dạy ở khóa '{$conflict->khoaHoc->ten_khoa}' vào ngày {$dateFormatted} từ {$conflict->gio_bat_dau} đến {$conflict->gio_ket_thuc}."
                    ], 400);
                }
            }

            // Cập nhật thông tin buổi học
            $buoiHoc->update([
                'ngay_hoc'     => $request->ngay_hoc,
                'gio_bat_dau'  => $request->gio_bat_dau,
                'gio_ket_thuc' => $request->gio_ket_thuc,
                'trang_thai'   => $request->trang_thai,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật buổi học thành công.',
                'data'    => $buoiHoc->load(['khoaHoc.giangVien']),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi cập nhật buổi học: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }
}
