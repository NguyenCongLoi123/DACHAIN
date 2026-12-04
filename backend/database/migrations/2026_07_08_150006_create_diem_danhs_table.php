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
        Schema::create('diem_danhs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_buoi_hoc')->constrained('buoi_hocs')->onDelete('cascade');
            $table->foreignId('id_hoc_vien')->constrained('hoc_viens')->onDelete('cascade');
            $table->string('id_hoc_vien_code', 20)->comment('Mã học viên dạng HV_ + 8 số');
            $table->foreign('id_hoc_vien_code')->references('id_hoc_vien')->on('hoc_viens')->onDelete('cascade');
            $table->tinyInteger('vang_mat')->default(0)->comment('Điểm danh: 0 = có mặt, 1 = vắng mặt');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diem_danhs');
    }
};
