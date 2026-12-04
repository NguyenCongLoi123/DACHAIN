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
        Schema::create('danh_mucs', function (Blueprint $table) {
            $table->id();
            $table->string('id_danh_muc', 20)->unique()->comment('Mã danh mục ngẫu nhiên DM_ + 8 số từ 0 đến 8');
            $table->string('ten_danh_muc', 100)->comment('Tên danh mục');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = đang hoạt động, 0 = tạm tắt');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('danh_mucs');
    }
};
