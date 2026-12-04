<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoTrinhHoc extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lo_trinh_hocs';

    protected $fillable = [
        'id_khoa_hoc',
        'ten_lo_trinh',
        'so_thu_tu_lo_trinh',
        'mo_ta',
    ];

    protected $casts = [
        'so_thu_tu_lo_trinh' => 'integer',
    ];

    /**
     * Mối quan hệ nhiều-một: Lộ trình học thuộc về một Khóa học
     */
    public function khoaHoc(): BelongsTo
    {
        return $this->belongsTo(KhoaHoc::class, 'id_khoa_hoc', 'id_khoa');
    }
}
