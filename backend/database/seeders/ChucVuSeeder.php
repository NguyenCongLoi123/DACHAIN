<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ChucVu;

class ChucVuSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('chuc_vus')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $chucVus = [
            [
                'id'          => 1,
                'ten_chuc_vu' => 'Super Admin',
                'trang_thai'  => 1,
            ],
            [
                'id'          => 2,
                'ten_chuc_vu' => 'Giám đốc trung tâm',
                'trang_thai'  => 1,
            ],
            [
                'id'          => 3,
                'ten_chuc_vu' => 'Quản lý đào tạo',
                'trang_thai'  => 1,
            ],
            [
                'id'          => 4,
                'ten_chuc_vu' => 'Quản lý người dùng',
                'trang_thai'  => 1,
            ],
            [
                'id'          => 5,
                'ten_chuc_vu' => 'Quản lý học phí - tài chính',
                'trang_thai'  => 1,
            ],
            [
                'id'          => 6,
                'ten_chuc_vu' => 'Nhân viên tư vấn',
                'trang_thai'  => 1,
            ],
            [
                'id'          => 7,
                'ten_chuc_vu' => 'Chuyên viên Blockchain',
                'trang_thai'  => 1,
            ],
        ];

        foreach ($chucVus as $chucVu) {
            $chucVu['id_chuc_vu'] = ChucVu::generateUniqueIdChucVu();
            DB::table('chuc_vus')->insert($chucVu);
        }
    }
}
