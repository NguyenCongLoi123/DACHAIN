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
        Schema::table('hoc_viens', function (Blueprint $table) {
            $table->string('ma_kich_hoat', 10)->nullable()->after('trang_thai')->comment('Mã kích hoạt tài khoản gửi qua email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hoc_viens', function (Blueprint $table) {
            $table->dropColumn('ma_kich_hoat');
        });
    }
};
