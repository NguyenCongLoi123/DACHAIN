<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChungChi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'chung_chis';

    protected $fillable = [
        'id_chung_chi',
        'id_dang_ky',
        'thanh_tich',
        'is_block',
    ];

    protected $casts = [
        'is_block'  => 'integer',
    ];

    /**
     * Mối quan hệ nhiều-một: Chứng chỉ thuộc về một Đăng ký khóa học
     */
    public function dangKyKhoa(): BelongsTo
    {
        return $this->belongsTo(DangKyKhoa::class, 'id_dang_ky', 'id');
    }

    /**
     * Mối quan hệ một-nhiều: Một chứng chỉ có nhiều bản ghi NFT
     */
    public function nftVanBangs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(NftVanBang::class, 'id_chung_chi', 'id');
    }

    /**
     * Boot logic: Sinh mã id_chung_chi ngẫu nhiên CC_ + 8 số khi tạo mới
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_chung_chi)) {
                $model->id_chung_chi = self::generateUniqueIdChungChi();
            }
        });
    }

    /**
     * Sinh mã chứng chỉ ngẫu nhiên không trùng lặp
     */
    public static function generateUniqueIdChungChi(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'CC_' . $randomNumber;
        } while (self::where('id_chung_chi', $code)->exists());

        return $code;
    }
}
