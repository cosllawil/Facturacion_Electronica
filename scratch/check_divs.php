<?php
$content = file_get_contents('c:/www/Apache24/htdocs/Facturacion_Electronica/views/vouchers/show.php');
$open = substr_count($content, '<div');
$close = substr_count($content, '</div');
echo "Open: $open, Close: $close\n";
if ($open !== $close) {
    echo "MISMATCH DETECTED!\n";
} else {
    echo "Balanced.\n";
}
