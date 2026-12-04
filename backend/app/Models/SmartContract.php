<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SmartContract extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'smart_contracts';

    protected $fillable = [
        'id_smart_contract',
        'ten_contract',
        'dia_chi_contract',
        'loai_contract',
        'abi',
        'trang_thai',
    ];

    public function nftVanBangs(): HasMany
    {
        return $this->hasMany(NftVanBang::class, 'id_smart_contract', 'id');
    }
}
