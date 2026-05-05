<style>
    body {
        overflow-x: hidden !important;
        width: 100% !important;
    }

    .main-content {
        overflow-x: hidden !important;
    }
</style>

<div x-data="purchaseOrders(<?= htmlspecialchars(json_encode([
                                'suppliers' => $suppliers ?? [],
                                'branches' => $branches ?? []
                            ]), ENT_QUOTES, 'UTF-8') ?>)" x-init="init()" class="p-4 lg:px-8 lg:py-10 space-y-8 bg-gray-50/30 min-h-screen w-full min-w-0 overflow-x-hidden" style="max-width: 100%;">
    <div class="w-full space-y-8">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Órdenes de Compra</h1>
                <p class="text-sm text-gray-500 font-medium">Gestiona las compras de mercancía a proveedores</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="/Facturacion_Electronica/inventario/ordenes-compra/nueva"
                    class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-bold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Nueva Orden
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mb-10 w-full max-w-full">
            <!-- Total Orders -->
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Total Órdenes</span>
                    <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1"></circle>
                            <circle cx="19" cy="21" r="1"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950" x-text="stats.total">0</span>
                        <p class="text-[10px] text-muted-foreground mt-1">RESUMEN GENERAL</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-sm border-b-4 border-amber-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Pendientes</span>
                    <div class="h-8 w-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950" x-text="stats.pending">0</span>
                        <p class="text-[10px] text-muted-foreground mt-1">ACCIONES REQUERIDAS</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Completed Orders -->
            <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Completadas</span>
                    <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950" x-text="stats.completed">0</span>
                        <p class="text-[10px] text-muted-foreground mt-1">PROCESADAS CON ÉXITO</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Total Amount -->
            <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Monto Total</span>
                    <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950" x-text="'S/ ' + stats.amount.toLocaleString('es-PE', {minimumFractionDigits: 2, maximumFractionDigits: 2})"><?= number_format($stats['total_amount'] ?? 0, 2) ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1">INVERSIÓN TOTAL</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div x-show="!loading" class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden mb-12 w-full">
            <!-- List Header -->
            <div class="p-8 pb-0">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-slate-800 tracking-tight">Lista de Órdenes</h2>
                    <p class="text-sm text-gray-500 font-medium" x-text="total + ' órdenes de compra'"></p>
                </div>

                <!-- Filters Bar -->
                <div class="flex flex-col lg:flex-row gap-4 mb-8">
                    <!-- Search -->
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                        <input type="text"
                            x-model="search"
                            @input.debounce.300ms="fetchData()"
                            placeholder="Buscar por número de orden..."
                            class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300">
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Status Filter -->
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open"
                                class="h-12 px-5 bg-white border border-slate-100 rounded-xl text-sm font-bold text-slate-600 outline-none hover:bg-slate-50 flex items-center gap-3 transition-all shadow-sm min-w-[150px] justify-between">
                                <span x-text="status === '' ? 'Todos' : (status.charAt(0) + status.slice(1).toLowerCase())"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-300 transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="absolute left-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 animate-dropdown">

                                <template x-for="option in [
                                { value: '', label: 'Todos' },
                                { value: 'BORRADOR', label: 'Borrador' },
                                { value: 'PENDIENTE', label: 'Pendiente' },
                                { value: 'PARCIAL', label: 'Parcial' },
                                { value: 'COMPLETADO', label: 'Completada' },
                                { value: 'CANCELADO', label: 'Cancelada' }
                            ]" :key="option.value">
                                    <div @click="status = option.value; fetchData(); open = false"
                                        class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors hover:bg-slate-50"
                                        :class="status === option.value ? 'bg-slate-50/50 text-slate-900' : 'text-slate-500'">
                                        <span x-text="option.label"></span>
                                        <template x-if="status === option.value">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Supplier Filter -->
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open"
                                class="h-12 px-5 bg-white border border-slate-100 rounded-xl text-sm font-bold text-slate-600 outline-none hover:bg-slate-50 flex items-center gap-3 transition-all shadow-sm min-w-[220px] justify-between">
                                <span x-text="supplier === '' ? 'Todos los proveedores' : (suppliers.find(s => s.id == supplier)?.name || 'Proveedor')"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-300 transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 max-h-80 overflow-y-auto animate-dropdown">

                                <div @click="supplier = ''; fetchData(); open = false"
                                    class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors hover:bg-slate-50"
                                    :class="supplier === '' ? 'bg-slate-50/50 text-slate-900' : 'text-slate-500'">
                                    <span>Todos los proveedores</span>
                                    <template x-if="supplier === ''">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </template>
                                </div>

                                <template x-for="s in suppliers" :key="s.id">
                                    <div @click="supplier = s.id; fetchData(); open = false"
                                        class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors hover:bg-slate-50"
                                        :class="supplier == s.id ? 'bg-slate-50/50 text-slate-900' : 'text-slate-500'">
                                        <span x-text="s.name"></span>
                                        <template x-if="supplier == s.id">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Destination Filter -->
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open"
                                class="h-12 px-5 bg-white border border-slate-100 rounded-xl text-sm font-bold text-slate-600 outline-none hover:bg-slate-50 flex items-center gap-3 transition-all shadow-sm min-w-[200px] justify-between">
                                <span x-text="branch === '' ? 'Todos los destinos' : branch"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-300 transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="absolute left-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 animate-dropdown">

                                <template x-for="option in [
                                { value: '', label: 'Todos los destinos' },
                                { value: 'Almacén Central', label: 'Almacén Central' },
                                { value: 'Sucursal Norte', label: 'Sucursal Norte' }
                            ]" :key="option.value">
                                    <div @click="branch = option.value; fetchData(); open = false"
                                        class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors hover:bg-slate-50"
                                        :class="branch === option.value ? 'bg-slate-50/50 text-slate-900' : 'text-slate-500'">
                                        <span x-text="option.label"></span>
                                        <template x-if="branch === option.value">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-7 pb-8">
                <div class="w-full overflow-x-auto custom-scrollbar border border-gray-100 rounded-xl" style="max-width: 100%;">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50 border-y border-gray-100">
                            <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">NÚMERO</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">PROVEEDOR</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">DESTINO</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">PRODUCTOS</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">TOTAL</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">ESTADO</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">FECHA</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="order in orders" :key="order.id">
                                <tr class="h-20 bg-white border-b border-slate-50 hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-4 py-3">
                                        <span class="text-[11px] font-bold text-slate-900" x-text="order.invoice_number"></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                                </svg>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-[11px] font-bold text-slate-900" x-text="order.supplier_name"></span>
                                                <span class="text-[10px] font-bold text-slate-400" x-text="'RUC: ' + order.supplier_ruc"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-[11px] font-bold text-slate-600" x-text="order.branch_name"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-1 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-lg" x-text="order.items_count + ' items'"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-[11px] font-bold text-slate-900 tabular-nums" x-text="'S/ ' + parseFloat(order.total || 0).toFixed(2)"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span :class="getStatusClass(order.status)" class="px-3 py-1 text-[11px] font-bold rounded-full uppercase tracking-wider shadow-sm" x-text="order.status"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-[11px] font-bold text-slate-500" x-text="new Date(order.created_at).toLocaleDateString('es-PE')"></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-2">
                                            <a :href="'/Facturacion_Electronica/inventario/ordenes-compra/' + order.id" class="w-10 h-10 flex items-center justify-center bg-white border border-slate-100 rounded-xl text-slate-400 hover:text-[#A30D2D] hover:border-red-100 transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </a>
                                            <a :href="'/Facturacion_Electronica/inventario/ordenes-compra/' + order.id + '/editar'" class="w-10 h-10 flex items-center justify-center bg-white border border-slate-100 rounded-xl text-slate-400 hover:text-[#A30D2D] hover:border-red-100 transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                            </a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    <!-- Empty State -->
                    <div x-show="orders.length === 0 && !loading"
                        class="flex flex-col items-center justify-center py-24 text-center">
                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1"></circle>
                                <circle cx="19" cy="21" r="1"></circle>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                            </svg>
                        </div>
                        <p class="text-base font-bold text-slate-400 mb-8 whitespace-pre-wrap">No hay órdenes de compra registradas</p>
                        <a href="/Facturacion_Electronica/inventario/ordenes-compra/nueva"
                            class="flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50 transition-all shadow-sm active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Crear primera orden
                        </a>
                    </div>

                </div>

                <!-- Pagination -->
                <div x-show="total > 0" class="px-6 py-6 bg-gray-50/30 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-[11px] text-slate-400 font-bold uppercase tracking-widest">
                        MOSTRANDO <span class="text-slate-900" x-text="getShowingFrom()"></span>
                        A <span class="text-slate-900" x-text="getShowingTo()"></span>
                        DE <span class="text-slate-900" x-text="total"></span> ORDENES
                    </div>

                    <nav class="flex items-center gap-2">
                        <!-- Anterior -->
                        <button @click="changePage(page - 1)"
                            :disabled="page === 1 || loading"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                            Anterior
                        </button>

                        <!-- Números de Página -->
                        <div class="flex items-center gap-1.5">
                            <template x-for="p in lastPage" :key="p">
                                <button @click="changePage(p)"
                                    class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all"
                                    :class="page === p ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white text-gray-400 border-gray-200 hover:border-gray-300 hover:text-gray-600'"
                                    x-text="p">
                                </button>
                            </template>
                        </div>

                        <!-- Siguiente -->
                        <button @click="changePage(page + 1)"
                            :disabled="page === lastPage || loading"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                            Siguiente
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Loading State -->
            <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
                <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando órdenes...</p>
            </div>
        </div>