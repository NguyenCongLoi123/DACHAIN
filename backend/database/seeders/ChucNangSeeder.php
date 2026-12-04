<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ChucNang;

class ChucNangSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('chuc_nangs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $chucNangs = [
            ['id' => 1, 'ten_chuc_nang' => 'Quản lý tài khoản admin'],
            ['id' => 2, 'ten_chuc_nang' => 'Quản lý chức vụ'],
            ['id' => 3, 'ten_chuc_nang' => 'Quản lý phân quyền'],
            ['id' => 4, 'ten_chuc_nang' => 'Cấu hình hệ thống'],
            ['id' => 5, 'ten_chuc_nang' => 'Quản lý nhân viên'],
            ['id' => 6, 'ten_chuc_nang' => 'Quản lý giảng viên'],
            ['id' => 7, 'ten_chuc_nang' => 'Quản lý học viên'],
            ['id' => 8, 'ten_chuc_nang' => 'Quản lý môn học'],
            ['id' => 9, 'ten_chuc_nang' => 'Quản lý lớp học'],
            ['id' => 10, 'ten_chuc_nang' => 'Quản lý buổi học'],
            ['id' => 11, 'ten_chuc_nang' => 'Xem danh sách học viên'],
            ['id' => 12, 'ten_chuc_nang' => 'Xem danh sách lớp học'],
            ['id' => 13, 'ten_chuc_nang' => 'Xem danh sách buổi học'],
            ['id' => 14, 'ten_chuc_nang' => 'Quản lý học phí & thanh toán'],
            ['id' => 15, 'ten_chuc_nang' => 'Xem doanh thu'],
            ['id' => 16, 'ten_chuc_nang' => 'Tạo học viên'],
            ['id' => 17, 'ten_chuc_nang' => 'Xem danh sách giảng viên'],
            ['id' => 18, 'ten_chuc_nang' => 'Thống kê'],
            ['id' => 19, 'ten_chuc_nang' => 'Cấp chứng chỉ lên Blockchain'],
        ];

        foreach ($chucNangs as $cn) {
            $cn['id_chuc_nang'] = ChucNang::generateUniqueIdChucNang();
            $cn['trang_thai'] = 1;
            DB::table('chuc_nangs')->insert($cn);
        }
    }
}
