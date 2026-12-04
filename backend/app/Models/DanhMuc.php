<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DanhMuc extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'danh_mucs';

    protected $fillable = [
        'id_danh_muc',
        'ten_danh_muc',
        'trang_thai',
    ];

    protected $casts = [
        'trang_thai' => 'integer',
    ];

    /**
     * Đăng ký event creating tự động sinh mã id_danh_muc
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_danh_muc)) {
                $model->id_danh_muc = self::generateUniqueIdDanhMuc();
            }
        });
    }

    /**
     * Sinh mã ngẫu nhiên DM_ + 8 chữ số từ 0 đến 8
     */
    public static function generateUniqueIdDanhMuc(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 8); // Chỉ chọn từ 0 đến 8
            }
            $code = 'DM_' . $randomNumber;
        } while (self::where('id_danh_muc', $code)->exists());

        return $code;
    }
}
