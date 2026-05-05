<?php
$nuevoMovimientoData = [
    'branches' => $branches ?? [],
    'reasons' => $reasons ?? [],
    'userBranchId' => $userBranchId ?? null
];
?>
<div x-data="nuevoMovimiento(<?= htmlspecialchars(json_encode([
                                    'branches' => $branches ?? [],
                                    'reasons' => $reasons ?? [],
                                    'userBranchId' => $userBranchId ?? null
                                ])) ?>)" class="p-4 lg:p-8 space-y-8 bg-gray-50/30 min-h-screen">
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-2">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Nuevo Movimiento</h1>
                <p class="text-sm text-gray-500 font-medium">Registrar entrada o salida de inventario</p>
            </div>
            <div class="flex items-center gap-4">

                <a href="/Facturacion_Electronica/inventario/movimientos"
                    class="bg-[#A30D2D] text-white hover:bg-[#A30D2D]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    REGRESAR
                </a>
            </div>

        </div>

        <!-- Movement Type Selection -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Entrada -->
            <button @click="form.type = 'IN'"
                class="relative p-5 rounded-xl border-2 transition-all flex items-center gap-4 text-left"
                :class="form.type === 'IN' ? 'border-emerald-500 bg-emerald-50/50' : 'border-gray-200 bg-white hover:border-gray-300'">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                    :class="form.type === 'IN' ? 'bg-emerald-100 text-emerald-600' : 'bg-gray-100 text-gray-400'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 16 12 8" />
                        <polyline points="9 11 12 8 15 11" />
                    </svg>
                </div>
                <div>
                    <span class="block text-lg font-bold text-gray-900">Entrada</span>
                    <span class="block text-sm text-gray-500">Aumentar stock</span>
                </div>
                <!-- Selected Badge -->
                <div x-show="form.type === 'IN'" class="absolute top-4 right-4 px-2 py-0.5 bg-emerald-500 text-white text-[10px] font-bold uppercase tracking-widest rounded-full">Seleccionado</div>
            </button>

            <!-- Salida -->
            <button @click="form.type = 'OUT'"
                class="relative p-5 rounded-xl border-2 transition-all flex items-center gap-4 text-left"
                :class="form.type === 'OUT' ? 'border-red-500 bg-red-50/50' : 'border-gray-200 bg-white hover:border-red-100'">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                    :class="form.type === 'OUT' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-400'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 8 12 16" />
                        <polyline points="9 13 12 16 15 13" />
                    </svg>
                </div>
                <div>
                    <span class="block text-lg font-bold text-gray-900">Salida</span>
                    <span class="block text-sm text-gray-500">Reducir stock</span>
                </div>
                <!-- Selected Badge -->
                <div x-show="form.type === 'OUT'" class="absolute top-4 right-4 px-2 py-0.5 bg-red-500 text-white text-[10px] font-bold uppercase tracking-widest rounded-full">Seleccionado</div>
            </button>
        </div>

        <!-- Configuration Card -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-4  border-gray-50 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </div>
                <h3 class="text-lg text-2xl font-bold tracking-tight">Configuración</h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Selector de Sucursal -->
                <div class="space-y-1.5" @click.outside="openBranch = false">
                    <label class="block text-[13px] font-bold text-gray-700 ml-1">Sucursal <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <button type="button" @click="openBranch = !openBranch"
                            class="w-full flex items-center justify-between px-4 py-3.5 bg-white border border-gray-200 rounded-2xl text-sm font-semibold text-gray-900 focus:ring-4 focus:ring-slate-500/5 focus:border-slate-500 outline-none transition-all shadow-sm group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 flex items-center justify-center group-hover:bg-slate-100 group-hover:text-slate-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                        <polyline points="9 22 9 12 15 12 15 22" />
                                    </svg>
                                </div>
                                <span x-text="branches.find(b => b.id == form.branch_id)?.name || 'Seleccionar sucursal'"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform duration-300" :class="openBranch ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="openBranch" class="absolute z-[100] w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl py-1 transform origin-top max-h-64 overflow-y-auto" style="display: none;">
                            <template x-for="branch in branches" :key="branch.id">
                                <button type="button" @click="form.branch_id = branch.id; openBranch = false"
                                    class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold hover:bg-slate-50 transition-colors border-b border-gray-50 last:border-0"
                                    :class="form.branch_id == branch.id ? 'text-emerald-600' : 'text-gray-700'">
                                    <span x-text="branch.name"></span>
                                    <svg x-show="form.branch_id == branch.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Selector de Motivo -->
                <div class="space-y-1.5" @click.outside="openReason = false">
                    <label class="block text-[13px] font-bold text-gray-700 ml-1">Motivo <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <button type="button" @click="openReason = !openReason"
                            class="w-full flex items-center justify-between px-4 py-3.5 bg-white border border-gray-200 rounded-2xl text-sm font-semibold text-gray-900 focus:ring-4 focus:ring-slate-500/5 focus:border-slate-500 outline-none transition-all shadow-sm group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                        <path d="M15 2H9a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1Z" />
                                    </svg>
                                </div>
                                <span x-text="reasons.find(r => r.id == form.reason_id)?.name || 'Seleccionar motivo'"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform duration-300" :class="openReason ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="openReason" class="absolute z-[100] w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl py-1 transform origin-top max-h-64 overflow-y-auto" style="display: none;">
                            <template x-for="reason in filteredReasons" :key="reason.id">
                                <button type="button" @click="form.reason_id = reason.id; openReason = false"
                                    class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold hover:bg-slate-50 transition-colors border-b border-gray-50 last:border-0"
                                    :class="form.reason_id == reason.id ? 'text-emerald-600' : 'text-gray-700'">
                                    <span x-text="reason.name"></span>
                                    <svg x-show="form.reason_id == reason.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Section -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-4  border-gray-50 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21 21-4.3-4.3" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>
                </div>
                <h3 class="text-lg text-2xl font-bold tracking-tight">Producto</h3>
                <p class="text-[11px] text-gray-400 font-medium ml-auto">Escanea el código de barras o busca por SKU</p>
            </div>

            <div class="p-6">
                <div x-show="!form.selected_product" class="relative">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-1 flex items-center pointer-events-none">
                            <div class="ml-2 p-2.5 rounded-xl bg-pink-50/50 text-pink-500 border border-pink-100/50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                    <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                    <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                    <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                    <path d="M7 12h10" />
                                </svg>
                            </div>
                        </div>
                        <input type="text" x-model="productQuery" @input.debounce.300ms="onSearchInput" @keydown.enter.prevent="selectFirstResult" placeholder="Escanea código o busca por nombre..." class="w-full h-14 pl-16 pr-32 border border-gray-200 bg-white rounded-2xl text-[15px] font-bold text-gray-700 focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">

                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center gap-4 text-gray-400">
                            <button x-show="productQuery" @click="productQuery = '', results = [], showDropdown = false" class="hover:text-gray-600 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg></button>
                            <button type="button" @click="openScanner" class="hover:text-[#A30D2D] transition-colors relative group"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                    <circle cx="12" cy="13" r="4" />
                                </svg></button>
                        </div>
                    </div>

                    <div x-show="showDropdown && results.length > 0" @click.outside="showDropdown = false" class="absolute z-[1000] left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden divide-y divide-gray-50 ring-1 ring-black/10 shadow-[0_20px_50px_rgba(0,0,0,0.15)]">
                        <template x-for="item in results" :key="item.id">
                            <button type="button" @click="selectProduct(item)" class="w-full text-left p-4 hover:bg-gray-50/80 flex items-center gap-4 transition-all group">
                                <div class="w-16 h-16 bg-[#f0f4f8] rounded-2xl flex items-center justify-center shrink-0 ml-1">
                                    <template x-if="item.image"><img :src="item.image" class="w-10 h-10 object-contain"></template>
                                    <template x-if="!item.image"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#bdc7d5" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                            <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                            <line x1="12" y1="22.08" x2="12" y2="12" />
                                        </svg></template>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h5 class="text-[15px] font-bold text-gray-900 truncate tracking-tight uppercase" x-text="item.name"></h5>
                                    <div class="flex items-center gap-3 mt-1"><span class="bg-[#f0f4f7] text-gray-700 text-[11px] font-bold px-2 py-1 rounded-md tracking-wide" x-text="item.sku"></span><span class="text-[12px] font-medium text-gray-400 truncate uppercase" x-text="item.barcode || item.name"></span></div>
                                </div>
                                <div class="shrink-0 text-right pr-4">
                                    <div class="text-[14px] font-black text-emerald-600" x-text="item.stock"></div>
                                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">STOCK</div>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <div x-show="form.selected_product" x-cloak class="space-y-6">
                    <div class="p-5 bg-[#f8fafc]/50 border border-gray-100 rounded-2xl flex items-center justify-between group">
                        <div class="flex items-center gap-5">
                            <div class="w-16 h-16 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center shrink-0 overflow-hidden">
                                <template x-if="form.selected_product?.image"><img :src="form.selected_product?.image" class="w-full h-full object-cover"></template>
                                <template x-if="!form.selected_product?.image"><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                        <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                        <line x1="12" y1="22.08" x2="12" y2="12" />
                                    </svg></template>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-[17px] font-bold text-gray-900 uppercase" x-text="form.selected_product?.name"></h4>
                                <div class="flex items-center gap-2"><span class="bg-[#f1f5f9] text-gray-600 text-[11px] font-bold px-2 py-1 rounded-lg" x-text="form.selected_product?.sku"></span><template x-if="form.selected_product?.barcode"><span class="bg-[#f1f5f9] text-gray-600 text-[11px] font-bold px-2 py-1 rounded-lg" x-text="form.selected_product?.barcode"></span></template></div>
                                <div class="inline-flex items-center px-3 py-1 rounded-full border border-pink-200 bg-pink-50/50 text-pink-600 text-[11px] font-bold mt-1"><span x-text="'Principal: ' + (form.selected_product?.stock || 0) + ' uds'"></span></div>
                            </div>
                        </div>
                        <button type="button" @click="removeProduct" class="px-5 py-2.5 bg-[#A30D2D] text-white rounded-xl text-sm font-bold shadow-lg shadow-[#A30D2D]/20 hover:bg-[#7a0022] transition-all flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>Cambiar
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2"><label class="block text-sm font-bold text-gray-800 flex items-center gap-1.5">Cantidad <span class="text-rose-500">*</span></label><input type="number" x-model.number="form.quantity" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:ring-4 focus:ring-emerald-500/5 focus:border-emerald-500 outline-none transition-all shadow-sm"></div>
                        <div class="space-y-2"><label class="block text-sm font-bold text-gray-800">$ Costo Unitario (opcional)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 font-bold">S/</div><input type="number" step="0.01" x-model.number="form.unit_cost" class="w-full pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:ring-4 focus:ring-emerald-500/5 focus:border-emerald-500 outline-none transition-all shadow-sm">
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 p-6 bg-[#ebfef5] border border-[#d1fae5] rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="text-emerald-500 bg-white p-1.5 rounded-lg shadow-sm"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                                    <polyline points="17 6 23 6 23 12" />
                                </svg></div><span class="text-sm font-bold text-gray-900">Stock resultante en Principal:</span>
                        </div>
                        <div class="flex items-center gap-3"><span class="text-gray-400 font-medium text-sm" x-text="form.selected_product?.stock || 0"></span><span class="text-gray-300 font-bold">→</span>
                            <div class="flex items-center gap-2"><span class="text-2xl font-black text-emerald-600" x-text="calculateProjection()"></span><span class="text-[13px] font-bold" :class="form.type === 'IN' ? 'text-emerald-500' : 'text-rose-500'" x-text="'(' + (form.type === 'IN' ? '+' : '-') + (form.quantity || 0) + ')'"></span></div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 flex items-center gap-2 text-[11px] text-gray-400 font-medium px-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-500">
                        <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>Listo para escanear
                </div>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-4  border-gray-50 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M16 13H8" />
                        <path d="M16 17H8" />
                        <path d="M10 9H8" />
                    </svg></div>
                <div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Información Adicional</h3>
                    <p class="text-[11px] text-gray-500 font-medium">Descripción y notas del movimiento</p>
                </div>
            </div>
            <div class="p-6 space-y-6">
                <div class="space-y-2"><label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Descripción del Motivo</label><input type="text" x-model="form.reason_description" @input="form.reason_description = $event.target.value.toUpperCase()" placeholder="EJ: REPOSICIÓN DE STOCK" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"></div>
                <div class="space-y-2"><label class="block text-sm font-bold text-gray-800">Notas Adicionales (opcional)</label><textarea x-model="form.notes" rows="3" @input="form.notes = $event.target.value.toUpperCase()" placeholder="OBSERVACIONES..." class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium focus:ring-4 focus:ring-[#A30D2D]/5 focus:border-[#A30D2D] outline-none shadow-sm resize-none"></textarea></div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="/Facturacion_Electronica/inventario" class="bg-[#F59E0B] text-white rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>Cancelar</a>
            <button @click="submit" :disabled="submitting || !isValid()" class="bg-[#A30D2D] text-white rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg flex items-center gap-2 disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed">
                <span x-text="submitting ? 'Cargando...' : 'Registrar ' + (form.type === 'IN' ? 'Entrada' : 'Salida')"></span>
                <svg x-show="!submitting" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>
    <!-- Scanner Modal (Managed by Alpine and pure JS) -->
    <?php $this->renderPartial('inventory/_scanner_modal'); ?>
</div>
