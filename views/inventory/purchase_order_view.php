<div class="space-y-8 animate-fade-in p-8">
    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Orden <?php echo $order['invoice_number']; ?></h1>
                <p class="text-sm text-gray-500 font-medium">Detalle completo del requerimiento de mercadería</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="/Facturacion_Electronica/inventario/ordenes-compra"
                class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Regresar
            </a>
        </div>
    </div>

    <!-- Info Grid (Cloned from transfer_view.php) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Supplier Card -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-muted-foreground text-sm font-medium">Proveedor</span>
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-sm  transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z" />
                        <path d="m3 9 2.45-4.91A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.79 1.09L21 9" />
                    </svg>
                </div>
            </div>
            <div>
                <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-1 truncate"><?php echo $order['supplier_name']; ?></h3>
                <p class="text-[10px] text-muted-foreground mt-1">EMISORA DEL REQUERIMIENTO</p>
            </div>
        </div>

        <!-- Destination Card -->
        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-muted-foreground text-sm font-medium">Sucursal Destino</span>
                <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-sm  transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                </div>
            </div>
            <div>
                <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-1 truncate"><?php echo $order['branch_name']; ?></h3>
                <p class="text-[10px] text-muted-foreground mt-1">RECEPTORA DEL REQUERIMIENTO</p>
            </div>
        </div>

        <!-- Status Card -->
        <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-sm border-b-4 border-amber-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-muted-foreground text-sm font-medium">Estado Actual</span>
                <div class="h-10 w-10 rounded-xl bg-red-50 text-[#A30D2D] flex items-center justify-center shadow-sm  transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>
            <div>
                <span class="inline-flex px-3 py-1 bg-[#1e293b] text-white text-[11px] font-bold uppercase tracking-widest rounded-lg shadow-sm mb-1">
                    <?php echo $order['status']; ?>
                </span>
                <p class="text-[10px] text-muted-foreground mt-1"><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></p>
            </div>
        </div>
    </div>
    <!-- Items Table (Cloned from transfer_view.php) -->
    <div class=" bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
        <!-- Dashboard-style Padded Container -->
        <div class="p-6">
            <h2 class="text-xl font-bold text-slate-800 tracking-tight mb-1">Productos Detallados</h2>
            <p class="text-sm text-gray-500 font-medium mb-6"><?= count($order['items']) ?> productos en este requerimiento</p>

            <div class="overflow-x-auto  pb-6">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-y border-gray-100">
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider rounded-l-2xl">Producto</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Cantidad</th>
                            <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider">Costo Unit.</th>
                            <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider  rounded-r-2xl">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($order['items'] as $item): ?>
                            <tr class="transition-colors hover:bg-gray-50/30 h-20 group">
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="text-[11px] font-semibold text-gray-900 truncate uppercase tracking-tight"><?= $item['name'] ?></span>
                                        <div class="flex items-center gap-1.5 px-2 py-0.5 bg-slate-50 border border-slate-100 rounded text-[10px] font-bold text-slate-400">
                                            <svg class="text-gray-400 font-bold" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                            </svg>
                                            <span class="truncate uppercase"><?= $item['sku'] ?? 'S/SKU' ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <span class="bg-gray-50 text-gray-600 px-3 py-1 rounded-lg text-xs font-bold border border-gray-100">
                                        <?= $item['quantity'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <span class="text-[11px] font-medium text-gray-400 uppercase tracking-tighter tabular-nums">S/ <?= number_format($item['price'], 2) ?></span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <span class="text-[11px] font-black text-gray-900 tabular-nums">S/ <?= number_format(($item['quantity'] * $item['price']), 2) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Section (Cloned from transfer_view.php) -->
        <div class="p-6 bg-slate-50/50  border-slate-100 flex justify-between items-center">
            <div class="text-slate-500">
                <p class="text-[11px] font-bold uppercase tracking-widest mb-4">NOTAS DEL REQUERIMIENTO</p>
                <div class="flex items-start gap-3">
                    <div class="w-1 h-8 bg-[#A30D2D] rounded-full shrink-0"></div>
                    <p class="text-xs font-medium text-gray-600 italic leading-relaxed">
                        <?= !empty($order['notes']) ? $order['notes'] : 'Sin observaciones adicionales.' ?>
                    </p>
                </div>
            </div>

            <div class="bg-slate-900 px-10 py-5 rounded-2xl shadow-xl shadow-slate-200 flex flex-col items-end border border-slate-800">
                <span class="text-xs font-black text-white uppercase tracking-tight  border-slate-100 mb-1">Inversión Total</span>
                <span class="text-3xl font-bold text-white tabular-nums">S/ <?= number_format($order['total'], 2) ?></span>
            </div>
        </div>
    </div>
</div>