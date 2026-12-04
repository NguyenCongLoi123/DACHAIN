<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DanhMucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $danhMucs = [
            [
                'id_danh_muc' => 'DM_12731105',
                'ten_danh_muc' => 'Kỹ Năng Mềm',
                'trang_thai' => 1,
            ],
            [
                'id_danh_muc' => 'DM_10357157',
                'ten_danh_muc' => 'Luyện Thi IELTS',
                'trang_thai' => 1,
            ],
            [
                'id_danh_muc' => 'DM_45005666',
                'ten_danh_muc' => 'Tiếng Anh Giao Tiếp',
                'trang_thai' => 1,
            ],
        ];

        foreach ($danhMucs as $danhMuc) {
            \App\Models\DanhMuc::create($danhMuc);
        }
    }
}
