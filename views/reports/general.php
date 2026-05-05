<?php
// Helpers de formato
date_default_timezone_set('America/Lima');
$fmt = fn($n) => 'S/ ' . number_format((float)$n, 2);
$fmtPct = function ($v) {
    $sign = $v >= 0 ? '+' : '';
    return $sign . number_format($v, 1) . '%';
};
$days = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
$months = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$todayLabel = $days[date('w')] . ', ' . date('j') . ' de ' . $months[(int)date('n')];

// Helper: Build pagination URL preserving both page params
$paginationUrl = function(array $overrides) use ($pageTop, $pageStock) {
    $params = [
        'page_top'   => $overrides['page_top']   ?? $pageTop,
        'page_stock' => $overrides['page_stock']  ?? $pageStock,
    ];
    // Remove default page=1 to keep URLs clean
    foreach ($params as $k => $v) {
        if ($v <= 1) unset($params[$k]);
    }
    return $params ? '?' . http_build_query($params) : '?';
};
?>
<div class="p-8 space-y-6 max-w-7xl mx-auto" x-data="reportGeneral()" x-init="init()">

    <!-- ============================================================
         HEADER
    ============================================================ -->
    <div class="rep-header">
        <div class="rep-header__left">
            <h1 class="text-2xl font-bold tracking-tight">Reportes y Analíticas</h1>
            <p class="text-sm text-gray-500 font-medium">Estadísticas y métricas de tu negocio en tiempo real</p>
        </div>
        <div class="rep-header__right">
            <span class="rep-date-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                <?= htmlspecialchars($todayLabel) ?>
            </span>
        </div>
    </div>

    <!-- ============================================================
         TARJETAS MÉTRICAS (FILA SUPERIOR)
    ============================================================ -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ingresos Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmt($ingresosHoy['total']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1"> <?php if ($ingresosHoy['variacion'] >= 0): ?>
                            <span class="text-emerald-500"><?= $fmtPct($ingresosHoy['variacion']) ?></span>
                        <?php else: ?>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-rose-500">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                            <span class="text-rose-500"><?= $fmtPct($ingresosHoy['variacion']) ?></span>
                        <?php endif; ?>
                        <span class="ml-0.5 uppercase">VS AYER</span>
                    </p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ventas POS Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= (int)$ventasPosHoy['count'] ?></span>
                    <p class="text-[10px] text-gray-900 mt-1"><?= (int)$ventasPosHoy['operativas'] ?> OPERATIVAS EN TIENDA</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Pedidos Online Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= (int)$pedidosOnlineHoy['count'] ?></span>
                    <p class="text-[10px] text-gray-900 mt-1"><?= (int)$pedidosOnlineHoy['semana'] ?> ESTA SEMANA</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ticket Promedio</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                        <polyline points="17 6 23 6 23 12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmt($ticketPromedio['avg']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">TOTAL MES ACTUAL</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

    </div>



    <!-- ============================================================
         RESÚMENES SEMANAL / MENSUAL
    ============================================================ -->
    <div class="rep-summary-grid">

        <!-- Resumen Semanal -->
        <div class="rep-summary-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="rep-summary-card__header">
                <div class="rep-summary-card__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 20V10" />
                        <path d="M12 20V4" />
                        <path d="M6 20v-6" />
                    </svg>
                </div>
                <div>
                    <h3 class="rep-summary-card__title">Resumen Semanal</h3>
                    <p class="text-sm text-gray-500 font-medium">Comparativa de esta semana</p>
                </div>
            </div>
            <div class="rep-summary-card__metrics">
                <div class="rep-summary-metric">
                    <span class="text-muted-foreground text-sm font-medium">Ventas Pos</span>
                    <span class="rep-summary-metric__value"><?= (int)$resumenSemanal['ventas_pos'] ?></span>
                </div>
                <div class="rep-summary-metric">
                    <span class="text-muted-foreground text-sm font-medium">Pedidos Online</span>
                    <span class="rep-summary-metric__value"><?= (int)$resumenSemanal['pedidos_online'] ?></span>
                </div>
                <div class="rep-summary-metric rep-summary-metric--wide">
                    <span class="text-muted-foreground text-sm font-medium">Ingresos Totales</span>
                    <span class="rep-summary-metric__value rep-summary-metric__value--accent"><?= $fmt($resumenSemanal['ingresos_totales']) ?></span>
                </div>
            </div>
        </div>

        <!-- Resumen Mensual -->
        <div class="rep-summary-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="rep-summary-card__header">
                <div class="rep-summary-card__icon rep-summary-card__icon--teal">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg>
                </div>
                <div>
                    <h3 class="rep-summary-card__title">Resumen Mensual</h3>
                    <p class="text-sm text-gray-500 font-medium">Acumulado del mes actual</p>
                </div>
            </div>
            <div class="rep-summary-card__metrics">
                <div class="rep-summary-metric">
                    <span class="text-muted-foreground text-sm font-medium">Ventas Pos</span>
                    <span class="rep-summary-metric__value"><?= (int)$resumenMensual['ventas_pos'] ?></span>
                </div>
                <div class="rep-summary-metric">
                    <span class="text-muted-foreground text-sm font-medium">Pedidos Online</span>
                    <span class="rep-summary-metric__value"><?= (int)$resumenMensual['pedidos_online'] ?></span>
                </div>
                <div class="rep-summary-metric">
                    <span class="text-muted-foreground text-sm font-medium">Clientes Nuevos</span>
                    <span class="rep-summary-metric__value"><?= (int)$resumenMensual['clientes_nuevos'] ?></span>
                </div>
                <div class="rep-summary-metric">
                    <span class="text-muted-foreground text-sm font-medium">Ingresos</span>
                    <span class="rep-summary-metric__value rep-summary-metric__value--accent"><?= $fmt($resumenMensual['ingresos']) ?></span>
                </div>
            </div>
        </div>

    </div>

    <!-- ============================================================
         REPORTES RÁPIDOS (tipo de negocio)
    ============================================================ -->
    <div class="rep-section">
        <div class="rep-section__header">
            <div>
                <h2 class="rep-section__title">Reportes para tu Negocio</h2>
                <p class="text-sm text-gray-500 font-medium">Reportes optimizados para tu tipo de negocio</p>
            </div>
        </div>
        <div class="rep-quick-grid ">
            <a href="/Facturacion_Electronica/reportes/ventas" class="rep-quick-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-quick-card__icon rep-quick-card__icon--blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                        <polyline points="10 9 9 9 8 9" />
                    </svg>
                </div>
                <span class="rep-quick-card__title">Ventas del Día</span>
                <span class="rep-quick-card__desc">Detalle de ventas del día</span>
            </a>
            <a href="/Facturacion_Electronica/reportes/productos" class="rep-quick-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-quick-card__icon rep-quick-card__icon--teal">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg>
                </div>
                <span class="rep-quick-card__title">Productos Más Vendidos</span>
                <span class="rep-quick-card__desc">Ranking de productos por ventas</span>
            </a>
            <a href="/Facturacion_Electronica/reportes/inventario" class="rep-quick-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-quick-card__icon rep-quick-card__icon--amber">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
                <span class="rep-quick-card__title">Stock Bajo</span>
                <span class="rep-quick-card__desc">Productos que necesitan reabastecimiento</span>
            </a>
        </div>
    </div>

    <!-- ============================================================
         REPORTES GENERALES (5 TARJETAS DE NAVEGACIÓN)
    ============================================================ -->
    <div class="rep-section">
        <div class="rep-section__header">
            <h2 class="rep-section__title">Reportes Generales</h2>
        </div>
        <div class="rep-nav-grid">

            <a href="/Facturacion_Electronica/reportes/ventas" class="rep-nav-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-nav-card__icon" style="background:#EFF6FF;color:#3B82F6">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>
                <span class="rep-nav-card__title">Reporte de Ventas</span>
                <span class="rep-nav-card__desc">Análisis detallado</span>
            </a>

            <a href="/Facturacion_Electronica/reportes/productos" class="rep-nav-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-nav-card__icon" style="background:#F0FDF4;color:#22C55E">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                        <line x1="12" y1="22.08" x2="12" y2="12" />
                    </svg>
                </div>
                <span class="rep-nav-card__title">Productos Más Vendidos</span>
                <span class="rep-nav-card__desc">Ranking de productos</span>
            </a>

            <a href="/Facturacion_Electronica/reportes/inventario" class="rep-nav-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-nav-card__icon" style="background:#FFFBEB;color:#F59E0B">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                    </svg>
                </div>
                <span class="rep-nav-card__title">Reporte de Inventario</span>
                <span class="rep-nav-card__desc">Stock y movimientos</span>
            </a>

            <a href="/Facturacion_Electronica/reportes/clientes" class="rep-nav-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-nav-card__icon" style="background:#FAF5FF;color:#A855F7">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <span class="rep-nav-card__title">Reporte de Clientes</span>
                <span class="rep-nav-card__desc">Análisis de clientes</span>
            </a>

            <a href="/Facturacion_Electronica/reportes/flujo-caja" class="rep-nav-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="rep-nav-card__icon" style="background:#F0FDFA;color:#14B8A6">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                        <line x1="8" y1="21" x2="16" y2="21" />
                        <line x1="12" y1="17" x2="12" y2="21" />
                    </svg>
                </div>
                <span class="rep-nav-card__title">Flujo de Caja</span>
                <span class="rep-nav-card__desc">Ingresos y egresos</span>
            </a>

        </div>
    </div>

    <!-- ============================================================
         PANELES: TOP PRODUCTOS + STOCK BAJO
    ============================================================ -->
    <div class="rep-panels-grid">

        <!-- Panel: Productos Más Vendidos -->
        <div class="rep-panel bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="rep-panel__header">
                <div>
                    <div class="rep-panel__icon-wrap">
                        <div class="rep-panel__icon rep-panel__icon--blue">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="rep-panel__title">Productos Más Vendidos</h3>
                            <p class="text-sm text-gray-500 font-medium">Este mes</p>
                        </div>
                    </div>
                </div>
                <a href="/Facturacion_Electronica/reportes/productos" class="rep-panel__link">
                    Ver todos
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M7 17 17 7M17 7H7M17 7v10" />
                    </svg>
                </a>
            </div>
            <div class="rep-panel__body">
                <?php if (empty($topProductos)): ?>
                    <div class="rep-empty-state">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:#d1d5db">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        </svg>
                        <p>Sin ventas registradas este mes</p>
                    </div>
                <?php else: ?>
                    <ul class="rep-product-list">
                        <?php foreach ($topProductos as $i => $prod): ?>
                            <li class="rep-product-item">
                                <span class="rep-product-item__rank"><?= $offsetTop + $i + 1 ?></span>
                                <div class="rep-product-item__info">
                                    <span class="text-[11px] rep-product-item__name"><?= htmlspecialchars(strtoupper($prod['name'])) ?></span>
                                    <span class="text-[11px] rep-product-item__sku"><?= htmlspecialchars($prod['sku'] ?? '') ?></span>
                                </div>
                                <div class="rep-product-item__stats">
                                    <span class="text-[11px] rep-product-item__uds"><?= (int)$prod['total_uds'] ?> uds</span>
                                    <span class="text-[11px] rep-product-item__total"><?= $fmt($prod['total_ingresos']) ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <!-- Paginación Top Productos -->
            <?php if ($totalTop > 0): ?>
            <div class="rep-pag">
                <div class="rep-pag__info">
                    MOSTRANDO <b><?= $offsetTop + 1 ?></b> A <b><?= min($offsetTop + $limitTop, $totalTop) ?></b> DE <b><?= $totalTop ?></b> REGISTROS
                </div>
                <div class="rep-pag__controls">
                    <?php if ($pageTop > 1): ?>
                        <a href="<?= $paginationUrl(['page_top' => $pageTop - 1]) ?>#panelTopProductos" class="rep-pag__btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                            ANTERIOR
                        </a>
                    <?php else: ?>
                        <div class="rep-pag__btn rep-pag__btn--disabled">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                            ANTERIOR
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center gap-1.5">
                        <?php for ($i = 1; $i <= $totalPagesTop; $i++): ?>
                            <?php if ($i == $pageTop): ?>
                                <span class="rep-pag__num rep-pag__num--active"><?= $i ?></span>
                            <?php elseif ($i == 1 || $i == $totalPagesTop || ($i >= $pageTop - 1 && $i <= $pageTop + 1)): ?>
                                <a href="<?= $paginationUrl(['page_top' => $i]) ?>#panelTopProductos" class="rep-pag__num"><?= $i ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    <?php if ($pageTop < $totalPagesTop): ?>
                        <a href="<?= $paginationUrl(['page_top' => $pageTop + 1]) ?>#panelTopProductos" class="rep-pag__btn">
                            SIGUIENTE
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    <?php else: ?>
                        <div class="rep-pag__btn rep-pag__btn--disabled">
                            SIGUIENTE
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Panel: Stock Bajo -->
        <div class="rep-panel bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="rep-panel__header">
                <div class="rep-panel__icon-wrap">
                    <div class="rep-panel__icon rep-panel__icon--amber">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="rep-panel__title">Stock Bajo</h3>
                        <p class="text-sm text-gray-500 font-medium">Productos que requieren reposición</p>
                    </div>
                </div>
                <a href="/Facturacion_Electronica/reportes/inventario" class="rep-panel__link">
                    Ver todos
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M7 17 17 7M17 7H7M17 7v10" />
                    </svg>
                </a>
            </div>
            <div class="rep-panel__body">
                <?php if (empty($stockBajo)): ?>
                    <div class="rep-empty-state rep-empty-state--green">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:#22c55e">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                            <polyline points="9 11 12 14 16 10" style="stroke:#22c55e" />
                        </svg>
                        <p style="color:#16a34a">Todos los productos tienen stock suficiente</p>
                    </div>
                <?php else: ?>
                    <ul class="rep-product-list">
                        <?php foreach ($stockBajo as $prod): ?>
                            <li class="rep-product-item">
                                <div class="rep-stock-badge rep-stock-badge--low">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                        <line x1="12" y1="9" x2="12" y2="13" />
                                        <line x1="12" y1="17" x2="12.01" y2="17" />
                                    </svg>
                                </div>
                                <div class="rep-product-item__info">
                                    <span class="text-[11px] rep-product-item__name"><?= htmlspecialchars(strtoupper($prod['name'])) ?></span>
                                    <span class="text-[11px] rep-product-item__sku"><?= htmlspecialchars($prod['sucursal'] ?? '') ?></span>
                                </div>
                                <div class="rep-product-item__stats">
                                    <span class="text-[11px] rep-stock-qty"><?= (int)$prod['stock_actual'] ?></span>
                                    <span class="text-[11px] rep-stock-min">/ <?= (int)$prod['min_stock'] ?> mín</span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <!-- Paginación Stock Bajo -->
            <?php if ($totalStock > 0): ?>
            <div class="rep-pag">
                <div class="rep-pag__info">
                    MOSTRANDO <b><?= $offsetStock + 1 ?></b> A <b><?= min($offsetStock + $limitStock, $totalStock) ?></b> DE <b><?= $totalStock ?></b> REGISTROS
                </div>
                <div class="rep-pag__controls">
                    <?php if ($pageStock > 1): ?>
                        <a href="<?= $paginationUrl(['page_stock' => $pageStock - 1]) ?>#panelStockBajo" class="rep-pag__btn">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                            ANTERIOR
                        </a>
                    <?php else: ?>
                        <div class="rep-pag__btn rep-pag__btn--disabled">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                            ANTERIOR
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center gap-1.5">
                        <?php for ($i = 1; $i <= $totalPagesStock; $i++): ?>
                            <?php if ($i == $pageStock): ?>
                                <span class="rep-pag__num rep-pag__num--active"><?= $i ?></span>
                            <?php elseif ($i == 1 || $i == $totalPagesStock || ($i >= $pageStock - 1 && $i <= $pageStock + 1)): ?>
                                <a href="<?= $paginationUrl(['page_stock' => $i]) ?>#panelStockBajo" class="rep-pag__num"><?= $i ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    <?php if ($pageStock < $totalPagesStock): ?>
                        <a href="<?= $paginationUrl(['page_stock' => $pageStock + 1]) ?>#panelStockBajo" class="rep-pag__btn">
                            SIGUIENTE
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    <?php else: ?>
                        <div class="rep-pag__btn rep-pag__btn--disabled">
                            SIGUIENTE
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- ============================================================
         GRÁFICOS: VENTAS SEMANALES + CATEGORÍAS
    ============================================================ -->
    <div class="rep-charts-grid">

        <!-- Gráfico de Barras: Ventas de la Semana -->
        <div class="rep-chart-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="rep-chart-card__header">
                <div>
                    <h3 class="rep-chart-card__title">Ventas de la Semana</h3>
                    <p class="text-sm text-gray-500 font-medium">Ingresos diarios (últimos 7 días)</p>
                </div>
                <span class="rep-chart-card__badge">Ventas Diarias</span>
            </div>
            <div class="rep-bar-chart" id="weeklyBarChart">
                <?php foreach ($ventasSemana as $day): ?>
                    <div class="rep-bar-col">
                        <div class="rep-bar-track" title="<?= $day['label'] ?>: <?= $fmt($day['total']) ?>">
                            <div
                                class="rep-bar-fill <?= $day['pct'] >= 80 ? 'rep-bar-fill--high' : ($day['pct'] >= 40 ? 'rep-bar-fill--mid' : 'rep-bar-fill--low') ?>"
                                style="height: <?= max(4, $day['pct']) ?>%"
                                data-value="<?= $fmt($day['total']) ?>"
                                data-count="<?= $day['count'] ?> ventas"></div>
                        </div>
                        <span class="rep-bar-label"><?= $day['label'] ?></span>
                        <span class="rep-bar-count"><?= $day['count'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Barras de Progreso: Ventas por Categoría -->
        <div class="rep-chart-card bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="rep-chart-card__header">
                <div>
                    <h3 class="rep-chart-card__title">Ventas por Categoría</h3>
                    <p class="text-sm text-gray-500 font-medium">Top categorías este mes</p>
                </div>
                <span class="rep-chart-card__badge">Top 5</span>
            </div>
            <div class="rep-progress-list">
                <?php if (empty($ventasCategoria)): ?>
                    <div class="rep-empty-state text-sm text-gray-500 font-medium">
                        <p>Sin datos de ventas por categoría este mes</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($ventasCategoria as $cat): ?>
                        <div class="rep-progress-item">
                            <div class="rep-progress-item__top">
                                <span class="rep-progress-item__name"><?= htmlspecialchars($cat['categoria']) ?></span>
                                <div class="rep-progress-item__right">
                                    <span class="rep-progress-item__total"><?= $fmt($cat['total']) ?></span>
                                    <span class="rep-progress-item__pct"><?= $cat['pct'] ?>%</span>
                                </div>
                            </div>
                            <div class="rep-progress-track">
                                <div class="rep-progress-fill" style="width: <?= $cat['pct'] ?>%; background-color: <?= $cat['color'] ?>"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- ============================================================
         BANNER: ASISTENTE IA
    ============================================================ -->
    <div class="rep-ai-banner">
        <div class="rep-ai-banner__left">
            <div class="rep-ai-banner__icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2a8 8 0 0 1 8 8 8 8 0 0 1-8 8 8 8 0 0 1-8-8 8 8 0 0 1 8-8" />
                    <path d="M12 8v4l3 3" />
                    <circle cx="12" cy="12" r="1" fill="currentColor" />
                </svg>
            </div>
            <div>
                <h4 class="rep-ai-banner__title">Asistente Pedro AI</h4>
                <p class="rep-ai-banner__desc">Chatea con tu asistente de negocios y obtén análisis con gráficos en tiempo real</p>
            </div>
        </div>
        <a href="#" class="rep-ai-banner__arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M7 17 17 7M17 7H7M17 7v10" />
            </svg>
        </a>
    </div>

</div>

<!-- ============================================================
     TOOLTIP FLOTANTE (Gráfico de barras)
============================================================ -->
<div id="barTooltip" class="rep-tooltip" style="display:none"></div>

<!-- Fallback Styles for Pagination (Bypass Cache) -->
<style>
.rep-pag {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 2rem;
    background: #fff;
    width: 100%;
}
.rep-pag__info {
    font-size: 0.72rem;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.12em;
}
.rep-pag__info b {
    color: #0f172a;
    font-weight: 950;
}
.rep-pag__controls {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.rep-pag__btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.4rem;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 9999px !important;
    color: #475569;
    font-size: 0.7rem;
    font-weight: 850;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    text-decoration: none;
    transition: all .2s;
}
.rep-pag__btn:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
    color: #1e293b;
    transform: translateY(-1px);
}
.rep-pag__btn--disabled {
    opacity: 0.4;
    cursor: not-allowed;
    background: #f1f5f9;
    pointer-events: none;
}
.rep-pag__num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 0.9rem;
    background: #fff;
    color: #64748b;
    font-size: 0.85rem;
    font-weight: 800;
    text-decoration: none;
    transition: all .2s;
}
.rep-pag__num--active {
    background: #A30D2D !important;
    color: #fff !important;
    box-shadow: 0 4px 14px rgba(163, 13, 45, 0.45);
}
</style>