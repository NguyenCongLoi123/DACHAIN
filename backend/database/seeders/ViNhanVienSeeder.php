<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NhanVien;
use App\Models\ViNhanVien;

class ViNhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tìm nhân viên có mã NV_73040138
        $nhanVien = NhanVien::where('id_nhan_vien', 'NV_73040138')->first();

        if ($nhanVien) {
            ViNhanVien::create([
                'id_nhan_vien' => $nhanVien->id,
                'dia_chi_vi' => '0x4fe128b49b844822052690882f200c3E13a1075B',
                'trang_thai' => 1,
            ]);
        }
    }
}
