<?php

namespace App\Http\Controllers;

use App\Models\HocVien;
use App\Models\ViHocVien;
use App\Http\Requests\HocVienUpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreHocVienRequest;
use App\Http\Requests\UpdateHocVienRequest;
use App\Services\HocVienService;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class HocVienController extends Controller
{
    protected $hocVienService;

    public function __construct(HocVienService $hocVienService)
    {
        $this->hocVienService = $hocVienService;
    }

    /**
     * Lấy toàn bộ danh sách học viên cho quản trị viên (Admin)
     */
    public function getDataHocVien(): JsonResponse
    {
        try {
            $hocViens = $this->hocVienService->getAllStudents();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách học viên thành công.',
                'data'    => $hocViens,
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
     * Tạo mới học viên (Admin)
     */
    public function createHocVien(StoreHocVienRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $defaultPassword = 'hocvien123456';
            if (empty($data['mat_khau'])) {
                $data['mat_khau'] = $defaultPassword;
            } else {
                $defaultPassword = $data['mat_khau'];
            }

            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            } else {
                $data['hinh_anh'] = null;
            }

            $hocVien = $this->hocVienService->createStudent($data);

            // Gửi email thông báo tạo tài khoản thành công
            try {
                \Illuminate\Support\Facades\Mail::to($hocVien->email)
                    ->send(new \App\Mail\AccountCreatedMail(
                        $hocVien->ho_va_ten,
                        $hocVien->email,
                        $defaultPassword,
                        'Học viên'
                    ));
            } catch (\Exception $mailEx) {
                \Illuminate\Support\Facades\Log::error('Lỗi khi gửi mail thông báo tài khoản học viên: ' . $mailEx->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Thêm mới học viên thành công.',
                'data'    => $hocVien,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi thêm học viên: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Cập nhật học viên (Admin)
     */
    public function updateHocVien(int $id, UpdateHocVienRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            } else {
                unset($data['hinh_anh']);
            }

            $hocVien = $this->hocVienService->updateStudent($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật học viên thành công.',
                'data'    => $hocVien,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi cập nhật học viên: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Xóa cứng học viên (Admin)
     */
    public function deleteHocVien(int $id): JsonResponse
    {
        try {
            $student = \App\Models\HocVien::find($id);
            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy học viên.',
                    'data'    => null,
                ], 404);
            }

            // Ràng buộc khóa ngoại: Kiểm tra học viên có đăng ký khóa học nào chưa
            $hasRegistrations = \Illuminate\Support\Facades\DB::table('dang_ky_khoas')
                ->where('id_hoc_vien', $id)
                ->exists();

            if ($hasRegistrations) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa học viên này vì học viên đã đăng ký khóa học trên hệ thống.',
                    'data'    => null,
                ], 400);
            }

            // Kiểm tra lịch sử giao dịch/hóa đơn đóng học phí
            $hasInvoices = \App\Models\HoaDon::join('dang_ky_khoas', 'thanh_toans.id_dang_ky', '=', 'dang_ky_khoas.id')
                ->where('dang_ky_khoas.id_hoc_vien', $id)
                ->exists();

            if ($hasInvoices) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa học viên này vì đã phát sinh giao dịch đóng học phí.',
                    'data'    => null,
                ], 400);
            }

            $this->hocVienService->deleteStudent($id);

            return response()->json([
                'success' => true,
                'message' => 'Xóa học viên thành công.',
                'data'    => null,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi xóa học viên: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Lấy thông tin hồ sơ sinh viên hiện tại (kèm ví)
     */
    public function getProfile(): JsonResponse
    {
        $user = auth()->user();

        return response()->json([
            'status' => true,
            'message' => 'Lấy thông tin tài khoản thành công',
            'data'    => $user->load('viHocVien')
        ]);
    }

    /**
     * Cập nhật hồ sơ cá nhân và upload ảnh đại diện lên Cloudinary
     */
    public function updateProfile(HocVienUpdateProfileRequest $request): JsonResponse
    {
        /** @var HocVien $user */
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
            'data'    => $user->load('viHocVien')
        ]);
    }

    /**
     * Đổi mật khẩu học viên
     */
    public function changePassword(Request $request): JsonResponse
    {
        /** @var HocVien $user */
        $user = auth()->user();

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'new_password.min'       => 'Mật khẩu mới phải từ 6 ký tự.',
        ]);

        if (!Hash::check($request->old_password, $user->mat_khau)) {
            return response()->json([
                'status' => false,
                'message' => 'Mật khẩu cũ không chính xác.'
            ]);
        }

        $user->mat_khau = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Đổi mật khẩu thành công.'
        ]);
    }

    /**
     * Cập nhật ví học viên (Chỉ được làm 1 lần)
     */
    public function updateWallet(Request $request): JsonResponse
    {
        /** @var HocVien $user */
        $user = auth()->user();

        if ($user->viHocVien()->exists()) {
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

        DB::beginTransaction();
        try {
            ViHocVien::create([
                'id_hoc_vien'  => $user->id,
                'dia_chi_vi'   => $request->dia_chi_vi,
                'trang_thai'   => 1
            ]);
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Thiết lập ví Blockchain thành công!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ]);
        }
    }
}
