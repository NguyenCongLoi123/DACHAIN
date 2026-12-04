<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class HocVien extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    // Tên bảng tương ứng
    protected $table = 'hoc_viens';

    // Thuộc tính gán hàng loạt
    protected $fillable = [
        'id_hoc_vien',
        'ho_va_ten',
        'email',
        'mat_khau',
        'sdt',
        'dia_chi',
        'hinh_anh',
        'trang_thai',
    ];

    // Ẩn mật khẩu khi xuất ra JSON
    protected $hidden = [
        'mat_khau',
    ];

    // Ép kiểu dữ liệu
    protected $casts = [
        'trang_thai' => 'integer',
    ];

    /**
     * Đăng ký event creating để sinh mã id_hoc_vien ngẫu nhiên HV_ + 8 số
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_hoc_vien)) {
                $model->id_hoc_vien = self::generateUniqueIdHocVien();
            }
            if (empty($model->hinh_anh)) {
                $model->hinh_anh = 'https://res.cloudinary.com/ddfdxbq6l/image/upload/v1781291768/z7928591892339_1c1be54077b44c93b926d177369acefb_einavs.jpg';
            }
        });
    }

    /**
     * Hàm sinh mã id_hoc_vien ngẫu nhiên không trùng lặp
     */
    public static function generateUniqueIdHocVien(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'HV_' . $randomNumber;
        } while (self::where('id_hoc_vien', $code)->exists());

        return $code;
    }

    /**
     * Mối quan hệ một-một: Học viên có một Ví học viên
     */
    public function viHocVien(): HasOne
    {
        return $this->hasOne(ViHocVien::class, 'id_hoc_vien', 'id');
    }

    /**
     * Mối quan hệ một-nhiều gián tiếp: Học viên có nhiều Chứng chỉ qua Đăng ký khóa học
     */
    public function chungChis(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(
            ChungChi::class,
            DangKyKhoa::class,
            'id_hoc_vien', // Khóa ngoại trên bảng DangKyKhoa
            'id_dang_ky',  // Khóa ngoại trên bảng ChungChi
            'id',          // Khóa nội trên bảng HocVien
            'id'           // Khóa nội trên bảng DangKyKhoa
        );
    }
}
