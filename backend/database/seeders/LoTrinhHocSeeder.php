<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LoTrinhHoc;

class LoTrinhHocSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Xóa sạch dữ liệu cũ vĩnh viễn (kể cả xóa mềm) trước khi seed lại
        LoTrinhHoc::withTrashed()->forceDelete();

        $loTrinhs = [
            // Khóa học: Tiếng Anh Giao Tiếp Phản Xạ
            [
                'id_khoa_hoc' => 'KH_83029927',
                'ten_lo_trinh' => 'Giai đoạn 1: Nền tảng cốt lõi (Foundation) – Phá băng & Chuẩn hóa',
                'so_thu_tu_lo_trinh' => 1,
                'mo_ta' => 'Cung cấp nguyên liệu ngôn ngữ chuẩn xác, xóa bỏ rào cản sợ sai và xây dựng thói quen phát âm đúng ngay từ đầu.',
            ],
            [
                'id_khoa_hoc' => 'KH_83029927',
                'ten_lo_trinh' => 'Giai đoạn 2: Phát triển kỹ năng (Development) – Kích hoạt phản xạ & Xóa bỏ "Dịch thầm"',
                'so_thu_tu_lo_trinh' => 2,
                'mo_ta' => 'Đẩy mạnh cường độ thực hành, loại bỏ hoàn toàn bước dịch "Việt - Anh" trong đầu và tăng tốc độ truy xuất từ vựng.',
            ],
            [
                'id_khoa_hoc' => 'KH_83029927',
                'ten_lo_trinh' => 'Giai đoạn 3: Bứt phá làm chủ (Mastery) – Phản xạ tự nhiên & Giao tiếp linh hoạt',
                'so_thu_tu_lo_trinh' => 3,
                'mo_ta' => 'Đạt được sự trôi chảy, sử dụng ngôn ngữ linh hoạt, tự nhiên như người bản xứ trong mọi tình huống áp lực.',
            ],

            // Khóa học: Kỹ năng thuyết trình (3 tháng - 2 lộ trình)
            [
                'id_khoa_hoc' => 'KH_42032519',
                'ten_lo_trinh' => 'Giai đoạn 1: Nền tảng cấu trúc & Vượt qua rào cản tâm lý',
                'so_thu_tu_lo_trinh' => 1,
                'mo_ta' => 'Xây dựng bố cục bài thuyết trình logic, rèn luyện sự tự tin, kiểm soát giọng nói và ngôn ngữ cơ thể cơ bản trước đám đông.',
            ],
            [
                'id_khoa_hoc' => 'KH_42032519',
                'ten_lo_trinh' => 'Giai đoạn 2: Nghệ thuật truyền cảm hứng & Tương tác khán giả',
                'so_thu_tu_lo_trinh' => 2,
                'mo_ta' => 'Ứng dụng kỹ năng kể chuyện (Storytelling), xử lý tình huống linh hoạt, phản biện và làm chủ hoàn toàn không gian sân khấu.',
            ],

            // Khóa học: Luyện Thi IELTS Cấp Tốc (2 tháng - 2 lộ trình)
            [
                'id_khoa_hoc' => 'KH_66854317',
                'ten_lo_trinh' => 'Giai đoạn 1: Chuẩn hóa chiến thuật & Vá lỗ hổng kiến thức',
                'so_thu_tu_lo_trinh' => 1,
                'mo_ta' => 'Nắm vững cấu trúc đề thi, các mẹo làm bài tối ưu thời gian (Skimming/Scanning) và củng cố từ vựng, ngữ pháp trọng điểm.',
            ],
            [
                'id_khoa_hoc' => 'KH_66854317',
                'ten_lo_trinh' => 'Giai đoạn 2: Thực chiến luyện đề & Tối đa hóa band điểm',
                'so_thu_tu_lo_trinh' => 2,
                'mo_ta' => 'Thi thử dưới áp lực phòng thi thực tế, chữa đề chi tiết và nâng cấp các cấu trúc ăn điểm cho kỹ năng Speaking và Writing.',
            ],
        ];

        foreach ($loTrinhs as $loTrinh) {
            LoTrinhHoc::create($loTrinh);
        }
    }
}
