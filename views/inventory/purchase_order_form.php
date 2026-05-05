<div x-data="purchaseOrderForm(<?= htmlspecialchars(json_encode([
                                    'order' => $order ?? null,
                                    'suppliers' => $suppliers ?? [],
                                    'branches' => $branches ?? []
                                ]), ENT_QUOTES, 'UTF-8') ?>)" x-init="init()" class="p-4 lg:p-8 space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight" x-text="isEdit ? 'Editar Orden de Compra : ' + order.invoice_number : 'Nueva Orden de Compra'"></h1>
            <p class="text-sm text-gray-500 font-medium" x-text="isEdit ? 'Modificar datos de la orden de compra' : 'Completa los datos para generar el requerimiento de mercadería'"></p>
        </div>
        <div class="flex items-center gap-4">
            <a href="/Facturacion_Electronica/inventario/ordenes-compra"
                class="bg-[#A30D2D] text-white hover:bg-[#A30D2D]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
                REGRESAR
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Main Form (Left) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Proveedor Card -->
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-visible flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-8">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18"></path>
                            <path d="M3 7v1a3 3 0 0 0 6 0V7m6 0v1a3 3 0 0 0 6 0V7"></path>
                            <path d="M21 21v-3a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3"></path>
                            <path d="M19 16V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v11"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Proveedor</h3>
                        <p class="text-xs font-bold text-slate-500">Selecciona el proveedor de la mercancía</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 pl-1">Proveedor *</label>
                    <div class="relative group" @click.away="openSupplier = false">
                        <button type="button" @click="openSupplier = !openSupplier"
                            class="w-full bg-white border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/5 transition-all flex items-center justify-between shadow-sm cursor-pointer">
                            <span x-text="suppliers.find(s => s.id == order.supplier_id)?.name || 'Seleccionar proveedor'" :class="!order.supplier_id && 'text-slate-400'"></span>
                            <div class="text-slate-300 transition-transform duration-200" :class="openSupplier ? 'rotate-180' : ''">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="openSupplier"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute left-0 right-0 mt-2 bg-white border border-slate-100 rounded-2xl shadow-xl py-2 z-50 max-h-64 overflow-y-auto">
                            <template x-for="s in suppliers" :key="s.id">
                                <div @click="order.supplier_id = s.id; openSupplier = false"
                                    class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors group"
                                    :class="order.supplier_id == s.id ? 'bg-slate-50 text-[#A30D2D]' : 'text-slate-600 hover:bg-slate-50'">
                                    <span x-text="s.name"></span>
                                    <template x-if="order.supplier_id == s.id">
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

            <!-- Product Search & Tools -->
            <div class="space-y-4">
                <div class="relative group">
                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#A30D2D] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <input type="text"
                        x-model="searchQuery"
                        @input="searchProduct()"
                        @keydown.enter.prevent="searchResults.length > 0 ? addProduct(searchResults[0]) : searchProduct()"
                        placeholder="Buscar producto por NOMBRE, SKU o CÓDIGO DE BARRAS..."
                        class="w-full bg-white border-2 border-slate-100 rounded-[2rem] py-6 pl-16 pr-32 text-sm  text-slate-900 outline-none focus:border-[#A30D2D]/20 focus:ring-4 focus:ring-[#A30D2D]/5 transition-all shadow-xl shadow-slate-200/40 uppercase">

                    <div class="absolute right-6 top-1/2 -translate-y-1/2 flex items-center gap-3">
                        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-tighter rounded-lg border border-emerald-100 animate-pulse">
                            Listo para escanear
                        </span>
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center cursor-pointer hover:bg-slate-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                <path d="M7 12h10" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Search Results -->
                <div x-show="searchQuery.length >= 2 && searchResults.length > 0"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-4 space-y-2 relative z-[100]">

                    <div class="px-6 py-2 bg-slate-50 rounded-t-2xl border-x border-slate-100">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest" x-text="searchResults.length + ' producto(s) encontrado(s)'"></span>
                    </div>

                    <div class="bg-white border border-slate-100 rounded-b-2xl shadow-2xl divide-y divide-slate-50 overflow-hidden max-h-[400px] overflow-y-auto">
                        <template x-for="product in searchResults" :key="product.id">
                            <div @click="addProduct(product); searchQuery = ''; searchResults = []"
                                class="flex items-center justify-between p-4 hover:bg-slate-100 transition-all group/item cursor-pointer active:scale-[0.99]">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center border border-slate-100 group-hover/item:bg-white transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-300 group-hover/item:text-[#A30D2D]">
                                            <path d="m7.5 4.27 9 5.15" />
                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                            <path d="M12 22V12" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900 uppercase group-hover/item:text-[#A30D2D] transition-colors" x-text="product.name"></h4>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider" x-text="product.sku"></span>
                                            <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider" x-text="product.barcode"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-slate-400 block uppercase mb-0.5">Precio</span>
                                        <span class="text-sm font-black text-slate-900" x-text="'S/ ' + parseFloat(product.purchase_price).toFixed(2)"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Items Table Card -->
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="px-8 py-8 flex items-center justify-between  border-slate-50">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 shadow-sm border border-emerald-100/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m7.5 4.27 9 5.15" />
                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg text-2xl font-bold tracking-tight">Productos Seleccionados</h3>
                            <p class="text-sm text-gray-500 font-medium" x-text="order.items.length + ' productos en la lista'"></p>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto px-2 pb-6">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50 border-y border-gray-100">
                            <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Producto</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Cantidad</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Costo Unit.</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Subtotal</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(item, index) in order.items" :key="index">
                                <tr class="hover:bg-slate-50/50 transition-all group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center shrink-0 border border-slate-100 group-hover:bg-white transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m7.5 4.27 9 5.15" />
                                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                                    <path d="M12 22V12" />
                                                </svg>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-slate-900 uppercase leading-snug" x-text="item.name"></span>
                                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-0.5" x-text="item.sku"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center justify-center">
                                            <input type="number" x-model.number="item.qty" @input="calculateTotal()"
                                                class="w-20 bg-slate-50 border-2 border-slate-100 rounded-xl py-2 text-center text-sm font-bold text-slate-900 outline-none focus:border-[#A30D2D]/20 focus:bg-white transition-all">
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center justify-center">
                                            <input type="number" x-model.number="item.price" @input="calculateTotal()"
                                                class="w-24 bg-slate-50 border-2 border-slate-100 rounded-xl py-2 text-center text-sm font-bold text-slate-900 outline-none focus:border-[#A30D2D]/20 focus:bg-white transition-all">
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <span class="text-[10px] font-black text-slate-900 uppercase tracking-widest">S/</span>
                                            <span class="text-sm font-black text-slate-900 tabular-nums" x-text="(item.qty * item.price).toFixed(2)"></span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <button @click="removeItem(index)"
                                            class="w-10 h-10 rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center shadow-sm shadow-red-100/50 group/remove">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18m-2 0v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6m3 0V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <template x-if="order.items.length === 0">
                                <tr>
                                    <td colspan="5" class="px-8 py-20 text-center">
                                        <div class="flex flex-col items-center gap-4 text-slate-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="m16 16-4-4-4 4" />
                                                <path d="M12 8v4" />
                                            </svg>
                                            <p class="text-sm font-bold uppercase tracking-widest">No hay productos en la orden</p>
                                            <p class="text-xs font-bold">Usa el buscador de arriba para añadir productos</p>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Additional Details Card -->
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-8">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-500 flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Información Adicional</h3>
                        <p class="text-xs font-bold text-slate-500">Notas y referencias de la orden</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 pl-1">Documento de Referencia</label>
                        <input type="text" x-model="order.reference_doc" @input="order.reference_doc = $event.target.value.toUpperCase()" placeholder="EJ: COTIZACIÓN #123" class="w-full bg-white border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/5 transition-all placeholder:text-slate-300 uppercase">
                    </div>
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 pl-1">Notas Internas</label>
                        <textarea x-model="order.notes" @input="order.notes = $event.target.value.toUpperCase()" placeholder="NOTAS ADICIONALES..." class="w-full bg-white border border-slate-200 rounded-2xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/5 transition-all min-h-[120px] placeholder:text-slate-300 resize-none uppercase"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Summary (Right) -->
        <div class="space-y-6 lg:sticky lg:top-8">
            <!-- Destino Card -->
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-visible flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Destino</h3>
                        <p class="text-xs font-bold text-slate-500">Sucursal de recepción</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 pl-1">Sucursal *</label>
                    <div class="relative group" @click.away="openBranch = false">
                        <button type="button" @click="openBranch = !openBranch"
                            class="w-full bg-white border border-slate-200 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/5 transition-all flex items-center justify-between shadow-sm cursor-pointer">
                            <span x-text="branches.find(b => b.id == order.branch_id)?.name || 'Seleccionar sucursal'" :class="!order.branch_id && 'text-slate-400'"></span>
                            <div class="text-slate-300 transition-transform duration-200" :class="openBranch ? 'rotate-180' : ''">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="openBranch"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute left-0 right-0 mt-2 bg-white border border-slate-100 rounded-2xl shadow-xl py-2 z-50 max-h-64 overflow-y-auto">
                            <template x-for="b in branches" :key="b.id">
                                <div @click="order.branch_id = b.id; openBranch = false"
                                    class="px-4 py-3 text-sm font-bold cursor-pointer flex items-center justify-between transition-colors group"
                                    :class="order.branch_id == b.id ? 'bg-slate-50 text-[#A30D2D]' : 'text-slate-600 hover:bg-slate-50'">
                                    <span x-text="b.name"></span>
                                    <template x-if="order.branch_id == b.id">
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

            <!-- Fecha Card -->
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Fecha</h3>
                        <p class="text-xs font-bold text-slate-500">Entrega esperada</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 pl-1">Fecha Esperada *</label>
                    <input type="date" x-model="order.expected_date" class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl py-3.5 px-4 text-sm font-bold text-slate-700 outline-none focus:border-[#A30D2D]/20 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Summary Card -->
            <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-8 relative overflow-hidden">
                <div class="flex items-center gap-4 relative">
                    <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-lg shadow-slate-900/20">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2" width="16" height="20" rx="2" ry="2" />
                            <line x1="8" y1="18" x2="16" y2="18" />
                            <line x1="8" y1="14" x2="16" y2="14" />
                            <line x1="8" y1="10" x2="16" y2="10" />
                            <line x1="8" y1="6" x2="16" y2="6" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Resumen</h3>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-tighter">Totales de la orden</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 uppercase">Subtotal Bruto</span>
                        <span class="font-black text-slate-900 tabular-nums" x-text="'S/ ' + order.subtotal.toFixed(2)"></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 uppercase">+ IGV (18%)</span>
                        <span class="font-black text-slate-900 tabular-nums" x-text="'S/ ' + order.igv.toFixed(2)"></span>
                    </div>
                    <div class="pt-6 border-slate-100 flex items-center justify-between">
                        <span class=" uppercase text-lg text-2xl font-bold tracking-tight">Total Final</span>
                        <span class="text-2xl font-black text-[#A30D2D] tabular-nums" x-text="'S/ ' + order.total.toFixed(2)"></span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="pt-4 space-y-3">
                    <button @click="saveOrder()" data-action="save"
                        class="w-full bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-bold uppercase tracking-[0.2em] shadow-xl shadow-red-900/20 transition-all flex items-center justify-center gap-3 active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none"
                        :disabled="order.items.length === 0 || !order.supplier_id || !order.branch_id">
                        <!-- Create Icon -->
                        <template x-if="!isEdit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                        </template>
                        <!-- Edit Icon -->
                        <template x-if="isEdit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                                <polyline points="7 3 7 8 15 8" />
                            </svg>
                        </template>
                        <span x-text="isEdit ? 'EDITAR ORDEN DE COMPRA' : 'CREAR ORDEN DE COMPRA'"></span>
                    </button>
                    <a href="/Facturacion_Electronica/inventario/ordenes-compra"
                        class="w-full bg-[#F59E0B] text-white hover:bg-[#D97706] rounded-xl px-6 py-3 text-xs font-bold uppercase tracking-[0.2em] shadow-xl shadow-amber-500/20 transition-all flex items-center justify-center gap-3 active:scale-[0.98]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
