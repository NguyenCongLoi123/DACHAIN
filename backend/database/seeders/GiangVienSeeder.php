<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GiangVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $giangViens = [
            [
                'id_giang_vien' => 'GV_02578138',
                'ho_va_ten' => 'Nguyễn Văn A',
                'email' => 'nguyenvana@example.com',
                'mat_khau' => bcrypt('giangvien123456'),
                'kinh_nghiem' => 5,
                'sdt' => '0905123456',
                'dia_chi' => 'Hải Châu, Đà Nẵng',
                'hinh_anh' => null,
                'trang_thai' => 1,
            ],
            [
                'id_giang_vien' => 'GV_35321464',
                'ho_va_ten' => 'Trần Thị B',
                'email' => 'tranthib@example.com',
                'mat_khau' => bcrypt('giangvien123456'),
                'kinh_nghiem' => 3,
                'sdt' => '0905654321',
                'dia_chi' => 'Liên Chiểu, Đà Nẵng',
                'hinh_anh' => null,
                'trang_thai' => 1,
            ],
            [
                'id_giang_vien' => 'GV_81696690',
                'ho_va_ten' => 'Phạm Minh C',
                'email' => 'phamminhc@example.com',
                'mat_khau' => bcrypt('giangvien123456'),
                'kinh_nghiem' => 8,
                'sdt' => '0914999888',
                'dia_chi' => 'Sơn Trà, Đà Nẵng',
                'hinh_anh' => null,
                'trang_thai' => 1, // Để đang hoạt động để dạy
            ],
        ];

        foreach ($giangViens as $giangVien) {
            \App\Models\GiangVien::create($giangVien);
        }
    }
}
