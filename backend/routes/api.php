<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomePageController;
use App\Http\Controllers\ClientKhoaHocController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HocVienController;
use App\Http\Controllers\KhoaHocController;
use App\Http\Controllers\DanhMucController;
use App\Http\Controllers\GiangVienController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\PhanQuyenController;
use App\Http\Controllers\ChucNangController;
use App\Http\Controllers\BuoiHocController;
use App\Http\Controllers\HoaDonController;
use App\Http\Controllers\ChungChiController;
use App\Http\Controllers\PheDuyetController;

// Định tuyến Xác thực API
Route::post('/login/nhan-vien', [AuthController::class, 'loginNhanVien']);
Route::post('/login/hoc-vien', [AuthController::class, 'loginHocVien']);
Route::post('/login/giang-vien', [AuthController::class, 'loginGiangVien']);
Route::post('/register/hoc-vien', [AuthController::class, 'registerHocVien']);
Route::post('/activate/hoc-vien', [AuthController::class, 'activateHocVien']);
Route::post('/resend-activation/hoc-vien', [AuthController::class, 'resendActivationCode']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::get('/nft/metadata/{tokenId}', [PheDuyetController::class, 'layThongTinMetadata']);
Route::get('/nft/trace/{tokenId}', [PheDuyetController::class, 'truyVetNft']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    
    // API Hồ sơ cá nhân Học viên
    Route::get('/profile', [HocVienController::class, 'getProfile']);
    Route::post('/update-profile', [HocVienController::class, 'updateProfile']);
    Route::post('/change-password', [HocVienController::class, 'changePassword']);
    Route::post('/update-wallet', [HocVienController::class, 'updateWallet']);

    // API Đăng ký khóa học & Thanh toán (Học viên)
    Route::prefix('client')->middleware('hoc_vien')->group(function () {
        Route::post('/dang-ky-khoa', [ClientKhoaHocController::class, 'dangKyKhoaHoc']);
        Route::get('/hoa-don/get-data', [ClientKhoaHocController::class, 'getDSHoaDonHocVien']);
        Route::post('/hoa-don/auto-check', [ClientKhoaHocController::class, 'autoCheckThanhToan']);
        Route::post('/hoa-don/huy-dang-ky', [ClientKhoaHocController::class, 'huyDangKyKhoa']);
        Route::get('/lich-hoc', [ClientKhoaHocController::class, 'getLichHoc']);
        Route::get('/chung-chi', [ChungChiController::class, 'getCertificatesByHocVien']);
    });

    // API dành cho Admin
    Route::prefix('admin')->middleware('nhan_vien')->group(function () {
        // Khóa học
        Route::get('/khoa-hoc/get-data', [KhoaHocController::class, 'getDataKhoaHoc']);
        Route::post('/khoa-hoc/create', [KhoaHocController::class, 'createKhoaHoc']);
        Route::put('/khoa-hoc/update/{id}', [KhoaHocController::class, 'updateKhoaHoc']);
        Route::delete('/khoa-hoc/delete/{id}', [KhoaHocController::class, 'deleteKhoaHoc']);
        Route::get('/khoa-hoc/lo-trinh/{id_khoa}', [KhoaHocController::class, 'getDataChiTietKhoaHocLoTrinh']);
        Route::get('/khoa-hoc/hoc-vien/{id}', [KhoaHocController::class, 'getHocViensDangKy']);

        // Học viên
        Route::get('/hoc-vien/get-data', [HocVienController::class, 'getDataHocVien']);
        Route::post('/hoc-vien/create', [HocVienController::class, 'createHocVien']);
        Route::put('/hoc-vien/update/{id}', [HocVienController::class, 'updateHocVien']);
        Route::delete('/hoc-vien/delete/{id}', [HocVienController::class, 'deleteHocVien']);

        // Giảng viên
        Route::get('/giang-vien/get-data', [GiangVienController::class, 'getDataGiangVien']);
        Route::post('/giang-vien/create', [GiangVienController::class, 'createGiangVien']);
        Route::put('/giang-vien/update/{id}', [GiangVienController::class, 'updateGiangVien']);
        Route::delete('/giang-vien/delete/{id}', [GiangVienController::class, 'deleteGiangVien']);

        // Nhân viên
        Route::get('/nhan-vien/get-data', [NhanVienController::class, 'getDataNhanVien']);
        Route::post('/nhan-vien/create', [NhanVienController::class, 'createNhanVien']);
        Route::put('/nhan-vien/update/{id}', [NhanVienController::class, 'updateNhanVien']);
        Route::delete('/nhan-vien/delete/{id}', [NhanVienController::class, 'deleteNhanVien']);
        Route::get('/chuc-vu/get-data', [NhanVienController::class, 'getDataChucVu']);

        // Chức vụ
        Route::get('/chuc-vus/get-data', [ChucVuController::class, 'getDataChucVu']);
        Route::post('/chuc-vus/create', [ChucVuController::class, 'createChucVu']);
        Route::put('/chuc-vus/update/{id}', [ChucVuController::class, 'updateChucVu']);
        Route::delete('/chuc-vus/delete/{id}', [ChucVuController::class, 'deleteChucVu']);
        Route::get('/chuc-vus/get-data-allowed', [ChucVuController::class, 'getDataChucVuAllowed']);
        Route::post('/chuc-vus/change-status', [ChucVuController::class, 'changeStatusChucVu']);
        Route::post('/chuc-vus/search', [ChucVuController::class, 'searchChucVu']);

        // Phân quyền
        Route::get('/phan-quyen/get-data', [PhanQuyenController::class, 'getDataPhanQuyen']);
        Route::post('/phan-quyen/create', [PhanQuyenController::class, 'createPhanQuyen']);
        Route::post('/phan-quyen/delete', [PhanQuyenController::class, 'deletePhanQuyen']);

        // Chức năng
        Route::get('/chuc-nang/get-data', [ChucNangController::class, 'getDataChucNang']);

        // Buổi học
        Route::get('/buoi-hoc/get-data', [BuoiHocController::class, 'getDataBuoiHoc']);
        Route::put('/buoi-hoc/update/{id}', [BuoiHocController::class, 'updateBuoiHoc']);

        // Hóa đơn
        Route::get('/hoa-don/get-data', [HoaDonController::class, 'getDataHoaDon']);
        Route::post('/hoa-don/search', [HoaDonController::class, 'searchHoaDon']);
        Route::post('/hoa-don/create', [HoaDonController::class, 'store']);
        Route::post('/hoa-don/update-status', [HoaDonController::class, 'updateStatus']);
        Route::put('/hoa-don/update/{id}', [HoaDonController::class, 'update']);

        Route::get('/danh-muc/get-data', [DanhMucController::class, 'getDataDanhMuc']);
        Route::post('/danh-muc/create', [DanhMucController::class, 'store']);
        Route::put('/danh-muc/update/{id}', [DanhMucController::class, 'update']);
        Route::delete('/danh-muc/delete/{id}', [DanhMucController::class, 'destroy']);
        
        // Chứng chỉ
        Route::get('/chung-chi/get-data', [ChungChiController::class, 'index']);
        Route::put('/chung-chi/update/{id}', [ChungChiController::class, 'update']);

        // Blockchain & Phê duyệt
        Route::prefix('phe-duyet')->group(function () {
            Route::get('/nft', [PheDuyetController::class, 'getListNFT']);
            Route::get('/cho-duc-nft', [PheDuyetController::class, 'getListChoDucNFT']);
            Route::get('/du-lieu', [PheDuyetController::class, 'getListData']);
            Route::post('/xu-ly-du-lieu', [PheDuyetController::class, 'handleData']);
            Route::post('/tu-choi-nft', [PheDuyetController::class, 'rejectNFT']);
            Route::get('/thong-bao-moi', [PheDuyetController::class, 'getNewNotifications']);
        });

        Route::prefix('nft')->group(function () {
            Route::get('/get-data', [PheDuyetController::class, 'danhSachNft']);
            Route::post('/handle-request', [PheDuyetController::class, 'xuLyYeuCau']);
            Route::post('/sign', [PheDuyetController::class, 'kySoNft']);
            Route::post('/mint', [PheDuyetController::class, 'ducNft']);
            Route::post('/revoke', [PheDuyetController::class, 'thuHoiNft']);
        });

        // Profile Admin
        Route::get('/profile', [NhanVienController::class, 'getProfile']);
        Route::post('/update-profile', [NhanVienController::class, 'updateProfile']);
        Route::post('/change-password', [NhanVienController::class, 'changePassword']);
        Route::post('/update-wallet', [NhanVienController::class, 'updateWallet']);
        Route::get('/dashboard/thong-ke', [NhanVienController::class, 'getDashboardStats']);

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });

    // API Giảng viên
    Route::prefix('instructor')->middleware('giang_vien')->group(function () {
        Route::get('/lich-day', [GiangVienController::class, 'getLichDay']);
        Route::get('/buoi-hoc/{id_buoi_hoc}/diem-danh', [GiangVienController::class, 'getDiemDanhBuoiHoc']);
        Route::post('/buoi-hoc/{id_buoi_hoc}/diem-danh', [GiangVienController::class, 'updateDiemDanhBuoiHoc']);
        Route::get('/chung-chi', [GiangVienController::class, 'getChungChiHocVien']);
        
        // Profile Giảng viên
        Route::get('/profile', [GiangVienController::class, 'getProfile']);
        Route::post('/update-profile', [GiangVienController::class, 'updateProfile']);
        Route::post('/change-password', [GiangVienController::class, 'changePassword']);
        Route::post('/update-wallet', [GiangVienController::class, 'updateWallet']);

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API danh cho HomePage (không yêu cầu đăng nhập)
Route::prefix('home')->group(function () {
    Route::get('/get-data-danh-muc', [HomePageController::class, 'getDataDanhMuc']);
    Route::get('/get-data-khoa-hoc', [HomePageController::class, 'getDataKhoaHoc']);
});

// API dành cho Khóa học Client
Route::prefix('course')->group(function () {
    Route::get('/chi-tiet-khoa-hoc/{id_khoa}', [ClientKhoaHocController::class, 'getChiTietKhoaHoc']);
});

