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

// Encode Data for Chart.js
$catStatsJson = json_encode($categoryStats ?? []);
$topQtyJson   = json_encode($topQty ?? []);
?>


<div class="p-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Reporte de Productos</h1>
            <p class="text-sm text-gray-500 font-medium">Productos más vendidos y análisis por categoría</p>
        </div>


        <form id="sv-filter-form" class="sv-controls" method="GET" action="">
            <input type="hidden" name="period" id="sv-period-input" value="<?= $period ?>">
            <input type="hidden" name="category" id="sv-cat-input" value="<?= $category ?>">

            <!-- Filter Period (Dropdown) -->
            <div class="sv-dropdown" x-data="{ open: false }">
                <button type="button" class="sv-dropdown-btn" :class="open ? 'open' : ''" @click="open = !open" @click.away="open = false">
                    <svg class="icon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span class="label"><?= $periodLabel ?></span>
                    <svg class="chevron w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div class="sv-dropdown-panel" x-show="open" style="display:none;" x-transition>
                    <?php foreach ($periodOptions as $key => $val): ?>
                        <div class="sv-dropdown-option <?= ($period === $key) ? 'selected' : '' ?>"
                            onclick="document.getElementById('sv-period-input').value='<?= $key ?>'; document.getElementById('sv-filter-form').submit()">
                            <span><?= $val ?></span>
                            <?php if ($period === $key): ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Branches Dropdown (Alpine) -->
            <input type="hidden" name="branch" id="sv-branch-input" value="<?= $branch ?>">
            <div class="sv-dropdown" x-data="{ open: false }">
                <?php
                $branchLabel = 'Todas las Sucursales';
                if ($branch !== 'all' && !empty($branches)) {
                    foreach ($branches as $b) {
                        if ($b['id'] == $branch) {
                            $branchLabel = htmlspecialchars($b['name']);
                            break;
                        }
                    }
                }
                ?>
                <button type="button" class="sv-dropdown-btn" :class="open ? 'open' : ''" @click="open = !open" @click.away="open = false">
                    <!-- Shop Icon -->
                    <svg class="icon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span class="label truncate max-w-[120px]" style="max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display:inline-block; vertical-align:middle;"><?= $branchLabel ?></span>
                    <svg class="chevron w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div class="sv-dropdown-panel" x-show="open" style="display:none;" x-transition>
                    <div class="sv-dropdown-option <?= ($branch === 'all') ? 'selected' : '' ?>"
                        onclick="document.getElementById('sv-branch-input').value='all'; document.getElementById('sv-filter-form').submit()">
                        <span>Todas</span>
                        <?php if ($branch === 'all'): ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($branches)): foreach ($branches as $br): ?>
                            <div class="sv-dropdown-option <?= ($branch == $br['id']) ? 'selected' : '' ?>"
                                onclick="document.getElementById('sv-branch-input').value='<?= $br['id'] ?>'; document.getElementById('sv-filter-form').submit()">
                                <span><?= htmlspecialchars($br['name']) ?></span>
                                <?php if ($branch == $br['id']): ?>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                <?php endif; ?>
                            </div>
                    <?php endforeach;
                    endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- KPI CARDS -->
    <div class="sv-kpi-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Productos Vendidos -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Productos Vendidos</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <polyline points="3.29 7 12 12 20.71 7" />
                        <line x1="12" x2="12" y1="22" y2="12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmtInt($kpis['total_qty'] ?? 0) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">UNIDADES VENDIDAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Ingresos por Productos -->
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ingresos por Prod.</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"> <?= $fmt($kpis['total_revenue'] ?? 0) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">VALORIZADO EN VENTAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Producto Estrella -->
        <div class="bg-white p-4 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Producto Estrella</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-xl font-black text-gray-950 truncate block" title="<?= htmlspecialchars((string)($kpis['star_product'] ?? 'N/A')) ?>"><?= htmlspecialchars((string)($kpis['star_product'] ?? 'N/A')) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1"><?= $fmtInt($kpis['star_qty'] ?? 0) ?> VENDIDOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Categorías Activas -->
        <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Categorías Activas</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z" />
                        <path d="M2 17l10 5 10-5" />
                        <path d="M2 12l10 5 10-5" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmtInt($kpis['active_cats'] ?? 0) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">CON MOVIMIENTO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- TABLE TOP 20 -->
    <div class="sv-table-card -mt-12 z-10 relative" x-data="{ page: 1, limit: 5, total: <?= count($topProducts) ?> }">
        <div class="sv-table-head">
            <div class="sv-table-title">
                <div class="sv-card__icon" style="background:#fef3c7;color:#d97706">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="8" r="7"></circle>
                        <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                    </svg>
                </div>
                <div>
                    <h3 class="sv-card__title">Top 20 Productos Más Vendidos</h3>
                    <p class="sv-card__sub">Ranking por cantidad vendida</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto px-7 pb-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">#</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Producto</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Categoría</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Cantidad</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Ingresos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Promedio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($topProducts)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:#9ca3af;padding:1.5rem">No hay ventas registradas</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($topProducts as $idx => $tp): $rank = $idx + 1; ?>
                            <tr x-show="page === Math.ceil(<?= $rank ?> / limit)" x-cloak>
                                <td>
                                    <span class="sv-rank <?= ($rank <= 3) ? 'r-' . $rank : '' ?>">
                                        <?= $rank ?>
                                    </span>
                                </td>
                                <td class="p-2 align-middle">

                                    <div>
                                        <div style="font-weight:700;color:#111827" class="text-[11px]"><?= htmlspecialchars($tp['name']) ?></div>
                                        <div style="color:#6b7280;margin-top:.1rem" class="text-[11px]"><?= htmlspecialchars($tp['sku']) ?></div>
                                    </div>

                                </td>
                                <td>
                                    <span class="sv-pill"><?= htmlspecialchars($tp['category']) ?></span>
                                </td>
                                <td style="font-weight:700;color:#111827" class="text-[11px]"><?= $fmtInt($tp['qty']) ?></td>
                                <td style="font-weight:600;color:#10b981" class="text-[11px]"><?= $fmt($tp['revenue']) ?></td>
                                <td style="color:#6b7280" class="text-[11px]"><?= $fmt($tp['average']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="sv-pagination" x-cloak>
            <div class="text-[11.5px] text-slate-400 font-bold uppercase tracking-[0.08em]">
                MOSTRANDO <span x-text="total === 0 ? 0 : (page-1)*limit + 1"></span> A <span x-text="Math.min(page*limit, total)"></span> DE <span x-text="total"></span> PRODUCTOS
            </div>
            <div class="sv-pagination-controls">
                <button type="button" @click="page > 1 ? page-- : null" :disabled="page === 1" class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">

                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Anterior
                </button>
                <button type="button" class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8b0032] text-white text-[14px] font-[800] shadow-[0_2px_8px_rgba(139,0,50,0.3)]" x-text="page"></button>
                <button type="button" @click="page < Math.ceil(total/limit) ? page++ : null" :disabled="page >= Math.ceil(total/limit) || total === 0" class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                    Siguiente
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Ingresos por Categoría (Full Width) -->
    <div class="sv-card -mt-2">
        <div class="sv-card__head">
            <div class="sv-card__icon" style="background:#eff6ff;color:#3b82f6">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
            </div>
            <div>
                <h3 class="sv-card__title">Ingresos por Categoría</h3>
                <p class="sv-card__sub">Comparación de ventas entre categorías</p>
            </div>
        </div>
        <div style="position:relative;height:300px">
            <canvas id="revByCategoryChart"></canvas>
        </div>
    </div>

    <div class="-mt-2 grid grid-cols-1 md:grid-cols-2 gap-5">
        <!-- Distribución (Dona) -->
        <div class="sv-card">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#fdf4ff;color:#a855f7">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                        <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="sv-card__title">Distribución por Categoría</h3>
                    <p class="sv-card__sub">Participación en ventas totales</p>
                </div>
            </div>
            <div style="position:relative;height:240px;display:flex;align-items:center;justify-content:center">
                <canvas id="distByCategoryChart"></canvas>
            </div>
        </div>

        <!-- Top 8 (Horizontal) -->
        <div class="sv-card">
            <div class="sv-card__head">
                <div class="sv-card__icon" style="background:#ecfdf5;color:#10b981">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 15l-3 3-3-3"></path>
                        <line x1="9" y1="18" x2="9" y2="6"></line>
                        <path d="M21 15l-3 3-3-3"></path>
                        <line x1="18" y1="18" x2="18" y2="6"></line>
                        <path d="M12 9l3-3 3 3"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="sv-card__title">Top 8 por Cantidad</h3>
                    <p class="sv-card__sub">Productos más vendidos en unidades</p>
                </div>
            </div>
            <div style="position:relative;height:240px">
                <canvas id="topByQtyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Resumen por Categoría -->
    <div class="sv-table-card -mt-2 relative z-10" x-data="{ page: 1, limit: 5, total: <?= count($categoryStats) ?> }">
        <div class="sv-table-head border-b" style="border-bottom: 1px solid #f3f4f6;">
            <div class="sv-table-title">
                <div class="sv-card__icon" style="background:#eef2ff;color:#6366f1">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                </div>
                <div>
                    <h3 class="sv-card__title">Resumen por Categoría</h3>
                    <p class="sv-card__sub">Detalle de ventas por categoría</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto px-7 pb-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Categoría</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Productos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Uds. Vendidas</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Ingresos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Participación</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($categoryStats)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center;color:#9ca3af;padding:1.5rem">No hay ventas registradas</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categoryStats as $idx => $cs): $rank = $idx + 1; ?>
                            <tr x-show="page === Math.ceil(<?= $rank ?> / limit)" x-cloak>
                                <td class="p-2 align-middle">
                                    <div class="text-[11px]" style="display:inline-flex;align-items:center;gap:0.75rem;font-weight:700;color:#111827">
                                        <span style="width:10px;height:10px;border-radius:50%;background:<?= $cs['color'] ?>"></span>
                                        <?= htmlspecialchars($cs['category']) ?>
                                    </div>
                                </td>
                                <td style="text-align:center">
                                    <span class="text-[11px]" style="display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:24px;border-radius:99px;background:#f3f4f6;color:#4b5563;font-size:0.75rem;font-weight:700;">
                                        <?= isset($cs['items_count']) ? $fmtInt($cs['items_count']) : 0 ?>
                                    </span>
                                </td>
                                <td class="text-[11px]" style="text-align:center;font-weight:700;color:#111827"><?= $fmtInt($cs['qty']) ?></td>
                                <td class="text-[11px]" style="text-align:center;font-weight:600;color:#10b981"><?= $fmt($cs['revenue']) ?></td>
                                <td class="text-[11px]" style="text-align:center">
                                    <span class="text-[11px]" style="display:inline-flex;align-items:center;justify-content:center;padding:0.25rem 0.6rem;border-radius:99px;border:1px solid #e5e7eb;font-size:0.7rem;font-weight:600;color:#374151;">
                                        <?= $cs['pct'] ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="sv-pagination" x-cloak>
            <div class="text-[11.5px] text-slate-400 font-bold uppercase tracking-[0.08em]">
                MOSTRANDO <span x-text="total === 0 ? 0 : (page-1)*limit + 1"></span> A <span x-text="Math.min(page*limit, total)"></span> DE <span x-text="total"></span> CATEGORÍAS
            </div>
            <div class="sv-pagination-controls">
                <button type="button" @click="page > 1 ? page-- : null" :disabled="page === 1" class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Anterior
                </button>
                <button type="button" class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8b0032] text-white text-[14px] font-[800] shadow-[0_2px_8px_rgba(139,0,50,0.3)]" x-text="page"></button>
                <button type="button" @click="page < Math.ceil(total/limit) ? page++ : null" :disabled="page >= Math.ceil(total/limit) || total === 0" class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                    Siguiente
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </button>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    initProductCharts(<?= $catStatsJson ?>, <?= $topQtyJson ?>);
                });
            </script>