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
        Schema::create('giang_viens', function (Blueprint $table) {
            $table->id();
            $table->string('id_giang_vien', 20)->unique()->comment('Mã giảng viên ngẫu nhiên GV_ + 8 số');
            $table->string('ho_va_ten', 100)->comment('Họ và tên giảng viên');
            $table->string('email')->unique()->comment('Email giảng viên');
            $table->string('mat_khau')->comment('Mật khẩu mã hóa bcrypt');
            $table->integer('kinh_nghiem')->default(0)->comment('Kinh nghiệm giảng dạy (năm)');
            $table->string('sdt', 10)->comment('Số điện thoại 10 số');
            $table->string('dia_chi', 255)->comment('Địa chỉ liên hệ');
            $table->string('hinh_anh', 255)->nullable()->comment('Đường dẫn ảnh đại diện');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = đang làm việc, 0 = tạm nghỉ');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('giang_viens');
    }
};
