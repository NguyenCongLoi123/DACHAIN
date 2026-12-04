<?php

namespace App\Services;

use App\Models\KhoaHoc;
use App\Models\DangKyKhoa;
use App\Models\ChungChi;
use App\Models\BuoiHoc;
use App\Models\DiemDanh;

class ChungChiService
{
    /**
     * Tự động tạo chứng chỉ cho tất cả học viên đang học trong khóa học được hoàn thành
     */
    public static function generateCertificatesForCourse(KhoaHoc $khoaHoc): int
    {
        $createdCount = 0;

        // Chỉ xử lý khi khóa học ở trạng thái Hoàn thành (3)
        if ((int)$khoaHoc->trang_thai !== 3) {
            return $createdCount;
        }

        // Lấy danh sách đăng ký đang học (trang_thai = 1)
        $dangKys = DangKyKhoa::where('id_khoa', $khoaHoc->id_khoa)
            ->where('trang_thai', 1)
            ->get();

        if ($dangKys->isEmpty()) {
            return $createdCount;
        }

        // Lấy danh sách id các buổi học thuộc khóa học
        $buoiHocIds = BuoiHoc::where('id_khoa_hoc', $khoaHoc->id_khoa)->pluck('id');

        foreach ($dangKys as $dangKy) {
            // Kiểm tra xem đã có chứng chỉ chưa
            $exist = ChungChi::where('id_dang_ky', $dangKy->id)->exists();
            if ($exist) {
                continue;
            }

            // Tính số buổi học thực tế học viên có mặt (vang_mat = 0) và tính phần trăm thành tích
            $totalSessions = count($buoiHocIds);
            $attendedSessions = DiemDanh::where('id_hoc_vien', $dangKy->id_hoc_vien)
                ->whereIn('id_buoi_hoc', $buoiHocIds)
                ->where('vang_mat', 0)
                ->count();

            $percentage = ($totalSessions > 0) ? ($attendedSessions / $totalSessions) * 100 : 0;

            $thanhTich = null;
            if ($percentage >= 90) {
                $thanhTich = 'Xuất Sắc';
            } elseif ($percentage >= 80) {
                $thanhTich = 'Giỏi';
            } elseif ($percentage >= 70) {
                $thanhTich = 'Tốt';
            } elseif ($percentage >= 60) {
                $thanhTich = 'Khá';
            } elseif ($percentage >= 50) {
                $thanhTich = 'Trung Bình';
            }

            // Tạo chứng chỉ
            ChungChi::create([
                'id_dang_ky' => $dangKy->id,
                'thanh_tich' => $thanhTich,
                'is_block'   => 0, // Mặc định: 0 = chưa block
            ]);

            $createdCount++;
        }

        return $createdCount;
    }
}
