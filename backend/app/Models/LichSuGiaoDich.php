<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuGiaoDich extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lich_su_giao_dichs';

    protected $fillable = [
        'id_nft_van_bang',
        'nguoi_thuc_hien_id',
        'hanh_dong',
        'gas_used',
        'transaction_hash',
        'block_number',
        'gas_price',
        'trang_thai',
        'loi_chi_tiet',
    ];

    public function nftVanBang(): BelongsTo
    {
        return $this->belongsTo(NftVanBang::class, 'id_nft_van_bang');
    }

    public function nguoiThucHien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'nguoi_thuc_hien_id');
    }
}
