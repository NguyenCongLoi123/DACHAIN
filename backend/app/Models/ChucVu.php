<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChucVu extends Model
{
    use HasFactory, SoftDeletes;

    // Chỉ định tên bảng tương ứng trong DB
    protected $table = 'chuc_vus';

    // Các thuộc tính có thể gán hàng loạt (Mass Assignment)
    protected $fillable = [
        'id_chuc_vu',
        'ten_chuc_vu',
        'trang_thai',
    ];

    // Ép kiểu dữ liệu cho trường trang_thai
    protected $casts = [
        'trang_thai' => 'integer',
    ];

    /**
     * Boot function của model. Tự động tạo id_chuc_vu khi tạo mới bản ghi nếu chưa được gán.
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_chuc_vu)) {
                $model->id_chuc_vu = self::generateUniqueIdChucVu();
            }
        });
    }

    /**
     * Hàm sinh mã id_chuc_vu ngẫu nhiên có định dạng CV_ + 8 số ngẫu nhiên
     */
    public static function generateUniqueIdChucVu(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'CV_' . $randomNumber;
        } while (self::where('id_chuc_vu', $code)->exists());

        return $code;
    }

    /**
     * Mối quan hệ một-nhiều: Một chức vụ có nhiều nhân viên
     */
    public function nhanViens()
    {
        return $this->hasMany(NhanVien::class, 'id_chuc_vu', 'id');
    }

    /**
     * Mối quan hệ nhiều-nhiều: Một chức vụ có nhiều chức năng (quyền hạn) qua bảng phan_quyens
     */
    public function chucNangs()
    {
        return $this->belongsToMany(ChucNang::class, 'phan_quyens', 'id_chuc_vu', 'id_chuc_nang');
    }
}
