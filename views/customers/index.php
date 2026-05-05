<div class="p-8 space-y-6" x-data="customersList({ 
    search: '<?= $filters['search'] ?? '' ?>',
    status: '<?= $filters['status'] ?? '' ?>',
    totalRecords: <?= $pagination['total_records'] ?? 0 ?>
})">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Análisis de Ventas</h1>
            <p class="text-sm text-gray-500 font-medium">Monitoreo detallado de transacciones diarias y rendimiento de canales</p>
        </div>
        <div class="flex items-center gap-2">
            <button @click="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 w-10 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                    <path d="M21 3v5h-5" />
                    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                    <path d="M8 16H3v5" />
                </svg>
            </button>
            <a href="/Facturacion_Electronica/clientes/nuevo" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                Nuevo Cliente
            </a>
        </div>
    </div>


    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Clientes -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Clientes</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format($stats['total'] ?? 0) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">REGISTRADOS EN SISTEMA</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Clientes Activos -->
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Verificados</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 12l2 2 4-4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format($stats['active'] ?? 0) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1"><?= $stats['total'] > 0 ? round(($stats['active'] / $stats['total']) * 100) : 0 ?>% DEL TOTAL</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Newsletter -->
        <div class="bg-white p-4 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Newsletter</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format($stats['with_email'] ?? 0) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">CON EMAIL AÑADIDO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Nuevos este mes -->
        <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Nuevos (Mes)</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                        <polyline points="17 6 23 6 23 12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format($stats['new_this_month'] ?? 0) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-">CRECIMIENTO ACTUAL</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Filters and Table Container -->
    <div class="rounded-xl border bg-white text-card-foreground shadow-xl shadow-slate-200/40 overflow-hidden">
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base sm:text-lg font-semibold">Lista de Clientes</h2>
                    <p class="text-[13px] text-gray-400 font-medium"><span x-text="totalRecords"></span> clientes registrados</p>
                </div>
            </div>

            <!-- Enhanced Filters -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="text"
                        x-model="search"
                        x-ref="searchInput"
                        @input.debounce.500ms="submit"
                        @keydown.enter="submit"
                        placeholder="Buscar por nombre, email, teléfono o documento..."
                        class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300">
                </div>

                <div class="flex gap-2">
                    <!-- Custom Select for Status -->
                    <div class="relative" x-data="{ open: false, label: '<?= $filters['status'] ?: 'Estado: Todos' ?>' }" @click.away="open = false">
                        <button @click="open = !open" class="flex items-center justify-between rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:border-gray-300 transition-all focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 w-[180px] cursor-pointer shadow-sm">
                            <span x-text="label"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 text-gray-400">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div x-show="open" class="absolute z-50 min-w-[8rem] overflow-hidden rounded-md border border-slate-200 bg-white text-slate-800 shadow-lg mt-1 w-full" x-transition>
                            <div class="p-1">
                                <div @click="status = ''; label = 'Estado: Todos'; submit(); open = false" class="relative flex w-full cursor-pointer select-none items-center rounded-sm py-2 pl-8 pr-2 text-sm outline-none hover:bg-slate-100 hover:text-slate-900">
                                    <span class="absolute left-2 flex h-3.5 w-3.5 items-center justify-center" x-show="status === ''">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </span>
                                    Todos
                                </div>
                                <div @click="status = 'Activo'; label = 'Activo'; submit(); open = false" class="relative flex w-full cursor-pointer select-none items-center rounded-sm py-1.5 pl-8 pr-2 text-sm outline-none hover:bg-slate-100 hover:text-slate-900">
                                    <span class="absolute left-2 flex h-3.5 w-3.5 items-center justify-center" x-show="status === 'Activo'">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </span>
                                    Activo
                                </div>
                                <div @click="status = 'Inactivo'; label = 'Inactivo'; submit(); open = false" class="relative flex w-full cursor-pointer select-none items-center rounded-sm py-1.5 pl-8 pr-2 text-sm outline-none hover:bg-slate-100 hover:text-slate-900">
                                    <span class="absolute left-2 flex h-3.5 w-3.5 items-center justify-center" x-show="status === 'Inactivo'">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </span>
                                    Inactivo
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div x-show="!loading" class="relative">
            <div x-ref="tableContainer">
                <?php require __DIR__ . '/_table.php'; ?>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
            <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando clientes...</p>
        </div>
    </div>

</div>
</div>
