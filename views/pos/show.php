<?php
$statusColors = [
    'Completado' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'dot' => 'bg-emerald-500'],
    'Pendiente' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'border' => 'border-amber-100', 'dot' => 'bg-amber-500'],
    'Anulado' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'border' => 'border-rose-100', 'dot' => 'bg-rose-500'],
];
$status = $statusColors[$sale['status']] ?? ['bg' => 'bg-gray-50', 'text' => 'text-gray-600', 'border' => 'border-gray-100', 'dot' => 'bg-gray-400'];
?>

<div class="p-8 space-y-6">
    <div class="flex flex-col gap-4">

        <!-- Navbar Superior Premium -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
            <div class="flex items-center gap-6">
                <div class="hidden sm:block">
                    <h1 class="text-2xl font-bold tracking-tight">Comprobante Electrónico</h1>
                    <p class="text-sm text-gray-500 font-medium">Visualización en Tiempo Real</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-2xl border border-gray-100 shadow-sm">
                        <span class="w-2 h-2 rounded-full <?php echo $status['dot']; ?> animate-pulse"></span>
                        <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Sincronizado</span>
                    </div>
                    <div class="px-5 py-2 <?php echo $status['bg'] . ' ' . $status['text'] . ' ' . $status['border']; ?> border text-[11px] font-black uppercase rounded-2xl shadow-sm tracking-widest">
                        <?php echo $sale['status']; ?>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="/Facturacion_Electronica/ventas/historial" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    Regresar
                </a>
            </div>
        </div>

        <?php
        // Construct the URL for direct digital access
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $baseUrl = $protocol . '://' . $host . '/Facturacion_Electronica';
        $qrUrlData = $baseUrl . '/ventas/ver/' . $sale['id'];
        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qrUrlData);
        ?>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Columna Izquierda: Información y Branding -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Hero Header Box -->
                <div class="relative bg-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl shadow-slate-900/20 group">
                    <!-- Branding Background -->
                    <div class="absolute top-0 right-0 w-full h-full opacity-20 pointer-events-none">
                        <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-[#A30D2D] rounded-full blur-[120px]"></div>
                        <div class="absolute bottom-[-10%] left-[-10%] w-64 h-64 bg-blue-600 rounded-full blur-[100px]"></div>
                    </div>

                    <div class="relative p-8 md:p-12 flex flex-col md:flex-row justify-between gap-10">
                        <div class="space-y-6">
                            <div class="inline-flex items-center gap-3 px-4 py-2 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                <span class="text-xs font-bold text-white/90 uppercase tracking-widest"><?php echo $sale['voucher_type']; ?> ELECTRÓNICA</span>
                            </div>

                            <div class="space-y-2">
                                <h2 class="text-6xl md:text-7xl font-black text-white tracking-tighter leading-none">
                                    <?php echo $sale['voucher_number']; ?>
                                </h2>
                                <p class="text-lg text-white font-semibold tracking-tight">Sede: <?php echo $sale['branch_name'] ?: 'Sucursal Principal'; ?></p>
                            </div>

                            <div class="flex flex-wrap items-center gap-8">
                                <div class="space-y-1">
                                    <p class="text-[10px] font-black text-white uppercase tracking-widest">Fecha Emisión</p>
                                    <p class="text-sm font-bold text-white"><?php echo date('d M, Y', strtotime($sale['created_at'])); ?></p>
                                </div>
                                <div class="w-px h-8 bg-slate-800"></div>
                                <div class="space-y-1">
                                    <p class="text-[10px] font-black text-white uppercase tracking-widest">Hora Registro</p>
                                    <p class="text-sm font-bold text-white"><?php echo date('h:i:s A', strtotime($sale['created_at'])); ?></p>
                                </div>
                                <div class="w-px h-8 bg-slate-800"></div>
                                <div class="space-y-1">
                                    <p class="text-[10px] font-black text-white uppercase tracking-widest">Items</p>
                                    <p class="text-sm font-bold text-white"><?php echo count($sale['items']); ?> Productos</p>
                                </div>
                            </div>
                        </div>

                        <!-- Mini QR / Info Box -->
                        <div class="flex flex-col items-center md:items-end justify-between py-2">
                            <div class="w-32 h-32 bg-white rounded-3xl p-2 shadow-inner group-hover:scale-105 transition-transform duration-500 flex items-center justify-center overflow-hidden">
                                <img src="<?= $qrUrl ?>" alt="QR Code" class="w-full h-full object-contain image-rendering-pixelated">
                            </div>
                            <div class="text-center md:text-right">
                                <p class="text-[10px] font-black text-white uppercase tracking-widest mb-1">Total Comprobante</p>
                                <p class="text-4xl font-black text-white tracking-tighter">S/ <?php echo number_format($sale['total'], 2); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bento Info Boxes -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Empresa Box -->
                    <div class="shadow-xl shadow-slate-200/50 rounded-[2rem] p-8 border border-gray-100 shadow-sm hover:shadow-md transition-all space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-[#A30D2D]/5 text-[#A30D2D] flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 20V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14" />
                                    <path d="M2 10h20" />
                                    <path d="M2 14h20" />
                                    <path d="M2 18h20" />
                                    <rect x="8" y="2" width="8" height="4" rx="1" />
                                </svg>
                            </div>
                            <h3 class="text-lg text-2xl font-bold tracking-tight">Emisor</h3>
                        </div>
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <p class="text-[9px] Text-xs font-black text-gray-900 uppercase tracking-tight">Razon Social</p>
                                <p class="text-sm font-bold text-gray-800 uppercase"><?php echo $company['company_name'] ?: '---'; ?></p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <p class="text-[9px] Text-xs font-black text-gray-900 uppercase tracking-tight">RUC</p>
                                    <p class="text-sm font-bold text-gray-800"><?php echo $company['ruc'] ?: '---'; ?></p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[9px] Text-xs font-black text-gray-900 uppercase tracking-tight">Teléfono</p>
                                    <p class="text-sm font-bold text-gray-800"><?php echo $company['phone'] ?: '---'; ?></p>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <p class="text-[9px] Text-xs font-black text-gray-900 uppercase tracking-tight">Dirección Fiscal</p>
                                <p class="text-sm font-bold text-gray-800 italic"><?php echo $company['address'] ?: '---'; ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Cliente Box -->
                    <div class="shadow-xl shadow-slate-200/50 rounded-[2rem] p-8 border border-gray-100 shadow-sm hover:shadow-md transition-all space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </div>
                            <h3 class="text-lg text-2xl font-bold tracking-tight">Receptor</h3>
                        </div>
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <p class="text-[9px] Text-xs font-black text-gray-900 uppercase tracking-tight">Nombre / Razón Social</p>
                                <p class="text-sm font-bold text-gray-800 uppercase"><?php echo $sale['customer_name'] ?: 'Público General'; ?></p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-[9px] Text-xs font-black text-gray-900 uppercase tracking-tight">Nro Documento</p>
                                <p class="text-sm font-bold text-indigo-600"><?php echo $sale['document_number'] ?: '---'; ?></p>
                            </div>
                            <?php if (!empty($sale['customer_address'])): ?>
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Dirección</p>
                                    <p class="text-sm font-bold text-gray-800"><?php echo $sale['customer_address']; ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Products Modern Table -->
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="text-lg text-2xl font-bold tracking-tight flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#A30D2D]">
                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                            Detalle del Documento
                        </h3>
                    </div>
                    <div class="overflow-x-auto px-6 pb-6">
                        <table class="w-full text-left border-collaps">
                            <thead class="bg-gray-50/50 border-y border-gray-100">
                                <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                                    <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Item</th>
                                    <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Cant.</th>
                                    <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right">P. Unitario</th>
                                    <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right rounded-r-2xl">S. Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php foreach ($sale['items'] as $item): ?>
                                    <tr class="group hover:bg-gray-50/40 transition-colors">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 group-hover:border-[#A30D2D]/20 group-hover:bg-[#A30D2D]/5 group-hover:text-[#A30D2D] transition-all">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900 tracking-tight uppercase"><?php echo $item['product_name']; ?></p>
                                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-0.5"><?php echo $item['sku'] ?: 'S/ SKU'; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 text-center">
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-gray-50 border border-gray-100 text-gray-900 font-black text-xs"><?php echo $item['qty']; ?></span>
                                        </td>
                                        <td class="px-8 py-6 text-right font-bold text-gray-500 text-sm">
                                            S/ <?php echo number_format($item['price'], 2); ?>
                                        </td>
                                        <td class="px-8 py-6 text-right font-black text-gray-900">
                                            S/ <?php echo number_format($item['qty'] * $item['price'], 2); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Columna Derecha: Totales y Acciones -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Status Timeline Bento Box -->
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-full translate-x-16 -translate-y-16 pointer-events-none"></div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight uppercase   mb-8 relative">Proceso del Documento</h3>

                    <div class="space-y-8 relative">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-black text-gray-900 uppercase tracking-tight">Venta Generada</p>
                                <p class="text-[10px] text-gray-400 font-bold"><?php echo date('d/m/Y, h:i A', strtotime($sale['created_at'])); ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full <?php echo $sale['status'] === 'Anulado' ? 'bg-rose-100 text-rose-600 border-rose-200' : 'bg-emerald-100 text-emerald-600 border-emerald-200'; ?> flex items-center justify-center shrink-0 border shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-black text-gray-900 uppercase tracking-tight"><?php echo $sale['status'] === 'Anulado' ? 'Venta Anulada' : 'Pago Confirmado'; ?></p>
                                <p class="text-[10px] text-gray-400 font-bold">Estado: <?php echo $sale['status']; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-black text-gray-900 uppercase tracking-tight">Comprobante Listo</p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Disponible para impresión</p>
                            </div>
                        </div>
                        <!-- Line connecting dots -->
                        <div class="absolute top-8 left-4 bottom-8 w-px bg-gray-100 -z-10"></div>
                    </div>
                </div>

                <!-- Resumen Totales Bento Box -->
                <div class="bg-gray-900 rounded-[2.5rem] p-8 text-white space-y-6 shadow-2xl shadow-gray-900/30">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest">Resumen Financiero</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-white font-bold uppercase tracking-wider">Subtotal Gravada</span>
                            <span class="font-black">S/ <?php echo number_format($sale['total'] / 1.18, 2); ?></span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-white font-bold uppercase tracking-wider">Descuentos</span>
                            <span class="font-black text-white/50">S/ 0.00</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-white font-bold uppercase tracking-wider">IGV (18.00%)</span>
                            <span class="font-black">S/ <?php echo number_format($sale['total'] - ($sale['total'] / 1.18), 2); ?></span>
                        </div>

                        <div class="pt-6 border-t border-slate-800">
                            <div class="flex flex-col items-end gap-1">
                                <span class="text-[10px] font-black text-[#A30D2D] uppercase tracking-[0.2em]">Importe Total</span>
                                <span class="text-5xl font-black tracking-tighter">S/ <?php echo number_format($sale['total'], 2); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/5 rounded-2xl p-4 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-[#A30D2D] flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg>
                        </div>
                        <div class="text-[10px] font-bold text-white uppercase leading-loose tracking-widest">
                            Representación del Sol en Perú (PEN)
                        </div>
                    </div>
                </div>

                <!-- Mini Audit Box -->
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden p-6 border bg-gray-50/50 space-y-4 shadow-sm">
                    <div class="flex items-center gap-3 text-white bg-[#1e293b] p-3 rounded-2xl shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                            <path d="M7 8h10" />
                            <path d="M7 12h10" />
                            <path d="M7 16h10" />
                        </svg>
                        <span class="text-xs font-black uppercase tracking-tight">Pista de Auditoría</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-[10px]">
                            <span class="ext-xs font-black text-gray-900 uppercase tracking-tight">Usuario</span>
                            <span class="text-indigo-900 font-black uppercase italic"><?php echo $sale['seller_name'] ?: 'SYSTEM'; ?></span>
                        </div>
                        <div class="flex justify-between items-center text-[10px]">
                            <span class="ext-xs font-black text-gray-900 uppercase tracking-tight">Sucursal ID</span>
                            <span class="text-indigo-900 font-black italic">BR-<?php echo str_pad($sale['branch_id'] ?? 1, 3, '0', STR_PAD_LEFT); ?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Sticky Bottom Actions Bar Premium -->
        <div class="sticky bottom-6 mt-12 z-[100]">
            <div class="bg-gray-900/95 backdrop-blur-xl p-4 md:p-6 rounded-[2.5rem] border border-white/10 shadow-2xl overflow-hidden group">
                <!-- Subtle Gradient Line -->
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-48 h-[2px] bg-gradient-to-r from-transparent via-[#A30D2D] to-transparent opacity-50"></div>

                <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white/40 hover:bg-white/10 hover:text-white/80 hover:border-white/20 transition-all duration-500 group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:rotate-12 transition-transform duration-500">
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                <rect x="6" y="14" width="12" height="8" rx="1" />
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-[9px] font-black text-white uppercase tracking-widest mb-0.5">Control de Documentos</p>
                            <p class="text-xs font-bold text-white tracking-tight">Seleccione una acción para proceder</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 justify-center">
                        <a href="/Facturacion_Electronica/pos/print/ticket?id=<?php echo $sale['id']; ?>" target="_blank" class="flex items-center gap-3 px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] text-white hover:bg-white hover:text-black hover:shadow-xl hover:shadow-white/10 transition-all duration-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 6 2 18 2 18 9" />
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                <rect width="12" height="8" x="6" y="14" />
                            </svg>
                            Imprimir Ticket
                        </a>
                        <a href="/Facturacion_Electronica/pos/print/a4?id=<?php echo $sale['id']; ?>" target="_blank" class="flex items-center gap-3 px-6 py-4 bg-white border-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] text-slate-900 hover:bg-slate-100 hover:scale-[1.02] active:scale-95 transition-all duration-500 shadow-xl shadow-white/5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" x2="12" y1="15" y2="3" />
                            </svg>
                            Exportar PDF A4
                        </a>

                        <?php if ($sale['status'] !== 'Anulado'): ?>
                            <div class="w-px h-8 bg-white/10 mx-2"></div>
                            <button onclick="cancelSale(<?php echo $sale['id']; ?>)" class="flex items-center gap-3 px-6 py-4 bg-rose-500/10 border border-rose-500/20 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] text-rose-500 hover:bg-rose-600 hover:text-white hover:shadow-xl hover:shadow-rose-600/30 transition-all duration-500">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="m15 9-6 6" />
                                    <path d="m9 9 6 6" />
                                </svg>
                                Anular
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    async function cancelSale(id) {
        const result = await PremiumAlert.fire({
            title: '¿Anular Venta?',
            text: '¿Estás seguro de que deseas anular esta venta? Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: premiumConfirmBtn('Sí, anular', 'trash'),
            cancelButtonText: premiumCancelBtn('Volver', 'back')
        });

        if (!result.isConfirmed) return;

        try {
            const response = await fetch('/Facturacion_Electronica/pos/cancelSale', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: id
                })
            });
            const result = await response.json();

            if (result.success) {
                if (window.PremiumAlert) {
                    PremiumAlert.fire({
                        icon: 'success',
                        title: 'Venta Anulada',
                        text: result.message,
                        timer: 2000
                    }).then(() => location.reload());
                } else {
                    alert(result.message);
                    location.reload();
                }
            } else {
                if (window.PremiumAlert) {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message
                    });
                } else {
                    alert(result.message);
                }
            }
        } catch (error) {
            console.error('Error cancelling sale:', error);
        }
    }
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');

    body {
        font-family: 'Outfit', sans-serif;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }

    /* Print Overrides */
    @media print {

        .sticky,
        a,
        button,
        .navbar,
        .actions-bar,
        .no-print {
            display: none !important;
        }

        body {
            background: white !important;
            color: black !important;
            width: 100% !important;
            height: auto !important;
            overflow: visible !important;
        }

        .min-h-screen, .flex, .grid {
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        div {
            overflow: visible !important;
        }

        .max-w-6xl {
            max-width: 100% !important;
        }
        
        .bg-slate-900, .bg-gray-900 {
            background-color: #f1f5f9 !important;
            color: black !important;
        }
        
        .text-white {
            color: black !important;
        }
    }
</style>