<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NftVanBang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'nft_van_bangs';

    protected $fillable = [
        'id_nft_van_bang',
        'id_chung_chi',
        'id_smart_contract',
        'id_nhan_vien',
        'hash_du_lieu',
        'token_id',
        'token_uri',
        'is_hash_thanh_cong',
        'trang_thai',
        'chu_ky_so',
        'tx_hash_thanh_cong',
    ];

    /**
     * Boot logic to generate a unique string ID for id_nft_van_bang
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id_nft_van_bang)) {
                $model->id_nft_van_bang = self::generateUniqueIdNft();
            }
        });
    }

    public static function generateUniqueIdNft(): string
    {
        do {
            $randomNumber = '';
            for ($i = 0; $i < 8; $i++) {
                $randomNumber .= rand(0, 9);
            }
            $code = 'NFT_' . $randomNumber;
        } while (self::where('id_nft_van_bang', $code)->exists());

        return $code;
    }

    public function chungChi(): BelongsTo
    {
        return $this->belongsTo(ChungChi::class, 'id_chung_chi');
    }

    public function smartContract(): BelongsTo
    {
        return $this->belongsTo(SmartContract::class, 'id_smart_contract');
    }

    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'id_nhan_vien');
    }

    public function lichSuGiaoDichs(): HasMany
    {
        return $this->hasMany(LichSuGiaoDich::class, 'id_nft_van_bang', 'id');
    }
}
