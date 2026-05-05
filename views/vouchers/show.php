<?php
$statusColors = [
    'Completado' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'dot' => 'bg-emerald-500'],
    'Pendiente'  => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'border' => 'border-amber-100', 'dot' => 'bg-amber-500'],
    'Anulado'    => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'border' => 'border-rose-100', 'dot' => 'bg-rose-500'],
    'Aceptado'   => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'dot' => 'bg-emerald-500'],
    'Observado'  => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'border' => 'border-blue-100', 'dot' => 'bg-blue-500'],
    'Por Enviar' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-100', 'dot' => 'bg-indigo-500'],
];

// Lógica de estado dinámico SUNAT
$displayStatus = $sale['status'];
$statusKey = $sale['status'];

if (($sale['sunat_response_code'] ?? '') === '0') {
    $displayStatus = 'ACEPTADO por SUNAT';
    $statusKey = 'Aceptado';
} elseif ($sale['status'] === 'Completado' || $sale['status'] === 'Pendiente') {
    if (!empty($sale['cdr_path'])) {
        $displayStatus = 'OBSERVADO';
        $statusKey = 'Observado';
    } elseif (!empty($sale['xml_path'])) {
        $displayStatus = 'PENDIENTE DE ENVÍO';
        $statusKey = 'Por Enviar';
    } elseif ($sale['status'] === 'Completado') {
        $displayStatus = 'REGISTRADO LOCAL';
    }
}

$status = $statusColors[$statusKey] ?? ['bg' => 'bg-gray-50', 'text' => 'text-gray-600', 'border' => 'border-gray-100', 'dot' => 'bg-gray-400'];

$config = [
    'id' => $sale['id'],
    'number' => $sale['voucher_number'],
    'customerEmail' => $sale['customer_email'] ?? '',
    'hash' => $sale['hash_cpe'] ?? '',
    'isGenerated' => !empty($sale['xml_path']),
    'isCdrReceived' => !empty($sale['cdr_path']),
    'responseCode' => $sale['sunat_response_code'] ?? '',
    'responseDescription' => $sale['sunat_response_description'] ?? ''
];
?>

