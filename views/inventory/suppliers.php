<div class="p-8 space-y-6 max-w-7xl mx-auto" x-data="suppliersManager()">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Proveedores</h1>
            <p class="text-sm text-gray-500 font-medium">Gestionar proveedores para órdenes de compra</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/Facturacion_Electronica/inventario/proveedores/nuevo"
                class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                NUEVO PROVEEDOR
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <!-- Total Proveedores -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-900 text-sm font-medium">Total Proveedores</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="stats.total || 0">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950 uppercase tracking-widest font-bold">Registrados en Sistema</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Proveedores Activos -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-900 text-sm font-medium">Proveedores Activos</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-emerald-600" x-text="stats.activos || 0">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950 uppercase tracking-widest font-bold">Operativos Actualmente</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Con Línea de Crédito -->
        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-900 text-sm font-medium">Línea de Crédito</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <line x1="2" y1="10" x2="22" y2="10" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-blue-600" x-text="stats.con_credito || 0">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950 uppercase tracking-widest font-bold">Con Facilidades de Pago</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Filters & List -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden min-h-[600px] flex flex-col">
        <div class="px-10 pt-10 pb-2">
            <div class="flex flex-col gap-4">
                <!-- Title Section -->
                <div class="space-y-1">
                    <h1 class="text-xl font-bold text-slate-800 tracking-tight">Lista de Proveedores</h1>
                    <p class="text-sm text-gray-500 font-medium mb-1">
                        <span x-text="totalCount || 0">0</span>
                        <span>Proveedores registrados</span>
                    </p>
                </div>

                <!-- Controls Section -->
                <div class="flex flex-col md:flex-row gap-2 items-center mb-0">
                    <!-- Search Bar -->
                    <div class="relative flex-1 w-full group">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-400">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#800000] transition-colors" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                        </div>
                        <input type="text" x-model="filters.search" @input.debounce.400ms="fetchData(1)"
                            placeholder="Buscar por RUC, razón social o contacto..."
                            class="w-full pl-10 h-11 border border-gray-100 bg-gray-50/30 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-[#801c3d]/10 transition-all font-medium">
                    </div>

                    <!-- Status Filter -->
                    <div class="relative w-full md:w-auto" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[170px] w-full">
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                    <path d="M21 15V6L12 3L3 6V15l9 3l9-3z" />
                                    <path d="M12 22v-4" />
                                    <path d="M12 13V3" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="filters.status === 'Todos' ? 'Todos los estados' : filters.status">Todos los estados</span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-slate-300 transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="open" x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 mt-3 w-full bg-white rounded-2xl shadow-2xl border border-gray-50 py-3 z-50">
                            <template x-for="st in ['Todos', 'Activo', 'Inactivo']">
                                <div @click="filters.status = st; fetchData(1); open = false"
                                    class="px-6 py-3 text-[13px] font-bold cursor-pointer hover:bg-slate-50 transition-colors flex items-center justify-between"
                                    :class="filters.status === st ? 'text-[#A30D2D] bg-red-50/30' : 'text-slate-500'">
                                    <span x-text="st === 'Todos' ? 'Todos los estados' : st"></span>
                                    <svg x-show="filters.status === st" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto px-10 mt-2">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider">Proveedor / RUC</th>
                        <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider">Contacto</th>
                        <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider">Crédito</th>
                        <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider">Estado</th>
                        <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="item in suppliers" :key="item.id">
                        <tr class="hover:bg-slate-50/80 transition-all group h-20">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-500 flex items-center justify-center shrink-0 border border-pink-100/50 shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 21h18" />
                                            <path d="M3 7V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v2" />
                                            <path d="M13 18H7" />
                                            <path d="M13 14H7" />
                                            <path d="M13 10H7" />
                                            <path d="M3 21V7" />
                                            <path d="M17 21V7" />
                                            <path d="M21 21V11h-4" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-[13px] font-bold text-slate-900 uppercase tracking-tight whitespace-normal line-clamp-2 leading-tight max-w-[250px]" x-text="item.name"></span>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-[10px] text-slate-500 font-bold tracking-widest uppercase bg-slate-100 px-1.5 py-0.5 rounded" x-text="item.ruc"></span>
                                            <template x-if="item.comercial_name">
                                                <span class="text-[9px] text-slate-400 font-medium uppercase truncate max-w-[150px]" x-text="'• ' + item.comercial_name"></span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex flex-col gap-1.5">
                                    <div class="flex items-center gap-2 text-[12px] text-gray-500 font-medium">
                                        <svg class="w-3.5 h-3.5 text-slate-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                        </svg>
                                        <span x-text="item.phone || '-'"></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-[12px] text-gray-400 font-medium">
                                        <svg class="w-3.5 h-3.5 text-slate-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                            <polyline points="22,6 12,13 2,6" />
                                        </svg>
                                        <span class="truncate max-w-[150px]" x-text="item.email || '-'"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex flex-col">
                                    <span class="text-[13px] font-bold text-slate-800" x-text="item.credit_days > 0 ? item.credit_days + ' Días' : 'Contado'"></span>
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-0.5" x-text="item.credit_days > 0 ? 'Con Crédito' : 'Pago Inmediato'"></span>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                <span :class="item.status === 'Activo' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-red-50 text-red-600 border-red-100'"
                                    class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-[0.1em] flex items-center gap-1.5 w-fit border shadow-sm">
                                    <div :class="item.status === 'Activo' ? 'bg-emerald-600' : 'bg-red-600'" class="w-1.5 h-1.5 rounded-full"></div>
                                    <span x-text="item.status"></span>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex items-center justify-end gap-3 px-2">
                                    <!-- View Detail -->
                                    <a :href="'/Facturacion_Electronica/inventario/proveedores/ver/' + item.id"
                                        class="text-slate-400 hover:text-slate-900 transition-all group p-1.5" title="Ver Detalle">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                    <!-- Edit -->
                                    <a :href="'/Facturacion_Electronica/inventario/proveedores/editar/' + item.id"
                                        class="text-slate-400 hover:text-slate-900 transition-all group p-1.5" title="Editar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <!-- Empty State -->
        <div x-show="suppliers.length === 0 && !loading" class="py-24 flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] border-2 border-dashed border-gray-100 flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18" />
                    <path d="M3 7V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v2" />
                    <path d="M13 18H7" />
                    <path d="M13 14H7" />
                    <path d="M13 10H7" />
                    <path d="M3 21V7" />
                    <path d="M17 21V7" />
                    <path d="M21 21V11h-4" />
                </svg>
            </div>
            <h3 class="text-lg text-2xl font-bold tracking-tight">No se encontraron proveedores</h3>
            <p class="text-[13px] text-gray-500 font-medium mt-1 max-w-[280px] mx-auto">Registra un nuevo proveedor para comenzar.</p>
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
            <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando proveedores...</p>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-6 bg-gray-50/30 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                <span>Mostrando</span>
                <span class="font-black text-slate-900" x-text="(pagination.current_page - 1) * pagination.per_page + 1"></span>
                <span>a</span>
                <span class="font-black text-slate-900" x-text="Math.min(pagination.current_page * pagination.per_page, totalCount)"></span>
                <span>de</span>
                <span class="font-black text-slate-900" x-text="totalCount"></span>
                <span>Proveedores</span>
            </div>

            <div class="flex items-center gap-2">
                <!-- Anterior -->
                <button @click="fetchData(pagination.current_page - 1)"
                    :disabled="pagination.current_page <= 1"
                    class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                    :class="pagination.current_page > 1 ? 'text-slate-400 hover:text-slate-900 hover:border-gray-200 hover:shadow-sm' : 'text-slate-300'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Anterior
                </button>

                <!-- Page Numbers -->
                <div class="flex items-center gap-2">
                    <template x-for="p in pagination.last_page" :key="p">
                        <button @click="fetchData(p)"
                            x-show="p >= pagination.current_page - 1 && p <= pagination.current_page + 1"
                            :class="pagination.current_page === p 
                            ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white text-gray-400 border-gray-200 hover:border-gray-300 hover:text-gray-600'"
                            class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all"
                            x-text="p"></button>
                    </template>
                </div>

                <!-- Siguiente -->
                <button @click="fetchData(pagination.current_page + 1)"
                    :disabled="pagination.current_page >= pagination.last_page"
                    class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                    :class="pagination.current_page < pagination.last_page ? 'text-slate-400 hover:text-slate-900 hover:border-gray-200 hover:shadow-sm' : 'text-slate-300'">
                    Siguiente
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e5e7eb;
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #d1d5db;
    }
</style>
