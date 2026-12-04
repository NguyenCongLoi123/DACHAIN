<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKhoaHocRequest;
use App\Http\Requests\UpdateKhoaHocRequest;
use App\Services\KhoaHocService;
use Illuminate\Http\JsonResponse;

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class KhoaHocController extends Controller
{
    protected $khoaHocService;

    public function __construct(KhoaHocService $khoaHocService)
    {
        $this->khoaHocService = $khoaHocService;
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
     * Lấy danh sách toàn bộ khóa học cho quản trị viên (Admin)
     */
    public function getDataKhoaHoc(): JsonResponse
    {
        try {
            $khoaHocs = $this->khoaHocService->getAllCourses();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách khóa học thành công.',
                'data'    => $khoaHocs,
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
     * Lấy lộ trình của một khóa học cụ thể cho quản trị viên (Admin)
     */
    public function getDataChiTietKhoaHocLoTrinh(string $id_khoa): JsonResponse
    {
        try {
            $loTrinhs = \App\Models\LoTrinhHoc::where('id_khoa_hoc', $id_khoa)
                ->orderBy('so_thu_tu_lo_trinh', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy lộ trình khóa học thành công.',
                'data'    => $loTrinhs,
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
     * Tạo mới khóa học (Admin)
     */
    public function createKhoaHoc(StoreKhoaHocRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            } else {
                $data['hinh_anh'] = null;
            }

            $khoaHoc = $this->khoaHocService->createCourse($data);

            return response()->json([
                'success' => true,
                'message' => 'Thêm mới khóa học thành công.',
                'data'    => $khoaHoc,
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => null,
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi thêm khóa học: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Cập nhật khóa học (Admin)
     */
    public function updateKhoaHoc(int $id, UpdateKhoaHocRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('hinh_anh')) {
                $data['hinh_anh'] = $this->uploadImageToCloudinary($request->file('hinh_anh'));
            } else {
                unset($data['hinh_anh']);
            }

            $khoaHoc = $this->khoaHocService->updateCourse($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật khóa học thành công.',
                'data'    => $khoaHoc,
            ], 200);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => null,
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi cập nhật khóa học: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Xóa cứng khóa học (Admin)
     */
    public function deleteKhoaHoc(int $id): JsonResponse
    {
        try {
            $khoaHoc = \App\Models\KhoaHoc::find($id);
            if (!$khoaHoc) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy khóa học.',
                    'data'    => null,
                ], 404);
            }

            // Ràng buộc trạng thái: Chỉ cho phép xóa khi là "sắp bắt đầu" (2)
            if (in_array($khoaHoc->trang_thai, [0, 1, 3])) {
                $statusText = $khoaHoc->trang_thai == 1 ? 'Hoạt động' : ($khoaHoc->trang_thai == 0 ? 'Tạm dừng' : 'Hoàn thành');
                return response()->json([
                    'success' => false,
                    'message' => "Không thể xóa khóa học ở trạng thái [{$statusText}]. Chỉ khóa học ở trạng thái [Sắp bắt đầu] mới được phép xóa.",
                    'data'    => null,
                ], 400);
            }

            // Ràng buộc khóa ngoại: Kiểm tra học viên đã đăng ký khóa học này chưa
            $hasStudents = \Illuminate\Support\Facades\DB::table('dang_ky_khoas')
                ->where('id_khoa', $khoaHoc->id_khoa)
                ->exists();

            if ($hasStudents) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa khóa học vì đã có học viên đăng ký tham gia.',
                    'data'    => null,
                ], 400);
            }

            // Xóa tất cả các buổi học liên kết
            \App\Models\BuoiHoc::where('id_khoa_hoc', $khoaHoc->id_khoa)->delete();

            $this->khoaHocService->deleteCourse($id);

            return response()->json([
                'success' => true,
                'message' => 'Xóa khóa học và toàn bộ buổi học liên quan thành công.',
                'data'    => null,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi xóa khóa học: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    /**
     * Lấy danh sách học viên đã đăng ký khóa học
     */
    public function getHocViensDangKy(int $id): JsonResponse
    {
        try {
            $khoaHoc = \App\Models\KhoaHoc::find($id);
            if (!$khoaHoc) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy khóa học.',
                    'data'    => null,
                ], 404);
            }

            $hocViens = \App\Models\HocVien::join('dang_ky_khoas', 'hoc_viens.id', '=', 'dang_ky_khoas.id_hoc_vien')
                ->join('thanh_toans', 'dang_ky_khoas.id', '=', 'thanh_toans.id_dang_ky')
                ->where('dang_ky_khoas.id_khoa', $khoaHoc->id_khoa)
                ->where('thanh_toans.trang_thai', 1) // Chỉ hiển thị học viên đăng ký thành công (đã thanh toán)
                ->select(
                    'hoc_viens.id',
                    'hoc_viens.id_hoc_vien',
                    'hoc_viens.ho_va_ten',
                    'hoc_viens.email',
                    'hoc_viens.sdt',
                    'hoc_viens.dia_chi',
                    'dang_ky_khoas.ngay_dang_ky',
                    'dang_ky_khoas.trang_thai as trang_thai_dang_ky'
                )
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách học viên đăng ký thành công.',
                'data'    => $hocViens,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy danh sách học viên: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }
}
