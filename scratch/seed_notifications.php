<?php
require_once 'app/Core/Env.php';

// Autoload (Matching index.php)
spl_autoload_register(function ($class) {
    $file = str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load environment variables
\app\Core\Env::load('.env');

// Use the app's existing model
$m = new app\Models\Notification();
for($i=1; $i<=15; $i++) {
    $m->create([
        'user_id' => 1,
        'type' => 'LOW_STOCK',
        'title' => 'Test Notification '.$i,
        'message' => 'Esta es una notificación de prueba para verificar la paginación '.$i
    ]);
}
echo "Done!\n";
