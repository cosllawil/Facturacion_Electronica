<div class="p-8 space-y-6 max-w-7xl mx-auto" x-data="adjustmentsList()">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Ajustes de Inventario</h1>
            <p class="text-sm text-gray-500 font-medium">Conteos físicos y correcciones de stock</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="/Facturacion_Electronica/inventario/ajustes/nuevo"
                class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Nuevo Ajuste
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Ajustes</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?php echo $stats['total']; ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">REGISTROS TOTALES</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Mermas -->
        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Mermas</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-orange-600"><?php echo $stats['negative']; ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">STOCK PERDIDO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Correcciones -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Correcciones</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?php echo $stats['positive']; ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">AJUSTES POSITIVOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Conteos -->
        <div class="bg-white p-5 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Conteos</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?php echo $stats['count'] ?? 0; ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">INVENTARIO FÍSICO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Table Container (Exact Clone) -->
    <div x-show="!loading" class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
        <div class="px-7 pt-8 pb-0 mb-2">
            <h2 class="text-xl font-bold text-slate-800 tracking-tight">Historial de Ajustes</h2>
            <p class="text-sm text-gray-500 font-medium" x-text="adjustments.length + ' ajustes registrados'"></p>
        </div>

        <div class="px-7 py-6 border-b border-slate-50 bg-slate-50/20">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <div class="flex-1 relative group">
                    <input type="text" x-model="search" @input.debounce.300ms="fetchData" placeholder="Buscar por número o motivo..."
                        class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#A30D2D]/40 transition-colors" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>

                <!-- Type Filter -->
                <div class="relative w-full md:w-auto" @click.away="typeOpen = false">
                    <button @click="typeOpen = !typeOpen" type="button"
                        class="h-11 border border-slate-200 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#A30D2D]/20 transition-all outline-none min-w-[180px] w-full">
                        <div class="flex items-center gap-2.5">
                            <svg class="text-slate-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m21 16-4 4-4-4" />
                                <path d="M17 20V4" />
                                <path d="m3 8 4-4 4 4" />
                                <path d="M7 4v16" />
                            </svg>
                            <span class="text-sm font-semibold text-slate-500" x-text="type === 'Todos' ? 'Todos los tipos' : type"></span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-slate-300 transition-transform" :class="typeOpen ? 'rotate-180' : ''">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div x-show="typeOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="absolute left-0 mt-2 w-52 bg-white border border-slate-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5" style="display: none;">
                        <template x-for="option in ['Todos', 'Conteo Físico', 'Merma', 'Robo/Pérdida', 'Corrección']" :key="option">
                            <button @click="type = option; typeOpen = false; fetchData()"
                                class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center justify-between transition-all"
                                :class="type === option ? 'bg-slate-50 text-slate-900 font-bold' : 'text-slate-500 hover:bg-slate-50/50'">
                                <span x-text="option === 'Todos' ? 'Todos los tipos' : option"></span>
                                <svg x-show="type === option" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#A30D2D" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Branch Filter -->
                <div class="relative w-full md:w-auto" @click.away="branchOpen = false">
                    <button @click="branchOpen = !branchOpen" type="button"
                        class="h-11 border border-slate-200 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#A30D2D]/20 transition-all outline-none min-w-[200px] w-full">
                        <div class="flex items-center gap-2.5">
                            <svg class="text-slate-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <span class="text-sm font-semibold text-slate-500 truncate max-w-[140px]" x-text="branch_id === '' ? 'Todas las sucursales' : (document.querySelector(`[data-branch-id='${branch_id}']`)?.dataset.branchName || 'Todas')"></span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-slate-300 transition-transform" :class="branchOpen ? 'rotate-180' : ''">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div x-show="branchOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="absolute right-0 mt-2 w-64 bg-white border border-slate-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5" style="display: none;">
                        <button @click="branch_id = ''; branchOpen = false; fetchData()"
                            class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center justify-between transition-all"
                            :class="branch_id === '' ? 'bg-slate-50 text-slate-900 font-bold' : 'text-slate-500 hover:bg-slate-50/50'">
                            <span>Todas las sucursales</span>
                            <svg x-show="branch_id === ''" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#A30D2D" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </button>
                        <div class="h-px bg-slate-50 my-1"></div>
                        <div class="max-h-60 overflow-y-auto custom-scrollbar">
                            <?php foreach ($branches as $branch): ?>
                                <button @click="branch_id = '<?php echo $branch['id']; ?>'; branchOpen = false; fetchData()"
                                    data-branch-id="<?php echo $branch['id']; ?>"
                                    data-branch-name="<?php echo htmlspecialchars($branch['name']); ?>"
                                    class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center justify-between transition-all"
                                    :class="branch_id == '<?php echo $branch['id']; ?>' ? 'bg-slate-50 text-slate-900 font-bold' : 'text-slate-500 hover:bg-slate-50/50'">
                                    <span class="truncate pr-2"><?php echo htmlspecialchars($branch['name']); ?></span>
                                    <svg x-show="branch_id == '<?php echo $branch['id']; ?>'" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#A30D2D" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto px-7 pb-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Número</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Tipo</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Motivo</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Sucursal</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Cant.</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Usuario</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right rounded-r-2xl">Fecha</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="item in adjustments" :key="item.id">
                        <tr class="h-20 bg-white border-b border-slate-50 hover:bg-slate-50/50 transition-colors group">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-lg bg-indigo-50/50 flex items-center justify-center text-indigo-500 border border-indigo-100/50 flex-shrink-0 shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                            <line x1="16" y1="13" x2="8" y2="13" />
                                            <line x1="16" y1="17" x2="8" y2="17" />
                                            <polyline points="10 9 9 9 8 9" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-[11px] font-bold text-slate-800 truncate" x-text="item.number"></span>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter" x-text="'ID: ' + item.id"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex flex-col">
                                        <span :class="{
                                            'bg-emerald-50 text-emerald-600 border-emerald-100': item.type === 'Corrección' || item.type === 'Fisico+',
                                            'bg-rose-50 text-rose-600 border-rose-100': item.type === 'Merma' || item.type === 'Fisico-',
                                            'bg-blue-50 text-blue-600 border-blue-100': item.type === 'Conteo Físico'
                                        }" class="px-2.5 py-1 rounded-full text-[9px] font-bold flex items-center gap-1.5 uppercase tracking-tighter border shadow-sm">
                                            <span x-text="item.type"></span>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-normal w-[160px] align-middle">
                                <span class="text-[11px] font-bold text-slate-800 leading-snug inline-block max-w-[150px]" x-text="item.reason || 'Sin motivo especificado'"></span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[11px] font-bold text-slate-900" x-text="item.branch_name"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-[11px] font-black text-slate-800 tabular-nums leading-none" x-text="item.items_count"></span>
                                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-1">Items</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">

                                    <div class="flex flex-col min-w-0">
                                        <span class="text-[11px] font-bold text-slate-800 truncate" x-text="item.user_name"></span>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter" x-text="'Responsable'"></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <div class="flex flex-col items-center leading-tight">
                                    <span class="text-[11px] font-bold text-slate-700 tabular-nums" x-text="formatDate(item.created_at).split(' ')[0]"></span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter" x-text="formatDate(item.created_at).split(' ').slice(1).join(' ')"></span>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <!-- Pagination -->
            <div x-show="total > 0" class="mt-8 flex flex-col md:flex-row items-center justify-between gap-4  border-slate-50 pt-8 pb-4">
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
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
        <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando ajustes...</p>
    </div>
</div>