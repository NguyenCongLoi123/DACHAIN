<?php

namespace App\Http\Controllers;

use App\Models\KhoaHoc;
use App\Models\DangKyKhoa;
use App\Models\HoaDon;
use App\Models\HocVien;
use App\Models\BuoiHoc;
use App\Models\DiemDanh;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ClientKhoaHocController extends Controller
{
    /**
     * Lấy thông tin chi tiết của 1 khóa học bằng mã id_khoa (ví dụ KH_83029927) kèm thông tin giảng viên
     */
    public function getChiTietKhoaHoc(string $id_khoa): JsonResponse
    {
        try {
            $khoaHoc = KhoaHoc::with([
                'giangVien', 
                'danhMuc',
                'loTrinhHocs' => function($query) {
                    $query->orderBy('so_thu_tu_lo_trinh', 'asc');
                }
            ])
                ->where('id_khoa', $id_khoa)
                ->first();

            if (!$khoaHoc) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin khóa học.',
                    'data' => null,
                ], 404);
            }

            // Tính số chỗ thực tế từ bảng đăng ký (đảm bảo luôn chính xác)
            $soChoThucTe = DangKyKhoa::where('id_khoa', $id_khoa)
                ->where('trang_thai', 1)
                ->whereHas('thanhToans', function ($q) {
                    $q->where('trang_thai', 1);
                })
                ->count();

            // Đồng bộ lại cột so_cho_thuc_te nếu bị lệch
            if ($khoaHoc->so_cho_thuc_te !== $soChoThucTe) {
                $khoaHoc->update(['so_cho_thuc_te' => $soChoThucTe]);
            }

            $khoaHoc->so_cho_thuc_te = $soChoThucTe;

            return response()->json([
                'success' => true,
                'message' => 'Lấy chi tiết khóa học thành công.',
                'data' => $khoaHoc,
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
     * Học viên đăng ký khóa học
     */
    public function dangKyKhoaHoc(Request $request): JsonResponse
    {
        try {
            /** @var HocVien $hocVien */
            $hocVien = auth()->user();
            if (!$hocVien || !($hocVien instanceof HocVien)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Học viên chưa đăng nhập.',
                ], 401);
            }

            // 1. Kiểm tra ví sinh viên (Học viên) đã cập nhật địa chỉ ví chưa
            if (!$hocVien->viHocVien()->exists()) {
                return response()->json([
                    'status' => false,
                    'wallet_empty' => true,
                    'message' => 'Bạn chưa cập nhật địa chỉ ví Blockchain. Vui lòng cập nhật ví trước khi đăng ký khóa học.',
                ], 400);
            }

            // Kiểm tra khóa học có tồn tại không
            $khoaHoc = KhoaHoc::where('id_khoa', $request->id_khoa)->first();
            if (!$khoaHoc) {
                return response()->json([
                    'status' => false,
                    'message' => 'Khóa học không tồn tại.',
                ], 404);
            }

            // Kiểm tra trạng thái khóa học: chỉ cho đăng ký khi "Sắp bắt đầu" (trang_thai = 2)
            if ((int) $khoaHoc->trang_thai !== 2) {
                $statusMessages = [
                    0 => 'Khóa học hiện không hoạt động.',
                    1 => 'Khóa học đã bắt đầu, không thể đăng ký.',
                    3 => 'Khóa học đã hoàn thành, không thể đăng ký.',
                ];
                $msg = $statusMessages[(int) $khoaHoc->trang_thai] ?? 'Khóa học không ở trạng thái cho phép đăng ký.';
                return response()->json([
                    'status' => false,
                    'message' => $msg,
                ], 400);
            }

            // Kiểm tra số chỗ tối đa và số chỗ thực tế
            if ($khoaHoc->so_cho_thuc_te >= $khoaHoc->so_cho_toi_da) {
                return response()->json([
                    'status' => false,
                    'message' => 'Khóa học này đã đầy chỗ (đạt giới hạn học viên tối đa). Vui lòng chọn khóa học khác.',
                ], 400);
            }

            // Kiểm tra học viên đã đăng ký khóa này và đang chờ duyệt hoặc đang học chưa
            $existDangKy = DangKyKhoa::where('id_hoc_vien', $hocVien->id)
                ->where('id_khoa', $request->id_khoa)
                ->whereIn('trang_thai', [1, 2]) // 1 = đang học, 2 = hoàn thành
                ->first();

            if ($existDangKy) {
                // Kiểm tra xem hóa đơn tương ứng có thanh toán thành công chưa.
                // Nếu chưa thành công, có thể họ chỉ đang chờ duyệt thanh toán hoặc thanh toán sau.
                $thanhToan = HoaDon::where('id_dang_ky', $existDangKy->id)->first();
                if ($thanhToan && $thanhToan->trang_thai == 0) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Bạn đã đăng ký khóa học này và đang chờ thanh toán.',
                        'data' => [
                            'id_dang_ky' => $existDangKy->id_dang_ky,
                            'id_thanh_toan' => $thanhToan->id_thanh_toan,
                            'so_tien' => $thanhToan->so_tien,
                            'ten_khoa' => $khoaHoc->ten_khoa
                        ]
                    ], 200);
                }

                return response()->json([
                    'status' => false,
                    'message' => 'Bạn đã đăng ký học khóa học này rồi.',
                ], 400);
            }

            // Kiểm tra trùng lịch học (thứ trong tuần và khung giờ) với các khóa học đang đăng ký/đang học
            $newDays = is_array($khoaHoc->thu_trong_tuan) ? $khoaHoc->thu_trong_tuan : [];
            if (!empty($newDays) && $khoaHoc->gio_bat_dau && $khoaHoc->gio_ket_thuc) {
                $newStart = strtotime($khoaHoc->gio_bat_dau);
                $newEnd = strtotime($khoaHoc->gio_ket_thuc);

                $activeRegistrations = DangKyKhoa::with('khoaHoc')
                    ->where('id_hoc_vien', $hocVien->id)
                    ->where('trang_thai', 1)
                    ->get();

                foreach ($activeRegistrations as $reg) {
                    $existingCourse = $reg->khoaHoc;
                    if (!$existingCourse || !in_array((int) $existingCourse->trang_thai, [1, 2], true)) {
                        continue;
                    }

                    $existingDays = is_array($existingCourse->thu_trong_tuan) ? $existingCourse->thu_trong_tuan : [];
                    if (empty($existingDays) || !$existingCourse->gio_bat_dau || !$existingCourse->gio_ket_thuc) {
                        continue;
                    }

                    $overlapDays = array_intersect($newDays, $existingDays);
                    if (empty($overlapDays)) {
                        continue;
                    }

                    $existingStart = strtotime($existingCourse->gio_bat_dau);
                    $existingEnd = strtotime($existingCourse->gio_ket_thuc);

                    if ($newStart < $existingEnd && $newEnd > $existingStart) {
                        return response()->json([
                            'status' => false,
                            'message' => "Lịch học bị trùng với khóa học \"{$existingCourse->ten_khoa}\" ({$existingCourse->gio_bat_dau} - {$existingCourse->gio_ket_thuc}). Vui lòng chọn khóa học khác.",
                        ], 400);
                    }
                }
            }

            // Tính học phí áp dụng thực tế
            $giaGoc = $khoaHoc->gia_goc;
            $uuDai = $khoaHoc->phan_tram_uu_dai;
            $hocPhiApDung = $giaGoc - ($giaGoc * $uuDai / 100);

            DB::beginTransaction();

            // ĐĂNG KÝ KHÓA HỌC
            $dangKy = DangKyKhoa::create([
                'id_hoc_vien'      => $hocVien->id,
                'id_khoa'          => $khoaHoc->id_khoa,
                'ngay_dang_ky'     => now()->toDateString(),
                'hoc_chi_ap_dung'  => $hocPhiApDung,
                'so_buoi_da_hoc'   => 0,
                'ly_do_di_hoc'     => $request->ly_do_di_hoc ?? null,
                'trang_thai'       => 1, // 1 = đang học (chờ duyệt thanh toán)
            ]);

            // Tạo hóa đơn thanh toán ở trạng thái chờ duyệt (0)
            // Generate unique id_thanh_toan
            do {
                $randomNumber = '';
                for ($i = 0; $i < 8; $i++) {
                    $randomNumber .= rand(0, 9);
                }
                $idThanhToan = 'TT_' . $randomNumber;
            } while (HoaDon::where('id_thanh_toan', $idThanhToan)->exists());

            $thanhToan = HoaDon::create([
                'id_thanh_toan'     => $idThanhToan,
                'id_dang_ky'        => $dangKy->id,
                'ngay_thanh_toan'   => now()->toDateString(),
                'so_tien'           => $hocPhiApDung,
                'so_buoi'           => $khoaHoc->so_buoi,
                'so_cho_toi_da'     => $khoaHoc->so_cho_toi_da,
                'so_cho_thuc_te'    => $khoaHoc->so_cho_thuc_te,
                'gia_goc'           => $giaGoc,
                'phan_tram_uu_dai'  => $uuDai,
                'gia_khau_khoa_hoc' => $hocPhiApDung,
                'mo_ta_ngan'        => 'Thanh toán học phí khóa học ' . $khoaHoc->ten_khoa,
                'hinh_anh'          => null,
                'trang_thai'        => 0, // 0 = Chờ duyệt/Chờ thanh toán
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Đăng ký khóa học thành công! Vui lòng thực hiện thanh toán.',
                'data'    => [
                    'id_dang_ky'    => $dangKy->id_dang_ky,
                    'id_thanh_toan' => $thanhToan->id_thanh_toan,
                    'so_tien'       => $hocPhiApDung,
                    'ten_khoa'      => $khoaHoc->ten_khoa
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Lấy danh sách hóa đơn học phí của học viên đang đăng nhập
     */
    public function getDSHoaDonHocVien(): JsonResponse
    {
        try {
            $hocVien = auth()->user();
            if (!$hocVien) {
                return response()->json([
                    'status' => false,
                    'message' => 'Học viên chưa đăng nhập.'
                ], 401);
            }

            $data = HoaDon::join('dang_ky_khoas', 'dang_ky_khoas.id', '=', 'thanh_toans.id_dang_ky')
                ->join('khoa_hocs', 'khoa_hocs.id_khoa', '=', 'dang_ky_khoas.id_khoa')
                ->select(
                    'dang_ky_khoas.ngay_dang_ky',
                    'dang_ky_khoas.id_dang_ky',
                    'thanh_toans.id_thanh_toan',
                    'thanh_toans.id as id_thanh_toan_db',
                    'thanh_toans.so_tien',
                    'thanh_toans.trang_thai as trang_thai_thanh_toan',
                    'thanh_toans.ngay_thanh_toan',
                    'khoa_hocs.ten_khoa',
                    'khoa_hocs.hinh_anh',
                    'khoa_hocs.id_khoa',
                    'khoa_hocs.ngay_bat_dau'
                )
                ->where('dang_ky_khoas.id_hoc_vien', $hocVien->id)
                ->orderBy('dang_ky_khoas.created_at', 'desc')
                ->get();

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ], 500);
        }
    }

     /**
     * Tự động quét và đối soát giao dịch BIDV
     */
    public function autoCheckThanhToan(Request $request): JsonResponse
    {
        try {
            // Gọi API BIDV trực tiếp từ api.apicanhan.com
            $response = Http::timeout(10)
                ->get('https://apicanhan.com/api/transactions/ACB/6b11814c7a4b4e61e8235127');

            if ($response->failed()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Không thể kết nối đến máy chủ đối soát giao dịch.'
                ], 200);
            }

            $resData = $response->json();
            if (($resData['status'] ?? '') !== 'success') {
                return response()->json([
                    'status' => false,
                    'message' => $resData['message'] ?? 'Máy chủ ngân hàng đang bận. Vui lòng thử lại sau.'
                ], 200);
            }

            $list_history = $resData['transactions'] ?? [];
            $updated = false;

            DB::beginTransaction();

            foreach ($list_history as $tran) {
                // Chỉ nhận các giao dịch chuyển tiền vào (IN)
                if (($tran['type'] ?? '') !== 'IN') continue;

                $creditAmount = (int)($tran['amount'] ?? 0);
                if ($creditAmount <= 0) continue;

                $description = strtoupper($tran['description'] ?? '');
                // Ví dụ nội dung chuyển: TTHPTT12345678 (không có dấu _ trong nội dung ck)
                if (!preg_match('/TTHPTT([0-9]{8})/i', $description, $matches)) continue;

                $randomNumber = $matches[1];
                $id_thanh_toan = 'TT_' . $randomNumber; // Phục hồi dấu _ để truy vấn CSDL (ví dụ: TT_12345678)

                $thanh_toan = HoaDon::where('id_thanh_toan', $id_thanh_toan)
                    ->where('trang_thai', 0) // Chỉ duyệt hóa đơn đang chờ duyệt
                    ->where('so_tien', $creditAmount)
                    ->first();

                if (!$thanh_toan) continue;

                // Update trạng thái hóa đơn sang thành công (1)
                $thanh_toan->update([
                    'trang_thai' => 1,
                    'ngay_thanh_toan' => now()->toDateString(),
                ]);

                // Update đăng ký khoa học và tự động tạo điểm danh cho các buổi học
                $dang_ky = DangKyKhoa::find($thanh_toan->id_dang_ky);
                if ($dang_ky) {
                    $dang_ky->update(['trang_thai' => 1]); // Đang học

                    // Tăng số lượng chỗ thực tế của khóa học
                    $khoaHoc = KhoaHoc::where('id_khoa', $dang_ky->id_khoa)->first();
                    if ($khoaHoc) {
                        $khoaHoc->increment('so_cho_thuc_te');
                    }

                    $hoc_vien = HocVien::find($dang_ky->id_hoc_vien);

                    // Tạo điểm danh tự động cho học viên đối với tất cả buổi học của khóa học
                    $buoi_hocs = BuoiHoc::where('id_khoa_hoc', $dang_ky->id_khoa)->get();
                    foreach ($buoi_hocs as $buoi) {
                        DiemDanh::firstOrCreate([
                            'id_hoc_vien' => $dang_ky->id_hoc_vien,
                            'id_buoi_hoc' => $buoi->id,
                        ], [
                            'id_hoc_vien_code' => $hoc_vien ? $hoc_vien->id_hoc_vien : '',
                            'vang_mat'         => 0, // Mặc định: 0 = có mặt
                        ]);
                    }
                }
                $updated = true;
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'updated' => $updated,
                'message' => $updated ? 'Đã quét và cập nhật thanh toán thành công.' : 'Chưa nhận được giao dịch chuyển khoản hợp lệ.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi xử lý thanh toán: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hủy đăng ký khóa học
     */
    public function huyDangKyKhoa(Request $request): JsonResponse
    {
        try {
            $id_dang_ky = $request->id_dang_ky;
            $dangKy = DangKyKhoa::where('id_dang_ky', $id_dang_ky)->first();
            if (!$dangKy) {
                return response()->json([
                    'status' => false,
                    'message' => 'Không tìm thấy thông tin đăng ký.'
                ], 404);
            }

            DB::beginTransaction();

            // Cập nhật đăng ký sang Hủy học (0)
            $dangKy->update([
                'trang_thai' => 0
            ]);

            // Cập nhật hóa đơn sang thất bại/hủy (2)
            HoaDon::where('id_dang_ky', $dangKy->id)->update([
                'trang_thai' => 2
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Hủy đăng ký khóa học thành công.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy lịch học và thông tin điểm danh của học viên
     */
    public function getLichHoc(): JsonResponse
    {
        try {
            $hocVien = Auth::guard('hoc_vien')->user() ?: Auth::guard('sanctum')->user();
            if (!$hocVien) {
                return response()->json([
                    'status' => false,
                    'message' => 'Học viên chưa đăng nhập.'
                ], 401);
            }

            $data = DB::table('dang_ky_khoas')
                ->join('khoa_hocs', 'khoa_hocs.id_khoa', 'dang_ky_khoas.id_khoa')
                ->join('buoi_hocs', 'buoi_hocs.id_khoa_hoc', 'khoa_hocs.id_khoa')
                ->leftJoin('diem_danhs', function ($join) use ($hocVien) {
                    $join->on('diem_danhs.id_buoi_hoc', 'buoi_hocs.id')
                         ->where('diem_danhs.id_hoc_vien', $hocVien->id);
                })
                ->where('dang_ky_khoas.id_hoc_vien', $hocVien->id)
                ->whereIn('dang_ky_khoas.trang_thai', [1, 2]) // Lấy cả đang học và đã hoàn thành
                ->where('buoi_hocs.trang_thai', 1) // Chỉ lấy các buổi học đang hoạt động (không bị hủy)
                ->select(
                    'buoi_hocs.id',
                    'buoi_hocs.id_buoi_hoc',
                    'buoi_hocs.ngay_hoc',
                    'buoi_hocs.so_buoi',
                    'buoi_hocs.gio_bat_dau',
                    'buoi_hocs.gio_ket_thuc',
                    'khoa_hocs.ten_khoa',
                    'khoa_hocs.trang_thai as trang_thai_khoa_hoc',
                    'diem_danhs.vang_mat'
                )
                ->orderBy('buoi_hocs.ngay_hoc', 'asc')
                ->orderBy('buoi_hocs.gio_bat_dau', 'asc')
                ->get();

            return response()->json([
                'status' => true,
                'data' => $data,
                'message' => 'Lấy lịch học thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Lỗi lấy lịch học: ' . $e->getMessage()
            ], 500);
        }
    }
}
