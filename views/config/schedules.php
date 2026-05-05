<div x-data="scheduleManager(<?php echo htmlspecialchars($schedulesJson ?? '{}', ENT_QUOTES, 'UTF-8'); ?>)" class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl mx-auto">

    <!-- Encabezado de la Sección -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Horarios de Entrega</h1>
            <p class="text-sm text-gray-500 mt-1">Configura los rangos horarios disponibles para entregas.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-3">
            <div x-data="{ open: false }" class="relative w-full sm:w-64">
                <button @click="open = !open" @click.away="open = false" type="button" class="w-full bg-white border border-gray-200 text-gray-900 text-sm rounded-lg hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#801c3d]/20 focus:border-[#801c3d] flex items-center justify-between px-3 py-2.5 shadow-sm transition-colors cursor-pointer">
                    <span class="truncate" x-text="selectedBranch === 'all' ? 'Todas las sucursales' : selectedBranch"></span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition.opacity.duration.200ms class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto py-1" style="display: none;">
                    <div @click="selectedBranch = 'all'; open = false" class="px-3 py-2.5 text-sm cursor-pointer hover:bg-gray-50 flex items-center justify-between transition-colors" :class="selectedBranch === 'all' ? 'text-gray-900 bg-gray-50/80 font-medium' : 'text-gray-700'">
                        <span>Todas las sucursales</span>
                        <svg x-show="selectedBranch === 'all'" class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <?php foreach ($branches as $branch): ?>
                        <div @click="selectedBranch = '<?php echo addslashes($branch['name']); ?>'; open = false" class="px-3 py-2.5 text-sm cursor-pointer hover:bg-gray-50 flex items-center justify-between transition-colors" :class="selectedBranch === '<?php echo addslashes($branch['name']); ?>' ? 'text-gray-900 bg-gray-50/80 font-medium' : 'text-gray-700'">
                            <span><?php echo htmlspecialchars($branch['name']); ?></span>
                            <svg x-show="selectedBranch === '<?php echo addslashes($branch['name']); ?>'" class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <button @click="openModal('create')" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Nuevo Horario
            </button>
        </div>
    </div>

    <!-- Banner de Información -->
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex gap-4 ">
        <div class="text-gray-400 mt-0.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M12 16v-4"></path>
                <path d="M12 8h.01"></path>
            </svg>
        </div>
        <div>
            <h3 class="text-2xl font-bold tracking-tight">Gestión de Horarios</h3>
            <p class="text-sm text-gray-500 font-medium">Los horarios configurados aquí determinarán las opciones que verán tus clientes al momento de seleccionar la ventana de entrega para sus pedidos. Puedes activar o desactivar rangos temporalmente según la disponibilidad de tu flota.</p>
        </div>
    </div>

    <!-- Contenedor de Tarjetas de Sucursal -->
    <div class="space-y-6">
        <template x-for="(branchSchedules, branchName) in schedules" :key="branchName">
            <div x-show="selectedBranch === 'all' || selectedBranch === branchName" class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <!-- Header de la Sucursal -->
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 border border-indigo-100/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                                <span x-text="branchName"></span>
                            </h2>
                            <p class="text-xs text-gray-500 font-medium" x-text="`${branchSchedules.length} horario(s) configurado(s)`"></p>
                        </div>
                    </div>
                </div>

                <!-- Lista de Horarios -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <template x-for="schedule in branchSchedules" :key="schedule.id">
                            <!-- Tarjeta Individual de Horario -->
                            <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl hover:border-gray-300 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900" x-text="schedule.range"></span>
                                </div>

                                <div class="flex items-center gap-3">
                                    <!-- Toggle Switch Shadcn Style -->
                                    <button type="button"
                                        class="relative inline-flex h-5 w-[38px] shrink-0 cursor-pointer items-center justify-center rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-gray-400 transition-colors duration-200 ease-in-out border-0 shadow-sm"
                                        :class="schedule.active ? 'bg-[#801c3d]' : 'bg-gray-300'"
                                        @click="toggleStatus(schedule)"
                                        role="switch"
                                        :aria-checked="schedule.active.toString()">
                                        <span class="pointer-events-none inline-block h-[18px] w-[18px] transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                                            :class="schedule.active ? 'translate-x-[9px]' : '-translate-x-[9px]'"></span>
                                    </button>

                                    <!-- Separador vertical -->
                                    <div class="w-px h-5 bg-gray-200"></div>

                                    <!-- Acciones -->
                                    <div class="flex items-center gap-1">
                                        <button @click="openModal('edit', schedule)" class="p-1.5 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-md transition-colors" title="Editar horario">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                                <path d="m15 5 4 4"></path>
                                            </svg>
                                        </button>
                                        <button @click="deleteSchedule(schedule.id)" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors" title="Eliminar horario">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18"></path>
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <!-- Mostrar mensaje si no hay horarios -->
                        <div x-show="branchSchedules.length === 0" class="col-span-full py-8 text-center text-sm text-gray-500">
                            No hay horarios configurados para esta sucursal.
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Modal Form -->
    <div x-show="modal.isOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="modal.isOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 transition-opacity bg-gray-900/50 backdrop-blur-sm"
                @click="closeModal()"></div>

            <!-- Modal panel -->
            <div x-show="modal.isOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">

                <div class="absolute top-0 right-0 hidden pt-4 pr-4 sm:block">
                    <button @click="closeModal()" type="button" class="text-gray-400 bg-white rounded-md hover:text-gray-500 focus:outline-none">
                        <span class="sr-only">Cerrar</span>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="sm:flex sm:items-start">
                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-indigo-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-2xl font-bold tracking-tight" x-text="modal.mode === 'create' ? 'Nuevo Horario de Entrega' : 'Editar Horario'"></h3>
                        <p class="text-sm text-gray-500 font-medium">Agrega un nuevo rango horario para entregas</p>
                        <form @submit.prevent="saveSchedule" class="mt-6 space-y-4">
                            <!-- Sucursal (Only visible on Create) -->
                            <div x-show="modal.mode === 'create'" class="relative" x-data="{ open: false, selectedName: 'Seleccione una sucursal' }">
                                <label class="text-[12px] font-bold text-gray-700 uppercase mb-1">Sucursal</label>
                                <button @click="open = !open" @click.away="open = false" type="button" class="w-full h-12 bg-white border border-gray-300 text-sm rounded-2xl px-5 text-sm  hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-[#801c3d]/20 focus:border-[#801c3d] flex items-center justify-between px-3 py-2.5 shadow-sm transition-colors cursor-pointer text-left">
                                    <span class="truncate block w-full" :class="!modal.data.branch_id ? 'text-gray-400' : 'text-gray-900'" x-text="modal.data.branch_id ? selectedName : 'Seleccione una sucursal'"></span>
                                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" x-transition.opacity.duration.200ms class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto py-1" style="display: none;">
                                    <?php foreach ($branches as $branch): ?>
                                        <div @click="modal.data.branch_id = '<?php echo $branch['id']; ?>'; selectedName = '<?php echo addslashes($branch['name']); ?>'; open = false"
                                            class="px-3 py-2.5 text-sm cursor-pointer hover:bg-gray-50 flex items-center justify-between transition-colors"
                                            :class="modal.data.branch_id == '<?php echo $branch['id']; ?>' ? 'text-gray-900 bg-gray-50/80 font-medium' : 'text-gray-700'">
                                            <span><?php echo htmlspecialchars($branch['name']); ?></span>
                                            <svg x-show="modal.data.branch_id == '<?php echo $branch['id']; ?>'" class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[12px] font-bold text-gray-700 uppercase">Hora de Inicio</label>
                                    <input type="time" x-model="modal.data.start_time" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                                </div>
                                <div>
                                    <label class="text-[12px] font-bold text-gray-700 uppercase">Hora de Fin</label>
                                    <input type="time" x-model="modal.data.end_time" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                                </div>
                            </div>

                            <!-- Preview -->
                            <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <span class="text-xs text-gray-500 block mb-1">Vista previa del rango:</span>
                                <span class="text-sm font-semibold text-gray-900" x-text="(modal.data.start_time || '--:--') + ' - ' + (modal.data.end_time || '--:--')"></span>
                            </div>

                            <div class="py-2 bg-gray-50/50 flex justify-end gap-3">
                                <button type="button"
                                    @click="closeModal()"
                                    class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none"
                                    :disabled="loading">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                    CANCELAR
                                </button>
                                <button type="submit"
                                    class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none"
                                    :disabled="loading">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                        <polyline points="7 3 7 8 15 8"></polyline>
                                    </svg>
                                    <span x-text="modal.mode === 'create' ? 'CREAR HORA': 'GUARDAR'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
