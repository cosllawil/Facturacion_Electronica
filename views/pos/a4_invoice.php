<?php

use app\Helpers\NumberHelper;

// Prepare Series and Number
$parts = explode('-', $sale['voucher_number']);
$series = $parts[0] ?? 'B001';
$number = $parts[1] ?? '000001';

// Totals Calculation
$subtotal = $sale['total'] / 1.18;
$igv = $sale['total'] - $subtotal;

// QR Code Data String (SUNAT Format)
$qrDataStr = implode('|', [
    $company['ruc'],
    ($sale['voucher_type'] === 'BOLETA' ? '03' : '01'),
    $series,
    $number,
    number_format($igv, 2, '.', ''),
    number_format($sale['total'], 2, '.', ''),
    date('Y-m-d', strtotime($sale['created_at'])),
    ($sale['document_number'] && strlen($sale['document_number']) == 11 ? '6' : '1'),
    $sale['document_number'] ?: '00000000'
]);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qrDataStr);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?= $sale['voucher_type'] ?> - <?= $sale['voucher_number'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 1.2cm;
            color: #0f172a;
            background: #fff;
            line-height: 1.5;
            font-size: 11px;
        }

        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: #A30D2D;
            color: white;
            border-radius: 0.75rem;
            /* rounded-xl */
            padding: 12px 20px;
            /* px-5 py-3 */
            font-size: 11px;
            /* text-xs */
            font-weight: 600;
            /* font-semibold */
            text-transform: uppercase;
            /* uppercase */
            letter-spacing: 0.1em;
            /* tracking-widest */
            box-shadow: 0 10px 15px -3px rgba(163, 13, 45, 0.2);
            /* shadow-lg shadow-red-900/20 */
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            /* gap-2 */
            cursor: pointer;
        }

        .btn-primary:hover {
            background: rgba(128, 28, 61, 0.9);
            /* hover:bg-[#801c3d]/90 */
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 1.2cm;
            }
        }

        /* Header Layout */
        .wrapper {
            max-width: 100%;
            margin: 0 auto;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
        }

        .company-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .logo-box {
            margin-bottom: 5px;
        }

        .logo-img {
            height: 45px;
            width: auto;
            opacity: 0.6;
        }

        .company-name {
            font-size: 24px;
            font-weight: 800;
            margin: 5px 0 0 0;
            letter-spacing: -0.5px;
        }

        .company-ruc {
            font-size: 16px;
            font-weight: 700;
            color: #000;
            margin-top: 2px;
        }

        .company-info {
            font-size: 12px;
            color: #000000ff;
            margin-top: 1px;
            font-weight: 400;
        }

        .voucher-box {
            width: 320px;
            border: 2px solid #000;
            border-radius: 15px;
            /* More rounded */
            text-align: center;
            padding: 20px 0;
            background: #fff;
        }

        .v-label {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .v-ruc {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .v-number {
            font-size: 16px;
            font-weight: 600;
            color: #000;
        }

        /* Secondary Info Grid */
        .info-bar {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .info-cell {
            flex: 1;
            background: #F3F4F6;
            border-radius: 8px;
            padding: 15px 20px;
        }

        .info-title {
            font-size: 11px;
            color: #6B7280;
            margin-bottom: 3px;
        }

        .info-text {
            font-size: 14px;
            font-weight: 600;
            color: #000;
        }

        /* Table Style */
        .items-container {
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #E5E7EB;
            color: #111827;
            text-align: left;
            padding: 12px 15px;
            font-size: 13px;
            font-weight: 700;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        tbody td {
            padding: 15px;
            border-bottom: 1px solid #E5E7EB;
            font-size: 13px;
        }

        .font-bold {
            font-weight: 700;
        }

        /* Summary Area with QR on Left */
        .summary-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 30px;
        }

        .qr-medium-box {
            padding: 5px;
        }

        .qr-medium {
            width: 130px;
            height: 130px;
            display: block;
        }

        .totals-box {
            width: 320px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            font-size: 13px;
        }

        .total-row.grand {
            margin-top: 15px;
            font-size: 20px;
            font-weight: 800;
            border-top: 2px solid #000;
            padding-top: 10px;
        }

        /* Payment Section */
        .payment-highlight {
            background: #F3F4F6;
            border-radius: 8px;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .payment-block {
            text-align: center;
        }

        .payment-label {
            font-size: 11px;
            color: #6B7280;
            margin-bottom: 5px;
        }

        .payment-value {
            font-size: 15px;
            font-weight: 700;
        }

        .word-amount-bar {
            background: #F3F4F6;
            padding: 15px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 30px;
        }

        /* Final Footer */
        .final-footer {
            text-align: center;
            border-top: 1px solid #E5E7EB;
            padding-top: 15px;
        }

        .final-footer p {
            margin: 3px 0;
            font-size: 11px;
            color: #4B5563;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Imprimir Comprobante
        </button>
    </div>

    <div class="wrapper">
        <!-- Header Section -->
        <div class="header-top">
            <div class="company-col">
                <div class="logo-box">
                    <?php if (!empty($company['logo'])): ?>
                        <img src="<?= $company['logo'] ?>" class="logo-img" alt="Logo">
                    <?php else: ?>
                        <!-- Fallback logo - simple refresh arrows icon as asked -->
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 4v6h-6"></path>
                            <path d="M1 20v-6h6"></path>
                            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                        </svg>
                    <?php endif; ?>
                </div>
                <h1 class="company-name"><?= $company['company_name'] ?></h1>
                <p class="company-ruc">RUC: <?= $company['ruc'] ?></p>
                <p class="company-info"><?= $sale['branch_name'] ?: 'Sucursal Principal' ?></p>
                <p class="company-info"><?= $company['address'] ?></p>
            </div>

            <div class="voucher-box">
                <div class="v-label">BOLETA DE VENTA ELECTRÓNICA</div>
                <div class="v-ruc">RUC: <?= $company['ruc'] ?></div>
                <div class="v-number"><?= $sale['voucher_number'] ?></div>
            </div>
        </div>

        <!-- Information Boxes -->
        <div class="info-bar">
            <div class="info-cell">
                <div class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Fecha de emisión</div>
                <div class="info-text">
                    <?php
                    $dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
                    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
                    $fecha = strtotime($sale['created_at']);
                    echo date('d', $fecha) . ' de ' . $meses[date('n', $fecha) - 1] . ' de ' . date('Y', $fecha) . ', ' . date('h:i A', $fecha);
                    ?>
                </div>
            </div>
            <div class="info-cell">
                <div class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Vendedor</div>
                <div class="info-text"><?= $sale['seller_name'] ?: 'Sistema' ?></div>
            </div>
        </div>

        <!-- Client Info (Simplified as per image focus, but keeps context) -->
        <div style="margin-bottom: 20px; padding-left: 5px;">
            <span style="font-weight: 800; text-transform: uppercase;">Adquiriente:</span>
            <span style="font-weight: 500;"><?= $sale['customer_name'] ?: 'PÚBLICO GENERAL' ?></span>
            <?php if ($sale['document_number']): ?>
                <span style="margin-left: 20px; font-weight: 800;">DOC:</span> <?= $sale['document_number'] ?>
            <?php endif; ?>
        </div>

        <!-- Items Table -->
        <div class="items-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50%;">Descripción</th>
                        <th class="text-center" style="width: 10%;">Cantidad</th>
                        <th class="text-center" style="width: 20%;">Valor Unit.</th>
                        <th class="text-center" style="width: 20%;">Importe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sale['items'] as $item): ?>
                        <tr>
                            <td class="font-bold uppercase"><?= $item['product_name'] ?></td>
                            <td class="text-center"><?= $item['qty'] ?></td>
                            <td class="text-center">S/ <?= number_format($item['price'], 2) ?></td>
                            <td class="text-center font-bold">S/ <?= number_format($item['price'] * $item['qty'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Totals & Recap with QR on Left -->
        <div class="summary-wrapper">
            <div class="qr-medium-box">
                <img src="<?= $qrUrl ?>" class="qr-medium" alt="QR SUNAT">
            </div>
            <div class="totals-box">
                <div class="total-row">
                    <span class="label">Op. Gravada:</span>
                    <span class="value">S/ <?= number_format($subtotal, 2) ?></span>
                </div>
                <div class="total-row">
                    <span class="label">IGV (18%):</span>
                    <span class="value">S/ <?= number_format($igv, 2) ?></span>
                </div>
                <div class="total-row grand">
                    <span class="label">IMPORTE TOTAL:</span>
                    <span class="value">S/ <?= number_format($sale['total'], 2) ?></span>
                </div>
            </div>
        </div>

        <!-- Payment Highlight (Side by Side) -->
        <div class="payment-highlight">
            <div class="payment-block">
                <div class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Forma de pago</div>
                <div class="payment-value"><?= $sale['payment_method_name'] ?: 'Efectivo' ?></div>
            </div>
            <div class="payment-block">
                <div class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Monto recibido</div>
                <div class="payment-value">S/ <?= number_format($sale['total'], 2) ?></div>
            </div>
        </div>

        <!-- Amount in Words -->
        <div class="word-amount-bar">
            <?= NumberHelper::montoEnLetras($sale['total']) ?>
        </div>

        <!-- Final Footer -->
        <div class="final-footer">
            <p>¡Gracias por su compra!</p>
            <p>Representación impresa de la Boleta Electrónica - Consulte en www.sunat.gob.pe</p>
        </div>
    </div>
</body>

</html>