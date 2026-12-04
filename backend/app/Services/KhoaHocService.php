<?php

namespace App\Services;

use App\Repositories\KhoaHocRepository;
use App\Models\KhoaHoc;
use App\Models\BuoiHoc;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KhoaHocService
{
    protected $khoaHocRepository;

    public function __construct(KhoaHocRepository $khoaHocRepository)
    {
        $this->khoaHocRepository = $khoaHocRepository;
    }

    /**
     * Get all courses.
     */
    public function getAllCourses()
    {
        return $this->khoaHocRepository->all();
    }

    /**
     * Calculate session dates based on start date, weekly weekdays, and total sessions.
     */
    public function calculateSessionDates($ngayBatDau, array $thuTrongTuan, int $soBuoi): array
    {
        $dates = [];
        $currentDate = Carbon::parse($ngayBatDau)->copy();
        
        // Ánh xạ các thứ trong tiếng Việt (2-8) sang Carbon dayOfWeekIso (1-7)
        // 2 (Thứ 2) -> 1 (Monday), ..., 8 (Chủ nhật) -> 7 (Sunday)
        $isoWeekdays = array_map(function($day) {
            return $day - 1;
        }, $thuTrongTuan);

        $sessionsCount = 0;
        $safetyLimit = 1000; // Ngăn ngừa vòng lặp vô hạn
        
        while ($sessionsCount < $soBuoi && $safetyLimit > 0) {
            if (in_array($currentDate->dayOfWeekIso, $isoWeekdays)) {
                $dates[] = $currentDate->toDateString();
                $sessionsCount++;
            }
            $currentDate->addDay();
            $safetyLimit--;
        }
        
        return $dates;
    }

    /**
     * Kiểm tra xem giảng viên có bị trùng lịch giảng dạy vào các ngày và khung giờ này hay không.
     */
    public function checkInstructorConflict($idGiangVien, array $sessionDates, $gioBatDau, $gioKetHuc, $excludeCourseId = null)
    {
        // Lấy tất cả khóa học của giảng viên này (ngoại trừ khóa học được chỉ định bỏ qua)
        $courseIds = KhoaHoc::where('id_giang_vien', $idGiangVien)
            ->when($excludeCourseId, function($q) use ($excludeCourseId) {
                return $q->where('id', '!=', $excludeCourseId);
            })
            ->pluck('id_khoa');

        if ($courseIds->isEmpty()) {
            return null;
        }

        // Tìm các buổi học trùng lịch trong các ngày và khung giờ này
        // Giờ bắt đầu A < Giờ kết thúc B VÀ Giờ kết thúc A > Giờ bắt đầu B
        $conflict = BuoiHoc::whereIn('id_khoa_hoc', $courseIds)
            ->whereIn('ngay_hoc', $sessionDates)
            ->where(function($query) use ($gioBatDau, $gioKetHuc) {
                $query->where('gio_bat_dau', '<', $gioKetHuc)
                      ->where('gio_ket_thuc', '>', $gioBatDau);
            })
            ->with('khoaHoc')
            ->first();

        return $conflict;
    }

    /**
     * Đồng bộ các buổi học vào database (sử dụng phương pháp cập nhật trực tiếp tại chỗ không phá hủy dữ liệu).
     */
    public function syncBuoiHocs(KhoaHoc $khoaHoc, array $sessionDates)
    {
        // Lấy các buổi học hiện tại sắp xếp theo thứ tự buổi học (so_buoi)
        $existingSessions = BuoiHoc::where('id_khoa_hoc', $khoaHoc->id_khoa)
            ->orderBy('so_buoi', 'asc')
            ->get()
            ->keyBy('so_buoi');

        $newCount = count($sessionDates);

        // Cập nhật hoặc tạo các buổi học mới tương ứng với số lượng buổi học mới
        foreach ($sessionDates as $index => $date) {
            $soBuoi = $index + 1;

            if ($existingSessions->has($soBuoi)) {
                // Cập nhật trực tiếp tại chỗ (Ví dụ: chuyển Thứ 4 sang Thứ 5)
                $existingSessions->get($soBuoi)->update([
                    'ngay_hoc' => $date,
                    'gio_bat_dau' => $khoaHoc->gio_bat_dau,
                    'gio_ket_thuc' => $khoaHoc->gio_ket_thuc,
                ]);
            } else {
                // Tạo buổi học mới nếu tổng số buổi tăng lên
                BuoiHoc::create([
                    'id_khoa_hoc' => $khoaHoc->id_khoa,
                    'ngay_hoc' => $date,
                    'so_buoi' => $soBuoi,
                    'gio_bat_dau' => $khoaHoc->gio_bat_dau,
                    'gio_ket_thuc' => $khoaHoc->gio_ket_thuc,
                    'trang_thai' => 1,
                ]);
            }
        }

        // Xóa các buổi học thừa nếu tổng số buổi giảm đi
        if ($existingSessions->count() > $newCount) {
            BuoiHoc::where('id_khoa_hoc', $khoaHoc->id_khoa)
                ->where('so_buoi', '>', $newCount)
                ->forceDelete();
        }
    }

    /**
     * Tạo khóa học, các buổi học và lộ trình học trong cùng một Transaction database.
     */
    public function createCourse(array $data)
    {
        return DB::transaction(function () use ($data) {
            $loTrinhData = $data['lo_trinh_hocs'] ?? [];
            unset($data['lo_trinh_hocs']);

            // Tính toán ngày học cho các buổi
            $sessionDates = $this->calculateSessionDates(
                $data['ngay_bat_dau'],
                $data['thu_trong_tuan'],
                (int)$data['so_buoi']
            );

            if (empty($sessionDates)) {
                throw new \InvalidArgumentException('Không thể tính toán các ngày học từ thông tin đã cung cấp.');
            }

            // Thiết lập ngày kết thúc khóa học sau khi tính toán
            $data['ngay_ket_thuc'] = end($sessionDates);

            // Kiểm tra trùng lịch giảng dạy của giảng viên
            $conflict = $this->checkInstructorConflict(
                $data['id_giang_vien'],
                $sessionDates,
                $data['gio_bat_dau'],
                $data['gio_ket_thuc']
            );

            if ($conflict) {
                $dateFormatted = Carbon::parse($conflict->ngay_hoc)->format('d/m/Y');
                throw new \InvalidArgumentException("Giảng viên đã có lịch dạy ở khóa '{$conflict->khoaHoc->ten_khoa}' vào ngày {$dateFormatted} từ {$conflict->gio_bat_dau} đến {$conflict->gio_ket_thuc}.");
            }

            // Lưu thông tin khóa học
            $khoaHoc = $this->khoaHocRepository->create($data);

            // Tự động tạo danh sách các buổi học
            $this->syncBuoiHocs($khoaHoc, $sessionDates);

            // Đồng bộ lộ trình học tập
            $this->khoaHocRepository->syncLoTrinh($khoaHoc->id_khoa, $loTrinhData);

            return $khoaHoc->load(['giangVien', 'loTrinhHocs', 'buoiHocs']);
        });
    }

    /**
     * Cập nhật khóa học, các buổi học và lộ trình học trong cùng một Transaction database.
     */
    public function updateCourse(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $loTrinhData = $data['lo_trinh_hocs'] ?? [];
            unset($data['lo_trinh_hocs']);

            // Tính toán ngày học cho các buổi
            $sessionDates = $this->calculateSessionDates(
                $data['ngay_bat_dau'],
                $data['thu_trong_tuan'],
                (int)$data['so_buoi']
            );

            if (empty($sessionDates)) {
                throw new \InvalidArgumentException('Không thể tính toán các ngày học từ thông tin đã cung cấp.');
            }

            // Thiết lập ngày kết thúc khóa học sau khi tính toán
            $data['ngay_ket_thuc'] = end($sessionDates);

            // Kiểm tra trùng lịch giảng dạy của giảng viên
            $conflict = $this->checkInstructorConflict(
                $data['id_giang_vien'],
                $sessionDates,
                $data['gio_bat_dau'],
                $data['gio_ket_thuc'],
                $id
            );

            if ($conflict) {
                $dateFormatted = Carbon::parse($conflict->ngay_hoc)->format('d/m/Y');
                throw new \InvalidArgumentException("Giảng viên đã có lịch dạy ở khóa '{$conflict->khoaHoc->ten_khoa}' vào ngày {$dateFormatted} từ {$conflict->gio_bat_dau} đến {$conflict->gio_ket_thuc}.");
            }

            // Cập nhật thông tin khóa học
            $khoaHoc = $this->khoaHocRepository->update($id, $data);

            // Tự động tạo danh sách các buổi học
            $this->syncBuoiHocs($khoaHoc, $sessionDates);

            // Đồng bộ lộ trình học tập
            $this->khoaHocRepository->syncLoTrinh($khoaHoc->id_khoa, $loTrinhData);

            // Tự động tạo chứng chỉ nếu khóa học chuyển sang hoàn thành (3)
            if ((int)$khoaHoc->trang_thai === 3) {
                \App\Services\ChungChiService::generateCertificatesForCourse($khoaHoc);
            }

            return $khoaHoc->load(['giangVien', 'loTrinhHocs', 'buoiHocs']);
        });
    }

    /**
     * Delete course in a transaction.
     */
    public function deleteCourse(int $id)
    {
        return DB::transaction(function () use ($id) {
            return $this->khoaHocRepository->delete($id);
        });
    }
}
