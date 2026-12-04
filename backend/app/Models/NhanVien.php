<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NhanVien extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    // Tên bảng tương ứng
    protected $table = 'nhan_viens';

    // Thuộc tính gán hàng loạt
    protected $fillable = [
        'id_nhan_vien',
        'ho_va_ten',
        'id_chuc_vu',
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
        'id_chuc_vu' => 'integer',
    ];

    /**
     * Mối quan hệ một-một: Nhân viên có một Ví nhân viên
     */
    public function viNhanVien(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ViNhanVien::class, 'id_nhan_vien', 'id');
    }

    /**
     * Định nghĩa mối quan hệ nhiều-một: Nhân viên thuộc về một Chức vụ
     */
    public function chucVu(): BelongsTo
    {
        return $this->belongsTo(ChucVu::class, 'id_chuc_vu', 'id');
    }

    /**
     * Đăng ký event creating để sinh mã id_nhan_vien ngẫu nhiên NV_ + 8 số
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_nhan_vien)) {
                $model->id_nhan_vien = self::generateUniqueIdNhanVien();
            }
        });
    }

    /**
     * Hàm sinh mã id_nhan_vien ngẫu nhiên không trùng lặp
     */
    public static function generateUniqueIdNhanVien(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'NV_' . $randomNumber;
        } while (self::where('id_nhan_vien', $code)->exists());

        return $code;
    }
}
