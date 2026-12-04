<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ViHocVien extends Model
{
    use HasFactory;

    protected $table = 'vi_hoc_viens';

    protected $fillable = [
        'id_hoc_vien',
        'dia_chi_vi',
        'trang_thai',
    ];

    public function hocVien(): BelongsTo
    {
        return $this->belongsTo(HocVien::class, 'id_hoc_vien', 'id');
    }
}
