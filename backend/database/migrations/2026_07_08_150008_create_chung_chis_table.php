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
        Schema::create('chung_chis', function (Blueprint $table) {
            $table->id();
            $table->string('id_chung_chi', 20)->unique()->comment('Mã chứng chỉ CC_ + 8 số');
            $table->foreignId('id_dang_ky')->constrained('dang_ky_khoas')->onDelete('cascade');
            $table->integer('buoi_lich')->comment('Số buổi học thực tế ghi nhận cấp chứng chỉ');
            $table->tinyInteger('is_block')->default(0)->comment('Đã đồng bộ blockchain: 0 = chưa, 1 = đã đồng bộ');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chung_chis');
    }
};
