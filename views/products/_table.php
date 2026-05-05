            <div class="overflow-x-auto px-7 pb-6">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-y border-gray-100">
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Producto</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">SKU</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Categoría</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Precio</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Stock</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Visibilidad</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="7" class="py-24 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 rounded-3xl bg-gray-50 flex items-center justify-center mb-6">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300">
                                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-900">No hay productos registrados</h3>
                                        <p class="text-[13px] text-gray-400 font-medium mt-1">Intenta ajustar tus filtros de búsqueda</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $p): ?>
                                <tr class="hover:bg-gray-50/50 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-100 flex-shrink-0 overflow-hidden flex items-center justify-center">
                                                <?php if (!empty($p['image'])): ?>
                                                    <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-full h-full object-cover">
                                                <?php else: ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300">
                                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                        <circle cx="9" cy="9" r="2" />
                                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                    </svg>
                                                <?php endif; ?>
                                            </div>
                                            <a href="/Facturacion_Electronica/productos/ver/<?= $p['id'] ?>" class="text-[11px] font-bold text-[#A30D2D] hover:text-[#70001f] transition-colors tracking-wide uppercase truncate block" title="<?= htmlspecialchars($p['name']) ?>">
                                                <?= htmlspecialchars($p['name']) ?>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-md text-[11px] font-bold uppercase tracking-tight">
                                            <?= htmlspecialchars($p['sku'] ?: '---') ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-[11px] text-gray-400 font-bold uppercase tracking-wider"><?= htmlspecialchars($p['category_name'] ?: 'Sin Categoría') ?></span>
                                            <span class="text-[11px] font-semibold text-gray-700 truncate"><?= htmlspecialchars($p['category_name'] ?: '---') ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="text-[11px] font-bold text-gray-900 tracking-tight">S/ <?= number_format($p['sale_price'], 2) ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                        $stockColor = $p['current_stock'] <= $p['min_stock'] ? 'bg-red-50 text-red-600 border-red-100' : 'bg-emerald-50 text-emerald-600 border-emerald-100';
                                        ?>
                                        <span class="px-3 py-1 <?= $stockColor ?> rounded-full text-[11px] font-bold border">
                                            <?= $p['current_stock'] ?> uds
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if ($p['is_visible']): ?>
                                            <button @click="toggleStatus(<?= $p['id'] ?>)" class="flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[11px] font-bold w-full border border-emerald-100 uppercase tracking-tighter hover:bg-emerald-100 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                Visible
                                            </button>
                                        <?php else: ?>
                                            <button @click="toggleStatus(<?= $p['id'] ?>)" class="flex items-center gap-1.5 px-3 py-1 bg-gray-50 text-gray-400 rounded-full text-[11px] font-bold w-full border border-gray-100 uppercase tracking-tighter hover:bg-gray-100 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M9.88 9.88l-3.29-3.29m7.53 7.53l-3.29-3.29M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7ZM1 1l22 22" />
                                                </svg>
                                                Oculto
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <div class="flex items-center gap-1 p-1 bg-gray-50 rounded-lg border border-gray-100">
                                                <a href="/Facturacion_Electronica/productos/ver/<?= $p['id'] ?>" class="p-1.5 text-gray-400 hover:text-blue-600 transition-colors rounded-md hover:bg-white hover:shadow-sm" title="Ver Detalles">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                </a>
                                                <a href="/Facturacion_Electronica/productos/editar/<?= $p['id'] ?>" class="p-1.5 text-gray-400 hover:text-amber-600 transition-colors rounded-md hover:bg-white hover:shadow-sm" title="Editar">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                                        <path d="m15 5 4 4" />
                                                    </svg>
                                                </a>
                                                <button @click="deleteProduct(<?= $p['id'] ?>)" class="p-1.5 text-red-400 hover:text-red-600 transition-colors rounded-md hover:bg-white hover:shadow-sm" title="Eliminar">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 6h18" />
                                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                        <line x1="10" x2="10" y1="11" y2="17" />
                                                        <line x1="14" x2="14" y1="11" y2="17" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>

            <!-- Pagination Controls (Premium Style) -->
            <div class="px-7 py-5 flex flex-col md:flex-row items-center justify-between gap-4 bg-white border-t border-gray-100">
                <div class="text-[11.5px] text-slate-400 font-bold uppercase tracking-[0.08em]">
                    Mostrando <span class="text-slate-500"><?= ($pagination['current_page'] - 1) * $pagination['limit'] + 1 ?></span> a
                    <span class="text-slate-500"><?= min($pagination['current_page'] * $pagination['limit'], $pagination['total_records']) ?></span> de
                    <span class="text-slate-500"><?= $pagination['total_records'] ?></span> productos
                </div>

                <nav class="flex items-center gap-2.5">
                    <button @click="fetchResults(<?= max(1, $pagination['current_page'] - 1) ?>)"
                        :disabled="currentPage <= 1"
                        class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="15 18 9 12 15 6" />
                        </svg>
                        Anterior
                    </button>

                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8b0032] text-white text-[14px] font-[800] shadow-[0_2px_8px_rgba(139,0,50,0.3)]">
                        <?= $pagination['current_page'] ?>
                    </span>

                    <button @click="fetchResults(<?= min($pagination['total_pages'], $pagination['current_page'] + 1) ?>)"
                        :disabled="currentPage >= totalPages"
                        class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
                        Siguiente
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>
                </nav>
            </div>