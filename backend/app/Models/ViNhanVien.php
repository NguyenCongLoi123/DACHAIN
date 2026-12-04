<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ViNhanVien extends Model
{
    use HasFactory;

    protected $table = 'vi_nhan_viens';

    protected $fillable = [
        'id_nhan_vien',
        'dia_chi_vi',
        'trang_thai',
    ];

    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'id_nhan_vien', 'id');
    }
}
