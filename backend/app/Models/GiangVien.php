<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class GiangVien extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    // Tên bảng tương ứng
    protected $table = 'giang_viens';

    // Thuộc tính gán hàng loạt
    protected $fillable = [
        'id_giang_vien',
        'ho_va_ten',
        'email',
        'mat_khau',
        'kinh_nghiem',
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
        'kinh_nghiem' => 'integer',
    ];

    /**
     * Mối quan hệ một-một: Giảng viên có một Ví giảng viên
     */
    public function viGiangVien(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ViGiangVien::class, 'id_giang_vien', 'id');
    }

    /**
     * Đăng ký event creating để sinh mã id_giang_vien ngẫu nhiên GV_ + 8 số
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_giang_vien)) {
                $model->id_giang_vien = self::generateUniqueIdGiangVien();
            }
        });
    }

    /**
     * Hàm sinh mã id_giang_vien ngẫu nhiên không trùng lặp
     */
    public static function generateUniqueIdGiangVien(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'GV_' . $randomNumber;
        } while (self::where('id_giang_vien', $code)->exists());

        return $code;
    }
}
