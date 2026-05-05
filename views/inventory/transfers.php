<div x-data="transfersModuleComponent()" x-cloak class="p-8 space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Traspasos</h1>
            <p class="text-sm text-slate-500 font-medium">Mover inventario entre ubicaciones</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="/Facturacion_Electronica/inventario/traspasos/nuevo" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-bold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Nuevo Traspaso
            </a>
        </div>
    </div>

    <!-- Stats Cards (Premium Style) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H10" />
                        <path d="M20 22.5V4a2 2 0 0 0-2-2H10" />
                        <path d="M20 22.5a2.5 2.5 0 0 1-2.5 2.5H4" />
                        <path d="M10 2v17.5" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="pagination.total || 0"></span>
                    <p class="text-[10px] text-muted-foreground mt-1">TRASPASOS REGISTRADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>


        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Pendientes</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="stats.pending || 0"></span>
                    <p class="text-[10px] text-muted-foreground mt-1">POR PROCESAR</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">En Tránsito</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z" />
                        <path d="M2 17l10 5 10-5" />
                        <path d="M2 12l10 5 10-5" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="stats.in_transit || 0"></span>
                    <p class="text-[10px] text-muted-foreground mt-1">EN CAMINO A DESTINO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Completados</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m7.5 4.27 9 5.15" />
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="stats.completed || 0"></span>
                    <p class="text-[10px] text-muted-foreground mt-1">FINALIZADOS SATISFACTORIAMENTE</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Main Content Card (Table) -->
    <div x-show="!loading" class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
        <!-- Filters Area -->
        <div class="p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-800 tracking-tight mb-1">Historial de Traspasos</h2>
                    <p class="text-sm text-gray-500 font-medium" x-text="(pagination.total || 0) + ' traspasos registrados'"></p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-4 items-center mb-6">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" x-model.debounce.500ms="searchQuery" placeholder="Buscar por número..." class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300">
                </div>

                <div class="flex items-center gap-3">
                    <!-- Status Filter -->
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" type="button"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[180px]">
                            <div class="flex items-center gap-2.5">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="statusOptions.find(o => o.val === statusFilter)?.label || 'Todos los estados'"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-300 transition-transform" :class="open ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="open" x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5">
                            <template x-for="option in statusOptions" :key="option.val">
                                <button @click="statusFilter = option.val; open = false"
                                    class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-all"
                                    :class="statusFilter === option.val ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                    <span x-text="option.label"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-y border-gray-100">
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider rounded-l-2xl">Número</th>
                            <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider">Ruta / Destino</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Productos</th>
                            <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider">Solicitante</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Estado</th>
                            <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider rounded-r-2xl">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="transfer in transfers" :key="transfer.id">
                            <tr class="transition-colors hover:bg-gray-50/30 h-16 group">
                                <td class="px-6 py-3">
                                    <span class="text-[11px] font-bold text-gray-900" x-text="'TR-' + String(transfer.id).padStart(5, '0')"></span>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center">
                                            <svg class="text-slate-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[11px] font-semibold text-gray-900" x-text="transfer.dest_name || 'Tienda'"></span>
                                            <div class="flex items-center gap-1">
                                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Desde:</span>
                                                <span class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter" x-text="transfer.from_branch || 'Almacén'"></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex items-center justify-center">
                                        <span class="bg-gray-50 text-gray-500 px-2.5 py-1 rounded-lg text-[11px] font-semibold flex items-center gap-1.5 border border-gray-100 uppercase tracking-tighter">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                                <line x1="12" y1="22.08" x2="12" y2="12" />
                                            </svg>
                                            <span x-text="transfer.qty + ' ítems'"></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-[11px] font-semibold text-gray-600" x-text="transfer.user_name"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex justify-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold flex items-center gap-1.5 uppercase tracking-tighter border shadow-sm"
                                            :class="{
                                                'bg-emerald-50 text-emerald-600 border-emerald-100': transfer.status === 'COMPLETADO',
                                                'bg-orange-50 text-orange-600 border-orange-100': transfer.status === 'PENDIENTE',
                                                'bg-blue-50 text-blue-600 border-blue-100': transfer.status === 'EN TRANSITO',
                                                'bg-gray-50 text-gray-400 border-gray-100': transfer.status === 'CANCELADO'
                                            }">
                                            <template x-if="transfer.status === 'COMPLETADO'">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </template>
                                            <template x-if="transfer.status === 'PENDIENTE' || transfer.status === 'EN TRANSITO'">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="animate-pulse">
                                                    <circle cx="12" cy="12" r="10" />
                                                </svg>
                                            </template>
                                            <span x-text="transfer.status_display"></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <div class="flex justify-end gap-1.5">
                                        <a :href="'/Facturacion_Electronica/inventario/traspasos/' + transfer.id"
                                            class="h-9 w-9 rounded-xl border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-white hover:text-[#801c3d] hover:shadow-md transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Enhanced Pagination -->
            <div class="mt-6 pt-6 border-t border-gray-50 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                    Mostrando <span class="text-gray-900 border-b border-gray-200" x-text="pagination.total === 0 ? 0 : (pagination.current_page - 1) * 10 + 1"></span>
                    a <span class="text-gray-900 border-b border-gray-200" x-text="Math.min(pagination.current_page * 10, pagination.total)"></span>
                    de <span class="text-gray-900 border-b border-gray-200" x-text="pagination.total"></span> traspasos
                </div>

                <div class="flex items-center gap-2" x-show="pagination.total > 0">
                    <button @click="changePage(pagination.current_page - 1)"
                        :disabled="pagination.current_page === 1"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Anterior
                    </button>

                    <div class="flex items-center gap-1.5">
                        <template x-for="p in Array.from({length: pagination.pages}, (_, i) => i + 1)" :key="p">
                            <button @click="changePage(p)"
                                :class="pagination.current_page === p ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-lg shadow-red-900/20' : 'bg-white text-gray-400 border-gray-100 hover:border-gray-300 hover:text-gray-600'"
                                class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all shadow-sm"
                                x-text="p">
                            </button>
                        </template>
                    </div>

                    <button @click="changePage(pagination.current_page + 1)"
                        :disabled="pagination.current_page === pagination.pages"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 shadow-sm">
                        Siguiente
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
        <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando traspasos...</p>
    </div>
</div>