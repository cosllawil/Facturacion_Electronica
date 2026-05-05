<?php

/**
 * View: Gestión de Terminales (Caja/Admin)
 * Estética: Premium Bento
 */
?>
<div class="p-8 space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Gestión de Cajas</h1>
            <p class="text-sm text-gray-500 font-medium">Configuración de cajas para la sucursal: <span class="text-slate-900 font-bold"><?= $branch_name ?></span></p>
        </div>

        <button onclick="openModalCreate()" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            AGREGAR CAJA
        </button>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-[40px] border border-slate-100 p-8 shadow-sm shadow-xl shadow-slate-200/50">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-[10px] font-black text-white uppercase tracking-[0.2em]">
                    <tr class="bg-slate-900">
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Caja</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Sucursal</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Estado</th>
                        <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if (empty($cajas)): ?>
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <p class="text-slate-400 font-medium">No hay cajas configuradas para esta sucursal.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($cajas as $c): ?>
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="py-6 px-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-100 group-hover:bg-blue-50 group-hover:text-blue-500 group-hover:border-blue-100 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="20" height="14" x="2" y="5" rx="2" />
                                            <line x1="2" y1="10" x2="22" y2="10" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-bold text-slate-900"><?= $c['nombre'] ?></span>
                                </div>
                            </td>
                            <td class="py-6 px-4">
                                <span class="text-[11px] font-medium text-slate-500"><?= $branch_name ?></span>
                            </td>
                            <td class="py-6 px-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest <?= $c['estado'] == 'Activo' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100' ?>">
                                    <?= $c['estado'] ?>
                                </span>
                            </td>
                            <td class="py-6 px-4 text-right">
                                <div class="flex justify-end gap-2 transition-opacity">
                                    <button onclick='openModalEdit(<?= json_encode($c) ?>)' class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Editar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 3a2.85 2.85 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                            <path d="m15 5 4 4" />
                                        </svg>
                                    </button>
                                    <button onclick="deleteCaja(<?= $c['id'] ?>)" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Desactivar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            <line x1="9" y1="11" x2="15" y2="17" />
                                            <line x1="15" y1="11" x2="9" y2="17" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Create/Edit -->
<div id="modal-caja" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[999999] flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[40px] shadow-2xl p-10 relative">
        <button onclick="closeModal('modal-caja')" class="absolute right-8 top-8 text-slate-300 hover:text-slate-900 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </button>
        <h2 id="modal-title" class="mb-2 text-2xl font-bold tracking-tight">Crear Caja</h2>
        <p class="text-sm text-gray-500 font-medium mb-8">Asigna un nombre a la nueva caja en esta sucursal.</p>

        <form id="form-caja" class="space-y-6">
            <input type="hidden" name="id" id="caja-id">
            <div class="space-y-2">
                <label class="text-[12px] font-bold text-gray-700 uppercase pl-1">Nombre de la caja</label>
                <input type="text" name="nombre" id="caja-nombre" class="w-full h-14 border border-gray-200 bg-white rounded-2xl px-6 font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300" placeholder="Ej: Caja Principal, Ventanilla 02...">
            </div>

            <div id="status-container" class="space-y-2 hidden" x-data="{ 
                open: false, 
                value: 'Activo',
                options: [
                    { id: 'Activo', label: 'Activo / Operativo', icon: '🟢' },
                    { id: 'Inactivo', label: 'Inactivo / Cerrado', icon: '🔴' }
                ],
                init() {
                    const input = document.getElementById('caja-estado');
                    if(input) {
                        this.value = input.value || 'Activo';
                        input.addEventListener('change', () => { this.value = input.value; });
                    }
                }
            }">
                <label class="text-[12px] font-bold text-gray-700 uppercase pl-1">Estado Operativo</label>
                <input type="hidden" name="estado" id="caja-estado" x-model="value">

                <div class="relative">
                    <button type="button" @click="open = !open"
                        class="w-full h-14 border border-gray-200 bg-white rounded-2xl px-6 font-bold text-slate-900 flex items-center justify-between hover:bg-slate-50 transition-all outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20">
                        <div class="flex items-center gap-3">
                            <span x-text="options.find(o => o.id === value)?.icon"></span>
                            <span x-text="options.find(o => o.id === value)?.label"></span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        class="absolute z-50 w-full mt-2 bg-white rounded-3xl shadow-2xl border border-slate-100 p-2 overflow-hidden">
                        <template x-for="option in options" :key="option.id">
                            <button type="button" @click="value = option.id; open = false"
                                class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-bold transition-all"
                                :class="value === option.id ? 'bg-slate-50 text-slate-900' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700'">
                                <div class="flex items-center gap-3">
                                    <span x-text="option.icon"></span>
                                    <span x-text="option.label"></span>
                                </div>
                                <template x-if="value === option.id">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-blue-500">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full h-14 bg-[#A30D2D] text-white rounded-2xl font-bold hover:bg-[#801c3d] transition-all shadow-xl shadow-red-900/20 active:scale-95 mt-4 uppercase tracking-widest text-xs flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                    <polyline points="17 21 17 13 7 13 7 21" />
                    <polyline points="7 3 7 8 15 8" />
                </svg>
                GUARDAR CAMBIOS
            </button>
        </form>
    </div>
</div>

<script src="/Facturacion_Electronica/public/assets/js/caja_admin.js?v=<?= time() ?>"></script>