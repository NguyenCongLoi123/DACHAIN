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
        Schema::create('nhan_viens', function (Blueprint $table) {
            $table->id();
            $table->string('id_nhan_vien', 20)->unique()->comment('Mã nhân viên ngẫu nhiên NV_ + 8 số');
            $table->string('ho_va_ten', 100)->comment('Họ và tên nhân viên');
            $table->foreignId('id_chuc_vu')->constrained('chuc_vus')->onDelete('cascade')->comment('Khóa ngoại liên kết bảng chức vụ');
            $table->string('email')->unique()->comment('Email nhân viên');
            $table->string('mat_khau')->comment('Mật khẩu mã hóa bcrypt');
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
        Schema::dropIfExists('nhan_viens');
    }
};
