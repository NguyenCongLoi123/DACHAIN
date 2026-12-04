<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\ChungChi;
use App\Models\NftVanBang;
use App\Models\LichSuGiaoDich;
use App\Models\SmartContract;
use App\Services\BlockchainService;
use App\Jobs\VerifyBlockchainTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PheDuyetController extends Controller
{
    /**
     * Helper to find cast path
     */
    private function timDuongDanCast()
    {
        $envPath = env('BLOCKCHAIN_CAST_PATH');
        if ($envPath && file_exists($envPath)) return $envPath;

        $localPath = base_path('.foundry/bin/cast');
        if (file_exists($localPath)) return $localPath;

        if (file_exists('/Users/pong/.foundry/bin/cast')) return '/Users/pong/.foundry/bin/cast';

        return 'cast';
    }

    /**
     * Verify signature using cast wallet verify
     */
    private function xacThucChuKy($thongDiep, $chuKy, $diaChiMaster)
    {
        if (strpos($thongDiep, '0x') !== 0) $thongDiep = '0x' . $thongDiep;
        if (strpos($chuKy, '0x') !== 0) $chuKy = '0x' . $chuKy;
        
        $duongDanCast = $this->timDuongDanCast();
        
        $command = "{$duongDanCast} wallet verify --address {$diaChiMaster} {$thongDiep} {$chuKy}";
        
        $output = [];
        $exitCode = -1;
        
        // Sử dụng exec để lấy mã thoát (exit code) của tiến trình
        exec($command . " 2>&1", $output, $exitCode);
        
        $outputStr = implode("\n", $output);
        
        // Nếu exit code khác 0 (ví dụ: 1 cho sai chữ ký, 127 cho lỗi không tìm thấy cast)
        if ($exitCode !== 0) {
            Log::error("Cast verification failed (Exit Code {$exitCode}): " . $outputStr);
            return false;
        }
        
        // Kiểm tra thêm chuỗi trong output phòng hờ trường hợp đặc biệt
        if (str_contains(strtolower($outputStr), 'failed') || str_contains(strtolower($outputStr), 'error')) {
            Log::error("Cast verification output contains error: " . $outputStr);
            return false;
        }
        
        return true;
    }

    /**
     * Get data payload to hash
     */
    private function layDuLieuHoSo($chungChi)
    {
        return [
            'id_chung_chi'   => $chungChi->id_chung_chi,
            'ho_va_ten'      => $chungChi->dangKyKhoa->hocVien->ho_va_ten ?? 'N/A',
            'ten_khoa'       => $chungChi->dangKyKhoa->khoaHoc->ten_khoa ?? 'N/A',
            'thanh_tich'     => $chungChi->thanh_tich ?? 'N/A',
            'ngay_hoan_thanh'=> $chungChi->created_at ? $chungChi->created_at->format('Y-m-d') : date('Y-m-d'),
        ];
    }

    private function taoMaHash($chungChi)
    {
        $dataToHash = $this->layDuLieuHoSo($chungChi);
        return hash('sha256', json_encode($dataToHash));
    }

    private function taoJsonMetadata($chungChi)
    {
        $data = $this->layDuLieuHoSo($chungChi);
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    /**
     * Lấy danh sách yêu cầu chờ ký số (is_block = 0, thanh_tich NOT NULL)
     */
    public function getListNFT()
    {
        $list = ChungChi::with(['dangKyKhoa.hocVien.viHocVien', 'dangKyKhoa.khoaHoc'])
            ->whereNotNull('thanh_tich')
            ->where('is_block', 0)
            ->where(function($q) {
                $q->whereDoesntHave('nftVanBangs')
                  ->orWhere(function($sub) {
                      $sub->whereDoesntHave('nftVanBangs', function($activeQuery) {
                          $activeQuery->whereIn('trang_thai', [0, 1, 3]); // 0: waiting sign, 1: active, 3: waiting tx
                      });
                  })
                  ->orWhereHas('nftVanBangs', function($sub) {
                      $sub->whereNull('chu_ky_so');
                  });
            })
            ->get()
            ->map(function($item) {
                $item->loai_ho_so = 'Chứng chỉ';
                $item->ten_ho_so = $item->dangKyKhoa->khoaHoc->ten_khoa ?? 'N/A';
                $item->sinh_vien = [
                    'ho_ten' => $item->dangKyKhoa->hocVien->ho_va_ten ?? 'N/A',
                    'ma_sinh_vien' => $item->dangKyKhoa->hocVien->id_hoc_vien ?? 'N/A',
                    'hinh_anh' => $item->dangKyKhoa->hocVien->hinh_anh ?? null
                ];
                $item->hash = $this->taoMaHash($item);
                return $item;
            });

        return response()->json([
            'status' => true,
            'data'   => $list
        ]);
    }

    /**
     * Lấy danh sách chờ đúc NFT (đã ký số nhưng chưa đúc thành công)
     */
    public function getListChoDucNFT()
    {
        $list = NftVanBang::with(['chungChi.dangKyKhoa.hocVien.viHocVien', 'chungChi.dangKyKhoa.khoaHoc', 'nhanVien'])
            ->whereNotNull('chu_ky_so')
            ->where('is_hash_thanh_cong', 0)
            ->get()
            ->map(function($item) {
                $item->loai_ho_so = 'Chứng chỉ';
                $item->ten_ho_so = $item->chungChi->dangKyKhoa->khoaHoc->ten_khoa ?? 'N/A';
                $item->sinh_vien = [
                    'ho_ten' => $item->chungChi->dangKyKhoa->hocVien->ho_va_ten ?? 'N/A',
                    'ma_sinh_vien' => $item->chungChi->dangKyKhoa->hocVien->id_hoc_vien ?? 'N/A',
                    'hinh_anh' => $item->chungChi->dangKyKhoa->hocVien->hinh_anh ?? null
                ];
                return $item;
            });

        return response()->json([
            'status' => true,
            'data'   => $list
        ]);
    }

    public function getListData()
    {
        return response()->json([
            'status' => true,
            'data'   => []
        ]);
    }

    public function handleData()
    {
        return response()->json([
            'status' => true,
            'message' => 'Phê duyệt dữ liệu thành công!'
        ]);
    }

    /**
     * Từ chối đúc NFT (Xóa bản ghi tạm và mở trạng thái)
     */
    public function rejectNFT(Request $request)
    {
        $id = $request->id;
        DB::beginTransaction();
        try {
            $chungChi = ChungChi::find($id);
            if (!$chungChi) {
                return response()->json(['status' => false, 'message' => 'Không tìm thấy chứng chỉ!']);
            }

            $chungChi->update(['is_block' => 0]);
            NftVanBang::where('id_chung_chi', $chungChi->id)->delete();

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Từ chối cấp NFT thành công!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getNewNotifications()
    {
        return response()->json([
            'status' => true,
            'data'   => [],
            'tong'   => 0
        ]);
    }

    /**
     * Admin duyệt yêu cầu cấp NFT
     */
    public function xuLyYeuCau(Request $request)
    {
        $request->validate([
            'record_id' => 'required|integer',
            'type'      => 'required|string',
            'action'    => 'required|in:approve,reject',
        ]);

        $chungChi = ChungChi::with(['dangKyKhoa.hocVien.viHocVien', 'dangKyKhoa.khoaHoc'])->find($request->record_id);
        if (!$chungChi) {
            return response()->json(['status' => false, 'message' => 'Không tìm thấy chứng chỉ!']);
        }

        if ($request->action === 'approve') {
            $contract = SmartContract::where('trang_thai', 1)->first();
            if (!$contract) {
                return response()->json(['status' => false, 'message' => 'Không tìm thấy hợp đồng thông minh nào đang hoạt động!']);
            }

            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Không xác thực được nhân viên phê duyệt!']);
            }

            $hash = $this->taoMaHash($chungChi);

            $nftVanBang = NftVanBang::updateOrCreate(
                ['id_chung_chi' => $chungChi->id],
                [
                    'id_smart_contract' => $contract->id,
                    'id_nhan_vien'      => $user->id,
                    'hash_du_lieu'      => $hash,
                    'trang_thai'        => 0, // Pending sign
                    'is_hash_thanh_cong'=> 0,
                    'chu_ky_so'         => null,
                    'tx_hash_thanh_cong'=> null,
                    'token_id'          => null,
                    'token_uri'         => null
                ]
            );

            return response()->json([
                'status'          => true,
                'message'         => 'Đã duyệt yêu cầu thành công. Hồ sơ sẵn sàng để ký số.',
                'nft_van_bang_id' => $nftVanBang->id,
                'hash'            => $hash
            ]);
        }

        return response()->json(['status' => false, 'message' => 'Hành động không hợp lệ.']);
    }

    /**
     * Ký số NFT
     */
    public function kySoNft(Request $request)
    {
        $request->validate([
            'nft_van_bang_id' => 'required|integer',
            'signature'       => 'required|string',
        ]);

        $user = auth()->user();
        $nftVanBang = NftVanBang::find($request->nft_van_bang_id);
        $masterAddress = env('MASTER_WALLET_ADDRESS');

        if (!$nftVanBang) {
            return response()->json(['status' => false, 'message' => 'Hồ sơ NFT không tồn tại.']);
        }

        $hopLe = $this->xacThucChuKy($nftVanBang->hash_du_lieu, $request->signature, $masterAddress);

        if (!$hopLe) {
            return response()->json([
                'status'  => false,
                'message' => 'Chữ ký không hợp lệ (Không khớp với ví Master của hệ thống).'
            ]);
        }

        $nftVanBang->update([
            'chu_ky_so'    => $request->signature,
            'id_nhan_vien' => $user->id,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Ký số hồ sơ thành công. Sẵn sàng để đúc NFT lên Blockchain.',
            'data'    => $nftVanBang
        ]);
    }

    /**
     * Đúc NFT lên Blockchain
     */
    public function ducNft(Request $request, BlockchainService $blockchainService)
    {
        $request->validate([
            'nft_van_bang_id' => 'required|integer',
        ]);

        $nftVanBang = NftVanBang::find($request->nft_van_bang_id);
        if (!$nftVanBang || !$nftVanBang->chu_ky_so) {
            return response()->json(['status' => false, 'message' => 'Hồ sơ chưa được ký số.']);
        }

        try {
            $chungChi = $nftVanBang->chungChi;
            $chungChi->load(['dangKyKhoa.hocVien.viHocVien', 'dangKyKhoa.khoaHoc']);
            $hocVien = $chungChi->dangKyKhoa->hocVien;

            if (!$hocVien->viHocVien || !$hocVien->viHocVien->dia_chi_vi) {
                return response()->json(['status' => false, 'message' => 'Học viên chưa liên kết ví Blockchain.']);
            }

            $diaChiHocVien = $hocVien->viHocVien->dia_chi_vi;
            $maHashDuLieu = $nftVanBang->hash_du_lieu;
            $chuKy = $nftVanBang->chu_ky_so;

            $tokenIdTiepTheo = $blockchainService->layTokenIdTiepTheo();
            $duongDanToken = url("/api/nft/metadata/" . $tokenIdTiepTheo);
            
            $metadataJson = $this->taoJsonMetadata($chungChi);

            $ketQua = $blockchainService->ducNftOnChain(
                $diaChiHocVien,
                $chuKy,
                $maHashDuLieu,
                $duongDanToken,
                $nftVanBang->id_nhan_vien,
                $metadataJson
            );

            $maGiaoDich = $ketQua['transaction_hash'];

            $nftVanBang->update([
                'token_id' => $tokenIdTiepTheo,
                'token_uri' => $duongDanToken,
                'trang_thai' => 3, // Minting
                'tx_hash_thanh_cong' => $maGiaoDich
            ]);

            LichSuGiaoDich::create([
                'id_nft_van_bang' => $nftVanBang->id,
                'nguoi_thuc_hien_id' => $nftVanBang->id_nhan_vien,
                'hanh_dong' => 'MINT_START',
                'transaction_hash' => $maGiaoDich,
                'trang_thai' => 1
            ]);

            VerifyBlockchainTransaction::dispatch($nftVanBang->id);

            return response()->json([
                'status'  => true,
                'message' => 'Đã gửi lệnh đúc NFT lên Blockchain. Hệ thống đang đợi xác nhận giao dịch.',
                'tx_hash' => $maGiaoDich
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi khi kết nối Blockchain: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * ERC721 Metadata public route
     */
    public function layThongTinMetadata($tokenId)
    {
        $nftVanBang = NftVanBang::where('token_id', $tokenId)->first();
        if (!$nftVanBang) {
            return response()->json(['status' => false, 'message' => 'NFT not found']);
        }

        $chungChi = $nftVanBang->chungChi;
        if (!$chungChi) {
            return response()->json(['status' => false, 'message' => 'ChungChi not found']);
        }

        $hocVien = $chungChi->dangKyKhoa->hocVien;
        $tenHocVien = $hocVien->ho_va_ten ?? 'Unknown Student';

        $thuocTinh = [
            ['trait_type' => 'Loại hồ sơ', 'value' => 'Chứng chỉ'],
            ['trait_type' => 'Họ tên Học viên', 'value' => $tenHocVien],
            ['trait_type' => 'Mã học viên', 'value' => $hocVien->id_hoc_vien ?? 'N/A'],
            ['trait_type' => 'Tên khóa học', 'value' => $chungChi->dangKyKhoa->khoaHoc->ten_khoa ?? 'N/A'],
            ['trait_type' => 'Mã khóa học', 'value' => $chungChi->dangKyKhoa->khoaHoc->id_khoa ?? 'N/A'],
            ['trait_type' => 'Đánh giá xếp loại', 'value' => $chungChi->thanh_tich ?? 'N/A'],
            ['display_type' => 'date', 'trait_type' => 'Ngày cấp', 'value' => $chungChi->created_at ? $chungChi->created_at->timestamp : time()],
        ];

        return response()->json([
            'name' => "Certificate #" . $tokenId,
            'description' => "Chứng thực hoàn thành khóa học và cấp chứng chỉ cho học viên " . $tenHocVien,
            'image' => ($hocVien && $hocVien->hinh_anh) ? $hocVien->hinh_anh : 'https://nft.academic.edu/default-nft.png',
            'attributes' => $thuocTinh,
            'external_url' => url('/'),
        ]);
    }

    /**
     * Trace public route
     */
    public function truyVetNft($tokenId, BlockchainService $blockchainService)
    {
        $nftVanBang = NftVanBang::where('token_id', $tokenId)
            ->with([
                'nhanVien.chucVu', 
                'nhanVien.viNhanVien', 
                'smartContract', 
                'lichSuGiaoDichs', 
                'chungChi.dangKyKhoa.hocVien'
            ])
            ->first();

        if (!$nftVanBang) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy dữ liệu truy vết cho NFT này.'
            ]);
        }

        $chungChi = $nftVanBang->chungChi;
        $hocVien = $chungChi ? $chungChi->dangKyKhoa->hocVien : null;
        $nhanVien = $nftVanBang->nhanVien;

        $onChainMetadataRaw = $blockchainService->layMetadataOnChain($tokenId);
        $onChainData = json_decode($onChainMetadataRaw, true);
        $offChainData = $chungChi ? $this->layDuLieuHoSo($chungChi) : null;

        $isTampered = false;
        $detailedComparison = [];

        if ($onChainData && $offChainData) {
            foreach ($offChainData as $key => $offChainVal) {
                $onChainVal = array_key_exists($key, $onChainData) ? $onChainData[$key] : 'N/A';
                
                $onChainStr = is_null($onChainVal) ? 'null' : (string)$onChainVal;
                $offChainStr = is_null($offChainVal) ? 'null' : (string)$offChainVal;
                
                $match = ($onChainStr === $offChainStr);

                $label = $this->dichNhauTruongDuLieu($key);

                $detailedComparison[] = [
                    'field'     => $label, 
                    'on_chain'  => $onChainStr,
                    'off_chain' => $offChainStr,
                    'match'     => $match
                ];

                if (!$match) $isTampered = true;
            }
        } else {
            $isTampered = true;
        }

        $giaoDichMint = $nftVanBang->lichSuGiaoDichs->where('hanh_dong', 'MINT_SUCCESS')->first();

        return response()->json([
            'status' => true,
            'message' => 'Truy vết NFT thành công.',
            'data' => [
                'nft_info' => [
                    'token_id'   => $nftVanBang->token_id,
                    'token_uri'  => $nftVanBang->token_uri,
                    'data_hash'  => $nftVanBang->hash_du_lieu,
                    'ngay_ky'    => $nftVanBang->created_at->toIso8601String(),
                    'status'     => 'ACTIVE',
                    'is_revoked' => false,
                    'nftable_type' => 'ChungChi',
                    'ho_ten_sinh_vien' => $hocVien ? $hocVien->ho_va_ten : 'N/A',
                    'ten_ho_so'  => $chungChi->dangKyKhoa->khoaHoc->ten_khoa ?? 'N/A',
                    'id_chung_chi' => $chungChi->id_chung_chi ?? 'N/A',
                    'thanh_tich' => $chungChi->thanh_tich ?? 'N/A',
                    'don_vi_cap' => 'Hệ thống DACHAIN',
                ],
                'signer_info' => [
                    'name'       => $nhanVien ? $nhanVien->ho_va_ten : 'N/A',
                    'position'   => ($nhanVien && $nhanVien->chucVu) ? $nhanVien->chucVu->ten_chuc_vu : 'N/A',
                    'department' => 'Phòng Đào Tạo',
                    'wallet'     => ($nhanVien && $nhanVien->viNhanVien) ? $nhanVien->viNhanVien->dia_chi_vi : 'N/A',
                ],
                'diploma_info' => [
                    'type'       => 'ChungChi',
                    'student'    => $hocVien ? $hocVien->ho_va_ten : 'N/A',
                ],
                'revocation_info' => null,
                'integrity' => [
                    'is_tampered'         => $isTampered,
                    'detailed_comparison' => $detailedComparison,
                ],
                'blockchain_proof' => [
                    'network'          => 'Sepolia Testnet',
                    'transaction_hash' => $nftVanBang->tx_hash_thanh_cong,
                    'block_number'     => $giaoDichMint ? $giaoDichMint->block_number : 'N/A',
                    'etherscan'        => 'https://sepolia.etherscan.io/tx/' . $nftVanBang->tx_hash_thanh_cong
                ]
            ]
        ]);
    }

    public function danhSachNft(Request $request)
    {
        $query = NftVanBang::with(['chungChi.dangKyKhoa.hocVien.viHocVien', 'chungChi.dangKyKhoa.khoaHoc', 'nhanVien', 'lichSuGiaoDichs']);

        if ($request->filled('status')) {
            $query->where('trang_thai', $request->status);
        }

        $sort = $request->sort_order === 'oldest' ? 'asc' : 'desc';
        $query->orderBy('updated_at', $sort);

        $limit = $request->input('limit', 10);
        $paginated = $query->paginate($limit);

        $items = collect($paginated->items())->map(function($item) {
            $item->nftable_type = 'ChungChi';
            $item->nftable = [
                'sinh_vien' => [
                    'ho_ten' => $item->chungChi->dangKyKhoa->hocVien->ho_va_ten ?? 'N/A',
                    'ma_sinh_vien' => $item->chungChi->dangKyKhoa->hocVien->id_hoc_vien ?? 'N/A',
                    'hinh_anh' => $item->chungChi->dangKyKhoa->hocVien->hinh_anh ?? null
                ]
            ];
            return $item;
        });

        $response = $paginated->toArray();
        $response['data'] = $items;

        return response()->json([
            'status' => true,
            'data'   => $response
        ]);
    }

    public function thuHoiNft(Request $request, BlockchainService $blockchainService)
    {
        $request->validate([
            'nft_van_bang_id' => 'required|integer',
            'reason'          => 'required|string|min:5',
        ]);

        $nftVanBang = NftVanBang::find($request->nft_van_bang_id);
        if (!$nftVanBang || $nftVanBang->trang_thai !== 1) {
            return response()->json(['status' => false, 'message' => 'Hồ sơ không tồn tại hoặc chưa được đúc thành công.']);
        }

        DB::beginTransaction();
        try {
            $ketQua = $blockchainService->caLenhBurnNft($nftVanBang->token_id);
            $txHash = $ketQua['transaction_hash'];

            $nftVanBang->update([
                'trang_thai' => 4,
            ]);

            $chungChi = $nftVanBang->chungChi;
            if ($chungChi) {
                $chungChi->update(['is_block' => 0]);
            }

            LichSuGiaoDich::create([
                'id_nft_van_bang' => $nftVanBang->id,
                'nguoi_thuc_hien_id' => auth()->id(),
                'hanh_dong' => 'REVOKE_SUCCESS',
                'transaction_hash' => $txHash,
                'trang_thai' => 1,
                'loi_chi_tiet' => $request->reason
            ]);

            DB::commit();
            return response()->json([
                'status'  => true,
                'message' => 'Đã thu hồi chứng chỉ thành công trên Blockchain Sepolia!',
                'tx_hash' => $txHash
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi khi thu hồi: ' . $e->getMessage()
            ]);
        }
    }

    private function dichNhauTruongDuLieu($key)
    {
        $map = [
            'id_chung_chi'   => 'Mã hiệu chứng chỉ',
            'ho_va_ten'      => 'Họ tên Học viên',
            'ten_khoa'       => 'Tên khóa học',
            'thanh_tich'     => 'Thành tích học tập',
            'ngay_hoan_thanh'=> 'Ngày cấp / Hoàn thành',
        ];
        return $map[$key] ?? $key;
    }
}
