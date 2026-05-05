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

echo "--- VERIFYING PHASE 1 ---\n";

// 1. Check Database
try {
    $db = \app\Core\Database::getInstance()->getConnection();
    $stmt = $db->query("DESCRIBE sales");
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $required = ['external_id', 'hash_cpe', 'xml_path', 'cdr_path'];
    $missing = array_diff($required, $cols);
    
    if (empty($missing)) {
        echo "[OK] Sales table schema updated.\n";
    } else {
        echo "[ERROR] Missing columns in sales: " . implode(', ', $missing) . "\n";
    }
} catch (Exception $e) {
    echo "[ERROR] Database: " . $e->getMessage() . "\n";
}

// 2. Check Service and Greenter
try {
    $sunat = new \app\Services\SunatService();
    $status = $sunat->testConnection();
    if ($status['success']) {
        echo "[OK] SunatService initialized correctly (Greenter loaded).\n";
        echo "     Mode: " . $status['mode'] . "\n";
    }
} catch (Error $e) {
    echo "[ERROR] Failed to load Greenter or SunatService: " . $e->getMessage() . "\n";
} catch (Exception $e) {
     echo "[ERROR] Service error: " . $e->getMessage() . "\n";
}

echo "--- VERIFICATION COMPLETE ---\n";
