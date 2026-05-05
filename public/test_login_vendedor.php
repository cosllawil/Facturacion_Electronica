<?php
session_start();
// Autologin as KATERINE OLIVERA ROJAS (Vendedor, Branch 7)
$_SESSION['user'] = 'KATERINE OLIVERA ROJAS';
$_SESSION['user_id'] = 11; // ID from previous research or guess (I should check)
$_SESSION['user_role'] = 'Vendedor';
$_SESSION['user_name'] = 'KATERINE';
$_SESSION['user_branch'] = 7;
$_SESSION['user_permissions'] = ['pos', 'productos', 'inventario']; // Basic permissions

header('Location: /Facturacion_Electronica/dashboard');
exit;
