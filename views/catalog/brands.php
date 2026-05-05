<div x-data="brandsComponent(<?php echo htmlspecialchars(json_encode($brands), ENT_QUOTES, 'UTF-8'); ?>)" class="p-8 space-y-6">



    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Marcas</h1>
            <p class="text-sm text-gray-500 font-medium">Gestiona las marcas de tus productos</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="resetForm(); showAddModal = true" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" x2="12" y1="5" y2="19" />
                    <line x1="5" x2="19" y1="12" y2="12" />
                </svg>
                Nueva Marca
            </button>
        </div>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total marcas registradas -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z" />
                        <path d="M7 7h.01" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="brands.length">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1">MARCAS REGISTRADAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Marcas Activas -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Activas</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="brands.filter(b => b.status === 'Activo').length">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1">HABILITADAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Marcas Inactivas -->
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm border-b-4 border-rose-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Inactivas</span>
                <div class="h-8 w-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="15" y1="9" x2="9" y2="15" />
                        <line x1="9" y1="9" x2="15" y2="15" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="brands.filter(b => b.status !== 'Activo').length">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1">SUSPENDIDAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Productos asociados a marcas -->
        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Productos</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950" x-text="brands.reduce((acc, b) => acc + parseInt(b.products_count || 0), 0)">0</span>
                    <p class="text-[10px] text-muted-foreground mt-1">VINCULADOS A MARCAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
        <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando marcas...</p>
    </div>

    <!-- Table Section -->
    <div x-show="!loading" class="bg-white rounded-2xl border border-gray-100 shadow-lg overflow-hidden">
        <div class="p-8">
            <div>
                <h3 class="text-base sm:text-lg font-semibold">Lista de Marcas</h3>
                <p class="text-[13px] text-gray-400 font-medium">Gestiona las marcas registradas</p>
            </div>
        </div>

        <div class="overflow-x-auto px-7 pb-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="w-[25%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100 rounded-l-2xl">Marca</th>
                        <th class="w-[25%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100">Descripción</th>
                        <th class="w-[15%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100">Sitio Web</th>
                        <th class="w-[12%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100">Productos</th>
                        <th class="w-[13%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100">Estado</th>
                        <th class="w-[10%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight border-b border-slate-100 text-right rounded-r-2xl">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="brand in paginatedBrands()" :key="brand.id">
                        <tr class="hover:bg-gray-50/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 shrink-0 overflow-hidden">
                                        <template x-if="brand.logo">
                                            <img :src="brand.logo" class="w-full h-full object-contain">
                                        </template>
                                        <template x-if="!brand.logo">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z" />
                                                <path d="M7 7h.01" />
                                            </svg>
                                        </template>
                                    </div>
                                    <span class="text-[11px] font-semibold text-gray-800 uppercase" x-text="brand.name"></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-[11px] text-gray-500 line-clamp-1" x-text="brand.description || '-'"></p>
                            </td>
                            <td class="px-6 py-4">
                                <template x-if="brand.website">
                                    <a :href="brand.website" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-blue-500 hover:text-blue-700 hover:underline">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="2" y1="12" x2="22" y2="12" />
                                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                        </svg>
                                        Visitar
                                    </a>
                                </template>
                                <template x-if="!brand.website">
                                    <span class="text-gray-300">-</span>
                                </template>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[11px] font-semibold text-gray-500" x-text="(brand.products_count || 0) + ' productos'"></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-bold uppercase tracking-wide"
                                    :class="brand.status === 'Activo' ? 'bg-emerald-50/50 text-emerald-600 border-emerald-100' : 'bg-gray-50 text-gray-400 border-gray-100'">
                                    <div class="w-1.5 h-1.5 rounded-full" :class="brand.status === 'Activo' ? 'bg-emerald-500' : 'bg-gray-400'"></div>
                                    <span x-text="brand.status === 'Activo' ? 'Activa' : 'Inactiva'"></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3 text-gray-400">
                                    <button @click="editBrand(brand)" class="hover:text-blue-600 hover:scale-110 transition-all p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </button>
                                    <button @click="confirmDelete(brand)" class="hover:text-rose-600 hover:scale-110 transition-all p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Footer Resumen y Paginación -->
        <div class="p-6 bg-gray-50/50  border-gray-100 space-y-6">
            <div class="px-6 py-5 border-gray-50 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                    <p><span class="text-slate-900" x-text="brands.length"></span> marcas registradas</p>
                    <span class="text-slate-200">|</span>
                    <p><span class="text-slate-900" x-text="brands.reduce((acc, b) => acc + parseInt(b.products_count || 0), 0)"></span> productos en total</p>
                </div>

                <!-- Pagination Component -->
                <div class="flex items-center gap-2" x-show="brands.length > 0">
                    <!-- Anterior -->
                    <button @click="currentPage--" :disabled="currentPage === 1"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Anterior
                    </button>

                    <!-- Page Numbers -->
                    <template x-for="page in totalPages()" :key="page">
                        <button @click="currentPage = page"
                            class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all"
                            :class="currentPage === page ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white text-gray-400 border-gray-200 hover:border-gray-300 hover:text-gray-600'"
                            x-text="page">
                        </button>
                    </template>

                    <!-- Siguiente -->
                    <button @click="currentPage++" :disabled="currentPage === totalPages()"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        Siguiente
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Nueva/Editar Marca -->
    <div x-show="showAddModal"
        class="fixed inset-0 z-50 overflow-y-auto"
        style="display: none;"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">

        <div class="flex items-center justify-center min-h-screen p-4">
            <!-- Overlay -->
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showAddModal = false"></div>

            <!-- Modal Content -->
            <div class="relative bg-white w-full max-w-lg rounded-xl shadow-2xl"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="scale-95 translate-y-4"
                x-transition:enter-end="scale-100 translate-y-0">

                <div class="px-7 pt-5 pb-4">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-500 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z" />
                                    <path d="M7 7h.01" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800" x-text="isEditing ? 'Editar Marca' : 'Nueva Marca'"></h3>
                                <p class="text-[13px] text-gray-400 mt-1" x-text="isEditing ? 'Actualiza la información de la marca' : 'Registra una nueva marca para tus productos'"></p>
                            </div>
                        </div>
                        <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <!-- Form Content -->
                    <div class="space-y-2">
                        <!-- File Input (Hidden) -->
                        <input type="file" x-ref="logoInput" class="hidden" @change="handleLogoUpload" accept="image/*">

                        <!-- Logo Upload Section -->
                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Logo de la Marca</label>

                            <!-- Preview Area -->
                            <div class="relative group">
                                <template x-if="logoPreview">
                                    <div class="relative border-2 border-dashed border-gray-200 rounded-xl p-2 bg-gray-50/50 flex flex-col items-center justify-center min-h-[90px]">
                                        <img :src="logoPreview" class="max-h-20 object-contain rounded-lg shadow-sm">
                                        <button @click="removeLogo" class="absolute top-2 right-2 p-1.5 bg-rose-500 text-white rounded-full shadow-lg hover:bg-rose-600 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                        </button>
                                    </div>
                                </template>

                                <template x-if="!logoPreview">
                                    <div @click="triggerLogoUpload" class="border-2 border-dashed border-gray-200 rounded-xl py-2 px-4 flex flex-col items-center justify-center bg-gray-50/50 hover:bg-gray-50 transition-all cursor-pointer">
                                        <div class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 mb-1 group-hover:scale-110 transition-transform">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                <polyline points="17 8 12 3 7 8" />
                                                <line x1="12" y1="3" x2="12" y2="15" />
                                            </svg>
                                        </div>
                                        <button type="button" class="px-5 py-2 bg-[#A30D2D] text-white text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-[#8B0B26] transition-colors shadow-md">Subir logo</button>
                                        <p class="text-[10px] text-gray-400 mt-1 font-medium uppercase tracking-wider">Formatos: PNG, JPG (Máx. 2MB)</p>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Nombre <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="newBrand.name"
                                @input="newBrand.name = $event.target.value.toUpperCase()"
                                placeholder="EJ: ACER, SONY, ETC." class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                        </div>

                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Descripción</label>
                            <textarea rows="3" x-model="newBrand.description"
                                @input="newBrand.description = $event.target.value.toUpperCase()"
                                placeholder="BREVE DESCRIPCIÓN DE LA MARCA..." class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-[#A30D2D] focus:border-[#A30D2D] outline-none transition-all resize-none placeholder:text-gray-300 font-medium"></textarea>
                        </div>

                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Sitio Web (opcional)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pr-3 pointer-events-none text-gray-400 border-r border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="2" y1="12" x2="22" y2="12" />
                                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                    </svg>
                                </div>
                                <input type="url" x-model="newBrand.website" placeholder="https://ejemplo.com" class=" pl-12 pr-4 py-2.5 w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                            </div>
                        </div>

                        <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Marca Activa</p>
                                <p class="text-[11px] text-gray-400 font-medium">Habilitar esta marca para ser usada en productos</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" :checked="newBrand.status === 'Activo'" @change="newBrand.status = $event.target.checked ? 'Activo' : 'Inactivo'" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#A30D2D]"
                                    :class="newBrand.status === 'Activo' ? 'bg-[#A30D2D]' : 'bg-gray-200'"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="p-5 flex justify-end gap-3  border-gray-50">
                    <div class="flex gap-3">
                        <button @click="showAddModal = false" class="px-4 py-2 bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                            Cancelar
                        </button>
                        <button @click="submitForm" :disabled="loading" class="px-5 py-2 bg-[#900028] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                            <span x-show="!loading" class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                <span x-text="isEditing ? 'Guardar Cambios' : 'Crear Marca'"></span>
                            </span>
                            <span x-show="loading" class="flex items-center gap-2">
                                <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                                </svg>
                                Procesando...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Confirmar Eliminación -->
    <div x-show="showDeleteModal"
        class="fixed inset-0 z-[100] overflow-y-auto"
        style="display: none;"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showDeleteModal = false"></div>

            <div class="relative bg-white w-full max-w-sm rounded-2xl shadow-2xl p-6"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="scale-95 opacity-0"
                x-transition:enter-end="scale-100 opacity-100">

                <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 6 2 2h14l2-2" />
                        <path d="M19 8v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8" />
                        <path d="M10 11v6" />
                        <path d="M14 11v6" />
                        <path d="M9 19h6" />
                        <path d="M18.5 4.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar marca?</h3>
                <p class="text-sm text-gray-500 mb-6">
                    Esta acción eliminará la marca <span class="font-bold text-gray-900" x-text="brandToDelete?.name"></span>. No afectará a los productos ya asociados.
                </p>

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showDeleteModal = false" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        Cancelar
                    </button>
                    <button @click="deleteBrand" :disabled="loading" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                        <span x-show="!loading" class="flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                            </svg>
                            Eliminar
                        </span>
                        <span x-show="loading">...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>