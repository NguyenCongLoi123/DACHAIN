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
        Schema::create('dang_ky_khoas', function (Blueprint $table) {
            $table->id();
            $table->string('id_dang_ky', 20)->unique()->comment('Mã đăng ký DK_ + 8 số');
            $table->foreignId('id_hoc_vien')->constrained('hoc_viens')->onDelete('cascade');
            $table->string('id_khoa', 20)->comment('Mã khóa học liên kết khoa_hocs.id_khoa');
            $table->foreign('id_khoa')->references('id_khoa')->on('khoa_hocs')->onDelete('cascade');
            $table->date('ngay_dang_ky')->comment('Ngày đăng ký học');
            $table->integer('hoc_chi_ap_dung')->default(0)->comment('Học phí áp dụng thực tế');
            $table->integer('so_buoi_da_hoc')->default(0)->comment('Số buổi đã tham gia học');
            $table->string('xep_loai', 50)->nullable()->comment('Xếp loại kết quả học tập');
            $table->text('ly_do_di_hoc')->nullable()->comment('Lý do học viên đi học');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = đang học, 0 = hủy học, 2 = hoàn thành');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dang_ky_khoas');
    }
};
