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
        Schema::create('hoc_viens', function (Blueprint $table) {
            $table->id();
            $table->string('id_hoc_vien', 20)->unique()->comment('Mã học viên ngẫu nhiên HV_ + 8 số');
            $table->string('ho_va_ten', 100)->comment('Họ và tên học viên');
            $table->string('email')->unique()->comment('Email học viên');
            $table->string('mat_khau')->comment('Mật khẩu mã hóa bcrypt');
            $table->string('sdt', 10)->comment('Số điện thoại 10 số');
            $table->string('dia_chi', 255)->comment('Địa chỉ liên hệ');
            $table->string('hinh_anh', 255)->nullable()->comment('Đường dẫn ảnh đại diện');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = đang học, 0 = khóa tài khoản, 2 = Chưa Kích Hoạt');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoc_viens');
    }
};
