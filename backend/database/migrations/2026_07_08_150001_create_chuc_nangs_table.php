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
        Schema::create('chuc_nangs', function (Blueprint $table) {
            $table->id();
            $table->string('id_chuc_nang', 20)->unique()->comment('Mã chức năng CN_ + 8 số');
            $table->string('ten_chuc_nang', 100)->comment('Tên chức năng');
            $table->tinyInteger('trang_thai')->default(1)->comment('Trạng thái: 1 = hoạt động, 0 = tắt');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chuc_nangs');
    }
};
