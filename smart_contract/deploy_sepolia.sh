#!/bin/bash
cd "$(dirname "$0")"

# Read variables from .env
export $(grep -v '^#' .env | xargs)

echo "🔨 Building contract..."
/Users/pong/.foundry/bin/forge build --silent

echo "🚀 Deploying to Sepolia..."
DEPLOY_OUTPUT=$(/Users/pong/.foundry/bin/forge script script/DeployAcademicNFT.s.sol:DeployAcademicNFT --rpc-url "$RPC_URL" --broadcast -vvvv)

echo "$DEPLOY_OUTPUT"

# Extract contract address from output using grep and sed or awk
CONTRACT_ADDRESS=$(echo "$DEPLOY_OUTPUT" | grep -oE "AcademicNFT deployed at: 0x[a-fA-F0-9]{40}" | cut -d' ' -f4)

if [ -z "$CONTRACT_ADDRESS" ]; then
    # Fallback search in transaction broadcast files
    CONTRACT_ADDRESS=$(cat broadcast/DeployAcademicNFT.s.sol/11155111/run-latest.json | grep -oE '"contractAddress": "[^"]+"' | head -n 1 | cut -d'"' -f4)
fi

echo "✅ Contract Address: $CONTRACT_ADDRESS"

if [ ! -z "$CONTRACT_ADDRESS" ]; then
    echo "Updating backend/.env..."
    sed -i '' "s|BLOCKCHAIN_CONTRACT_ADDRESS=.*|BLOCKCHAIN_CONTRACT_ADDRESS=$CONTRACT_ADDRESS|g" ../backend/.env
    
    echo "Updating database table smart_contracts..."
    # Read ABI from out/AcademicNFT.sol/AcademicNFT.json
    ABI_JSON=$(cat out/AcademicNFT.sol/AcademicNFT.json | python3 -c "import sys, json; print(json.dumps(json.load(sys.stdin)['abi']))")
    
    cd ../backend
    php -r "
    require 'vendor/autoload.php';
    \$app = require_once 'bootstrap/app.php';
    \$kernel = \$app->make(Illuminate\Contracts\Console\Kernel::class);
    \$kernel->bootstrap();
    
    use Illuminate\Support\Facades\DB;
    
    \$ten = 'AcademicNFT';
    \$diaChi = '$CONTRACT_ADDRESS';
    \$loai = 'ERC721';
    
    // We pass ABI_JSON through env or direct variable to avoid escaping issues in shell
    \$abi = getenv('ABI_VAL');
    if (empty(\$abi)) {
        \$abi = <<<'CODE'
$ABI_JSON
CODE;
    }
    
    DB::table('smart_contracts')->updateOrInsert(
        ['id_smart_contract' => 'AcademicNFT'],
        [
            'ten_contract' => \$ten,
            'dia_chi_contract' => \$diaChi,
            'loai_contract' => \$loai,
            'abi' => \$abi,
            'trang_thai' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]
    );
    echo \"\n✅ Database smart_contracts table updated successfully.\n\";
    "
else
    echo "❌ Deployment failed, contract address not found."
fi
