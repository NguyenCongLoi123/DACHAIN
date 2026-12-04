<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiemDanh extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'diem_danhs';

    protected $fillable = [
        'id_buoi_hoc',
        'id_hoc_vien',
        'id_hoc_vien_code',
        'vang_mat',
    ];

    /**
     * Mối quan hệ nhiều-một: Bản ghi điểm danh thuộc về một Học viên
     */
    public function hocVien()
    {
        return $this->belongsTo(HocVien::class, 'id_hoc_vien', 'id');
    }
}
