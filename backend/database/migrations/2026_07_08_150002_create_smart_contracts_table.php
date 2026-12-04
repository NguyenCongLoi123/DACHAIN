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
        Schema::create('smart_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('id_smart_contract', 20)->unique()->comment('Mã smart contract');
            $table->string('ten_contract', 150)->comment('Tên hợp đồng thông minh');
            $table->string('dia_chi_contract', 255)->comment('Địa chỉ contract on-chain');
            $table->string('loai_contract', 100)->comment('Loại contract');
            $table->longText('abi')->nullable()->comment('ABI JSON của contract');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = hoạt động, 0 = tắt');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_contracts');
    }
};
