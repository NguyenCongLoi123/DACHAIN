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
        Schema::table('chung_chis', function (Blueprint $table) {
            $table->dropColumn('buoi_lich');
            $table->string('thanh_tich', 50)->nullable()->after('id_dang_ky')->comment('Thành tích học tập: Xuất Sắc, Giỏi, Tốt, Khá, Trung Bình, null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chung_chis', function (Blueprint $table) {
            $table->dropColumn('thanh_tich');
            $table->integer('buoi_lich')->comment('Số buổi học thực tế ghi nhận cấp chứng chỉ')->after('id_dang_ky');
        });
    }
};
