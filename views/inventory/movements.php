<div x-data="inventoryMovementsComponent()" class="p-8 space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Movimientos de Inventario</h1>
            <p class="text-sm text-gray-500 font-medium">Historial de entradas, salidas y ajustes de inventario</p>
        </div>
        <a href="/Facturacion_Electronica/inventario/movimientos/nuevo" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            Nuevo Movimiento
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Registro Total</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m17 2 4 4-4 4" />
                        <path d="M3 18v-2c0-1.1.9-2 2-2h16" />
                        <path d="m7 22-4-4 4-4" />
                        <path d="M21 6v2c0 1.1-.9 2-2 2H3" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="metrics.total">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1">MOVIMIENTOS DE MES</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Entradas -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Entradas</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m16 12-4 4-4-4" />
                        <path d="M12 8v8" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="metrics.entries">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1">INGRESOS DETECTADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Salidas -->
        <div class="bg-white p-5 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Salidas</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m8 12 4-4 4 4" />
                        <path d="M12 16V8" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="metrics.exits">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1">EGRESOS REGISTRADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Ajustes -->
        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ajustes</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                        <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                        <path d="M16 16h5v5" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="metrics.adjustments">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">CORRECCIONES DE STOCK</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>


    <!-- Table Section (Premium Style Overhaul) -->
    <div x-show="!loading" class="rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50  shadow-lg overflow-hidden flex flex-col bg-white">
        <!-- Filters Area -->
        <div class="p-6 pb-2">
            <h2 class="text-xl font-bold text-slate-800 tracking-tight">Historial de Movimientos</h2>
            <p class="text-sm text-gray-500 font-medium mb-8" x-text="pagination.total + ' movimientos registrados'"></p>

            <div class="flex flex-col md:flex-row gap-4 items-center mb-2">
                <!-- Search Bar -->
                <div class="relative flex-1 w-full group">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#800000] transition-colors" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" x-model.debounce.500ms="searchQuery" placeholder="Buscar por producto, SKU..."
                        class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300">
                </div>

                <!-- Filters Group -->
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <!-- Type Filter -->
                    <div class="relative w-full md:w-auto" @click.away="typeOpen = false">
                        <button @click="typeOpen = !typeOpen" type="button"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[170px] w-full">
                            <div class="flex items-center gap-2.5">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m21 16-4 4-4-4" />
                                    <path d="M17 20V4" />
                                    <path d="m3 8 4-4 4 4" />
                                    <path d="M7 4v16" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="typeFilter === '' ? 'Todos los tipos' : (typeFilter === 'IN' ? 'Entradas' : (typeFilter === 'OUT' ? 'Salidas' : 'Ajustes'))"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-300 transition-transform" :class="typeOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="typeOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute left-0 mt-2 w-52 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5" style="display: none;">
                            <button @click="typeFilter = ''; typeOpen = false"
                                class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-all"
                                :class="typeFilter === '' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                Todos los tipos
                            </button>
                            <div class="h-px bg-gray-50 my-1"></div>
                            <template x-for="option in [
                                { value: 'IN', label: 'Entradas', color: 'bg-emerald-500' },
                                { value: 'OUT', label: 'Salidas', color: 'bg-red-500' },
                                { value: 'TRANSFER', label: 'Ajustes', color: 'bg-blue-500' }
                            ]" :key="option.value">
                                <button @click="typeFilter = option.value; typeOpen = false"
                                    class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-3 transition-all"
                                    :class="typeFilter === option.value ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                    <span :class="option.color" class="h-2 w-2 rounded-full"></span>
                                    <span x-text="option.label"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Branch Filter -->
                    <div class="relative w-full md:w-auto" @click.away="branchOpen = false">
                        <button @click="branchOpen = !branchOpen" type="button"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[170px] w-full">
                            <div class="flex items-center gap-2.5">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3h18v18H3V3z" />
                                    <path d="M9 9h6v6H9V9z" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="branchFilter === '' ? 'Todas las sucursales' : (document.querySelector(`[data-branch-id='${branchFilter}']`)?.textContent || 'Todas')"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-300 transition-transform" :class="branchOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="branchOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute right-0 mt-2 w-52 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5" style="display: none;">
                            <button @click="branchFilter = ''; branchOpen = false"
                                class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-all"
                                :class="branchFilter === '' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                Todas las sucursales
                            </button>
                            <div class="h-px bg-gray-50 my-1"></div>
                            <div class="max-h-[300px] overflow-y-auto">
                                <?php if (!empty($branches)): ?>
                                    <?php foreach ($branches as $branch): ?>
                                        <button @click="branchFilter = '<?= $branch['id'] ?>'; branchOpen = false"
                                            data-branch-id="<?= $branch['id'] ?>"
                                            class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-3 transition-all"
                                            :class="branchFilter == '<?= $branch['id'] ?>' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                            <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                            <span><?= htmlspecialchars($branch['name']) ?></span>
                                        </button>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto px-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider rounded-l-2xl">Producto</th>
                        <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Tipo</th>
                        <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Cantidad / Stock</th>
                        <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Sucursal</th>
                        <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Usuario</th>
                        <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider rounded-r-2xl">Fecha</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="move in movements" :key="move.id">
                        <tr class="transition-colors hover:bg-gray-50/30 h-16 group">
                            <td class="px-6 py-3">
                                <div class="flex flex-col min-w-0">
                                    <span class="text-[11px] font-bold text-gray-900 truncate" x-text="move.product_name"></span>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="px-1.5 py-0.5 bg-gray-100 text-gray-500 rounded text-[10px] font-bold uppercase" x-text="move.sku"></span>
                                        <span class="text-[11px] text-gray-400 font-semibold truncate" x-text="move.reason"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex items-center justify-center">
                                    <span :class="{
                                        'bg-emerald-50 text-emerald-600 border-emerald-100': move.type === 'IN',
                                        'bg-rose-50 text-rose-600 border-rose-100': move.type === 'OUT',
                                        'bg-blue-50 text-blue-600 border-blue-100': move.type === 'TRANSFER'
                                    }" class="px-2.5 py-1 rounded-full text-[10px] font-bold flex items-center gap-1.5 uppercase tracking-tighter border">
                                        <template x-if="move.type === 'IN'">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m16 12-4 4-4-4" />
                                                <path d="M12 8v8" />
                                            </svg>
                                        </template>
                                        <template x-if="move.type === 'OUT'">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m8 12 4-4 4 4" />
                                                <path d="M12 16V8" />
                                            </svg>
                                        </template>
                                        <template x-if="move.type === 'TRANSFER'">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                                <path d="M3 12a9 9 0 0 0 9 9" />
                                            </svg>
                                        </template>
                                        <span x-text="move.type === 'IN' ? 'Entrada' : (move.type === 'OUT' ? 'Salida' : 'Traspaso')"></span>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="flex flex-col items-end">
                                        <div class="flex items-center gap-1.5 shadow-sm bg-gray-50/50 px-2 py-0.5 rounded-lg border border-gray-100">
                                            <span class="text-[11px] text-gray-400 font-bold" x-text="move.stock_before || 0"></span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300">
                                                <path d="M5 12h14" />
                                                <path d="m12 5 7 7-7 7" />
                                            </svg>
                                            <span class="text-[11px] font-bold" :class="move.type === 'IN' ? 'text-emerald-600' : 'text-rose-600'" x-text="move.stock_after || 0"></span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-lg text-[10px] font-black shadow-sm border"
                                        :class="move.type === 'IN' ? 'bg-emerald-500 text-white border-emerald-600' : 'bg-rose-500 text-white border-rose-600'"
                                        x-text="(move.type === 'IN' ? '+' : '-') + Number(move.qty)"></span>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <span class="text-[11px] font-bold text-gray-500 bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 uppercase tracking-tighter" x-text="move.branch_name"></span>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex items-center justify-center gap-3">
                                    <span class="text-[11px] font-bold text-gray-600 truncate max-w-[100px]" x-text="move.user_name"></span>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex flex-col items-end">
                                    <span class="text-[11px] font-black text-gray-900 uppercase tracking-tighter" x-text="new Date(move.created_at).toLocaleDateString('es-PE', { day: '2-digit', month: 'short' })"></span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest" x-text="new Date(move.created_at).toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit', hour12: true })"></span>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="movements.length === 0">
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <div class="h-12 w-12 rounded-2xl bg-gray-50 flex items-center justify-center text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-gray-400 mt-2">No se encontraron movimientos.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Pagination Section -->
        <div class="px-6 py-6 bg-gray-50/30 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                Mostrando <span class="text-gray-600" x-text="pagination.from || 0"></span>
                a <span class="text-gray-600" x-text="pagination.to || 0"></span>
                de <span class="text-gray-600" x-text="pagination.total || 0"></span> movimientos
            </div>

            <div class="flex items-center gap-2" x-show="pagination.total_pages > 1">
                <!-- Anterior -->
                <button @click="changePage(pagination.page - 1)"
                    :disabled="pagination.page === 1"
                    class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Anterior
                </button>

                <!-- Números de Página -->
                <div class="flex items-center gap-1.5">
                    <template x-for="p in Array.from({length: Math.min(5, pagination.total_pages)}, (v, i) => i + 1)" :key="p">
                        <button @click="changePage(p)"
                            :class="pagination.page === p ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white text-gray-400 border-gray-200 hover:border-gray-300 hover:text-gray-600'"
                            class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all shadow-sm"
                            x-text="p">
                        </button>
                    </template>
                    <template x-if="pagination.total_pages > 5">
                        <span class="text-gray-400 px-1">...</span>
                    </template>
                </div>

                <!-- Siguiente -->
                <button @click="changePage(pagination.page + 1)"
                    :disabled="pagination.page === pagination.total_pages"
                    class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 shadow-sm">
                    Siguiente
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
        <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando movimientos...</p>
    </div>
</div>