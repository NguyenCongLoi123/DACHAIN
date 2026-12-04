<?php

namespace App\Http\Controllers;

use App\Models\NhanVien;
use App\Models\HocVien;
use App\Models\GiangVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * Đăng nhập cho Nhân viên
     */
    public function loginNhanVien(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'mat_khau' => 'required',
        ]);

        $nhanVien = NhanVien::where('email', $request->email)->first();

        if (!$nhanVien || !Hash::check($request->mat_khau, $nhanVien->mat_khau)) {
            return response()->json([
                'status' => false,
                'message' => 'Email hoặc mật khẩu không chính xác.'
            ]);
        }

        if ($nhanVien->trang_thai == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản nhân viên của bạn đã bị khóa hoặc tạm ngừng.'
            ]);
        }

        if ($nhanVien->chucVu && $nhanVien->chucVu->trang_thai == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Chức vụ đang được bảo trì, vui lòng đăng nhập lại sau.'
            ]);
        }

        $token = $nhanVien->createToken('nhan_vien_token', ['nhan_vien'])->plainTextToken;

        $nhanVien->load(['chucVu.chucNangs']);
        $userData = $nhanVien->toArray();
        
        $userData['list_quyens'] = $nhanVien->chucVu ? $nhanVien->chucVu->chucNangs->pluck('id')->toArray() : [];

        return response()->json([
            'status' => true,
            'message' => 'Đăng nhập nhân viên thành công.',
            'data' => [
                'user' => $userData,
                'token' => $token,
                'role' => 'staff'
            ]
        ]);
    }

    /**
     * Đăng nhập cho Học viên
     */
    public function loginHocVien(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'mat_khau' => 'required',
        ]);

        $hocVien = HocVien::where('email', $request->email)->first();

        if (!$hocVien || !Hash::check($request->mat_khau, $hocVien->mat_khau)) {
            return response()->json([
                'status' => false,
                'message' => 'Email hoặc mật khẩu không chính xác.'
            ]);
        }

        // Trường hợp tài khoản bị khóa
        if ($hocVien->trang_thai == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ với ban quản trị.'
            ]);
        }

        // Trường hợp tài khoản chưa được kích hoạt
        if ($hocVien->trang_thai == 2) {
            $tokenKichHoat = \Illuminate\Support\Str::random(60);
            \Illuminate\Support\Facades\DB::table('account_activation_tokens')->updateOrInsert(
                ['email' => $hocVien->email],
                ['token' => $tokenKichHoat, 'created_at' => now()]
            );

            try {
                Mail::to($hocVien->email)->send(new \App\Mail\ActivationMail($tokenKichHoat, $hocVien->email));
            } catch (\Exception $e) {
                logger()->error('Lỗi gửi mail kích hoạt khi đăng nhập: ' . $e->getMessage());
            }

            return response()->json([
                'status' => false,
                'is_active' => false,
                'message' => 'Tài khoản chưa được kích hoạt. Một mã kích hoạt mới đã được gửi tới email của bạn.',
                'email' => $hocVien->email
            ]);
        }

        $token = $hocVien->createToken('hoc_vien_token', ['hoc_vien'])->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Đăng nhập học viên thành công.',
            'data' => [
                'user' => $hocVien->load('viHocVien'),
                'token' => $token,
                'role' => 'student'
            ]
        ]);
    }

    /**
     * Đăng nhập cho Giảng viên
     */
    public function loginGiangVien(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'mat_khau' => 'required',
        ]);

        $giangVien = GiangVien::where('email', $request->email)->first();

        if (!$giangVien || !Hash::check($request->mat_khau, $giangVien->mat_khau)) {
            return response()->json([
                'status' => false,
                'message' => 'Email hoặc mật khẩu không chính xác.'
            ]);
        }

        if ($giangVien->trang_thai == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản giảng viên của bạn đã bị khóa hoặc tạm ngừng.'
            ]);
        }

        $token = $giangVien->createToken('giang_vien_token', ['giang_vien'])->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Đăng nhập giảng viên thành công.',
            'data' => [
                'user' => $giangVien,
                'token' => $token,
                'role' => 'instructor'
            ]
        ]);
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Đăng xuất thành công.'
        ]);
    }

    /**
     * Đăng xuất khỏi tất cả các thiết bị
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Đăng xuất khỏi tất cả các thiết bị thành công.'
        ]);
    }

    /**
     * Đăng ký tài khoản cho Học viên
     */
    public function registerHocVien(Request $request): JsonResponse
    {
        $request->validate([
            'ho_va_ten' => 'required|string|max:100',
            'email' => 'required|email:rfc,dns',
            'sdt' => 'required|string|size:10',
            'dia_chi' => 'required|string|max:255',
            'mat_khau' => 'required|string|min:6',
        ]);

        $tokenKichHoat = \Illuminate\Support\Str::random(60);

        // Kiểm tra xem email đã tồn tại chưa
        $existing = HocVien::where('email', $request->email)->first();
        if ($existing) {
            if ($existing->trang_thai == 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email này đã được đăng ký và kích hoạt từ trước.'
                ], 400);
            }
            
            // Nếu chưa kích hoạt, cho phép cập nhật thông tin và cấp lại mã kích hoạt mới
            $existing->update([
                'ho_va_ten' => $request->ho_va_ten,
                'sdt' => $request->sdt,
                'dia_chi' => $request->dia_chi,
                'mat_khau' => Hash::make($request->mat_khau),
                'trang_thai' => 2,
                'hinh_anh' => 'https://res.cloudinary.com/ddfdxbq6l/image/upload/v1781291768/z7928591892339_1c1be54077b44c93b926d177369acefb_einavs.jpg',
            ]);
        } else {
            // Tạo mới ở trạng thái chưa kích hoạt (trang_thai = 2)
            HocVien::create([
                'ho_va_ten' => $request->ho_va_ten,
                'email' => $request->email,
                'sdt' => $request->sdt,
                'dia_chi' => $request->dia_chi,
                'mat_khau' => Hash::make($request->mat_khau),
                'trang_thai' => 2,
                'hinh_anh' => 'https://res.cloudinary.com/ddfdxbq6l/image/upload/v1781291768/z7928591892339_1c1be54077b44c93b926d177369acefb_einavs.jpg',
            ]);
        }

        // Lưu token kích hoạt tài khoản
        \Illuminate\Support\Facades\DB::table('account_activation_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $tokenKichHoat, 'created_at' => now()]
        );

        // Gửi mã kích hoạt qua mail (Lưu vào log trong môi trường dev)
        try {
            Mail::to($request->email)->send(new \App\Mail\ActivationMail($tokenKichHoat, $request->email));
        } catch (\Exception $e) {
            logger()->error('Lỗi gửi mail kích hoạt: ' . $e->getMessage());
        }

        return response()->json([
            'status' => true,
            'message' => 'Đăng ký thông tin thành công. Vui lòng kiểm tra email để nhận mã kích hoạt tài khoản.'
        ]);
    }

    /**
     * Kích hoạt tài khoản Học viên
     */
    public function activateHocVien(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $activation = \Illuminate\Support\Facades\DB::table('account_activation_tokens')
            ->where('token', $request->token)
            ->first();

        if (!$activation) {
            return response()->json([
                'status' => false,
                'message' => 'Đường dẫn kích hoạt không hợp lệ, đã hết hạn hoặc đã được sử dụng.'
            ], 400);
        }

        // Kiểm tra mã kích hoạt đã hết hạn (quá 60 phút kể từ lúc sinh mã gần nhất)
        if (\Carbon\Carbon::parse($activation->created_at)->addMinutes(60)->isPast()) {
            return response()->json([
                'status' => false,
                'message' => 'Đường dẫn kích hoạt đã hết hạn (quá 60 phút). Vui lòng yêu cầu gửi lại.'
            ], 400);
        }

        $hocVien = HocVien::where('email', $activation->email)->first();

        if (!$hocVien) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản học viên không tồn tại.'
            ], 404);
        }

        // Kích hoạt tài khoản
        $hocVien->update([
            'trang_thai' => 1,
        ]);

        // Xóa token kích hoạt đã sử dụng
        \Illuminate\Support\Facades\DB::table('account_activation_tokens')
            ->where('email', $activation->email)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Kích hoạt tài khoản thành công! Bây giờ bạn có thể đăng nhập.'
        ]);
    }

    /**
     * Gửi lại mã kích hoạt cho Học viên
     */
    public function resendActivationCode(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $hocVien = HocVien::where('email', $request->email)->first();

        if (!$hocVien) {
            return response()->json([
                'status' => false,
                'message' => 'Email không tồn tại trong hệ thống.'
            ], 404);
        }

        if ($hocVien->trang_thai == 1) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản này đã được kích hoạt trước đó.'
            ], 400);
        }

        $tokenKichHoat = \Illuminate\Support\Str::random(60);

        // Lưu token kích hoạt mới
        \Illuminate\Support\Facades\DB::table('account_activation_tokens')->updateOrInsert(
            ['email' => $hocVien->email],
            ['token' => $tokenKichHoat, 'created_at' => now()]
        );

        // Gửi lại mail
        try {
            Mail::to($hocVien->email)->send(new \App\Mail\ActivationMail($tokenKichHoat, $hocVien->email));
        } catch (\Exception $e) {
            logger()->error('Lỗi gửi lại mail kích hoạt: ' . $e->getMessage());
        }

        return response()->json([
            'status' => true,
            'message' => 'Gửi lại email kích hoạt thành công. Vui lòng kiểm tra hộp thư của bạn.'
        ]);
    }

    /**
     * Yêu cầu khôi phục mật khẩu
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|string|in:admin,giang_vien,hoc_vien',
        ]);

        $email = $request->email;
        $role = $request->role;
        $user = null;

        if ($role === 'admin') {
            $user = NhanVien::where('email', $email)->first();
        } else if ($role === 'giang_vien') {
            $user = GiangVien::where('email', $email)->first();
        } else {
            $user = HocVien::where('email', $email)->first();
        }

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email không tồn tại trong hệ thống với vai trò này.'
            ], 404);
        }

        // Tạo token ngẫu nhiên
        $token = \Illuminate\Support\Str::random(60);

        // Lưu vào bảng password_reset_tokens
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => $token, 'created_at' => now()]
        );

        // Gửi mail khôi phục mật khẩu
        try {
            Mail::to($email)->send(new \App\Mail\ResetPasswordMail($token, $role, $email));
        } catch (\Exception $e) {
            logger()->error('Lỗi gửi mail khôi phục mật khẩu: ' . $e->getMessage());
        }

        return response()->json([
            'status' => true,
            'message' => 'Đường dẫn khôi phục mật khẩu đã được gửi tới email của bạn.'
        ]);
    }

    /**
     * Thực hiện đặt lại mật khẩu mới
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string',
            'role' => 'required|string|in:admin,giang_vien,hoc_vien',
            'mat_khau' => 'required|string|min:6',
        ]);

        $token = $request->token;
        $role = $request->role;
        $matKhau = $request->mat_khau;

        $reset = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('token', $token)
            ->first();

        if (!$reset) {
            return response()->json([
                'status' => false,
                'message' => 'Đường dẫn khôi phục mật khẩu không hợp lệ, đã hết hạn hoặc đã được sử dụng.'
            ], 400);
        }

        // Kiểm tra hết hạn trong vòng 60 phút
        if (\Carbon\Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            return response()->json([
                'status' => false,
                'message' => 'Đường dẫn khôi phục mật khẩu đã hết hạn (quá 60 phút). Vui lòng yêu cầu lại.'
            ], 400);
        }

        // Cập nhật mật khẩu cho vai trò tương ứng
        $user = null;
        if ($role === 'admin') {
            $user = NhanVien::where('email', $reset->email)->first();
        } else if ($role === 'giang_vien') {
            $user = GiangVien::where('email', $reset->email)->first();
        } else {
            $user = HocVien::where('email', $reset->email)->first();
        }

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản không tồn tại.'
            ], 404);
        }

        // Cập nhật mật khẩu
        $user->update([
            'mat_khau' => Hash::make($matKhau)
        ]);

        // Xóa token đã sử dụng
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $reset->email)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Đặt lại mật khẩu thành công! Bây giờ bạn có thể đăng nhập.'
        ]);
    }
}
