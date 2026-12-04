<?php

namespace App\Jobs;

use App\Models\NftVanBang;
use App\Models\LichSuGiaoDich;
use App\Models\ChungChi;
use App\Services\BlockchainService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

class VerifyBlockchainTransaction implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $idVanBangNft;

    /**
     * Khởi tạo một job instance mới.
     */
    public function __construct($idVanBangNft)
    {
        $this->idVanBangNft = $idVanBangNft;
    }

    /**
     * Thực thi job để xác thực giao dịch trên Blockchain.
     */
    public function handle(BlockchainService $blockchainService): void
    {
        $nftVanBang = NftVanBang::find($this->idVanBangNft);
        
        if (!$nftVanBang || !$nftVanBang->tx_hash_thanh_cong) return;

        $hoaDonJson = $blockchainService->layHoaDonGiaoDich($nftVanBang->tx_hash_thanh_cong);

        if (empty($hoaDonJson)) {
            Log::warning("Chưa có hóa đơn cho giao dịch: " . $nftVanBang->tx_hash_thanh_cong);
            $this->release(10);
            return;
        }

        $duLieu = json_decode($hoaDonJson, true);
        
        $isThanhCong = isset($duLieu['status']) && ( (string)$duLieu['status'] === '0x1' || (string)$duLieu['status'] === '1' );
        $isThatBai = isset($duLieu['status']) && ( (string)$duLieu['status'] === '0x0' || (string)$duLieu['status'] === '0' );

        if ($isThanhCong) {
            $maToken = null;
            if (isset($duLieu['logs'])) {
                foreach ($duLieu['logs'] as $log) {
                    if (isset($log['topics'][0]) && $log['topics'][0] === '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef') {
                        if (isset($log['topics'][3])) {
                            $maToken = hexdec($log['topics'][3]);
                            break;
                        }
                    }
                }
            }

            $nftVanBang->update([
                'trang_thai' => 1, // Valid
                'is_hash_thanh_cong' => 1,
                'token_id' => $maToken,
                'token_uri' => url("/api/nft/metadata/" . $maToken)
            ]);
            
            // Lưu lịch sử giao dịch
            LichSuGiaoDich::updateOrCreate(
                ['transaction_hash' => $nftVanBang->tx_hash_thanh_cong],
                [
                    'id_nft_van_bang' => $nftVanBang->id,
                    'nguoi_thuc_hien_id' => $nftVanBang->id_nhan_vien,
                    'hanh_dong' => 'MINT_SUCCESS',
                    'block_number' => isset($duLieu['blockNumber']) ? hexdec($duLieu['blockNumber']) : null,
                    'gas_used' => isset($duLieu['gasUsed']) ? hexdec($duLieu['gasUsed']) : null,
                    'gas_price' => isset($duLieu['effectiveGasPrice']) ? hexdec($duLieu['effectiveGasPrice']) : null,
                    'trang_thai' => 1,
                ]
            );

            // Cập nhật bản ghi chứng chỉ gốc (ChungChi)
            $chungChi = $nftVanBang->chungChi;
            if ($chungChi) {
                $chungChi->update([
                    'is_block' => 1
                ]);
            }
            
            Log::info("NFT minted successfully for ChungChi ID: " . ($chungChi->id ?? 'N/A') . ", TokenID: " . $maToken);
        } elseif ($isThatBai) {
            $nftVanBang->update([
                'trang_thai' => 0, // Inactive/Failure
                'is_hash_thanh_cong' => 0
            ]);
            
            LichSuGiaoDich::updateOrCreate(
                ['transaction_hash' => $nftVanBang->tx_hash_thanh_cong],
                [
                    'id_nft_van_bang' => $nftVanBang->id,
                    'nguoi_thuc_hien_id' => $nftVanBang->id_nhan_vien,
                    'hanh_dong' => 'MINT_FAILED',
                    'trang_thai' => 0,
                    'loi_chi_tiet' => 'Blockchain REVERT or Out of Gas on Sepolia.'
                ]
            );
            
            Log::error("NFT mint failed for ChungChi ID: " . ($nftVanBang->id_chung_chi ?? 'N/A'));
        } else {
            $this->release(15);
        }
    }
}
