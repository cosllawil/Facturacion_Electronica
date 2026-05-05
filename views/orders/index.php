<?php
$title = "Pedidos";
$orders = [
    [
        'id' => '#PED-001',
        'customer' => [
            'name' => 'Juan Pérez',
            'email' => 'juan.perez@example.com'
        ],
        'delivery' => '12 Mar, 2024 - Recojo en tienda',
        'status' => 'Pendiente',
        'total' => 150.50
    ],
    [
        'id' => '#PED-002',
        'customer' => [
            'name' => 'María García',
            'email' => 'maria.garcia@example.com'
        ],
        'delivery' => '11 Mar, 2024 - Delivery',
        'status' => 'Pagado',
        'total' => 285.00
    ],
    [
        'id' => '#PED-003',
        'customer' => [
            'name' => 'Carlos López',
            'email' => 'carlos.lopez@example.com'
        ],
        'delivery' => '10 Mar, 2024 - Recojo en tienda',
        'status' => 'En proceso',
        'total' => 45.00
    ]
];
?>

<div class="flex flex-col mb-2" id="pos-app">
    <!-- High Fidelity Header (unified white background) -->
    <div class="sticky top-0 z-30 flex h-12 shrink-0 items-center justify-between mb-0 bg-white -mx-8 px-8 border-b border-gray-100">
        <div class="flex items-center gap-6">
            <!-- Brand Section -->
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#A30D2D] shadow-md shadow-[#A30D2D]/20 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.56-7.43H5.12" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-base font-bold text-gray-900 leading-none">Pedidos</h1>
                    <p class="text-[10px] text-gray-400 font-medium mt-0.5">Sistema de ventas</p>
                </div>
            </div>

            <!-- Store Selector -->
            <div class="flex items-center gap-2 px-3 py-1.5 bg-white border border-gray-100 rounded-lg shadow-sm cursor-pointer hover:border-gray-200 transition-all group">
                <div class="w-6 h-6 rounded bg-[#FFF1F2] flex items-center justify-center text-[#A30D2D]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700">Principal</span>
                <svg class="text-gray-300 group-hover:text-gray-500 transition-colors" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Status Badges -->
            <div class="flex items-center gap-2">
                <div class="flex items-center gap-1.5 px-2 py-1 bg-[#ECFDF5] text-[#059669] rounded-lg border border-[#10B981]/10">
                    <div class="w-1.5 h-1.5 rounded-full bg-[#10B981] animate-pulse"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12.55a11 11 0 0 1 14.08 0" />
                        <path d="M1.42 9a16 16 0 0 1 21.16 0" />
                        <path d="M8.53 16.11a6 6 0 0 1 6.95 0" />
                        <line x1="12" y1="20" x2="12.01" y2="20" />
                    </svg>
                    <span class="text-[10px] font-semibold uppercase tracking-tight">Conectado</span>
                </div>
                <div class="flex items-center gap-1.5 px-2 py-1 bg-gray-50 text-gray-500 rounded-lg border border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    <span class="text-[10px] font-semibold" id="current-time">12:00 a. m.</span>
                </div>
            </div>

            <div class="h-6 w-px bg-gray-100"></div>

            <!-- User Profile -->
            <div class="flex items-center gap-2 group cursor-pointer">
                <div class="w-8 h-8 rounded-full bg-[#FFF1F2] border-2 border-white shadow-sm flex items-center justify-center text-[#A30D2D] relative group-hover:scale-105 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <div class="hidden md:block">
                    <p class="text-[11px] font-semibold text-gray-900 leading-none">Wilmer Coscol</p>
                    <p class="text-[9px] text-gray-400 font-medium mt-0.5">Vendedor</p>
                </div>
            </div>
            <button id="btn-fullscreen" onclick="toggleFullscreen()" title="Pantalla completa" class="w-8 h-8 rounded-lg bg-gray-50 text-gray-400 flex items-center justify-center hover:bg-gray-100 hover:text-gray-900 transition-colors">
                <svg id="icon-expand" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 3H5a2 2 0 0 0-2 2v3" />
                    <path d="M21 8V5a2 2 0 0 0-2-2h-3" />
                    <path d="M3 16v3a2 2 0 0 0 2 2h3" />
                    <path d="M16 21h3a2 2 0 0 0 2-2v-3" />
                </svg>
                <svg id="icon-compress" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="hidden">
                    <path d="M8 3v3a2 2 0 0 1-2 2H3" />
                    <path d="M21 8h-3a2 2 0 0 1-2-2V3" />
                    <path d="M3 16h3a2 2 0 0 1 2 2v3" />
                    <path d="M16 21v-3a2 2 0 0 1 2-2h3" />
                </svg>
            </button>
        </div>
    </div>
</div>


