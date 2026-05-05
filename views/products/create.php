<?php
$config = [
    'mode' => 'create',
    'categories' => $categories,
    'brands' => $brands,
    'units' => $units,
    'branches' => $branches,
    'taxTypes' => $taxTypes
];
?>

<div x-data="productForm(JSON.parse($el.dataset.config))"
    data-config='<?= htmlspecialchars(json_encode($config), ENT_QUOTES, 'UTF-8') ?>'
    class="p-8 space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Nuevo Producto</h1>
            <p class="text-sm text-gray-500 font-medium">Completa la información para crear un nuevo producto</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="/Facturacion_Electronica/productos"
                class="bg-[#A30D2D] text-white hover:bg-[#A30D2D]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
                REGRESAR
            </a>
        </div>

    </div>

    <div class="max-w-[1400px] mx-auto px-4 lg:px-0">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Información Card -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-gray-100">
                    <div class="px-6 py-4  border-gray-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center text-[#A30D2D]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                        </div>
                        <h2 class="text-lg text-2xl font-bold tracking-tight">Información del Producto</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Nombre del Producto <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="product.name"
                                    @input="product.name = $event.target.value.toUpperCase()"
                                    placeholder="EJ. TECLADO MECÁNICO RGB" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                            </div>
                            <div class="relative">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 uppercase mb-2">SKU</label>
                                <div class="relative group">
                                    <input type="text" x-model="product.sku" placeholder="SKU-001" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                                    <button @click="generateSku()" type="button" class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 bg-white border border-gray-200 rounded-lg text-[10px] font-bold text-[#A30D2D] hover:bg-gray-50 transition-colors uppercase">Auto</button>
                                </div>
                            </div>
                            <div class="relative">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Código de Barras</label>
                                <div class="relative group">
                                    <input type="tel" x-model="product.barcode"
                                        @input="product.barcode = $event.target.value.replace(/\D/g, '')"
                                        @keydown="onlyNumbers($event)"
                                        inputmode="numeric"
                                        placeholder="775..." class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                                    <button @click="generateBarcode()" type="button" class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 bg-white border border-gray-200 rounded-lg text-[10px] font-bold text-[#A30D2D] hover:bg-gray-50 transition-colors uppercase">Auto</button>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="relative" x-data="{ categoryOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Categoría <span class="text-rose-500">*</span></label>
                                <button @click="categoryOpen = !categoryOpen" type="button" class="w-full h-12 border  flex items-center justify-between px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700" :class="categoryOpen ? 'ring-2 ring-[#A30D2D]/10 border-[#A30D2D]' : ''">
                                    <span x-text="selectedCategoryName"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400" :class="categoryOpen ? 'rotate-180' : ''">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div x-show="categoryOpen" @click.away="categoryOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <template x-for="cat in categories" :key="cat.id">
                                        <button @click="product.category_id = cat.id; selectedCategoryName = cat.name; categoryOpen = false; product.subcategory_id = ''; selectedSubcategoryName = 'Selecciona subcategoría'" type="button" class="w-full flex items-center justify-between px-4 py-2.5 text-sm hover:bg-gray-50" :class="product.category_id == cat.id ? 'text-[#A30D2D] font-bold bg-rose-50/30' : 'text-gray-600'">
                                            <span x-text="cat.name"></span>
                                            <svg x-show="product.category_id == cat.id" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            <div class="relative" x-data="{ subOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Subcategoría</label>
                                <button @click="subOpen = !subOpen" type="button" class="w-full h-12 border  flex items-center justify-between px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm" :disabled="!product.category_id" :class="!product.category_id ? 'opacity-50 cursor-not-allowed' : ''">
                                    <span x-text="selectedSubcategoryName"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div x-show="subOpen" @click.away="subOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <template x-for="sub in currentSubcategories" :key="sub.id">
                                        <button @click="product.subcategory_id = sub.id; selectedSubcategoryName = sub.name; subOpen = false" type="button" class="w-full flex items-center justify-between px-4 py-2.5 text-sm hover:bg-gray-50" :class="product.subcategory_id == sub.id ? 'text-[#A30D2D] font-bold bg-rose-50/30' : 'text-gray-600'">
                                            <span x-text="sub.name"></span>
                                            <svg x-show="product.subcategory_id == sub.id" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </button>
                                    </template>
                                    <div x-show="currentSubcategories.length === 0" class="px-4 py-3 text-xs text-gray-400 text-center italic">Sin subcategorías</div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="relative" x-data="{ brandOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Marca</label>
                                <button @click="brandOpen = !brandOpen" type="button" class="w-full h-12 border  flex items-center justify-between px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm">
                                    <span x-text="selectedBrandName"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div x-show="brandOpen" @click.away="brandOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <button @click="product.brand_id = ''; selectedBrandName = 'Sin marca'; brandOpen = false" class="w-full px-4 py-2 text-sm hover:bg-gray-50 text-left">Sin marca</button>
                                    <template x-for="b in brands" :key="b.id">
                                        <button @click="product.brand_id = b.id; selectedBrandName = b.name; brandOpen = false" type="button" class="w-full flex items-center justify-between px-4 py-2.5 text-sm hover:bg-gray-50" :class="product.brand_id == b.id ? 'text-[#A30D2D] font-bold bg-rose-50/30' : 'text-gray-600'">
                                            <span x-text="b.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            <div class="relative" x-data="{ unitOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Unidad de Medida</label>
                                <button @click="unitOpen = !unitOpen" type="button" class="w-full h-12 border  flex items-center justify-between px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm">
                                    <span x-text="selectedUnitName"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div x-show="unitOpen" @click.away="unitOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <template x-for="u in units" :key="u.id">
                                        <button @click="product.unit = u.id; selectedUnitName = u.name; unitOpen = false" type="button" class="w-full flex items-center justify-between px-4 py-2.5 text-sm hover:bg-gray-50" :class="product.unit == u.id ? 'text-[#A30D2D] font-bold bg-rose-50/30' : 'text-gray-600'">
                                            <span x-text="u.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Precios y Stock Card -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-gray-100">
                    <div class="px-6 py-4  border-gray-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v20" />
                                <path d="m17 5-5-3-5 3" />
                                <path d="m17 19-5 3-5-3" />
                                <path d="M2 12h20" />
                                <path d="m5 7-3 5 3 5" />
                                <path d="m19 7 3 5-3 5" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg text-2xl font-bold tracking-tight">Precios y Stock</h2>
                            <p class="text-[11px] text-gray-500 font-medium">Configura por cada ubicación</p>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="bg-white shadow-sm border border-gray-100 p-6">
                            <!-- Tabs & Toggle Header -->
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex gap-2 p-1 bg-white border border-gray-100 rounded-2xl">
                                    <template x-for="branch in branches" :key="branch.id">
                                        <button @click="activeBranchTab = branch.id" type="button" class="px-5 py-2 text-xs font-bold transition-all rounded-xl" :class="activeBranchTab == branch.id ? 'bg-white text-gray-900 shadow-sm border border-gray-100/50' : 'text-gray-400 hover:text-gray-600'" x-text="branch.name"></button>
                                    </template>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="block text-[11px] font-bold text-gray-700 uppercase">En oferta</span>
                                    <template x-for="branch in branches" :key="'toggle-'+branch.id">
                                        <div x-show="activeBranchTab == branch.id">
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" x-model="product.prices[branch.id].in_offer" class="sr-only peer">
                                                <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-[#A30D2D] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                            </label>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Fields Row -->
                            <template x-for="branch in branches" :key="'fields-'+branch.id">
                                <div x-show="activeBranchTab == branch.id" class="grid grid-cols-2 md:grid-cols-5 gap-4">
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Costo</label>
                                        <div class="relative group">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-gray-400">S/</span>
                                            <input type="number" step="0.01" x-model="product.prices[branch.id].cost" class="w-full h-12 border  pl-8 pr-10 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:border-[#A30D2D] outline-none transition-all">
                                            <!-- Stepper Icon Mockup -->
                                            <div class="absolute right-3 top-1/2 -translate-y-1/2 flex flex-col text-gray-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m18 15-6-6-6 6" />
                                                </svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m6 9 6 6 6-6" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Regular</label>
                                        <div class="relative group">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-gray-400">S/</span>
                                            <input type="number" step="0.01" x-model="product.prices[branch.id].price_regular" class="w-full h-12 border  pl-8 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:border-[#A30D2D] outline-none transition-all">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Oferta</label>
                                        <div class="relative group">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-gray-400">S/</span>
                                            <input type="number" step="0.01" x-model="product.prices[branch.id].price_offer" :disabled="!product.prices[branch.id].in_offer" class="w-full h-12 border  pl-8 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:border-[#A30D2D] outline-none transition-all disabled:opacity-50 disabled:bg-gray-50">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Stock Inicial</label>
                                        <input type="number" x-model="product.prices[branch.id].stock" class="w-full h-12 border  pl-8 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:border-[#A30D2D] outline-none transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Stock Mín.</label>
                                        <input type="number" x-model="product.prices[branch.id].min_stock" class="w-full h-12 border  pl-8 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:border-[#A30D2D] outline-none transition-all">
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Imágenes del Producto Card -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4  border-gray-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                <circle cx="9" cy="9" r="2" />
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg text-2xl font-bold tracking-tight">Imágenes del Producto</h2>
                            <p class="text-[11px] text-gray-500 font-medium">Formatos: JPG, PNG, WebP (máx. 5MB)</p>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Principal -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-4">Imagen Principal</label>
                                <input type="file" x-ref="principalInput" @change="handleFileSelect($event, 'principal')" accept="image/*" class="hidden">

                                <div @click="triggerUpload('principal')" class="relative aspect-square rounded-2xl border-2 border-dashed border-gray-200 hover:border-[#A30D2D] bg-gray-50 flex items-center justify-center overflow-hidden transition-all group cursor-pointer shadow-sm border border-gray-100">
                                    <template x-if="!product.imagePrincipalPreview">
                                        <div class="text-center group-hover:scale-110 transition-transform duration-300">
                                            <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center mx-auto mb-3 text-gray-400 group-hover:text-[#A30D2D]">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                    <polyline points="17 8 12 3 7 8" />
                                                    <line x1="12" x2="12" y1="3" y2="15" />
                                                </svg>
                                            </div>
                                            <span class="text-[10px] font-black text-gray-400 group-hover:text-gray-600 uppercase tracking-widest">Subir Imagen</span>
                                        </div>
                                    </template>

                                    <template x-if="product.imagePrincipalPreview">
                                        <div class="w-full h-full relative group/preview">
                                            <img :src="product.imagePrincipalPreview" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/preview:opacity-100 transition-opacity flex items-center justify-center">
                                                <button @click.stop="removeImage('principal')" type="button" class="w-10 h-10 rounded-full bg-white text-red-600 shadow-lg flex items-center justify-center hover:scale-110 transition-transform">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 6h18" />
                                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                        <line x1="10" x2="10" y1="11" y2="17" />
                                                        <line x1="14" x2="14" y1="11" y2="17" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Secundaria -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-4">Imagen Secundaria</label>
                                <input type="file" x-ref="secundariaInput" @change="handleFileSelect($event, 'secundaria')" accept="image/*" class="hidden">

                                <div @click="triggerUpload('secundaria')" class="relative aspect-square rounded-2xl border-2 border-dashed border-gray-200 hover:border-[#A30D2D] bg-gray-50 flex items-center justify-center overflow-hidden transition-all group cursor-pointer shadow-sm border border-gray-100">
                                    <template x-if="!product.imageSecundariaPreview">
                                        <div class="text-center group-hover:scale-110 transition-transform duration-300">
                                            <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center mx-auto mb-3 text-gray-400 group-hover:text-[#A30D2D]">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                    <polyline points="17 8 12 3 7 8" />
                                                    <line x1="12" x2="12" y1="3" y2="15" />
                                                </svg>
                                            </div>
                                            <span class="text-[10px] font-black text-gray-400 group-hover:text-gray-600 uppercase tracking-widest">Subir Imagen</span>
                                        </div>
                                    </template>

                                    <template x-if="product.imageSecundariaPreview">
                                        <div class="w-full h-full relative group/preview">
                                            <img :src="product.imageSecundariaPreview" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/preview:opacity-100 transition-opacity flex items-center justify-center">
                                                <button @click.stop="removeImage('secundaria')" type="button" class="w-10 h-10 rounded-full bg-white text-red-600 shadow-lg flex items-center justify-center hover:scale-110 transition-transform">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 6h18" />
                                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                        <line x1="10" x2="10" y1="11" y2="17" />
                                                        <line x1="14" x2="14" y1="11" y2="17" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Configuración Card -->
                <!-- Configuración Card -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-gray-100">
                    <div class="px-6 py-4  border-gray-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-800">Configuración</h2>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Estado y visibilidad</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-white shadow-sm border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-400 group-hover:text-[#A30D2D] transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-800 uppercase">Visible en tienda</p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase">Mostrar en el e-commerce</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="product.is_visible" class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:bg-[#A30D2D] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full shadow-inner"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-white shadow-sm border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-400 group-hover:text-[#A30D2D] transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-800 uppercase">Producto destacado</p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase">Mostrar en inicio</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="product.is_featured" class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:bg-[#A30D2D] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full shadow-inner"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-white border border-amber-200/50 group transition-all hover:bg-amber-50/30">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-amber-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-amber-900 uppercase">Es producto complementario</p>
                                    <p class="text-[9px] text-amber-600/80 font-bold uppercase tracking-tight">Este producto es un extra (chocolates, globos, etc.)</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="product.is_complementary" class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:bg-[#A30D2D] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full shadow-inner"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Tributación Card -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 border border-gray-100">
                    <div class="px-6 py-4  border-gray-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                                <path d="M9 15h6" />
                                <path d="M9 11h6" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg text-2xl font-bold tracking-tight">Tributación</h2>
                            <p class="text-[11px] text-gray-500 font-medium">Configuración de IGV</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-white shadow-sm border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-400 group-hover:text-[#A30D2D] transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="12" y1="2" x2="12" y2="22" />
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-800 uppercase">Afecto a IGV</p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase">Producto gravable</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="product.has_tax" class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:bg-[#A30D2D] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full shadow-inner"></div>
                            </label>
                        </div>

                        <div class="space-y-4" x-show="product.has_tax" x-transition>
                            <div class="relative" x-data="{ taxOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Tipo de Afectación</label>
                                <button @click="taxOpen = !taxOpen" type="button" class="w-full h-12 border  flex items-center justify-between px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-[11px] text-left">
                                    <span x-text="selectedTaxName"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform" :class="taxOpen ? 'rotate-180' : ''">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div x-show="taxOpen" @click.away="taxOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <template x-for="tax in taxTypes" :key="tax.id">
                                        <button @click="product.tax_type_id = tax.id; selectedTaxName = tax.name; taxOpen = false" type="button" class="w-full px-4 py-2.5 text-[10px] hover:bg-rose-50 hover:text-[#A30D2D] text-left border-b border-gray-50 last:border-0 transition-colors" x-text="tax.name"></button>
                                    </template>
                                </div>
                            </div>

                            <div>
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Tasa IGV (%)</label>
                                <input type="number" x-model="product.tax_rate" class="w-full h-12 border  px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] outline-none transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Static Action Buttons -->
                <div class="mt-8 flex flex-col gap-3 pb-10 px-0">
                    <button @click="submitForm()" :disabled="loading" class="w-full bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-bold uppercase tracking-[0.2em] shadow-xl shadow-red-900/20 transition-all flex items-center justify-center gap-3 active:scale-[0.98]">
                        <template x-if="!loading">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                                <polyline points="7 3 7 8 15 8" />
                            </svg>
                        </template>
                        <template x-if="loading">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l1-2.647z"></path>
                            </svg>
                        </template>
                        <span x-text="loading ? 'Guardando...' : 'Crear Producto'"></span>
                    </button>
                    <a href="/Facturacion_Electronica/productos" class="w-full bg-[#F59E0B] text-white hover:bg-[#D97706] rounded-xl px-6 py-3 text-xs font-bold uppercase tracking-[0.2em] shadow-xl shadow-amber-500/20 transition-all flex items-center justify-center gap-3 active:scale-[0.98]">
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
