<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nft_van_bangs', function (Blueprint $table) {
            $table->id();
            $table->string('id_nft_van_bang', 20)->unique()->comment('Mã NFT văn bằng');
            $table->foreignId('id_chung_chi')->constrained('chung_chis')->onDelete('cascade');
            $table->foreignId('id_smart_contract')->constrained('smart_contracts')->onDelete('cascade');
            $table->foreignId('id_nhan_vien')->constrained('nhan_viens')->onDelete('cascade');
            $table->string('hash_du_lieu', 255)->nullable()->comment('Hash dữ liệu văn bằng lưu trữ');
            $table->string('token_id', 100)->nullable()->comment('Token ID on-chain');
            $table->string('token_uri', 255)->nullable()->comment('URI token trỏ tới metadata');
            $table->tinyInteger('is_hash_thanh_cong')->default(0)->comment('Đồng bộ IPFS/blockchain: 0 = chưa, 1 = rồi');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = hợp lệ, 0 = bị thu hồi/hủy');
            $table->text('chu_ky_so')->nullable()->comment('Chữ ký số xác thực');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nft_van_bangs');
    }
};
