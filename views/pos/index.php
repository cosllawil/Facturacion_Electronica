<?php
$firstName = explode(' ', trim($currentUser['name'] ?? 'Usuario'))[0];
$firstLastName = explode(' ', trim($currentUser['last_name'] ?? ''))[0];
$shortName = trim($firstName . ' ' . $firstLastName);

$config = [
    'categories' => $categories ?? [],
    'products' => $products ?? [],
    'branch' => $branchName ?? 'Principal',
    'customer_id' => $currentUser['id'] ?? 0,
    'user_name' => $shortName ?? 'Vendedor',
    'company' => [
        'name' => !empty($company['company_name']) ? $company['company_name'] : ($branchName ?? 'Mi Negocio'),
        'ruc' => $company['ruc'] ?? '00000000000',
        'address' => $company['address'] ?? 'Calle Principal 123'
    ]
];
?>
<div x-data="posComponent(JSON.parse($el.dataset.config))"
    data-config='<?= htmlspecialchars(json_encode($config), ENT_QUOTES, 'UTF-8') ?>'
    class="flex flex-col h-[calc(100vh-60px)]" id="pos-app">

    <!-- High Fidelity Header (unified white background) -->
    <div class="sticky top-0 z-30 flex h-12 shrink-0 items-center justify-between mb-4 bg-white -mx-8 px-8 border-b border-gray-100">
        <div class="flex items-center gap-6">
            <!-- Brand Section -->
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-[#A30D2D] shadow-md shadow-[#A30D2D]/20 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.56-7.43H5.12" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-base font-bold text-gray-900 leading-none">Punto de Venta</h1>
                    <p class="text-[10px] text-gray-400 font-medium mt-0.5">Sistema de ventas</p>
                </div>
            </div>

            <!-- Store Selector -->
            <div class="flex items-center gap-2 px-3 py-1.5 bg-white border border-gray-100 rounded-lg shadow-sm cursor-pointer hover:border-gray-200 transition-all group">
                <div class="w-6 h-6 rounded bg-[#FFF1F2] flex items-center justify-center text-[#A30D2D]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-gray-700"><?= $branchName ?? 'Principal' ?></span>
                <svg class="text-gray-300 group-hover:text-gray-500 transition-colors" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Status Badges -->
            <div class="flex items-center gap-2">
                <div id="network-badge" class="flex items-center gap-1.5 px-2 py-1 bg-[#ECFDF5] text-[#059669] rounded-lg border border-[#10B981]/10 transition-colors">
                    <div id="network-dot" class="w-1.5 h-1.5 rounded-full bg-[#10B981] animate-pulse"></div>
                    <svg id="network-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12.55a11 11 0 0 1 14.08 0" />
                        <path d="M1.42 9a16 16 0 0 1 21.16 0" />
                        <path d="M8.53 16.11a6 6 0 0 1 6.95 0" />
                        <line x1="12" y1="20" x2="12.01" y2="20" />
                    </svg>
                    <span id="network-text" class="text-[10px] font-semibold uppercase tracking-tight">Conectado</span>
                </div>
                <div class="flex items-center gap-1.5 px-2 py-1 bg-gray-50 text-gray-500 rounded-lg border border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    <span class="text-[10px] font-semibold" id="current-time">--:--:--</span>
                </div>
            </div>

            <div class="h-6 w-px bg-gray-100"></div>

            <!-- User Profile -->
            <div class="flex items-center gap-2 group cursor-pointer">
                <div class="w-8 h-8 rounded-full bg-[#FFF1F2] border-2 border-white shadow-sm flex items-center justify-center text-[#A30D2D] relative group-hover:scale-105 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <div class="hidden md:block">
                    <p class="text-[11px] font-semibold text-gray-900 leading-none"><?= $shortName ?></p>
                    <p class="text-[9px] text-gray-400 font-medium mt-0.5"><?= $currentUser['role'] ?? 'Vendedor' ?></p>
                </div>
            </div>

            <button id="btn-fullscreen" onclick="toggleFullscreen()" title="Pantalla completa" class="w-8 h-8 rounded-lg bg-gray-50 text-gray-400 flex items-center justify-center hover:bg-gray-100 hover:text-gray-900 transition-colors">
                <svg id="icon-expand" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 3H5a2 2 0 0 0-2 2v3" />
                    <path d="M21 8V5a2 2 0 0 0-2-2h-3" />
                    <path d="M3 16v3a2 2 0 0 0 2 2h3" />
                    <path d="M16 21h3a2 2 0 0 0 2-2v-3" />
                </svg>
                <svg id="icon-compress" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="hidden">
                    <path d="M8 3v3a2 2 0 0 1-2 2H3" />
                    <path d="M21 8h-3a2 2 0 0 1-2-2V3" />
                    <path d="M3 16h3a2 2 0 0 1 2 2v3" />
                    <path d="M16 21v-3a2 2 0 0 1 2-2h3" />
                </svg>
            </button>
        </div>
    </div>

    <div class="flex-1 flex overflow-hidden justify-center">
        <!-- Products Section (Visually reduced to match image) -->
        <div class="w-full max-w-[850px] flex flex-col space-y-2 px-4">
            <!-- Search Bar Section -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-4 mb-2">
                <div class=" relative flex items-center gap-3">
                    <div class="flex-1 relative group">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 group-focus-within:bg-[#FFF1F2] group-focus-within:text-[#A30D2D] transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 21l-4.35-4.35" />
                                <circle cx="11" cy="11" r="8" />
                            </svg>
                        </div>
                        <input type="text" x-model="searchTerm" id="product-search" placeholder="Escanea código de barras o busca por nombre..." class="w-full h-12 pl-12 pr-24 bg-white border border-[#A30D2D]/20 rounded-lg text-sm font-medium text-gray-900 outline-none focus:border-[#A30D2D]/40 focus:ring-4 focus:ring-[#A30D2D]/5 transition-all placeholder:text-gray-400 shadow-sm">
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 flex gap-2">
                            <button onclick="openCustomerModal()" type="button" class="w-8 h-8 rounded-lg bg-[#FFF1F2] text-[#A30D2D] flex items-center justify-center hover:bg-[#A30D2D] hover:text-white transition-all shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                    <circle cx="12" cy="13" r="4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Scan Status -->
                <div class="mt-3 flex items-center gap-1.5 px-2 py-1 bg-gray-50 border border-gray-100 rounded-lg w-fit">
                    <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                        <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                        <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                        <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                    </svg>
                    <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-tight">Listo para escanear</span>
                </div>

                <!-- Banner de Producto Agregado (Nuevo) -->
                <div x-show="lastAddedProduct" 
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 -translate-y-8 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
                    class="mt-4 p-4 bg-[#F0FDF4] border border-[#DCFCE7] rounded-3xl flex items-center justify-between shadow-sm relative group overflow-hidden"
                    x-cloak>
                    
                    <!-- Decorative Background Shine -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent -translate-x-full group-hover:animate-shimmer pointer-events-none"></div>

                    <div class="flex items-center gap-4 relative z-10">
                        <!-- Product Icon -->
                        <div class="w-14 h-14 bg-white border border-[#DCFCE7] rounded-2xl flex items-center justify-center relative shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4" />
                                <polyline points="3.29 7 12 12 20.71 7" />
                                <line x1="12" y1="22" x2="12" y2="12" />
                            </svg>
                            <!-- Badge with quantity 1 -->
                            <div class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-[#10B981] text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">1</div>
                        </div>

                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 bg-[#DCFCE7] text-[#059669] text-[9px] font-black uppercase tracking-wider rounded-md">+ Agregado</span>
                            </div>
                            <h4 class="text-sm font-bold text-gray-900 leading-none uppercase" x-text="lastAddedProduct ? lastAddedProduct.name : ''"></h4>
                            <span class="text-sm font-black text-[#10B981]" x-text="lastAddedProduct ? 'S/ ' + parseFloat(lastAddedProduct.sale_price).toFixed(2) : ''"></span>
                        </div>
                    </div>

                    <button @click="lastAddedProduct = null" class="p-2 hover:bg-white/50 rounded-xl transition-all text-gray-400 hover:text-gray-600 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Categories Section -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-4 mb-2">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-7 h-7 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Categorías</h3>
                </div>
                <div class="flex items-center gap-2 overflow-x-auto pb-1 hide-scrollbar" id="category-buttons">
                    <button @click="selectedCategory = 'Todos'" :class="selectedCategory === 'Todos' ? 'bg-[#A30D2D] text-white shadow-md shadow-red-900/10' : 'bg-white border border-gray-100 text-gray-600'" class="shrink-0 px-4 py-1.5 text-[11px] font-semibold rounded-lg transition-all">Todos</button>
                    <template x-for="cat in categories" :key="cat.id">
                        <button @click="selectedCategory = cat.name"
                            :class="selectedCategory === cat.name ? 'bg-[#A30D2D] text-white shadow-md shadow-red-900/10' : 'bg-white border border-gray-100 text-gray-600'"
                            class="shrink-0 px-4 py-1.5 text-[11px] font-semibold rounded-lg hover:bg-gray-50 transition-all uppercase" x-text="cat.name"></button>
                    </template>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto grid grid-cols-2 lg:grid-cols-4 gap-3 pr-2 items-start custom-scrollbar" id="products-grid">
                <template x-for="p in filteredProducts" :key="p.id">
                    <div @click="p.stock > 0 ? addToCart(p) : null"
                        :class="p.stock <= 0 ? 'opacity-70 grayscale-[0.2] cursor-not-allowed border-gray-200 shadow-none hover:shadow-none' : 'hover:shadow-2xl hover:border-[#A30D2D]/40'"
                        class="product-item bg-white p-3 rounded-xl border border-[#A30D2D]/10 shadow-xl shadow-slate-200/50 transition-all duration-300 cursor-pointer group flex flex-col items-start gap-2">
                        <div class="w-full aspect-[4/3] bg-gray-50 rounded-lg flex items-center justify-center text-gray-300 transition-all duration-300 overflow-hidden relative"
                            :class="p.stock > 0 ? 'group-hover:bg-[#A30D2D]' : ''">

                            <!-- Premium "Agotado" Badge -->
                            <template x-if="p.stock <= 0">
                                <div class="absolute top-2 right-2 z-20 animate-in fade-in zoom-in duration-300">
                                    <span class="px-3 py-1 bg-[#FF5F5F]/90 backdrop-blur-md text-white text-[9px] font-black rounded-full shadow-lg shadow-red-500/40 border border-white/30 uppercase tracking-tight">
                                        Agotado
                                    </span>
                                </div>
                            </template>

                            <template x-if="p.image">
                                <img :src="p.image.startsWith('/') ? p.image : '/Facturacion_Electronica/public/uploads/products/' + p.image"
                                    class="w-full h-full object-cover transition-transform duration-500"
                                    :class="p.stock > 0 ? 'group-hover:scale-110' : ''"
                                    alt="Producto">
                            </template>
                            <template x-if="!p.image">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="transition-opacity duration-300 opacity-40"
                                    :class="p.stock > 0 ? 'group-hover:opacity-0' : ''">
                                    <path d="m7.5 4.27 9 5.15" />
                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                    <path d="M12 22V12" />
                                </svg>
                            </template>
                            <div x-show="p.stock > 0" class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="w-12 h-12 rounded-full bg-[#900028]/90 backdrop-blur-sm flex items-center justify-center shadow-lg shadow-red-900/30 border border-white/20 group-hover:scale-110 transition-transform duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="12" y1="5" x2="12" y2="19" />
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="w-full space-y-0 px-1">
                            <h4 class="text-[11px] font-semibold text-gray-900 uppercase tracking-tight truncate leading-tight" x-text="p.name"></h4>
                            <div class="flex items-center justify-between w-full">
                                <p class="text-[8px] font-medium text-gray-400 uppercase tracking-widest" x-text="p.sku"></p>
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md flex items-center gap-1 bg-[#900028] text-white shadow-sm shadow-[#900028]/20"
                                    :class="p.stock <= (p.min_stock || 5) ? 'ring-2 ring-orange-400' : ''">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m7.5 4.27 9 5.15" />
                                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    </svg>
                                    <span x-text="Math.max(0, p.stock || 0)"></span>
                                </span>
                            </div>
                        </div>
                        <div class="w-full px-1">
                            <span class="text-sm font-semibold text-[#A30D2D] tracking-tight leading-none">S/ <span x-text="parseFloat(p.sale_price).toFixed(2)"></span></span>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Product Count Label (At the foot) -->
            <div class="flex items-center justify-center mt-3 pb-2 px-2">
                <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest">
                    Mostrando <span class="text-gray-900" x-text="filteredProducts.length"></span> productos
                </span>
            </div>
        </div>

        <!-- Cart Section (Sidebar) -->
        <div class="w-[350px] bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-4 border-b border-gray-100 bg-white">
                <template x-if="!customer">
                    <button onclick="openCustomerSelectionModal()" class="w-full h-11 border border-dashed border-gray-300 rounded-xl flex items-center justify-center gap-2 text-gray-400 hover:border-[#A30D2D]/40 hover:text-[#A30D2D] hover:bg-[#FFF1F2]/50 transition-all group">
                        <div class="w-7 h-7 rounded-lg bg-gray-50 flex items-center justify-center group-hover:bg-[#A30D2D]/10 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <line x1="19" y1="8" x2="19" y2="14" />
                                <line x1="16" y1="11" x2="22" y2="11" />
                            </svg>
                        </div>
                        <span class="text-xs font-semibold">Seleccionar Cliente</span>
                    </button>
                </template>

                <template x-if="customer">
                    <div class="bg-[#FFF1F2]/70 rounded-2xl p-3.5 flex items-center justify-between border border-[#A30D2D]/10 shadow-sm animate-in fade-in slide-in-from-top-2 duration-300">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#A30D2D]/10 flex items-center justify-center text-[#A30D2D] border border-[#A30D2D]/5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-extrabold text-gray-900 uppercase tracking-tight" x-text="customer.name"></h4>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <rect width="20" height="14" x="2" y="5" rx="2" />
                                        <line x1="2" y1="10" x2="22" y2="10" />
                                    </svg>
                                    <p class="text-[10px] text-gray-500 font-bold uppercase" x-text="(customer.type || 'DNI') + ': ' + customer.document_number"></p>
                                </div>
                            </div>
                        </div>
                        <button @click="removeCustomer()" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-white hover:text-red-500 hover:shadow-sm transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                </template>
            </div>

            <div class="px-4 py-2.5 border-b border-gray-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 bg-gray-100 text-gray-900 rounded-lg text-[10px] font-semibold" x-text="cart.length + ' producto' + (cart.length === 1 ? '' : 's')">0 producto</span>
                    <span class="text-[10px] text-gray-400 font-medium" x-text="'(' + cart.reduce((s, i) => s + i.qty, 0) + ' unidades)'">(0 unidades)</span>
                </div>
                <button @click="emptyCart()" class="flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18" />
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                    </svg>
                    <span class="text-[11px] font-semibold">Vaciar</span>
                </button>
            </div>
            <!-- Cart Items -->
            <div class="flex-1 overflow-y-auto px-6 py-2 custom-scrollbar" id="cart-items">
                <template x-if="cart.length === 0">
                    <div class="flex flex-col items-center justify-center py-16 px-6 text-center">
                        <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-gray-300" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.56-7.43H5.12" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-900 mb-1">Carrito vacío</h3>
                        <p class="text-[11px] text-gray-400 font-medium leading-relaxed px-4">
                            Escanea o busca productos para agregarlos a la venta
                        </p>
                    </div>
                </template>
                <template x-for="(item, index) in cart" :key="item.id">
                    <div class="flex items-center gap-3 py-2.5 border-b border-gray-50 relative group">
                        <button @click="removeItem(item.id)" class="absolute -top-1 -right-1 w-6 h-6 flex items-center justify-center text-red-500 hover:text-red-700 hover:bg-red-50 rounded-full transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                        <div class="w-6 h-6 rounded-full bg-pink-100/50 text-[#A30D2D] text-[10px] font-semibold flex items-center justify-center shrink-0" x-text="index + 1"></div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-[11px] font-semibold text-gray-900 uppercase truncate mb-0.5" x-text="item.name"></h4>
                            <div class="flex items-center gap-1 text-[9px] text-gray-400 font-medium">
                                <span x-text="item.sku"></span>
                                <span>·</span>
                                <span x-text="'S/ ' + item.price.toFixed(2) + ' c/u'"></span>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <div class="flex items-center bg-gray-50 rounded-lg p-0.5">
                                    <button @click="updateQty(item.id, -1)" class="w-6 h-6 flex items-center justify-center text-gray-900 font-semibold hover:bg-white rounded transition-all text-xs">-</button>
                                    <span class="w-6 text-center text-[10px] font-semibold text-gray-900" x-text="item.qty"></span>
                                    <button @click="updateQty(item.id, 1)" class="w-6 h-6 flex items-center justify-center text-gray-900 font-semibold hover:bg-white rounded transition-all text-xs">+</button>
                                </div>
                                <span class="text-[13px] font-semibold text-[#A30D2D]" x-text="'S/ ' + (item.price * item.qty).toFixed(2)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Summary & Payment -->
            <div class="pt-2 px-6 pb-4 border-t-2 border-gray-100 bg-white mt-auto">
                <div class="space-y-2.5 mb-4">
                    <div class="flex items-center justify-between text-xs font-semibold">
                        <span class="text-[12px] font-bold text-gray-700 uppercase">Subtotal (<span x-text="cart.length"></span> items)</span>
                        <span class="text-gray-900" x-text="'S/ ' + subtotal.toFixed(2)">S/ 0.00</span>
                    </div>
                    <div class="flex items-center justify-between text-xs font-semibold">
                        <span class="text-[12px] font-bold text-gray-700 uppercase">IGV (18%)</span>
                        <span class="text-gray-900" x-text="'S/ ' + igv.toFixed(2)">S/ 0.00</span>
                    </div>
                    <div class="pt-2.5 border-t border-gray-50 flex items-end justify-between">
                        <span class="text-xs font-semibold text-gray-900 uppercase">Total</span>
                        <span class="text-xl font-semibold text-[#A30D2D] tracking-tight" x-text="'S/ ' + total.toFixed(2)">S/ 0.00</span>
                    </div>
                </div>

                <button @click="showPaymentModal = true" :disabled="cart.length === 0"
                    :class="cart.length > 0 ? 'bg-[#A30D2D] text-white shadow-lg shadow-red-900/20 hover:scale-[1.01]' : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
                    class="w-full py-4 rounded-xl font-semibold transition-all flex items-center justify-center gap-2 relative group">
                    <div class="flex flex-col items-center">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <span class="text-sm font-semibold">Cobrar</span>
                            <span class="text-sm font-semibold ml-1" x-text="'S/ ' + total.toFixed(2)">S/ 0.00</span>
                        </div>
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- PAYMENT MODAL -->
    <div x-show="showPaymentModal" x-transition.opacity id="payment-modal" 
        @click.self="showPaymentModal = false"
        class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
        <div @click.stop class="bg-white w-full max-w-4xl rounded-[2rem] shadow-2xl overflow-hidden flex flex-col max-h-[95vh]">

            <!-- Modal Header (Full Width) -->
            <div class="px-6 py-4 flex items-center justify-between border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#FFF1F2] flex items-center justify-center text-[#A30D2D]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M8 7h8" />
                            <path d="M8 11h8" />
                            <path d="M8 15h8" />
                        </svg>
                    </div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg font-bold text-gray-900 leading-tight tracking-tight">Confirmar Pago</h2>
                        <span class="text-lg font-normal text-gray-400" x-text="'- ' + cart.length + (cart.length === 1 ? ' producto' : ' productos')"></span>
                    </div>
                </div>
                <button @click="showPaymentModal = false" class="p-2 hover:bg-gray-100 rounded-full transition-colors text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Content (Two Columns) -->
            <div class="flex flex-col md:flex-row flex-1 overflow-y-auto custom-scrollbar">

                <!-- Left Column: Summary -->
                <div class="md:w-[45%] p-6 flex flex-col border-r border-gray-100">

                    <div class="border border-gray-100 rounded-[1.5rem] p-4 bg-gray-50/30 mb-6 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <h3 class="text-sm font-bold text-gray-900 leading-tight" x-text="'Productos (' + cart.length + ')'"></h3>
                        </div>

                        <div class="space-y-3 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                            <template x-for="item in cart" :key="item.id">
                                <div class="flex justify-between items-start text-xs border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                    <div class="flex flex-col flex-1 pr-4">
                                        <span class="text-gray-500 font-medium whitespace-nowrap"><span x-text="item.qty"></span>x <span class="text-gray-900 ml-1 truncate" style="max-width: 140px; display: inline-block; vertical-align: bottom;" x-text="item.name"></span></span>
                                    </div>
                                    <span class="font-bold text-gray-900" x-text="'S/ ' + (item.price * item.qty).toFixed(2)"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="bg-[#FFF1F2] p-5 rounded-[1.5rem] space-y-3">
                        <div class="flex justify-between text-[13px]">
                            <span class="text-gray-500 font-medium">Base imponible</span>
                            <span class="font-bold text-gray-900" x-text="'S/ ' + subtotal.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between text-[13px]">
                            <span class="text-gray-500 font-medium">IGV (18%)</span>
                            <span class="font-bold text-gray-900" x-text="'S/ ' + igv.toFixed(2)"></span>
                        </div>
                        <div class="pt-3 flex justify-between items-center">
                            <p class="text-base font-bold text-gray-900 tracking-tight">Total a pagar</p>
                            <span class="text-2xl font-black text-[#A30D2D]" x-text="'S/ ' + total.toFixed(2)"></span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Payment Form -->
                <div class="md:w-[55%] p-6 space-y-6">

                    <!-- Tipo de Comprobante -->
                    <div>
                        <label class="block text-[13px] font-bold text-gray-900 mb-3">Tipo de Comprobante</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="cursor-pointer relative group">
                                <input type="radio" x-model="voucherType" value="BOLETA" class="hidden peer">
                                <div class="py-3 px-4 border border-gray-200 rounded-2xl flex items-center justify-center gap-2 peer-checked:border-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all">
                                    <span class="w-3 h-3 rounded-full border border-gray-300 peer-checked:border-[3px] peer-checked:border-[#A30D2D] flex items-center justify-center bg-white transition-all flex-shrink-0"></span>
                                    <svg class="text-gray-500 peer-checked:text-[#A30D2D] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                        <polyline points="14 2 14 8 20 8" />
                                    </svg>
                                    <span class="text-xs font-bold text-gray-700 peer-checked:text-gray-900 tracking-tight truncate">Boleta</span>
                                </div>
                            </label>
                            <label class="cursor-pointer relative">
                                <input type="radio" x-model="voucherType" value="NOTA" class="hidden peer">
                                <div class="py-3 px-4 border border-gray-200 rounded-2xl flex items-center justify-center gap-2 peer-checked:border-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all">
                                    <span class="w-3 h-3 rounded-full border border-gray-300 peer-checked:border-[3px] peer-checked:border-[#A30D2D] bg-white transition-all flex-shrink-0"></span>
                                    <svg class="text-gray-500 peer-checked:text-[#A30D2D] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                    </svg>
                                    <span class="text-xs font-bold text-gray-700 peer-checked:text-gray-900 tracking-tight truncate">N. Venta</span>
                                </div>
                            </label>
                            <label class="cursor-pointer relative group">
                                <input type="radio" x-model="voucherType" value="FACTURA" class="hidden peer">
                                <div class="py-3 px-4 border border-gray-200 rounded-2xl flex items-center justify-center gap-2 peer-checked:border-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all">
                                    <span class="w-3 h-3 rounded-full border border-gray-300 peer-checked:border-[3px] peer-checked:border-[#A30D2D] bg-white transition-all flex-shrink-0"></span>
                                    <svg class="text-gray-500 peer-checked:text-[#A30D2D] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="20" height="14" x="2" y="5" rx="2" />
                                        <line x1="2" y1="10" x2="22" y2="10" />
                                    </svg>
                                    <span class="text-xs font-bold text-gray-700 peer-checked:text-gray-900 tracking-tight truncate">Factura</span>
                                </div>
                            </label>
                        </div>
                        <p class="text-[10px] text-gray-400 font-medium mt-2 ml-1" x-show="voucherType !== 'FACTURA'">Para factura, agrega un cliente con RUC</p>
                    </div>

                    <!-- Método de Pago -->
                    <div>
                        <label class="block text-[13px] font-bold text-gray-900 mb-3">Método de Pago</label>
                        <div class="grid grid-cols-5 gap-2">
                            <!-- Efectivo -->
                            <label class="cursor-pointer">
                                <input type="radio" x-model="payment.method" value="EFECTIVO" class="hidden peer">
                                <div class="py-3 border border-gray-200 rounded-2xl flex flex-col items-center gap-1.5 peer-checked:border-[#A30D2D] peer-checked:text-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all text-gray-500 hover:bg-gray-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="6" width="20" height="12" rx="2" />
                                        <circle cx="12" cy="12" r="2" />
                                        <path d="M6 12h.01M18 12h.01" />
                                    </svg>
                                    <span class="text-[10px] font-bold tracking-tight">Efectivo</span>
                                </div>
                            </label>
                            <!-- Tarjeta -->
                            <label class="cursor-pointer">
                                <input type="radio" x-model="payment.method" value="TARJETA" class="hidden peer">
                                <div class="py-3 border border-gray-200 rounded-2xl flex flex-col items-center gap-1.5 peer-checked:border-[#A30D2D] peer-checked:text-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all text-gray-500 hover:bg-gray-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="5" width="20" height="14" rx="2" />
                                        <line x1="2" y1="10" x2="22" y2="10" />
                                    </svg>
                                    <span class="text-[10px] font-bold tracking-tight">Tarjeta</span>
                                </div>
                            </label>
                            <!-- Yape -->
                            <label class="cursor-pointer">
                                <input type="radio" x-model="payment.method" value="YAPE" class="hidden peer">
                                <div class="py-3 border border-gray-200 rounded-2xl flex flex-col items-center gap-1.5 peer-checked:border-[#A30D2D] peer-checked:text-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all text-gray-500 hover:bg-gray-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2" />
                                        <line x1="12" y1="18" x2="12.01" y2="18" />
                                    </svg>
                                    <span class="text-[10px] font-bold tracking-tight">Yape</span>
                                </div>
                            </label>
                            <!-- Plin -->
                            <label class="cursor-pointer">
                                <input type="radio" x-model="payment.method" value="PLIN" class="hidden peer">
                                <div class="py-3 border border-gray-200 rounded-2xl flex flex-col items-center gap-1.5 peer-checked:border-[#A30D2D] peer-checked:text-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all text-gray-500 hover:bg-gray-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2" />
                                        <line x1="12" y1="18" x2="12.01" y2="18" />
                                    </svg>
                                    <span class="text-[10px] font-bold tracking-tight">Plin</span>
                                </div>
                            </label>
                            <!-- Transferencia -->
                            <label class="cursor-pointer">
                                <input type="radio" x-model="payment.method" value="TRANSFERENCIA" class="hidden peer">
                                <div class="py-3 border border-gray-200 rounded-2xl flex flex-col items-center gap-1.5 peer-checked:border-[#A30D2D] peer-checked:text-[#A30D2D] peer-checked:bg-[#FFF1F2] transition-all text-gray-500 hover:bg-gray-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="6" y="4" width="12" height="16" rx="2" ry="2" />
                                        <line x1="6" y1="8" x2="18" y2="8" />
                                        <line x1="6" y1="12" x2="18" y2="12" />
                                        <line x1="6" y1="16" x2="18" y2="16" />
                                    </svg>
                                    <span class="text-[10px] font-bold tracking-tight">Transfer.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Monto Recibido -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-1 shadow-sm mt-2">
                        <div class="p-3">
                            <label class="block text-[12px] font-bold text-gray-900 mb-2">Monto Recibido</label>
                            <div class="relative mb-4">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
                                    <span class="text-xl font-bold text-gray-400">S/</span>
                                </div>
                                <input type="number" x-model="payment.received" class="w-full pl-12 pr-6 py-3 bg-white border border-gray-200 rounded-xl text-xl font-bold text-right outline-none focus:ring-4 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-gray-900">
                            </div>

                            <div class="flex flex-wrap gap-2 mb-2">
                                <button @click="payment.received = total.toFixed(2)" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold shadow-sm hover:border-[#A30D2D] hover:text-[#A30D2D] hover:bg-red-50 transition-all flex items-center gap-1.5 text-gray-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                    Exacto
                                </button>
                                <button @click="payment.received = 10" class="px-3 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold shadow-sm hover:border-[#A30D2D] hover:text-[#A30D2D] hover:bg-red-50 transition-all text-gray-700">
                                    S/ 10
                                </button>
                                <button @click="payment.received = 20" class="px-3 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold shadow-sm hover:border-[#A30D2D] hover:text-[#A30D2D] hover:bg-red-50 transition-all text-gray-700">
                                    S/ 20
                                </button>
                                <button @click="payment.received = 50" class="px-3 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold shadow-sm hover:border-[#A30D2D] hover:text-[#A30D2D] hover:bg-red-50 transition-all text-gray-700">
                                    S/ 50
                                </button>
                                <button @click="payment.received = 100" class="px-3 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold shadow-sm hover:border-[#A30D2D] hover:text-[#A30D2D] hover:bg-red-50 transition-all text-gray-700">
                                    S/ 100
                                </button>
                                <button @click="payment.received = 200" class="px-3 py-2 bg-white border border-gray-200 rounded-xl text-[11px] font-bold shadow-sm hover:border-[#A30D2D] hover:text-[#A30D2D] hover:bg-red-50 transition-all text-gray-700">
                                    S/ 200
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="space-y-3 pt-2 px-1">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input type="checkbox" x-model="payment.sendEmail" class="peer appearance-none w-5 h-5 border-2 border-gray-200 rounded focus:ring-opacity-50 checked:bg-[#A30D2D] checked:border-[#A30D2D] transition-all cursor-pointer">
                                <svg class="absolute inset-0 w-5 h-5 text-white pointer-events-none opacity-0 peer-checked:opacity-100 transition-opacity p-[3px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <div class="flex items-center gap-2 text-gray-700 group-hover:text-gray-900 transition-colors">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span class="text-[13px] font-bold">Enviar comprobante por email</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input type="checkbox" x-model="payment.sendWhatsapp" class="peer appearance-none w-5 h-5 border-2 border-gray-200 rounded focus:ring-opacity-50 checked:bg-[#128C7E] checked:border-[#128C7E] transition-all cursor-pointer">
                                <svg class="absolute inset-0 w-5 h-5 text-white pointer-events-none opacity-0 peer-checked:opacity-100 transition-opacity p-[3px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <div class="flex items-center gap-2 text-gray-700 group-hover:text-gray-900 transition-colors">
                                <svg class="text-[#25D366]" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                                <span class="text-[13px] font-bold">Enviar comprobante por WhatsApp</span>
                            </div>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button @click="processSale" :disabled="loading || (payment.method === 'EFECTIVO' && payment.received < total)"
                            class="w-full py-4 bg-[#A30D2D] text-white rounded-[1rem] text-sm font-bold shadow-lg shadow-[#A30D2D]/20 hover:bg-[#8b0b26] hover:shadow-xl hover:shadow-[#A30D2D]/30 transition-all flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="1" x2="12" y2="23" />
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg>
                            <span x-show="!loading">Confirmar Pago</span>
                            <span x-show="loading" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Procesando...
                            </span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- SUCCESS MODAL -->
    <div x-show="showSuccessModal" x-transition.opacity id="success-modal" 
        @click.self="resetPOS()"
        class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4" style="display: none;">
        <div @click.stop class="bg-white w-full max-w-md rounded-[1.5rem] shadow-2xl overflow-hidden flex flex-col relative transform scale-100">
            <!-- Top Half (Orange) -->
            <div class="bg-[#F38A00] pt-10 pb-8 px-6 flex flex-col items-center text-center relative">
                <!-- Check Icon -->
                <div class="w-16 h-16 rounded-full border-4 border-white/20 bg-white/10 flex items-center justify-center mb-4 relative z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    <!-- Sparkles -->
                    <svg class="absolute -top-3 -right-2 text-white/80" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                    </svg>
                </div>

                <h2 class="text-[1.35rem] font-bold text-white mb-1 leading-tight tracking-tight">Venta Completada</h2>
                <p class="text-[13px] text-white/80 font-bold tracking-widest mb-4" x-text="lastSale ? lastSale.number : 'VTA-00000'"></p>

                <div class="text-[2.2rem] font-bold text-white tracking-tighter" x-text="'S/ ' + (lastSale ? lastSale.total.toFixed(2) : '0.00')"></div>
            </div>

            <!-- Bottom Half (White) -->
            <div class="p-6 bg-white space-y-6">
                <!-- Pills -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50/80 rounded-2xl py-3 flex flex-col items-center justify-center border border-gray-100">
                        <span class="text-[11px] text-gray-500 font-medium mb-0.5">Comprobante</span>
                        <span class="text-[13px] font-bold text-gray-900" x-text="voucherType === 'NOTA' ? 'Nota de Venta' : (voucherType === 'FACTURA' ? 'Factura' : 'Boleta')"></span>
                    </div>
                    <div class="bg-gray-50/80 rounded-2xl py-3 flex flex-col items-center justify-center border border-gray-100">
                        <span class="text-[11px] text-gray-500 font-medium mb-0.5">Pago</span>
                        <span class="text-[13px] font-bold text-gray-900 capitalize" x-text="payment.method ? payment.method.toLowerCase() : ''"></span>
                    </div>
                </div>

                <!-- Print Options -->
                <div>
                    <label class="block text-[11px] font-medium text-gray-500 mb-2">Imprimir</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button @click="printTicket('80mm')" class="py-2.5 px-3 border border-gray-200 rounded-xl flex items-center justify-center gap-1.5 hover:border-[#F38A00] hover:text-[#F38A00] hover:bg-orange-50 transition-all text-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            <span class="text-xs font-bold">80mm</span>
                        </button>
                        <button @click="printTicket('58mm')" class="py-2.5 px-3 border border-gray-200 rounded-xl flex items-center justify-center gap-1.5 hover:border-[#F38A00] hover:text-[#F38A00] hover:bg-orange-50 transition-all text-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            <span class="text-xs font-bold">58mm</span>
                        </button>
                        <button @click="printTicket('A4')" class="py-2.5 px-3 border border-gray-200 rounded-xl flex items-center justify-center gap-1.5 hover:border-[#F38A00] hover:text-[#F38A00] hover:bg-orange-50 transition-all text-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            <span class="text-xs font-bold">A4</span>
                        </button>
                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="flex gap-2">
                    <input type="text" x-model="whatsappPhone" placeholder="Número de celular..." class="flex-1 px-4 py-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#00A884]/20 focus:border-[#00A884] transition-all text-sm font-medium text-gray-900 placeholder-gray-400">
                    <button @click="sendWhatsApp()" class="w-[46px] h-[46px] rounded-xl flex items-center justify-center shrink-0 hover:opacity-90 active:scale-95 transition-all shadow-sm" style="background-color: #00A884; color: white;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                    </button>
                </div>

                <!-- Nueva Venta -->
                <button @click="resetPOS()" class="w-full py-3.5 text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 hover:opacity-95 active:scale-95 transition-all shadow-md mt-2" style="background-color: #920B27;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                        <path d="M3 6h18" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    Nueva Venta
                </button>
            </div>
        </div>
    </div>



    <!-- CREATE CUSTOMER MODAL -->
    <div id="create-customer-modal" class="fixed inset-0 z-[80] hidden flex items-center justify-center" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white w-full max-w-md mx-4 rounded-lg shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 flex items-center justify-between border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#A30D2D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <line x1="19" y1="8" x2="19" y2="14" />
                        <line x1="16" y1="11" x2="22" y2="11" />
                    </svg>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Seleccionar Cliente</h2>
                        <p class="text-xs text-gray-400">Busca un cliente existente o crea uno nuevo</p>
                    </div>
                </div>
                <button onclick="closeCreateCustomerModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">
                <!-- Type Selection Tabs -->
                <div class="flex gap-2 p-1 bg-gray-100 rounded-lg">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="cust_type" value="DNI" checked class="hidden peer">
                        <div class="py-2 text-center text-xs font-semibold text-gray-500 rounded-md peer-checked:bg-[#A30D2D] peer-checked:text-white peer-checked:shadow-sm transition-all">
                            DNI · PERSONA
                        </div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="cust_type" value="RUC" class="hidden peer">
                        <div class="py-2 text-center text-xs font-semibold text-gray-500 rounded-md peer-checked:bg-[#A30D2D] peer-checked:text-white peer-checked:shadow-sm transition-all">
                            RUC · EMPRESA
                        </div>
                    </label>
                </div>

                <!-- DNI Fields -->
                <div id="dni-fields">
                    <div class="mb-3">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">DNI</label>
                        <div class="relative">
                            <input id="cust-dni" type="text" maxlength="8" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Ingresa DNI de 8 dígitos" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                            <div class="absolute right-8 top-1/2 -translate-y-1/2 text-green-500 hidden" id="dni-check-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </div>
                            <button id="btn-search-dni" onclick="searchCustomerByDocument('DNI')" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#A30D2D] hover:bg-red-50 p-1.5 rounded-lg transition-all">
                                <svg id="icon-search-dni" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                                <div id="spinner-search-dni" class="hidden animate-spin">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Nombre <span class="text-red-500">*</span></label>
                            <input id="cust-name" type="text" oninput="this.value = this.value.replace(/[^a-zA-Z\sñÑáéíóúÁÉÍÓÚ]/g, '').toUpperCase()" placeholder="Ej: Juan" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300 uppercase">
                        </div>
                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Apellido <span class="text-red-500">*</span></label>
                            <input id="cust-lastname" type="text" oninput="this.value = this.value.replace(/[^a-zA-Z\sñÑáéíóúÁÉÍÓÚ]/g, '').toUpperCase()" placeholder="Ej: Pérez" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300 uppercase">
                        </div>
                    </div>
                </div>

                <!-- RUC Fields -->
                <div id="ruc-fields" class="hidden space-y-3">
                    <div>
                        <label class="text-[12px] font-bold text-gray-700 uppercase mb-1.5">RUC <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input id="cust-ruc" type="text" maxlength="11" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="20123456789" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                            <div class="absolute right-8 top-1/2 -translate-y-1/2 text-green-500 hidden" id="ruc-check-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </div>
                            <button id="btn-search-ruc" onclick="searchCustomerByDocument('RUC')" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#A30D2D] hover:bg-red-50 p-1.5 rounded-lg transition-all">
                                <svg id="icon-search-ruc" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                                <div id="spinner-search-ruc" class="hidden animate-spin">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="text-[12px] font-bold text-gray-700 uppercase mb-2">Razón Social <span class="text-red-500">*</span></label>
                        <input id="cust-business" type="text" oninput="this.value = this.value.replace(/[^a-zA-Z\sñÑáéíóúÁÉÍÓÚ]/g, '').toUpperCase()" placeholder="Empresa S.A.C." class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300 uppercase">
                    </div>
                    <div>
                        <label class="text-[12px] font-bold text-gray-700 uppercase mb-2"> Dirección Fiscal</label>
                        <input id="cust-address" type="text" placeholder="Av. Principal 123" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase mb-2">Teléfono</label>
                            <input id="cust-phone" type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="999 999 999" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                        </div>
                        <div>
                            <label class="text-[12px] font-bold text-gray-700 uppercase mb-1.5">Email</label>
                            <input id="cust-email" type="text" oninput="this.value = this.value.toUpperCase()" placeholder="email@ejemplo.com" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300 uppercase">
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button onclick="closeCreateCustomerModal()" class="px-5 h-10 bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 rounded-lg transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        CANCELAR
                    </button>
                    <button id="btn-add-customer" onclick="saveNewCustomer()" class="px-6 h-10 bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 cursor-pointer group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="group-hover:scale-110 transition-transform">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        AGREGAR
                    </button>
                </div>
            </div>
        </div>


        <!-- End pos-app scope -->
    </div>

    <!-- CUSTOMER SELECTION MODAL CREAR (Moved inside scope) -->
    <div id="selection-modal" class="fixed inset-0 z-[70] hidden flex items-center justify-center" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white w-full max-w-md mx-4 rounded-lg shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-1">
                    <div class="w-8 h-8 rounded-full bg-[#FFF1F2] flex items-center justify-center text-[#A30D2D]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Seleccionar Cliente</h2>
                        <p class="text-xs text-gray-400">Busca un cliente existente o crea uno nuevo</p>
                    </div>
                </div>
                <button onclick="closeCustomerModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-6 pb-6 space-y-3">
                <!-- Search Input -->
                <div class="relative">
                    <input type="text" x-model="customerSearchTerm"
                        @input.debounce.300ms="searchCustomers()"
                        x-init="console.log('Search Input Alpine Init')"
                        placeholder="Buscar por nombre, DNI o teléfono..."
                        class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    <!-- Search Results -->
                    <div x-show="customerSearchResults.length > 0" class="mt-2 space-y-2 max-h-48 overflow-y-auto custom-scrollbar">
                        <template x-for="result in customerSearchResults" :key="result.id">
                            <div @click="selectFoundCustomer(result)" class="flex items-center gap-4 p-3 bg-white border border-gray-200 rounded-2xl hover:border-[#A30D2D] hover:bg-red-50/30 transition-all cursor-pointer group shadow-sm">
                                <div class="w-10 h-10 rounded-full bg-[#FFF1F2] flex items-center justify-center text-[#A30D2D] font-bold text-xs uppercase" x-text="result.name.split(' ').map(n => n[0]).join('').substring(0, 2)"></div>
                                <div class="flex-1">
                                    <h4 class="text-xs font-bold text-gray-900 uppercase tracking-tight" x-text="result.name"></h4>
                                    <p class="text-[10px] text-gray-500 font-semibold" x-text="(result.type || 'DNI') + ': ' + result.document_number"></p>
                                </div>
                                <svg class="text-gray-300 group-hover:text-[#A30D2D] transition-colors" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 18 15 12 9 6" />
                                </svg>
                            </div>
                        </template>
                    </div>

                    <!-- Status indicators -->
                    <div class="mt-2">
                        <div x-show="customerSearchLoading" class="text-center py-2">
                            <span class="text-[10px] text-gray-400 font-semibold animate-pulse uppercase tracking-widest">Buscando clientes...</span>
                        </div>
                        <div x-show="customerSearchTerm.length >= 2 && !customerSearchLoading && customerSearchResults.length === 0"
                            class="text-center py-4 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            <p class="text-[12px] font-bold text-gray-700 uppercase">No se encontraron clientes</p>
                        </div>
                    </div>
                </div>

                <!-- Create New Client Button -->
                <button onclick="openCreateCustomerModal()" class="w-full h-10 bg-[#900028] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    Crear nuevo cliente
                </button>

                <!-- Continue without client -->
                <button onclick="closeCustomerModal()" class="w-full bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <line x1="18" y1="8" x2="22" y2="12" />
                        <line x1="22" y1="8" x2="18" y2="12" />
                    </svg>
                    Continuar sin cliente
                </button>
            </div>
        </div>
    </div>


    <!-- Scanner Modal -->
    <div id="scannerproducto-modal" class="fixed inset-0 z-[60] hidden items-center justify-center" style="background:rgba(0,0,0,0.5)">
        <div class="bg-white rounded-lg w-full max-w-sm overflow-hidden shadow-xl">
            <div class="px-5 py-4 flex items-center justify-between border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#A30D2D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                        <circle cx="12" cy="13" r="4" />
                    </svg>
                    <h3 class="text-sm font-bold text-gray-800">Escanear con cámara</h3>
                </div>
                <button onclick="closeScanner()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>
            <div class="p-5">
                <div class="relative w-full bg-black rounded-lg overflow-hidden" style="aspect-ratio:1">
                    <div id="scanner-container" class="w-full h-full"></div>
                    <!-- Overlay -->
                    <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
                        <div class="relative" style="width:220px;height:160px;border:2px solid rgba(255,255,255,0.25);border-radius:4px;overflow:hidden">
                            <div class="scan-line"></div>
                            <div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-[#A30D2D]"></div>
                            <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-[#A30D2D]"></div>
                            <div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-[#A30D2D]"></div>
                            <div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-[#A30D2D]"></div>
                        </div>
                    </div>
                </div>
                <p class="mt-4 text-center text-xs text-gray-600">Encuadra el código de barras dentro del recuadro. La detección es automática.</p>
                <button onclick="closeScanner()" class="mt-4 w-full py-2.5 bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center disabled:shadow-none flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Add Product Modal (Alpine Integrated) -->
    <template x-if="true">
        <div id="quick-add-modal"
            x-show="showQuickAddModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click.self="showQuickAddModal = false"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-[2px] p-4"
            style="display: none;">

            <div class="bg-white rounded-[2rem] w-full max-w-md shadow-2xl relative"
                x-show="showQuickAddModal"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-90 translate-y-4"
                @click.stop>

                <!-- Header -->
                <div class="px-8 py-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF1F2] flex items-center justify-center text-[#A30D2D]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4" />
                                <polyline points="3.29 7 12 12 20.71 7" />
                                <line x1="12" y1="22" x2="12" y2="12" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold tracking-tight">Crear producto rápido</h3>
                    </div>
                    <button type="button" @click="showQuickAddModal = false" class="p-2 hover:bg-gray-100 rounded-full transition-colors text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <form id="quick-add-form" onsubmit="saveQuickProduct(event)" class="px-8 pb-8 space-y-5">
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-gray-700 uppercase ml-1">Código de barras</label>
                        <div class="relative group">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#A30D2D]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 5v14M8 5v14M12 5v14M17 5v14M21 5v14" />
                                </svg>
                            </div>
                            <input type="text" id="quick-add-barcode" placeholder="737186395629"
                                class="w-full h-12 pl-12 pr-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-semibold text-gray-900 outline-none focus:bg-white focus:border-[#A30D2D]/20 focus:ring-4 focus:ring-[#A30D2D]/5 transition-all">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-gray-700 uppercase ml-1">Nombre del producto *</label>
                        <input type="text" id="quick-add-name" placeholder="EJ: GALLETAS OREO"
                            oninput="this.value = this.value.toUpperCase()"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm font-semibold text-gray-900 outline-none uppercase focus:border-[#A30D2D] focus:ring-4 focus:ring-[#A30D2D]/10 transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-gray-700 uppercase ml-1">Precio de venta (S/) *</label>
                        <input type="number" step="0.01" id="quick-add-price" placeholder="0.00"
                            onblur="if(this.value) this.value = parseFloat(this.value).toFixed(2)"
                            class="w-full h-12 px-5 bg-white border border-gray-200 rounded-2xl text-sm font-semibold text-gray-900 outline-none focus:border-[#A30D2D] focus:ring-4 focus:ring-[#A30D2D]/10 transition-all">
                    </div>

                    <div class="space-y-4">
                        <!-- Categoría Searchable Select -->
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-gray-700 uppercase ml-1">Categoría *</label>
                            <div class="relative" x-data='searchableSelect(<?= json_encode(array_map(fn($c) => ["id" => $c["id"], "name" => $c["name"]], $categories)) ?>, "Seleccionar categoría")'>
                                <input type="hidden" id="quick-add-category" name="category_id" x-model="selectedId">

                                <button type="button" @click="open = !open"
                                    class="w-full h-12 px-5 pr-12 bg-white border border-gray-200 rounded-2xl text-sm font-semibold text-gray-900 flex items-center justify-between cursor-pointer focus:border-[#A30D2D] focus:ring-4 focus:ring-[#A30D2D]/10 transition-all outline-none">
                                    <span x-text="selectedName" :class="selectedId ? 'text-gray-900' : 'text-gray-500'"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" :class="{ 'rotate-180': open }" class="transition-transform">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div x-show="open" x-cloak @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute z-[100] w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden p-2">
                                    <div class="relative mb-2">
                                        <input type="text" x-model="search" placeholder="Escribe para buscar..."
                                            class="w-full h-10 pl-9 pr-4 text-xs bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-[#A30D2D]/20 outline-none">
                                        <svg class="absolute left-3 top-2.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="m21 21-4.3-4.3" />
                                        </svg>
                                    </div>
                                    <div class="max-h-52 overflow-y-auto custom-scrollbar">
                                        <template x-for="opt in filteredOptions" :key="opt.id">
                                            <div @click="select(opt)"
                                                class="flex items-center justify-between px-3 py-2.5 rounded-xl cursor-pointer hover:bg-[#FFF1F2] hover:text-[#A30D2D] transition-colors group"
                                                :class="selectedId == opt.id ? 'bg-[#FFF1F2] text-[#A30D2D]' : 'text-gray-700'">
                                                <span class="text-xs font-semibold" x-text="opt.name"></span>
                                                <svg x-show="selectedId == opt.id" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </div>
                                        </template>
                                        <div x-show="filteredOptions.length === 0" class="px-3 py-4 text-center text-xs text-gray-400 italic">
                                            No se encontraron resultados
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Marca Searchable Select -->
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-gray-700 uppercase ml-1">Marca *</label>
                            <div class="relative" x-data='searchableSelect(<?= json_encode(array_map(fn($b) => ["id" => $b["id"], "name" => $b["name"]], $brands)) ?>, "Seleccionar marca")'>
                                <input type="hidden" id="quick-add-brand" name="brand_id" x-model="selectedId">

                                <button type="button" @click="open = !open"
                                    class="w-full h-12 px-5 pr-12 bg-white border border-gray-200 rounded-2xl text-sm font-semibold text-gray-900 flex items-center justify-between cursor-pointer focus:border-[#A30D2D] focus:ring-4 focus:ring-[#A30D2D]/10 transition-all outline-none">
                                    <span x-text="selectedName" :class="selectedId ? 'text-gray-900' : 'text-gray-500'"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" :class="{ 'rotate-180': open }" class="transition-transform">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div x-show="open" x-cloak @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute z-[100] w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden p-2">
                                    <div class="relative mb-2">
                                        <input type="text" x-model="search" placeholder="Escribe para buscar..."
                                            class="w-full h-10 pl-9 pr-4 text-xs bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-[#A30D2D]/20 outline-none">
                                        <svg class="absolute left-3 top-2.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="m21 21-4.3-4.3" />
                                        </svg>
                                    </div>
                                    <div class="max-h-52 overflow-y-auto custom-scrollbar">
                                        <template x-for="opt in filteredOptions" :key="opt.id">
                                            <div @click="select(opt)"
                                                class="flex items-center justify-between px-3 py-2.5 rounded-xl cursor-pointer hover:bg-[#FFF1F2] hover:text-[#A30D2D] transition-colors group"
                                                :class="selectedId == opt.id ? 'bg-[#FFF1F2] text-[#A30D2D]' : 'text-gray-700'">
                                                <span class="text-xs font-semibold" x-text="opt.name"></span>
                                                <svg x-show="selectedId == opt.id" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </div>
                                        </template>
                                        <div x-show="filteredOptions.length === 0" class="px-3 py-4 text-center text-xs text-gray-400 italic">
                                            No se encontraron resultados
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <button type="button" @click="showQuickAddModal = false"
                            class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                            Cancelar
                        </button>
                        <button type="submit"
                            class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Crear y agregar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div> <!-- END pos-app -->

<script>
    function updateClock() {
        const now = new Date();
        const hrs = now.getHours();
        const mins = String(now.getMinutes()).padStart(2, "0");
        const secs = String(now.getSeconds()).padStart(2, "0");
        const ampm = hrs >= 12 ? "p. m." : "a. m.";
        const h = hrs % 12 || 12;

        const clockEl = document.getElementById("current-time");
        if (clockEl) {
            clockEl.innerText = `${h}:${mins}:${secs} ${ampm}`;
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    function updateNetworkStatus() {
        const isOnline = navigator.onLine;
        const badge = document.getElementById("network-badge");
        const dot = document.getElementById("network-dot");
        const text = document.getElementById("network-text");

        if (!badge) return;

        if (isOnline) {
            badge.className = "flex items-center gap-1.5 px-2 py-1 bg-[#ECFDF5] text-[#059669] rounded-lg border border-[#10B981]/10 transition-colors";
            if (dot) dot.className = "w-1.5 h-1.5 rounded-full bg-[#10B981] animate-pulse";
            if (text) text.innerText = "Conectado";
        } else {
            badge.className = "flex items-center gap-1.5 px-2 py-1 bg-red-50 text-red-600 rounded-lg border border-red-200 transition-colors shadow-sm shadow-red-900/10";
            if (dot) dot.className = "w-1.5 h-1.5 rounded-full bg-red-500";
            if (text) text.innerText = "Sin Conexión";
        }
    }

    window.addEventListener("online", updateNetworkStatus);
    window.addEventListener("offline", updateNetworkStatus);
    updateNetworkStatus();
</script>