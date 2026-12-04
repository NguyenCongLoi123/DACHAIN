<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChucNang extends Model
{
    use SoftDeletes;

    protected $table = 'chuc_nangs';

    protected $fillable = [
        'id_chuc_nang',
        'ten_chuc_nang',
        'trang_thai',
    ];

    protected $casts = [
        'trang_thai' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_chuc_nang)) {
                $model->id_chuc_nang = self::generateUniqueIdChucNang();
            }
        });
    }

    public static function generateUniqueIdChucNang(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'CN_' . $randomNumber;
        } while (self::where('id_chuc_nang', $code)->exists());

        return $code;
    }
}
