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
        Schema::create('lich_su_giao_dichs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_nft_van_bang')->constrained('nft_van_bangs')->onDelete('cascade');
            $table->unsignedBigInteger('nguoi_thuc_hien_id')->comment('ID người thực hiện giao dịch (nhân viên)');
            $table->string('hanh_dong', 100)->comment('Loại hành động: MINT, REVOKE, TRANSFER...');
            $table->string('gas_used', 100)->nullable()->comment('Lượng gas đã dùng thực tế');
            $table->string('transaction_hash', 255)->nullable()->comment('Mã hash giao dịch blockchain');
            $table->string('block_number', 100)->nullable()->comment('Số thứ tự block chứa giao dịch');
            $table->string('gas_price', 100)->nullable()->comment('Đơn giá gas giao dịch');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = thành công, 0 = thất bại');
            $table->text('loi_chi_tiet')->nullable()->comment('Chi tiết thông báo lỗi nếu có');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lich_su_giao_dichs');
    }
};
