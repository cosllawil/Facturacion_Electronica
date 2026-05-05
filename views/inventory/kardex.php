<?php
// views/inventory/kardex.php
?>
<!-- Google Font: Inter -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<!-- Custom Forensic Styles -->
<link rel="stylesheet" href="/Facturacion_Electronica/public/assets/css/inventory-kardex.css?v=<?= time() ?>">

<div class="p-8 space-y-6" x-data="kardexComponent({ branches: <?= htmlspecialchars(json_encode($branches)) ?> })" x-init="init()" x-cloak>


    <!-- DASHBOARD VIEW -->
    <template x-if="view === 'dashboard'">
        <div x-show="!loading" class="space-y-6 animate-fade-in">
            <!-- Consolidated Header Area (Dashboard Only) -->
            <div class="space-y-1.5">
                <div class="flex items-center gap-4">
                    <h1 class="text-2xl font-bold tracking-tight">Kardex</h1>
                    <span class="px-2.5 py-1 bg-[#dcfce7] text-[#166534] text-[10px] font-bold rounded-full border border-[#bbf7d0] uppercase tracking-wider shadow-sm">Control de Stock</span>
                </div>
                <p class="text-sm text-gray-500 font-medium">Registro valorizado de movimientos de inventario por producto</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <!-- Total Movimientos -->
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="flex justify-between items-start">
                        <span class="text-gray-900 text-sm font-medium">Total Movimientos</span>
                        <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3v18h18" />
                                <path d="m19 9-5 5-4-4-3 3" />
                            </svg>
                        </div>
                    </div>
                    <div class="rep-card__body">
                        <div class="space-y-0.5">
                            <span class="text-3xl font-black text-gray-950" x-text="totalStats.total || 0">0</span>
                            <p class="text-[10px] text-muted-foreground mt-1">ACT. DEL PERÍODO</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="flex justify-between items-start">
                        <span class="text-gray-900 text-sm font-medium">Entradas</span>
                        <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                                <polyline points="16 7 22 7 22 13" />
                            </svg>
                        </div>
                    </div>
                    <div class="rep-card__body">
                        <div class="space-y-0.5">
                            <span class="text-3xl font-black text-gray-950" x-text="totalStats.entries || 0">0</span>
                            <p class="text-[10px] text-muted-foreground mt-1">INGRESOS DE STOCK</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="flex justify-between items-start">
                        <span class="text-gray-900 text-sm font-medium">Salidas</span>
                        <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 17 13.5 8.5 8.5 13.5 2 7" />
                                <polyline points="16 17 22 17 22 11" />
                            </svg>
                        </div>
                    </div>
                    <div class="rep-card__body">
                        <div class="space-y-0.5">
                            <span class="text-3xl font-black text-gray-950" x-text="totalStats.exits || 0">0</span>
                            <p class="text-[10px] text-muted-foreground mt-1">EGRESOS REGISTRADOS</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="flex justify-between items-start">
                        <span class="text-gray-900 text-sm font-medium">Ajustes</span>
                        <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                                <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                                <path d="M16 16h5v5" />
                            </svg>
                        </div>
                    </div>
                    <div class="rep-card__body">
                        <div class="space-y-0.5">
                            <span class="text-3xl font-black text-gray-950" x-text="totalStats.adjustments || 0">0</span>
                            <p class="text-[10px] text-muted-foreground mt-1">CORRECCIONES DE STOCK</p>
                        </div>
                    </div>
                </div>
            </div>
            <div x-show="!loading" class="mt-2 space-y-6 animate-fade-in">
                <!-- Filter Card (Forensic 1:1 Match) -->
                <div class="p-8 -mt-0  bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                    <div class="flex flex-col md:flex-row md:items-center gap-14">
                        <!-- Title Area -->
                        <div class="flex items-center gap-3 shrink-0">
                            <svg class="text-slate-500" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            <span class="text-sm text-gray-500 font-medium">Rango de fechas</span>
                        </div>

                        <!-- Inputs Area -->
                        <div class="flex-1 flex flex-col md:flex-row items-end gap-5">
                            <div class="flex-1 space-y-1.5">
                                <label class="text-sm text-slate-700 font-bold ml-1">Desde</label>
                                <div class="relative group cursor-pointer" @click="$refs.startDate.showPicker()">
                                    <input type="text" :value="formatDate(filters.start_date)" readonly class="w-full h-12 px-6 bg-white border border-slate-100 rounded-2xl text-[15px] font-bold text-slate-800 outline-none cursor-pointer">
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                        <svg class="text-slate-900" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg>
                                    </div>
                                    <input type="date" x-model="filters.start_date" x-ref="startDate" class="absolute inset-0 opacity-0 pointer-events-none">
                                </div>
                            </div>

                            <div class="flex-1 space-y-1.5">
                                <label class="text-sm text-slate-700 font-bold ml-1">Hasta</label>
                                <div class="relative group cursor-pointer" @click="$refs.endDate.showPicker()">
                                    <input type="text" :value="formatDate(filters.end_date)" readonly class="w-full h-12 px-6 bg-white border border-slate-100 rounded-2xl text-[15px] font-bold text-slate-800 outline-none cursor-pointer">
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                        <svg class="text-slate-900" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg>
                                    </div>
                                    <input type="date" x-model="filters.end_date" x-ref="endDate" class="absolute inset-0 opacity-0 pointer-events-none">
                                </div>
                            </div>

                            <button @click="fetchKardexData()" class="bg-primary text-white font-semibold py-3 px-10 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-3 outline-none focus:ring-2 focus:ring-primary/50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                                </svg>
                                Filtrar
                            </button>
                        </div>
                    </div>
                </div>


                <!-- Dashboard Search Section (Exact Large Input Match) -->
                <div class="card-dashboard p-10 space-y-10  shadow-xl shadow-slate-200/50">
                    <div class="space-y-2">
                        <div class="flex items-center gap-3">
                            <svg class="text-slate-400" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <h3 class="text-xl font-bold text-slate-800 tracking-tight">Consultar Kardex de Producto</h3>
                        </div>
                        <p class="text-sm text-gray-500 font-medium">Busca un producto por nombre, SKU o código de barras para ver su kardex detallado</p>
                    </div>

                    <div class="relative">
                        <input type="text"
                            x-model="searchQuery"
                            @input="searchProducts"
                            class="w-full bg-white border-2 border-slate-200 rounded-2xl py-4 pl-14 pr-32 text-slate-900  placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none shadow-sm"
                            placeholder="Escribe el nombre del producto...">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="text-slate-400" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>

                        <!-- Autocomplete Redesign (Forensic Match) -->
                        <div x-show="searchResults.length > 0 && searchQuery.length >= 2"
                            class="absolute z-50 left-0 right-0 mt-3 bg-white border border-slate-100 rounded-[1.5rem] shadow-2xl overflow-hidden divide-y divide-slate-50 max-h-[450px] overflow-y-auto">
                            <template x-for="product in searchResults" :key="product.id">
                                <button @click="selectProduct(product.id)" class="w-full px-8 py-5 hover:bg-slate-50/80 flex items-center justify-between group transition-all duration-200">
                                    <div class="flex items-center gap-5 text-left">
                                        <!-- Icon Box -->
                                        <div class="h-12 w-12 rounded-xl bg-rose-50/50 flex items-center justify-center text-rose-500 border border-rose-100/50 group-hover:scale-105 transition-transform">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                <path d="m3.3 7 8.7 5 8.7-5" />
                                                <path d="M12 22V12" />
                                            </svg>
                                        </div>
                                        <!-- Content -->
                                        <div class="space-y-1">
                                            <p class="text-[13px] font-bold text-slate-800 uppercase tracking-tight" x-text="product.name"></p>
                                            <div class="flex items-center gap-3">
                                                <span class="px-1.5 py-0.5 bg-slate-100 text-[10px] font-bold text-slate-500 rounded border border-slate-200" x-text="product.sku"></span>
                                                <span class="text-[11px] text-slate-400 font-medium tracking-tight" x-text="product.barcode || ''"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Right Side -->
                                    <div class="flex items-center gap-5">
                                        <span class="px-3 py-1 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-full text-[11px] font-bold group-hover:shadow-sm transition-all" x-text="'Stock: ' + (product.stock || 0)"></span>
                                        <svg class="text-slate-300 group-hover:text-slate-500 group-hover:translate-x-1 transition-all" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                            <path d="M5 12h14" />
                                            <path d="m12 5 7 7-7 7" />
                                        </svg>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </div> <!-- Productos con Mayor Actividad Section (Stylized Snippet) -->
                <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                    <!-- Filters Area with Margins -->
                    <div class="p-10">
                        <h3 class="text-xl font-bold text-slate-800 tracking-tight">Productos con Mayor Actividad</h3>
                        <p class="text-sm text-gray-500 font-medium" x-text="`${topProducts.length} productos registrados este mes`"></p>
                    </div>
                    <div class="overflow-x-auto px-7 pb-6">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50/50 border-y border-gray-100">
                                <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                                    <th class="text-left h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Producto</th>
                                    <th class="text-center h-12 px-6 text-xs font-black text-white uppercase tracking-tight">SKU</th>
                                    <th class="text-center h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Stock</th>
                                    <th class="text-center h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Actividad</th>
                                    <th class="text-right h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <!-- Empty State -->
                                <template x-if="filteredTopProducts.length === 0">
                                    <tr>
                                        <td colspan="5" class="px-6 py-24 text-center border-b border-gray-100">
                                            <div class="flex flex-col items-center justify-center space-y-3">
                                                <svg class="text-gray-300" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                </svg>
                                                <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">Sin resultados</p>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="prod in paginatedTopProducts" :key="prod.id">
                                    <tr class="transition-all hover:bg-gray-50/50 group h-16 border-b border-gray-100 last:border-0">
                                        <td class="px-6 py-3">
                                            <div class="flex items-center gap-3">
                                                <div class="flex flex-col min-w-0">
                                                    <span class="text-[11px] font-bold text-gray-900 truncate" x-text="prod.name"></span>
                                                    <span class="text-[11px] text-gray-400 font-bold uppercase tracking-tighter" x-text="prod.sku"></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-500 rounded text-[11px] font-bold border border-gray-100 tracking-tight" x-text="prod.sku"></span>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <div class="flex items-center justify-center">
                                                <span :class="prod.total_stock > 0 ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-gray-50 text-gray-400 border-gray-100'"
                                                    class="px-2.5 py-1 rounded-full text-[11px] font-bold flex items-center gap-1.5 uppercase tracking-tighter border">
                                                    <template x-if="prod.total_stock > 0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                            <circle cx="12" cy="12" r="10" />
                                                            <path d="m9 12 2 2 4-4" />
                                                        </svg>
                                                    </template>
                                                    <span x-text="`${prod.total_stock || 0} unidades`" class="font-bold"></span>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <div class="flex flex-col items-center">
                                                <span class="text-[11px] font-black text-slate-800 tabular-nums" x-text="prod.movement_count"></span>
                                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Movimientos</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-3 text-right">
                                            <div class="flex justify-end gap-1.5 transition-opacity">
                                                <button @click="selectProduct(prod.id)" class="h-9 px-4 rounded-xl border border-gray-100 flex items-center gap-2.5 text-gray-600 hover:bg-white hover:text-primary hover:border-primary/20 hover:shadow-lg hover:shadow-primary/5 transition-all text-xs font-bold uppercase tracking-wider active:scale-95 shadow-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                    Ver Kardex
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Component (Always Visible if Data Exists) -->
                    <div class="px-10 py-4 bg-gray-50/30   border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4" x-show="filteredTopProducts.length > 0">
                        <div class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">
                            Mostrando <span class="text-gray-600" x-text="filteredTopProducts.length === 0 ? 0 : (topProductsPage - 1) * topProductsItemsPerPage + 1"></span>
                            a <span class="text-gray-600" x-text="Math.min(topProductsPage * topProductsItemsPerPage, filteredTopProducts.length)"></span>
                            de <span class="text-gray-600" x-text="filteredTopProducts.length"></span> resultados
                        </div>

                        <div class="flex items-center gap-2">
                            <!-- Anterior -->
                            <button @click="topProductsPage > 1 ? topProductsPage-- : null"
                                :disabled="topProductsPage === 1"
                                class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 group shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-primary transition-colors">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                Anterior
                            </button>

                            <!-- Números -->
                            <div class="flex items-center gap-1.5">
                                <template x-for="page in totalTopProductsPages" :key="page">
                                    <button @click="topProductsPage = page"
                                        :class="topProductsPage === page ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/10' : 'bg-white text-gray-400 border-gray-100 hover:border-gray-200 hover:text-gray-600'"
                                        class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all shadow-sm"
                                        x-text="page">
                                    </button>
                                </template>
                            </div>

                            <!-- Siguiente -->
                            <button @click="topProductsPage < totalTopProductsPages ? topProductsPage++ : null"
                                :disabled="topProductsPage === totalTopProductsPages"
                                class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-200 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 group shadow-sm">
                                Siguiente
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-primary transition-colors">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
    </template>

    <!-- DETAIL VIEW (Same Polish Level) -->
    <template x-if="view === 'detail'">
        <div x-show="!loading" class="mt-8 space-y-10 animate-fade-in">
            <!-- Detail Header (Consolidated & Forensic) -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-3">
                            <h1 class="text-2xl font-bold text-slate-900 tracking-tight" x-text="'Kardex: ' + (productInfo?.name || '')"></h1>
                            <span class="px-3 py-1 bg-rose-50 text-rose-600 text-[10px] font-bold rounded-full border border-rose-100 uppercase tracking-widest flex items-center gap-1.5 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                </svg>
                                CONTROL VALORIZADO
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-slate-400 text-[13px] font-medium">
                            <div class="flex items-center gap-2.5 bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100">
                                <span class="text-slate-500 font-bold uppercase tracking-tight text-[11px]">SKU:</span>
                                <span class="text-slate-800 font-bold" x-text="productInfo?.sku || 'N/A'"></span>
                            </div>
                            <div class="flex items-center gap-2.5 bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100">
                                <span class="text-slate-500 font-bold uppercase tracking-tight text-[11px]">CÓDIGO:</span>
                                <span class="text-slate-800 font-bold" x-text="productInfo?.barcode || 'N/A'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <button @click="backToDashboard()" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    REGRESAR
                </button>
            </div>

            <!-- Top Stats Row (Normal Size) -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Stock Inicial -->
                <div class="bg-[#f0f9ff]/80 border border-[#e0f2fe] rounded-2xl p-6 shadow-lg shadow-blue-900/5 h-32 flex flex-col justify-center relative overflow-hidden group">
                    <div class="absolute -right-3 -top-3 w-16 h-16 bg-[#0284c7]/5 rounded-full blur-xl group-hover:bg-[#0284c7]/10 transition-all"></div>
                    <p class="text-muted-foreground text-sm font-medium mb-2">Stock Inicial</p>
                    <p class="text-3xl font-bold text-slate-900 tabular-nums" x-text="kardexData.initial_balance || 0"></p>
                </div>

                <!-- Total Entradas -->
                <div class="bg-[#f0fdf4]/80 border border-[#dcfce7] rounded-2xl p-6 shadow-lg shadow-emerald-900/5 h-32 flex flex-col justify-center relative overflow-hidden group">
                    <div class="absolute top-6 right-6 text-[#15803d]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="group-hover:translate-y-[-2px] transition-transform">
                            <path d="m5 12 7-7 7 7" />
                            <path d="M12 19V5" />
                        </svg>
                    </div>
                    <p class="text-[#15803d] text-muted-foreground text-sm font-medium mb-2">Total Entradas</p>
                    <p class="text-3xl font-bold text-[#15803d] tabular-nums" x-text="'+' + (kardexData.total_entries || 0)"></p>
                </div>

                <!-- Total Salidas -->
                <div class="bg-[#fef2f2]/80 border border-[#fee2e2] rounded-2xl p-6 shadow-lg shadow-rose-900/5 h-32 flex flex-col justify-center relative overflow-hidden group">
                    <div class="absolute top-6 right-6 text-[#b91c1c]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="group-hover:translate-y-[2px] transition-transform">
                            <path d="m19 12-7 7-7-7" />
                            <path d="M12 5v14" />
                        </svg>
                    </div>
                    <p class="text-[#b91c1c] text-muted-foreground text-sm font-medium mb-2">Total Salidas</p>
                    <p class="text-3xl font-bold text-[#b91c1c] tabular-nums" x-text="'-' + (kardexData.total_exits || 0)"></p>
                </div>

                <div class="bg-[#fffbeb] border border-[#fef3c7] rounded-2xl p-6 shadow-lg shadow-amber-900/5 h-32 flex flex-col justify-center relative overflow-hidden group">
                    <div class="absolute -right-3 -top-3 w-16 h-16 bg-[#d97706]/5 rounded-full blur-xl group-hover:bg-[#d97706]/10 transition-all"></div>
                    <p class="text-[#d97706] text-[12px] text-muted-foreground text-sm font-medium">Stock Final</p>
                    <p class="text-3xl font-bold text-slate-900 tabular-nums" x-text="kardexData.final_balance || 0"></p>
                </div>
            </div>

            <!-- Weighted Average Valuation Section (Highlighted Section) -->
            <div class="bg-[#fffbeb] border border-[#fef3c7] rounded-[1.5rem] p-8 space-y-8 shadow-md shadow-amber-900/5">
                <div class="space-y-2">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2.5">
                        <svg class="text-[#d97706]" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <path d="M10 9H8" />
                        </svg>
                        Kardex Promedio Ponderado
                    </h3>
                    <p class="text-[13px] text-slate-500 font-medium">Método de valuación basado en el costo unitario promedio por entrada</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Costo Promedio Actual -->
                    <div class="bg-white/90 backdrop-blur-md border border-white/50 rounded-2xl p-6 shadow-sm space-y-2.5 hover:shadow-md transition-shadow">
                        <p class="text-slate-900 text-[11px] font-bold uppercase tracking-[0.12em] mb-0.5">Costo Promedio Actual</p>
                        <p class="text-2xl font-bold text-slate-900 tabular-nums" x-text="'S/ ' + parseFloat(kardexData.final_avg_cost || 0).toFixed(2)"></p>
                        <p class="text-[12px] text-muted-foreground text-sm font-medium">Por unidad</p>
                    </div>

                    <!-- Valor del Inventario -->
                    <div class="bg-white/90 backdrop-blur-md border border-white/50 rounded-2xl p-6 shadow-sm space-y-2.5 hover:shadow-md transition-shadow">
                        <p class="text-slate-900 text-[11px] font-bold uppercase tracking-[0.12em] mb-0.5">Valor del Inventario</p>
                        <p class="text-2xl font-bold text-[#d97706] tabular-nums" x-text="'S/ ' + parseFloat(kardexData.final_valuation || 0).toLocaleString('es-PE', {minimumFractionDigits: 2})"></p>
                        <div class="text-[12px]text-muted-foreground text-sm font-medium items-center gap-1 leading-none">
                            <span x-text="kardexData.final_balance || 0"></span>
                            <span>uds x S/</span>
                            <span x-text="parseFloat(kardexData.final_avg_cost || 0).toFixed(2)"></span>
                        </div>
                    </div>

                    <!-- Variación Unidades -->
                    <div class="bg-white/90 backdrop-blur-md border border-white/50 rounded-2xl p-6 shadow-sm space-y-2.5 hover:shadow-md transition-shadow">
                        <p class="text-slate-900 text-[11px] font-bold uppercase tracking-[0.12em] mb-0.5">Variación Unidades</p>
                        <p class="text-2xl font-bold text-[#b91c1c] tabular-nums" x-text="(kardexData.total_entries - kardexData.total_exits) || 0"></p>
                        <p class="text-[11px] text-muted-foreground text-sm font-medium">Entradas - Salidas</p>
                    </div>
                </div>
            </div>

            <!-- Detail Filter Card (Forensic match) -->
            <div class="card-dashboard p-8 space-y-8 -mt-5 shadow-xl shadow-slate-200/50">
                <h3 class="text-base font-bold text-slate-900">Filtros</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <!-- Sucursal -->
                    <div class="space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Sucursal</label>
                        <div class="relative group" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open"
                                class="w-full h-12 px-5 bg-white border border-slate-100 rounded-xl text-[14.5px] font-bold text-slate-700 outline-none flex items-center justify-between hover:border-primary/20 transition-all shadow-sm">
                                <span x-text="filters.branch_id === '' ? 'Todas las sucursales' : (branches.find(b => b.id == filters.branch_id)?.name || 'Todas las sucursales')"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="absolute left-0 mt-2 w-full bg-white rounded-xl shadow-xl border border-slate-100 py-1 z-50 overflow-hidden">

                                <!-- Option: Todas -->
                                <div @click="filters.branch_id = ''; fetchKardexData(); open = false"
                                    class="px-5 py-3 text-[14.5px] font-bold cursor-pointer flex items-center justify-between transition-colors hover:bg-slate-50"
                                    :class="filters.branch_id === '' ? 'bg-slate-50 text-slate-900 border-l-2 border-primary/40' : 'text-slate-600'">
                                    <span>Todas las sucursales</span>
                                    <template x-if="filters.branch_id === ''">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-slate-400">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </template>
                                </div>

                                <!-- Dynamic Options -->
                                <template x-for="branch in branches" :key="branch.id">
                                    <div @click="filters.branch_id = branch.id; fetchKardexData(); open = false"
                                        class="px-5 py-3 text-[14.5px] font-bold cursor-pointer flex items-center justify-between transition-colors hover:bg-slate-50"
                                        :class="filters.branch_id == branch.id ? 'bg-slate-50 text-slate-900 border-l-2 border-primary/40' : 'text-slate-600'">
                                        <span x-text="branch.name"></span>
                                        <template x-if="filters.branch_id == branch.id">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-slate-400">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Desde -->
                    <div class="space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Desde</label>
                        <div class="relative group cursor-pointer" @click="$refs.detailStartDate.showPicker()">
                            <input type="text" :value="formatDate(filters.start_date) || 'Seleccionar fecha'" readonly
                                class="w-full h-12 px-5 bg-white border border-slate-100 rounded-xl text-[14.5px] font-bold text-slate-700 outline-none cursor-pointer group-hover:border-primary/20 transition-all shadow-sm">
                            <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-slate-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" y1="2" x2="16" y2="6" />
                                    <line x1="8" y1="2" x2="8" y2="6" />
                                    <line x1="3" y1="10" x2="21" y2="10" />
                                </svg>
                            </div>
                            <input type="date" x-model="filters.start_date" x-ref="detailStartDate" @change="fetchKardexData()" class="absolute inset-0 opacity-0 pointer-events-none">
                        </div>
                    </div>

                    <!-- Hasta -->
                    <div class="space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Hasta</label>
                        <div class="relative group cursor-pointer" @click="$refs.detailEndDate.showPicker()">
                            <input type="text" :value="formatDate(filters.end_date) || 'Seleccionar fecha'" readonly
                                class="w-full h-12 px-5 bg-white border border-slate-100 rounded-xl text-[14.5px] font-bold text-slate-700 outline-none cursor-pointer group-hover:border-primary/20 transition-all shadow-sm">
                            <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-slate-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" y1="2" x2="16" y2="6" />
                                    <line x1="8" y1="2" x2="8" y2="6" />
                                    <line x1="3" y1="10" x2="21" y2="10" />
                                </svg>
                            </div>
                            <input type="date" x-model="filters.end_date" x-ref="detailEndDate" @change="fetchKardexData()" class="absolute inset-0 opacity-0 pointer-events-none">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Movements Table Section (Exactly like image) -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">

                <div class="p-10">
                    <h2 class="text-xl font-bold text-slate-800 leading-none">Detalle de Movimientos</h2>
                    <p class="text-[13px] text-gray-400 font-medium" x-text="kardexData.movements.length + ' movimientos registrados en el período'"></p>
                </div>
                <div class="overflow-x-auto px-10 pb-6">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50 border-y border-gray-100">
                            <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Fecha</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Tipo</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Detalle</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Sucursal</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Entrada</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Salida</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Saldo</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Unit</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Prom</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <!-- Saldo Inicial -->
                            <tr class="border-b border-slate-100 h-16 bg-gray-50/20">
                                <td class="px-4 py-3 text-slate-400 text-[11px] font-bold">-</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded-full text-[9px] font-black uppercase tracking-tight shadow-sm border border-[#e2e8f0] whitespace-nowrap">SALDO INICIAL</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-[11px] font-bold text-slate-900 uppercase tracking-tight leading-none">Inventario Inicial</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Carga de sistema para el nuevo período</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-400 text-xs">-</td>
                                <td class="px-2 py-3 text-center text-slate-400 text-xs">-</td>
                                <td class="px-2 py-3 text-center text-slate-400 text-xs">-</td>
                                <td class="px-2 py-3 text-center font-black text-slate-900 text-[11px] tabular-nums" x-text="kardexData.initial_balance || 0"></td>
                                <td class="px-2 py-3 text-right text-slate-400 text-xs">-</td>
                                <td class="px-2 py-3 text-right bg-[#fffbeb]/10 text-slate-400 text-xs">-</td>
                                <td class="px-4 py-3 text-right bg-[#fffbeb]/10 text-slate-400 text-xs">-</td>
                            </tr>

                            <template x-for="mov in paginatedMovements" :key="mov.id">
                                <tr class="hover:bg-slate-50/50 transition-all border-b border-slate-100 h-16 group">
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-slate-900 text-[11px] uppercase tracking-tight whitespace-nowrap" x-text="new Date(mov.created_at).toLocaleDateString('es-PE', { day: '2-digit', month: 'short' })"></span>
                                            <span class="text-[9px] font-bold text-slate-400" x-text="new Date(mov.created_at).toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit', hour12: true })"></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center">
                                            <span :class="{
                                                'bg-[#dcfce7] text-[#15803d] border-[#bbf7d0]': mov.type === 'IN' || mov.type === 'Ajuste+',
                                                'bg-[#fee2e2] text-[#ef4444] border-[#fecaca]': mov.type === 'OUT' || mov.type === 'Ajuste-',
                                                'bg-[#eff6ff] text-[#2563eb] border-[#dbeafe]': mov.type === 'TRANSFER'
                                            }" class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-widest flex items-center gap-1.5 border shadow-sm">
                                                <template x-if="mov.type === 'IN' || mov.type === 'Ajuste+'">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4.5">
                                                        <path d="M12 19V5M5 12l7-7 7 7" />
                                                    </svg>
                                                </template>
                                                <template x-if="mov.type === 'OUT' || mov.type === 'Ajuste-'">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4.5">
                                                        <path d="M12 5v14M5 12l7 7 7-7" />
                                                    </svg>
                                                </template>
                                                <template x-if="mov.type === 'TRANSFER'">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4.5">
                                                        <path d="M17 1l4 4-4 4" />
                                                        <path d="M3 11V9a4 4 0 0 1 4-4h14" />
                                                        <path d="m7 23-4-4 4-4" />
                                                        <path d="M21 13v2a4 4 0 0 1-4 4H3" />
                                                    </svg>
                                                </template>
                                                <span x-text="mov.type === 'IN' ? 'Entrada' : (mov.type === 'OUT' ? 'Salida' : 'Ajuste')"></span>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="font-bold text-slate-800 text-[11px] leading-tight uppercase tracking-tight" x-text="mov.reason || 'Movimiento'"></span>
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-mono text-[8.5px] text-[#64748b] bg-[#f1f5f9] px-1.5 py-0.5 rounded font-black border border-[#e2e8f0]" x-text="(mov.reference_type === 'DEVOLUTION' ? 'DEV-' : (mov.type === 'OUT' ? 'VTA-' : 'REF-')) + (mov.reference_id || mov.id)"></span>
                                                <span class="text-[10px] text-slate-400 font-bold uppercase truncate max-w-[100px]" x-text="'Por: ' + (mov.user_name || 'Admin')"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600 font-bold text-[11px] uppercase tracking-tighter" x-text="mov.branch_name"></td>
                                    <td class="px-2 py-3 text-center">
                                        <span x-show="mov.type === 'IN' || mov.type === 'Ajuste+'" class="font-black text-[#059669] text-[11px] tabular-nums" x-text="'+' + mov.qty"></span>
                                        <span x-show="!(mov.type === 'IN' || mov.type === 'Ajuste+')" class="text-slate-300">-</span>
                                    </td>
                                    <td class="px-2 py-3 text-center">
                                        <span x-show="mov.type === 'OUT' || mov.type === 'Ajuste-'" class="font-black text-rose-500 text-[11px] tabular-nums" x-text="'-' + mov.qty"></span>
                                        <span x-show="!(mov.type === 'OUT' || mov.type === 'Ajuste-')" class="text-slate-300">-</span>
                                    </td>
                                    <td class="px-2 py-3 text-center font-black text-slate-900 text-[11px] tabular-nums" x-text="mov.balance"></td>
                                    <td class="px-2 py-3 text-right">
                                        <span class="text-slate-600 font-bold text-[11px] tabular-nums" x-text="mov.unit_cost > 0 ? 'S/ ' + parseFloat(mov.unit_cost).toFixed(2) : '-'"></span>
                                    </td>
                                    <td class="px-2 py-3 text-right bg-[#fffbeb]/10">
                                        <span class="text-amber-700 font-bold text-[11px] tabular-nums" x-text="'S/ ' + parseFloat(mov.avg_cost || 0).toFixed(2)"></span>
                                    </td>
                                    <td class="align-middle whitespace-nowrap px-4 py-3 text-right bg-[#fffbeb]/20 border-l border-amber-100/30">
                                        <span class="text-amber-900 font-black text-[11px] tabular-nums" x-text="'S/ ' + parseFloat(mov.total_valuation || 0).toLocaleString('es-PE', {minimumFractionDigits: 2})"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Totals Row (Senior Rehaul) -->
                <div class="px-10 py-8 bg-[#fffbeb]/20 border-t border-amber-100/30">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-10">
                        <div class="space-y-1">
                            <span class="text-[12px] font-bold text-gray-700 uppercase">RESUMEN DEL PERÍODO</span>
                            <p class="text-[11px] text-slate-400 mt-1 font-medium uppercase">Totales calculados según filtros aplicados</p>
                        </div>

                        <div class="flex-1 flex items-center justify-end gap-12">
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-gray-700 uppercase mb-1">Entradas</span>
                                <span class="text-[11px] font-black text-[#15803d]" x-text="'+' + (kardexData.total_entries || 0)"></span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-gray-700 uppercase mb-1">Salidas</span>
                                <span class="text-[11px] font-black text-[#ef4444]" x-text="'-' + (kardexData.total_exits || 0)"></span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-gray-700 uppercase mb-1">Stock Final</span>
                                <span class="text-[11px] font-black text-slate-900" x-text="kardexData.final_balance || 0"></span>
                            </div>
                            <div class="h-10 w-px bg-amber-200/50 hidden md:block"></div>
                            <div class="flex flex-col items-end">
                                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-widest mb-1">Valorización Total</span>
                                <span class="text-[11px] font-black text-amber-900 tabular-nums" x-text="'S/ ' + parseFloat(kardexData.final_valuation || 0).toLocaleString('es-PE', {minimumFractionDigits: 2})"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Pagination (At the bottom of the table card) -->
                <div class="px-6 py-4 bg-gray-50/30   border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4" x-show="kardexData.movements.length > 0">
                    <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                        MOSTRANDO
                        <span class="text-gray-600" x-text="((currentPage - 1) * itemsPerPage) + 1">1</span>
                        A
                        <span class="text-gray-600" x-text="Math.min(currentPage * itemsPerPage, kardexData.movements.length)">10</span>
                        DE
                        <span class="text-gray-600" x-text="kardexData.movements.length">100</span>
                        MOVIMIENTOS
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Anterior -->
                        <button
                            @click="currentPage > 1 ? currentPage-- : null"
                            :disabled="currentPage === 1"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                            Anterior
                        </button>

                        <div class="flex items-center gap-2">
                            <template x-for="page in totalPages" :key="page">
                                <button
                                    @click="currentPage = page"
                                    class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all"
                                    :class="currentPage === page ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white text-gray-400 border-gray-200 hover:border-gray-300 hover:text-gray-600'"
                                    x-text="page"></button>
                            </template>
                        </div>

                        <!-- Siguiente -->
                        <button
                            @click="currentPage < totalPages ? currentPage++ : null"
                            :disabled="currentPage === totalPages"
                            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                            :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed bg-slate-50' : 'bg-white hover:bg-slate-50 text-slate-700 active:scale-95 shadow-sm'">
                            Siguiente
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>
</template>