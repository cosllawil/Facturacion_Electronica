<div class="p-8 space-y-6 max-w-7xl mx-auto" x-data="inventoryDashboard()">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Inventario</h1>
            <p class="text-sm text-gray-500 font-medium">Control de stock, movimientos y traspasos entre ubicaciones</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/Facturacion_Electronica/inventario/movimientos/nuevo" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus size-4">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                Nuevo Movimiento
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid (4 Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Productos con Stock</span>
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
                    <span class="text-3xl font-black text-gray-950"><?= number_format($metrics['total_stock'] ?? 0) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">DISPONIBLES PARA VENTA</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>


        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Stock Bajo</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $metrics['low_stock'] ?? 0 ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">REQUIEREN REPOSICIÓN</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Valor Inventario</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950">S/ <?= number_format($metrics['total_value'] ?? 0, 2) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">VALOR INVENTARIO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Movimientos (MES)</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= number_format(($metrics['movements_in'] ?? 0) + ($metrics['movements_out'] ?? 0)) ?></span>
                    <p class="text-[10px] text-muted-foreground mt-1">ENTRADAS Y SALIDAS TOTAL</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>

    <!-- 5 Action Cards Row -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-5">
        <!-- Kardex -->
        <a href="/Facturacion_Electronica/inventario/kardex" class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50  hover:border-emerald-200 shadow-md hover:shadow-lg transition-all text-center flex flex-col items-center justify-center min-h-[140px]">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-3 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <path d="M8 13h2" />
                    <path d="M14 13h2" />
                    <path d="M8 17h2" />
                    <path d="M14 17h2" />
                </svg>
            </div>
            <span class="block text-[15px] font-bold text-gray-900 mb-1">Kardex</span>
            <span class="text-[10px] text-muted-foreground mt-1">VALORIZADO Y DETALLE</span>
        </a>

        <!-- Movimientos -->
        <a href="/Facturacion_Electronica/inventario/movimientos" class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 hover:border-blue-200 shadow-md hover:shadow-lg transition-all text-center flex flex-col items-center justify-center min-h-[140px]">
            <div class="w-12 h-12 bg-blue-50 text-blue-500 group-hover:bg-blue-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-3 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 3h5v5" />
                    <path d="M8 3H3v5" />
                    <path d="M21 3l-7.5 7.5" />
                    <path d="M3 3l7.5 7.5" />
                    <path d="M21 21l-7.5-7.5" />
                    <path d="M3 21l7.5-7.5" />
                    <path d="M16 21h5v-5" />
                    <path d="M8 21H3v-5" />
                </svg>
            </div>
            <span class="block text-[15px] font-bold text-gray-900 mb-1">Movimientos</span>
            <span class="text-[10px] text-muted-foreground mt-1">ENTRADAS Y SALIDAS</span>
        </a>

        <!-- Órdenes de Compra -->
        <a href="/Facturacion_Electronica/inventario/ordenes-compra" class="group bg-white p-6 rounded-2xl borderborder-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 hover:border-purple-200 shadow-md hover:shadow-lg transition-all text-center flex flex-col items-center justify-center min-h-[140px]">
            <div class="w-12 h-12 bg-cyan-50 text-cyan-500 group-hover:bg-cyan-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-3 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                    <polyline points="10 9 9 9 8 9" />
                </svg>
            </div>
            <span class="block text-[15px] font-bold text-gray-900 mb-1">Órdenes de Compra</span>
            <span class="text-[10px] text-muted-foreground mt-1">GESTIÓN DE COMPRAS</span>
        </a>

        <!-- Traspasos -->
        <a href="/Facturacion_Electronica/inventario/traspasos" class="group bg-white p-6 rounded-2xl borderborder-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50  hover:border-purple-200 shadow-md hover:shadow-lg transition-all text-center flex flex-col items-center justify-center min-h-[140px]">
            <div class="w-12 h-12 bg-purple-50 text-purple-500 group-hover:bg-purple-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-3 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="3" width="15" height="13" />
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                    <circle cx="5.5" cy="18.5" r="2.5" />
                    <circle cx="18.5" cy="18.5" r="2.5" />
                </svg>
            </div>
            <span class="block text-[15px] font-bold text-gray-900 mb-1">Traspasos</span>
            <span class="text-[10px] text-muted-foreground mt-1">MOVER ENTRE SEDES</span>
        </a>

        <!-- Ajustes -->
        <a href="/Facturacion_Electronica/inventario/ajustes" class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50  hover:border-gray-200 shadow-md hover:shadow-lg transition-all text-center flex flex-col items-center justify-center min-h-[140px]">
            <div class="w-12 h-12 bg-orange-50 text-orange-500 group-hover:bg-orange-500 group-hover:text-white rounded-2xl flex items-center justify-center mb-3 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                    <path d="m9 14 2 2 4-4" />
                </svg>
            </div>
            <span class="block text-[15px] font-bold text-gray-900 mb-1">Ajustes</span>
            <span class="text-[10px] text-muted-foreground mt-1">CONTEOS Y CORRECCIONES</span>
        </a>
    </div>

    <!-- Low Stock Alerts Section (New) -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-6 overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg text-2xl font-bold tracking-tight">Alertas de Stock Bajo</h2>
                    <p class="text-sm text-gray-500 font-medium">Productos que necesitan reposición inmediata</p>
                </div>
            </div>
            <a href="/Facturacion_Electronica/inventario/movimientos/nuevo" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-[13px] font-bold hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
                Registrar entrada
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7" />
                    <polyline points="7 7 17 7 17 17" />
                </svg>
            </a>
        </div>

        <div class="space-y-4 max-h-[420px] overflow-y-auto pr-1 custom-scrollbar">
            <?php if (!empty($lowStockProducts)): ?>
                <?php foreach ($lowStockProducts as $product): ?>
                    <div class="group relative bg-[#FFFBEB] border border-orange-100 rounded-[24px] p-5 hover:border-orange-200 transition-all flex items-center justify-between">
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                    <line x1="12" y1="22.08" x2="12" y2="12" />
                                </svg>
                            </div>
                            <div class="space-y-2">
                                <h4 class="text-[11px] font-bold text-gray-900 group-hover:text-[#A30D2D] transition-colors"><?= htmlspecialchars($product['name']) ?></h4>
                                <div class="flex items-center gap-3">
                                    <span class="px-2.5 py-1 bg-white border border-orange-100 text-[11px] font-bold text-gray-500 rounded-lg uppercase tracking-wider"><?= htmlspecialchars($product['sku']) ?></span>
                                    <span class="px-2.5 py-1 bg-white border border-orange-100 text-[11px] font-bold text-gray-700 rounded-lg flex items-center gap-1.5 uppercase tracking-wider shadow-sm">
                                        <div class="w-1.5 h-1.5 rounded-full bg-orange-400"></div>
                                        <?= htmlspecialchars($product['branch_name']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-[11px] font-black text-orange-500 tracking-tighter leading-none"><?= number_format($product['stock']) ?></div>
                            <div class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-1">Min: <?= number_format($product['min_stock']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="py-12 flex flex-col items-center justify-center border-2 border-dashed border-gray-100 rounded-[24px] bg-gray-50/50">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm mb-4">
                        <svg class="text-emerald-500" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-gray-900">¡Todo en orden!</p>
                    <p class="text-[13px] text-gray-500 mt-1">No hay productos con stock crítico en este momento</p>
                </div>
            <?php endif; ?>
        </div>

        <style>
            .custom-scrollbar::-webkit-scrollbar {
                width: 4px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #fee2e2;
                border-radius: 10px;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: #fecaca;
            }
        </style>
    </div>

    <!-- Bottom 2 Columns Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-4">

        <!-- Left Column: Sucursales -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 p-6 overflow-hidden">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-pink-50 text-[#A30D2D] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-[17px] font-bold text-gray-900">Sucursales</h3>
                    <p class="text-[13px] text-gray-500 mt-0.5">Ver catálogo y precios de venta</p>
                </div>
            </div>

            <div class="space-y-3">
                <?php if (!empty($branchMetrics)): ?>
                    <?php foreach ($branchMetrics as $branch): ?>
                        <a href="/Facturacion_Electronica/inventario/kardex?branch=<?= $branch['id'] ?>" class="group block bg-white rounded-xl border border-gray-100 p-4 hover:border-gray-300 hover:shadow-sm transition-all relative">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg bg-pink-50 text-[#A30D2D] flex items-center justify-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                        <polyline points="9 22 9 12 15 12 15 22" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-900 group-hover:text-[#A30D2D] transition-colors"><?= htmlspecialchars($branch['name']) ?></p>
                                    <p class="text-[11px] text-gray-500 mt-0.5"><?= htmlspecialchars($branch['type']) ?></p>
                                </div>
                            </div>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 group-hover:text-[#A30D2D] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="7" y1="17" x2="17" y2="7" />
                                    <polyline points="7 7 17 7 17 17" />
                                </svg>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-4 text-center text-sm font-medium text-gray-500 border border-dashed border-gray-200 rounded-xl">No hay sucursales registradas</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column: Gestión Adicional -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50 shadow-md p-6 flex flex-col">
            <div class="mb-6">
                <h3 class="text-[17px] font-bold text-gray-900">Gestión Adicional</h3>
                <p class="text-[13px] text-gray-500 mt-1">Accesos rápidos a otras funciones de inventario</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="/Facturacion_Electronica/inventario/proveedores" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-[10px] text-[13px] font-semibold hover:border-gray-300 hover:bg-gray-50 hover:shadow-sm transition-all">
                    <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="3" width="15" height="13" />
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                        <circle cx="5.5" cy="18.5" r="2.5" />
                        <circle cx="18.5" cy="18.5" r="2.5" />
                    </svg>
                    Proveedores
                </a>
                <a href="/Facturacion_Electronica/inventario/movimientos" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-[10px] text-[13px] font-semibold hover:border-gray-300 hover:bg-gray-50 hover:shadow-sm transition-all">
                    <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                        <polyline points="16 7 22 7 22 13" />
                    </svg>
                    Historial de Movimientos
                </a>
                <a href="/Facturacion_Electronica/productos" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-[10px] text-[13px] font-semibold hover:border-gray-300 hover:bg-gray-50 hover:shadow-sm transition-all">
                    <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                        <line x1="12" y1="22.08" x2="12" y2="12" />
                    </svg>
                    Ver Productos
                </a>
            </div>
        </div>
    </div>
</div>