<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class HoaDon extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'thanh_toans';

    protected $fillable = [
        'id_thanh_toan',
        'id_dang_ky',
        'ngay_thanh_toan',
        'so_tien',
        'so_buoi',
        'so_cho_toi_da',
        'so_cho_thuc_te',
        'gia_goc',
        'phan_tram_uu_dai',
        'mo_ta_ngan',
        'gia_khau_khoa_hoc',
        'hinh_anh',
        'trang_thai',
    ];
}