<div class="p-8 space-y-8" id="voucher-detail" x-data="vDetailState(<?= htmlspecialchars(json_encode($config), ENT_QUOTES) ?>)">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-5">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Comprobante de Venta N° <?= $sale['voucher_number'] ?></h1>
                <div class="flex items-center gap-2 mt-2">
                    <span class="px-4 py-1.5 bg-[#A30D2D]/5 text-[#A30D2D] border border-[#A30D2D]/10 rounded-full text-[10px] font-black uppercase tracking-[0.05em] shadow-sm flex items-center gap-2">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#A30D2D]/20 animate-pulse"></div>
                        <?= $sale['voucher_type'] ?> Electrónica
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full <?= $status['dot'] ?>" :class="cdrReceived ? 'bg-emerald-500' : (generated ? 'bg-indigo-500' : '<?= $status['dot'] ?>')"></span>
                    <span class="text-[10px] font-black <?= $status['text'] ?> uppercase tracking-widest" :class="cdrReceived ? 'text-emerald-600' : (generated ? 'text-indigo-600' : '<?= $status['text'] ?>')" x-text="cdrReceived ? 'ACEPTADO por SUNAT' : (generated ? 'PENDIENTE DE ENVÍO' : '<?= $displayStatus ?>')"></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="/Facturacion_Electronica/facturacion/comprobantes" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Regresar
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Details Column -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Items Card -->
            <div class="shadow-xl shadow-slate-200/50 rounded-[2.5rem] border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Detalle de Productos</h3>
                </div>
                <div class="overflow-x-auto px-7 pb-6">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50 border-y border-gray-100">
                            <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Descripción</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Cant.</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right">Unitario</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right rounded-r-2xl">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach ($sale['items'] as $item): ?>
                                <tr class="group transition-colors hover:bg-gray-50/30">
                                    <td class="px-8 py-6">
                                        <p class="text-[11px] font-bold text-gray-900 uppercase tracking-tight"><?= $item['product_name'] ?></p>
                                        <p class="text-[10px] font-bold text-gray-500 mt-0.5">SKU: <?= $item['sku'] ?: 'N/A' ?></p>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-block px-3 py-1 bg-white border border-gray-100 rounded-lg text-xs font-black text-gray-900"><?= number_format($item['qty'], 2) ?></span>
                                    </td>
                                    <td class="px-8 py-6 text-right text-[11px] font-bold text-gray-500">S/ <?= number_format($item['price'], 2) ?></td>
                                    <td class="px-8 py-6 text-right text-[11px] font-bold text-gray-900">S/ <?= number_format($item['subtotal'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Totals -->
                <div class="p-8 shadow-xl shadow-slate-200/50 flex flex-col items-end gap-2 text-right border-t border-gray-50">
                    <div class="flex items-center gap-10 w-full justify-between max-w-xs">
                        <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">Op. Gravada</span>
                        <span class="text-sm font-bold text-gray-900">S/ <?= number_format($sale['total'] / 1.18, 2) ?></span>
                    </div>
                    <div class="flex items-center gap-10 w-full justify-between max-w-xs">
                        <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">IGV (18%)</span>
                        <span class="text-sm font-bold text-gray-900">S/ <?= number_format($sale['total'] - ($sale['total'] / 1.18), 2) ?></span>
                    </div>
                    <div class="pt-4 mt-2 border-t border-gray-100 w-full max-w-xs flex items-center justify-between">
                        <span class="text-xs font-black text-[#A30D2D] uppercase tracking-widest">Monto Total</span>
                        <span class="text-2xl font-black text-gray-900 tracking-tighter">S/ <?= number_format($sale['total'], 2) ?></span>
                    </div>
                </div>
            </div>

            <!-- Audit Card -->
            <div class="bg-gray-900 rounded-[2.5rem] p-10 text-white relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:scale-110 transition-transform duration-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div class="relative z-10 space-y-6">
                    <h3 class="text-xs font-black text-[#FFD700] uppercase tracking-widest">Pista de Auditoría</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                        <div>
                            <p class="text-[10px] text-white font-bold uppercase tracking-widest mb-1">Registrado por</p>
                            <p class="text-xs font-bold text-white uppercase"><?= $sale['seller_name'] ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-white font-bold uppercase tracking-widest mb-1">Fecha Emisión</p>
                            <p class="text-xs font-bold text-white"><?= date('d/m/Y', strtotime($sale['created_at'])) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-white font-bold uppercase tracking-widest mb-1">Hora Sistema</p>
                            <p class="text-xs font-bold text-white"><?= date('H:i:s', strtotime($sale['created_at'])) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-white font-bold uppercase tracking-widest mb-1">Caja Terminal</p>
                            <p class="text-xs font-bold text-white">CAJA-001</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Column -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Receptor Card -->
            <div class="shadow-xl shadow-slate-200/50 rounded-[2.5rem] p-8 border border-gray-100 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Información del Receptor</h3>
                </div>
                <div class="space-y-4 pt-2">
                    <div>
                        <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-1 whitespace-nowrap">Nombre / Razón Social</p>
                        <p class="text-sm font-bold text-gray-800 uppercase leading-snug"><?= $sale['customer_name'] ?: 'Público General' ?></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-1">Documento</p>
                            <p class="text-sm font-bold text-gray-800"><?= $sale['document_number'] ?: '-----------' ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-1">Método Pago</p>
                            <p class="text-sm font-bold text-indigo-600 uppercase"><?= $sale['payment_method_name'] ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUNAT Process Card -->
            <div class="shadow-xl shadow-slate-200/50 rounded-[2.5rem] p-8 border border-gray-100 space-y-8 relative overflow-hidden">
                <div class="absolute -top-6 -right-6 w-32 h-32 bg-emerald-50 rounded-full opacity-50 blur-2xl"></div>
                <h3 class="text-lg text-2xl font-bold tracking-tight">Estatus de Sincronización</h3>

                <div class="space-y-8 relative">
                    <!-- Step 1: Firma -->
                    <div class="flex items-start gap-4">
                        <div :class="generated ? 'bg-emerald-500 text-white border-emerald-600/10 shadow-emerald-500/20' : 'bg-gray-100 text-gray-400 border-gray-200'" class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border transition-all duration-500 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-black text-gray-900 uppercase tracking-tight leading-none">Comprobante Firmado</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight" x-text="generated ? 'Capa de Seguridad OK' : 'Pendiente de firma'"></p>
                        </div>
                    </div>

                    <!-- Step 2: Envío -->
                    <div class="flex items-start gap-4">
                        <div :class="cdrReceived ? 'bg-emerald-500 text-white border-emerald-600/10 shadow-emerald-500/20' : 'bg-gray-100 text-gray-400 border-gray-200'" class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border transition-all duration-500 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-black text-gray-900 uppercase tracking-tight leading-none">Envío a SUNAT</p>
                            <p class="text-[11px] font-black uppercase tracking-widest transition-colors duration-500" :class="cdrReceived ? 'text-emerald-600' : 'text-gray-300'" x-text="cdrReceived ? 'SINCRONIZADO' : 'PENDIENTE'"></p>
                        </div>
                    </div>

                    <!-- Step 3: CDR -->
                    <div class="flex items-start gap-4">
                        <div :class="cdrReceived ? 'bg-emerald-500 text-white border-emerald-600/10 shadow-emerald-500/20' : 'bg-gray-100 text-gray-400 border-gray-200'" class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border transition-all duration-500 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-black text-gray-900 uppercase tracking-tight leading-none">CDR Recibido</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight" x-text="cdrReceived ? 'Constancia en almacenamiento' : 'Esperando Respuesta de Servidor'"></p>
                        </div>
                    </div>
                    <!-- Connecting line -->
                    <div class="absolute top-8 left-4 bottom-8 w-px bg-gray-100 -z-10"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Actions Bar (Senior Design) -->
    <div class="sticky bottom-8 z-[100] max-w-7xl mx-auto w-full">
        <div class="bg-gray-900/90 backdrop-blur-2xl ring-1 ring-white/10 p-6 rounded-[2.5rem] shadow-2xl flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-visible">
            <!-- Glow effect -->
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-red-600/20 blur-3xl rounded-full"></div>
            </div>

            <div class="flex items-center gap-4 relative">
                <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white/40 ring-1 ring-white/5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                        <rect x="6" y="14" width="12" height="8" rx="1" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-red-500 uppercase tracking-widest leading-none mb-1">Impresión Premium</p>
                    <p class="text-xs font-bold text-white tracking-tight">Seleccione formato de salida</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 justify-center relative">
                <!-- Dropdown Impresión -->
                <div class="relative group" x-data="{ open: false }">
                    <button @click="open = !open" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                            <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                            <rect x="6" y="14" width="12" height="8" rx="1" />
                        </svg>
                        <span>Imprimir Documento</span>
                        <svg :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-300">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <!-- Floating Menu -->
                    <div x-show="open" @click.outside="open = false" x-transition.origin.bottom class="absolute bottom-full left-0 mb-3 w-48 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden z-[110]">
                        <a href="/Facturacion_Electronica/pos/print/ticket?id=<?= $sale['id'] ?>" target="_blank" class="flex items-center gap-3 px-5 py-3.5 text-[10px] font-black uppercase text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all border-b border-gray-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                <rect x="6" y="14" width="12" height="8" rx="1" />
                            </svg>
                            Ticket 80mm
                        </a>
                        <a href="/Facturacion_Electronica/pos/print/ticket?id=<?= $sale['id'] ?>&size=58" target="_blank" class="flex items-center gap-3 px-5 py-3.5 text-[10px] font-black uppercase text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all border-b border-gray-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                <rect x="6" y="14" width="12" height="8" rx="1" />
                            </svg>
                            Ticket 58mm
                        </a>
                        <a href="/Facturacion_Electronica/pos/print/a4?id=<?= $sale['id'] ?>" target="_blank" class="flex items-center gap-3 px-5 py-3.5 text-[10px] font-black uppercase text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                <rect x="6" y="14" width="12" height="8" rx="1" />
                            </svg>
                            Hoja A4 (PDF)
                        </a>
                    </div>
                </div>

                <div class="w-px h-8 bg-white/10 mx-2"></div>

                <!-- Botón Generar XML -->
                <button
                    @click="generateXml"
                    x-show="!generated"
                    :disabled="loading"
                    class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                    <template x-if="!loading">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" x2="12" y1="15" y2="3" />
                            </svg>
                            Generar XML
                        </span>
                    </template>
                    <template x-if="loading">
                        <span class="flex items-center gap-2 animate-pulse">Procesando...</span>
                    </template>
                </button>

                <!-- BOTÓN NOTA DE CRÉDITO -->
                <?php if (($sale['sunat_response_code'] ?? '') === '0' && ($sale['voucher_type'] !== 'NOTA DE CREDITO') && ($sale['status'] !== 'Anulado')): ?>
                    <button @click="showModalNC = true"
                        class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Nota de Crédito
                    </button>
                <?php endif; ?>

                <!-- BOTÓN ANULAR -->
                <?php if ($sale['status'] !== 'Anulado' && ($sale['voucher_type'] !== 'NOTA DE CREDITO')): ?>
                    <button @click="showModalVoid = true"
                        class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Anular
                    </button>
                <?php endif; ?>

                <!-- Botón Enviar a SUNAT -->
                <button
                    @click="sendToSunat"
                    x-show="generated && !cdrReceived"
                    :disabled="sending"
                    class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                    <template x-if="!sending">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10v6M12 2v20M2 10l10-8 10 8-10 8-10-8Z" />
                            </svg>
                            Enviar a SUNAT
                        </span>
                    </template>
                    <template x-if="sending">
                        <span class="flex items-center gap-2 animate-pulse">Enviando a SUNAT...</span>
                    </template>
                </button>

                <!-- Indicador Aceptado y Descargas -->
                <div x-show="cdrReceived" class="flex flex-col items-center gap-1 group">
                    <div class="bg-[#54B4D3] text-white hover:bg-[#54B4D3]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                        Aceptado por SUNAT
                    </div>
                </div>

                <div class="flex items-center gap-2" x-show="generated">
                    <div class="w-px h-8 bg-white/10 mx-1"></div>
                    <a :href="'/Facturacion_Electronica/facturacion/comprobantes/descargar-xml/' + id" class="bg-[#0B70DF] text-white hover:bg-[#0B70DF]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 15V3" />
                            <path d="M17 10l-5 5-5-5" />
                            <path d="M20 16.24V19a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2.76" />
                        </svg>
                        XML
                    </a>
                    <a :href="'/Facturacion_Electronica/facturacion/comprobantes/descargar-cdr/' + id" x-show="cdrReceived" class="bg-[#E4A11B] text-white hover:bg-[#E4A11B]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 15V3" />
                            <path d="M17 10l-5 5-5-5" />
                            <path d="M20 16.24V19a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2.76" />
                        </svg>
                        CDR
                    </a>
                    <button @click="sendByEmail" class="bg-[#14A44D] text-white hover:bg-[#14A44D]/90 rounded-2xl px-6 py-3 text-xs font-bold uppercase tracking-widest shadow-xl shadow-red-900/20 transition-all flex items-center gap-2 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        Email
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ANULAR -->
    <template x-if="showModalVoid">
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm">
            <div @click.away="showModalVoid = false" class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-gray-900 leading-tight">Anular Comprobante</h3>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mt-1">Esta acción es irreversible</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Motivo de Anulación</label>
                            <textarea x-model="voidReason"
                                rows="3"
                                class="w-full px-4 py-3 rounded-2xl border-2 border-gray-100 focus:border-rose-500 focus:ring-0 transition-all text-sm font-medium resize-none"
                                placeholder="Ej: Error en el RUC del cliente..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-gray-50 flex gap-3">
                    <button @click="showModalVoid = false" class="flex-1 px-6 py-3 rounded-2xl bg-white text-gray-700 font-bold text-sm border border-gray-200 hover:bg-gray-100 transition-all">Cancelar</button>
                    <button @click="executeVoid()"
                        :disabled="isLoading"
                        class="flex-1 px-6 py-3 rounded-2xl bg-rose-500 text-white font-bold text-sm shadow-lg shadow-rose-200 hover:bg-rose-600 transition-all disabled:opacity-50">
                        <span x-show="!isLoading">Confirmar Anulación</span>
                        <span x-show="isLoading" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Procesando...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- MODAL NOTA DE CRÉDITO -->
    <template x-if="showModalNC">
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm">
            <div @click.away="showModalNC = false" class="bg-white rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-gray-900 leading-tight">Emitir Nota de Crédito</h3>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mt-1">Generación de Comprobante Referenciado</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Motivo SUNAT (Catálogo 09)</label>
                            <select x-model="ncReasonCode" class="w-full px-4 py-3 rounded-2xl border-2 border-gray-100 focus:border-amber-500 focus:ring-0 transition-all text-sm font-bold appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%236B7280%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E');">
                                <option value="01">01 - Anulación de la operación</option>
                                <option value="02">02 - Anulación por error en el RUC</option>
                                <option value="03">03 - Corrección por error en la descripción</option>
                                <option value="04">04 - Descuento global</option>
                                <option value="06">06 - Devolución total</option>
                                <option value="07">07 - Devolución por ítem</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Descripción del Motivo</label>
                            <textarea x-model="ncDescription"
                                rows="2"
                                class="w-full px-4 py-3 rounded-2xl border-2 border-gray-100 focus:border-amber-500 focus:ring-0 transition-all text-sm font-medium resize-none"
                                placeholder="Describa el detalle de la nota de crédito..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-gray-50 flex gap-3">
                    <button @click="showModalNC = false" class="flex-1 px-6 py-3 rounded-2xl bg-white text-gray-700 font-bold text-sm border border-gray-200 hover:bg-gray-100 transition-all">Cancelar</button>
                    <button @click="executeNC()"
                        :disabled="isLoading"
                        class="flex-1 px-6 py-3 rounded-2xl bg-amber-500 text-white font-bold text-sm shadow-lg shadow-amber-200 hover:bg-amber-600 transition-all disabled:opacity-50">
                        <span x-show="!isLoading">Emitir Nota</span>
                        <span x-show="isLoading" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Procesando...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Recovery Modal -->
    <div id="recovery-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">

        <div id="recovery-content"
            class="w-full max-w-md bg-white/95 backdrop-blur-lg rounded-[2rem] shadow-2xl border border-white/20 transform transition-all scale-95 opacity-0 duration-300 overflow-hidden">

            <div class="p-8 pb-4 relative">
                <button type="button"
                    @click="closeRecoveryModal()"
                    class="absolute top-6 right-6 p-2 text-gray-300 hover:text-gray-900 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>

                <h3 class="text-xl font-bold text-gray-900">Enviar Comprobante</h3>
                <p class="text-sm text-gray-400 mt-2">Ingresa el correo electrónico para enviar el comprobante de venta.</p>
            </div>

            <form id="recovery-form" @submit.prevent="submitRecoveryEmail($event)" class="p-8 pt-4 space-y-6">
                <div class="space-y-2">
                    <label for="recovery-email" class="text-[10px] font-bold text-gray-700 uppercase tracking-widest ml-1">
                        Correo electrónico
                    </label>

                    <div class="relative inner-glow rounded-2xl">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </span>

                        <input type="email"
                            id="recovery-email"
                            autocomplete="off"
                            class="block w-full pl-11 pr-4 py-3.5 border border-gray-200 bg-white rounded-2xl focus:bg-white focus:border-primary/20 transition-all text-sm outline-none"
                            placeholder="tu@correo.com" x-model="customerEmail">
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" id="btn-custom-send"
                        class="flex-1 py-3.5 bg-primary text-white font-semibold rounded-2xl hover:opacity-95 shadow-lg shadow-primary/10 transition-all text-sm flex items-center justify-center gap-2 group">
                        <span>Enviar comprobante</span>
                        <svg class="group-hover:translate-x-1 transition-transform" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="success-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">

        <div id="success-content"
            class="w-full max-w-sm bg-white/95 backdrop-blur-lg rounded-[2rem] shadow-2xl border border-white/20 transform transition-all scale-95 opacity-0 duration-300 overflow-hidden text-center p-10">

            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-6 text-emerald-500 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
            </div>

            <h3 class="text-xl font-bold text-gray-900 mb-2">¡Correo enviado!</h3>

            <p class="text-gray-400 text-sm mb-8 px-2">
                Revisa la bandeja de entrada de <br>
                <span id="success-email" class="text-gray-900 font-semibold"></span>
            </p>

            <button type="button"
                @click="closeSuccessModal()"
                class="w-full py-3.5 bg-gray-900 text-white text-sm font-semibold rounded-2xl hover:bg-gray-800 transition-all flex items-center justify-center gap-2">
                <span>Entendido</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('vDetailState', (config) => ({
            id: config.id,
            saleId: '<?= $sale['id'] ?>',
            isLoading: false,
            isSending: false,
            isGeneratingXml: false,
            showModalNC: false,
            showModalVoid: false,
            voidReason: '',
            ncReasonCode: '01',
            ncDescription: 'Anulación de la operación',

            async executeVoid() {
                if (!this.voidReason.trim()) {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Campo Requerido',
                        text: 'Debes ingresar un motivo de anulación',
                        confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                    });
                    return;
                }

                this.isLoading = true;
                try {
                    const formData = new FormData();
                    formData.append('reason', this.voidReason);

                    const response = await fetch(`/facturacion/comprobantes/${this.saleId}/anular`, {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        PremiumAlert.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: result.message,
                            confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                        });
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        PremiumAlert.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Error al anular',
                            confirmButtonText: premiumConfirmBtn('Volver', 'exit')
                        });
                    }
                } catch (e) {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Red',
                        text: 'Error de red al intentar anular',
                        confirmButtonText: premiumConfirmBtn('Volver', 'exit')
                    });
                } finally {
                    this.isLoading = false;
                    this.showModalVoid = false;
                }
            },

            async executeNC() {
                this.isLoading = true;
                try {
                    const formData = new FormData();
                    formData.append('reason_code', this.ncReasonCode);
                    formData.append('description', this.ncDescription);

                    const response = await fetch(`/facturacion/comprobantes/${this.saleId}/nota-credito`, {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        PremiumAlert.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: result.message,
                            confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                        });
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        PremiumAlert.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Error al generar Nota de Crédito',
                            confirmButtonText: premiumConfirmBtn('Volver', 'exit')
                        });
                    }
                } catch (e) {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Red',
                        text: 'Error de red al intentar procesar la Nota de Crédito',
                        confirmButtonText: premiumConfirmBtn('Volver', 'exit')
                    });
                } finally {
                    this.isLoading = false;
                    this.showModalNC = false;
                }
            },
            voucherNumber: config.number,
            customerEmail: config.customerEmail,
            loading: false,
            sending: false,
            hash: config.hash,
            generated: config.isGenerated,
            cdrReceived: config.isCdrReceived,
            responseCode: config.responseCode,
            responseDescription: config.responseDescription,

            async generateXml() {
                if (this.generated) return;
                this.loading = true;

                try {
                    const response = await fetch(`${window.BASE_URL}/facturacion/comprobantes/generar-xml/${this.id}`);
                    const data = await response.json();

                    if (data.success) {
                        this.hash = data.hash;
                        this.generated = true;

                        PremiumAlert.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: 'El XML ha sido generado correctamente.',
                            confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                        });
                    } else {
                        throw new Error(data.message);
                    }
                } catch (e) {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: e.message,
                        confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                    });
                } finally {
                    this.loading = false;
                }
            },

            async sendToSunat() {
                if (this.cdrReceived) return;
                this.sending = true;

                try {
                    const response = await fetch(`${window.BASE_URL}/facturacion/comprobantes/enviar-sunat/${this.id}`);
                    const data = await response.json();

                    this.responseCode = data.code;
                    this.responseDescription = data.description;

                    if (data.success) {
                        this.cdrReceived = true;

                        PremiumAlert.fire({
                            icon: 'success',
                            title: '¡Aceptado!',
                            text: `El comprobante ${this.voucherNumber} fue aceptado por SUNAT.`,
                            confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                        });
                    } else {
                        PremiumAlert.fire({
                            icon: 'warning',
                            title: 'Observación SUNAT',
                            text: `Código: ${data.code}\n${data.description}`,
                            confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                        });
                    }
                } catch (e) {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Conexión',
                        text: e.message,
                        confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                    });
                } finally {
                    this.sending = false;
                }
            },

            openRecoveryModal() {
                const modal = document.getElementById('recovery-modal');
                const content = document.getElementById('recovery-content');
                const emailInput = document.getElementById('recovery-email');

                if (!modal || !content) return;

                if (emailInput) {
                    emailInput.value = this.customerEmail || '';
                    setTimeout(() => emailInput.focus(), 150);
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                setTimeout(() => {
                    content.classList.remove('scale-95', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }, 10);
            },

            closeRecoveryModal() {
                const modal = document.getElementById('recovery-modal');
                const content = document.getElementById('recovery-content');

                if (!modal || !content) return;

                content.classList.remove('scale-100', 'opacity-100');
                content.classList.add('scale-95', 'opacity-0');

                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 300);
            },

            openSuccessModal(email = '') {
                const modal = document.getElementById('success-modal');
                const content = document.getElementById('success-content');
                const emailText = document.getElementById('success-email');

                if (!modal || !content) return;

                if (emailText) {
                    emailText.textContent = email;
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                setTimeout(() => {
                    content.classList.remove('scale-95', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }, 10);
            },

            closeSuccessModal() {
                const modal = document.getElementById('success-modal');
                const content = document.getElementById('success-content');

                if (!modal || !content) return;

                content.classList.remove('scale-100', 'opacity-100');
                content.classList.add('scale-95', 'opacity-0');

                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 300);
            },

            async sendByEmail() {
                if (!this.generated) return;

                const result = await PremiumAlert.fire({
                    title: '¿Deseas enviar el comprobante?',
                    html: `Se abrirá el formulario para enviar el comprobante de venta <b>N° ${this.voucherNumber}</b>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: premiumConfirmBtn('Abrir formulario', 'check'),
                    cancelButtonText: premiumCancelBtn('Cancelar', 'x')
                });

                if (result.isConfirmed) {
                    setTimeout(() => {
                        this.openRecoveryModal();
                    }, 150);
                }
            },

            async submitRecoveryEmail(event) {
                const email = this.customerEmail.trim();

                if (!email) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Por favor, ingresa tu correo electrónico.',
                        confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                    });
                    return;
                }

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'El formato del correo no es válido.',
                        confirmButtonText: premiumConfirmBtn('Entendido', 'check')
                    });
                    return;
                }

                this.closeRecoveryModal();

                PremiumAlert.fire({
                    icon: null,
                    html: `
                    <div class="flex flex-col items-center py-10">
                        <div class="w-20 h-20 bg-[#A30D2D] rounded-[1.5rem] flex items-center justify-center shadow-2xl shadow-[#A30D2D]/20 animate-pulse">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m22 2-7 20-4-9-9-4Z"/>
                                <path d="M22 2 11 13"/>
                            </svg>
                        </div>
                        <div class="mt-8 text-center">
                            <h3 class="text-2xl font-bold text-gray-800 tracking-tight">Procesando envío</h3>
                            <p class="text-[15px] font-medium text-gray-400 mt-2">Su comprobante está en camino...</p>
                        </div>
                    </div>
                `,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    customClass: {
                        popup: 'premium-swal-popup premium-no-icon rounded-[2.5rem] p-10'
                    }
                });

                try {
                    const formData = new FormData();
                    formData.append('email', email);

                    const response = await fetch(`${window.BASE_URL}/facturacion/comprobantes/enviar-correo/${this.id}`, {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        Swal.close();
                        setTimeout(() => {
                            this.openSuccessModal(email);
                        }, 150);
                    } else {
                        throw new Error(data.message);
                    }
                } catch (e) {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Envío',
                        text: e.message,
                        confirmButtonText: premiumConfirmBtn('VOLVER', 'exit')
                    });
                }
            }
        }));
    });
</script>

<style>
    #voucher-detail {
        font-family: 'Outfit', sans-serif;
    }

    .inner-glow {
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05) !important;
    }

    .premium-swal-popup {
        border-radius: 2.5rem !important;
        margin-top: -5vh !important;
        font-family: 'Outfit', sans-serif !important;
        box-shadow: 0 50px 100px -20px rgba(163, 13, 45, 0.08), 0 30px 60px -30px rgba(0, 0, 0, 0.1) !important;
    }

    /* Definitively hide standard icon when premium-no-icon class is present */
    div.swal2-container .premium-swal-popup.premium-no-icon .swal2-icon {
        display: none !important;
    }

    [x-cloak] {
        display: none !important;
    }

    @media print {

        .sticky,
        .navbar,
        aside,
        button,
        a {
            display: none !important;
        }

        body {
            background: white !important;
        }

        #voucher-detail {
            padding: 0 !important;
        }

        .lg\:col-span-8,
        .lg\:col-span-4 {
            grid-column: span 12 / span 12 !important;
        }
    }
</style>