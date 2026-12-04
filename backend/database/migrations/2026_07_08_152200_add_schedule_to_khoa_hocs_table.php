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
        Schema::table('khoa_hocs', function (Blueprint $table) {
            $table->string('thu_trong_tuan', 255)->nullable()->comment('Mảng các thứ trong tuần, ví dụ: [2,4,6]');
            $table->time('gio_bat_dau')->nullable()->comment('Giờ bắt đầu học');
            $table->time('gio_ket_thuc')->nullable()->comment('Giờ kết thúc học');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khoa_hocs', function (Blueprint $table) {
            $table->dropColumn(['thu_trong_tuan', 'gio_bat_dau', 'gio_ket_thuc']);
        });
    }
};
