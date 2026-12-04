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
        Schema::create('thanh_toans', function (Blueprint $table) {
            $table->id();
            $table->string('id_thanh_toan', 20)->unique()->comment('Mã thanh toán TT_ + 8 số');
            $table->foreignId('id_dang_ky')->constrained('dang_ky_khoas')->onDelete('cascade');
            $table->date('ngay_thanh_toan')->comment('Ngày thực hiện thanh toán');
            $table->decimal('so_tien', 12, 2)->comment('Số tiền đã trả');
            $table->integer('so_buoi')->comment('Số buổi được mua');
            $table->integer('so_cho_toi_da')->nullable()->comment('Số chỗ tối đa tại thời điểm mua');
            $table->integer('so_cho_thuc_te')->nullable()->comment('Số chỗ thực tế tại thời điểm mua');
            $table->decimal('gia_goc', 12, 2)->comment('Giá gốc khóa học');
            $table->decimal('phan_tram_uu_dai', 5, 2)->default(0)->comment('Phần trăm ưu đãi');
            $table->text('mo_ta_ngan')->nullable()->comment('Mô tả ngắn cho hóa đơn');
            $table->decimal('gia_khau_khoa_hoc', 12, 2)->nullable()->comment('Giá sau khấu trừ/ưu đãi');
            $table->string('hinh_anh', 255)->nullable()->comment('Ảnh hóa đơn/minh chứng chuyển khoản');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = thành công, 0 = đang chờ duyệt, 2 = thất bại/hủy');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thanh_toans');
    }
};
