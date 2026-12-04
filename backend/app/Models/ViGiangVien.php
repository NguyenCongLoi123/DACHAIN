<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ViGiangVien extends Model
{
    use HasFactory;

    protected $table = 'vi_giang_viens';

    protected $fillable = [
        'id_giang_vien',
        'dia_chi_vi',
        'trang_thai',
    ];

    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(GiangVien::class, 'id_giang_vien', 'id');
    }
}
