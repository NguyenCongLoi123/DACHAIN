<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhanQuyenSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('phan_quyens')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $data = [];

        // ============================
        // 1. SUPER ADMIN (Full 1–19)
        // ============================
        for ($i = 1; $i <= 19; $i++) {
            $data[] = [
                'id_chuc_vu'   => 1,
                'id_chuc_nang' => $i,
            ];
        }

        // ============================
        // 2. GIÁM ĐỐC TRUNG TÂM
        // ============================
        foreach ([5, 11, 12, 13, 15, 17, 18, 19] as $cn) {
            $data[] = [
                'id_chuc_vu'   => 2,
                'id_chuc_nang' => $cn,
            ];
        }

        // =================================
        // 3. QUẢN LÝ ĐÀO TẠO
        // =================================
        foreach ([8, 9, 10, 11, 12, 13, 18, 19] as $cn) {
            $data[] = [
                'id_chuc_vu'   => 3,
                'id_chuc_nang' => $cn,
            ];
        }

        // =====================================
        // 4. QUẢN LÝ NGƯỜI DÙNG
        // =====================================
        foreach ([5, 6, 7, 11, 16, 17] as $cn) {
            $data[] = [
                'id_chuc_vu'   => 4,
                'id_chuc_nang' => $cn,
            ];
        }

        // ==========================================
        // 5. QUẢN LÝ HỌC PHÍ - TÀI CHÍNH
        // ==========================================
        foreach ([14, 15] as $cn) {
            $data[] = [
                'id_chuc_vu'   => 5,
                'id_chuc_nang' => $cn,
            ];
        }

        // ==========================================
        // 6. NHÂN VIÊN TƯ VẤN (Giữ nguyên)
        // ==========================================
        foreach ([11, 12, 13, 16, 17] as $cn) {
            $data[] = [
                'id_chuc_vu'   => 6,
                'id_chuc_nang' => $cn,
            ];
        }

        // ==========================================
        // 7. CHUYÊN VIÊN BLOCKCHAIN
        // ==========================================
        foreach ([11, 13, 17, 18, 19] as $cn) {
            $data[] = [
                'id_chuc_vu'   => 7,
                'id_chuc_nang' => $cn,
            ];
        }

        DB::table('phan_quyens')->insert($data);
    }
}