<div class="mb-4 space-y-6 pt-2">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
        </div>
        <button class="px-5 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-all flex items-center gap-2 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            Confirmar Recojo
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <!-- Total Pedidos -->
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <span class="text-gray-900 text-sm font-medium">Total Pedidos</span>
            <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h1.5a2 2 0 0 0 2-1.5L7.2 4.5h14.5l-1.5 7.5H7.2" />
                </svg>
            </div>
        </div>
        <div class="rep-card__body">
            <div class="space-y-0.5">
                <span class="text-3xl font-black text-gray-950">0</span>
                <p class="block text-[10px] font-bold text-gray-700">PEDIDOS REGISTRADOS</p>
            </div>
        </div>
        <div class="rep-card__bar"></div>
    </div>

    <!-- Ventas Totales -->
    <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <span class="text-gray-900 text-sm font-medium">Ventas Totales</span>
            <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" x2="12" y1="2" y2="22" />
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                </svg>
            </div>
        </div>
        <div class="rep-card__body">
            <div class="space-y-0.5">
                <span class="text-3xl font-black text-gray-950">S/ 0.00</span>
                <p class="block text-[10px] font-bold text-gray-700">EN VENTAS TOTALES</p>
            </div>
        </div>
        <div class="rep-card__bar"></div>
    </div>

    <!-- Pendientes -->
    <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <span class="text-gray-900 text-sm font-medium">Pendientes</span>
            <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
            </div>
        </div>
        <div class="rep-card__body">
            <div class="space-y-0.5">
                <span class="text-3xl font-black text-gray-950">0</span>
                <p class="block text-[10px] font-bold text-gray-700">POR CONFIRMAR PAGO</p>
            </div>
        </div>
        <div class="rep-card__bar"></div>
    </div>

    <!-- Pagados -->
    <div class="bg-white p-5 rounded-2xl border border-cyan-100 shadow-sm border-b-4 border-cyan-500 relative overflow-hidden group hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <span class="text-gray-900 text-sm font-medium">Pagados</span>
            <div class="h-8 w-8 rounded-lg bg-cyan-50 text-cyan-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
            </div>
        </div>
        <div class="rep-card__body">
            <div class="space-y-0.5">
                <span class="text-3xl font-black text-gray-950">0</span>
                <p class="block text-[10px] font-bold text-gray-700">LISTOS PARA ENTREGAR</p>
            </div>
        </div>
        <div class="rep-card__bar"></div>
    </div>
</div>

<!-- List Section -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-900">Lista de Pedidos</h3>
        <p class="text-sm text-gray-500 font-medium">Todos los pedidos registrados en tu tienda</p>
    </div>

    <!-- Filters & Search -->
    <div class="p-4 bg-gray-50/30 border-b border-gray-100 flex flex-col md:flex-row items-center gap-4">
        <div class="relative flex-1 group w-full">
            <span class="absolute left-4 top-1/2 -translate-y-1/2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-focus-within:text-[#9b1c31] transition-colors">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
            </span>
            <input type="text" placeholder="Buscar por número, cliente o email..." class="w-full pl-11 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#9b1c31]/10 focus:border-[#9b1c31] outline-none transition-all">
        </div>
        <div class="w-full md:w-48">
            <select class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 outline-none focus:ring-2 focus:ring-[#9b1c31]/10 focus:border-[#9b1c31] transition-all appearance-none cursor-pointer">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="en-proceso">En proceso</option>
                <option value="entregado">Entregado</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900">
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest rounded-l-2xl">Pedido</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest">Cliente</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest">Entrega</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest text-center">Estado</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest text-center">Total</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest text-right rounded-r-2xl">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-20 h-20 rounded-2xl bg-gray-50 flex items-center justify-center mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-200">
                                        <path d="m6 2 3.03 4.04" />
                                        <path d="m18 2-3.03 4.04" />
                                        <rect width="20" height="12" x="2" y="6" rx="2" />
                                        <path d="M4.5 9v5" />
                                        <path d="M16.5 9v5" />
                                        <path d="M6 12h12" />
                                        <path d="M7 18h10" />
                                        <path d="M9 15v7" />
                                        <path d="M15 15v7" />
                                    </svg>
                                </div>
                                <p class="text-[14px] font-semibold text-gray-400">No se encontraron pedidos</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-gray-900"><?php echo $order['id']; ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-gray-900"><?php echo $order['customer']['name']; ?></span>
                                    <span class="text-[12px] text-gray-500 font-medium"><?php echo $order['customer']['email']; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 font-medium">
                                <?php echo $order['delivery']; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $statusClass = 'bg-gray-50 text-gray-600';
                                if ($order['status'] === 'Pendiente') $statusClass = 'bg-orange-50 text-orange-600';
                                if ($order['status'] === 'Pagado') $statusClass = 'bg-emerald-50 text-emerald-600';
                                if ($order['status'] === 'En proceso') $statusClass = 'bg-blue-50 text-blue-600';
                                ?>
                                <span class="px-2.5 py-1 <?php echo $statusClass; ?> rounded-lg text-[11px] font-semibold uppercase tracking-wider">
                                    <?php echo $order['status']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-[#0f172a]">S/ <?php echo number_format($order['total'], 2); ?></span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="p-2 text-gray-400 hover:text-[#9b1c31] hover:bg-[#9b1c31]/5 rounded-xl transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="1" />
                                        <circle cx="12" cy="5" r="1" />
                                        <circle cx="12" cy="19" r="1" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Pedidos -->
    <div class="px-8 py-4 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4 bg-white rounded-b-2xl">
        <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
            MOSTRANDO <span class="text-gray-600">1</span> A
            <span class="text-gray-600"><?= count($orders) ?></span> DE
            <span class="text-gray-600"><?= count($orders) ?></span> PEDIDOS
        </div>
        <nav class="flex items-center gap-3">
            <button disabled class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 opacity-50 cursor-not-allowed flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Anterior
            </button>
            <div class="flex items-center gap-2">
                <button class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20">1</button>
            </div>
            <button disabled class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 opacity-50 cursor-not-allowed flex items-center gap-2">
                Siguiente
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>
        </nav>
    </div>
</div>
