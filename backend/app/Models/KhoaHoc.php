<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KhoaHoc extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'khoa_hocs';

    protected $fillable = [
        'id_khoa',
        'id_danh_muc',
        'ten_khoa',
        'id_giang_vien',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'thoi_luong',
        'so_buoi',
        'so_cho_toi_da',
        'so_cho_thuc_te',
        'gia_goc',
        'phan_tram_uu_dai',
        'mo_ta',
        'gioi_thieu_khoa_hoc',
        'hinh_anh',
        'trang_thai',
        'thu_trong_tuan',
        'gio_bat_dau',
        'gio_ket_thuc',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'date',
        'ngay_ket_thuc' => 'date',
        'trang_thai' => 'integer',
        'thoi_luong' => 'integer',
        'so_buoi' => 'integer',
        'so_cho_toi_da' => 'integer',
        'so_cho_thuc_te' => 'integer',
        'gia_goc' => 'decimal:2',
        'phan_tram_uu_dai' => 'decimal:2',
        'thu_trong_tuan' => 'array',
    ];

    /**
     * Mối quan hệ nhiều-một: Khóa học thuộc về một Danh mục (theo id_danh_muc string)
     */
    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'id_danh_muc', 'id_danh_muc');
    }

    /**
     * Mối quan hệ nhiều-một: Khóa học được giảng dạy bởi một Giảng viên
     */
    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(GiangVien::class, 'id_giang_vien', 'id');
    }

    /**
     * Mối quan hệ một-nhiều: Khóa học có nhiều Lộ trình học
     */
    public function loTrinhHocs(): HasMany
    {
        return $this->hasMany(LoTrinhHoc::class, 'id_khoa_hoc', 'id_khoa');
    }

    /**
     * Mối quan hệ một-nhiều: Khóa học có nhiều Buổi học
     */
    public function buoiHocs(): HasMany
    {
        return $this->hasMany(BuoiHoc::class, 'id_khoa_hoc', 'id_khoa');
    }

    /**
     * Boot logic model:
     * - Tự động tạo id_khoa ngẫu nhiên khi tạo mới.
     * - Kiểm tra validate ngày bắt đầu luôn nhỏ hơn ngày kết thúc trước khi lưu.
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_khoa)) {
                $model->id_khoa = self::generateUniqueIdKhoa();
            }
        });

        static::saving(function ($model) {
            if ($model->ngay_bat_dau >= $model->ngay_ket_thuc) {
                throw new \InvalidArgumentException('Ngày bắt đầu phải nhỏ hơn ngày kết thúc.');
            }
        });
    }

    /**
     * Sinh mã khóa học ngẫu nhiên KH_ + 8 số từ 0 đến 9
     */
    public static function generateUniqueIdKhoa(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'KH_' . $randomNumber;
        } while (self::where('id_khoa', $code)->exists());

        return $code;
    }
}
