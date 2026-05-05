<div x-data="transferViewComponent(<?= $transfer['id'] ?>)" class="p-6 space-y-8 animate-fade-in max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 bg-slate-100 text-slate-500 text-[9px] font-bold uppercase tracking-wider rounded border border-slate-200">Logística e Inventarios</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Traspaso TR-<?= str_pad($transfer['id'], 5, '0', STR_PAD_LEFT) ?></h1>
            <p class="text-sm text-gray-500 font-medium">Detalle completo del movimiento de mercadería entre almacenes</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Receive Button -->
            <?php if ($transfer['status'] === 'Pendiente'): ?>
                <button @click="completeTransfer" :disabled="loading"
                    class="group bg-emerald-600 text-white hover:bg-emerald-700 px-6 py-3 rounded-xl text-[11px] font-bold uppercase tracking-widest shadow-lg shadow-emerald-900/10 transition-all flex items-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    <div x-show="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                    RECIBIR TRASPASO
                </button>
            <?php endif; ?>

            <a href="/Facturacion_Electronica/inventario/traspasos" class="group bg-[#A30D2D] text-white hover:bg-[#7a0022] px-6 py-3 rounded-xl text-[11px] font-bold uppercase tracking-widest shadow-lg shadow-red-900/10 transition-all flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                REGRESAR
            </a>
        </div>
    </div>

    <!-- Info Cards Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Origin Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm relative overflow-hidden flex flex-col justify-between h-36 p-6 border-b-4 border-b-blue-500 transition-all hover:shadow-md group">
            <div class="flex justify-between items-start">
                <span class="text-muted-foreground text-sm font-medium">Sucursal Origen</span>
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-sm  transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z" />
                        <path d="m3 9 2.45-4.91A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.79 1.09L21 9" />
                    </svg>
                </div>
            </div>
            <div>
                <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-1 truncate"><?= $transfer['from_branch'] ?></h3>
                <p class="text-[10px] text-muted-foreground mt-1">EMISORA DEL TRASPASO</p>
            </div>
        </div>

        <!-- Destination Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm relative overflow-hidden flex flex-col justify-between h-36 p-6 border-b-4 border-b-amber-500 transition-all hover:shadow-md group">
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
                <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-1 truncate"><?= $transfer['to_branch'] ?></h3>
                <p class="text-[10px] text-muted-foreground mt-1">RECEPTORA DEL TRASPASO</p>
            </div>
        </div>

        <!-- Status Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm relative overflow-hidden flex flex-col justify-between h-36 p-6 border-b-4 border-b-[#A30D2D] transition-all hover:shadow-md group">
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
                    <?= $transfer['status'] ?>
                </span>
                <p class="text-[10px] text-muted-foreground mt-1"><?= date('d/m/Y', strtotime($transfer['created_at'])) ?></p>
            </div>
        </div>
    </div>

    <!-- Product Table Section -->
    <!-- Table Section --    Table Section -->
    <div x-data="{ searchTerm: '' }" class="rounded-xl border-2 border-slate-100 shadow-xl overflow-hidden flex flex-col bg-white mb-24 transition-all hover:shadow-2xl hover:shadow-slate-200/50">
        <!-- Dashboard-style Padded Container -->
        <div class="p-6">
            <h2 class="text-xl font-bold text-slate-800 tracking-tight mb-1">Productos Detallados</h2>
            <p class="text-sm text-gray-500 font-medium mb-6"><?= count($transfer['items']) ?> productos en este traspaso</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-y border-gray-100">
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider rounded-l-2xl">Producto</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Cantidad</th>
                            <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider">Costo Unit.</th>
                            <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider rounded-r-2xl">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($transfer['items'] as $item): ?>
                            <tr x-show="'<?= strtolower($item['product_name']) ?>'.includes(searchTerm.toLowerCase()) || '<?= strtolower($item['sku']) ?>'.includes(searchTerm.toLowerCase())"
                                class="transition-colors hover:bg-gray-50/30 h-16 group">
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="text-[11px] font-semibold text-gray-900 truncate"><?= $item['product_name'] ?></span>
                                        <div class="flex items-center gap-1.5">
                                            <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                            </svg>
                                            <span class="text-[11px] text-gray-400 font-semibold truncate"><?= $item['sku'] ?></span>
                                        </div>
                                    </div>
            </div>
            </td>
            <td class="px-6 py-3 text-center">
                <span class="bg-gray-50 text-gray-600 px-3 py-1 rounded-lg text-xs font-bold border border-gray-100">
                    <?= $item['qty'] ?>
                </span>
            </td>
            <td class="px-6 py-3 text-right">
                <span class="text-[11px] font-medium text-gray-600">S/ <?= number_format($item['purchase_price'] ?? 0, 2) ?></span>
            </td>
            <td class="px-6 py-3 text-right">
                <span class="text-[11px] font-bold text-gray-900">S/ <?= number_format(($item['qty'] * ($item['purchase_price'] ?? 0)), 2) ?></span>
            </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        </table>
        </div>

        <!-- Footer Section inside the same padded container -->
        <div class="p-2 bg-slate-50/50 border-t border-slate-100 flex justify-between items-center">
            <div class="text-slate-500">
                <p class="text-[11px] font-bold uppercase tracking-widest mb-4">NOTAS DEL REQUERIMIENTO</p>
                <div class="flex items-start gap-3">
                    <div class="w-1 h-8 bg-[#A30D2D] rounded-full shrink-0"></div>
                    <p class="text-xs font-medium text-gray-600 italic leading-relaxed">
                        <?= !empty($transfer['notes']) ? $transfer['notes'] : 'Sin observaciones adicionales.' ?>
                    </p>
                </div>
            </div>

            <div class="p-8 bg-slate-50/50 border-t border-slate-100 flex justify-between items-center">
                <div class="bg-slate-900 px-10 py-5 rounded-2xl shadow-xl shadow-slate-200 flex flex-col items-end border border-slate-800">
                    <span class="text-xs font-black text-white uppercase tracking-tight  border-slate-100 mb-1">Inversión Total</span>
                    <span class="text-3xl font-bold text-white tabular-nums">S/ <?= number_format($transfer['total_investment'], 2) ?></span>
                </div>
            </div>

        </div>
    </div>
</div>
</div>

</div>
</div>
</div>
</div>