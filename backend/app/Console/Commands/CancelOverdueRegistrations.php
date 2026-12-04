<?php

namespace App\Console\Commands;

use App\Models\DangKyKhoa;
use App\Models\HoaDon;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CancelOverdueRegistrations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cancel-overdue-registrations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tự động hủy các đăng ký khóa học quá hạn 10 ngày chưa thanh toán';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenDaysAgo = Carbon::now()->subDays(10);

        DB::beginTransaction();
        try {
            // Lấy danh sách hóa đơn chưa thanh toán quá 10 ngày
            $overduePayments = HoaDon::where('trang_thai', 0) // 0 = Chờ thanh toán
                ->where('created_at', '<', $tenDaysAgo)
                ->get();

            $cancelledCount = 0;

            foreach ($overduePayments as $payment) {
                // 1. Cập nhật hóa đơn sang trạng thái Hủy/Thất bại (2)
                $payment->update(['trang_thai' => 2]);

                // 2. Cập nhật đăng ký học tương ứng sang Hủy học (0)
                $dangKy = DangKyKhoa::find($payment->id_dang_ky);
                if ($dangKy && $dangKy->trang_thai == 1) {
                    $dangKy->update(['trang_thai' => 0]);
                    $cancelledCount++;
                }
            }

            DB::commit();

            $this->info("Đã tự động hủy thành công {$cancelledCount} đăng ký học quá hạn 10 ngày chưa thanh toán.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Lỗi khi tự động hủy đăng ký học quá hạn: " . $e->getMessage());
        }
    }
}
