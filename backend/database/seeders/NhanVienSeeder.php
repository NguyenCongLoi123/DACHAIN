<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nhanViens = [
            [
                'id_nhan_vien' => 'NV_73040138',
                'ho_va_ten' => 'Nguyễn Công Lợi',
                'id_chuc_vu' => 2, // Giám đốc
                'email' => 'nguyencongloi122004@gmail.com',
                'mat_khau' => bcrypt('nhanvien123456'),
                'sdt' => '0905884000',
                'dia_chi' => 'Thanh Khê, Đà Nẵng',
                'hinh_anh' => null,
                'trang_thai' => 1,
            ],
            [
                'id_nhan_vien' => 'NV_22822644',
                'ho_va_ten' => 'Nguyễn Công Lợi',
                'id_chuc_vu' => 1, // Super Admin
                'email' => 'laohac122004@gmail.com',
                'mat_khau' => bcrypt('nhanvien123456'),
                'sdt' => '0905884000',
                'dia_chi' => 'Thanh Khê, Đà Nẵng',
                'hinh_anh' => null,
                'trang_thai' => 1,
            ]
        ];

        foreach ($nhanViens as $nhanVien) {
            \App\Models\NhanVien::create($nhanVien);
        }
    }
}
