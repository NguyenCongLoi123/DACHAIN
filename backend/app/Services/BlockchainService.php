<?php

namespace App\Services;

class BlockchainService
{
    protected $duongDanRpc;
    protected $diaChiHopDong;
    protected $khoaBaoMat;
    protected $duongDanCast;

    public function __construct()
    {
        $this->duongDanRpc = env('BLOCKCHAIN_RPC_URL', 'http://127.0.0.1:8545');
        $this->khoaBaoMat = env('BLOCKCHAIN_PRIVATE_KEY');
        $this->diaChiHopDong = env('BLOCKCHAIN_CONTRACT_ADDRESS');
        $this->duongDanCast = $this->timDuongDanCast();
    }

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
     * Gửi giao dịch đúc NFT lên Blockchain kèm theo Metadata JSON
     */
    public function ducNftOnChain($diaChiNhan, $chuKy, $maHash, $duongDanToken, $idNhanVien, $metadata)
    {
        $diaChiHopDong = $this->diaChiHopDong;
        $duongDanRpc = $this->duongDanRpc;
        $duongDanCast = $this->duongDanCast;

        if (strpos($maHash, '0x') !== 0) $maHash = '0x' . $maHash;
        if (strpos($chuKy, '0x') !== 0) $chuKy = '0x' . $chuKy;
        
        $metadataEscaped = str_replace('"', '\"', $metadata);

        // Câu lệnh gọi hàm safeMint(address, bytes32, string, bytes, uint256, string) trên smart contract
        $command = "{$duongDanCast} send {$diaChiHopDong} \"safeMint(address,bytes32,string,bytes,uint256,string)\" {$diaChiNhan} {$maHash} \"{$duongDanToken}\" {$chuKy} {$idNhanVien} \"{$metadataEscaped}\" --rpc-url {$duongDanRpc} --private-key " . $this->khoaBaoMat . " --json";

        $output = shell_exec($command . " 2>&1");
        $result = json_decode($output, true);

        if (isset($result['transactionHash'])) {
            return [
                'transaction_hash' => $result['transactionHash']
            ];
        }

        throw new \Exception("Lỗi Blockchain: " . ($output ?: 'Không có phản hồi từ cast'));
    }

    /**
     * Lấy Token ID tiếp theo sẽ được đúc từ Blockchain
     */
    public function layTokenIdTiepTheo()
    {
        $diaChiHopDong = $this->diaChiHopDong;
        $duongDanRpc = $this->duongDanRpc;
        $duongDanCast = $this->duongDanCast;

        $command = "{$duongDanCast} call {$diaChiHopDong} \"_nextTokenId()(uint256)\" --rpc-url {$duongDanRpc}";
        $output = shell_exec($command . " 2>&1");

        return hexdec(trim($output));
    }

    /**
     * Kiểm tra trạng thái của một giao dịch (Trả về JSON thô để Job xử lý)
     */
    public function layHoaDonGiaoDich($maGiaoDich)
    {
        $duongDanRpc = $this->duongDanRpc;
        $duongDanCast = $this->duongDanCast;

        $command = "{$duongDanCast} receipt {$maGiaoDich} --rpc-url {$duongDanRpc} --json";
        $output = shell_exec($command . " 2>&1");
        
        return $output;
    }

    public function layMetadataOnChain($tokenId)
    {
        $diaChiHopDong = $this->diaChiHopDong;
        $duongDanRpc = $this->duongDanRpc;
        $duongDanCast = $this->duongDanCast;
        
        $command = "{$duongDanCast} call {$diaChiHopDong} \"tokenMetadata(uint256)(string)\" {$tokenId} --rpc-url {$duongDanRpc}";
        $output = shell_exec($command . " 2>&1");
        
        $cleaned = trim($output, " \n\r\t");
        $decodedString = json_decode($cleaned);
        
        if (is_string($decodedString)) {
            return $decodedString;
        }

        return trim(stripslashes($cleaned), " \"");
    }

    /**
     * Tiêu hủy NFT trên Blockchain (Burn)
     */
    public function caLenhBurnNft($tokenId)
    {
        $diaChiHopDong = $this->diaChiHopDong;
        $duongDanRpc = $this->duongDanRpc;
        $duongDanCast = $this->duongDanCast;

        $command = "{$duongDanCast} send {$diaChiHopDong} \"burn(uint256)\" {$tokenId} --rpc-url {$duongDanRpc} --private-key " . $this->khoaBaoMat . " --json";

        $output = shell_exec($command . " 2>&1");
        $result = json_decode($output, true);

        if (isset($result['transactionHash'])) {
            return [
                'transaction_hash' => $result['transactionHash']
            ];
        }

        throw new \Exception("Lỗi Blockchain Burn: " . ($output ?: 'Không có phản hồi từ cast'));
    }
}
