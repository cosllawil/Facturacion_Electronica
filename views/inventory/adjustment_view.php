<div class="space-y-10 animate-fade-in p-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-6">
            <a href="/Facturacion_Electronica/inventario/ajustes"
                class="w-14 h-14 flex items-center justify-center bg-white border border-slate-100 rounded-2xl text-slate-400 hover:text-[#A30D2D] hover:border-red-100 transition-all shadow-xl shadow-slate-200/40">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Ajuste <?php echo $adjustment['number']; ?></h1>
                <p class="text-sm text-gray-500 font-medium">Detalle del movimiento de regularización</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="window.print()"
                class="bg-white text-slate-700 border border-slate-200 hover:border-slate-300 rounded-2xl px-8 py-4 text-xs font-black uppercase tracking-widest shadow-xl shadow-slate-200/40 transition-all transform hover:-translate-y-1 flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9V2h12v7" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <rect x="6" y="14" width="12" height="8" />
                </svg>
                Imprimir
            </button>
        </div>
    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex items-center gap-6 border-b-4 border-b-blue-500">
            <div class="w-16 h-16 rounded-3xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
            </div>
            <div>
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-1">Sucursal</span>
                <span class="text-lg font-bold text-slate-900 block leading-tight"><?php echo $adjustment['branch_name']; ?></span>
                <span class="text-xs font-bold text-slate-400 mt-1 block uppercase"><?php echo date('d/m/Y H:i', strtotime($adjustment['created_at'])); ?></span>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex items-center gap-6 border-b-4 border-b-amber-500">
            <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
            </div>
            <div>
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-1">Tipo de Ajuste</span>
                <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider inline-block mt-1
                      <?php echo $adjustment['type'] == 'Merma' ? 'bg-rose-50 text-rose-600' : ($adjustment['type'] == 'Conteo Físico' ? 'bg-blue-50 text-blue-600' : 'bg-amber-50 text-amber-600'); ?>">
                    <?php echo $adjustment['type']; ?>
                </span>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex items-center gap-6 border-b-4 border-b-[#A30D2D]">
            <div class="w-16 h-16 rounded-3xl bg-[#A30D2D]/5 text-[#A30D2D] flex items-center justify-center shrink-0 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
            </div>
            <div>
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-1">Responsable</span>
                <span class="text-lg font-bold text-slate-900 block leading-tight"><?php echo $adjustment['user_name']; ?></span>
                <span class="text-[10px] font-black text-slate-400 mt-1 block uppercase tracking-tighter">OPERACIÓN: #<?php echo $adjustment['id']; ?></span>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-50 bg-slate-50/30">
            <h3 class="text-lg font-black text-slate-900 tracking-tight uppercase">Productos Detallados</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900 h-14">
                        <th class="px-10 text-[11px] font-bold text-white uppercase tracking-[0.2em] align-middle">Producto</th>
                        <th class="px-10 text-[11px] font-bold text-white uppercase tracking-[0.2em] align-middle text-center">Stock Sistema</th>
                        <th class="px-10 text-[11px] font-bold text-white uppercase tracking-[0.2em] align-middle text-center">Conteo Físico</th>
                        <th class="px-10 text-[11px] font-bold text-white uppercase tracking-[0.2em] align-middle text-center">Diferencia</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php foreach ($adjustment['items'] as $item): ?>
                        <tr class="hover:bg-slate-50/50 transition-all group h-16 border-b border-slate-50 last:border-none">
                            <td class="px-10">
                                <div class="flex items-center gap-4">
                                    <div class="h-9 w-9 flex items-center justify-center bg-slate-50 text-slate-400 rounded-xl group-hover:bg-white group-hover:shadow-md group-hover:text-slate-600 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m7.5 4.27 9 5.15" />
                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                            <path d="M12 22V12" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[11px] font-bold text-slate-900"><?php echo $item['product_name']; ?></span>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter mt-0.5"><?php echo 'SKU: ' . $item['sku']; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-10 text-center">
                                <span class="text-xs font-bold text-slate-400 bg-slate-50 px-3 py-1.5 rounded-lg tabular-nums border border-slate-100"><?php echo $item['stock_system']; ?></span>
                            </td>
                            <td class="px-10 text-center">
                                <span class="text-xs font-bold text-slate-900 bg-white px-3 py-1.5 rounded-lg tabular-nums border border-slate-100"><?php echo $item['stock_physical']; ?></span>
                            </td>
                            <td class="px-10 text-center">
                                <span class="text-xs font-bold tabular-nums px-3 py-1.5 rounded-lg border
                                      <?php echo $item['difference'] > 0 ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : ($item['difference'] < 0 ? 'bg-rose-50 text-rose-600 border-rose-100' : 'bg-slate-50 text-slate-400 border-slate-100'); ?>">
                                    <?php echo ($item['difference'] > 0 ? '+' : '') . $item['difference']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer Summary -->
        <div class="p-10 bg-slate-50/50 border-t border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div class="max-w-xl">
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest block mb-3">Motivo y Observaciones</span>
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm border-l-8 border-[#A30D2D]">
                    <p class="text-sm font-bold text-slate-900 mb-2"><?php echo $adjustment['reason']; ?></p>
                    <p class="text-sm text-slate-500 font-medium italic"><?php echo !empty($adjustment['notes']) ? $adjustment['notes'] : 'No se incluyeron notas adicionales.'; ?></p>
                </div>
            </div>
            <div class="bg-slate-900 px-12 py-8 rounded-[2rem] shadow-2xl shadow-slate-900/20 flex flex-col items-end border border-slate-800 self-stretch md:self-auto">
                <span class="text-[10px] font-black text-white/50 uppercase tracking-[0.2em] mb-2">Resumen de Items</span>
                <div class="flex items-center gap-6">
                    <div class="text-right">
                        <span class="text-[9px] font-black text-emerald-400/60 uppercase block">Total Items</span>
                        <span class="text-2xl font-bold text-white tabular-nums"><?php echo count($adjustment['items']); ?></span>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div class="text-right">
                        <span class="text-[9px] font-black text-rose-400/60 uppercase block">Movimientos</span>
                        <span class="text-2xl font-bold text-white tabular-nums">Realizado</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>