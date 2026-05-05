<?php
$fmt    = fn($n) => 'S/ ' . number_format((float)$n, 2);
$fmtInt = fn($n) => number_format((int)$n);
$periodOptions = [
    'today'     => 'Hoy',
    'yesterday' => 'Ayer',
    'last7'     => 'Últimos 7 días',
    'week'      => 'Esta semana',
    'last30'    => 'Últimos 30 días',
    'month'     => 'Este mes',
    'year'      => 'Este año',
];
// Encode chart data for JS
$tendenciaJson   = json_encode($tendencia   ?? []);
$posVsOnlineJson = json_encode($posVsOnline ?? []);
$metodosPagoJson = json_encode($metodosPago ?? []);
$porSucursalJson = json_encode($porSucursal ?? []);
$tipoCompJson    = json_encode($tipoComp    ?? []);
$actPorHoraJson  = json_encode($actPorHora  ?? []);
$topVendJson     = json_encode($topVendedores ?? []);
$sucursalOpts  = array_column($porSucursal ?? [], 'sucursal');
?>

<div class="p-8 space-y-6 max-w-7xl mx-auto">

    <!-- ===== HEADER ===== -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Análisis de Ventas</h1>
            <p class="text-sm text-gray-500 font-medium">Monitoreo detallado de transacciones diarias y rendimiento de canales</p>
        </div>


        <div class="sv-controls">
            <?php
            // Build current options labels
            $curPeriodLabel  = $periodOptions[$period ?? 'month'] ?? 'Este mes';
            $curBranchLabel  = 'Todas las Sucursales';
            foreach (($branches ?? []) as $b) {
                if (($branch ?? 'all') == $b['id']) {
                    $curBranchLabel = $b['name'];
                    break;
                }
            }
            ?>

            <!-- Hidden form for submissions -->
            <form method="GET" action="" id="sv-filter-form">
                <input type="hidden" name="period" id="hPeriod" value="<?= htmlspecialchars($period ?? 'month') ?>">
                <input type="hidden" name="branch" id="hBranch" value="<?= htmlspecialchars($branch ?? 'all') ?>">
                <?php if (($period ?? '') === 'custom'): ?>
                    <input type="hidden" name="from" id="hFrom" value="<?= htmlspecialchars($from ?? '') ?>">
                    <input type="hidden" name="to" id="hTo" value="<?= htmlspecialchars($to   ?? '') ?>">
                <?php endif; ?>
            </form>

            <!-- Período dropdown -->
            <div class="sv-dropdown" x-data="{ open: false }" @click.away="open = false">
                <button type="button" class="sv-dropdown-btn" :class="{ open }" @click="open = !open">
                    <svg class="icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span class="label" id="lblPeriod"><?= htmlspecialchars($curPeriodLabel) ?></span>
                    <svg class="chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </button>
                <div class="sv-dropdown-panel" x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    <?php foreach ($periodOptions as $val => $lbl): ?>
                        <div class="sv-dropdown-option <?= ($period ?? 'month') === $val ? 'selected' : '' ?>"
                            onclick="document.getElementById('hPeriod').value='<?= $val ?>'; document.getElementById('lblPeriod').textContent='<?= addslashes($lbl) ?>'; document.getElementById('sv-filter-form').submit();">
                            <span><?= $lbl ?></span>
                            <?php if (($period ?? 'month') === $val): ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sucursal dropdown -->
            <div class="sv-dropdown" x-data="{ open: false }" @click.away="open = false">
                <button type="button" class="sv-dropdown-btn" :class="{ open }" @click="open = !open">
                    <svg class="icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                    <span class="label" id="lblBranch"><?= htmlspecialchars($curBranchLabel) ?></span>
                    <svg class="chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </button>
                <div class="sv-dropdown-panel" x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    <div class="sv-dropdown-option <?= ($branch ?? 'all') === 'all' ? 'selected' : '' ?>"
                        onclick="document.getElementById('hBranch').value='all'; document.getElementById('lblBranch').textContent='Todas'; document.getElementById('sv-filter-form').submit();">
                        <span>Todas</span>
                        <?php if (($branch ?? 'all') === 'all'): ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        <?php endif; ?>
                    </div>
                    <?php foreach (($branches ?? []) as $b): ?>
                        <div class="sv-dropdown-option <?= ($branch ?? 'all') == $b['id'] ? 'selected' : '' ?>"
                            onclick="document.getElementById('hBranch').value='<?= $b['id'] ?>'; document.getElementById('lblBranch').textContent='<?= addslashes(htmlspecialchars($b['name'])) ?>'; document.getElementById('sv-filter-form').submit();">
                            <span><?= htmlspecialchars($b['name']) ?></span>
                            <?php if (($branch ?? 'all') == $b['id']): ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Exportar Excel -->
            <button type="button" class="sv-btn-export" onclick="exportarExcelVentas()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                Exportar Excel
            </button>
        </div>
    </div>

    <!-- ===== KPI CARDS ===== -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Transacciones -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Transacciones</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmtInt($kpis['total_trans'] ?? 0) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1"><?= $kpis['pct_pos'] ?? 0 ?>% TIENDA / <?= $kpis['pct_online'] ?? 0 ?>% WEB</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ingresos Totales</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmt($kpis['ingresos'] ?? 0) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">PROMEDIO DIARIO: <?= $fmt($kpis['promedio_diario'] ?? 0) ?></p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Mejor Día</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" title="<?= htmlspecialchars($kpis['mejor_dia'] ?: '—') ?>"><?= htmlspecialchars($kpis['mejor_dia'] ?: '—') ?> </span>
                    <p class="text-[10px] text-gray-900 mt-1">PICO DE VENTAS: <?= $fmt($kpis['mejor_dia_total'] ?? 0) ?></p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Hora Pico</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= htmlspecialchars($kpis['hora_pico'] ?: '—') ?></span>
                    <p class="text-[10px] text-gray-900 mt-1"><?= $kpis['hora_pico_cnt'] ?? 0 ?> TRANSACCIONES REALIZADAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- ===== TENDENCIA + MÉTODOS DE PAGO ===== -->
    <div class="sv-charts-2col -mt-12">
        <!-- Tendencia de Ingresos -->
        <div class="sv-card lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#f5f3ff;color:#8b5cf6">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18" />
                        <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">Tendencia de Ingresos y Ticket Promedio</p>
                    <p class="sv-card__sub">Evolución diaria de ingresos con ticket promedio</p>
                </div>
            </div>
            <div style="position:relative;height:200px;margin-top:.5rem">
                <canvas id="tendenciaCanvas"></canvas>
            </div>
            <div class="sv-trend-legend" style="margin-top:.75rem">
                <div class="sv-legend-item">
                    <div class="sv-legend-dot" style="background:#8b5cf6"></div>Ingresos
                </div>
                <div class="sv-legend-item">
                    <div class="sv-legend-dot" style="background:#10b981"></div>Ticket Promedio
                </div>
            </div>
        </div>
        <!-- POS vs Online -->
        <div class="sv-card lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#eff6ff;color:#3b82f6">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">POS vs Online por Día</p>
                    <p class="sv-card__sub">Comparativo de canales de venta</p>
                </div>
            </div>
            <div style="position:relative;height:160px;margin-top:.5rem">
                <canvas id="posVsOnlineCanvas"></canvas>
            </div>
            <div class="sv-trend-legend" style="margin-top:.75rem">
                <div class="sv-legend-item">
                    <div class="sv-legend-dot" style="background:#3b82f6"></div>Ventas POS
                </div>
                <div class="sv-legend-item">
                    <div class="sv-legend-dot" style="background:#8b5cf6"></div>Pedidos Online
                </div>
            </div>
        </div>
    </div>

    <!-- ===== INGRESOS POR SUCURSAL + DISTRIBUCIÓN CANAL ===== -->
    <div class="sv-charts-2col">
        <!-- Ingresos por sucursal -->
        <div class="sv-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#f0fdf4;color:#22c55e">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">Ingresos por Sucursal</p>
                    <p class="sv-card__sub">Comparativo de tiendas</p>
                </div>
            </div>
            <?php if (empty($porSucursal)): ?>
                <p style="font-size:.82rem;color:#9ca3af;text-align:center;padding:1.5rem 0">Sin datos para este período</p>
            <?php else: ?>
                <div class="sv-suc-list">
                    <?php foreach ($porSucursal as $suc): ?>
                        <div class="sv-suc-item">
                            <div class="sv-suc-info">
                                <span class="text-[11px] sv-suc-name"><?= htmlspecialchars($suc['sucursal']) ?></span>
                                <span class="sv-suc-total"><?= $fmt($suc['total']) ?></span>
                            </div>
                            <div class="sv-suc-track">
                                <div class="text-[11px] sv-suc-fill" style="width:<?= $suc['pct'] ?>%;background:#10b981"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <!-- Distribución por canal -->
        <div class="sv-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#fdf4ff;color:#a855f7">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">Distribución por Canal</p>
                    <p class="sv-card__sub">POS vs Online (total transacciones)</p>
                </div>
            </div>
            <div class="sv-canal-list">
                <div class="sv-canal-item">
                    <div class="sv-canal-top">
                        <div class="sv-canal-label">
                            <div class="sv-legend-dot" style="background:#3b82f6"></div>
                            Ventas POS
                        </div>
                        <span class="sv-canal-count"><?= $kpis['cnt_pos'] ?? 0 ?></span>
                    </div>
                    <div class="sv-canal-track">
                        <div class="sv-canal-fill" style="width:<?= $kpis['pct_pos'] ?? 0 ?>%;background:#3b82f6"></div>
                    </div>
                    <p class="sv-canal-pct"><?= $kpis['pct_pos'] ?? 0 ?>% del total</p>
                </div>
                <div class="sv-canal-item">
                    <div class="sv-canal-top">
                        <div class="sv-canal-label">
                            <div class="sv-legend-dot" style="background:#8b5cf6"></div>
                            Pedidos Online
                        </div>
                        <span class="sv-canal-count"><?= $kpis['cnt_online'] ?? 0 ?></span>
                    </div>
                    <div class="sv-canal-track">
                        <div class="sv-canal-fill" style="width:<?= $kpis['pct_online'] ?? 0 ?>%;background:#8b5cf6"></div>
                    </div>
                    <p class="sv-canal-pct"><?= $kpis['pct_online'] ?? 0 ?>% del total</p>
                </div>
                <div class="sv-canal-total">
                    <span>Total transacciones</span>
                    <span><?= $kpis['total_trans'] ?? 0 ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TIPO COMPROBANTE + SUNAT vs INTERNOS ===== -->
    <div class="sv-charts-2col">
        <!-- Tipo de Comprobante (dona) -->
        <div class="sv-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#eff6ff;color:#3b82f6">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">Tipo de Comprobante</p>
                    <p class="sv-card__sub">Distribución por tipo de documento</p>
                </div>
            </div>
            <div class="sv-donut-wrap" id="tipoCompWrap">
                <?php if (empty($tipoComp)): ?>
                    <p style="font-size:.82rem;color:#9ca3af;padding:1.5rem 0">Sin datos</p>
                <?php else: ?>
                    <svg class="sv-donut-svg" width="140" height="140" viewBox="0 0 140 140" id="donutComp"></svg>
                    <div class="sv-donut-items">
                        <?php foreach ($tipoComp as $tc): ?>
                            <div class="sv-donut-item">
                                <div class="sv-donut-item-left">
                                    <div class="sv-donut-dot" style="background:<?= $tc['color'] ?>"></div>
                                    <span class="sv-donut-name"><?= htmlspecialchars($tc['tipo']) ?></span>
                                </div>
                                <span class="sv-donut-pct"><?= $tc['pct'] ?>%</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- SUNAT vs Internos -->
        <div class="sv-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#fffbeb;color:#f59e0b">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <line x1="8" y1="13" x2="16" y2="13" />
                        <line x1="8" y1="17" x2="12" y2="17" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">SUNAT vs Internos</p>
                    <p class="sv-card__sub">Comprobantes electrónicos vs documentos internos</p>
                </div>
            </div>
            <?php $si = $sunatInternos ?? ['sunat' => ['cnt' => 0, 'total' => 0, 'pct' => 0], 'internos' => ['cnt' => 0, 'total' => 0, 'pct' => 0], 'total' => 0, 'total_docs' => 0]; ?>
            <div class="sv-sunat-list">
                <div class="sv-sunat-item">
                    <div class="sv-sunat-head">
                        <div class="sv-sunat-name">
                            <div class="sv-legend-dot" style="background:#10b981"></div>
                            Comprobantes SUNAT
                            <span style="font-size:.7rem;background:#f3f4f6;padding:.1rem .5rem;border-radius:99px;"><?= $si['sunat']['cnt'] ?> docs</span>
                        </div>
                        <span class="sv-sunat-val" style="color:#10b981"><?= $fmt($si['sunat']['total']) ?></span>
                    </div>
                    <p class="sv-sunat-sub">Boletas y Facturas</p>
                    <div class="sv-sunat-track">
                        <div class="sv-sunat-fill" style="width:<?= $si['sunat']['pct'] ?>%;background:#10b981"></div>
                    </div>
                    <p style="font-size:.7rem;color:#9ca3af;text-align:right;margin-top:.2rem"><?= $si['sunat']['pct'] ?>%</p>
                </div>
                <div class="sv-sunat-item">
                    <div class="sv-sunat-head">
                        <div class="sv-sunat-name">
                            <div class="sv-legend-dot" style="background:#f59e0b"></div>
                            Documentos Internos
                            <span style="font-size:.7rem;background:#f3f4f6;padding:.1rem .5rem;border-radius:99px;"><?= $si['internos']['cnt'] ?> docs</span>
                        </div>
                        <span class="sv-sunat-val" style="color:#f59e0b"><?= $fmt($si['internos']['total']) ?></span>
                    </div>
                    <p class="sv-sunat-sub">Notas de Venta</p>
                    <div class="sv-sunat-track">
                        <div class="sv-sunat-fill" style="width:<?= $si['internos']['pct'] ?>%;background:#f59e0b"></div>
                    </div>
                    <p style="font-size:.7rem;color:#9ca3af;text-align:right;margin-top:.2rem"><?= $si['internos']['pct'] ?>%</p>
                </div>
                <div class="sv-sunat-totals">
                    <div class="sv-sunat-row"><span>Total ingresos</span><span><?= $fmt($si['total']) ?></span></div>
                    <div class="sv-sunat-row"><span>Total documentos</span><span><?= $si['total_docs'] ?></span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TABLA: VENTAS POR DÍA ===== -->
    <?php $vd = $ventasDia ?? ['rows' => [], 'page' => 1, 'total_pages' => 1, 'total' => 0, 'per_page' => 10]; ?>
    <div class="sv-table-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
        <div class="sv-table-head">
            <div class="sv-table-title">
                <div class="sv-card__icon" style="background:#eff6ff;color:#3b82f6;width:32px;height:32px;border-radius:.5rem;display:flex;align-items:center;justify-content:center">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18" />
                        <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title" style="margin:0">Ventas por Día</p>
                    <p class="sv-card__sub" style="margin:0">Desglose diario de ventas y pedidos</p>
                </div>
            </div>
            <span class="sv-table-badge"><?= $vd['total'] ?> días</span>
        </div>

        <div class="overflow-x-auto px-7 pb-6">
            <table class="sv-table">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Fecha</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Ventas POS</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Pedidos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Total Trans.</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Ingresos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">% del Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($vd['rows'])): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:#9ca3af;padding:2rem">Sin datos para este período</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($vd['rows'] as $row): ?>
                            <tr>
                                <td class="text-[12px]" style="px-2 py-1 bg-gray-100 text-gray-600 rounded-md  font-bold uppercase tracking-tight"><?= htmlspecialchars($row['fecha']) ?></td>
                                <td class="text-[12px]">
                                    <center><span class="sv-td-badge">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                                <line x1="2" x2="22" y1="10" y2="10" />
                                            </svg>
                                            <?= $row['ventas_pos'] ?>
                                        </span></center>
                                </td>
                                <td class="text-[11px]">
                                    <center><span class="sv-td-badge sv-td-badge--online">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <circle cx="9" cy="21" r="1" />
                                                <circle cx="20" cy="21" r="1" />
                                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                            </svg>
                                            <?= $row['pedidos'] ?>
                                        </span></center>
                                </td>
                                <td class="text-[12px]">
                                    <center><?= $row['total_trans'] ?></center>
                                </td>
                                <td class="text-[12px]">
                                    <center><?= $fmt($row['ingresos']) ?></center>
                                </td>
                                <td class="text-[12px]">
                                    <span style="color:#6b7280;font-weight:600">
                                        <center><?= $row['pct'] ?>%</center>
                                    </span>
                                    <?php if ($row['pct'] > 0): ?>
                                        <div class="sv-pct-bar">
                                            <div class="sv-pct-fill" style="width:<?= min(100, $row['pct'] * 3) ?>%"></div>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="sv-pagination">
            <span class="text-[11px] text-gray-400 font-bold uppercase tracking-wide">
                Mostrando <span class="text-slate-500"><?= (($vd['page'] - 1) * $vd['per_page']) + 1 ?></span> a <span class="text-slate-500"><?= min($vd['page'] * $vd['per_page'], $vd['total']) ?></span> de <span class="text-slate-500"><?= $vd['total'] ?></span> registros
            </span>
            <div class="sv-pagination-nav">
                <?php
                $baseUrl    = '?period=' . urlencode($period ?? 'month') . '&branch=' . urlencode($branch ?? 'all');
                $curPage    = (int)$vd['page'];
                $totalPages = (int)$vd['total_pages'];
                $prevUrl    = $baseUrl . '&page=' . max(1, $curPage - 1);
                $nextUrl    = $baseUrl . '&page=' . min($totalPages, $curPage + 1);
                ?>
                <!-- ANTERIOR -->
                <a href="<?= $prevUrl ?>" class="sv-pg-pill <?= $curPage <= 1 ? 'disabled' : '' ?>">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Anterior
                </a>

                <!-- Número activo -->
                <span class="sv-pg-active"><?= $curPage ?></span>

                <!-- SIGUIENTE -->
                <a href="<?= $nextUrl ?>" class="sv-pg-pill <?= $curPage >= $totalPages ? 'disabled' : '' ?>">
                    Siguiente
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- ===== ACTIVIDAD POR HORA + TOP VENDEDORES ===== -->
    <div class="sv-charts-2col">
        <!-- Actividad por hora -->
        <div class="sv-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#fffbeb;color:#f59e0b">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">Actividad por Hora</p>
                    <p class="sv-card__sub">Distribución horaria de ventas</p>
                </div>
            </div>
            <div id="horaChart" style="overflow-x:auto"></div>
        </div>
        <!-- Top Vendedores -->
        <div class="sv-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#f0fdfa;color:#14b8a6">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div>
                    <p class="sv-card__title">Top Vendedores</p>
                    <p class="sv-card__sub">Ranking por ingresos generados</p>
                </div>
            </div>
            <?php if (empty($topVendedores)): ?>
                <p style="font-size:.82rem;color:#9ca3af;text-align:center;padding:1.5rem 0">Sin datos</p>
            <?php else: ?>
                <div style="display:flex;flex-direction:column;gap:.75rem">
                    <?php foreach ($topVendedores as $v): ?>
                        <div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:.3rem">
                                <span class="text-[11px] font-size:.83rem;font-weight:600;color:#374151"><?= htmlspecialchars($v['vendedor']) ?></span>
                                <span class="text-[11px] font-size:.83rem;font-weight:700;color:#111827"><?= $fmt($v['total']) ?></span>
                            </div>
                            <div style="height:8px;background:#f3f4f6;border-radius:99px;overflow:hidden">
                                <div style="height:100%;background:#14b8a6;border-radius:99px;width:<?= $v['pct'] ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ===== POR VENDEDOR (tabla) ===== -->
    <div class="sv-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
        <div class="sv-card__head">
            <div class="sv-card__icon" style="background:#faf5ff;color:#a855f7">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                </svg>
            </div>
            <div>
                <p class="sv-card__title">Por Vendedor</p>
                <p class="sv-card__sub">Rendimiento del equipo</p>
            </div>
        </div>
        <script>
            window.topVendedoresData = <?= json_encode(array_map(function ($v) use ($fmt) {
                                            return [
                                                'vendedor' => htmlspecialchars($v['vendedor']),
                                                'ventas' => $v['ventas'],
                                                'total_fmt' => $fmt($v['total']),
                                                'ticket_fmt' => $fmt($v['ticket_prom'])
                                            ];
                                        }, $topVendedores ?? [])) ?>;
        </script>
        <div class="sv-vend-table-wrap" style="overflow-x: auto;" x-data="{
            page: 1,
            perPage: 5,
            pData: window.topVendedoresData,
            get total() { return this.pData.length },
            get totalPages() { return Math.ceil(this.total / this.perPage) || 1 },
            get pagedData() { return this.pData.slice((this.page - 1) * this.perPage, this.page * this.perPage) }
        }">
            <table class="sv-table">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center rounded-l-2xl">Vendedor</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Ventas</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Total</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center rounded-r-2xl">Ticket Prom.</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-if="pData.length === 0">
                        <tr>
                            <td colspan="4" style="text-align:center;color:#9ca3af;padding:2rem;border:0">Sin datos para este período</td>
                        </tr>
                    </template>
                    <template x-for="(v, i) in pagedData" :key="i">
                        <tr>
                            <td style="font-weight:600; color: #374151" class="text-[11px] text-center" x-text="v.vendedor"></td>
                            <td class="text-[11px] text-center" x-text="v.ventas"></td>
                            <td style="font-weight:700" class="text-[11px] text-center" x-text="v.total_fmt"></td>
                            <td class="text-[11px] text-center" x-text="v.ticket_fmt"></td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <!-- Controles de Paginación -->
            <div class="px-7 py-5 flex flex-col md:flex-row items-center justify-between gap-4 bg-white">
                <div class="text-[11px] text-slate-400 font-bold uppercase tracking-[0.08em]">
                    Mostrando <span class="text-slate-500" x-text="total === 0 ? 0 : (page - 1) * perPage + 1"></span> a
                    <span class="text-slate-500" x-text="Math.min(page * perPage, total)"></span> de
                    <span class="text-slate-500" x-text="total"></span> vendedores
                </div>

                <nav class="flex items-center gap-2.5">
                    <button @click="if(page > 1) page--"
                        :disabled="page <= 1"
                        class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="15 18 9 12 15 6" />
                        </svg>
                        Anterior
                    </button>

                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8b0032] text-white text-[14px] font-[800] shadow-[0_2px_8px_rgba(139,0,50,0.3)] border border-[#8b0032]">
                        <span x-text="page"></span>
                    </span>

                    <button @click="if(page < totalPages) page++"
                        :disabled="page >= totalPages"
                        class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                        Siguiente
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>
                </nav>
            </div>
        </div>
    </div>
</div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        initSalesCharts({
            tendencia: <?= $tendenciaJson ?>,
            posVsOnline: <?= $posVsOnlineJson ?>,
            tipoComp: <?= $tipoCompJson ?>,
            actPorHora: <?= $actPorHoraJson ?>
        });
    });
</script>