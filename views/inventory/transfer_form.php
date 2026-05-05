<?php
$config = [
    'branches' => $branches ?? [],
    'userBranchId' => $userBranchId ?? null,
    'userRole' => $userRole ?? 'Vendedor'
];
?>
<div x-data="inventoryTransferFormComponent(JSON.parse($el.dataset.config))"
    data-config='<?= htmlspecialchars(json_encode($config), ENT_QUOTES, 'UTF-8') ?>'
    class="space-y-8 animate-fade-in p-8">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Nuevo Traspaso de Inventario</h1>
            <p class="text-sm text-gray-500 font-medium">Gestión de movimiento entre almacenes</p>
        </div>
        <button @click="submitTransfer" :disabled="isSubmitting"
            class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
            <template x-if="!isSubmitting">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                    <polyline points="17 21 17 13 7 13 7 21" />
                    <polyline points="7 3 7 8 15 8" />
                </svg>
            </template>
            <template x-if="isSubmitting">
                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </template>
            <span x-text="isSubmitting ? 'GUARDANDO...' : 'GUARDAR TRASPASO'"></span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Columna Izquierda: Detalles del Traspaso -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Selección de Sucursales -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-visible flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-8">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Información de Ruta</h3>
                        <p class="text-sm text-gray-500 font-medium">Movimiento entre almacenes</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <!-- Labels (Desktop only) -->
                    <div class="hidden md:grid grid-cols-2 gap-8 px-1">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Sucursal de Origen *</label>
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Sucursal de Destino *</label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative items-center">
                        <!-- Sucursal de Origen -->
                        <div class="space-y-3 md:space-y-0">
                            <label class="md:hidden text-[13px] font-bold text-slate-700 pl-1">Sucursal de Origen *</label>
                            <div class="relative group" @click.away="openFromBranch = false">
                                <button type="button" @click="userRole === 'Super Admin' && (openFromBranch = !openFromBranch)"
                                    :class="userRole !== 'Super Admin' && 'opacity-60 cursor-default'"
                                    class="w-full bg-white border border-gray-200 rounded-2xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all flex items-center justify-between shadow-sm cursor-pointer">
                                    <span x-text="branches.find(b => b.id == from_branch_id)?.name || 'Seleccionar origen'" :class="!from_branch_id && 'text-slate-400'"></span>
                                    <template x-if="userRole === 'Super Admin'">
                                        <div class="text-slate-300 transition-transform duration-200" :class="openFromBranch ? 'rotate-180' : ''">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m6 9 6 6 6-6" />
                                            </svg>
                                        </div>
                                    </template>
                                </button>

                                <div x-show="openFromBranch && userRole === 'Super Admin'"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl py-2 z-[100] max-h-64 overflow-y-auto ring-1 ring-black/5">
                                    <template x-for="b in branches.filter(b => b.id == from_branch_id)" :key="b.id">
                                        <div @click="from_branch_id = b.id; openFromBranch = false"
                                            class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors group"
                                            :class="from_branch_id == b.id ? 'bg-slate-50 text-[#A30D2D]' : 'text-slate-600 hover:bg-slate-50'">
                                            <div class="flex flex-col">
                                                <span x-text="b.name"></span>
                                                <span class="text-[10px] font-black uppercase text-slate-400 group-hover:text-slate-500" x-text="b.type"></span>
                                            </div>
                                            <template x-if="from_branch_id == b.id">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Arrow icon Perfectly Centered -->
                        <div class="hidden md:flex absolute left-1/2 -translate-x-1/2 w-10 h-10 bg-slate-900 border-4 border-white rounded-full items-center justify-center text-white shadow-2xl z-10 transition-transform hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </div>

                        <!-- Sucursal de Destino -->
                        <div class="space-y-3 md:space-y-0">
                            <label class="md:hidden text-[13px] font-bold text-slate-700 pl-1">Sucursal de Destino *</label>
                            <div class="relative group" @click.away="openToBranch = false">
                                <button type="button" @click="openToBranch = !openToBranch"
                                    class="w-full bg-white border border-gray-200 rounded-2xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all flex items-center justify-between shadow-sm cursor-pointer">
                                    <span x-text="branches.find(b => b.id == to_branch_id)?.name || 'Seleccionar destino'" :class="!to_branch_id && 'text-slate-400'"></span>
                                    <div class="text-slate-300 transition-transform duration-200" :class="openToBranch ? 'rotate-180' : ''">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </div>
                                </button>

                                <div x-show="openToBranch"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl py-2 z-[100] max-h-64 overflow-y-auto ring-1 ring-black/5">
                                    <template x-for="b in branches.filter(b => b.id != from_branch_id)" :key="b.id">
                                        <div @click="to_branch_id = b.id; openToBranch = false"
                                            class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors group"
                                            :class="to_branch_id == b.id ? 'bg-slate-50 text-[#A30D2D]' : 'text-slate-600 hover:bg-slate-50'">
                                            <div class="flex flex-col">
                                                <span x-text="b.name"></span>
                                                <span class="text-[10px] font-black uppercase text-slate-400 group-hover:text-slate-500" x-text="b.type"></span>
                                            </div>
                                            <template x-if="to_branch_id == b.id">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Productos -->
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50  p-8 space-y-8 overflow-hidden">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center shrink-0 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m7.5 4.27 9 5.15" />
                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg text-2xl font-bold tracking-tight">Productos a Transferir</h3>
                            <p class="text-sm text-gray-500 font-medium">Artículos seleccionados para el movimiento</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-red-50 text-red-600 rounded-lg text-[10px] font-black uppercase tracking-widest" x-text="products.length + ' ítems'"></span>
                </div>

                <div x-show="products.length === 0" class="text-center py-16 bg-slate-50/50 rounded-3xl border-2 border-dashed border-slate-200">
                    <div class="w-16 h-16 bg-white text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" x2="12" y1="3" y2="15" />
                        </svg>
                    </div>
                    <p class="text-[13px] font-bold text-slate-600 mb-1">NINGÚN PRODUCTO AGREGADO</p>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-tighter">Usa el buscador lateral para añadir artículos</p>
                </div>

                <table x-show="products.length > 0" class="w-full text-left table-auto">
                    <thead>
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-[0.2em] rounded-l-2xl">Producto</th>
                            <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-[0.2em] text-center w-32">Cantidad</th>
                            <th class="px-6 py-5 text-[11px] font-black text-white uppercase tracking-[0.2em] text-right rounded-r-2xl w-24">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(product, index) in products" :key="product.id">
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-4 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 font-bold text-[10px]" x-text="(product.name || '').substring(0,2).toUpperCase()"></div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-700 leading-tight" x-text="product.name"></p>
                                            <p class="text-[10px] font-black text-slate-400 uppercase mt-0.5 tracking-wider" x-text="'SKU: ' + product.sku"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-5 text-center">
                                    <div class="flex items-center justify-center">
                                        <input type="number" x-model.number="product.qty" min="1"
                                            class="w-20 text-center px-3 py-2.5 bg-slate-50 border-2 border-slate-100 rounded-xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-[#A30D2D]/5 focus:border-[#A30D2D]/20 focus:bg-white outline-none transition-all shadow-sm">
                                    </div>
                                </td>
                                <td class="px-4 py-5 text-right">
                                    <button @click="removeProduct(index)"
                                        class="p-2.5 text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 rounded-xl transition-all shadow-sm" title="Eliminar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18 6 6 18" />
                                            <path d="m6 6 12 12" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Columna Derecha: Buscador de Productos -->
        <div class="space-y-6 lg:sticky lg:top-8">
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-8">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Buscar Producto</h3>
                        <p class="text-sm text-gray-500 font-medium">Añadir ítems al traspaso</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="relative group">
                        <input type="text" x-model="searchQuery" placeholder="Escribe el nombre o SKU..."
                            class="w-full h-14 pl-12 border border-gray-200 bg-white rounded-2xl text-sm font-bold text-slate-700 focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2">
                            <svg class="text-gray-300 group-focus-within:text-[#801c3d]/40 transition-colors" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                    </div>

                    <!-- Resultados de búsqueda rápidos -->
                    <div x-show="searchQuery.length > 0" class="mt-6 border border-slate-100 rounded-2xl overflow-hidden bg-white shadow-2xl max-h-[450px] overflow-y-auto animate-in slide-in-from-top-2 duration-200">
                        <div x-show="searchResults.length === 0 && searchQuery.length >= 2" class="p-6 text-center">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">No se encontraron productos</p>
                        </div>
                        <div x-show="searchQuery.length > 0 && searchQuery.length < 2" class="p-6 text-center">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest leading-relaxed">Escribe al menos 2 caracteres para buscar...</p>
                        </div>
                        <template x-for="product in searchResults" :key="product.id">
                            <div class="p-4 hover:bg-slate-50 cursor-pointer border-b border-slate-50 last:border-0 transition-colors flex items-center justify-between group" @click="addProduct(product)">
                                <div class="flex flex-col gap-0.5">
                                    <p class="text-[13px] font-bold text-slate-700 group-hover:text-[#A30D2D] transition-colors" x-text="product.name"></p>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider" x-text="'SKU: ' + product.sku"></p>
                                </div>
                                <div class="h-8 w-8 rounded-lg bg-slate-100 group-hover:bg-[#A30D2D] text-slate-400 group-hover:text-white flex items-center justify-center transition-all shadow-sm group-hover:shadow-red-900/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
