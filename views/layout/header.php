<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'FactuRix Admin'; ?></title>
    <script>
        window.BASE_URL = '/Facturacion_Electronica';
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="/Facturacion_Electronica/public/assets/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Facturacion_Electronica/public/assets/css/style.css">

    <!-- Scripts (Static and Dynamic) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/Facturacion_Electronica/public/assets/js/premium-alerts.js?v=<?php echo time(); ?>"></script>
    <script src="/Facturacion_Electronica/public/assets/js/app.js?v=1.1.1" defer></script>

    <!-- Dynamic Styles -->
    <?php if (isset($styles) && is_array($styles)): ?>
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="/Facturacion_Electronica/public/assets/css/<?php echo $style; ?>.css">
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Dynamic Scripts (must load before Alpine) -->
    <?php if (isset($scripts) && is_array($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <?php if (strpos($script, 'http') === 0 || strpos($script, '//') === 0): ?>
                <script src="<?php echo $script; ?>" defer></script>
            <?php else: ?>
                <script src="/Facturacion_Electronica/public/assets/js/<?php echo $script; ?>.js?v=<?php echo time(); ?>" defer></script>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Alpine.js (defer ensures it runs after all scripts are ready) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-white flex min-h-screen">