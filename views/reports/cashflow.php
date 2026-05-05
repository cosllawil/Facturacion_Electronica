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

// PHP to JS data
$dailyJson = json_encode(array_reverse($dailyData ?? []));
?>

<div class="max-w-full overflow-x-hidden p-8 space-y-6">

    <!-- ===== HEADER ===== -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2 min-w-0">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Flujo de Caja</h1>
            <p class="text-sm text-gray-500 font-medium">Análisis de ingresos y egresos de los últimos <?= (count($dailyData ?? [])) ?> días</p>
        </div>
        <div class="sv-controls">
            <?php
            $curPeriodLabel = $periodOptions[$period ?? 'last30'] ?? 'Últimos 30 días';
            $curBranchLabel = 'Todas las Sucursales';
            foreach (($branches ?? []) as $b) {
                if (($branch ?? 'all') == $b['id']) {
                    $curBranchLabel = $b['name'];
                    break;
                }
            }
            ?>

            <form method="GET" action="" id="sv-filter-form">
                <input type="hidden" name="period" id="hPeriod" value="<?= htmlspecialchars($period ?? 'last30') ?>">
                <input type="hidden" name="branch" id="hBranch" value="<?= htmlspecialchars($branch ?? 'all') ?>">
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
                <div class="sv-dropdown-panel" x-show="open" x-transition:enter="duration-100" style="display:none">
                    <?php foreach ($periodOptions as $val => $lbl): ?>
                        <div class="sv-dropdown-option <?= ($period ?? 'last30') === $val ? 'selected' : '' ?>"
                            onclick="document.getElementById('hPeriod').value='<?= $val ?>'; document.getElementById('sv-filter-form').submit();">
                            <span><?= $lbl ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sucursal dropdown -->
            <div class="sv-dropdown" x-data="{ open: false }" @click.away="open = false">
                <button type="button" class="sv-dropdown-btn" :class="{ open }" @click="open = !open">
                    <svg class="icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    </svg>
                    <span class="label" id="lblBranch"><?= htmlspecialchars($curBranchLabel) ?></span>
                </button>
                <div class="sv-dropdown-panel" x-show="open" style="display:none">
                    <div class="sv-dropdown-option <?= ($branch ?? 'all') === 'all' ? 'selected' : '' ?>"
                        onclick="document.getElementById('hBranch').value='all'; document.getElementById('sv-filter-form').submit();">
                        <span>Todas</span>
                    </div>
                    <?php foreach (($branches ?? []) as $b): ?>
                        <div class="sv-dropdown-option <?= ($branch ?? 'all') == $b['id'] ? 'selected' : '' ?>"
                            onclick="document.getElementById('hBranch').value='<?= $b['id'] ?>'; document.getElementById('sv-filter-form').submit();">
                            <span><?= $b['name'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== KPIs GRID ===== -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-5">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Ingresos</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="7" y1="17" x2="17" y2="7" />
                        <polyline points="7 7 17 7 17 17" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmt($kpis['total_ingresos']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">PROMEDIO: <?= $fmt($kpis['avg_ingresos']) ?></p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Egresos</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="7" y1="7" x2="17" y2="17" />
                        <polyline points="17 7 17 17 7 17" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $fmt($kpis['total_egresos']) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">PROMEDIO: <?= $fmt($kpis['avg_egresos']) ?></p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Saldo Neto</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6" />
                        <polyline points="17 18 23 18 23 12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= ($kpis['saldo_neto'] < 0 ? '-' : '') . $fmt(abs($kpis['saldo_neto'])) ?></span>
                    <p class="text-[10px] text-gray-900 mt-1">INGRESOS - EGRESOSS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Balance de Días</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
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
                    <span class="text-3xl font-black text-gray-950">
                        <span class="text-emerald-600"><?= $kpis['pos_days'] ?></span>
                        <span class="text-slate-300 mx-0.5">/</span>
                        <span class="text-rose-600"><?= $kpis['neg_days'] ?></span>
                    </span>
                    <p class="text-[10px] text-gray-900 mt-1">DÍAS POSITIVOS / NEGATIVOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- ===== HIGHLIGHTS GRID ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
        <!-- Mejor Día -->
        <div class="bg-emerald-50/40 p-8 rounded-3xl border border-emerald-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-center">
                <div>
                    <span class="text-[13px] font-extrabold text-emerald-700 uppercase tracking-widest mb-2 block">Mejor Día</span>
                    <div class="text-4xl font-black text-emerald-600 mb-1"><?= $fmt($kpis['mejor_dia_val']) ?></div>
                    <div class="text-sm font-bold text-emerald-700/60 uppercase"><?= $kpis['mejor_dia'] ?></div>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                        <polyline points="17 6 23 6 23 12" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Peor Día -->
        <div class="bg-rose-50/40 p-8 rounded-3xl border border-rose-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-center">
                <div>
                    <span class="text-[13px] font-extrabold text-rose-700 uppercase tracking-widest mb-2 block">Peor Día</span>
                    <div class="text-4xl font-black text-rose-600 mb-1"><?= ($kpis['peor_dia_val'] < 0 ? '-' : '') . $fmt(abs($kpis['peor_dia_val'])) ?></div>
                    <div class="text-sm font-bold text-rose-700/60 uppercase"><?= $kpis['peor_dia'] ?></div>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6" />
                        <polyline points="17 18 23 18 23 12" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== CHART SECTION ===== -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-slate-200/50 overflow-hidden mb-8 p-8">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10" />
                    <line x1="12" y1="20" x2="12" y2="4" />
                    <line x1="6" y1="20" x2="6" y2="14" />
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-black text-slate-800">Flujo de Caja Diario</h3>
                <p class="text-sm font-medium text-slate-500">Ingresos vs Egresos y saldo acumulado</p>
            </div>
        </div>
        <div class="relative w-full h-[400px] overflow-hidden">
            <canvas id="cashFlowChart"></canvas>
        </div>
    </div>

    <!-- ===== DATA TABLE ===== -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-slate-200/50 overflow-hidden"
        x-data="{ 
            page: 1, 
            perPage: 10, 
            data: window.cashFlowData || [],
            get total() { return this.data.length },
            get totalPages() { return Math.ceil(this.total / this.perPage) },
            get pagedData() {
                let start = (this.page - 1) * this.perPage;
                return this.data.slice(start, start + this.perPage);
            }
         }">
        <div class="p-8  border-gray-100 flex justify-between items-end">
            <div>
                <h3 class="text-xl font-black text-slate-800">Detalle Diario</h3>
                <p class="text-sm font-medium text-slate-500 mt-1">Desglose de movimientos financieros por jornada</p>
            </div>
            <div class="text-xs font-bold text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                Total: <span class="text-slate-900" x-text="total"></span> días
            </div>
        </div>

        <div class="overflow-x-auto px-7 pb-6">
            <table class="sv-table w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Fecha</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Ventas</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Pedidos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Ingresos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Compras</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Gastos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Egresos</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Saldo</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Acumulado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="(row, idx) in pagedData" :key="idx">
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="text-[11px] text-slate-600" x-text="row.label"></td>
                            <td class="text-[11px] text-right font-medium text-slate-500" x-text="'S/ ' + Number(row.pos).toLocaleString('es-PE', {minimumFractionDigits: 2})"></td>
                            <td class="text-[11px] text-right font-medium text-slate-500" x-text="'S/ ' + Number(row.pedidos).toLocaleString('es-PE', {minimumFractionDigits: 2})"></td>
                            <td class="text-[11px] text-right font-black text-emerald-600" x-text="'S/ ' + Number(row.ingresos).toLocaleString('es-PE', {minimumFractionDigits: 2})"></td>
                            <td class="text-[11px] text-right font-medium text-slate-500" x-text="'S/ ' + Number(row.compras).toLocaleString('es-PE', {minimumFractionDigits: 2})"></td>
                            <td class="text-[11px] text-right font-medium text-slate-500" x-text="'S/ ' + Number(row.gastos).toLocaleString('es-PE', {minimumFractionDigits: 2})"></td>
                            <td class="text-[11px] text-right font-black text-rose-600" x-text="'S/ ' + Number(row.egresos).toLocaleString('es-PE', {minimumFractionDigits: 2})"></td>
                            <td class="text-[11px] text-right font-bold"
                                :class="row.neto >= 0 ? 'text-emerald-600' : 'text-rose-600'"
                                x-text="(row.neto >= 0 ? '+' : '-') + ' S/ ' + Math.abs(row.neto).toLocaleString('es-PE', {minimumFractionDigits: 2})">
                            </td>
                            <td class="text-[11px] text-center font-black text-amber-600 bg-amber-50/20" x-text="'S/ ' + Number(row.acumulado).toLocaleString('es-PE', {minimumFractionDigits: 2})"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-8 py-6 flex flex-col md:flex-row items-center justify-between gap-4 bg-white border-t border-gray-50">
            <div class="text-[11px] text-slate-400 font-bold uppercase tracking-[0.1em]">
                Mostrando <span class="text-slate-900" x-text="total === 0 ? 0 : (page - 1) * perPage + 1"></span> a
                <span class="text-slate-900" x-text="Math.min(page * perPage, total)"></span> de
                <span class="text-slate-900" x-text="total"></span> registros
            </div>

            <nav class="flex items-center gap-2">
                <button @click="if(page > 1) page--"
                    :disabled="page <= 1"
                    class="inline-flex items-center gap-2 px-5 py-2.5 border-[1.5px] border-gray-100 rounded-full bg-white text-[11px] font-black text-slate-500 uppercase tracking-widest hover:border-slate-200 hover:bg-slate-50 transition-all disabled:opacity-30 disabled:cursor-not-allowed">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Anterior
                </button>

                <!-- Page numbers -->
                <template x-for="p in totalPages" :key="p">
                    <button @click="page = p"
                        class="w-10 h-10 rounded-xl text-[13px] font-black transition-all flex items-center justify-center border"
                        :class="page === p ? 'bg-[#8b0032] text-white border-[#8b0032] shadow-lg shadow-rose-900/20' : 'bg-white text-slate-500 border-gray-100 hover:border-slate-300'">
                        <span x-text="p"></span>
                    </button>
                </template>

                <button @click="if(page < totalPages) page++"
                    :disabled="page >= totalPages"
                    class="inline-flex items-center gap-2 px-5 py-2.5 border-[1.5px] border-gray-100 rounded-full bg-white text-[11px] font-black text-slate-500 uppercase tracking-widest hover:border-slate-200 hover:bg-slate-50 transition-all disabled:opacity-30 disabled:cursor-not-allowed">
                    Siguiente
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </button>
            </nav>
        </div>
    </div>

</div>

<script>
    window.cashFlowData = <?= $dailyJson ?>;
</script>