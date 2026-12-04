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
        Schema::table('dang_ky_khoas', function (Blueprint $table) {
            $table->dropColumn('xep_loai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dang_ky_khoas', function (Blueprint $table) {
            $table->string('xep_loai', 50)->nullable()->comment('Xếp loại kết quả học tập');
        });
    }
};
