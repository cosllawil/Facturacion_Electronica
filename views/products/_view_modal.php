<div class="p-4 pb-4 max-w-5xl mx-auto flex flex-col min-h-0 text-left">
    <!-- Header: Refined and Slimmer (No Border) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 shrink-0">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#A30D2D]/5 flex items-center justify-center text-[#A30D2D] shadow-sm shrink-0 border border-[#A30D2D]/10">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    <path d="m3.3 7 8.7 5 8.7-5" />
                    <path d="M12 22V12" />
                </svg>
            </div>
            <div class="space-y-0.5">
                <div class="flex items-center gap-3 text-left">
                    <h3 class="text-xl font-black text-gray-900 leading-tight uppercase tracking-tight"><?= htmlspecialchars($product['name']) ?></h3>
                    <?php if ($product['is_visible']): ?>
                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-bold uppercase tracking-wider border border-emerald-100">Activo</span>
                    <?php endif; ?>
                </div>
                <div class="flex items-center gap-4 text-gray-400 font-bold text-[10px] uppercase tracking-widest text-left">
                    <span class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M7 3v18" />
                            <path d="M3 7h18" />
                            <path d="M3 11h18" />
                            <path d="M3 15h18" />
                        </svg>
                        SKU: <?= htmlspecialchars($product['sku'] ?: '—') ?>
                    </span>
                    <span class="flex items-center gap-1.5 text-gray-300">•</span>
                    <span class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                        <?= htmlspecialchars($product['category_name'] ?: 'Sin Categoría') ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-5 py-3 rounded-2xl border border-gray-100 flex flex-col items-end shadow-sm">
            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Precio de Venta</span>
            <div class="flex items-baseline gap-1">
                <span class="text-xs font-bold text-[#A30D2D]">S/</span>
                <span class="text-3xl font-black text-[#A30D2D]"><?= number_format($product['sale_price'], 2) ?></span>
            </div>
        </div>
    </div>

    <!-- Main Content Area Scrollable -->
    <div class="grow min-h-0 overflow-y-auto custom-scrollbar pr-1">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-4">
            <!-- Left: Media & Description -->
            <div class="lg:col-span-5 space-y-6 flex flex-col">
                <div class="aspect-square rounded-[2rem] bg-gradient-to-br from-gray-50 to-white border border-gray-100 p-1.5 shadow-lg shadow-gray-200/40 overflow-hidden shrink-0">
                    <div class="w-full h-full rounded-[1.7rem] overflow-hidden border border-gray-100">
                        <?php if ($product['image']): ?>
                            <img src="<?= $product['image'] ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gray-50 text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                    <circle cx="9" cy="9" r="2" />
                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                </svg>
                                <span class="mt-3 text-[9px] font-bold uppercase tracking-widest">Sin Imagen</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-gray-50/50 border border-gray-100/80 space-y-2 grow">
                    <h4 class="text-[10px] font-bold text-gray-900 uppercase tracking-widest flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" x2="8" y1="13" y2="13" />
                            <line x1="16" x2="8" y1="17" y2="17" />
                            <line x1="10" x2="8" y1="9" y2="9" />
                        </svg>
                        Descripción
                    </h4>
                    <p class="text-[13px] text-gray-500 leading-relaxed font-medium">
                        <?= nl2br(htmlspecialchars($product['description'] ?: 'Sin descripción detallada.')) ?>
                    </p>
                </div>
            </div>

            <!-- Right: Technical Details -->
            <div class="lg:col-span-7 space-y-6 flex flex-col justify-between">
                <!-- Stock List -->
                <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-sm overflow-hidden shrink-0">
                    <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
                        <h4 class="text-[11px] font-black text-gray-900 uppercase tracking-widest flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10H3" />
                                <path d="M21 6H3" />
                                <path d="M21 14H3" />
                                <path d="M21 18H3" />
                            </svg>
                            Stock por Sede
                        </h4>
                        <span class="text-[9px] font-bold text-gray-400"><?= count($product['prices'] ?: []) ?> Sedes</span>
                    </div>
                    <div class="divide-y divide-gray-50 max-h-[150px] overflow-y-auto custom-scrollbar">
                        <?php
                        $prices = is_array($product['prices']) ? $product['prices'] : [];
                        foreach ($prices as $branchId => $p):
                        ?>
                            <div class="px-6 py-3.5 flex items-center justify-between hover:bg-gray-50/50 transition-colors group">
                                <div class="flex items-center gap-3.5 text-left">
                                    <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 group-hover:text-[#A30D2D] group-hover:border-[#A30D2D]/20 transition-all shadow-sm shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                            <polyline points="9 22 9 12 15 12 15 22" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-900 leading-tight"><?= htmlspecialchars($p['branch_name']) ?></p>
                                        <p class="text-[8px] font-bold text-gray-400 uppercase">Costo S/ <?= number_format($p['cost'] ?? 0, 2) ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-5">
                                    <div class="text-right">
                                        <p class="text-[9px] font-bold text-gray-400 uppercase leading-none mb-1">P. Regular</p>
                                        <p class="text-[13px] font-black text-gray-900">S/ <?= number_format($p['regular'] ?? 0, 2) ?></p>
                                    </div>
                                    <div class="px-3 py-1.5 bg-emerald-50 rounded-lg text-center min-w-[65px] border border-emerald-100/50">
                                        <p class="text-[8px] font-bold text-emerald-400 uppercase leading-none mb-1">Stock</p>
                                        <p class="text-base font-black text-emerald-700 leading-none"><?= $p['stock'] ?? 0 ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Technical Specs and Banner -->
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-white border border-gray-100 shadow-sm space-y-2">
                            <h5 class="text-[9px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 pb-1.5 text-left">Info. Fiscal</h5>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold text-gray-500 uppercase">IGV</span>
                                    <span class="text-[11px] font-black text-gray-900"><?= $product['tax_rate'] ?? 18 ?>%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold text-gray-500 uppercase">Operación</span>
                                    <span class="text-[10px] font-black text-[#A30D2D] uppercase"><?= ($product['tax_type_id'] ?? '10') == '10' ? 'Gravada' : 'Exon.' ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 rounded-2xl bg-white border border-gray-100 shadow-sm space-y-2">
                            <h5 class="text-[9px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 pb-1.5 text-left">Configuración</h5>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold text-gray-500 uppercase">Destacado</span>
                                    <span class="w-5 h-5 rounded-full flex items-center justify-center <?= ($product['is_featured'] ?? false) ? 'bg-amber-100 text-amber-600' : 'bg-gray-50 text-gray-300' ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold text-gray-500 uppercase">Estado</span>
                                    <span class="text-[10px] font-black <?= ($product['is_visible'] ?? true) ? 'text-emerald-600' : 'text-gray-400' ?> uppercase"><?= ($product['is_visible'] ?? true) ? 'Visible' : 'Oculto' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Global Summary Banner: Clean & Solid Dark Card -->
                    <div class="bg-[#111827] rounded-[1.5rem] px-8 py-6 flex items-center justify-between shadow-lg shadow-gray-900/20 relative overflow-hidden group border border-white/5">
                        <div class="space-y-1 relative text-left">
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.3em] text-left">Resumen Global</p>
                            <h5 class="text-lg font-black text-white uppercase tracking-tight text-left">Inventario Total</h5>
                        </div>
                        <?php $totalStock = array_sum(array_column($prices, 'stock')); ?>
                        <div class="flex items-baseline gap-2 relative">
                            <span class="text-4xl font-black text-white leading-none"><?= $totalStock ?></span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none">Uds</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Footer: Fixed Standalone Close Button -->
    <div class="mt-4 flex justify-end shrink-0 pr-2 pb-2">
        <button onclick="Swal.close()" class="px-10 py-3.5 bg-[#F59E0B] text-white rounded-2xl text-[11px] font-bold uppercase tracking-[0.2em] shadow-xl shadow-amber-500/30 hover:bg-[#D97706] active:scale-95 transition-all flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
            Cerrar
        </button>
    </div>
</div>
