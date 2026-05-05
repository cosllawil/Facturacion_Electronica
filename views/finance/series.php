<?php
// Data passed from FinanceController: $series, $branches
$voucherTypes = ['BOLETA', 'FACTURA', 'NOTA DE VENTA', 'NOTA DE CRÉDITO', 'NOTA DE DÉBITO'];
?>

<script>
    window.seriesData = <?php echo json_encode($series); ?>;
    window.branchesData = <?php echo json_encode($branches); ?>;
</script>

<div x-data="seriesManager" class="p-8 space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Series de Comprobantes</h1>
            <p class="text-sm text-gray-500 font-medium">Configura las series para cada tipo de comprobante</p>
        </div>

        <button @click="openNewModal()" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Nueva Serie
        </button>
    </div>

    <!-- Datatable Card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden shadow-xl shadow-slate-200/50">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-black text-white">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-tl-2xl">Tipo</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Serie</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Último Número</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Sucursal</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Estado</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right rounded-tr-2xl">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="item in series" :key="item.id">
                        <tr class="group hover:bg-gray-50/50 transition-all duration-300">
                            <td class="px-6 py-5">
                                <span :class="{
                                    'bg-blue-50 text-blue-500': item.voucher_type === 'BOLETA',
                                    'bg-emerald-50 text-emerald-500': item.voucher_type === 'FACTURA',
                                    'bg-amber-50 text-amber-500': item.voucher_type === 'NOTA DE VENTA',
                                    'bg-gray-50 text-gray-500': item.voucher_type !== 'BOLETA' && item.voucher_type !== 'FACTURA' && item.voucher_type !== 'NOTA DE VENTA'
                                }" class="px-3 py-1 rounded-full text-[11px] font-bold" x-text="item.voucher_type.charAt(0) + item.voucher_type.toLowerCase().slice(1)"></span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-[11px] font-black text-gray-900 tracking-tight" x-text="item.series"></span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-[11px] text-gray-600 font-mono tracking-widest" x-text="String(item.current_number).padStart(8, '0')"></span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-[11px] text-gray-600" x-text="item.branch_name || 'Principal'"></span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border"
                                    :class="item.status === 'Activo' ? 'bg-emerald-50/30 text-emerald-600 border-emerald-100/50' : 'bg-gray-50 text-gray-400 border-gray-100'">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="item.status === 'Activo' ? 'bg-emerald-500' : 'bg-gray-400'"></span>
                                    <span x-text="item.status"></span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="toggleStatus(item.id, item.status)" class="p-1.5 rounded-lg transition-all"
                                        :class="item.status === 'Activo' ? 'text-emerald-500 hover:bg-emerald-50' : 'text-gray-300 hover:bg-gray-50'">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                    <button @click="openEditModal(item)" class="p-1.5 text-gray-400 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                        </svg>
                                    </button>
                                    <button @click="openDeleteModal(item)" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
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

    <!-- Modal: Nueva Serie -->
    <div x-show="showNewModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">
        <div x-show="showNewModal" @click="showNewModal = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>
        <div x-show="showNewModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-10" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative w-full max-w-md bg-white rounded-[2rem] shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="px-8 pt-8 pb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold tracking-tight">Nueva Serie</h3>
                    <p class="text-sm text-gray-500 font-medium">Configura una nueva serie de comprobantes</p>
                </div>
                <button @click="showNewModal = false" class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="saveSeries" class="px-8 pb-8 space-y-4">
                <!-- Tipo -->
                <div class="space-y-1.5" x-data="{ open: false }">
                    <label class="text-[12px] font-bold text-gray-700 uppercase">Tipo de Comprobante</label>
                    <div class="relative">
                        <button type="button" @click="open = !open"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 border-gray-200  text-sm font-medium flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-red-500/10 focus:border-red-500 transition-all">
                            <span x-text="formData.voucher_type || 'Seleccione tipo...'" :class="!formData.voucher_type && 'text-gray-400'"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform" :class="open && 'rotate-180'">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute z-[1000] w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl p-1.5 space-y-0.5">
                            <template x-for="type in <?php echo htmlspecialchars(json_encode($voucherTypes)); ?>">
                                <button type="button" @click="formData.voucher_type = type; open = false"
                                    class="w-full px-3 py-2.5 text-left text-sm rounded-xl transition-all flex items-center justify-between"
                                    :class="formData.voucher_type === type ? 'bg-gray-50 text-gray-900 font-bold' : 'text-gray-600 hover:bg-gray-50/50'">
                                    <span x-text="type"></span>
                                    <svg x-show="formData.voucher_type === type" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Serie -->
                <div class="space-y-1">
                    <label class="text-[12px] font-bold text-gray-700 uppercase">Serie</label>
                    <input type="text" x-model="formData.series" maxlength="4" placeholder="Ej: B001, F001" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    <p class="text-[10px] text-gray-400 font-medium">4 caracteres alfanuméricos</p>
                </div>

                <!-- Sucursal -->
                <div class="space-y-1.5" x-data="{ open: false }">
                    <label class="text-[12px] font-bold text-gray-700 uppercase">Sucursal (opcional)</label>
                    <div class="relative">
                        <button type="button" @click="open = !open"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 border-gray-200  text-sm font-medium flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-red-500/10 focus:border-red-500 transition-all">
                            <span x-text="branches.find(b => b.id == formData.branch_id)?.name || 'Todas las sucursales'" :class="!formData.branch_id && 'text-gray-400'"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform" :class="open && 'rotate-180'">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute z-[1000] w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl p-1.5 space-y-0.5 max-h-60 overflow-y-auto">
                            <button type="button" @click="formData.branch_id = ''; open = false"
                                class="w-full px-3 py-2.5 text-left text-sm rounded-xl transition-all flex items-center justify-between"
                                :class="!formData.branch_id ? 'bg-gray-50 text-gray-900 font-bold' : 'text-gray-600 hover:bg-gray-50/50'">
                                <span>Todas las sucursales</span>
                                <svg x-show="!formData.branch_id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </button>
                            <template x-for="branch in branches" :key="branch.id">
                                <button type="button" @click="formData.branch_id = branch.id; open = false"
                                    class="w-full px-3 py-2.5 text-left text-sm rounded-xl transition-all flex items-center justify-between"
                                    :class="formData.branch_id == branch.id ? 'bg-gray-50 text-gray-900 font-bold' : 'text-gray-600 hover:bg-gray-50/50'">
                                    <span x-text="branch.name"></span>
                                    <svg x-show="formData.branch_id == branch.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Último Número -->
                <div class="space-y-1">
                    <label class="text-[12px] font-bold text-gray-700 uppercase">Último Número Emitido</label>
                    <input type="number" x-model="formData.current_number" min="0" placeholder="0" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-red-500/10 focus:border-red-500 transition-all">
                    <p class="text-[10px] text-gray-400 font-medium tracking-wide">El siguiente comprobante será <span x-text="String(parseInt(formData.current_number || 0) + 1).padStart(8, '0')"></span></p>
                </div>

                <!-- Switches -->
                <div class="space-y-4 pt-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[12px] font-bold text-gray-700 uppercase">Serie Activa</p>
                            <p class="text-[10px] text-gray-400 font-medium mt-1">Solo las series activas pueden emitir comprobantes</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.status" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#A30D2D]"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[12px] font-bold text-gray-700 uppercase">Serie Por Defecto</p>
                            <p class="text-[10px] text-gray-400 font-medium mt-1">Se usará automáticamente al emitir comprobantes</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.is_default" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#A30D2D]"></div>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-3 pt-4 justify-end">
                    <button type="button" @click="showNewModal = false" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/10 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                        Cancelar
                    </button>
                    <button type="submit" :disabled="loading" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <span x-show="!loading" class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Crear Serie
                        </span>
                        <div x-show="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Editar Serie -->
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">
        <div x-show="showEditModal" @click="showEditModal = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>
        <div x-show="showEditModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-10" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative w-full max-w-md bg-white rounded-[2rem] shadow-2xl overflow-hidden">

            <div class="px-8 pt-8 pb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold tracking-tight">Editar Serie</h3>
                    <p class="text-sm text-gray-500 font-medium">Modifica los parámetros de la serie seleccionada</p>
                </div>
                <button @click="showEditModal = false" class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="updateSeries" class="px-8 pb-8 space-y-4">
                <!-- Información Bloqueada -->
                <div class="grid grid-cols-3 gap-2 p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Documento</p>
                        <p class="text-[11px] font-bold text-gray-900 truncate" x-text="formData.voucher_type"></p>
                    </div>
                    <div class="text-center px-1 border-x border-gray-200/50">
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Sucursal</p>
                        <p class="text-[11px] font-bold text-gray-600 truncate" x-text="formData.branch_name"></p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Serie</p>
                        <p class="text-[11px] font-bold text-[#A30D2D]" x-text="formData.series"></p>
                    </div>
                </div>

                <!-- Correlativo -->
                <div class="space-y-1">
                    <label class="text-[12px] font-bold text-gray-700 uppercase">Último Número Emitido</label>
                    <input type="number" x-model="formData.current_number" min="0" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm font-bold text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/10 focus:border-red-500 transition-all font-mono">
                </div>

                <!-- Switches -->
                <div class="space-y-4 pt-2">
                    <div class="flex items-center justify-between">
                        <p class="text-[12px] font-bold text-gray-700 uppercase">Serie Activa</p>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.status" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#A30D2D]"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between">
                        <p class="text-[12px] font-bold text-gray-700 uppercase">Serie Por Defecto</p>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="formData.is_default" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#A30D2D]"></div>
                        </label>
                    </div>
                </div>

                <div class="flex gap-3 pt-4 justify-end">
                    <button type="button" @click="showEditModal = false" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                        Cancelar
                    </button>
                    <button type="submit" :disabled="loading" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <span x-show="!loading" class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Guardar Cambios
                        </span>
                        <div x-show="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Eliminar Serie -->
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">
        <div x-show="showDeleteModal" @click="showDeleteModal = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>
        <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-10" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative w-full max-w-lg bg-white rounded-[2rem] shadow-2xl overflow-hidden p-8">

            <!-- Close icon -->
            <button @click="showDeleteModal = false" class="absolute top-6 right-6 p-2 text-gray-400 hover:text-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>

            <!-- Header with icon -->
            <div class="flex items-center gap-3 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                    <line x1="12" y1="9" x2="12" y2="13" />
                    <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
                <h3 class="text-2xl font-bold text-[#ef4444] tracking-tight">Eliminar Serie</h3>
            </div>

            <p class="text-sm text-gray-500 font-medium mb-6">
                ¿Estás seguro de eliminar esta serie? Esta acción no se puede deshacer.
            </p>

            <!-- Data box -->
            <div class="grid grid-cols-2 gap-8 p-6 bg-gray-50/80 rounded-2xl border border-gray-100 mb-8">
                <div>
                    <p class="text-[13px] text-gray-400 font-medium mb-1">Tipo</p>
                    <p class="text-base font-bold text-gray-900" x-text="formData.voucher_type"></p>
                </div>
                <div>
                    <p class="text-[13px] text-gray-400 font-medium mb-1">Serie</p>
                    <p class="text-base font-bold text-gray-900 tracking-tight" x-text="formData.series"></p>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 justify-end items-center">
                <button @click="showDeleteModal = false" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                    CANCELAR
                </button>
                <button @click="deleteSeries" :disabled="loading" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                    <span x-show="!loading" class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18" />
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                        </svg>
                        ELIMINAR SERIE
                    </span>
                    <div x-show="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                </button>
            </div>
        </div>
    </div>
</div>


<script src="/Facturacion_Electronica/public/assets/js/premium-alerts.js"></script>