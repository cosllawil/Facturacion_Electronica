            <div class="overflow-x-auto px-6 pb-6">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-y border-gray-100">
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight rounded-l-2xl">Cliente</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">DNI/RUC</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight">Contacto</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Compras</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-center">Estado</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight whitespace-nowrap">Última actividad</th>
                            <th class="h-12 px-6 text-xs font-black text-white uppercase tracking-tight text-right rounded-r-2xl">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="[&_tr:last-child]:border-0">
                        <?php if (empty($customers)): ?>
                            <tr>
                                <td colspan="7" class="p-12 text-center align-middle">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div class="h-20 w-20 rounded-full bg-muted/50 flex items-center justify-center text-muted-foreground/30">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                        </div>
                                        <div class="space-y-1">
                                            <h3 class="text-lg font-bold">No hay clientes registrados</h3>
                                            <p class="text-sm text-muted-foreground">Los clientes se registran desde el POS o e-commerce</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($customers as $customer): ?>
                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted group">
                                    <td class="p-4 align-middle">
                                        <div class="flex flex-col">
                                            <span class="text-[11px] font-bold text-gray-700 uppercase"><?= htmlspecialchars($customer['name']) ?></span>
                                            <span class="text-[10px] text-muted-foreground uppercase"><?= $customer['type'] ?> <?= htmlspecialchars($customer['document_number'] ?? '') ?></span>
                                        </div>
                                    </td>
                                    <td class="p-4 align-middle">
                                        <span class="text-[11px] font-bold text-slate-900 tracking-tight"><?= htmlspecialchars($customer['document_number'] ?? '-------') ?></span>
                                    </td>
                                    <td class="p-4 align-middle">
                                        <div class="flex flex-col">
                                            <span class="text-[11px]"><?= htmlspecialchars($customer['email'] ?? '') ?: 'Sin email' ?></span>
                                            <span class="text-[11px]"><?= htmlspecialchars($customer['phone'] ?? '') ?: 'Sin teléfono' ?></span>
                                        </div>
                                    </td>
                                    <td class="p-4 align-middle text-center">
                                        <div class="text-[11px] inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80">
                                            <?= number_format($customer['total_purchases']) ?>
                                        </div>
                                    </td>
                                    <td class="p-4 align-middle text-center">
                                        <?php if ($customer['status'] == 'Activo'): ?>
                                            <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-emerald-100 text-emerald-800">
                                                <div class="text-[11px] h-1.5 w-1.5 rounded-full bg-emerald-500 mr-2"></div>
                                                Activo
                                            </div>
                                        <?php else: ?>
                                            <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-gray-100 text-gray-800">
                                                <div class="text-[11px] h-1.5 w-1.5 rounded-full bg-gray-400 mr-2"></div>
                                                Inactivo
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 align-middle">
                                        <span class="text-[11px] font-medium text-muted-foreground uppercase">
                                            <?= $customer['last_purchase_date'] ? date('d/m/Y H:i', strtotime($customer['last_purchase_date'])) : 'Sin actividad' ?>
                                        </span>
                                    </td>
                                    <td class="p-4 align-middle text-right">
                                        <div class="flex items-center justify-end gap-2 transition-opacity text-muted-foreground">
                                            <a href="/Facturacion_Electronica/clientes/ver/<?= $customer['id'] ?>"
                                                title="Ver detalle"
                                                class="h-8 w-8 inline-flex items-center justify-center rounded-lg border border-input bg-background hover:bg-accent hover:text-foreground transition-colors cursor-pointer shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </a>
                                            <a href="/Facturacion_Electronica/clientes/editar/<?= $customer['id'] ?>"
                                                title="Editar"
                                                class="h-8 w-8 inline-flex items-center justify-center rounded-lg border border-input bg-background hover:bg-accent hover:text-foreground transition-colors cursor-pointer shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                                    <path d="m15 5 4 4" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-8 py-4 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4 bg-white">
                <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                    MOSTRANDO <span class="text-gray-600"><?= ($pagination['current_page'] - 1) * $pagination['limit'] + 1 ?></span> A
                    <span class="text-gray-600"><?= min($pagination['current_page'] * $pagination['limit'], $pagination['total_records']) ?></span> DE
                    <span class="text-gray-600"><?= $pagination['total_records'] ?></span> CLIENTES
                </div>
                <nav class="flex items-center gap-3">
                    <!-- Anterior -->
                    <button @click.prevent="fetchResults(<?= max(1, $pagination['current_page'] - 1) ?>)"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Anterior
                    </button>

                    <!-- Números de Página -->
                    <div class="flex items-center gap-2">
                        <?php
                        $start = max(1, $pagination['current_page'] - 2);
                        $end = min($pagination['total_pages'], $start + 4);
                        if ($end - $start < 4) $start = max(1, $end - 4);

                        for ($i = $start; $i <= $end; $i++):
                        ?>
                            <button @click.prevent="fetchResults(<?= $i ?>)"
                                class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all <?= $pagination['current_page'] == $i ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white border border-gray-100 text-gray-600 hover:bg-gray-50 shadow-sm' ?>">
                                <?= $i ?>
                            </button>
                        <?php endfor; ?>
                    </div>

                    <!-- Siguiente -->
                    <button @click.prevent="fetchResults(<?= min($pagination['total_pages'], $pagination['current_page'] + 1) ?>)"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        Siguiente
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </nav>
            </div>