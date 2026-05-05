<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket - <?= $sale['voucher_number'] ?></title>
    <style>
        /* Dynamic Thermal Sizes */
        <?php if($size == 58): ?>
        @page {
            margin: 0;
            size: 58mm auto;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 9px;
            line-height: 1.1;
            margin: 0;
            padding: 3mm;
            width: 52mm;
            color: #000;
            background: #fff;
        }
        <?php else: ?>
        @page {
            margin: 0;
            size: 80mm auto;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            line-height: 1.2;
            margin: 0;
            padding: 5mm;
            width: 70mm;
            color: #000;
            background: #fff;
        }
        <?php endif; ?>

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .uppercase {
            text-transform: uppercase;
        }

        /* Header Styles */
        .header {
            margin-bottom: 10px;
        }

        .logo {
            max-width: 40mm;
            height: auto;
            margin: 0 auto 5px auto;
            display: block;
        }

        .company-name {
            font-size: 14px;
            font-weight: 900;
            margin: 2px 0;
            line-height: 1.1;
        }

        .company-info {
            font-size: 10px;
            margin: 1px 0;
        }

        /* Divider */
        .divider {
            margin: 8px 0;
            border-top: 1px dashed #000;
        }

        .double-divider {
            margin: 8px 0;
            border-top: 1px double #000;
            height: 2px;
        }

        /* Voucher Details */
        .voucher-title {
            font-size: 13px;
            font-weight: 800;
            margin: 5px 0;
        }

        .voucher-number {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        /* Info Grid */
        .info-section {
            font-size: 10px;
            margin-bottom: 5px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        .info-label {
            font-weight: bold;
        }

        /* Items Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        th {
            font-size: 10px;
            text-align: left;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
        }

        td {
            padding: 4px 0;
            vertical-align: top;
            font-size: 10px;
        }

        .col-qty {
            width: 15%;
            text-align: center;
        }

        .col-desc {
            width: 55%;
        }

        .col-total {
            width: 30%;
            text-align: right;
        }

        .item-row td {
            border-bottom: 0.5px solid #eee;
        }

        .item-details {
            font-size: 9px;
            color: #333;
        }

        /* Totals Area */
        .totals-section {
            margin-top: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 11px;
        }

        .grand-total {
            font-size: 16px;
            font-weight: 900;
            padding-top: 6px;
            border-top: 1px dashed #000;
            margin-top: 5px;
        }

        /* Footer */
        .footer {
            margin-top: 20px;
            margin-bottom: 10mm;
            font-size: 9px;
            line-height: 1.4;
        }

        .qr-placeholder {
            width: 30mm;
            height: 30mm;
            border: 1px solid #000;
            margin: 10px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
        }

        /* Standard browser elements removal */
        @media print {
            body {
                margin: 0;
                padding: 5mm;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <!-- Header Section -->
    <div class="header text-center">
        <?php if (!empty($company['logo'])): ?>
            <img src="<?= $company['logo'] ?>" class="logo" alt="Logo">
        <?php endif; ?>
        <div class="company-name uppercase"><?= $company['company_name'] ?></div>
        <div class="company-info font-bold uppercase">RUC: <?= $company['ruc'] ?></div>
        <div class="company-info"><?= $company['address'] ?></div>
        <div class="company-info">TELF: <?= $company['phone'] ?></div>
    </div>

    <div class="divider"></div>

    <!-- Voucher Identity -->
    <div class="text-center group">
        <div class="voucher-title uppercase"><?= $sale['voucher_type'] ?> ELECTRÓNICA</div>
        <div class="voucher-number"><?= $sale['voucher_number'] ?></div>
    </div>

    <div class="divider"></div>

    <!-- Customer and Sale Data -->
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">FECHA:</span>
            <span><?= date('d/m/Y', strtotime($sale['created_at'])) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">HORA:</span>
            <span><?= date('H:i:s', strtotime($sale['created_at'])) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">CLIENTE:</span>
            <span class="uppercase"><?= $sale['customer_name'] ?: 'PÚBLICO GENERAL' ?></span>
        </div>
        <?php if (!empty($sale['document_number'])): ?>
            <div class="info-row">
                <span class="info-label">DOC:</span>
                <span><?= $sale['document_number'] ?></span>
            </div>
        <?php endif; ?>
        <div class="info-row">
            <span class="info-label">VENDEDOR:</span>
            <span class="uppercase"><?= $sale['seller_name'] ?></span>
        </div>
    </div>

    <div class="double-divider"></div>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th class="col-qty">CANT</th>
                <th class="col-desc">DESCRIPCIÓN</th>
                <th class="col-total">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sale['items'] as $item): ?>
                <tr class="item-row">
                    <td class="col-qty font-bold"><?= $item['qty'] ?></td>
                    <td class="col-desc">
                        <div class="uppercase"><?= $item['product_name'] ?></div>
                        <div class="item-details">S/ <?= number_format($item['price'], 2) ?> c/u</div>
                    </td>
                    <td class="col-total font-bold"><?= number_format($item['price'] * $item['qty'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="double-divider"></div>

    <!-- Summary Totals -->
    <div class="totals-section">
        <?php
        $subtotal = $sale['total'] / 1.18;
        $igv = $sale['total'] - $subtotal;
        ?>
        <div class="total-row">
            <span>OP. GRAVADA:</span>
            <span>S/ <?= number_format($subtotal, 2) ?></span>
        </div>
        <div class="total-row">
            <span>I.G.V. (18%):</span>
            <span>S/ <?= number_format($igv, 2) ?></span>
        </div>
        <div class="total-row grand-total">
            <span>TOTAL:</span>
            <span>S/ <?= number_format($sale['total'], 2) ?></span>
        </div>
    </div>

    <?php
    // Construct the URL for direct digital access
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . '://' . $host . '/Facturacion_Electronica';
    $qrUrlData = $baseUrl . '/ventas/ver/' . $sale['id'];

    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qrUrlData);
    ?>
    <!-- Footer Area -->
    <div class="footer text-center">
        <div class="qr-container">
            <img src="<?= $qrUrl ?>" alt="QR Code" style="width: 35mm; height: 35mm; margin: 10px auto; image-rendering: pixelated;">
        </div>
        <p class="font-bold">¡GRACIAS POR SU PREFERENCIA!</p>
        <p>Representación impresa de la <?= $sale['voucher_type'] ?> Electrónica.</p>
        <p>Consulte su documento en nuestra web.</p>
        <div class="divider"></div>
        <p class="font-bold uppercase">Software: Posventa v1.0</p>
    </div>

</body>

</html>