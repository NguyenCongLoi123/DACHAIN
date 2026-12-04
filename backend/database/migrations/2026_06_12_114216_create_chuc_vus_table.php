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
        Schema::create('chuc_vus', function (Blueprint $table) {
            $table->id(); // Khóa chính tự tăng
            $table->string('id_chuc_vu', 20)->unique()->comment('Mã chức vụ ngẫu nhiên CV_ + 8 số');
            $table->string('ten_chuc_vu', 100)->comment('Tên chức vụ');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = hoạt động, 0 = bảo trì');
            $table->timestamps();
            $table->softDeletes(); // Hỗ trợ Soft Delete theo quy chuẩn dự án
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chuc_vus');
    }
};
