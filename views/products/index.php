<?php
$productListData = [
    'filters' => $filters,
    'pagination' => $pagination,
    'allProducts' => $allProducts
];
?>
<div x-data="productList(<?= htmlspecialchars(json_encode($productListData)) ?>)">
    <div class="p-8 space-y-6 no-print">
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Productos</h1>
                <p class="text-sm text-gray-500 font-medium">Gestiona el catálogo de productos de tu tienda</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <button @click="showBarcodeModal = true" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 5v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2z" />
                        <path d="M7 7h1" />
                        <path d="M7 12h1" />
                        <path d="M7 17h1" />
                        <path d="M11 7h2" />
                        <path d="M11 12h2" />
                        <path d="M11 17h2" />
                        <path d="M16 7h1" />
                        <path d="M16 12h1" />
                        <path d="M16 17h1" />
                    </svg>
                    Códigos de Barras / QR
                </button>
                <a href="/Facturacion_Electronica/productos/nuevo" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14" />
                        <path d="M5 12h14" />
                    </svg>
                    Nuevo Producto
                </a>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Total -->
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Total Productos</span>
                    <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                            <polyline points="3.29 7 12 12 20.71 7" />
                            <line x1="12" x2="12" y1="22" y2="12" />
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950"><?= $pagination['total_records'] ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1">REGISTRADOS EN CATÁLOGO</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Padre -->
            <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Visibles</span>
                    <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950"><?= number_format($metrics['visible']) ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1">DISPONIBLES EN TIENDA</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Sub -->
            <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Destacados</span>
                    <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950"><?= number_format($metrics['featured']) ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1">PRODUCTOS EN VITRINA</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Productos -->
            <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Stock Bajo</span>
                    <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                            <line x1="12" x2="12" y1="9" y2="13" />
                            <line x1="12" x2="12.01" y1="17" y2="17" />
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950"><?= number_format($metrics['low_stock']) ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1">REPONER PRONTO</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>
        </div>


        <!-- Catalog Table -->
        <div x-show="!loading" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden relative no-print">
            <div class="p-6  border-gray-50 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="p-4">
                        <h2 class="text-base sm:text-lg font-semibold">Catálogo de Productos</h2>
                        <p class="text-[13px] text-gray-400 font-medium"><?= $pagination['total_records'] ?> productos encontrados</p>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row items-center gap-4">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                        <input type="text" x-model="searchText" @input.debounce.300ms="fetchResults(1)" class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300" placeholder="Buscar por nombre, SKU o código de barras...">
                    </div>
                    <div class="relative min-w-[220px]" x-data="{ categoryOpen: false }">
                        <button @click="categoryOpen = !categoryOpen"
                            class="w-full flex items-center justify-between px-5 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 hover:bg-gray-50 transition-all shadow-sm active:scale-[0.98]">
                            <span x-text="selectedCategory === 'Todas' ? 'Todas las categorías' : selectedCategory"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform duration-200" :class="categoryOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <!-- Custom Dropdown Menu -->
                        <div x-show="categoryOpen"
                            @click.away="categoryOpen = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-full min-w-[240px] bg-white border border-gray-100 rounded-2xl shadow-xl z-20 overflow-hidden py-1">

                            <button @click="selectedCategory = 'Todas'; categoryOpen = false; fetchResults(1)"
                                class="w-full flex items-center justify-between px-4 py-3 text-[13px] font-bold transition-colors text-left"
                                :class="selectedCategory === 'Todas' ? 'bg-gray-50 text-[#A30D2D]' : 'text-gray-600 hover:bg-gray-50'">
                                Todas las categorías
                                <svg x-show="selectedCategory === 'Todas'" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-[#A30D2D]">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </button>

                            <?php foreach ($categories as $cat): ?>
                                <button @click="selectedCategory = '<?= htmlspecialchars($cat['name']) ?>'; categoryOpen = false; fetchResults(1)"
                                    class="w-full flex items-center justify-between px-4 py-3 text-[13px] font-bold transition-colors text-left  border-gray-50"
                                    :class="selectedCategory === '<?= htmlspecialchars($cat['name']) ?>' ? 'bg-gray-50 text-[#A30D2D]' : 'text-gray-600 hover:bg-gray-50'">
                                    <?= htmlspecialchars($cat['name']) ?>
                                    <svg x-show="selectedCategory === '<?= htmlspecialchars($cat['name']) ?>'" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-[#A30D2D]">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div id="product-table-container">
                <?php $this->renderPartial('products/_table', $data); ?>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="py-24 flex flex-col items-center justify-center no-print">
            <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando productos...</p>
        </div>
    </div>

    <!-- Barcode / QR Modal Overlay -->
    <div x-show="showBarcodeModal"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[100] grid place-items-center p-4 bg-black/40 backdrop-blur-sm no-print"
        style="display: none;">

        <div @click.away="showBarcodeModal = false"
            x-show="showBarcodeModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-8 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

            <!-- Modal Header -->
            <div class="p-6 pb-4 flex items-start justify-between border-b border-gray-50 no-print">
                <div class="space-y-0.5">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-900 border border-gray-100">
                            <svg x-show="barcodeTab === 'barras'" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 5v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2z" />
                                <path d="M7 7h1" />
                                <path d="M7 12h1" />
                                <path d="M7 17h1" />
                            </svg>
                            <svg x-show="barcodeTab === 'qr'" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                <rect width="5" height="5" x="3" y="3" rx="1" />
                                <rect width="5" height="5" x="16" y="3" rx="1" />
                                <rect width="5" height="5" x="3" y="16" rx="1" />
                            </svg>
                        </div>
                        <h2 class="text-lg font-bold text-gray-900" x-text="barcodeTab === 'barras' ? 'Imprimir Etiquetas' : 'Códigos QR'"></h2>
                    </div>
                </div>
                <button @click="showBarcodeModal = false" class="p-1.5 hover:bg-gray-100 rounded-lg transition-colors text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 overflow-y-auto" id="barcode-print-area">
                <div class="flex flex-col md:flex-row gap-6 mb-8 items-end no-print">
                    <div class="flex-1 space-y-2">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Buscar Producto</label>
                        <input type="text" x-model="barcodeSearch" placeholder="Filtrar por nombre o SKU..." class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-[#A30D2D]/10 outline-none transition-all">
                    </div>
                    <div class="flex gap-2 p-1 bg-gray-50 rounded-xl border border-gray-100">
                        <button @click="barcodeTab = 'barras'" :class="barcodeTab === 'barras' ? 'bg-[#A30D2D] text-white' : 'text-gray-500 hover:text-gray-900'" class="px-5 py-2 text-xs font-bold rounded-lg transition-all">Barras</button>
                        <button @click="barcodeTab = 'qr'" :class="barcodeTab === 'qr' ? 'bg-[#A30D2D] text-white' : 'text-gray-500 hover:text-gray-900'" class="px-5 py-2 text-xs font-bold rounded-lg transition-all">QR</button>
                    </div>
                    <div class="relative group">
                        <select x-model="format" class="pl-4 pr-10 py-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-bold text-gray-700 outline-none appearance-none cursor-pointer hover:bg-white transition-all">
                            <option>A4 - 30 Etiquetas</option>
                            <option>A4 - 24 Etiquetas</option>
                            <option>Ticket 80mm</option>
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                    <button @click="printBarcodes()" class="px-8 py-3 bg-gray-900 text-white rounded-xl text-[11px] font-bold uppercase tracking-widest shadow-lg shadow-gray-900/20 active:scale-95 transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 6 2 18 2 18 9" />
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                            <rect width="12" height="8" x="6" y="14" />
                        </svg>
                        Imprimir
                    </button>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 pb-4">
                    <template x-for="p in filteredBarcodeProducts" :key="p.id">
                        <div class="p-4 border border-gray-100 rounded-2xl bg-white hover:border-[#A30D2D]/20 hover:shadow-xl hover:shadow-gray-200/50 transition-all group printable-item">
                            <div class="mb-4">
                                <h4 class="text-[11px] font-black text-gray-900 truncate uppercase tracking-tight" x-text="p.name"></h4>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest" x-text="p.sku || 'SIN SKU'"></p>
                            </div>
                            <div class="aspect-video bg-gray-50 rounded-xl flex items-center justify-center p-2 mb-4 group-hover:bg-white transition-colors barcode-container">
                                <template x-if="barcodeTab === 'barras'">
                                    <div class="flex flex-col items-center gap-1 opacity-80 group-hover:opacity-100 transition-opacity">
                                        <div class="flex items-end gap-[1px] h-8">
                                            <template x-for="i in 12">
                                                <div class="flex items-end gap-[1px] h-8">
                                                    <div class="bg-black w-[2px] h-8 barcode-bar"></div>
                                                    <div class="bg-gray-200 w-[1px] h-8 barcode-space"></div>
                                                </div>
                                            </template>
                                        </div>
                                        <div class="text-[9px] font-bold tracking-[0.2em] font-mono" x-text="p.barcode || p.sku || '00000000'"></div>
                                    </div>
                                </template>
                                <template x-if="barcodeTab === 'qr'">
                                    <svg class="opacity-80 group-hover:opacity-100 transition-opacity" xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="5" height="5" x="3" y="3" rx="1" />
                                        <rect width="5" height="5" x="16" y="3" rx="1" />
                                        <rect width="5" height="5" x="3" y="16" rx="1" />
                                        <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
                                        <path d="M21 21v.01" />
                                        <path d="M12 7v3" />
                                        <path d="M7 12h3" />
                                    </svg>
                                </template>
                            </div>
                            <div class="flex items-center justify-between no-print">
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Cant:</span>
                                <div class="flex items-center gap-2">
                                    <button @click="updateBarcodeQty(p.id, -1)" class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-rose-50 hover:text-[#A30D2D] transition-colors">-</button>
                                    <span class="text-xs font-black text-gray-700" x-text="barcodeQuantities[p.id]"></span>
                                    <button @click="updateBarcodeQty(p.id, 1)" class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-rose-50 hover:text-[#A30D2D] transition-colors">+</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>