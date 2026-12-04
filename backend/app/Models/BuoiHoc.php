<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuoiHoc extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'buoi_hocs';

    protected $fillable = [
        'id_buoi_hoc',
        'id_khoa_hoc',
        'ngay_hoc',
        'so_buoi',
        'gio_bat_dau',
        'gio_ket_thuc',
        'trang_thai',
    ];

    protected $casts = [
        'ngay_hoc' => 'date',
        'so_buoi' => 'integer',
        'trang_thai' => 'integer',
    ];

    /**
     * Mối quan hệ nhiều-một: Buổi học thuộc về một Khóa học
     */
    public function khoaHoc(): BelongsTo
    {
        return $this->belongsTo(KhoaHoc::class, 'id_khoa_hoc', 'id_khoa');
    }

    /**
     * Boot logic:
     * - Tự động tạo id_buoi_hoc khi tạo mới.
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_buoi_hoc)) {
                $model->id_buoi_hoc = self::generateUniqueIdBuoiHoc();
            }
        });
    }

    /**
     * Sinh mã buổi học ngẫu nhiên BH_ + 8 số từ 0 đến 9
     */
    public static function generateUniqueIdBuoiHoc(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'BH_' . $randomNumber;
        } while (self::where('id_buoi_hoc', $code)->exists());

        return $code;
    }
}
