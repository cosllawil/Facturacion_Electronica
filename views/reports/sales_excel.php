<?php
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"Reporte_Ventas_Intifact_" . date('Y_m_d_H_i') . ".xls\"");
header("Pragma: no-cache");
header("Expires: 0");

$fmt = fn($n) => (float)$n; // En XML mandamos números crudos, y aplicamos formato por estilo
echo '<?xml version="1.0"?>' . "\n";
echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
    xmlns:o="urn:schemas-microsoft-com:office:office"
    xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
    xmlns:html="http://www.w3.org/TR/REC-html40">
    <DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
        <Author>Sistema Facturacion</Author>
        <Created><?= date('Y-m-d\TH:i:s\Z') ?></Created>
    </DocumentProperties>
    <Styles>
        <Style ss:ID="Default" ss:Name="Normal">
            <Alignment ss:Vertical="Bottom" /><Borders/><Font ss:FontName="Calibri" ss:Size="11" ss:Color="#000000" /><Interior/><NumberFormat/><Protection/>
        </Style>
        <Style ss:ID="sTitle">
            <Alignment ss:Horizontal="Center" ss:Vertical="Center" /><Font ss:FontName="Calibri" ss:Size="18" ss:Color="#1e3a8a" ss:Bold="1" />
        </Style>
        <Style ss:ID="sSubtitle">
            <Alignment ss:Horizontal="Center" ss:Vertical="Center" /><Font ss:FontName="Calibri" ss:Size="11" ss:Color="#6b7280" />
        </Style>
        <Style ss:ID="sSectionTitle">
            <Font ss:FontName="Calibri" ss:Size="14" ss:Bold="1" />
        </Style>
        <Style ss:ID="sKPIName">
            <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#6b7280" />
        </Style>
        <Style ss:ID="sKPIValue">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><Font ss:FontName="Calibri" ss:Size="20" ss:Color="#10b981" ss:Bold="1" />
        </Style>
        <Style ss:ID="sKPIValueNum">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><Font ss:FontName="Calibri" ss:Size="20" ss:Color="#10b981" ss:Bold="1" /><NumberFormat ss:Format="#,##0" />
        </Style>
        <Style ss:ID="sKPIValueMoney">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><Font ss:FontName="Calibri" ss:Size="20" ss:Color="#10b981" ss:Bold="1" /><NumberFormat ss:Format="&quot;S/&quot;#,##0.00" />
        </Style>
        <Style ss:ID="sHeader">
            <Alignment ss:Horizontal="Center" ss:Vertical="Center" /><Interior ss:Color="#1e293b" ss:Pattern="Solid" /><Font ss:FontName="Calibri" ss:Size="11" ss:Color="#ffffff" ss:Bold="1" />
        </Style>
        <Style ss:ID="sHeaderLeft">
            <Alignment ss:Horizontal="Left" ss:Vertical="Center" /><Interior ss:Color="#1e293b" ss:Pattern="Solid" /><Font ss:FontName="Calibri" ss:Size="11" ss:Color="#ffffff" ss:Bold="1" />
        </Style>
        <Style ss:ID="sCenter">
            <Alignment ss:Horizontal="Center" ss:Vertical="Bottom" />
        </Style>
        <Style ss:ID="sRight">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" />
        </Style>
        <Style ss:ID="sMoney">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><NumberFormat ss:Format="&quot;S/&quot;#,##0.00" />
        </Style>
        <Style ss:ID="sMoneyBg">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><Interior ss:Color="#e6ffe6" ss:Pattern="Solid" /><Font ss:Bold="1" /><NumberFormat ss:Format="&quot;S/&quot;#,##0.00" />
        </Style>
        <Style ss:ID="sMoneyTotalsBg">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><Interior ss:Color="#ccffcc" ss:Pattern="Solid" /><Font ss:Bold="1" /><NumberFormat ss:Format="&quot;S/&quot;#,##0.00" />
        </Style>
        <Style ss:ID="sTotalLabel">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><Font ss:Color="#4b5563" ss:Bold="1" />
        </Style>
        <Style ss:ID="sPercent">
            <Alignment ss:Horizontal="Right" ss:Vertical="Bottom" /><NumberFormat ss:Format="0.00%" />
        </Style>
    </Styles>

    <!-- PESTAÑA 1: RESUMEN -->
    <Worksheet ss:Name="Resumen">
        <Table>
            <Column ss:AutoFitWidth="0" ss:Width="110" />
            <Column ss:AutoFitWidth="0" ss:Width="90" />
            <Column ss:AutoFitWidth="0" ss:Width="90" />
            <Column ss:AutoFitWidth="0" ss:Width="80" />

            <Row ss:Height="25">
                <Cell ss:MergeAcross="3" ss:StyleID="sTitle"><Data ss:Type="String">REPORTE DE VENTAS</Data></Cell>
            </Row>
            <Row>
                <Cell ss:MergeAcross="3" ss:StyleID="sSubtitle"><Data ss:Type="String">Periodo: <?= htmlspecialchars($periodLabel) ?> | Generado: <?= date('d/m/Y, g:i:s a') ?></Data></Cell>
            </Row>
            <Row></Row>

            <!-- INDICADORES CLAVE -->
            <Row>
                <Cell ss:MergeAcross="1" ss:StyleID="sSectionTitle"><Data ss:Type="String">INDICADORES CLAVE</Data></Cell>
            </Row>
            <Row>
                <Cell ss:MergeAcross="1" ss:StyleID="sKPIName"><Data ss:Type="String">Total Transacciones</Data></Cell>
                <Cell ss:MergeAcross="1" ss:StyleID="sKPIName"><Data ss:Type="String">Ingresos Totales</Data></Cell>
            </Row>
            <Row>
                <Cell ss:MergeAcross="1" ss:StyleID="sKPIValueNum"><Data ss:Type="Number"><?= (float)($kpis['total_trans'] ?? 0) ?></Data></Cell>
                <Cell ss:MergeAcross="1" ss:StyleID="sKPIValueMoney"><Data ss:Type="Number"><?= (float)($kpis['ingresos'] ?? 0) ?></Data></Cell>
            </Row>
            <Row></Row>

            <!-- METODOS DE PAGO -->
            <Row>
                <Cell ss:MergeAcross="3" ss:StyleID="sSectionTitle"><Data ss:Type="String">DISTRIBUCION POR METODO DE PAGO</Data></Cell>
            </Row>
            <Row>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Método</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Transacciones</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Total</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Porcentaje</Data></Cell>
            </Row>
            <?php foreach ($metodosPago as $m): ?>
                <Row>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($m['metodo']) ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="Number"><?= (float)$m['cnt'] ?></Data></Cell>
                    <Cell ss:StyleID="sMoneyBg"><Data ss:Type="Number"><?= (float)$m['total'] ?></Data></Cell>
                    <Cell ss:StyleID="sPercent"><Data ss:Type="Number"><?= ((float)$m['pct']) / 100 ?></Data></Cell>
                </Row>
            <?php endforeach; ?>
        </Table>
    </Worksheet>

    <!-- PESTAÑA 2: DETALLE -->
    <Worksheet ss:Name="Detalle Ventas">
        <Table>
            <Column ss:AutoFitWidth="0" ss:Width="65" />
            <Column ss:AutoFitWidth="0" ss:Width="65" />
            <Column ss:AutoFitWidth="0" ss:Width="55" />
            <Column ss:AutoFitWidth="0" ss:Width="80" />
            <Column ss:AutoFitWidth="0" ss:Width="100" />
            <Column ss:AutoFitWidth="0" ss:Width="120" />
            <Column ss:AutoFitWidth="0" ss:Width="70" />
            <Column ss:AutoFitWidth="0" ss:Width="80" />
            <Column ss:AutoFitWidth="0" ss:Width="65" />
            <Column ss:AutoFitWidth="0" ss:Width="65" />
            <Column ss:AutoFitWidth="0" ss:Width="70" />
            <Column ss:AutoFitWidth="0" ss:Width="80" />

            <Row ss:Height="25">
                <Cell ss:MergeAcross="11" ss:StyleID="sTitle"><Data ss:Type="String">DETALLE DE TRANSACCIONES</Data></Cell>
            </Row>
            <Row>
                <Cell ss:MergeAcross="11" ss:StyleID="sSubtitle"><Data ss:Type="String">Periodo: <?= htmlspecialchars($periodLabel) ?></Data></Cell>
            </Row>
            <Row></Row>

            <Row>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Número</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Fecha</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Hora</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Ubicación</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Vendedor</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Cliente</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Documento</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Método Pago</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Subtotal</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">IGV</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Total</Data></Cell>
                <Cell ss:StyleID="sHeader"><Data ss:Type="String">Comprobante</Data></Cell>
            </Row>
            <?php
            $sumSubtotal = 0;
            $sumIgv = 0;
            $sumTotal = 0;
            foreach ($detalles as $d):
                $sumSubtotal += (float)$d['subtotal'];
                $sumIgv      += (float)$d['igv'];
                $sumTotal    += (float)$d['total'];
            ?>
                <Row>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($d['numero']) ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= date('d/m/Y', strtotime($d['fecha'])) ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= date('h:i a', strtotime($d['hora'])) ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($d['ubicacion']) ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($d['vendedor']) ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($d['cliente'] ?? '-') ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($d['documento'] ?? '-') ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($d['metodo_pago']) ?></Data></Cell>
                    <Cell ss:StyleID="sMoneyBg"><Data ss:Type="Number"><?= (float)$d['subtotal'] ?></Data></Cell>
                    <Cell ss:StyleID="sMoneyBg"><Data ss:Type="Number"><?= (float)$d['igv'] ?></Data></Cell>
                    <Cell ss:StyleID="sMoneyBg"><Data ss:Type="Number"><?= (float)$d['total'] ?></Data></Cell>
                    <Cell ss:StyleID="sCenter"><Data ss:Type="String"><?= htmlspecialchars($d['comprobante']) ?></Data></Cell>
                </Row>
            <?php endforeach; ?>

            <Row>
                <Cell ss:Index="8" ss:StyleID="sTotalLabel"><Data ss:Type="String">TOTALES:</Data></Cell>
                <Cell ss:StyleID="sMoneyTotalsBg"><Data ss:Type="Number"><?= $sumSubtotal ?></Data></Cell>
                <Cell ss:StyleID="sMoneyTotalsBg"><Data ss:Type="Number"><?= $sumIgv ?></Data></Cell>
                <Cell ss:StyleID="sMoneyTotalsBg"><Data ss:Type="Number"><?= $sumTotal ?></Data></Cell>
            </Row>
        </Table>
    </Worksheet>
</Workbook>
