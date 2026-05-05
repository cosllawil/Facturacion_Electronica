<div x-data="customersReport(<?= htmlspecialchars(json_encode([
                                    'topBuyers' => $topBuyers,
                                    'growth'    => $growth,
                                    'offset'    => $offset
                                ]), ENT_QUOTES, 'UTF-8') ?>)" class="p-8 space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Reporte de Clientes</h1>
            <p class="text-sm text-gray-500 font-medium">Análisis de fidelidad y comportamiento de compra</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Date Filter Dropdown (Alpine.js) -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center gap-2.5 px-4 py-2 bg-white border border-gray-200 rounded-xl shadow-sm hover:border-gray-300 transition-all text-[13px] font-semibold text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span><?= $periodLabel ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 ml-1 transition-transform" :class="open ? 'rotate-180' : ''">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </button>

                <div x-show="open"
                    @click.away="open = false"
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="sv-dropdown-panel shadow-xl" x-cloak>
                    <?php
                    $options = [
                        'today'     => 'Hoy',
                        'week'      => 'Esta semana',
                        'month'     => 'Este mes',
                        'year'      => 'Este año'
                    ];
                    foreach ($options as $key => $label):
                    ?>
                        <a href="?period=<?= $key ?>"
                            class="sv-dropdown-option <?= $period === $key ? 'selected' : '' ?>">
                            <span><?= $label ?></span>
                            <?php if ($period === $key): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- Customer Metrics Grid -->
    <div class="rep-cards-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Clientes -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Clientes</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950 tracking-tight leading-none"><?= number_format($kpis['total']) ?></div>
                <p class="text-[10px] text-gray-900 mt-1">REGISTRADOS EN SISTEMA</p>
            </div>
        </div>

        <!-- Verificados -->
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Verificados</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <polyline points="16 11 18 13 22 9" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950 tracking-tight leading-none"><?= number_format($kpis['active']) ?></div>
                <p class="text-[10px] text-gray-900 mt-1"><?= $kpis['active_pct'] ?>% DEL TOTAL CARTERA</p>
            </div>
        </div>

        <!-- Newsletter -->
        <div class="bg-white p-4 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Newsletter</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950 tracking-tight leading-none"><?= number_format($kpis['with_email']) ?></div>
                <p class="text-[10px] text-gray-900 mt-1">CON CORREO VINCULADO</p>
            </div>
        </div>

        <!-- Nuevos -->
        <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Nuevos Clientes</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                        <polyline points="17 6 23 6 23 12" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950"><?= number_format($kpis['new_this_month']) ?></div>
                <p class="text-[10px] text-gray-900 mt-1">NUEVOS REGISTROS <?= $periodLabel ?></p>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 -mt-12">
        <!-- Top Buyers Table -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gradient-to-r from-white to-gray-50/30">
                <div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Top 20 Clientes VIP</h3>
                    <p class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mt-1">Mayor volumen de compra acumulado</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black rounded-full uppercase tracking-widest">Fidelizados</span>
                </div>
            </div>
            <div class="overflow-x-auto px-7 pb-6">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-y border-gray-100">
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">#</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Cliente</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right">Frecuencia</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl align-middle whitespace-nowrap text-right">Inversión Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="(c, index) in topBuyers" :key="index">
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-8 py-4">
                                    <div :class="index < 3 && offset === 0 ? 'bg-amber-100 text-amber-700 ring-2 ring-amber-50' : 'bg-gray-100 text-gray-500'"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center text-[11px] font-black"
                                        x-text="offset + index + 1"></div>
                                </td>
                                <td class="px-8 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-[11px] font-black text-gray-900 group-hover:text-[#A30D2D] transition-colors" x-text="c.name"></span>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tight" x-text="c.document_number || (c.phone ? 'TEL: ' + c.phone : 'SIN DOCUMENTO')"></span>
                                    </div>
                                </td>
                                <td class="px-8 py-4 text-right">
                                    <div class="flex flex-col items-end">
                                        <span class="text-[11px] font-black text-gray-900" x-text="c.purchases"></span>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">COMPRAS</span>
                                    </div>
                                </td>
                                <td class="px-8 py-4 text-right">
                                    <div class="flex flex-col items-end">
                                        <span class="text-[11px] font-black text-emerald-600" x-text="'S/ ' + parseFloat(c.total_spent).toLocaleString('es-PE', { minimumFractionDigits: 2 })"></span>
                                        <span class="text-[9px] font-bold text-emerald-400 uppercase tracking-tighter">VENTA NETA</span>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <?php if ($totalItems == 0): ?>
                <div class="p-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 text-gray-200 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                        </svg>
                    </div>
                    <h4 class="text-lg text-2xl font-bold tracking-tight">Sin clientes en este periodo</h4>
                    <p class="text-xs font-medium text-gray-400  tracking-widest">No se encontraron registros para el rango seleccionado.</p>
                </div>
            <?php endif; ?>

            <!-- Barra de Paginacion -->
            <div class="relative z-10 px-8 py-6 flex flex-col md:flex-row justify-between items-center gap-6 border-t border-gray-50">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">
                    Mostrando <span class="text-black font-black"><?= $totalItems > 0 ? $offset + 1 : 0 ?></span> a <span class="text-black font-black"><?= min($offset + $limit, $totalItems) ?></span> de <span class="text-black font-black"><?= $totalItems ?></span> Registros
                </div>

                <div class="flex items-center gap-3">
                    <!-- Anterior -->
                    <?php if ($page > 1): ?>
                        <a href="?period=<?= $period ?>&page=<?= $page - 1 ?>" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold text-gray-600 uppercase hover:bg-gray-50 transition-all shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15 18 9 12 15 6" />
                            </svg>
                            Anterior
                        </a>
                    <?php else: ?>
                        <div class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="15 18 9 12 15 6" />
                            </svg>
                            Anterior
                        </div>
                    <?php endif; ?>

                    <!-- Numeros de Pagina -->
                    <div class="flex items-center gap-1.5">
                        <?php if ($totalPages <= 1): ?>
                            <div class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8b0032] text-white text-[14px] font-[800] shadow-[0_2px_8px_rgba(139,0,50,0.3)]">1</div>
                        <?php else: ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <div class="w-8 h-8 flex items-center justify-center bg-[#A30D2D] text-white rounded-full text-xs font-black shadow-md"><?= $i ?></div>
                                <?php elseif ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                    <a href="?period=<?= $period ?>&page=<?= $i ?>" class="w-8 h-8 flex items-center justify-center bg-white border border-gray-200 text-gray-500 rounded-lg text-xs font-bold hover:bg-gray-50 transition-all shadow-sm"><?= $i ?></a>
                                <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                    <span class="text-gray-400 font-bold">...</span>
                                <?php endif; ?>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Siguiente -->
                    <?php if ($page < $totalPages): ?>
                        <a href="?period=<?= $period ?>&page=<?= $page + 1 ?>" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold text-gray-600 uppercase hover:bg-gray-50 transition-all shadow-sm">
                            Siguiente
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </a>
                    <?php else: ?>
                        <div class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                            Siguiente
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Growth Analysis (Premium Chart Style) -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-8 flex flex-col justify-between shadow-xl shadow-slate-200/50">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20v-6M6 20V10M18 20V4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Adquisición</h3>
                        <p class="block text-[11px] font-bold text-gray-700  mb-2">Registros Mensuales</p>
                    </div>
                </div>

                <div class="space-y-7 pt-4">
                    <template x-for="(month, i) in growth" :key="i">
                        <div class="space-y-2.5 group">
                            <div class="flex justify-between items-end">
                                <span class="text-[12px] font-black text-gray-500 group-hover:text-gray-900 transition-colors" x-text="month.name"></span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-[16px] font-black text-gray-900" x-text="month.val"></span>
                                    <span class="text-[9px] font-bold text-gray-400 tracking-tighter uppercase">Nuevos</span>
                                </div>
                            </div>
                            <div class="h-2.5 bg-gray-50 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500 rounded-full group-hover:bg-indigo-600 transition-all duration-700"
                                    :style="`width: ${Math.max(5, (month.val / (Math.max(...growth.map(m => m.val)) || 1)) * 100)}%`"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-8 border-gray-50">
                <div class="bg-emerald-50 rounded-2xl p-5 flex items-center gap-4 border border-emerald-100 group transition-all hover:bg-emerald-100/50">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-sm group-hover:rotate-6 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-emerald-700 uppercase tracking-widest mb-0.5">Tasa de Fidelidad</p>
                        <p class="text-lg font-black text-emerald-900"><?= $kpis['active_pct'] ?>%</p>
                        <p class="text-[11px] font-bold text-emerald-600 opacity-80 leading-tight">Clientes registrados con actividad recurrente en el sistema.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>