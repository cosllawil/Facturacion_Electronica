<div x-data="{ 
    showDetail: false,
    selectedLog: null,
    currentPage: <?= $pagination['current_page'] ?>,
    totalPages: <?= $pagination['total_pages'] ?>,
    totalRecords: <?= $pagination['total_records'] ?>,
    loading: false,

    submitFilters() {
        this.loading = true;
        document.getElementById('filter-form').submit();
    },

    openDetail(log) {
        this.selectedLog = log;
        this.showDetail = true;
    },
    formatJson(json) {
        if (!json) return 'N/A';
        try {
            const obj = typeof json === 'string' ? JSON.parse(json) : json;
            return JSON.stringify(obj, null, 4);
        } catch (e) {
            return json;
        }
    }
}" class="p-8 space-y-6 max-w-[1600px] mx-auto">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Registro de Auditoría</h2>
            <p class="text-sm text-gray-500 font-medium tracking-tight">Historial detallado de cambios realizados por los usuarios</p>
        </div>
    </div>

    <!-- Stats Grid (New Premium Style) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Auditoría -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Auditoría</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M7 7h10M7 12h10M7 17h10" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="totalRecords"></span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">EVENTOS REGISTRADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Inicios de Sesión -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Sesiones</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" y1="12" x2="3" y2="12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format($stats['logins']) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">LOGINS DETECTADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Crítico -->
        <div class="bg-white p-5 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Eventos Críticos</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        <line x1="10" y1="11" x2="10" y2="17" />
                        <line x1="14" y1="11" x2="14" y2="17" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format($stats['critical']) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">ELIMINACIONES AUDITADAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Hoy -->
        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Actividad Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format($stats['today']) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1 text-gray-950">REGISTROS ÚLTIMAS 24H</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
        <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando registros...</p>
    </div>

    <!-- Table Section (Premium Style Overhaul) -->
    <div x-show="!loading" class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
        <!-- Filters Area -->
        <div class="p-6 pb-2">
            <h2 class="text-xl font-bold text-slate-800 leading-none mb-1">Lista de Eventos</h2>
            <p class="text-[13px] text-slate-500  mt-2 mb-6"><?= $pagination['total_records'] ?> registros encontrados en el sistema</p>

            <div class="flex flex-col md:flex-row gap-4 items-center mb-2" x-data="{ 
                entityOpen: false, 
                actionOpen: false,
                entityFilter: '<?= $filters['entity'] ?>',
                actionFilter: '<?= $filters['action'] ?>',
                searchTerm: '<?= htmlspecialchars($filters['search'] ?? '') ?>',
                submitFilters() {
                    this.$parent.submitFilters();
                }
            }">

                <!-- Filters Group -->
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <!-- Entity Filter -->
                    <div class="relative w-full md:w-auto" @click.away="entityOpen = false">
                        <button @click="entityOpen = !entityOpen" type="button"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[170px] w-full">
                            <div class="flex items-center gap-2.5">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="entityFilter === 'Todas' ? 'Entidad' : entityFilter"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-300 transition-transform" :class="entityOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="entityOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute left-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5" style="display: none;">
                            <button @click="entityFilter = 'Todas'; entityOpen = false; submitFilters()"
                                class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-all"
                                :class="entityFilter === 'Todas' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                Todas las entidades
                            </button>
                            <div class="h-px bg-gray-50 my-1"></div>
                            <div class="max-h-[300px] overflow-y-auto">
                                <?php foreach ($entities as $e): ?>
                                    <button @click="entityFilter = '<?= $e ?>'; entityOpen = false; submitFilters()"
                                        class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-3 transition-all"
                                        :class="entityFilter === '<?= $e ?>' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                        <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                        <span><?= $e ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Action Filter -->
                    <div class="relative w-full md:w-auto" @click.away="actionOpen = false">
                        <button @click="actionOpen = !actionOpen" type="button"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[170px] w-full">
                            <div class="flex items-center gap-2.5">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                    <polyline points="14.5 2 14.5 7.5 20 7.5" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="actionFilter === 'Todas' ? 'Acción' : actionFilter"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-300 transition-transform" :class="actionOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="actionOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5" style="display: none;">
                            <?php
                            $actions = ['Todas', 'CREAR', 'ACTUALIZAR', 'ELIMINAR', 'LOGIN', 'LOGOUT'];
                            foreach ($actions as $act): ?>
                                <button @click="actionFilter = '<?= $act ?>'; actionOpen = false; submitFilters()"
                                    class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-all"
                                    :class="actionFilter === '<?= $act ?>' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                    <?= $act === 'Todas' ? 'Todas las acciones' : $act ?>
                                </button>
                                <?php if ($act === 'Todas') echo '<div class="h-px bg-gray-50 my-1"></div>'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden Form for submission -->
            <form id="filter-form" method="GET" action="/Facturacion_Electronica/auditoria" class="hidden">
                <input type="hidden" name="search" id="search-input" value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                <input type="hidden" name="entity" id="entity-input" value="<?= $filters['entity'] ?>">
                <input type="hidden" name="action" id="action-input" value="<?= $filters['action'] ?>">
            </form>
        </div>

        <!-- Table Container -->
        <div id="audit-table-container" class="relative w-full overflow-auto scrollbar-thin px-6 pb-6">
            <?php $this->renderPartial('audit/_table', [
                'logs' => $logs,
                'pagination' => $pagination,
                'filters' => $filters
            ]); ?>
        </div>
    </div>

    <!-- Shadcn Detail Modal (Alpine.js) -->
    <template x-teleport="body">
        <div x-show="showDetail" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm"
            style="display: none;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click.away="showDetail = false"
                class="fixed left-[50%] top-[50%] z-50 grid w-full max-w-2xl translate-x-[-50%] translate-y-[-50%] gap-4 border bg-white p-8 shadow-2xl duration-200 sm:rounded-lg flex flex-col max-h-[90vh]"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">

                <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                    <h2 class="text-xl font-bold leading-none tracking-tight">Detalles de Auditoría</h2>
                    <p class="text-xs text-muted-foreground uppercase font-semibold tracking-widest mt-1" x-text="'Ref: LOG-' + (selectedLog?.id || '000')"></p>
                </div>

                <div class="grid gap-6 py-6 overflow-y-auto pr-2 custom-scrollbar">
                    <div class="grid grid-cols-2 gap-8 text-sm border-b pb-6 border-muted/50">
                        <div class="space-y-1.5">
                            <span class="px-6 py-3 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100">Usuario</span>
                            <p class="font-semibold text-foreground" x-text="selectedLog?.user_name || 'Sistema'"></p>
                        </div>
                        <div class="space-y-1.5">
                            <span class="px-6 py-3 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100">Fecha/Hora</span>
                            <p class="font-semibold text-foreground" x-text="selectedLog?.created_at"></p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <template x-if="selectedLog?.old_values">
                            <div class="space-y-2">
                                <span class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest ml-1">Estado Anterior</span>
                                <div class="rounded-lg bg-slate-950 p-6 font-mono text-xs text-slate-300 overflow-x-auto shadow-inner border border-white/5" x-text="formatJson(selectedLog.old_values)"></div>
                            </div>
                        </template>

                        <div class="space-y-2">
                            <span class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest ml-1" x-text="selectedLog?.old_values ? 'Estado Nuevo' : 'Datos del Evento'"></span>
                            <div class="rounded-lg bg-slate-900 p-6 font-mono text-xs text-sky-400 overflow-x-auto shadow-xl border border-sky-500/10" x-text="formatJson(selectedLog?.new_values)"></div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2 border-t pt-6 border-muted/50">
                    <button @click="showDetail = false" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </template>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>
</div>
