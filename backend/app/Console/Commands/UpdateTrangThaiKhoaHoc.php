<?php

namespace App\Console\Commands;

use App\Models\KhoaHoc;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class UpdateTrangThaiKhoaHoc extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-trang-thai-khoa-hoc';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cập nhật trạng thái khóa học tự động dựa theo ngày bắt đầu và kết thúc';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        // 1. Cập nhật từ Sắp bắt đầu (2) sang Hoạt động (1) nếu ngay_bat_dau <= hôm nay
        $updatedToActive = KhoaHoc::where('trang_thai', 2)
            ->whereDate('ngay_bat_dau', '<=', $today)
            ->update(['trang_thai' => 1]);

        // 2. Cập nhật từ Hoạt động (1) sang Hoàn thành (3) nếu ngay_ket_thuc < hôm nay
        $coursesToComplete = KhoaHoc::where('trang_thai', 1)
            ->whereDate('ngay_ket_thuc', '<', $today)
            ->get();

        $updatedToCompleted = 0;
        $certificatesGenerated = 0;

        foreach ($coursesToComplete as $course) {
            $course->trang_thai = 3;
            if ($course->save()) {
                $updatedToCompleted++;
                $certificatesGenerated += \App\Services\ChungChiService::generateCertificatesForCourse($course);
            }
        }

        $this->info('Đã cập nhật trạng thái khóa học thành công.');
        $this->info("- Số khóa học bắt đầu hoạt động: {$updatedToActive}");
        $this->info("- Số khóa học hoàn thành: {$updatedToCompleted}");
        $this->info("- Số chứng chỉ tự động cấp: {$certificatesGenerated}");
        $this->info("Thời gian thực hiện: {$today->toDateString()}");
    }
}
