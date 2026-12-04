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
        Schema::create('lo_trinh_hocs', function (Blueprint $table) {
            $table->id();
            $table->string('id_khoa_hoc', 20)->comment('Mã khóa học liên kết khoa_hocs.id_khoa (Quan hệ 1-N)');
            $table->foreign('id_khoa_hoc')->references('id_khoa')->on('khoa_hocs')->onDelete('cascade');
            $table->string('ten_lo_trinh', 255)->comment('Tên của lộ trình học');
            $table->integer('so_thu_tu_lo_trinh')->comment('Số thứ tự lộ trình');
            $table->text('mo_ta')->nullable()->comment('Mô tả lộ trình học');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lo_trinh_hocs');
    }
};
