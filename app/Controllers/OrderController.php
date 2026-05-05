<?php

namespace app\Controllers;

class OrderController
{
    public function index()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /Facturacion_Electronica/login');
            exit;
        }

        // Define title for the layout
        $title = "Pedidos";
        
        // Include layout and view
        require_once __DIR__ . '/../../views/layout/header.php';
        require_once __DIR__ . '/../../views/layout/sidebar.php';
        require_once __DIR__ . '/../../views/orders/index.php';
        require_once __DIR__ . '/../../views/layout/footer.php';
    }
}
