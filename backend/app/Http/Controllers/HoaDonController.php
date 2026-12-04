<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HoaDon;
use App\Models\DangKyKhoa;
use App\Models\HocVien;
use App\Models\BuoiHoc;
use App\Models\DiemDanh;
use App\Models\KhoaHoc;
use Illuminate\Support\Facades\DB;

class HoaDonController extends Controller
{
    public function getDataHoaDon()
    {
        $data = HoaDon::join('dang_ky_khoas', 'thanh_toans.id_dang_ky', 'dang_ky_khoas.id')
            ->join('hoc_viens', 'hoc_viens.id', 'dang_ky_khoas.id_hoc_vien')
            ->join('khoa_hocs', 'khoa_hocs.id_khoa', 'dang_ky_khoas.id_khoa')
            ->select(
                'thanh_toans.*',
                'khoa_hocs.ten_khoa as ten_mon_hoc',
                'khoa_hocs.ten_khoa as ten_lop_hoc',
                'khoa_hocs.ngay_bat_dau',
                'hoc_viens.ho_va_ten as ho_ten',
                'thanh_toans.ngay_thanh_toan'
            )
            ->orderBy('thanh_toans.created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $data,
            'message' => 'Lấy dữ liệu thành công'
        ]);
    }

    public function searchHoaDon(Request $request)
    {
        $query = HoaDon::join('dang_ky_khoas', 'thanh_toans.id_dang_ky', 'dang_ky_khoas.id')
            ->join('hoc_viens', 'hoc_viens.id', 'dang_ky_khoas.id_hoc_vien')
            ->join('khoa_hocs', 'khoa_hocs.id_khoa', 'dang_ky_khoas.id_khoa')
            ->select(
                'thanh_toans.*',
                'khoa_hocs.ten_khoa as ten_mon_hoc',
                'khoa_hocs.ten_khoa as ten_lop_hoc',
                'khoa_hocs.ngay_bat_dau',
                'hoc_viens.ho_va_ten as ho_ten',
                'thanh_toans.ngay_thanh_toan'
            );

        if ($request->ngay_thanh_toan) {
            $query->whereDate('thanh_toans.ngay_thanh_toan', $request->ngay_thanh_toan);
        }

        $data = $query->orderBy('thanh_toans.created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $data,
            'message' => 'Lấy dữ liệu thành công'
        ]);
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:thanh_toans,id',
            'trang_thai' => 'required|in:0,1,2'
        ]);

        $hoaDon = HoaDon::find($request->id);
        $oldStatus = (int)$hoaDon->trang_thai;
        $newStatus = (int)$request->trang_thai;

        if ($oldStatus === $newStatus) {
            return response()->json([
                'status' => true,
                'message' => 'Trạng thái không đổi.'
            ]);
        }

        $dangKy = DangKyKhoa::find($hoaDon->id_dang_ky);
        if (!$dangKy) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy thông tin đăng ký học tương ứng.'
            ], 404);
        }

        $khoaHoc = KhoaHoc::where('id_khoa', $dangKy->id_khoa)->first();

        // RÀNG BUỘC: Nếu hóa đơn đang ở trạng thái đã thanh toán (1) và muốn hủy/thay đổi trạng thái sang trạng thái khác (hủy học)
        if ($oldStatus === 1 && $newStatus !== 1) {
            if ($khoaHoc && $khoaHoc->ngay_bat_dau <= now()->toDateString()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Không thể hủy/thay đổi trạng thái hóa đơn của khóa học đã bắt đầu diễn ra.'
                ], 400);
            }
        }

        DB::beginTransaction();
        try {
            $hoaDon->trang_thai = $newStatus;
            if ($newStatus === 1) {
                $hoaDon->ngay_thanh_toan = now()->toDateString();
            } else {
                $hoaDon->ngay_thanh_toan = null;
            }
            $hoaDon->save();

            // Nếu thay đổi trạng thái sang đã thanh toán thành công (1)
            if ($newStatus === 1 && $oldStatus !== 1) {
                $dangKy->update(['trang_thai' => 1]); // Đang học

                // Tăng số lượng chỗ thực tế của khóa học
                if ($khoaHoc) {
                    $khoaHoc->increment('so_cho_thuc_te');
                }

                $hocVien = HocVien::find($dangKy->id_hoc_vien);

                // Tạo điểm danh tự động
                $buoiHocs = BuoiHoc::where('id_khoa_hoc', $dangKy->id_khoa)->get();
                foreach ($buoiHocs as $buoi) {
                    DiemDanh::firstOrCreate([
                        'id_hoc_vien' => $dangKy->id_hoc_vien,
                        'id_buoi_hoc' => $buoi->id,
                    ], [
                        'id_hoc_vien_code' => $hocVien ? $hocVien->id_hoc_vien : '',
                        'vang_mat'         => 0,
                    ]);
                }
            }
            // Nếu hủy hóa đơn (chuyển từ Đã thanh toán 1 sang Hủy 2 hoặc Chờ duyệt 0)
            else if ($oldStatus === 1 && $newStatus !== 1) {
                $dangKy->update(['trang_thai' => 0]); // Trả về chưa kích hoạt

                if ($khoaHoc && $khoaHoc->so_cho_thuc_te > 0) {
                    $khoaHoc->decrement('so_cho_thuc_te');
                }

                // Xóa các điểm danh tự động của học viên trong khóa học này
                $buoiHocIds = BuoiHoc::where('id_khoa_hoc', $dangKy->id_khoa)->pluck('id');
                DiemDanh::where('id_hoc_vien', $dangKy->id_hoc_vien)
                    ->whereIn('id_buoi_hoc', $buoiHocIds)
                    ->delete();
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Cập nhật trạng thái hóa đơn thành công'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Lỗi cập nhật trạng thái hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_hoc_vien' => 'required|exists:hoc_viens,id',
            'id_khoa'     => 'required|exists:khoa_hocs,id_khoa',
            'so_tien'     => 'required|numeric|min:0',
            'mo_ta_ngan'  => 'nullable|string',
        ]);

        $existDangKy = DangKyKhoa::where('id_hoc_vien', $request->id_hoc_vien)
            ->where('id_khoa', $request->id_khoa)
            ->first();

        DB::beginTransaction();
        try {
            $khoaHoc = KhoaHoc::where('id_khoa', $request->id_khoa)->first();
            if (!$khoaHoc) {
                return response()->json([
                    'status' => false,
                    'message' => 'Không tìm thấy khóa học.'
                ], 404);
            }

            // Kiểm tra số chỗ thực tế đã đạt tối đa chưa
            if ($khoaHoc->so_cho_thuc_te >= $khoaHoc->so_cho_toi_da) {
                return response()->json([
                    'status' => false,
                    'message' => 'Khóa học này đã đầy chỗ. Không thể đăng ký thêm.'
                ], 400);
            }

            if (!$existDangKy) {
                $existDangKy = DangKyKhoa::create([
                    'id_hoc_vien'     => $request->id_hoc_vien,
                    'id_khoa'         => $request->id_khoa,
                    'ngay_dang_ky'    => now()->toDateString(),
                    'hoc_chi_ap_dung' => $request->so_tien,
                    'so_buoi_da_hoc'  => 0,
                    'ly_do_di_hoc'    => 'Đăng ký thủ công bởi Nhân viên Quản lý tài chính',
                    'trang_thai'      => 1, // Kích hoạt học viên
                ]);
            } else {
                $existDangKy->update(['trang_thai' => 1]);
            }

            do {
                $randomNumber = '';
                for ($i = 0; $i < 8; $i++) {
                    $randomNumber .= rand(0, 9);
                }
                $idThanhToan = 'TT_' . $randomNumber;
            } while (HoaDon::where('id_thanh_toan', $idThanhToan)->exists());

            // Nhân viên lập hóa đơn: Trạng thái luôn mặc định là Đã thanh toán (1)
            $hoaDon = HoaDon::create([
                'id_thanh_toan'       => $idThanhToan,
                'id_dang_ky'          => $existDangKy->id,
                'ngay_thanh_toan'     => now()->toDateString(),
                'so_tien'             => $request->so_tien,
                'so_buoi'             => $khoaHoc->so_buoi,
                'so_cho_toi_da'       => $khoaHoc->so_cho_toi_da,
                'so_cho_thuc_te'      => $khoaHoc->so_cho_thuc_te + 1,
                'gia_goc'             => $khoaHoc->gia_goc ?? $request->so_tien,
                'phan_tram_uu_dai'    => $khoaHoc->phan_tram_uu_dai ?? 0,
                'gia_khau_khoa_hoc'   => $request->so_tien,
                'mo_ta_ngan'          => $request->mo_ta_ngan,
                'trang_thai'          => 1, // Luôn mặc định là 1 (Đã thanh toán)
            ]);

            $khoaHoc->increment('so_cho_thuc_te');

            $hocVien = HocVien::find($request->id_hoc_vien);

            // Tạo điểm danh tự động
            $buoiHocs = BuoiHoc::where('id_khoa_hoc', $request->id_khoa)->get();
            foreach ($buoiHocs as $buoi) {
                DiemDanh::firstOrCreate([
                    'id_hoc_vien' => $request->id_hoc_vien,
                    'id_buoi_hoc' => $buoi->id,
                ], [
                    'id_hoc_vien_code' => $hocVien ? $hocVien->id_hoc_vien : '',
                    'vang_mat'         => 0,
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Thêm hóa đơn thành công và kích hoạt lớp học.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Lỗi thêm hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'so_tien'    => 'required|numeric|min:0',
            'trang_thai' => 'required|in:0,1,2',
            'mo_ta_ngan' => 'nullable|string',
        ]);

        $hoaDon = HoaDon::findOrFail($id);
        $oldStatus = (int)$hoaDon->trang_thai;
        $newStatus = (int)$request->trang_thai;

        $dangKy = DangKyKhoa::find($hoaDon->id_dang_ky);
        if (!$dangKy) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy thông tin đăng ký học tương ứng.'
            ], 404);
        }

        $khoaHoc = KhoaHoc::where('id_khoa', $dangKy->id_khoa)->first();

        // RÀNG BUỘC: Nếu khóa học đã bắt đầu, tuyệt đối không cho phép sửa thông tin hay hủy
        if ($khoaHoc && $khoaHoc->ngay_bat_dau <= now()->toDateString()) {
            return response()->json([
                'status' => false,
                'message' => 'Khóa học đã bắt đầu hoặc kết thúc, không được phép chỉnh sửa hay hủy hóa đơn này.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $hoaDon->so_tien = $request->so_tien;
            $hoaDon->mo_ta_ngan = $request->mo_ta_ngan;
            $hoaDon->trang_thai = $newStatus;

            if ($newStatus === 1) {
                $hoaDon->ngay_thanh_toan = now()->toDateString();
            } else {
                $hoaDon->ngay_thanh_toan = null;
            }
            $hoaDon->save();

            // Nếu thay đổi trạng thái:
            // Từ Chưa thanh toán/Hủy -> Đã thanh toán (1)
            if ($newStatus === 1 && $oldStatus !== 1) {
                $dangKy->update(['trang_thai' => 1]); // kích hoạt học
                
                if ($khoaHoc) {
                    $khoaHoc->increment('so_cho_thuc_te');
                }

                $hocVien = HocVien::find($dangKy->id_hoc_vien);

                // Tạo điểm danh
                $buoiHocs = BuoiHoc::where('id_khoa_hoc', $dangKy->id_khoa)->get();
                foreach ($buoiHocs as $buoi) {
                    DiemDanh::firstOrCreate([
                        'id_hoc_vien' => $dangKy->id_hoc_vien,
                        'id_buoi_hoc' => $buoi->id,
                    ], [
                        'id_hoc_vien_code' => $hocVien ? $hocVien->id_hoc_vien : '',
                        'vang_mat'         => 0,
                    ]);
                }
            }
            // Từ Đã thanh toán (1) -> Chưa thanh toán/Hủy
            else if ($oldStatus === 1 && $newStatus !== 1) {
                $dangKy->update(['trang_thai' => 0]); // hủy học

                if ($khoaHoc && $khoaHoc->so_cho_thuc_te > 0) {
                    $khoaHoc->decrement('so_cho_thuc_te');
                }

                // Xóa điểm danh
                $buoiHocIds = BuoiHoc::where('id_khoa_hoc', $dangKy->id_khoa)->pluck('id');
                DiemDanh::where('id_hoc_vien', $dangKy->id_hoc_vien)
                    ->whereIn('id_buoi_hoc', $buoiHocIds)
                    ->delete();
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Cập nhật hóa đơn thành công'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Lỗi chỉnh sửa hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }
}
