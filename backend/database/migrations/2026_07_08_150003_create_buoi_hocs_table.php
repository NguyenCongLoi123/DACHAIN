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
        Schema::create('buoi_hocs', function (Blueprint $table) {
            $table->id();
            $table->string('id_buoi_hoc', 20)->unique()->comment('Mã buổi học BH_ + 8 số');
            $table->string('id_khoa_hoc', 20)->comment('Mã khóa học liên kết khoa_hocs.id_khoa');
            $table->foreign('id_khoa_hoc')->references('id_khoa')->on('khoa_hocs')->onDelete('cascade');
            $table->date('ngay_hoc')->comment('Ngày diễn ra buổi học');
            $table->integer('so_buoi')->comment('Buổi thứ mấy trong khóa');
            $table->time('gio_bat_dau')->comment('Giờ bắt đầu buổi học');
            $table->time('gio_ket_thuc')->comment('Giờ kết thúc buổi học');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = hoạt động, 0 = hủy');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buoi_hocs');
    }
};
