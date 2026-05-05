<div class="p-8 space-y-8" id="vouchers-dashboard">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Comprobantes de Pago</h1>
            <p class="text-sm text-gray-500 font-medium">Gestión integral de facturas, boletas y notas de venta</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/Facturacion_Electronica/pos" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:scale-110 transition-transform">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                Nuevo Comprobante
            </a>
        </div>
    </div>

    <!-- Metrics Cards (Premium Style) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Comprobantes -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Comprobantes</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                </div>
            </div>
            <div class="flex flex-col">
                <h3 class="text-3xl font-black text-gray-950" id="m-total-count"><?= number_format($metrics['count'] ?? 0) ?></h3>
                <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">REGISTRADOS ESTE MES</p>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-pink-500"></div>
        </div>

        <!-- Monto Total -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Monto Total</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
            <div class="flex flex-col">
                <h3 class="text-3xl font-black text-gray-950" id="m-total-amount">S/ <?= number_format($metrics['total'] ?? 0, 2) ?></h3>
                <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">VENTAS SINCRONIZADAS</p>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-emerald-500"></div>
        </div>

        <!-- Pendientes -->
        <div class="bg-white p-5 rounded-2xl border border-orange-200 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Pendientes SUNAT</span>
                <div class="h-8 w-8 rounded-lg bg-orange-200 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>
            <div class="flex flex-col">
                <h3 class="text-3xl font-black text-gray-950" id="m-pending-count">0</h3>
                <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">POR ENVIAR A LA NUBE</p>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-orange-500"></div>
        </div>

        <!-- Rechazados -->

        <div class="bg-white p-5 rounded-2xl border border-blue-200 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Rechazados SUNAT</span>
                <div class="h-8 w-8 rounded-lg bg-blue-200 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 9-6 6" />
                        <path d="m9 9 6 6" />
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </div>
            </div>
            <div class="flex flex-col">
                <h3 class="text-3xl font-black text-gray-950" id="m-rejected-count">0</h3>
                <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">REVISAR DE INMEDIATO</p>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-blue-500"></div>
        </div>
    </div>
    <!-- Filters & Table -->
    <div class="shadow-xl shadow-slate-200/50 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-slate-200/40 overflow-hidden flex flex-col min-h-[600px]">
        <!-- Table Control Header -->
        <div class="p-8 border-b border-gray-50 bg-white/50 backdrop-blur-md sticky top-0 z-10 space-y-6">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                <!-- Search -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <input type="text" id="v-search" class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300" placeholder="Buscar por número o cliente...">
                </div>

                <!-- Filters -->
                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto" x-data="{ 
                    type: 'TODOS', 
                    typeLabel: 'Todos los tipos', 
                    typeOpen: false,
                    status: 'TODOS',
                    statusLabel: 'Cualquier estado',
                    statusOpen: false 
                }">
                    <!-- Custom Type Filter -->
                    <div class="relative min-w-[200px]">
                        <button @click="typeOpen = !typeOpen"
                            class="w-full h-11 flex items-center justify-between px-5 bg-white border border-gray-200 rounded-xl text-[11px] font-black uppercase tracking-widest text-gray-700 hover:bg-gray-50 transition-all cursor-pointer">
                            <span x-text="typeLabel"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform" :class="typeOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="typeOpen" @click.away="typeOpen = false" x-transition.opacity.scale.95
                            class="absolute top-full left-0 mt-2 w-full min-w-[220px] bg-white border border-gray-100 rounded-2xl shadow-xl z-50 overflow-hidden py-1">

                            <template x-for="opt in [
                                { val: 'TODOS', label: 'Todos los tipos' },
                                { val: 'BOLETA', label: 'Boleta' },
                                { val: 'FACTURA', label: 'Factura' },
                                { val: 'NOTA', label: 'Nota de Venta' },
                                { val: 'NOTA_CREDITO', label: 'Nota de Crédito' }
                            ]" :key="opt.val">
                                <button @click="type = opt.val; typeLabel = opt.label; typeOpen = false; $nextTick(() => { $refs.typeSelect.value = opt.val; $refs.typeSelect.dispatchEvent(new Event('change')) })"
                                    class="w-full flex items-center justify-between px-4 py-3 text-[11px] font-black uppercase tracking-widest transition-colors text-left"
                                    :class="type === opt.val ? 'bg-gray-50 text-[#A30D2D]' : 'text-gray-500 hover:bg-gray-50'">
                                    <span x-text="opt.label"></span>
                                    <svg x-show="type === opt.val" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="text-[#A30D2D]">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <select id="v-type" x-ref="typeSelect" class="hidden">
                            <option value="TODOS">Todos los tipos</option>
                            <option value="BOLETA">Boleta</option>
                            <option value="FACTURA">Factura</option>
                            <option value="NOTA">Nota de Venta</option>
                            <option value="NOTA_CREDITO">Nota de Crédito</option>
                        </select>
                    </div>

                    <!-- Custom Status Filter -->
                    <div class="relative min-w-[200px]">
                        <button @click="statusOpen = !statusOpen"
                            class="w-full h-11 flex items-center justify-between px-5 bg-white border border-gray-200 rounded-xl text-[11px] font-black uppercase tracking-widest text-gray-700 hover:bg-100 transition-all cursor-pointer">
                            <span x-text="statusLabel"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform" :class="statusOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="statusOpen" @click.away="statusOpen = false" x-transition.opacity.scale.95
                            class="absolute top-full left-0 mt-2 w-full min-w-[220px] bg-white border border-gray-100 rounded-2xl shadow-xl z-50 overflow-hidden py-1">

                            <template x-for="opt in [
                                { val: 'TODOS', label: 'Cualquier estado' },
                                { val: 'Completado', label: 'Registrado' },
                                { val: 'Pendiente', label: 'Pendiente' },
                                { val: 'Anulado', label: 'Anulado' }
                            ]" :key="opt.val">
                                <button @click="status = opt.val; statusLabel = opt.label; statusOpen = false; $nextTick(() => { $refs.statusSelect.value = opt.val; $refs.statusSelect.dispatchEvent(new Event('change')) })"
                                    class="w-full flex items-center justify-between px-4 py-3 text-[11px] font-black uppercase tracking-widest transition-colors text-left"
                                    :class="status === opt.val ? 'bg-gray-50 text-[#A30D2D]' : 'text-gray-500 hover:bg-gray-50'">
                                    <span x-text="opt.label"></span>
                                    <svg x-show="status === opt.val" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="text-[#A30D2D]">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <select id="v-status" x-ref="statusSelect" class="hidden">
                            <option value="TODOS">Cualquier estado</option>
                            <option value="Completado">Registrado</option>
                            <option value="Pendiente">Pendiente</option>
                            <option value="Anulado">Anulado</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <!-- Table View -->
        <div class="overflow-x-auto px-7 pb-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Tipo / Documento</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Receptor</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Estado SUNAT</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right">Inversión Total</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="v-tbody">
                    <!-- Data will be loaded via AJAX -->
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-10 h-10 border-4 border-gray-100 border-t-[#A30D2D] rounded-full animate-spin"></div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Sincronizando registros...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-7 py-5 flex flex-col md:flex-row items-center justify-between gap-4 bg-white border-gray-100">
            <!-- Left: Mostrando (replaces Vista por página) -->
            <div class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                Mostrando <span class="text-gray-900" id="v-p-count">0</span> de <span class="text-gray-900" id="v-p-total">0</span> Documentos
            </div>

            <!-- Right: Pagination -->
            <div class="flex items-center gap-2" id="v-pagination">
                <!-- Pagination buttons here -->
            </div>
        </div>
    </div>
</div>

<!-- Scripts for the dashboard -->
<script src="/Facturacion_Electronica/public/assets/js/vouchers-dashboard.js?v=<?= time() ?>"></script>