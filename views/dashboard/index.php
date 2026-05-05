<div class="p-8 space-y-8" id="dashboard-app">
    <!-- Header Section -->
    <div class="flex flex-col gap-1">
        <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
        <p class="text-sm text-gray-500 font-medium">Bienvenido de vuelta. Aquí tienes un resumen de tu negocio.</p>
    </div>

    <!-- Alert Section -->
    <div class="bg-[#FFF1F2] border border-[#FECDD3] rounded-2xl p-4 flex items-center gap-4 relative overflow-hidden group">
        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-[#E11D48] shadow-sm shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <h4 class="text-sm font-semibold text-[#991B1B]">Límite alcanzado</h4>
            <p class="text-xs text-[#991B1B]/80 font-medium">Has alcanzado el límite de 1 usuarios. Mejora tu plan para continuar.</p>
            <!-- Progress Bar -->
            <div class="mt-3 w-full bg-[#E11D48]/10 rounded-full h-1.5 relative">
                <div class="absolute inset-y-0 left-0 bg-[#E11D48] rounded-full w-full"></div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-[11px] font-semibold text-[#991B1B]/40 uppercase tracking-widest px-2">1/1</span>
            <button class="bg-[#E11D48] text-white px-5 py-2 rounded-xl text-xs font-semibold hover:bg-[#BE123C] transition-all flex items-center gap-2">
                Mejorar plan
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 7h10v10" />
                    <path d="M7 17 17 7" />
                </svg>
            </button>
            <button class="text-[#991B1B]/40 hover:text-[#991B1B] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Ventas de Hoy -->
        <div class="bg-white p-5 rounded-2xl border border-pink-400 shadow-sm border-b-4 border-b-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Ventas de Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[28px] font-bold text-gray-900 tracking-tight leading-none">S/ <?= number_format($kpis['sales_today']['total'] ?? 0, 2) ?></div>
                <p class="text-[10px] <?= ($kpis['sales_today']['variation'] ?? 0) >= 0 ? 'text-emerald-600' : 'text-rose-600' ?> mt-1 uppercase font-semibold">
                    <?= ($kpis['sales_today']['variation'] ?? 0) >= 0 ? '+' : '' ?><?= $kpis['sales_today']['variation'] ?? 0 ?>% VS AYER
                </p>
                <a href="javascript:void(0)" class="inline-flex items-center gap-1 text-[10px] font-bold text-purple-500 hover:text-purple-600 transition-colors tracking-widest pt-1" style="text-decoration: none;">
                    <?= $kpis['sales_today']['count'] ?? 0 ?> pedidos completados
                </a>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Pedidos Pendientes -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-400 shadow-sm border-b-4 border-b-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Pendientes</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[28px] font-bold text-gray-900 tracking-tight leading-none"><?= $kpis['pending_orders'] ?? 0 ?></div>
                <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">Por procesar</p>
                <a href="/Facturacion_Electronica/pedidos" class="inline-flex items-center gap-1 text-[10px] font-bold text-blue-500 hover:text-blue-600 transition-colors tracking-widest pt-1" style="text-decoration: none;">
                    Ver pedidos
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Stock Bajo -->
        <div class="bg-white p-5 rounded-2xl border border-orange-400 shadow-sm border-b-4 border-b-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Stock bajo</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[28px] font-bold text-gray-900 tracking-tight leading-none"><?= $kpis['low_stock'] ?? 0 ?></div>
                <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">Requieren reposición</p>
                <a href="/Facturacion_Electronica/inventario" class="inline-flex items-center gap-1 text-[10px] font-bold text-orange-500 hover:text-orange-600 transition-colors tracking-widest pt-1" style="text-decoration: none;">
                    Ver inventario
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Productos -->
        <div class="bg-white p-5 rounded-2xl border border-blue-400 shadow-sm border-b-4 border-b-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Productos</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[28px] font-bold text-gray-900 tracking-tight leading-none"><?= $kpis['total_products'] ?? 0 ?></div>
                <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">En catálogo</p>
                <a href="/Facturacion_Electronica/productos" class="inline-flex items-center gap-1 text-[10px] font-bold text-purple-500 hover:text-purple-600 transition-colors tracking-widest pt-1" style="text-decoration: none;">
                    Ir a catálogo
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Area Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 p-6 shadow-sm shadow-xl shadow-slate-200/50">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 leading-tight">Ventas Últimos 7 Días</h3>
                    <p class="text-sm text-gray-400 font-medium mt-1">Evolución diaria de ventas</p>
                </div>
                <?php
                $total7Days = array_sum(array_column($sales7Days, 'total'));
                $maxSale = max(array_column($sales7Days, 'total')) ?: 1;
                ?>
                <div class="bg-gray-50 text-rose-800 px-3 py-1 rounded-full text-xs font-semibold border border-rose-100">
                    S/ <?= number_format($total7Days, 2) ?>
                </div>
            </div>
            <div class="h-[280px] w-full relative">
                <svg class="w-full h-full" viewBox="0 0 600 280" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="chartGradient" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#334155" stop-opacity="0.1" />
                            <stop offset="100%" stop-color="#334155" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <g class="stroke-gray-100" stroke-width="1">
                        <line x1="40" y1="40" x2="600" y2="40" />
                        <line x1="40" y1="100" x2="600" y2="100" />
                        <line x1="40" y1="160" x2="600" y2="160" />
                        <line x1="40" y1="220" x2="600" y2="220" />
                    </g>
                    <!-- Actual Dynamic Line Calculation -->
                    <?php
                    $points = "";
                    $fillPoints = "40,220 ";
                    foreach ($sales7Days as $i => $day) {
                        $x = 40 + ($i * (560 / 6));
                        $y = 220 - (($day['total'] / $maxSale) * 180);
                        $points .= ($i == 0 ? "M " : "L ") . "$x,$y ";
                        $fillPoints .= "L $x,$y ";
                        if ($i == count($sales7Days) - 1) $fillPoints .= "V 220 H 40 Z";
                    }
                    ?>
                    <path d="<?= $points ?>" fill="none" stroke="#334155" stroke-width="2.5" stroke-linejoin="round" />
                    <path d="<?= $fillPoints ?>" fill="url(#chartGradient)" />

                    <!-- X-axis labels -->
                    <g class="text-[11px] fill-gray-400 font-medium" text-anchor="middle">
                        <?php foreach ($sales7Days as $i => $day): ?>
                            <?php if ($i % 2 == 0 || $i == 6): ?>
                                <text x="<?= 40 + ($i * (560 / 6)) ?>" y="260"><?= $day['label'] ?></text>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </g>
                </svg>
            </div>
        </div>

        <!-- Donut Chart/Status -->
        <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm flex flex-col shadow-xl shadow-slate-200/50">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-lg font-bold text-gray-900 leading-tight">Estados de Pedidos</h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
            </div>
            <p class="text-sm text-gray-400 font-medium mb-8">Distribución actual</p>
            <div class="flex-1 flex flex-col gap-4">
                <?php if (empty($statusStats)): ?>
                    <div class="flex-1 flex flex-col items-center justify-center py-10 scale-90">
                        <div class="w-24 h-24 rounded-full bg-gray-50 flex items-center justify-center mb-6 border border-gray-100 shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-200">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-400">No hay pedidos registrados</p>
                    </div>
                <?php else: ?>
                    <?php
                    $totalStats = array_sum(array_column($statusStats, 'count'));
                    $colors = [
                        'Completado' => 'bg-emerald-500',
                        'Pendiente' => 'bg-amber-500',
                        'Anulado' => 'bg-rose-500',
                        'Enviado' => 'bg-blue-500'
                    ];
                    ?>
                    <div class="space-y-4">
                        <?php foreach ($statusStats as $stat): ?>
                            <?php $pct = ($totalStats > 0) ? ($stat['count'] / $totalStats) * 100 : 0; ?>
                            <div class="space-y-1.5">
                                <div class="flex justify-between text-xs font-bold">
                                    <span class="text-gray-600 uppercase tracking-wider"><?= $stat['status'] ?></span>
                                    <span class="text-gray-900"><?= $stat['count'] ?> (<?= round($pct) ?>%)</span>
                                </div>
                                <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full <?= $colors[$stat['status']] ?? 'bg-gray-400' ?> rounded-full" style="width: <?= $pct ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tables Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pedidos Recientes -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm shadow-xl shadow-slate-200/50 flex flex-col">
            <div class="p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight">Pedidos Recientes</h3>
                    <a href="/Facturacion_Electronica/pedidos" class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-gray-100 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        Ver todos
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>
                </div>
                <p class="text-sm text-gray-400 font-medium mb-8">Últimos pedidos recibidos en tu tienda</p>

                <?php if (empty($recentOrders)): ?>
                    <div class="flex flex-col items-center justify-center py-12">
                        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-4 border border-gray-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-200">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-400">No hay pedidos recientes</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-900 text-[10px] font-bold text-white uppercase tracking-widest">
                                    <th class="py-3 px-3 rounded-l-xl">Pedido</th>
                                    <th class="py-3 px-3">Cliente</th>
                                    <th class="py-3 px-3">Total</th>
                                    <th class="py-3 px-3 text-right rounded-r-xl">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr class="group hover:bg-gray-50/50 transition-colors">
                                        <td class="py-3 px-2 align-middle whitespace-nowrap">
                                            <span class="text-xs font-bold text-gray-900"><?= $order['voucher_number'] ?: $order['id'] ?></span>
                                            <p class="text-[10px] text-gray-400 font-medium"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                                        </td>
                                        <td class="py-3 px-2">
                                            <span class="text-[11px] font-semibold text-gray-700"><?= $order['customer_name'] ?: 'Publico General' ?></span>
                                        </td>
                                        <td class="py-3 px-2 align-middle whitespace-nowrap">
                                            <span class="text-[11px] font-bold text-gray-900">S/ <?= number_format($order['total'], 2) ?></span>
                                        </td>
                                        <td class="py-3 px-2 text-right">
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold <?= $order['status'] == 'Completado' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' ?>">
                                                <?= $order['status'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($recentOrders)): ?>
                <!-- Pagination Pedidos -->
                <div class="px-6 py-4 border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4 bg-white rounded-b-xl">
                    <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                        MOSTRANDO <span class="text-gray-600"><?= ($orderPagination['current'] - 1) * $orderPagination['limit'] + 1 ?></span> A
                        <span class="text-gray-600"><?= min($orderPagination['current'] * $orderPagination['limit'], $orderPagination['total_records']) ?></span> DE
                        <span class="text-gray-600"><?= $orderPagination['total_records'] ?></span> PEDIDOS
                    </div>
                    <nav class="flex items-center gap-3">
                        <!-- Anterior -->
                        <a href="?order_page=<?= max(1, $orderPagination['current'] - 1) ?>&stock_page=<?= $stockPagination['current'] ?>"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all <?= $orderPagination['current'] == 1 ? 'opacity-50 pointer-events-none' : '' ?> flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                            Anterior
                        </a>

                        <div class="flex items-center gap-2">
                            <?php
                            $start = max(1, $orderPagination['current'] - 1);
                            $end = min($orderPagination['total'], $start + 2);
                            if ($end - $start < 2) $start = max(1, $end - 2);
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                                <a href="?order_page=<?= $i ?>&stock_page=<?= $stockPagination['current'] ?>"
                                    class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all flex items-center justify-center <?= $orderPagination['current'] == $i ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white border border-gray-100 text-gray-600 hover:bg-gray-50 shadow-sm' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </div>

                        <!-- Siguiente -->
                        <a href="?order_page=<?= min($orderPagination['total'], $orderPagination['current'] + 1) ?>&stock_page=<?= $stockPagination['current'] ?>"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all <?= $orderPagination['current'] == $orderPagination['total'] ? 'opacity-50 pointer-events-none' : '' ?> flex items-center gap-2">
                            Siguiente
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </a>
                    </nav>
                </div>
            <?php endif; ?>
        </div>

        <!-- Stock Bajo Table Card -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm shadow-xl shadow-slate-200/50 flex flex-col">
            <div class="p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-bold text-gray-900 leading-tight">Stock Bajo</h3>
                    <a href="/Facturacion_Electronica/inventario" class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-gray-100 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        Ver todo
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>
                </div>
                <p class="text-sm text-gray-400 font-medium mb-8">Productos que necesitan reposición</p>

                <?php if (empty($lowStockProducts)): ?>
                    <div class="flex flex-col items-center justify-center py-12">
                        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-4 border border-gray-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-200">
                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-400">Todo el stock está bien</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-900 text-[10px] font-bold text-white uppercase tracking-widest">
                                    <th class="py-3 px-3 rounded-l-xl">Producto</th>
                                    <th class="py-3 px-3 text-center">Stock</th>
                                    <th class="py-3 px-3 text-right rounded-r-xl">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php foreach ($lowStockProducts as $prod): ?>
                                    <tr class="group hover:bg-gray-50/50 transition-colors">
                                        <td class="py-3 px-2">
                                            <span class="text-[11px] font-bold text-gray-900"><?= $prod['name'] ?></span>
                                            <p class="text-[11px] text-gray-400 font-medium"><?= $prod['sku'] ?> • <?= $prod['branch_name'] ?></p>
                                        </td>
                                        <td class="py-3 px-2 text-center">
                                            <span class="text-xs font-bold text-rose-600"><?= $prod['stock'] ?></span>
                                            <span class="text-[10px] text-gray-400">/ <?= $prod['min_stock'] ?></span>
                                        </td>
                                        <td class="py-3 px-2 text-right">
                                            <div class="flex justify-end">
                                                <div class="h-1.5 w-12 bg-rose-100 rounded-full overflow-hidden">
                                                    <div class="h-full bg-rose-500" style="width: <?= ($prod['min_stock'] > 0) ? min(100, ($prod['stock'] / $prod['min_stock']) * 100) : 0 ?>%"></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($lowStockProducts)): ?>
                <!-- Pagination Stock -->
                <div class="px-6 py-4  border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4 bg-white rounded-b-xl">
                    <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                        MOSTRANDO <span class="text-gray-600"><?= ($stockPagination['current'] - 1) * $stockPagination['limit'] + 1 ?></span> A
                        <span class="text-gray-600"><?= min($stockPagination['current'] * $stockPagination['limit'], $stockPagination['total_records']) ?></span> DE
                        <span class="text-gray-600"><?= $stockPagination['total_records'] ?></span> PRODUCTOS
                    </div>
                    <nav class="flex items-center gap-3">
                        <!-- Anterior -->
                        <a href="?stock_page=<?= max(1, $stockPagination['current'] - 1) ?>&order_page=<?= $orderPagination['current'] ?>"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all <?= $stockPagination['current'] == 1 ? 'opacity-50 pointer-events-none' : '' ?> flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                            Anterior
                        </a>

                        <div class="flex items-center gap-2">
                            <?php
                            $startS = max(1, $stockPagination['current'] - 1);
                            $endS = min($stockPagination['total'], $startS + 2);
                            if ($endS - $startS < 2) $startS = max(1, $endS - 2);
                            for ($i = $startS; $i <= $endS; $i++):
                            ?>
                                <a href="?stock_page=<?= $i ?>&order_page=<?= $orderPagination['current'] ?>"
                                    class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all flex items-center justify-center <?= $stockPagination['current'] == $i ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white border border-gray-100 text-gray-600 hover:bg-gray-50 shadow-sm' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </div>

                        <!-- Siguiente -->
                        <a href="?stock_page=<?= min($stockPagination['total'], $stockPagination['current'] + 1) ?>&order_page=<?= $orderPagination['current'] ?>"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all <?= $stockPagination['current'] == $stockPagination['total'] ? 'opacity-50 pointer-events-none' : '' ?> flex items-center gap-2">
                            Siguiente
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </a>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Monthly Sales Chart -->
    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm shadow-xl shadow-slate-200/50">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-900 leading-tight">Ventas Mensuales</h3>
                <p class="text-sm text-gray-400 font-medium mt-1">Comparativa de los últimos 6 meses</p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-400 bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-blue-500">
                    <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                    <path d="M18 17V9" />
                    <path d="M13 17V5" />
                    <path d="M8 17v-3" />
                </svg>
                <span>Últimos 6 meses</span>
            </div>
        </div>
        <div class="h-[250px] w-full">
            <svg class="w-full h-full" viewBox="0 0 1000 250" preserveAspectRatio="none">
                <g class="stroke-gray-100" stroke-width="1">
                    <line x1="60" y1="10" x2="1000" y2="10" />
                    <line x1="60" y1="62.5" x2="1000" y2="62.5" />
                    <line x1="60" y1="115" x2="1000" y2="115" />
                    <line x1="60" y1="167.5" x2="1000" y2="167.5" />
                    <line x1="60" y1="220" x2="1000" y2="220" />
                </g>
                <?php
                $maxMonthly = max(array_column($sales6Months, 'total')) ?: 1;
                ?>
                <g class="text-[11px] fill-gray-400 font-medium" text-anchor="end">
                    <text x="50" y="15">S/ <?= number_format($maxMonthly, 0) ?></text>
                    <text x="50" y="115">S/ <?= number_format($maxMonthly / 2, 0) ?></text>
                    <text x="50" y="225">S/ 0</text>
                </g>
                <g>
                    <?php foreach ($sales6Months as $i => $data): ?>
                        <?php
                        $barWidth = 60;
                        $spacing = (1000 - 120) / 5;
                        $x = 60 + ($i * $spacing);
                        $height = ($data['total'] / $maxMonthly) * 210;
                        $y = 220 - $height;
                        ?>
                        <rect x="<?= $x ?>" y="<?= $y ?>" width="<?= $barWidth ?>" height="<?= $height ?>" fill="<?= $data['is_current'] ? '#3b82f6' : '#94a3b8' ?>" rx="4" />
                    <?php endforeach; ?>
                </g>
                <g class="text-[11px] fill-gray-400 font-medium" text-anchor="middle">
                    <?php foreach ($sales6Months as $i => $data): ?>
                        <?php
                        $spacing = (1000 - 120) / 5;
                        $x = 60 + ($i * $spacing) + 30;
                        ?>
                        <text x="<?= $x ?>" y="245" class="<?= $data['is_current'] ? 'fill-gray-900 font-semibold' : '' ?>"><?= $data['label'] ?></text>
                    <?php endforeach; ?>
                </g>
            </svg>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm shadow-xl shadow-slate-200/50">
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-900 leading-tight">Acciones Rápidas</h3>
            <p class="text-sm text-gray-400 font-medium mt-1">Accesos directos a las funciones más utilizadas</p>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="/Facturacion_Electronica/productos/nuevo" class="flex flex-col items-center justify-center p-6 rounded-2xl bg-[#FFF1F2] border border-[#FECDD3] hover:shadow-lg hover:shadow-rose-100/50 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center mb-4 shadow-sm group-hover:scale-110 transition-transform border border-rose-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E11D48" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-800 uppercase tracking-wide">Nuevo Producto</span>
            </a>
            <a href="/Facturacion_Electronica/pedidos" class="flex flex-col items-center justify-center p-6 rounded-2xl bg-[#EFF6FF] border border-[#DBEAFE] hover:shadow-lg hover:shadow-blue-100/50 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center mb-4 shadow-sm group-hover:scale-110 transition-transform border border-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-800 uppercase tracking-wide">Ver Pedidos</span>
            </a>
            <a href="/Facturacion_Electronica/inventario" class="flex flex-col items-center justify-center p-6 rounded-2xl bg-[#FFFBEB] border border-[#FEF3C7] hover:shadow-lg hover:shadow-amber-100/50 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center mb-4 shadow-sm group-hover:scale-110 transition-transform border border-amber-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-800 uppercase tracking-wide">Inventario</span>
            </a>
            <a href="/Facturacion_Electronica/reportes" class="flex flex-col items-center justify-center p-6 rounded-2xl bg-[#FAF5FF] border border-[#F3E8FF] hover:shadow-lg hover:shadow-purple-100/50 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center mb-4 shadow-sm group-hover:scale-110 transition-transform border border-purple-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9333EA" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                        <polyline points="16 7 22 7 22 13" />
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-800 uppercase tracking-wide">Reportes</span>
            </a>
        </div>
    </div>
</div>