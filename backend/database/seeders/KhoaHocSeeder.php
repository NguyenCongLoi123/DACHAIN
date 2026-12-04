<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KhoaHocSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lấy danh sách ID nội bộ (auto-increment) của giảng viên theo mã id_giang_vien tương ứng
        $gv1 = \App\Models\GiangVien::where('id_giang_vien', 'GV_02578138')->first()->id;
        $gv2 = \App\Models\GiangVien::where('id_giang_vien', 'GV_35321464')->first()->id;
        $gv3 = \App\Models\GiangVien::where('id_giang_vien', 'GV_81696690')->first()->id;

        $khoaHocs = [
            [
                'id_khoa' => 'KH_42032519',
                'id_danh_muc' => 'DM_12731105', // Kỹ Năng Mềm
                'ten_khoa' => 'Kỹ Năng Thuyết Trình',
                'id_giang_vien' => $gv1,
                'ngay_bat_dau' => '2026-07-15',
                'ngay_ket_thuc' => '2026-10-15',
                'thoi_luong' => 3,
                'so_buoi' => 24,
                'so_cho_toi_da' => 25,
                'so_cho_thuc_te' => 0,
                'gia_goc' => 2500000,
                'phan_tram_uu_dai' => 5,
                'mo_ta' => 'Làm chủ sân khấu, tự tin trình bày ý tưởng trước đám đông và thu hút mọi ánh nhìn bằng tư duy thiết kế bài giảng.',
                'gioi_thieu_khoa_hoc' => '<p>Khóa học <b>"Kỹ Năng Thuyết Trình"</b> được thiết kế đặc biệt dành cho những ai muốn tạo ấn tượng mạnh mẽ trước đám đông, từ sinh viên chuẩn bị bảo vệ đồ án đến người đi làm cần thuyết phục đối tác. Chúng tôi mang đến phương pháp tiếp cận thực tế, giúp bạn biến nỗi sợ sân khấu thành phong thái tự tin, chuyên nghiệp.</p>

<p>Thay vì những lý thuyết rập khuôn, khóa học tập trung vào nghệ thuật cấu trúc bài nói và cách truyền đạt. Bạn sẽ được thực hành xử lý các tình huống thực tế, từ việc trình bày ý tưởng dự án trôi chảy đến nghệ thuật kể chuyện (storytelling) thu hút người nghe ngay từ những giây đầu tiên.</p>

<ul>
    <li>Làm chủ sự tự tin, kiểm soát nhịp thở và ngôn ngữ cơ thể khi đứng trước hội đồng hoặc đám đông.</li>
    <li>Sở hữu công thức xây dựng kịch bản thuyết trình logic, đi thẳng vào trọng tâm và có sức thuyết phục cao.</li>
    <li>Rèn luyện phản xạ ứng biến nhanh nhạy, tự tin xử lý trọn vẹn phần hỏi đáp (Q&A) và các câu hỏi hóc búa.</li>
</ul>',
                'hinh_anh' => null,
                'trang_thai' => 2, // Sắp bắt đầu
            ],
            [
                'id_khoa' => 'KH_66854317',
                'id_danh_muc' => 'DM_10357157', // Luyện Thi IELTS
                'ten_khoa' => 'Luyện Thi IELTS Cấp Tốc',
                'id_giang_vien' => $gv2,
                'ngay_bat_dau' => '2026-07-15',
                'ngay_ket_thuc' => '2026-09-15',
                'thoi_luong' => 2,
                'so_buoi' => 16,
                'so_cho_toi_da' => 30,
                'so_cho_thuc_te' => 0,
                'gia_goc' => 3000000,
                'phan_tram_uu_dai' => 10,
                'mo_ta' => 'Lộ trình tinh gọn giúp đạt mục tiêu 6.5+ chỉ sau 2 tháng học tập với đội ngũ giảng viên chuyên môn cao.',
                'gioi_thieu_khoa_hoc' => '<p>Khóa học <b>"Luyện Thi IELTS Cấp Tốc"</b> được thiết kế đặc biệt dành cho những ai đang chịu áp lực về thời gian, cần sở hữu chứng chỉ IELTS gấp để hoàn thiện hồ sơ du học, xét tốt nghiệp hoặc thăng tiến sự nghiệp. Chúng tôi mang đến lộ trình học tinh gọn, giúp bạn tối đa hóa điểm số trong thời gian ngắn nhất.</p>

<p>Thay vì học dàn trải, khóa học tập trung trực tiếp vào chiến thuật "thực chiến". Bạn sẽ được khoanh vùng kiến thức trọng tâm, bẻ khóa cấu trúc đề và rèn luyện kỹ năng xử lý mượt mà các dạng câu hỏi khó thường gặp trong bài thi.</p>

<ul>
    <li>Nắm trọn bộ "bí kíp" và chiến thuật làm bài tối ưu thời gian cho cả 4 kỹ năng: Nghe, Nói, Đọc, Viết.</li>
    <li>Thực hành cường độ cao với kho đề thi thật, bám sát xu hướng ra đề mới nhất.</li>
    <li>Được chấm chữa lỗi sai chi tiết 1-1, khắc phục triệt để điểm yếu để bứt phá band điểm ngoạn mục.</li>
</ul>',
                'hinh_anh' => null,
                'trang_thai' => 2, // Sắp bắt đầu
            ],
            [
                'id_khoa' => 'KH_83029927',
                'id_danh_muc' => 'DM_45005666', // Tiếng Anh Giao Tiếp
                'ten_khoa' => 'Tiếng Anh Giao Tiếp Phản Xạ',
                'id_giang_vien' => $gv3,
                'ngay_bat_dau' => '2026-08-01',
                'ngay_ket_thuc' => '2026-11-01',
                'thoi_luong' => 3,
                'so_buoi' => 36,
                'so_cho_toi_da' => 40,
                'so_cho_thuc_te' => 0,
                'gia_goc' => 5500000,
                'phan_tram_uu_dai' => 10,
                'mo_ta' => 'Nâng cao khả năng nghe nói tự nhiên, phản xạ nhanh trong các tình huống giao tiếp hàng ngày và công việc.',
                'gioi_thieu_khoa_hoc' => '<p>Khóa học <b>"Tiếng Anh Giao Tiếp Phản Xạ"</b> được thiết kế đặc biệt dành cho người đi làm và sinh viên muốn cải thiện kỹ năng nghe - nói trong thời gian ngắn. Chúng tôi áp dụng phương pháp <b>"Immersive Learning"</b> - nhúng mình vào môi trường ngôn ngữ để tạo phản xạ tự nhiên.</p>

<p>Thay vì học ngữ pháp khô khan, bạn sẽ được tham gia vào các tình huống giao tiếp thực tế từ môi trường công sở, du lịch đến các cuộc hội thoại thường ngày.</p>

<ul>
    <li>Tự tin thuyết trình và đàm phán bằng tiếng Anh.</li>
    <li>Sửa lỗi phát âm chuẩn giọng bản xứ.</li>
    <li>Phản xạ nhanh, không cần dịch từ tiếng Việt sang tiếng Anh trong đầu.</li>
</ul>',
                'hinh_anh' => null,
                'trang_thai' => 2, // Sắp bắt đầu
            ],
        ];

        foreach ($khoaHocs as $khoaHoc) {
            \App\Models\KhoaHoc::create($khoaHoc);
        }
    }
}
