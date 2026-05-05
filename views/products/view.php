<div class="p-0 space-y-0 no-print" x-data="productView({ 
    product: <?= htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8') ?>,
    branches: <?= htmlspecialchars(json_encode($branches ?? []), ENT_QUOTES, 'UTF-8') ?>,
    complements: <?= htmlspecialchars(json_encode($complements ?? []), ENT_QUOTES, 'UTF-8') ?>
})">

    <!-- Main Content Container (Refined Pl-4) -->
    <div class="p-8 space-y-6">
        <!-- Page Title & Actions Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-5">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold tracking-tight"><?= htmlspecialchars($product['name']) ?></h1>
                        <?php if ($product['is_visible']): ?>
                            <span class="px-3 py-1 bg-[#10b981] text-white rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">Activo</span>
                        <?php else: ?>
                            <span class="px-3 py-1 bg-gray-400 text-white rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">Inactivo</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 bg-[#f1f5f9] text-[#64748b] rounded-md text-[11px] font-bold border border-gray-100 uppercase tracking-widest">
                            <?= htmlspecialchars($product['sku'] ?: 'PROD-' . $product['id']) ?>
                        </span>
                        <?php if ($product['barcode']): ?>
                            <span class="flex items-center gap-1.5 px-2.5 py-1 bg-[#f1f5f9] text-[#64748b] rounded-md text-[11px] font-bold border border-gray-100 uppercase tracking-widest leading-none">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 5h2" />
                                    <path d="M3 10h1" />
                                    <path d="M3 15h3" />
                                    <path d="M3 20h4" />
                                    <path d="M7 5h4" />
                                    <path d="M7 10h4" />
                                    <path d="M7 15h4" />
                                    <path d="M7 20h4" />
                                    <path d="M11 5h10" />
                                    <path d="M11 10h10" />
                                    <path d="M11 15h10" />
                                    <path d="M11 20h10" />
                                </svg>
                                <?= htmlspecialchars($product['barcode']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button @click="quickAdjustmentOpen = true" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#ffffff]">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <polyline points="3.29 7 12 12 20.71 7" />
                        <line x1="12" x2="12" y1="22" y2="12" />
                    </svg>
                    Ajustar Stock
                </button>
                <a href="/Facturacion_Electronica/productos/editar/<?= $product['id'] ?>" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                        <path d="m15 5 4 4" />
                    </svg>
                    Editar Producto
                </a>
            </div>
        </div>

        <!-- Metric Cards Grid (Applying New Style from Image) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Total -->
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Stock Total</span>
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
                        <span class="text-3xl font-black text-gray-950" x-text="getTotalStock()">0</span>
                        <p class="text-[10px] text-muted-foreground mt-1">UNIDADES DISPONIBLES</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Precio Card -->
            <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Precio Venta</span>
                    <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950">S/ <?= number_format($product['sale_price'], 2) ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1">VENTA AL PÚBLICO</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Sucursales Card -->
            <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Sedes</span>
                    <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                </div>
                <div class="rep-card__body">
                    <div class="space-y-0.5">
                        <span class="text-3xl font-black text-gray-950"><?= count($product['prices'] ?: []) ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1">SEDES CON STOCK</p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>

            <!-- Visibilidad Card -->
            <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <span class="text-gray-900 text-sm font-medium">Visibilidad</span>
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
                        <span class="text-3xl font-black text-gray-950"><?= $product['is_visible'] ? 'Activo' : 'Oculto' ?></span>
                        <p class="text-[10px] text-muted-foreground mt-1"><?= $product['is_visible'] ? 'EN VENTA POS' : 'NO DISPONIBLE' ?></p>
                    </div>
                </div>
                <div class="rep-card__bar"></div>
            </div>
        </div>
    </div>

    <!-- Main Body Content (2 Columns) -->
    <div class="grid grid-cols-12 gap-4 items-start">
        <!-- Left Column Content -->
        <div class="col-span-8 pb-12 pl-8 pr-2">
            <!-- Images Area -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="px-10 py-6 border-b border-gray-50 flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                        <circle cx="9" cy="9" r="2" />
                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                    </svg>
                    <h3 class="text-base sm:text-lg font-semibold">Imágenes</h3>
                </div>
                <div class="p-10 grid grid-cols-2 gap-10 grow items-center">
                    <div class="flex flex-col gap-4 h-full">
                        <span class="text-[12px] font-bold text-gray-700 uppercase">Principal</span>
                        <div class="aspect-square bg-gray-50/50 rounded-[28px] border border-gray-100 flex flex-col items-center justify-center p-4 group hover:bg-white hover:border-[#881337]/20 transition-all duration-500 overflow-hidden shadow-inner cursor-pointer">
                            <?php if ($product['image']): ?>
                                <img src="<?= $product['image'] ?>" class="w-full h-full object-contain group-hover:scale-110 transition-all duration-700">
                            <?php else: ?>
                                <div class="flex flex-col items-center gap-4 text-gray-300 group-hover:text-gray-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                        <circle cx="9" cy="9" r="2" />
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                    </svg>
                                    <span class="text-[11px] font-black uppercase tracking-widest">Sin imagen</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4 h-full">
                        <span class="text-[12px] font-bold text-gray-700 uppercase">Secundaria</span>
                        <div class="aspect-square bg-gray-50/50 rounded-[28px] border border-gray-100 flex flex-col items-center justify-center p-4 group hover:bg-white hover:border-[#881337]/20 transition-all duration-500 overflow-hidden shadow-inner cursor-pointer">
                            <?php if (isset($product['image_secondary']) && $product['image_secondary']): ?>
                                <img src="<?= $product['image_secondary'] ?>" class="w-full h-full object-contain group-hover:scale-110 transition-all duration-700">
                            <?php else: ?>
                                <div class="flex flex-col items-center gap-4 text-gray-300 group-hover:text-gray-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                        <circle cx="9" cy="9" r="2" />
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                    </svg>
                                    <span class="text-[11px] font-black uppercase tracking-widest">Sin imagen</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- General Information Area -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50  p-10 space-y-10 mt-8">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>
                    <h3 class="text-base sm:text-lg font-semibold">Información General</h3>
                </div>

                <div class="grid grid-cols-2 gap-y-10">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <span class="text-[12px] font-bold text-gray-700 uppercase">Categoría</span>
                        </div>
                        <p class="text-[15px] font-bold text-gray-900 uppercase"><?= htmlspecialchars($product['category_name'] ?: 'Sin Categoría') ?></p>
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-center gap-2 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2H2v10c0 5.5 4.5 10 10 10s10-4.5 10-10V2h-10z" />
                                <path d="m9 10 2 2 4-4" />
                            </svg>
                            <span class="text-[12px] font-bold text-gray-700 uppercase">Marca</span>
                        </div>
                        <p class="text-[15px] font-bold text-gray-900 uppercase"><?= htmlspecialchars($product['brand_name'] ?: 'Genérico') ?></p>
                    </div>

                    <div class="col-span-2 space-y-1 border-t border-gray-50 pt-8">
                        <div class="flex items-center gap-2 text-gray-400 font-medium">
                            <span class="text-[12px] font-bold text-gray-700 uppercase">Descripción</span>
                        </div>
                        <p class="text-[14px] <?= $product['description'] ? 'text-gray-600' : 'text-gray-400 italic' ?> font-medium">
                            <?= htmlspecialchars($product['description'] ?: 'Sin descripción') ?>
                        </p>
                    </div>

                    <div class="col-span-2 space-y-1 border-t border-gray-50 pt-8">
                        <div class="text-[12px] font-bold text-gray-700 uppercase">Stock Mínimo</div>
                        <p class="text-[15px] font-bold text-gray-900 uppercase"><?= $product['min_stock'] ?? 0 ?> unidades</p>
                    </div>
                </div>
            </div>

            <!-- Price/Cost per Branch Area -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-10 space-y-8 mt-8">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-900">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                    <h3 class="text-[15px] font-bold text-gray-900 tracking-tight">Precios por Sucursal</h3>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <?php foreach ($product['prices'] ?: [] as $branchId => $p): ?>
                        <div class="p-8 bg-white rounded-2xl border-[1.8px] border-[#A30D2D]/20 shadow-xl shadow-slate-100/50 space-y-6 hover:border-[#A30D2D]/40 hover:shadow-2xl hover:shadow-slate-200/60 transition-all duration-300 group/card">
                            <!-- Branch Header with enhanced contrast -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#A30D2D]/5 flex items-center justify-center text-[#A30D2D] group-hover/card:bg-[#A30D2D] group-hover/card:text-white transition-all duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                            <polyline points="9 22 9 12 15 12 15 22" />
                                        </svg>
                                    </div>
                                    <span class="text-[15px] font-black text-gray-900 tracking-tight uppercase"><?= htmlspecialchars($p['branch_name']) ?></span>
                                </div>
                                <div class="px-3 py-1 bg-[#A30D2D]/5 rounded-lg border border-[#A30D2D]/10">
                                    <span class="text-[9px] font-black text-[#A30D2D] uppercase tracking-widest">Sede Activa</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-8">
                                <div class="space-y-1">
                                    <span class="text-[10px]  font-bold text-gray-700 uppercase">Costo</span>
                                    <p class="text-lg font-bold text-gray-900">S/ <?= number_format($p['cost'] ?? 0, 2) ?></p>
                                </div>
                                <div class="space-y-1">
                                    <span class="text-[10px] font-bold text-gray-700 uppercase">Regular</span>
                                    <p class="text-lg font-bold text-[#A30D2D]">S/ <?= number_format($p['regular'] ?? 0, 2) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right Column Sidebar Content -->
        <div class="col-span-4 h-full sticky top-24 pb-12 pl-2 pr-8">
            <!-- Stock Total Card -->
            <?php
            $totalStock = array_sum(array_column($product['prices'] ?: [], 'stock'));
            $isCritical = $totalStock <= ($product['min_stock'] ?? 5);
            ?><div class="bg-white border-2 border-[#FCD34D] rounded-[24px] p-8 shadow-md relative overflow-hidden flex flex-col h-56 justify-center items-center group">
                <div class="absolute top-6 left-8 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-900">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <polyline points="3.29 7 12 12 20.71 7" />
                        <line x1="12" x2="12" y1="22" y2="12" />
                    </svg>
                    <span class="text-[14px] font-bold text-gray-900 tracking-tight">Stock Total</span>
                </div>

                <div class="absolute top-6 right-8">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#f59e0b]">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                </div>

                <div class="text-center mt-4">
                    <h2 class="text-[72px] font-black text-[#f97316] tracking-tighter leading-none" x-text="getTotalStock()"></h2>
                    <p class="text-[12px] font-bold text-gray-700 uppercase mt-2">unidades disponibles</p>
                </div>
            </div>

            <!-- Stock By Branch Card -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-8 space-y-6 mt-8">
                <h3 class="text-[15px] font-bold text-gray-900 tracking-tight">Stock por Sucursal</h3>
                <div class="divide-y divide-gray-50 h-full">
                    <?php foreach ($product['prices'] ?: [] as $branchId => $p):
                        $isBranchLow = ($p['stock'] ?? 0) <= ($product['min_stock'] ?? 5);
                    ?>
                        <div class="p-6 rounded-2xl border <?= $isBranchLow ? 'bg-red-50 border-red-100' : 'bg-gray-50/30 border-gray-100' ?> transition-all duration-300 mb-2">
                            <div class="flex items-center justify-between">
                                <div class="space-y-1">
                                    <span class="text-[14px] font-bold text-gray-900 block"><?= htmlspecialchars($p['branch_name']) ?></span>
                                    <span class="text-[10px] font-bold text-gray-700 uppercase">Min: <?= $product['min_stock'] ?? 5 ?></span>
                                </div>
                                <div class="text-right flex flex-col items-end gap-1">
                                    <div class="flex items-baseline gap-1.5">
                                        <span class="text-3xl font-bold" :class="(product.prices['<?= $branchId ?>']?.stock || 0) <= (product.min_stock || 5) ? 'text-red-600' : 'text-gray-900'" x-text="product.prices['<?= $branchId ?>']?.stock || 0"></span>
                                    </div>
                                    <span class="text-[10px] font-bold text-gray-700 uppercase" :class="(product.prices['<?= $branchId ?>']?.stock || 0) <= (product.min_stock || 5) ? 'text-red-500' : 'text-gray-400'" x-text="(product.prices['<?= $branchId ?>']?.stock || 0) + ' DISPONIBLES'"></span>
                                    <template x-if="(product.prices['<?= $branchId ?>']?.stock || 0) <= (product.min_stock || 5)">
                                        <span class="mt-1 px-2.5 py-0.5 bg-red-600 text-white rounded-md text-[9px] font-bold uppercase tracking-wider">Stock bajo</span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Complementary Products Card -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50  p-10 space-y-8 mt-8">
                <div class="space-y-1">
                    <h3 class="text-[15px] font-bold text-gray-900 tracking-tight leading-none">Productos Complementarios</h3>
                    <p class="text-[11px] font-medium text-gray-400">Sugerencias complementarias para este producto</p>
                </div>

                <button
                    @click="searchModalOpen = true"
                    class="w-full py-3 bg-[#A30D2D] text-white rounded-xl text-[12px] font-bold uppercase tracking-widest hover:bg-[#801c3d]/90 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    Agregar Complementario
                </button>

                <!-- Complements List -->
                <div class="space-y-3">
                    <template x-if="complements.length === 0">
                        <div class="py-10 flex flex-col items-center justify-center text-center border-2 border-dashed border-gray-100 rounded-2xl">
                            <p class="text-[11px] font-bold text-gray-700 uppercase">No hay productos complementarios registrados aún.</p>
                        </div>
                    </template>

                    <template x-for="comp in complements" :key="comp.id">
                        <div class="group relative flex items-center gap-3 p-3 bg-gray-50/50 hover:bg-white border border-transparent hover:border-gray-100 rounded-2xl transition-all duration-300 shadow-sm hover:shadow-md">
                            <div class="w-12 h-12 flex-shrink-0 bg-white rounded-xl border border-gray-100 overflow-hidden">
                                <template x-if="comp.image">
                                    <img :src="comp.image" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!comp.image">
                                    <div class="w-full h-full flex items-center justify-center bg-gray-50 text-gray-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                        </svg>
                                    </div>
                                </template>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[13px] font-bold text-gray-900 truncate uppercase" x-text="comp.name"></p>
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-black text-[#A30D2D]" x-text="'S/ ' + parseFloat(comp.price).toFixed(2)"></span>
                                    <span class="text-[9px] font-bold px-1.5 py-0.5 bg-gray-200 rounded text-gray-600 uppercase" x-text="'Stock: ' + comp.stock"></span>
                                </div>
                            </div>
                            <button
                                @click="removeComplement(comp.id)"
                                class="p-2 opacity-0 group-hover:opacity-100 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all active:scale-95"
                                title="Eliminar vínculo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    <line x1="10" y1="11" x2="10" y2="17" />
                                    <line x1="14" y1="11" x2="14" y2="17" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Modal de Ajuste Rápido (Performance Optimized) -->
        <div x-show="quickAdjustmentOpen" class="fixed inset-0 z-[500] flex items-start justify-center p-4 pt-10 sm:pt-24" style="display: none;">
            <!-- Backdrop (Dedicated layer for performance) -->
            <div
                x-show="quickAdjustmentOpen"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="close()"
                class="fixed inset-0 bg-slate-900/40"></div>

            <!-- Modal Container (Scaling layer) -->
            <div
                x-show="quickAdjustmentOpen"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="bg-white rounded-xl w-full max-w-lg overflow-hidden shadow-2xl border border-slate-100 relative z-[2001] transform-gpu">
                <!-- Header -->
                <div class="px-8 py-6 flex items-start justify-between relative">
                    <div>
                        <h3 class="text-xl font-black text-[#1f2937] tracking-tight">Ajustar Stock</h3>
                        <p class="text-[13px] text-[#4b5563] mt-0.5">
                            Registrar movimiento de inventario para <span class="font-bold text-[#111827] uppercase"><?= htmlspecialchars($product['name']) ?></span>
                        </p>
                    </div>
                    <button @click="close()" class="p-1 -mr-1 text-[#9ca3af] hover:text-[#111827] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-8 pb-8 space-y-5">
                    <!-- Ubicación (Floating Custom Dropdown) -->
                    <div class="space-y-1.5 relative overflow-visible" x-data="{ open: false }">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Ubicación</label>

                        <!-- Selector Toggle -->
                        <button
                            @click="open = !open"
                            type="button"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm flex items-center justify-between text-sm transition-all focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] outline-none"
                            :class="branch_id ? 'text-[#374151]' : 'text-[#9ca3af]'">
                            <span x-text="branch_id ? branches.find(b => b.id == branch_id)?.name : 'Seleccionar ubicación'"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#9ca3af] transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <!-- Floating Menu -->
                        <div
                            x-show="open"
                            @click.away="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute left-0 right-0 top-full mt-1 z-[2100] bg-white border border-slate-100 rounded-xl shadow-xl p-1.5 space-y-1"
                            style="display: none;">
                            <template x-for="branch in branches" :key="branch.id">
                                <button
                                    @click="branch_id = branch.id; open = false"
                                    type="button"
                                    class="w-full p-3 rounded-lg text-left transition-all flex items-center gap-2 group hover:bg-[#f8fafc]"
                                    :class="branch_id == branch.id ? 'bg-[#f8fafc]' : 'bg-white'">
                                    <span class="text-[13.5px] font-medium text-[#1f2937]" x-text="branch.name"></span>
                                    <span class="text-[13.5px] font-medium text-[#2563eb]" x-text="'(Stock: ' + (product.prices[branch.id]?.stock || 0) + ')'"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Tipo de Movimiento (Floating Custom Dropdown) -->
                    <div class="space-y-1.5 relative overflow-visible" x-data="{ open: false }">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Tipo de movimiento</label>

                        <!-- Selector Toggle -->
                        <button
                            @click="open = !open"
                            type="button"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm flex items-center justify-between text-sm transition-all focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] outline-none text-[#374151]">
                            <span x-text="type == 'Entrada' ? 'Entrada (aumentar stock)' : 'Salida (reducir stock)'"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#9ca3af] transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <!-- Floating Menu -->
                        <div
                            x-show="open"
                            @click.away="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute left-0 right-0 top-full mt-1 z-[2100] bg-white border border-slate-100 rounded-xl shadow-xl p-1.5 space-y-1"
                            style="display: none;">
                            <button
                                @click="type = 'Entrada'; open = false"
                                type="button"
                                class="w-full p-3 rounded-lg text-left transition-all flex items-center justify-between group hover:bg-[#f8fafc]"
                                :class="type == 'Entrada' ? 'bg-[#f8fafc]' : 'bg-white'">
                                <span class="text-[13.5px] font-medium text-[#1f2937]">Entrada (aumentar stock)</span>
                                <div x-show="type == 'Entrada'" class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                            </button>
                            <button
                                @click="type = 'Salida'; open = false"
                                type="button"
                                class="w-full p-3 rounded-lg text-left transition-all flex items-center justify-between group hover:bg-[#f8fafc]"
                                :class="type == 'Salida' ? 'bg-[#f8fafc]' : 'bg-white'">
                                <span class="text-[13.5px] font-medium text-[#1f2937]">Salida (reducir stock)</span>
                                <div x-show="type == 'Salida'" class="w-1.5 h-1.5 rounded-full bg-rose-500"></div>
                            </button>
                        </div>
                    </div>

                    <!-- Cantidad -->
                    <div class="space-y-1.5">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Cantidad</label>
                        <input
                            type="number"
                            x-model.number="qty"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                            placeholder="0">
                    </div>

                    <!-- Motivo -->
                    <div class="space-y-1">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Motivo (opcional)</label>
                        <textarea
                            x-model="reason"
                            rows="2"
                            class="w-full p-4 bg-white border border-[#d1d5db] rounded-lg text-sm text-[#374151] focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] outline-none transition-all resize-none placeholder:text-[#9ca3af] uppercase font-medium"
                            placeholder="Ej: AJUSTE POR INVENTARIO FÍSICO"></textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-8 py-4 bg-slate-50/50 flex justify-end items-center gap-3">
                    <button
                        @click="close()"
                        class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:rotate-90 transition-transform duration-200">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        Cancelar
                    </button>
                    <button
                        @click="submit()"
                        class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <template x-if="loading">
                            <div class="w-4 h-4 border-2 border-white/20 border-t-white rounded-full animate-spin"></div>
                        </template>
                        <template x-if="!loading">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6L9 17l-5-5" />
                            </svg>
                        </template>
                        <span x-text="loading ? 'Procesando...' : 'Registrar Movimiento'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de Búsqueda de Productos Complementarios -->
        <div x-show="searchModalOpen" class="fixed inset-0 z-[500] flex items-start justify-center p-4 pt-10 sm:pt-24" style="display: none;">
            <!-- Backdrop -->
            <div
                x-show="searchModalOpen"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="searchModalOpen = false"
                class="fixed inset-0 bg-slate-900/40"></div>

            <!-- Modal Container -->
            <div
                x-show="searchModalOpen"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="bg-white rounded-xl w-full max-w-2xl overflow-hidden shadow-2xl border border-slate-100 relative z-[2001] transform-gpu">

                <!-- Header -->
                <div class="px-8 py-6 flex items-start justify-between border-b border-gray-50">
                    <div>
                        <h3 class="text-xl font-black text-[#1f2937] tracking-tight">Vincular Producto Complementario</h3>
                        <p class="text-[13px] text-[#4b5563] mt-0.5">
                            Busca y selecciona productos para complementar con <span class="font-bold text-[#111827] uppercase"><?= htmlspecialchars($product['name']) ?></span>
                        </p>
                    </div>
                    <button @click="searchModalOpen = false" class="p-1 -mr-1 text-[#9ca3af] hover:text-[#111827] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="p-8 space-y-6">
                    <!-- Search Box -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            x-model="searchQuery"
                            @input.debounce.300ms="searchProducts()"
                            class="w-full pl-11 pr-4 h-[52px] bg-gray-50 border border-[#d1d5db] rounded-xl text-sm text-[#374151] focus:ring-4 focus:ring-[#A30D2D]/5 focus:border-[#A30D2D] focus:bg-white outline-none transition-all placeholder:text-gray-400 font-medium uppercase"
                            placeholder="BUSCAR POR NOMBRE, SKU O CÓDIGO DE BARRAS...">
                    </div>

                    <!-- Results Area -->
                    <div class="min-h-[300px] max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        <!-- Loading State -->
                        <template x-if="searchLoading">
                            <div class="py-20 flex flex-col items-center justify-center gap-4">
                                <div class="w-10 h-10 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin"></div>
                                <span class="text-[12px] font-bold text-gray-400 uppercase tracking-widest">Buscando productos...</span>
                            </div>
                        </template>

                        <!-- Empty State -->
                        <template x-if="!searchLoading && searchQuery.length >= 2 && searchResults.length === 0">
                            <div class="py-20 flex flex-col items-center justify-center text-center gap-3">
                                <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">No se encontraron resultados</p>
                                    <p class="text-[11px] font-medium text-gray-400 mt-1">Intenta con otros términos de búsqueda</p>
                                </div>
                            </div>
                        </template>

                        <!-- Initial State -->
                        <template x-if="!searchLoading && searchQuery.length < 2">
                            <div class="py-20 flex flex-col items-center justify-center text-center gap-3">
                                <div class="w-16 h-16 bg-[#A30D2D]/5 rounded-2xl flex items-center justify-center text-[#A30D2D]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m15 11-1 1 1 1" />
                                        <path d="m19 11 1 1-1 1" />
                                        <path d="M12 12h1" />
                                        <path d="M22 12h1" />
                                        <path d="M3 12h1" />
                                        <path d="M7 12h1" />
                                        <path d="M12 2v2" />
                                        <path d="M12 20v2" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Comienza a escribir para buscar</p>
                                    <p class="text-[11px] font-medium text-gray-400 mt-1">Escribe al menos 2 caracteres para ver resultados</p>
                                </div>
                            </div>
                        </template>

                        <!-- Results Grid -->
                        <div class="grid grid-cols-1 gap-3">
                            <template x-for="result in searchResults" :key="result.id">
                                <div class="group flex items-center gap-4 p-4 bg-white border border-gray-100 rounded-2xl hover:border-[#A30D2D]/20 hover:shadow-lg hover:shadow-[#A30D2D]/5 transition-all duration-300">
                                    <div class="w-14 h-14 flex-shrink-0 bg-gray-50 rounded-xl border border-gray-100 overflow-hidden">
                                        <template x-if="result.image">
                                            <img :src="result.image" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!result.image">
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 rounded text-[9px] font-bold uppercase tracking-wider" x-text="result.sku || 'SIN SKU'"></span>
                                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded uppercase" x-text="'Stock: ' + result.stock"></span>
                                        </div>
                                        <p class="text-[14px] font-bold text-gray-900 truncate uppercase mt-1" x-text="result.name"></p>
                                        <p class="text-[13px] font-black text-[#A30D2D]" x-text="'S/ ' + (parseFloat(result.sale_price) || 0).toFixed(2)"></p>
                                    </div>

                                    <button
                                        @click="addComplement(result.id)"
                                        class="h-10 px-4 bg-[#A30D2D] text-white rounded-xl text-[11px] font-black uppercase tracking-widest hover:bg-[#801c3d] transition-all active:scale-95 flex items-center gap-2 shadow-lg shadow-red-900/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14" />
                                            <path d="M12 5v14" />
                                        </svg>
                                        Vincular
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-8 py-6 bg-gray-50/50 flex justify-end border-t border-gray-50">
                    <button
                        @click="searchModalOpen = false"
                        class="px-6 py-3 bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>