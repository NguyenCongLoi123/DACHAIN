<?php

namespace App\Http\Controllers;

use App\Models\BuoiHoc;
use App\Models\DangKyKhoa;
use App\Models\DiemDanh;
use App\Models\HocVien;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class GiangVienController extends Controller
{
    protected $giangVienService;

    public function __construct(\App\Services\GiangVienService $giangVienService)
    {
        $this->giangVienService = $giangVienService;
    }

    /**
     * Lấy toàn bộ danh sách giảng viên cho Admin
     */
    public function getDataGiangVien(): JsonResponse
    {
        try {
            $giangViens = $this->giangVienService->getAllInstructors();
            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách giảng viên thành công.',
                'data' => $giangViens
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy danh sách giảng viên: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tạo mới giảng viên cho Admin
     */
    public function createGiangVien(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'ho_va_ten'   => 'required|string|max:255',
                'email'       => 'required|email|unique:giang_viens,email',
                'mat_khau'    => 'nullable|string|min:6',
                'kinh_nghiem' => 'nullable|integer',
                'sdt'         => 'nullable|string|max:20',
                'dia_chi'     => 'nullable|string|max:255',
                'trang_thai'  => 'required|in:0,1',
            ]);

            $data = $request->only(['ho_va_ten', 'email', 'mat_khau', 'kinh_nghiem', 'sdt', 'dia_chi', 'trang_thai']);

            $defaultPassword = 'giangvien123456';
            if (empty($data['mat_khau'])) {
                $data['mat_khau'] = $defaultPassword;
            } else {
                $defaultPassword = $data['mat_khau'];
            }

            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            }

            $giangVien = $this->giangVienService->createInstructor($data);

            // Gửi email thông báo tạo tài khoản thành công
            try {
                \Illuminate\Support\Facades\Mail::to($giangVien->email)
                    ->send(new \App\Mail\AccountCreatedMail(
                        $giangVien->ho_va_ten,
                        $giangVien->email,
                        $defaultPassword,
                        'Giảng viên'
                    ));
            } catch (\Exception $mailEx) {
                \Illuminate\Support\Facades\Log::error('Lỗi khi gửi mail thông báo tài khoản giảng viên: ' . $mailEx->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Thêm mới giảng viên thành công.',
                'data' => $giangVien
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi thêm giảng viên: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cập nhật giảng viên cho Admin
     */
    public function updateGiangVien(int $id, Request $request): JsonResponse
    {
        try {
            $request->validate([
                'ho_va_ten'   => 'required|string|max:255',
                'email'       => 'required|email|unique:giang_viens,email,' . $id,
                'mat_khau'    => 'nullable|string|min:6',
                'kinh_nghiem' => 'nullable|integer',
                'sdt'         => 'nullable|string|max:20',
                'dia_chi'     => 'nullable|string|max:255',
                'trang_thai'  => 'required|in:0,1',
            ]);

            $data = $request->only(['ho_va_ten', 'email', 'mat_khau', 'kinh_nghiem', 'sdt', 'dia_chi', 'trang_thai']);

            if (empty($data['mat_khau'])) {
                unset($data['mat_khau']);
            }

            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            }

            $giangVien = $this->giangVienService->updateInstructor($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật giảng viên thành công.',
                'data' => $giangVien
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi cập nhật giảng viên: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Xóa giảng viên cho Admin
     */
    public function deleteGiangVien(int $id): JsonResponse
    {
        try {
            // Kiểm tra xem giảng viên có đang được phân công dạy khóa học nào không
            $hasCourses = \App\Models\KhoaHoc::where('id_giang_vien', $id)->exists();
            if ($hasCourses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa giảng viên này vì đang được phân công giảng dạy khóa học.'
                ], 400);
            }

            $this->giangVienService->deleteInstructor($id);

            return response()->json([
                'success' => true,
                'message' => 'Xóa giảng viên thành công.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi xóa giảng viên: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy lịch dạy của giảng viên hiện tại
     */
    public function getLichDay(): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chưa đăng nhập hoặc phiên làm việc hết hạn.'
                ], 401);
            }

            $buoiHocs = BuoiHoc::whereHas('khoaHoc', function($q) use ($user) {
                $q->where('id_giang_vien', $user->id);
            })
            ->with(['khoaHoc'])
            ->orderBy('ngay_hoc', 'asc')
            ->orderBy('gio_bat_dau', 'asc')
            ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy lịch dạy thành công.',
                'data' => $buoiHocs
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy danh sách điểm danh cho buổi học
     */
    public function getDiemDanhBuoiHoc(int $id_buoi_hoc): JsonResponse
    {
        try {
            $user = Auth::user();
            $buoiHoc = BuoiHoc::with('khoaHoc')->findOrFail($id_buoi_hoc);

            // Kiểm tra giảng viên có quyền quản lý buổi học này không
            if ($buoiHoc->khoaHoc->id_giang_vien !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền quản lý điểm danh buổi học này.'
                ], 403);
            }

            // Kiểm tra khóa học đã kết thúc/hoàn thành chưa (trang_thai = 3)
            if ($buoiHoc->khoaHoc->trang_thai === 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khóa học này đã hoàn thành. Bạn không được phép quản lý điểm danh nữa.'
                ], 403);
            }

            // Kiểm tra xem buổi học đã bắt đầu diễn ra chưa
            $sessionStart = \Carbon\Carbon::parse($buoiHoc->ngay_hoc->format('Y-m-d') . ' ' . $buoiHoc->gio_bat_dau, 'Asia/Ho_Chi_Minh');
            $now = \Carbon\Carbon::now('Asia/Ho_Chi_Minh');
            if ($now->lt($sessionStart)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Buổi học chưa bắt đầu. Không thể điểm danh trước thời gian diễn ra: ' . $buoiHoc->ngay_hoc->format('d/m/Y') . ' lúc ' . substr($buoiHoc->gio_bat_dau, 0, 5) . '.'
                ], 400);
            }

            // Lấy danh sách học viên đăng ký khóa học đang hoạt động
            $dangKys = DangKyKhoa::where('id_khoa', $buoiHoc->id_khoa_hoc)
                ->where('trang_thai', 1)
                ->with('hocVien')
                ->get();

            // Khởi tạo bản ghi điểm danh mặc định nếu chưa tồn tại
            foreach ($dangKys as $dk) {
                if ($dk->hocVien) {
                    DiemDanh::firstOrCreate([
                        'id_hoc_vien' => $dk->id_hoc_vien,
                        'id_buoi_hoc' => $id_buoi_hoc
                    ], [
                        'id_hoc_vien_code' => $dk->hocVien->id_hoc_vien,
                        'vang_mat' => 0
                    ]);
                }
            }

            // Lấy danh sách điểm danh kèm thông tin học viên
            $diemDanhs = DiemDanh::where('id_buoi_hoc', $id_buoi_hoc)
                ->with('hocVien')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách điểm danh thành công.',
                'data' => [
                    'buoi_hoc' => $buoiHoc,
                    'diem_danhs' => $diemDanhs
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cập nhật điểm danh học viên
     */
    public function updateDiemDanhBuoiHoc(Request $request, int $id_buoi_hoc): JsonResponse
    {
        try {
            $user = Auth::user();
            $buoiHoc = BuoiHoc::with('khoaHoc')->findOrFail($id_buoi_hoc);

            if ($buoiHoc->khoaHoc->id_giang_vien !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền cập nhật điểm danh buổi học này.'
                ], 403);
            }

            // Kiểm tra khóa học đã kết thúc/hoàn thành chưa (trang_thai = 3)
            if ($buoiHoc->khoaHoc->trang_thai === 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khóa học này đã hoàn thành. Bạn không được phép cập nhật điểm danh nữa.'
                ], 403);
            }

            // Kiểm tra xem buổi học đã bắt đầu diễn ra chưa
            $sessionStart = \Carbon\Carbon::parse($buoiHoc->ngay_hoc->format('Y-m-d') . ' ' . $buoiHoc->gio_bat_dau, 'Asia/Ho_Chi_Minh');
            $now = \Carbon\Carbon::now('Asia/Ho_Chi_Minh');
            if ($now->lt($sessionStart)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Buổi học chưa bắt đầu. Không thể điểm danh trước thời gian diễn ra: ' . $buoiHoc->ngay_hoc->format('d/m/Y') . ' lúc ' . substr($buoiHoc->gio_bat_dau, 0, 5) . '.'
                ], 400);
            }

            $request->validate([
                'diem_danhs' => 'required|array',
                'diem_danhs.*.id_hoc_vien' => 'required|exists:hoc_viens,id',
                'diem_danhs.*.vang_mat' => 'required|in:0,1'
            ]);

            foreach ($request->diem_danhs as $item) {
                $hocVien = HocVien::find($item['id_hoc_vien']);
                if ($hocVien) {
                    DiemDanh::updateOrCreate([
                        'id_hoc_vien' => $item['id_hoc_vien'],
                        'id_buoi_hoc' => $id_buoi_hoc
                    ], [
                        'id_hoc_vien_code' => $hocVien->id_hoc_vien,
                        'vang_mat' => $item['vang_mat']
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật điểm danh thành công.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi cập nhật điểm danh: ' . $e->getMessage()
            ], 500);
        }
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
     * Lấy danh sách chứng chỉ học viên thuộc các khóa học do giảng viên này giảng dạy
     */
    public function getChungChiHocVien(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chưa đăng nhập hoặc phiên làm việc hết hạn.'
                ], 401);
            }

            $search = $request->query('search', '');

            $query = \App\Models\ChungChi::whereHas('dangKyKhoa.khoaHoc', function($q) use ($user) {
                $q->where('id_giang_vien', $user->id);
            })
            ->with(['dangKyKhoa.hocVien', 'dangKyKhoa.khoaHoc']);

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('id_chung_chi', 'like', "%{$search}%")
                      ->orWhereHas('dangKyKhoa.hocVien', function($qh) use ($search) {
                          $qh->where('ho_va_ten', 'like', "%{$search}%")
                            ->orWhere('id_hoc_vien', 'like', "%{$search}%");
                      })
                      ->orWhereHas('dangKyKhoa.khoaHoc', function($qk) use ($search) {
                          $qk->where('ten_khoa', 'like', "%{$search}%")
                            ->orWhere('id_khoa', 'like', "%{$search}%");
                      });
                });
            }

            $chungChis = $query->orderBy('created_at', 'desc')->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách chứng chỉ thành công.',
                'data' => $chungChis
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy thông tin hồ sơ giảng viên hiện tại (kèm ví)
     */
    public function getProfile(): JsonResponse
    {
        $user = auth()->user();

        return response()->json([
            'status' => true,
            'message' => 'Lấy thông tin tài khoản thành công',
            'data'    => $user->load('viGiangVien')
        ]);
    }

    /**
     * Cập nhật hồ sơ cá nhân và upload ảnh đại diện lên Cloudinary
     */
    public function updateProfile(\App\Http\Requests\GiangVienUpdateProfileRequest $request): JsonResponse
    {
        /** @var \App\Models\GiangVien $user */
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

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật thông tin cá nhân thành công',
            'data'    => $user->load('viGiangVien')
        ]);
    }

    /**
     * Đổi mật khẩu giảng viên
     */
    public function changePassword(\Illuminate\Http\Request $request): JsonResponse
    {
        /** @var \App\Models\GiangVien $user */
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
     * Cập nhật ví giảng viên (Chỉ được làm 1 lần)
     */
    public function updateWallet(\Illuminate\Http\Request $request): JsonResponse
    {
        /** @var \App\Models\GiangVien $user */
        $user = auth()->user();

        if ($user->viGiangVien()->exists()) {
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
            \App\Models\ViGiangVien::create([
                'id_giang_vien' => $user->id,
                'dia_chi_vi'    => $request->dia_chi_vi,
                'trang_thai'    => 1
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
}
