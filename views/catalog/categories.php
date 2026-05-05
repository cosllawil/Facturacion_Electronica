<div x-data="categoriesComponent(<?php echo htmlspecialchars(json_encode($categories), ENT_QUOTES, 'UTF-8'); ?>)" class="p-8 space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Categorías</h1>
            <p class="text-sm text-gray-500 font-medium">Organiza tus productos en categorías y subcategorías</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="resetForm(); showAddModal = true" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" x2="12" y1="5" y2="19" />
                    <line x1="5" x2="19" y1="12" y2="12" />
                </svg>
                Nueva Categoría
            </button>
        </div>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H10" />
                        <path d="M20 22.5V4a2 2 0 0 0-2-2H10" />
                        <path d="M20 22.5a2.5 2.5 0 0 1-2.5 2.5H4" />
                        <path d="M10 2v17.5" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= count($categories) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">CATEGORÍAS REGISTRADAS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Padre -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Categorías Principales</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= count(array_filter($categories, fn($c) => empty($c['parent_id']))) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">NIVEL RAIZ</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Sub -->
        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Subcategorías</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z" />
                        <path d="M2 17l10 5 10-5" />
                        <path d="M2 12l10 5 10-5" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= count(array_filter($categories, fn($c) => !empty($c['parent_id']))) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">NIVELES SECUNDARIOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Productos -->
        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Productos</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m7.5 4.27 9 5.15" />
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= array_sum(array_column($categories, 'products')) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">PRODUCTOS ENLAZADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
        <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando categorías...</p>
    </div>

    <!-- Categories Table -->
    <div x-show="!loading" class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/40 border border-slate-100 overflow-hidden">
        <div class="p-8">
            <h3 class="text-base sm:text-lg font-semibold">Estructura de Categorías</h3>
            <p class="text-[13px] text-gray-400 font-medium">Visualiza y gestiona la jerarquía de categorías</p>
        </div>

        <div class="overflow-x-auto px-7 pb-6">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-y border-gray-100">
                    <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                        <th class="w-[40%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Nombre</th>
                        <th class="w-[15%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight">Slug</th>
                        <th class="w-[15%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight">Productos</th>
                        <th class="w-[15%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight">Estado</th>
                        <th class="w-[15%] px-6 py-4 text-xs font-black text-white uppercase tracking-tight text-right rounded-r-2xl">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="category in paginatedCategories()" :key="category.id">
                        <template x-if="true">
                            <template x-for="row in [
                                { ...category, isParent: true },
                                ...(expandedCategories.includes(category.id) && category.hasChildren ? category.children.map(c => ({ ...c, isParent: false })) : [])
                            ]" :key="row.id + (row.isParent ? '-p' : '-c')">
                                <tr :class="row.isParent ? 'hover:bg-gray-50/30' : 'bg-gray-50/30 hover:bg-gray-50/50'" class="transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="text-[11px] flex items-center gap-3" :class="!row.isParent ? 'pl-8' : ''">
                                            <!-- Chevron for parents -->
                                            <template x-if="row.isParent && row.hasChildren">
                                                <button @click="toggleCategory(row.id)" class="p-1 hover:bg-gray-100 rounded-lg transition-colors">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform duration-200" :class="expandedCategories.includes(row.id) ? 'rotate-90' : ''">
                                                        <path d="m9 18 6-6-6-6" />
                                                    </svg>
                                                </button>
                                            </template>

                                            <!-- Branch icon for children -->
                                            <template x-if="!row.isParent">
                                                <div class="w-6 h-6 flex items-center justify-center text-gray-300">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M9 22V12H3" />
                                                        <path d="M21 12H9" />
                                                    </svg>
                                                </div>
                                            </template>

                                            <!-- Spacer if no children -->
                                            <div x-show="row.isParent && !row.hasChildren" class="w-6"></div>

                                            <div class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                                                </svg>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span class="text-[13px] font-semibold" :class="row.isParent ? 'text-gray-800' : 'text-gray-600'" x-text="row.name"></span>
                                                <template x-if="row.isParent && row.hasChildren">
                                                    <span class="px-2 py-0.5 bg-pink-50 text-pink-500 text-[10px] font-semibold rounded-full border border-pink-100" x-text="row.children.length + ' sub'"></span>
                                                </template>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-lg"
                                            :class="row.isParent ? 'text-gray-600 bg-gray-100/80' : 'text-gray-400 bg-white border border-gray-100'"
                                            x-text="row.slug"></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl border"
                                            :class="row.isParent ? 'bg-blue-50/50 text-blue-600 border-blue-100' : 'bg-white text-gray-400 border-gray-100'">
                                            <template x-if="row.isParent">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m7.5 4.27 9 5.15" />
                                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                                    <path d="M12 22V12" />
                                                </svg>
                                            </template>
                                            <span class="text-[11px] font-semibold" x-text="row.products"></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border"
                                            :class="row.isParent ? 'bg-emerald-50/50 text-emerald-600 border-emerald-100' : 'bg-white text-emerald-500 border-emerald-50'">
                                            <template x-if="row.isParent">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </template>
                                            <span class="text-[11px] font-semibold uppercase tracking-wide" x-text="row.status"></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-3" :class="!row.isParent ? 'opacity-60 hover:opacity-100 transition-opacity' : ''">
                                            <template x-if="row.isParent">
                                                <button @click="addSubcategory(row.id)" title="Añadir Subcategoría" class="text-[#A30D2D] hover:scale-110 transition-transform p-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <line x1="12" y1="5" x2="12" y2="19" />
                                                        <line x1="5" y1="12" x2="19" y2="12" />
                                                    </svg>
                                                </button>
                                            </template>
                                            <button @click="editCategory(row)" title="Editar" class="transition-all p-1" :class="row.isParent ? 'text-gray-700 hover:text-blue-600 hover:scale-110' : 'text-gray-400 hover:text-blue-500'">
                                                <svg xmlns="http://www.w3.org/2000/svg" :width="row.isParent ? '18' : '14'" :height="row.isParent ? '18' : '14'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                            </button>
                                            <button @click="deleteCategory(row.id)" title="Desactivar" class="transition-all p-1" :class="row.isParent ? 'text-rose-500 hover:scale-110' : 'text-gray-400 hover:text-rose-500'">
                                                <svg xmlns="http://www.w3.org/2000/svg" :width="row.isParent ? '18' : '14'" :height="row.isParent ? '18' : '14'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" /><template x-if="row.isParent">
                                                        <g>
                                                            <line x1="10" y1="11" x2="10" y2="17" />
                                                            <line x1="14" y1="11" x2="14" y2="17" />
                                                        </g>
                                                    </template>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </template>
                </tbody>
            </table>

        </div>

        <div class="px-6 py-5 bg-white  border-gray-50 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                <p><span class="text-slate-900" x-text="categories.length"></span> categorías registradas</p>
                <span class="text-slate-200">|</span>
                <p><span class="text-slate-900" x-text="categories.reduce((acc, c) => acc + parseInt(c.products || 0), 0)"></span> productos en total</p>
            </div>

            <!-- Pagination Component -->
            <div class="flex items-center gap-2" x-show="categories.length > 0">
                <!-- Anterior -->
                <button @click="if(currentPage > 1) currentPage--"
                    :disabled="currentPage === 1"
                    class="px-4 py-2 bg-white border border-gray-100 rounded-xl text-sm font-semibold text-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all flex items-center gap-2 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Anterior
                </button>

                <!-- Page Numbers -->
                <div class="flex items-center gap-2">
                    <template x-for="page in totalPages()" :key="page">
                        <button @click="currentPage = page"
                            class="w-10 h-10 rounded-xl text-sm font-bold transition-all flex items-center justify-center shadow-sm"
                            :class="currentPage === page ? 'bg-[#A30D2D] text-white shadow-[0_8px_20px_-6px_rgba(163,13,45,0.4)]' : 'bg-white border border-gray-100 text-gray-400 hover:bg-gray-50'"
                            x-text="page">
                        </button>
                    </template>
                </div>

                <!-- Siguiente -->
                <button @click="if(currentPage < totalPages()) currentPage++"
                    :disabled="currentPage >= totalPages()"
                    class="px-4 py-2 bg-white border border-gray-100 rounded-xl text-sm font-semibold text-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all flex items-center gap-2 shadow-sm">
                    Siguiente
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal: Nueva Categoría -->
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

                <div class="px-7 pt-7 pb-6">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800" x-text="isEditing ? 'Editar Categoría' : (newCategory.parent_id ? 'Nueva Subcategoría' : 'Nueva Categoría')"></h3>
                            <p class="text-[13px] text-gray-400 mt-1" x-text="isEditing ? 'Modifica la información de la categoría seleccionada' : 'Crea una nueva categoría o subcategoría de productos'"></p>
                        </div>
                        <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <!-- Form Content -->
                    <div class="space-y-4">
                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Nombre <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="newCategory.name"
                                @input="newCategory.name = $event.target.value.toUpperCase()"
                                placeholder="EJ: ROSAS" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                        </div>

                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Slug <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="newCategory.slug"
                                @input="newCategory.slug = $event.target.value.toUpperCase()"
                                placeholder="EJ: ROSAS" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                            <p class="text-[10px] text-gray-400 mt-1 font-medium italic">URL amigable (solo letras, números y guiones)</p>
                        </div>

                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Descripción</label>
                            <textarea rows="3" x-model="newCategory.description"
                                @input="newCategory.description = $event.target.value.toUpperCase()"
                                placeholder="DESCRIPCIÓN DE LA CATEGORÍA..." class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-[#A30D2D] focus:border-[#A30D2D] outline-none transition-all resize-none placeholder:text-gray-300"></textarea>
                        </div>

                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase mb-2">Categoría Padre</label>
                            <div class="relative" x-on:click.away="showParentDropdown = false">
                                <!-- Trigger Button -->
                                <button @click="showParentDropdown = !showParentDropdown"
                                    type="button"
                                    class="w-full h-[48px] px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-[#A30D2D] focus:border-[#A30D2D] outline-none transition-all flex items-center justify-between font-medium text-gray-700">
                                    <span x-text="getParentName()"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transition-transform duration-200" :class="showParentDropdown ? 'rotate-180' : ''">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="showParentDropdown"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute left-0 right-0 mt-2 p-1.5 bg-white border border-gray-100 rounded-xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] z-[60] max-h-60 overflow-y-auto">

                                    <!-- Principal Option -->
                                    <div @click="newCategory.parent_id = ''; showParentDropdown = false"
                                        class="group flex items-center justify-between px-3 py-3 rounded-lg cursor-pointer transition-all"
                                        :class="!newCategory.parent_id ? 'bg-gray-50 text-gray-900 font-semibold' : 'hover:bg-gray-50/80 text-gray-600'">
                                        <span class="text-sm">Sin categoría padre (Principal)</span>
                                        <template x-if="!newCategory.parent_id">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </template>
                                    </div>

                                    <!-- Category Options -->
                                    <div class="h-px bg-gray-50 mx-2 my-1"></div>
                                    <template x-for="cat in categories.filter(c => c.id != newCategory.id)" :key="cat.id">
                                        <div @click="newCategory.parent_id = cat.id; showParentDropdown = false"
                                            class="group flex items-center justify-between px-3 py-3 rounded-lg cursor-pointer transition-all"
                                            :class="newCategory.parent_id == cat.id ? 'bg-gray-50 text-gray-900 font-semibold' : 'hover:bg-gray-50/80 text-gray-600'">
                                            <span class="text-sm" x-text="cat.name"></span>
                                            <template x-if="newCategory.parent_id == cat.id">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1.5 font-medium italic">Selecciona una categoría padre para crear una subcategoría</p>
                        </div>

                        <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">Categoría Activa</p>
                                <p class="text-[11px] text-gray-400 font-medium">Habilitar esta categoría para su uso en la tienda</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" :checked="newCategory.status === 'Activo'" @change="newCategory.status = $event.target.checked ? 'Activo' : 'Inactivo'" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#A30D2D]"
                                    :class="newCategory.status === 'Activo' ? 'bg-[#A30D2D]' : 'bg-gray-200'"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="p-5 flex justify-end gap-3  border-gray-50">
                    <button @click="showAddModal = false" class="px-5 py-2 bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        CANCELAR
                    </button>
                    <button @click="submitForm" :disabled="loading" class="px-5 py-2 bg-[#900028] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <template x-if="!loading">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6L9 17l-5-5" />
                            </svg>
                        </template>
                        <span x-show="!loading" x-text="isEditing ? 'GUARDAR CAMBIOS' : 'CREAR CATEGORÍA'"></span>
                        <span x-show="loading">Procesando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>