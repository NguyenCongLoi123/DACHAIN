<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DangKyKhoa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dang_ky_khoas';

    protected $fillable = [
        'id_dang_ky',
        'id_hoc_vien',
        'id_khoa',
        'ngay_dang_ky',
        'hoc_chi_ap_dung',
        'so_buoi_da_hoc',
        'ly_do_di_hoc',
        'trang_thai',
    ];

    /**
     * Mối quan hệ nhiều-một: Đăng ký thuộc về một Học viên
     */
    public function hocVien(): BelongsTo
    {
        return $this->belongsTo(HocVien::class, 'id_hoc_vien', 'id');
    }

    /**
     * Mối quan hệ nhiều-một: Đăng ký thuộc về một Khóa học
     */
    public function khoaHoc(): BelongsTo
    {
        return $this->belongsTo(KhoaHoc::class, 'id_khoa', 'id_khoa');
    }

    /**
     * Mối quan hệ một-nhiều: Một đăng ký có thể có nhiều giao dịch/hóa đơn
     */
    public function thanhToans(): HasMany
    {
        return $this->hasMany(HoaDon::class, 'id_dang_ky', 'id');
    }

    /**
     * Mối quan hệ một-một: Đăng ký có chứng chỉ cấp khi hoàn thành khóa học
     */
    public function chungChi(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ChungChi::class, 'id_dang_ky', 'id');
    }

    /**
     * Boot logic: Sinh mã id_dang_ky ngẫu nhiên khi tạo mới
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_dang_ky)) {
                $model->id_dang_ky = self::generateUniqueIdDangKy();
            }
        });
    }

    /**
     * Sinh mã đăng ký khóa học ngẫu nhiên DK_ + 8 số
     */
    public static function generateUniqueIdDangKy(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'DK_' . $randomNumber;
        } while (self::where('id_dang_ky', $code)->exists());

        return $code;
    }
}
