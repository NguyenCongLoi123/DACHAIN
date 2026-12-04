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
        Schema::create('khoa_hocs', function (Blueprint $table) {
            $table->id();
            $table->string('id_khoa', 20)->unique()->comment('Mã khóa học ngẫu nhiên KH_ + 8 số');
            $table->string('id_danh_muc', 20)->comment('Mã danh mục liên kết danh_mucs.id_danh_muc (Quan hệ 1-N)');
            $table->foreign('id_danh_muc')->references('id_danh_muc')->on('danh_mucs')->onDelete('cascade');
            $table->string('ten_khoa', 150)->comment('Tên khóa học');
            $table->foreignId('id_giang_vien')->constrained('giang_viens')->onDelete('cascade')->comment('ID giảng viên liên kết giang_viens.id (Quan hệ 1-N)');
            $table->date('ngay_bat_dau')->comment('Ngày bắt đầu khóa học');
            $table->date('ngay_ket_thuc')->comment('Ngày kết thúc khóa học');
            $table->integer('thoi_luong')->comment('Thời lượng khóa học (số tháng)');
            $table->integer('so_buoi')->comment('Tổng số buổi học của khóa');
            $table->integer('so_cho_toi_da')->comment('Số chỗ tối đa của lớp học');
            $table->integer('so_cho_thuc_te')->default(0)->comment('Số chỗ học viên có thể đăng ký');
            $table->decimal('gia_goc', 12, 2)->comment('Giá gốc khóa học');
            $table->decimal('phan_tram_uu_dai', 5, 2)->default(0)->comment('Phần trăm ưu đãi');
            $table->text('mo_ta')->nullable()->comment('Mô tả khóa học');
            $table->text('gioi_thieu_khoa_hoc')->nullable()->comment('Thông tin giới thiệu chi tiết khóa học');
            $table->string('hinh_anh', 255)->nullable()->comment('Đường dẫn ảnh khóa học');
            $table->tinyInteger('trang_thai')->default(2)->comment('Trạng thái: 0 = tạm dừng, 1 = hoạt động, 2 = sắp bắt đầu, 3 = hoàn thành');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khoa_hocs');
    }
};
