<div x-data="configShipping(<?php echo htmlspecialchars(json_encode([
                                'zones' => $zones,
                                'branches' => $branches
                            ]), ENT_QUOTES, 'UTF-8'); ?>)" class="p-8 space-y-8">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Zonas de Envío</h1>
            <p class="text-sm text-gray-500 font-medium">Gestiona las zonas de delivery y sus costos por ubicación</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- Branch Filter -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-semibold text-gray-700 flex items-center gap-2 hover:border-gray-300 transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    <span x-text="selectedBranch === 'all' ? 'Todas las sucursales' : branches.find(b => b.id == selectedBranch).name"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 py-2 overflow-hidden" x-transition>
                    <button @click="selectedBranch = 'all'; open = false" class="w-full text-left px-4 py-2 text-sm font-medium hover:bg-gray-50 transition-colors" :class="selectedBranch === 'all' ? 'text-[#801c3d] bg-rose-50/50' : 'text-gray-600'">Todas las sucursales</button>
                    <template x-for="branch in branches" :key="branch.id">
                        <button @click="selectedBranch = branch.id; open = false" class="w-full text-left px-4 py-2 text-sm font-medium hover:bg-gray-50 transition-colors" :class="selectedBranch == branch.id ? 'text-[#801c3d] bg-rose-50/50' : 'text-gray-600'" x-text="branch.name"></button>
                    </template>
                </div>
            </div>

            <button @click="openCreateModal()" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" x2="19" y2="12" />
                </svg>
                Nueva Zona
            </button>
        </div>
    </div>

    <!-- Zones List Grouped by Branch -->
    <div class="space-y-6">
        <template x-for="(groupZones, branchName) in getGroupedZones()" :key="branchName">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="bg-gray-50/50 px-6 py-3 border-b border-gray-100 bg-slate-900  overflow-hidden">
                    <h3 class="text-xs  font-black text-white text-gray-400 uppercase tracking-widest" x-text="branchName"></h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-50">
                                <th class="h-12 px-6 text-left align-middle font-semibold text-gray-900 text-sm">Zona</th>
                                <th class="h-12 px-6 text-left align-middle font-semibold text-gray-900 text-sm">Costo</th>
                                <th class="h-12 px-6 text-center align-middle font-semibold text-gray-900 text-sm">Estado</th>
                                <th class="h-12 px-6 text-right align-middle font-semibold text-gray-900 text-sm">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="z in groupZones" :key="z.id">
                                <tr class="transition-all duration-300 h-16" :class="z.status === 'Inactivo' ? 'bg-gray-50/30 opacity-60 grayscale-[0.5]' : 'hover:bg-gray-50/50'">
                                    <td class="px-6 py-3 text-[13px]">
                                        <div class="flex items-center gap-3">
                                            <div :class="z.status === 'Activo' ? 'bg-green-500' : 'bg-gray-400'" class="h-1.5 w-1.5 rounded-full shadow-sm"></div>
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-gray-900" x-text="z.name"></span>
                                                <span class="text-[11px] text-gray-400 font-medium" x-text="z.description || 'Sin descripción'"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="text-sm font-mono font-bold text-gray-700" x-text="`S/ ${parseFloat(z.price).toFixed(2)}`"></span>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <div class="flex flex-col items-center gap-1.5">
                                            <label class="relative inline-flex items-center cursor-pointer group justify-center w-full">
                                                <input type="checkbox" class="sr-only peer" :checked="z.status === 'Activo'" @change="toggleStatus(z.id, $event.target.checked)">
                                                <div class="relative w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#801c3d]"></div>
                                            </label>
                                            <span x-text="z.status" :class="z.status === 'Activo' ? 'text-green-600 bg-green-50/50' : 'text-gray-500 bg-gray-100'" class="text-[9px] font-black uppercase px-2 py-0.5 rounded-md tracking-tighter"></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button @click="editZone(z)" class="h-8 w-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:text-[#801c3d] hover:bg-rose-50 transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                            </button>
                                            <button @click="deleteZone(z.id, z.name)" class="h-8 w-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <template x-if="Object.keys(getGroupedZones()).length === 0">
            <div class="bg-white border border-dashed border-gray-200 rounded-3xl py-12 flex flex-col items-center justify-center text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-4 opacity-20">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <p class="font-bold text-gray-900">No se encontraron zonas de envío</p>
                <p class="text-sm">Agregue una nueva zona para comenzar</p>
            </div>
        </template>
    </div>

    <!-- Create/Edit Modal -->
    <template x-teleport="body">
        <div x-show="showModal"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/40 backdrop-blur-[2px]"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            <div class="bg-white rounded-[2rem] w-full max-w-lg shadow-2xl overflow-hidden border border-gray-100"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                <!-- Header -->
                <div class="px-8 pt-7 pb-4 flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight" x-text="isEditing ? 'Editar Zona de Envío' : 'Nueva Zona de Envío'"></h2>
                        <p class="text-sm text-gray-500 font-medium">Gestione la cobertura y costos de delivery</p>
                    </div>
                    <button @click="showModal = false" class="p-1 hover:bg-gray-50 rounded-lg transition-colors text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-8 py-4 space-y-5">
                    <div class="space-y-1" x-data="{ open: false }">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Sucursal</label>
                        <div class="relative">
                            <button @click="open = !open" type="button" class="w-full h-12 bg-gray-50/50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-semibold text-gray-700 flex items-center justify-between hover:border-gray-300 transition-all outline-none">
                                <span x-text="branches.find(b => b.id == formData.branch_id)?.name || 'Seleccionar sucursal'"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''">
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-2xl shadow-xl z-50 py-2 overflow-hidden" x-transition>
                                <template x-for="branch in branches" :key="branch.id">
                                    <button @click="formData.branch_id = branch.id; open = false" type="button" class="w-full text-left px-4 py-2.5 text-sm font-medium hover:bg-gray-50 transition-colors flex items-center justify-between" :class="formData.branch_id == branch.id ? 'text-[#801c3d] bg-rose-50/50' : 'text-gray-600'">
                                        <span x-text="branch.name"></span>
                                        <template x-if="formData.branch_id == branch.id">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </template>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Nombre de la Zona</label>
                        <input type="text" x-model="formData.name"
                            @input="formData.name = $event.target.value.toUpperCase()"
                            placeholder="EJ: MIRAFLORES, LIMA CENTRO..." class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>

                    <div class="space-y-1">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Descripción (Opcional)</label>
                        <input type="text" x-model="formData.description"
                            @input="formData.description = $event.target.value.toUpperCase()"
                            placeholder="REFERENCIA O DETALLES ADICIONALES" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>

                    <div class="space-y-1">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Costo de Envío</label>
                        <div class="relative">
                            <input type="number" step="0.01" x-model="formData.price" placeholder="0.00" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="py-6 bg-gray-50/50 flex justify-end gap-3">
                    <button @click="showModal = false" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        CANCELAR
                    </button>
                    <button @click="submitForm()" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                        </svg>
                        <span x-text="isEditing ? 'GUARDAR CAMBIOS' : 'CREAR ZONA   '"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
