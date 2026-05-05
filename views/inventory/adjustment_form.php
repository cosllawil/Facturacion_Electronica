<div class="p-8 space-y-6 max-w-7xl mx-auto" x-data="adjustmentForm()" x-init="init()">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Nuevo Ajuste</h1>
            <p class="text-sm text-gray-500 font-medium">Registrar conteo físico o corrección de inventario</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="/Facturacion_Electronica/inventario/ajustes"
                class="bg-[#A30D2D] text-white hover:bg-[#A30D2D]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
                REGRESAR
            </a>
        </div>
    </div>

    <div class="max-w-12xl space-y-6">
        <!-- Card 1: Configuration -->
        <div class="p-10 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 space-y-10">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shadow-sm border border-purple-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                        <path d="m9 14 2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Configuración del Ajuste</h3>
                    <p class="text-[11px] text-gray-500 font-medium mt-1">Selecciona la ubicación y el tipo de ajuste a realizar</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                <!-- Sucursal -->
                <div @click.away="branchOpen = false" class="relative group">
                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-3 pl-1">Sucursal <span class="text-rose-500">*</span></label>
                    <button @click="branchOpen = !branchOpen" type="button"
                        class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl flex items-center gap-3 transition-all hover:border-[#A30D2D]/20 text-left shadow-sm">
                        <div class="text-slate-400 group-focus-within:text-[#A30D2D]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <span class="text-[13px] font-bold text-slate-700 flex-1 truncate" x-text="branch_id ? (document.querySelector(`[data-branch-id='${branch_id}']`)?.innerText || 'Seleccionar...') : 'Seleccionar...'"></span>
                        <svg class="text-slate-300 transition-transform" :class="branchOpen ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div x-show="branchOpen" class="absolute top-full left-0 right-0 mt-3 bg-white border border-slate-100 rounded-2xl shadow-2xl z-50 p-2 space-y-0.5" style="display: none;">
                        <?php foreach ($branches as $branch): ?>
                            <button @click="branch_id = '<?php echo $branch['id']; ?>'; branchOpen = false; items = []"
                                data-branch-id="<?php echo $branch['id']; ?>"
                                class="w-full px-4 py-3 rounded-xl text-left text-[13px] font-bold flex items-center justify-between transition-all"
                                :class="branch_id == '<?php echo $branch['id']; ?>' ? 'bg-[#A30D2D]/5 text-[#A30D2D]' : 'text-slate-500 hover:bg-slate-50'">
                                <span><?php echo $branch['name']; ?></span>
                                <svg x-show="branch_id == '<?php echo $branch['id']; ?>'" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tipo de Ajuste -->
                <div @click.away="typeOpen = false" class="relative group">
                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-3 pl-1">Tipo de Ajuste <span class="text-rose-500">*</span></label>
                    <button @click="typeOpen = !typeOpen" type="button"
                        class="w-full px-5 py-3 bg-white border-2 border-slate-100 rounded-2xl flex items-center gap-4 transition-all hover:border-[#A30D2D]/20 text-left shadow-sm">
                        <div class="text-purple-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                        <div class="flex-1 flex flex-col justify-center min-w-0">
                            <span class="text-[14px] font-bold text-slate-900 leading-tight" x-text="type"></span>
                            <span class="text-[11px] font-medium text-slate-400 mt-0.5 truncate" x-text="type_description"></span>
                        </div>
                        <svg class="text-slate-300 transition-transform" :class="typeOpen ? 'rotate-180' : ''" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div x-show="typeOpen" class="absolute top-full left-0 right-0 mt-3 bg-white border border-slate-100 rounded-2xl shadow-2xl z-50 p-2 space-y-0.5" style="display: none;">
                        <template x-for="option in [
                            {label: 'Conteo Físico', desc: 'Verificación de inventario físico'},
                            {label: 'Merma', desc: 'Pérdida por daño o caducidad'},
                            {label: 'Robo/pérdida', desc: 'Faltante no justificado'},
                            {label: 'Corrección de sistema', desc: 'Error en registro previo'}
                        ]" :key="option.label">
                            <button @click="type = option.label; type_description = option.desc; typeOpen = false"
                                class="w-full px-4 py-3 rounded-xl text-left flex flex-col transition-all"
                                :class="type === option.label ? 'bg-[#A30D2D]/5 text-[#A30D2D]' : 'text-slate-500 hover:bg-slate-50'">
                                <span class="text-[13px] font-black" x-text="option.label"></span>
                                <span class="text-[10px] font-medium opacity-70" x-text="option.desc"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Motivo -->
                <div class="md:col-span-2">
                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-3 pl-1">Motivo <span class="text-rose-500">*</span></label>
                    <textarea x-model="reason" @input="reason = reason.toUpperCase()" rows="2" placeholder="EJ: INVENTARIO MENSUAL, DETECTAMOS FALTANTE, ETC."
                        class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl text-[14px] font-bold text-slate-700 focus:ring-0 focus:border-[#A30D2D]/20 transition-all resize-none outline-none placeholder:text-slate-300 placeholder:font-medium shadow-sm uppercase"></textarea>
                </div>
            </div>
        </div>

        <!-- Card 2: Products -->
        <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50l">
            <div class="p-10 space-y-8">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center shadow-sm border border-emerald-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                            <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                            <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                            <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                            <circle cx="12" cy="12" r="3" />
                            <path d="M7 12h10" />
                            <path d="M12 7v2" />
                            <path d="M12 15v2" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Productos a Ajustar</h3>
                        <p class="text-[11px] text-gray-500 font-medium mt-1">Escanea códigos de barras y registra la cantidad física encontrada</p>
                    </div>
                </div>

                <!-- Modern Search Bar -->
                <div class="w-full space-y-4">
                    <div class="relative">
                        <div class="relative group">
                            <!-- Orange Icon -->
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shadow-sm border border-orange-100 overflow-hidden">
                                <div class="relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                        <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                        <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                        <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                    </svg>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-[20px] h-[2px] bg-red-500 animate-pulse rotate-45 shadow-[0_0_8px_rgba(239,68,68,0.5)]"></div>
                                    </div>
                                </div>
                            </div>

                            <input type="text" x-model="productSearch" @input.debounce.300ms="searchProducts" placeholder="Escanea código o busca por nombre..."
                                class="w-full pl-16 pr-32 py-5 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-[#A30D2D]/5 focus:border-[#A30D2D]/20 transition-all outline-none placeholder:text-slate-300 placeholder:font-medium shadow-sm">

                            <div class="absolute right-5 top-1/2 -translate-y-1/2 flex items-center gap-4 text-slate-400">
                                <button x-show="productSearch.length > 0" @click="productSearch = ''; searchResults = []" type="button" class="p-1 hover:text-slate-600 transition-colors outline-none mr-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </button>
                                <svg class="cursor-pointer hover:text-slate-600 transition-colors border-l pl-4 border-slate-100" xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                    <circle cx="12" cy="13" r="4" />
                                </svg>
                                <svg class="cursor-pointer hover:text-slate-600 transition-colors" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 10v3" />
                                    <path d="M6 6v11" />
                                    <path d="M10 3v18" />
                                    <path d="M14 8v7" />
                                    <path d="M18 5v13" />
                                    <path d="M22 10v3" />
                                </svg>
                            </div>

                            <!-- Search Results -->
                            <div x-show="searchResults.length > 0" @click.away="searchResults = []"
                                class="absolute z-[1000] left-0 right-0 top-full mt-2 bg-white border border-gray-100 rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.15)] overflow-hidden ring-1 ring-black/5 animate-in fade-in slide-in-from-top-4 duration-200">
                                <div class="max-h-96 overflow-y-auto divide-y divide-gray-50">
                                    <template x-for="product in searchResults" :key="product.id">
                                        <button @click="addProduct(product)" class="w-full px-6 py-4 text-left hover:bg-slate-50/80 flex items-center justify-between group transition-all">
                                            <div class="flex items-center gap-6">
                                                <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center overflow-hidden flex-shrink-0 group-hover:scale-105 transition-transform">
                                                    <template x-if="product.image">
                                                        <img :src="'/Facturacion_Electronica/' + product.image" class="w-full h-full object-cover">
                                                    </template>
                                                    <template x-if="!product.image">
                                                        <svg class="text-slate-200" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="m7.5 4.27 9 5.15" />
                                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                                            <path d="M12 22V12" />
                                                        </svg>
                                                    </template>
                                                </div>
                                                <div class="space-y-1.5">
                                                    <div class="text-sm font-bold text-gray-900  uppercase tracking-tight group-hover:text-[#A30D2D] transition-colors" x-text="product.name"></div>
                                                    <div class="flex items-center gap-2">
                                                        <div class="bg-blue-50/50 text-[#4b5563] text-[10px] font-black px-2.5 py-1 rounded-md border border-blue-100/50" x-text="'SKU-' + product.sku"></div>
                                                        <div class="text-sm font-bold text-gray-900" x-text="product.barcode"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex flex-col items-end gap-0.5">
                                                <div class="text-sm font-bold text-gray-900 tabular-nums transition-transform group-hover:scale-110" :class="product.stock > 0 ? 'text-emerald-500' : 'text-rose-500'" x-text="product.stock || 0"></div>
                                                <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Stock</div>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Scanner Status -->
                        <div class="flex items-center gap-4 px-2 mt-4">
                            <div class="flex items-center gap-2 px-3 py-1.5 bg-emerald-50 rounded-full border border-emerald-100 text-emerald-600">
                                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                <span class="text-[11px] font-black uppercase">Listo para escanear</span>
                            </div>
                            <span class="text-[11px] text-gray-500 font-medium">Escanea un código, escribe SKU o busca por nombre</span>
                        </div>
                    </div>
                </div>

                <!-- Product Table -->
                <div class="overflow-x-auto px-1 mt-8">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-900 text-[11px] font-black uppercase tracking-widest text-white">
                            <tr>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Producto</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Sistema</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Físico</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Diferencia</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(item, index) in items" :key="item.product_id">
                                <tr class="bg-white hover:bg-slate-50/50 transition-colors h-20 border-b border-slate-100 group">
                                    <td class="px-8 flex items-center gap-4 h-20">
                                        <div class="w-11 h-11 rounded-xl bg-[#A30D2D]/5 border border-[#A30D2D]/10 flex items-center justify-center text-[#A30D2D] shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                <path d="m3.3 7 8.7 5 8.7-5" />
                                                <path d="M12 22V12" />
                                            </svg>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-gray-900 tracking-tight" x-text="item.name"></span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter" x-text="'SKU: ' + item.sku"></span>
                                        </div>
                                    </td>
                                    <td class="px-8 text-center text-sm font-bold text-slate-500 tabular-nums" x-text="item.stock_system"></td>
                                    <td class="px-8 text-center">
                                        <div class="flex items-center justify-center">
                                            <input type="number" x-model.number="item.stock_physical" @input="calculateDifference(item)"
                                                class="w-24 px-4 py-2 bg-slate-50 border-2 border-slate-100 rounded-xl text-center text-sm font-black text-[#A30D2D] focus:ring-4 focus:ring-[#A30D2D]/5 focus:border-[#A30D2D]/20 transition-all outline-none tabular-nums">
                                        </div>
                                    </td>
                                    <td class="px-8 text-center text-sm font-black tabular-nums" :class="item.difference > 0 ? 'text-emerald-500' : (item.difference < 0 ? 'text-rose-500' : 'text-slate-400')" x-text="(item.difference > 0 ? '+' : '') + item.difference"></td>
                                    <td class="px-8">
                                        <div class="flex items-center justify-center">
                                            <button @click="removeItem(index)" class="w-11 h-11 flex items-center justify-center text-rose-600 bg-rose-50 rounded-xl hover:bg-rose-100 transition-all shadow-sm shadow-rose-900/5">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template x-if="items.length === 0">
                                <tr>
                                    <td colspan="5" class="px-8 py-40 text-center">
                                        <div class="flex flex-col items-center gap-6 max-w-sm mx-auto">
                                            <div class="w-24 h-24 rounded-[2rem] bg-slate-50 flex items-center justify-center text-slate-200 border border-slate-100 rotate-12 group-hover:rotate-0 transition-all duration-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                                    <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                                    <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                                    <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                                    <path d="M8 7v10" />
                                                    <path d="M12 7v10" />
                                                    <path d="M16 7v10" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-bold text-gray-900">No hay productos agregados</h4>
                                                <p class="text-[13px] text-slate-400 font-medium mt-2">Escanea un código de barras o busca por SKU para agregar productos</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Card 3: Notes -->
        <div class="p-10  bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 space-y-10">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-2xl bg-[#FFF6E9] text-[#F39C12] flex items-center justify-center shadow-sm border border-[#FAD7A0]/30">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                        <line x1="10" y1="9" x2="8" y2="9" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Notas Adicionales</h3>
                    <p class="text-[11px] text-gray-500 font-medium mt-1">Observaciones o comentarios sobre el ajuste</p>
                </div>
            </div>
            <div class="relative group">
                <textarea x-model="notes" @input="notes = notes.toUpperCase()" rows="3" placeholder="OBSERVACIONES ADICIONALES SOBRE EL AJUSTE..." class="w-full px-8 py-6 bg-white border-2 border-slate-100 rounded-[1.5rem] text-[14px] font-bold text-slate-700 focus:ring-4 focus:ring-orange-500/5 focus:border-orange-500/20 transition-all resize-none outline-none placeholder:text-slate-300 placeholder:font-medium shadow-sm uppercase"></textarea>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end items-center gap-4 mt-12">
            <a href="/Facturacion_Electronica/inventario/ajustes" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
                Cancelar
            </a>
            <button @click="saveAdjustment()" :disabled="items.length === 0 || loading" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:opacity-50">
                <template x-if="!loading">
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        Aplicar Ajuste
                    </div>
                </template>
                <template x-if="loading">
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                        Procesando...
                    </div>
                </template>
            </button>
        </div>
    </div>
</div>
