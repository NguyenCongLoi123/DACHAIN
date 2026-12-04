<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNhanVienRequest;
use App\Http\Requests\UpdateNhanVienRequest;
use App\Services\NhanVienService;
use App\Models\ChucVu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class NhanVienController extends Controller
{
    protected $nhanVienService;

    public function __construct(NhanVienService $nhanVienService)
    {
        $this->nhanVienService = $nhanVienService;
    }

    /**
     * Helper to upload image to Cloudinary.
     */
    private function uploadImageToCloudinary($file): ?string
    {
        $cloudinaryUrl = env('CLOUDINARY_URL');
        $cleanUrl = str_replace('cloudinary://', '', $cloudinaryUrl);
        $parts = explode('@', $cleanUrl);
        
        if (count($parts) === 2) {
            $auth = explode(':', $parts[0]);
            $apiKey = $auth[0] ?? '';
            $apiSecret = $auth[1] ?? '';
            $cloudName = $parts[1] ?? '';
        } else {
            $auth = explode(':', $cleanUrl);
            $apiKey = $auth[0] ?? '';
            $apiSecret = $auth[1] ?? '';
            $cloudName = 'ddfdxbq6l';
        }

        Configuration::instance([
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key'    => $apiKey,
                'api_secret' => $apiSecret
            ]
        ]);
        $uploadApi = new UploadApi();
        
        $upload = $uploadApi->upload($file->getRealPath(), [
            'folder'        => 'sas',
            'use_filename'  => true, 
            'resource_type' => 'auto'
        ]);
        
        return $upload['secure_url'] ?? null;
    }

    /**
     * Lấy toàn bộ danh sách nhân viên (Admin)
     */
    public function getDataNhanVien(): JsonResponse
    {
        try {
            $nhanViens = $this->nhanVienService->getAllStaff();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách nhân viên thành công.',
                'data'    => $nhanViens,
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
     * Lấy danh sách chức vụ cho dropdown (Admin)
     */
    public function getDataChucVu(): JsonResponse
    {
        try {
            $chucVus = ChucVu::where('trang_thai', 1)->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách chức vụ thành công.',
                'data'    => $chucVus,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Đã xảy ra lỗi hệ thống khi lấy chức vụ.',
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Tạo mới nhân viên (Admin)
     */
    public function createNhanVien(StoreNhanVienRequest $request): JsonResponse
    {
        try {
            $currentUser = auth()->user();
            $roleId = (int)($currentUser->id_chuc_vu ?? 0);
            if ($roleId !== 1 && $roleId !== 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện chức năng này (chỉ có Super Admin và Giám đốc trung tâm mới có quyền thêm nhân viên).'
                ], 403);
            }

            $data = $request->validated();
            $defaultPassword = 'nhanvien123456';
            if (empty($data['mat_khau'])) {
                $data['mat_khau'] = $defaultPassword;
            } else {
                $defaultPassword = $data['mat_khau'];
            }
            
            // Không cho phép chọn chức vụ Super Admin khi thêm mới trực tiếp
            if ($data['id_chuc_vu'] == 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không được phép thêm nhân viên với chức vụ Super Admin.',
                    'data'    => null,
                ], 400);
            }

            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            } else {
                $data['hinh_anh'] = null;
            }

            $nhanVien = $this->nhanVienService->createStaff($data);
            $nhanVien->load('chuc_vu');

            // Gửi email thông báo tạo tài khoản thành công
            try {
                $roleName = $nhanVien->chuc_vu?->ten_chuc_vu ?? 'Nhân viên';
                \Illuminate\Support\Facades\Mail::to($nhanVien->email)
                    ->send(new \App\Mail\AccountCreatedMail(
                        $nhanVien->ho_va_ten,
                        $nhanVien->email,
                        $defaultPassword,
                        $roleName
                    ));
            } catch (\Exception $mailEx) {
                \Illuminate\Support\Facades\Log::error('Lỗi khi gửi mail thông báo tài khoản nhân viên: ' . $mailEx->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Thêm mới nhân viên thành công.',
                'data'    => $nhanVien,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi thêm nhân viên: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Cập nhật nhân viên (Admin)
     */
    public function updateNhanVien(int $id, UpdateNhanVienRequest $request): JsonResponse
    {
        try {
            $currentUser = auth()->user();
            $roleId = (int)($currentUser->id_chuc_vu ?? 0);
            if ($roleId !== 1 && $roleId !== 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện chức năng này.'
                ], 403);
            }

            $data = $request->validated();
            $targetStaff = \App\Models\NhanVien::findOrFail($id);

            // Giám đốc trung tâm không được chỉnh sửa thông tin trực tiếp của Super Admin
            if ($roleId === 2 && $targetStaff->id_chuc_vu == 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Giám đốc trung tâm không được phép chỉnh sửa trực tiếp thông tin của Super Admin.'
                ], 403);
            }

            // Trường hợp muốn chuyển giao quyền Super Admin (đổi chức vụ của một nhân viên thành Super Admin)
            if (isset($data['id_chuc_vu']) && $data['id_chuc_vu'] == 1 && $targetStaff->id_chuc_vu != 1) {
                // Giám đốc trung tâm bắt buộc phải nhập lại mật khẩu tài khoản
                if ($roleId === 2) {
                    if (!$request->has('xac_nhan_mat_khau') || empty($request->xac_nhan_mat_khau)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Vui lòng cung cấp mật khẩu tài khoản Giám đốc để chuyển quyền Super Admin.'
                        ], 400);
                    }
                    if (!\Illuminate\Support\Facades\Hash::check($request->xac_nhan_mat_khau, $currentUser->mat_khau)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Mật khẩu xác nhận không chính xác.'
                        ], 400);
                    }
                }

                // Chuyển giao quyền thành công: Hạ cấp tất cả Super Admin hiện tại xuống Giám đốc trung tâm (ID 2)
                $oldAdmins = \App\Models\NhanVien::where('id_chuc_vu', 1)->where('id', '!=', $id)->get();
                foreach ($oldAdmins as $oldAdmin) {
                    $oldAdmin->update(['id_chuc_vu' => 2]);
                }
                
                $data['id_chuc_vu'] = 1;
            }

            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            } else {
                unset($data['hinh_anh']);
            }

            $nhanVien = $this->nhanVienService->updateStaff($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật nhân viên thành công.',
                'data'    => $nhanVien,
              ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi cập nhật nhân viên: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Xóa cứng nhân viên (Admin)
     */
    public function deleteNhanVien(Request $request, int $id): JsonResponse
    {
        try {
            $currentUser = auth()->user();
            $roleId = (int)($currentUser->id_chuc_vu ?? 0);
            if ($roleId !== 1 && $roleId !== 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thực hiện chức năng này.'
                ], 403);
            }

            // Không được phép xóa chính tài khoản đang đăng nhập
            if ($currentUser && $currentUser->id == $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không thể tự xóa tài khoản của chính mình!',
                    'data'    => null,
                ], 400);
            }

            $targetStaff = \App\Models\NhanVien::find($id);
            if (!$targetStaff) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy nhân viên.',
                    'data'    => null,
                ], 404);
            }

            // Trường hợp muốn xóa Super Admin (Chức vụ 1)
            if ($targetStaff->id_chuc_vu == 1) {
                if ($roleId === 2) {
                    if (!$request->has('xac_nhan_mat_khau') || !$request->has('id_nhan_vien_nhan_quyen') || empty($request->id_nhan_vien_nhan_quyen)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Để xóa Super Admin, Giám đốc vui lòng nhập mật khẩu xác nhận và chọn nhân viên kế nhiệm nhận lại quyền Super Admin.'
                        ], 400);
                    }

                    if (!\Illuminate\Support\Facades\Hash::check($request->xac_nhan_mat_khau, $currentUser->mat_khau)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Mật khẩu xác nhận không chính xác.'
                        ], 400);
                    }

                    // Thăng chức cho người nhận kế nhiệm làm Super Admin
                    $successor = \App\Models\NhanVien::find($request->id_nhan_vien_nhan_quyen);
                    if (!$successor || $successor->id == $id) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Nhân viên kế nhiệm không hợp lệ hoặc trùng với người bị xóa.'
                        ], 400);
                    }

                    $successor->update(['id_chuc_vu' => 1]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tài khoản Super Admin không thể xóa trực tiếp. Vui lòng đăng nhập tài khoản Giám đốc trung tâm để thực hiện xóa và chuyển giao quyền kế nhiệm.'
                    ], 400);
                }
            }

            $this->nhanVienService->deleteStaff($id);

            return response()->json([
                'success' => true,
                'message' => 'Xóa nhân viên thành công.',
                'data'    => null,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi xóa nhân viên: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Lấy thông tin hồ sơ nhân viên hiện tại (kèm ví và chức vụ/quyền)
     */
    public function getProfile(): JsonResponse
    {
        $user = auth()->user();
        $user->load(['viNhanVien', 'chucVu.chucNangs']);
        $userData = $user->toArray();
        $userData['list_quyens'] = $user->chucVu ? $user->chucVu->chucNangs->pluck('id')->toArray() : [];

        return response()->json([
            'status' => true,
            'message' => 'Lấy thông tin tài khoản thành công',
            'data'    => $userData
        ]);
    }

    /**
     * Cập nhật hồ sơ cá nhân và upload ảnh đại diện lên Cloudinary
     */
    public function updateProfile(\App\Http\Requests\NhanVienUpdateProfileRequest $request): JsonResponse
    {
        /** @var \App\Models\NhanVien $user */
        $user = auth()->user();
        
        $data = $request->validated();

        if ($request->hasFile('hinh_anh')) {
            try {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            } catch (\Exception $e) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Lỗi khi upload ảnh lên Cloudinary: ' . $e->getMessage()
                ], 500);
            }
        } else {
            // Không upload ảnh mới thì giữ nguyên ảnh cũ
            unset($data['hinh_anh']);
        }

        $user->update($data);
        
        $user->load(['viNhanVien', 'chucVu.chucNangs']);
        $userData = $user->toArray();
        $userData['list_quyens'] = $user->chucVu ? $user->chucVu->chucNangs->pluck('id')->toArray() : [];

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật thông tin cá nhân thành công',
            'data'    => $userData
        ]);
    }

    /**
     * Đổi mật khẩu nhân viên
     */
    public function changePassword(\Illuminate\Http\Request $request): JsonResponse
    {
        /** @var \App\Models\NhanVien $user */
        $user = auth()->user();

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'new_password.min'       => 'Mật khẩu mới phải từ 6 ký tự.',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->old_password, $user->mat_khau)) {
            return response()->json([
                'status' => false,
                'message' => 'Mật khẩu cũ không chính xác.'
            ]);
        }

        $user->mat_khau = \Illuminate\Support\Facades\Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Đổi mật khẩu thành công.'
        ]);
    }

    /**
     * Cập nhật ví nhân viên (Chỉ được làm 1 lần)
     */
    public function updateWallet(\Illuminate\Http\Request $request): JsonResponse
    {
        /** @var \App\Models\NhanVien $user */
        $user = auth()->user();

        if ($user->viNhanVien()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Bạn đã thiết lập ví Blockchain rồi. Không thể thay đổi để đảm bảo bảo mật.'
            ]);
        }

        $request->validate([
            'dia_chi_vi' => 'required|string|size:42|regex:/^0x[a-fA-F0-9]{40}$/',
        ], [
            'dia_chi_vi.required' => 'Vui lòng nhập địa chỉ ví.',
            'dia_chi_vi.size'     => 'Địa chỉ ví phải có độ dài 42 ký tự.',
            'dia_chi_vi.regex'    => 'Địa chỉ ví không đúng định dạng (0x...).',
        ]);

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            \App\Models\ViNhanVien::create([
                'id_nhan_vien' => $user->id,
                'dia_chi_vi'   => $request->dia_chi_vi,
                'trang_thai'   => 1
            ]);
            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Thiết lập ví Blockchain thành công!'
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Lấy dữ liệu thống kê tổng quan (Học viên, Doanh thu, Blockchain) cho Admin Dashboard
     */
    public function getDashboardStats(): JsonResponse
    {
        try {
            // 1. Thống kê chung
            $tongHocVien = \App\Models\HocVien::count();
            $tongKhoaHoc = \App\Models\KhoaHoc::count();
            
            // Doanh thu (tổng tiền các hóa đơn có trang_thai = 1)
            $tongDoanhThu = \App\Models\HoaDon::where('trang_thai', 1)->sum('so_tien');
            
            // Thống kê Blockchain
            $tongChungChi = \App\Models\ChungChi::count();
            $tongNftMinted = \App\Models\ChungChi::where('is_block', 1)->count();
            $tongNftChoKy = \App\Models\NftVanBang::where('trang_thai', 0)->count();

            // Thống kê chuyên cần (Attendance Stats)
            $tongDiemDanh = \App\Models\DiemDanh::count();
            $diemDanhVang = \App\Models\DiemDanh::where('vang_mat', 1)->count();
            $diemDanhCoMat = \App\Models\DiemDanh::where('vang_mat', 0)->count();
            $tyLeChuyenCan = $tongDiemDanh > 0 ? round(($diemDanhCoMat / $tongDiemDanh) * 100, 1) : 100.0;

            // Thống kê chuyên cần theo ngày (6 ngày gần nhất có lớp học)
            $chuyenCanTheoNgay = \App\Models\DiemDanh::join('buoi_hocs', 'diem_danhs.id_buoi_hoc', '=', 'buoi_hocs.id')
                ->selectRaw('buoi_hocs.ngay_hoc, sum(case when diem_danhs.vang_mat = 0 then 1 else 0 end) as present, count(*) as total')
                ->groupBy('buoi_hocs.ngay_hoc')
                ->orderBy('buoi_hocs.ngay_hoc', 'desc')
                ->limit(6)
                ->get()
                ->reverse()
                ->values()
                ->map(function ($item) {
                    $rate = $item->total > 0 ? round(($item->present / $item->total) * 100, 1) : 100.0;
                    return [
                        'label' => date('d/m', strtotime($item->ngay_hoc)),
                        'rate' => $rate
                    ];
                });

            // Top khóa học đăng ký nhiều nhất (tối đa 4 khóa)
            $topKhoaHoc = \App\Models\DangKyKhoa::join('khoa_hocs', 'dang_ky_khoas.id_khoa', '=', 'khoa_hocs.id_khoa')
                ->selectRaw('khoa_hocs.ten_khoa, count(*) as total')
                ->groupBy('khoa_hocs.ten_khoa')
                ->orderByDesc('total')
                ->limit(4)
                ->get()
                ->map(function ($item) {
                    return [
                        'ten_khoa' => $item->ten_khoa,
                        'total' => $item->total
                    ];
                });
            
            // 2. Thống kê theo tháng để vẽ biểu đồ doanh thu (trong 6 tháng gần nhất)
            $doanhThuTheoThang = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $thang = $date->format('m/Y');
                $sum = \App\Models\HoaDon::where('trang_thai', 1)
                    ->whereYear('ngay_thanh_toan', $date->year)
                    ->whereMonth('ngay_thanh_toan', $date->month)
                    ->sum('so_tien');
                $doanhThuTheoThang[] = [
                    'label' => $thang,
                    'amount' => (float)$sum
                ];
            }

            // 3. Danh sách học viên mới đăng ký gần đây (3 học viên)
            $hocVienMois = \App\Models\HocVien::orderBy('created_at', 'desc')->limit(3)->get();
            $danhSachHocVienMoi = [];
            foreach ($hocVienMois as $hv) {
                $dangKy = \App\Models\DangKyKhoa::with('khoaHoc')
                    ->where('id_hoc_vien', $hv->id)
                    ->orderBy('created_at', 'desc')
                    ->first();
                $danhSachHocVienMoi[] = [
                    'ho_va_ten' => $hv->ho_va_ten,
                    'email' => $hv->email,
                    'hinh_anh' => $hv->hinh_anh,
                    'created_at' => $hv->created_at ? $hv->created_at->format('d/m/Y') : null,
                    'trang_thai' => $hv->trang_thai,
                    'ten_khoa' => $dangKy && $dangKy->khoaHoc ? $dangKy->khoaHoc->ten_khoa : 'Chưa đăng ký khóa học nào',
                    'id_khoa' => $dangKy && $dangKy->khoaHoc ? $dangKy->khoaHoc->id_khoa : null
                ];
            }

            // 4. Nhật ký Blockchain (5 giao dịch gần đây từ lich_su_giao_dichs)
            $nhatKyBlockchain = \App\Models\LichSuGiaoDich::with('nftVanBang.chungChi.dangKyKhoa.hocVien')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($log) {
                    $tenHocVien = $log->nftVanBang && $log->nftVanBang->chungChi && $log->nftVanBang->chungChi->dangKyKhoa && $log->nftVanBang->chungChi->dangKyKhoa->hocVien 
                        ? $log->nftVanBang->chungChi->dangKyKhoa->hocVien->ho_va_ten 
                        : 'Hệ thống';
                    return [
                        'hanh_dong' => $log->hanh_dong,
                        'gas_used' => $log->gas_used,
                        'transaction_hash' => $log->transaction_hash,
                        'created_at' => $log->created_at ? $log->created_at->diffForHumans() : 'Vừa xong',
                        'ten_hoc_vien' => $tenHocVien,
                        'mo_ta' => $log->hanh_dong . ' cho học viên: ' . $tenHocVien
                    ];
                });

            // 5. Thống kê tỷ lệ xếp loại chứng chỉ (Xuất sắc, Giỏi, Khá...)
            $tyLeXepLoai = \App\Models\ChungChi::selectRaw('thanh_tich, count(*) as total')
                ->groupBy('thanh_tich')
                ->get()
                ->map(function ($item) {
                    return [
                        'label' => $item->thanh_tich ?: 'Chưa xếp loại',
                        'total' => $item->total
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Lấy dữ liệu thống kê thành công.',
                'data' => [
                    'tong_hoc_vien' => $tongHocVien,
                    'tong_khoa_hoc' => $tongKhoaHoc,
                    'tong_doanh_thu' => (float)$tongDoanhThu,
                    'tong_chung_chi' => $tongChungChi,
                    'tong_nft_minted' => $tongNftMinted,
                    'tong_nft_cho_ky' => $tongNftChoKy,
                    'doanh_thu_theo_thang' => $doanhThuTheoThang,
                    'hoc_vien_moi' => $danhSachHocVienMoi,
                    'nhat_ky_blockchain' => $nhatKyBlockchain,
                    'ty_le_xep_loai' => $tyLeXepLoai,
                    'blockchain_network' => 'Sepolia Testnet',
                    'contract_address' => env('NFT_CONTRACT_ADDRESS', '0x15e4D197F3d3f1E78817a32C8C6d93339E090FF1'),
                    'tong_diem_danh' => $tongDiemDanh,
                    'diem_danh_vang' => $diemDanhVang,
                    'diem_danh_co_mat' => $diemDanhCoMat,
                    'ty_le_chuyen_can' => $tyLeChuyenCan,
                    'chuyen_can_theo_ngay' => $chuyenCanTheoNgay,
                    'top_khoa_hoc_dang_ky' => $topKhoaHoc
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi thống kê: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}
