<main class="p-6 max-w-6xl mx-auto space-y-8">
    <!-- Header & Breadcrumbs -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold tracking-tight"><?= htmlspecialchars($customer['name']) ?></h1>
            <p class="text-muted-foreground flex items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-muted px-2 py-0.5 text-xs font-semibold">
                    <?= $customer['type'] ?>: <?= htmlspecialchars($customer['document_number']) ?>
                </span>
                <span class="text-xs">•</span>
                <span class="text-xs">Registrado el <?= date('d/m/Y', strtotime($customer['created_at'])) ?></span>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/Facturacion_Electronica/clientes"
                class="bg-[#A30D2D] text-white hover:bg-[#A30D2D]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
                Regresar
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Gastado -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xl shadow-slate-200/40 relative overflow-hidden flex flex-col justify-between min-h-[140px]">
            <div class="flex items-start justify-between">
                <span class="text-muted-foreground text-sm font-medium">Total Gastado</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/>
                        <path d="M12 18V6"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[26px] font-bold text-gray-900 tracking-tight leading-none">S/ <?= number_format($stats['total_spent'] ?? 0, 2) ?></div>
                <p class="text-[10px] text-muted-foreground mt-1 uppercase text-ellipsis overflow-hidden whitespace-nowrap">ACUMULADO HISTÓRICO</p>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-pink-500"></div>
        </div>

        <!-- Ventas Realizadas -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xl shadow-slate-200/40 relative overflow-hidden flex flex-col justify-between min-h-[140px]">
            <div class="flex items-start justify-between">
                <span class="text-muted-foreground text-sm font-medium">Compras</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                        <path d="M3 6h18"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[26px] font-bold text-gray-900 tracking-tight leading-none"><?= number_format($stats['total_sales'] ?? 0) ?></div>
                <p class="text-[10px] text-muted-foreground mt-1 uppercase">ÓRDENES TOTALES</p>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
        </div>

        <!-- Ticket Promedio -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xl shadow-slate-200/40 relative overflow-hidden flex flex-col justify-between min-h-[140px]">
            <div class="flex items-start justify-between">
                <span class="text-muted-foreground text-sm font-medium">Ticket Promedio</span>
                <div class="h-8 w-8 rounded-lg bg-purple-50 text-purple-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20"/>
                        <path d="m17 5-5-3-5 3"/>
                        <path d="m17 19-5 3-5-3"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[26px] font-bold text-gray-900 tracking-tight leading-none">S/ <?= number_format($stats['average_ticket'] ?? 0, 2) ?></div>
                <p class="text-[10px] text-muted-foreground mt-1 uppercase">POR CADA TRANSACCIÓN</p>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-purple-500"></div>
        </div>

        <!-- Última Visita -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xl shadow-slate-200/40 relative overflow-hidden flex flex-col justify-between min-h-[140px]">
            <div class="flex items-start justify-between">
                <span class="text-muted-foreground text-sm font-medium">Última Compra</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 space-y-1">
                <div class="text-[26px] font-bold text-gray-900 tracking-tight leading-none"><?= $stats['last_sale'] ? date('d/m/Y', strtotime($stats['last_sale'])) : 'SIN ACTIVIDAD' ?></div>
                <p class="text-[10px] text-muted-foreground mt-1 uppercase"><?= $stats['last_sale'] ? 'A LAS ' . date('H:i', strtotime($stats['last_sale'])) : 'NUNCA HA COMPRADO' ?></p>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-orange-500"></div>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        <!-- Contact Information -->
        <div class="md:col-span-1 space-y-6">
            <div class="bg-card rounded-xl border shadow-lg shadow-gray-200/50">
                <div class="p-6 border-b bg-muted/30">
                    <h3 class="text-sm font-semibold flex items-center gap-2 uppercase tracking-wider text-muted-foreground">
                        Información de Contacto
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="space-y-1">
                        <span class="text-xs text-muted-foreground font-medium uppercase">Correo Electrónico</span>
                        <p class="text-sm font-medium"><?= htmlspecialchars($customer['email']) ?: 'No registrado' ?></p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-muted-foreground font-medium uppercase">Teléfono</span>
                        <p class="text-sm font-medium"><?= htmlspecialchars($customer['phone']) ?: 'No registrado' ?></p>
                    </div>
                    <div class="space-y-1">
                        <span class="text-xs text-muted-foreground font-medium uppercase">Dirección</span>
                        <p class="text-sm"><?= htmlspecialchars($customer['address']) ?: 'No registrado' ?></p>
                    </div>
                    <div class="pt-2">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                            <?= $customer['status'] === 'Activo' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-800' ?>">
                            <div class="h-1.5 w-1.5 rounded-full mr-1.5 <?= $customer['status'] === 'Activo' ? 'bg-emerald-500' : 'bg-gray-400' ?>"></div>
                            <?= $customer['status'] ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales History -->
        <div class="md:col-span-2">
            <div class="bg-card rounded-xl border shadow-lg shadow-gray-200/50 overflow-hidden">
                <div class="p-6  bg-muted/30 flex items-center justify-between">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-muted-foreground">Historial de Ventas</h3>
                    <span class="text-xs text-muted-foreground">Últimas 10 operaciones</span>
                </div>
                <div class="overflow-x-auto px-2 pb-6">
                    <table class="w-full caption-bottom text-sm">
                        <tbody class="divide-y divide-gray-100">
                            <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Comprobante</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Fecha</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Total</th>
                                <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-r-2xl">Estado</th>
                            </tr>
                            </thead>
                        <tbody class="divide-y">
                            <?php if (empty($history)): ?>
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-muted-foreground italic">
                                        Este cliente aún no ha realizado compras.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($history as $sale): ?>
                                    <tr class="hover:bg-muted/30 transition-colors">
                                        <td class="p-4 align-middle font-medium">#<?= str_pad($sale['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                        <td class="p-4 align-middle text-muted-foreground"><?= date('d/m/Y H:i', strtotime($sale['created_at'])) ?></td>
                                        <td class="p-4 align-middle text-right font-bold">S/ <?= number_format($sale['total'], 2) ?></td>
                                        <td class="p-4 align-middle text-center">
                                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">
                                                Completado
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
