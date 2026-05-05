<?php
require_once __DIR__ . '/../app/Core/Env.php';
\app\Core\Env::load(__DIR__ . '/../.env');

// Autoload (Composer)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Autoload (Core)
spl_autoload_register(function ($class) {
    $file = str_replace('\\', '/', $class) . '.php';
    $baseDir = __DIR__ . '/../';
    if (file_exists($baseDir . $file)) {
        require_once $baseDir . $file;
    }
});

echo "--- TESTING XML GENERATION ---\n";

try {
    $saleModel = new \app\Models\Sale();
    $history = $saleModel->getHistory(['limit' => 1]);
    
    if (empty($history)) {
        die("No sales found in database.\n");
    }

    $saleId = $history[0]['id'];
    $sale = $saleModel->getSaleDetail($saleId);

    echo "Testing with Sale ID: $saleId (Number: {$sale['voucher_number']})\n";

    $sunatService = new \app\Services\SunatService();
    $result = $sunatService->generateSignedXml($sale);

    if ($result['success']) {
        echo "[OK] XML Generated and Signed successfully!\n";
        echo "     File: {$result['file_name']}\n";
        echo "     Hash: {$result['hash']}\n";
        echo "     Path: {$result['path']}\n";
        
        // Check if file exists
        if (file_exists($result['path'])) {
            echo "[OK] Physical file exists on disk.\n";
        } else {
            echo "[ERROR] File not found on disk!\n";
        }
    } else {
        echo "[ERROR] Failed to generate XML.\n";
    }

} catch (Exception $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
}

echo "--- TEST COMPLETE ---\n";
