<?php
$config = [
    'mode' => 'edit',
    'product' => $product,
    'categories' => $categories,
    'brands' => $brands,
    'units' => $units,
    'branches' => $branches,
    'taxTypes' => $taxTypes
];
?>

<div x-data="productForm(JSON.parse($el.dataset.config))"
    data-config='<?= htmlspecialchars(json_encode($config), ENT_QUOTES, 'UTF-8') ?>'
    class="min-h-screen bg-white">

    <!-- Header -->
    <div class="bg-white px-6 py-8 mb-2">
        <div class="max-w-[1400px] mx-auto">
            <h1 class="text-2xl font-bold tracking-tight">Editar Producto</h1>
            <p class="text-sm text-gray-500 font-medium tracking-tigh">Modifica la información del producto seleccionado</p>
        </div>


    </div>

    <div class="max-w-[1400px] mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Información Card -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                    <div class="px-6 py-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                <path d="m15 5 4 4" />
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
                                    class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] outline-none transition-all">
                            </div>
                            <div class="relative">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">SKU</label>
                                <input type="text" x-model="product.sku" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] outline-none transition-all uppercase">
                            </div>
                            <div class="relative">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Código de Barras</label>
                                <input type="tel" x-model="product.barcode"
                                    @input="product.barcode = $event.target.value.replace(/\D/g, '')"
                                    @keydown="onlyNumbers($event)"
                                    inputmode="numeric"
                                    class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] outline-none transition-all">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="relative" x-data="{ categoryOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Categoría <span class="text-rose-500">*</span></label>
                                <button @click="categoryOpen = !categoryOpen" type="button" class="w-full flex items-center justify-between px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700">
                                    <span x-text="selectedCategoryName"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400" :class="categoryOpen ? 'rotate-180' : ''">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div x-show="categoryOpen" @click.away="categoryOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <template x-for="cat in categories" :key="cat.id">
                                        <button @click="product.category_id = cat.id; selectedCategoryName = cat.name; categoryOpen = false" type="button" class="w-full px-4 py-2.5 text-sm hover:bg-gray-50 text-left" x-text="cat.name"></button>
                                    </template>
                                </div>
                            </div>
                            <div class="relative" x-data="{ brandOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Marca</label>
                                <button @click="brandOpen = !brandOpen" type="button" class="w-full flex items-center justify-between px-4 py-2.5 bg-white border border-gray-100 rounded-xl text-sm shadow-sm">
                                    <span x-text="selectedBrandName"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400" :class="brandOpen ? 'rotate-180' : ''">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div x-show="brandOpen" @click.away="brandOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <button @click="product.brand_id = ''; selectedBrandName = 'Sin marca'; brandOpen = false" class="w-full px-4 py-2 text-sm hover:bg-gray-50 text-left italic text-gray-400">Sin marca</button>
                                    <template x-for="b in brands" :key="b.id">
                                        <button @click="product.brand_id = b.id; selectedBrandName = b.name; brandOpen = false" type="button" class="w-full px-4 py-2.5 text-sm hover:bg-gray-50 text-left" x-text="b.name"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="relative" x-data="{ unitOpen: false }">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Unidad de Medida</label>
                                <button @click="unitOpen = !unitOpen" type="button" class="w-full flex items-center justify-between px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm">
                                    <span x-text="selectedUnitName"></span>
                                </button>
                                <div x-show="unitOpen" @click.away="unitOpen = false" x-transition class="absolute left-0 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                                    <template x-for="u in units" :key="u.id">
                                        <button @click="product.unit = u.id; selectedUnitName = u.name; unitOpen = false" type="button" class="w-full px-4 py-2.5 text-sm hover:bg-gray-50 text-left" x-text="u.name"></button>
                                    </template>
                                </div>
                            </div>
                            <div class="relative">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Estado de Tributación</label>
                                <div class="flex items-center gap-4 mt-2 px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl">
                                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest" x-text="product.has_tax ? 'Gravado (Afecto)' : 'Exonerado/Inafecto'"></span>
                                    <label class="relative inline-flex items-center cursor-pointer ml-auto">
                                        <input type="checkbox" x-model="product.has_tax" class="sr-only peer">
                                        <div class="w-10 h-5 bg-gray-300 rounded-full peer peer-checked:bg-[#A30D2D] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full shadow-inner"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Precios y Stock Card -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                    <div class="px-6 py-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v20" />
                                <path d="M2 12h20" />
                            </svg>
                        </div>
                        <h2 class="text-lg text-2xl font-bold tracking-tight">Precios y Stock</h2>
                    </div>

                    <div class="p-6">
                        <div class="flex gap-2 p-1 bg-gray-50 rounded-2xl mb-6 w-fit">
                            <template x-for="branch in branches" :key="branch.id">
                                <button @click="activeBranchTab = branch.id" type="button" class="px-5 py-2 text-xs font-bold rounded-xl transition-all" :class="activeBranchTab == branch.id ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600'" x-text="branch.name"></button>
                            </template>
                        </div>

                        <template x-for="branch in branches" :key="'edit-'+branch.id">
                            <div x-show="activeBranchTab == branch.id" class="grid grid-cols-2 md:grid-cols-5 gap-4">
                                <div>
                                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Costo</label>
                                    <input type="number" step="0.01" x-model="product.prices[branch.id].cost" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700">
                                </div>
                                <div>
                                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Regular</label>
                                    <input type="number" step="0.01" x-model="product.prices[branch.id].price_regular" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700">
                                </div>
                                <div>
                                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Oferta</label>
                                    <input type="number" step="0.01" x-model="product.prices[branch.id].price_offer" :disabled="!product.prices[branch.id].in_offer" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 disabled:opacity-50">
                                </div>
                                <div>
                                    <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-2">Existencias</label>
                                    <input type="number" x-model="product.prices[branch.id].stock" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700">
                                </div>
                                <div class="flex items-center gap-4 mt-6">
                                    <span class="text-[11px] font-bold text-gray-500 uppercase">En oferta</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="product.prices[branch.id].in_offer" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-[#A30D2D] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                    </label>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Imágenes -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-4">Imagen Principal</label>
                                <input type="file" x-ref="principalInput" @change="handleFileSelect($event, 'principal')" accept="image/*" class="hidden">
                                <div @click="triggerUpload('principal')" class="relative aspect-square rounded-2xl border-2 border-dashed border-gray-200 hover:border-[#A30D2D] bg-gray-50 cursor-pointer flex items-center justify-center overflow-hidden transition-all group">
                                    <template x-if="!product.imagePrincipalPreview">
                                        <div class="flex flex-col items-center gap-2 text-gray-400 group-hover:text-[#A30D2D]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            </svg>
                                            <span class="text-xs font-bold uppercase tracking-wider">Subir</span>
                                        </div>
                                    </template>
                                    <template x-if="product.imagePrincipalPreview">
                                        <div class="relative w-full h-full">
                                            <img :src="product.imagePrincipalPreview" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                <span class="text-white text-xs font-bold uppercase">Cambiar</span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <div>
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-4">Imagen Secundaria</label>
                                <input type="file" x-ref="secundariaInput" @change="handleFileSelect($event, 'secundaria')" accept="image/*" class="hidden">
                                <div @click="triggerUpload('secundaria')" class="relative aspect-square rounded-2xl border-2 border-dashed border-gray-200 hover:border-[#A30D2D] bg-gray-50 cursor-pointer flex items-center justify-center overflow-hidden transition-all group">
                                    <template x-if="!product.imageSecundariaPreview">
                                        <div class="flex flex-col items-center gap-2 text-gray-400 group-hover:text-[#A30D2D]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            </svg>
                                            <span class="text-xs font-bold uppercase tracking-wider">Subir</span>
                                        </div>
                                    </template>
                                    <template x-if="product.imageSecundariaPreview">
                                        <div class="relative w-full h-full">
                                            <img :src="product.imageSecundariaPreview" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                <span class="text-white text-xs font-bold uppercase">Cambiar</span>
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
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-6 space-y-4">
                    <h2 class="text-sm font-bold text-gray-800 uppercase mb-4">Configuración</h2>

                    <div class="flex items-center justify-between group cursor-pointer" @click="product.is_visible = !product.is_visible">
                        <span class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 group-hover:text-gray-900 transition-colors">Visible</span>
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center transition-all border-2" :class="product.is_visible ? 'bg-[#A30D2D] border-[#A30D2D] text-white shadow-lg' : 'bg-white border-gray-200 text-transparent hover:border-[#A30D2D]/30'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between group cursor-pointer" @click="product.is_featured = !product.is_featured">
                        <span class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 group-hover:text-gray-900 transition-colors">Destacado</span>
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center transition-all border-2" :class="product.is_featured ? 'bg-[#A30D2D] border-[#A30D2D] text-white shadow-lg' : 'bg-white border-gray-200 text-transparent hover:border-[#A30D2D]/30'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3">
                    <button @click="submitForm()" :disabled="loading" class="w-full bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-bold uppercase tracking-[0.2em] shadow-xl shadow-red-900/20 transition-all flex items-center justify-center gap-3 active:scale-[0.98]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <svg x-show="loading" class="animate-spin" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                        </svg>
                        <span x-text="loading ? 'Guardando...' : 'Guardar Cambios'"></span>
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
</div>
