<script>
    // Configuración Global Senior
    window.APP_CONFIG = {
        baseUrl: '/Facturacion_Electronica',
        initialMetrics: <?php echo json_encode($metrics ?? ['count' => 0, 'total' => 0, 'avg' => 0]); ?>
    };
    window.BASE_URL = window.APP_CONFIG.baseUrl; // Retrocompatibilidad
</script>
<div class="p-8 space-y-8" id="sales-history-app">
    <!-- Breadcrumbs and Header -->
    <div class="flex flex-col gap-4">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Historial de Ventas</h1>
                <p class="text-sm text-gray-500 font-medium">Control y seguimiento de todas las transacciones</p>
            </div>
            <div class="flex items-center gap-3">
                <button id="btn-refresh-history" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                    Actualizar
                </button>
            </div>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white p-5 rounded-2xl border border-pink-400 shadow-sm border-b-4 border-b-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Total ventas</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-slate-900" id="metric-total-count"><?php echo number_format($metrics['count'] ?? 0); ?></span>
                    <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">Transacciones registradas</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-emerald-400 shadow-sm border-b-4 border-b-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Monto total</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-slate-900" id="metric-total-amount">S/ <?php echo number_format($metrics['total'] ?? 0, 2); ?></span>
                    <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">Ingresos acumulados</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#8b5cf6] shadow-sm border-b-4 border-b-[#8b5cf6] relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Ticket promedio</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-[#8b5cf6] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                        <path d="M18 17V9" />
                        <path d="M13 17V5" />
                        <path d="M8 17v-3" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-slate-900" id="metric-avg-ticket">S/ <?php echo number_format($metrics['avg'] ?? 0, 2); ?></span>
                    <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">Por transacción</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>


    </div>

    <!-- Filters and Table -->
    <div id="table-main-container" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden min-h-[500px] shadow-xl shadow-slate-200/50">
        <!-- Table Header Control -->
        <div class="p-6 border-b border-gray-50 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Lista de Ventas</h2>
                    <p class="text-sm text-gray-400 font-medium">Todas las ventas registradas en el sistema</p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-4">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <input type="text" id="sales-search" class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D]/30 transition-all font-medium" placeholder="Buscar por número de venta o nombre de cliente...">
                </div>
                <div class="flex items-center gap-2">
                    <input type="date" id="date-from" class="px-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm font-medium focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D]/30 transition-all">
                    <span class="text-sm text-gray-500 font-medium">al</span>
                    <input type="date" id="date-to" class="px-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm font-medium focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D]/30 transition-all">
                </div>
            </div>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto px-7 pb-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Comprobante</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Fecha y Hora</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Cliente</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Tipo</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Pago</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Estado</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right">Total</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right rounded-r-2xl">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50/60" id="sales-history-tbody">
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-20 text-gray-400 font-medium">No se encontraron ventas con los filtros aplicados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr class="hover:bg-gray-50/40 transition-colors group">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-[#FBE9E7] text-[#D84315] flex items-center justify-center shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                                <path d="M11 11h2v4h-2z" />
                                                <path d="M11 8h2" />
                                            </svg>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[13px] font-semibold text-gray-900 uppercase"><?php echo $sale['voucher_number'] ?: 'Sin número'; ?></span>
                                            <span class="text-[11px] text-gray-400 font-medium"><?php echo $sale['items_count'] ?? 1; ?> items</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-2 text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                        <span class="text-[13px] font-medium"><?php echo date('d/m/Y, h:i a', strtotime($sale['created_at'])); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex flex-col">
                                        <span class="text-[13px] font-semibold text-gray-800"><?php echo $sale['customer_name'] ?? 'Público General'; ?></span>
                                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest"><?php echo ($sale['customer_type'] ?? 'DNI') . ' ' . ($sale['document_number'] ?? '-------'); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex justify-start">
                                        <?php
                                        $typeClass = $sale['voucher_type'] == 'FACTURA' ? 'bg-emerald-50 text-emerald-600' : 'bg-blue-50 text-blue-600';
                                        ?>
                                        <span class="px-3 py-1 <?php echo $typeClass; ?> text-[11px] font-semibold uppercase rounded-full"><?php echo $sale['voucher_type']; ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <?php
                                        $pmName = $sale['payment_method_name'] ?? 'Efectivo';
                                        $pmIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2" /><circle cx="12" cy="12" r="2" /><path d="M6 12h.01M18 12h.01" /></svg>';
                                        $pmColor = 'text-green-600';

                                        if (stripos($pmName, 'tarjeta') !== false) {
                                            $pmIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2" /><line x1="2" y1="10" x2="22" y2="10" /></svg>';
                                            $pmColor = 'text-blue-600';
                                        } elseif (stripos($pmName, 'yape') !== false || stripos($pmName, 'plin') !== false) {
                                            $pmIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" /><path d="M12 18h.01" /></svg>';
                                            $pmColor = 'text-purple-600';
                                        } elseif (stripos($pmName, 'transferencia') !== false) {
                                            $pmIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 3 3 3-3"/><path d="M13 18l3 3 3-3"/><path d="M5 12V4a2 2 0 0 1 2-2h12"/><path d="M19 12v8a2 2 0 0 1-2 2H7"/></svg>';
                                            $pmColor = 'text-amber-600';
                                        }
                                        ?>
                                        <span class="<?php echo $pmColor; ?>"><?php echo $pmIcon; ?></span>
                                        <span class="text-[13px] font-medium text-gray-700"><?php echo htmlspecialchars($pmName); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex justify-center">
                                        <?php
                                        $statusClass = [
                                            'Completado' => 'bg-emerald-50 text-emerald-600',
                                            'Pendiente' => 'bg-amber-50 text-amber-600',
                                            'Anulado' => 'bg-rose-50 text-rose-600'
                                        ][$sale['status']] ?? 'bg-gray-50 text-gray-600';
                                        ?>
                                        <span class="px-3 py-1 <?php echo $statusClass; ?> text-[11px] font-semibold uppercase rounded-full"><?php echo $sale['status']; ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <span class="text-[13px] font-semibold text-gray-900">S/ <?php echo number_format($sale['total'], 2); ?></span>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <a href="/Facturacion_Electronica/ventas/ver/<?php echo $sale['id']; ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-[#F5F5F5] hover:bg-gray-200/80 rounded-xl text-xs font-semibold text-gray-700 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        Ver detalle
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Table Footer Pagination -->
        <div class="px-6 py-4 bg-white border-t border-gray-50 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-[11px] font-black text-gray-400 uppercase tracking-widest">
                    MOSTRANDO <span id="pagination-from" class="text-gray-900">0</span> A <span id="pagination-to" class="text-gray-900">10</span> DE <span id="pagination-total" class="text-gray-900">0</span> ORDENES
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button id="btn-prev-page" class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">

                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Anterior
                </button>

                <div id="pagination-numbers" class="flex items-center gap-1.5">
                    <button class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-[14px] font-[800] bg-[#8b0032] text-white shadow-[0_2px_8px_rgba(139,0,50,0.3)] transition-all">
                        1
                    </button>
                </div>

                <button id="btn-next-page" class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                    Siguiente
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </button>
            </div>

            <div class="flex items-center">
                <span class="text-[11px] font-black text-gray-400 uppercase tracking-widest">TICKET PROMEDIO: <span class="text-slate-900" id="footer-avg">S/ 0.00</span></span>
            </div>
        </div>
    </div>

</div>


</div>

<script src="/Facturacion_Electronica/public/js/pos-history.js?v=<?php echo time(); ?>"></script>
</body>

</html>