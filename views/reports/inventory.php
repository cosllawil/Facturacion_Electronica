<?php
$fmt    = fn($n) => 'S/ ' . number_format((float)$n, 2);
$fmtInt = fn($n) => number_format((int)$n);

$branchLabel = 'Todas las Sucursales';
if ($branch !== 'all') {
    foreach ($branches as $b) {
        if ($b['id'] == $branch) {
            $branchLabel = $b['name'];
            break;
        }
    }
}

// Donut calculation
$distTotal = ($distribution['healthy'] ?? 0) + ($distribution['low'] ?? 0) + ($distribution['out_of_stock'] ?? 0);
$healthyPct = $distTotal > 0 ? ($distribution['healthy'] / $distTotal) : 0;
$lowPct     = $distTotal > 0 ? ($distribution['low'] / $distTotal) : 0;
$outPct     = $distTotal > 0 ? ($distribution['out_of_stock'] / $distTotal) : 0;

$offsetRed    = 0; // Bottom layer
$offsetOrange = 440 * (1 - ($healthyPct + $lowPct));
$offsetGreen  = 440 * (1 - $healthyPct);
?>


<div x-data="{ 
    inventoryAlerts: <?= htmlspecialchars(json_encode($alerts)) ?>,
    page: 1,
    limit: 5,
    get totalPages() { return Math.ceil(this.inventoryAlerts.length / this.limit) || 1 },
    get pagedAlerts() {
        let start = (this.page - 1) * this.limit;
        return this.inventoryAlerts.slice(start, start + this.limit);
    }
}" class="p-8 space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Reporte de Inventario</h1>
            <p class="text-sm text-gray-500 font-medium">Estado actual del capital inmovilizado y existencias</p>
        </div>

        <div class="sv-controls">
            <!-- Selector de Sucursal -->
            <form action="" method="GET" id="sv-filter-form" class="flex items-center gap-3">
                <input type="hidden" name="branch" id="sv-branch-input" value="<?= $branch ?>">

                <div class="sv-dropdown" x-data="{ open: false }">
                    <button type="button" class="sv-dropdown-btn" :class="open ? 'open' : ''" @click="open = !open" @click.away="open = false">
                        <svg class="icon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span class="label truncate max-w-[140px]"><?= $branchLabel ?></span>
                        <svg class="chevron w-3 h-3 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>

                    <div class="sv-dropdown-panel" x-show="open" x-cloak>
                        <div class="sv-dropdown-option <?= $branch == 'all' ? 'selected' : '' ?>" @click="document.getElementById('sv-branch-input').value='all'; document.getElementById('sv-filter-form').submit();">
                            <span>Todas las Sucursales</span>
                            <?php if ($branch == 'all'): ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            <?php endif; ?>
                        </div>
                        <?php foreach ($branches as $b): ?>
                            <div class="sv-dropdown-option <?= $branch == $b['id'] ? 'selected' : '' ?>" @click="document.getElementById('sv-branch-input').value='<?= $b['id'] ?>'; document.getElementById('sv-filter-form').submit();">
                                <span><?= htmlspecialchars($b['name']) ?></span>
                                <?php if ($branch == $b['id']): ?>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Inventory Values Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Productos -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total de Productos</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body mt-2">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmtInt($kpis['total_products']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">ARTÍCULOS ÚNICOS REGISTRADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Valor Inventario -->
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Valor de Inventario</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body mt-2">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmt($kpis['total_value']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">VALORIZADO A COSTO NETO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Stock Bajo -->
        <div class="bg-white p-4 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Stock Bajo</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="7" rx="2" ry="2" />
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body mt-2">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmtInt($kpis['low_stock']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">POR REPONER URGENTEMENTE</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Sin Stock -->
        <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Sin Stock</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="15" y1="9" x2="9" y2="15" />
                        <line x1="9" y1="9" x2="15" y2="15" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body mt-2">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmtInt($kpis['out_of_stock']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">ARTÍCULOS AGOTADOS TOTALES</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 -mt-12">
        <!-- Stock Status (Donut Representation) -->
        <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center space-y-8 shadow-xl shadow-slate-200/50">

            <div class="flex items-center justify-between w-full">
                <h3 class="text-lg text-2xl font-bold tracking-tight">Distribución de Existencias</h3>
            </div>

            <div class="relative h-48 flex items-center justify-center w-full">
                <svg class="w-48 h-48 transform -rotate-90">
                    <circle cx="96" cy="96" r="70" stroke="#f3f4f6" stroke-width="25" fill="none" />
                    <!-- Agotado (Red) - Bottom layer of colored segments -->
                    <circle cx="96" cy="96" r="70" stroke="#f43f5e" stroke-width="25" stroke-dasharray="440" stroke-dashoffset="<?= $offsetRed ?>" fill="none" />
                    <!-- Bajo (Orange) -->
                    <circle cx="96" cy="96" r="70" stroke="#f59e0b" stroke-width="25" stroke-dasharray="440" stroke-dashoffset="<?= $offsetOrange ?>" fill="none" />
                    <!-- Saludable (Green) - Top layer -->
                    <circle cx="96" cy="96" r="70" stroke="#10b981" stroke-width="25" stroke-dasharray="440" stroke-dashoffset="<?= $offsetGreen ?>" fill="none" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-3xl font-semibold text-emerald-600"><?= $distribution['healthy_pct'] ?>%</span>
                    <span class="text-[10px] font-semibold text-gray-400 uppercase">Saludable</span>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-8 w-full">
                <div class="text-center">
                    <p class="text-xs font-semibold text-emerald-600"><?= $fmtInt($distribution['healthy']) ?></p>
                    <p class="text-[10px] text-gray-400 font-semibold uppercase overflow-hidden truncate">Disponibles</p>
                </div>
                <div class="text-center">
                    <p class="text-xs font-semibold text-orange-500"><?= $fmtInt($distribution['low']) ?></p>
                    <p class="text-[10px] text-gray-400 font-semibold uppercase">Bajo Stock</p>
                </div>
                <div class="text-center">
                    <p class="text-xs font-semibold text-rose-600"><?= $fmtInt($distribution['out_of_stock']) ?></p>
                    <p class="text-[10px] text-gray-400 font-semibold uppercase">Agotado</p>
                </div>
            </div>
        </div>

        <!-- Inventory Alerts Table -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">Alertas de Reposición</h3>
                <span class="px-2 py-0.5 bg-rose-50 text-rose-600 text-[10px] font-semibold rounded-lg uppercase">Prioridad Alta</span>
            </div>
            <div class="flex-1 overflow-x-auto p-4">
                <table class="sv-table">
                    <thead class="sv-thead-custom">
                        <tr>
                            <th class="text-left">Producto</th>
                            <th class="text-left">SKU</th>
                            <th class="text-right">Stock</th>
                            <th class="text-right">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <template x-for="item in pagedAlerts" :key="item.sku">
                            <tr class="hover:bg-gray-50/30 transition-colors">
                                <td class="text-[11px] font-semibold text-gray-800" x-text="item.name"></td>
                                <td class="text-[10px] font-mono text-gray-400" x-text="item.sku"></td>
                                <td class="text-right text-[11px] font-bold text-gray-900" x-text="item.stock"></td>
                                <td class="text-right">
                                    <span :class="`border-${item.color}-100 bg-${item.color}-50 text-${item.color}-600`"
                                        class="px-2.5 py-1 rounded-lg text-[9px] font-bold border uppercase tracking-wider"
                                        x-text="item.status"></span>
                                </td>
                            </tr>
                        </template>
                        <template x-if="inventoryAlerts.length === 0">
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">Excelente, no hay alertas de reposición pendientes.</td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Controls (Premium Style) -->
            <div class="p-6  border-gray-50 flex flex-wrap items-center justify-end gap-4">
                <!-- Right side: Controls -->
                <nav class="inline-flex items-center gap-3">
                    <button @click="if(page > 1) page--"
                        :disabled="page <= 1"
                        class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="15 18 9 12 15 6" />
                        </svg>
                        Anterior
                    </button>

                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8b0032] text-white text-[14px] font-[800] shadow-[0_2px_8px_rgba(139,0,50,0.3)]">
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