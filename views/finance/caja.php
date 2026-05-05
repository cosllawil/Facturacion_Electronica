<div class="p-8 space-y-6" id="caja-app">
    <!-- Header Section -->
    <div class="flex flex-col gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Gestión de Caja</h1>
            <p class="text-sm text-gray-500 font-medium">Control de flujos, arqueos y cierres diarios</p>
        </div>



        <?php if (!$sesion): ?>
            <!-- No Session View -->
            <div class="max-w-md mx-auto bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden mt-10">
                <div class="p-8">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm border border-blue-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Apertura de Caja</h2>
                            <p class="text-sm text-gray-500 font-mediu">Inicia el turno para procesar ventas</p>
                        </div>
                    </div>

                    <form id="form-apertura" class="space-y-6" x-data="<?= htmlspecialchars(json_encode([
                                                                            'open' => false,
                                                                            'selected' => array_values(array_filter($cajas, fn($c) => $c['id'] == ($caja_asignada_id ?? -1)))[0] ?? (!empty($cajas) ? $cajas[0] : null),
                                                                            'cajas' => $cajas
                                                                        ])) ?>">
                        <div class="space-y-2">
                            <label class="text-[12px] font-bold text-gray-700 uppercase pl-1">Seleccionar Caja</label>

                            <!-- Hidden input for Form Compatibility -->
                            <input type="hidden" name="caja_id" :value="selected?.id">

                            <!-- Custom Select Trigger -->
                            <div class="relative" @click.outside="open = false">
                                <button type="button" @click="open = !open"
                                    class="w-full h-14 bg-white border border-slate-200 rounded-2xl px-5 flex items-center justify-between hover:border-slate-300 transition-all shadow-sm group">
                                    <div class="flex items-center gap-3">
                                        <!-- Terminal/Caja Icon -->
                                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-slate-100 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="18" height="12" x="3" y="4" rx="2" ry="2" />
                                                <line x1="3" y1="10" x2="21" y2="10" />
                                                <line x1="7" y1="20" x2="17" y2="20" />
                                                <line x1="9" y1="16" x2="9" y2="20" />
                                                <line x1="15" y1="16" x2="15" y2="20" />
                                            </svg>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700" x-text="selected ? selected.nombre : 'Seleccionar una caja'"></span>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-300 transition-transform duration-300" :class="open ? 'rotate-180' : ''">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute z-50 w-full mt-2 bg-white border border-slate-100 rounded-2xl shadow-xl py-2 overflow-hidden"
                                    style="display: none;">
                                    <template x-for="c in cajas" :key="c.id">
                                        <button type="button" @click="selected = c; open = false"
                                            class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold transition-colors hover:bg-slate-50"
                                            :class="selected?.id == c.id ? 'text-slate-900 bg-slate-50/50' : 'text-slate-500'">
                                            <span x-text="c.nombre"></span>
                                            <!-- Checkmark -->
                                            <svg x-show="selected?.id == c.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2 text-center pt-2">
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Monto Inicial de Apertura</label>
                            <div class="relative group">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 text-2xl font-bold text-slate-300 group-focus-within:text-blue-500 transition-colors">S/</span>
                                <input type="number" name="monto" value="0.00" step="0.01" class="w-full h-20 border border-gray-200 bg-white rounded-2xl px-5  pl-16 pr-8 text-4xl font-black text-slate-900 focus:ring-2 focus:ring-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <button type="submit" class="w-full h-12 bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center justify-center gap-2 mt-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                                <polyline points="10 17 15 12 10 7" />
                                <line x1="15" y1="12" x2="3" y2="12" />
                            </svg>
                            CONFIRMAR APERTURA
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Active Session View -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Sidebar Info -->
                <div class="space-y-6">
                    <!-- Status Card -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm shadow-xl shadow-slate-200/50">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-500 shadow-sm border border-emerald-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900">Caja Abierta</h3>
                                <p class="text-sm text-gray-500 font-medium"><?= $sesion['caja_nombre'] ?></p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex justify-between  w-full h-12 border  bg-white items-center p-4 rounded-2xl  px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                                <span class="text-xs font-bold text-slate-500 uppercase">Inicio</span>
                                <span class="text-xs font-bold text-slate-900"><?= date('H:i', strtotime($sesion['fecha_apertura'])) ?></span>
                            </div>
                            <div class="flex justify-between  w-full h-12 border  bg-white items-center p-4 rounded-2xl  px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                                <span class="text-xs font-bold text-slate-500 uppercase">Monto Inicial</span>
                                <span class="text-xs font-bold text-slate-900">S/ <?= number_format($sesion['monto_apertura'], 2) ?></span>
                            </div>
                        </div>

                        <button onclick="cerrarCajaModal()" class="w-full mt-6 h-12   bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            CERRAR CAJA
                        </button>
                    </div>

                    <!-- Payment Summary -->
                    <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm shadow-xl shadow-slate-200/50">
                        <h4 class="text-[12px] font-bold text-gray-700 uppercase mb-6">Resumen por Pago</h4>
                        <div class="space-y-4">
                            <?php
                            $metodos = ['Efectivo', 'Tarjeta', 'Yape', 'Plim', 'Transferencia'];
                            foreach ($metodos as $m):
                                $m_total = 0;
                                foreach ($resumen as $r) {
                                    if ($r['metodo_pago'] == $m) {
                                        $m_total += ($r['tipo'] == 'Ingreso' ? $r['total'] : -$r['total']);
                                    }
                                }
                            ?>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                        <?php if ($m == 'Efectivo'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="20" height="12" x="2" y="6" rx="2" />
                                                <circle cx="12" cy="12" r="2" />
                                            </svg>
                                        <?php elseif ($m == 'Tarjeta'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                                <line x1="2" y1="10" x2="22" y2="10" />
                                            </svg>
                                        <?php elseif ($m == 'Yape' || $m == 'Plim'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="14" height="20" x="5" y="2" rx="2" ry="2" />
                                                <path d="M12 18h.01" />
                                            </svg>
                                        <?php else: ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m22 2-7 20-4-9-9-4Z" />
                                                <path d="M22 2 11 13" />
                                            </svg>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold text-slate-900"><?= $m ?></p>
                                    </div>
                                    <p class="text-xs font-bold text-slate-900">S/ <?= number_format($m_total, 2) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Main Panel -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Balance & Actions -->
                    <div class="bg-slate-900 p-8 rounded-[40px] shadow-2xl relative overflow-hidden flex flex-col sm:flex-row items-center justify-between gap-8">
                        <div class="relative z-10 text-center sm:text-left">
                            <p class="text-white text-slate-400 text-sm font-semibold mb-1">Saldo en Efectivo (Caja Chica)</p>
                            <h2 class="text-5xl font-black text-white tracking-tighter">S/ <?= number_format($saldo_actual, 2) ?></h2>
                        </div>
                        <div class="flex gap-4 relative z-10">
                            <button onclick="nuevoMovimiento('Ingreso')" class="px-5 py-3 text-xs  bg-emerald-500 text-white rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center shadow-emerald-500/20 active:scale-95 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 5v14" />
                                    <path d="M5 12h14" />
                                </svg>
                                INGRESO
                            </button>
                            <button onclick="nuevoMovimiento('Egreso')" class="px-5 py-3 text-xs  bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                </svg>
                                EGRESO
                            </button>
                        </div>
                        <!-- decorative background -->
                        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-blue-500 rounded-full opacity-10 blur-3xl"></div>
                    </div>

                    <!-- Recent Movements -->
                    <div class="bg-white  p-6 rounded-3xl border border-slate-100 shadow-sm shadow-xl shadow-slate-200/50">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-lg font-bold text-slate-900 leading-tight">Movimientos Recientes</h3>
                            <div class="h-10 w-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-3 3" />
                                </svg>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-slate-900">
                                    <tr>
                                        <th class="text-[11px] font-bold text-white uppercase py-4 px-4 rounded-l-2xl tracking-widest">Detalle</th>
                                        <th class="text-[11px] font-bold text-white uppercase py-4 px-4 tracking-widest">Método</th>
                                        <th class="text-[11px] font-bold text-white uppercase py-4 px-4 text-right rounded-r-2xl tracking-widest">Monto</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php foreach ($movimientos as $m): ?>
                                        <tr class="group hover:bg-slate-50/50 transition-colors">
                                            <td class="py-4 px-2">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-lg <?= $m['tipo'] == 'Ingreso' ? 'bg-emerald-50 text-emerald-500' : 'bg-rose-50 text-rose-500' ?> flex items-center justify-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="<?= $m['tipo'] == 'Ingreso' ? 'm5 12 7-7 7 7M12 19V5' : 'm19 12-7 7-7-7M12 5v14' ?>" />
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p class="text-[11px] font-bold text-slate-900"><?= $m['concepto'] ?></p>
                                                        <p class="text-[10px] text-slate-400 font-semibold"><?= date('H:i A', strtotime($m['fecha'])) ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-2">
                                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest bg-slate-50 px-2 py-1 rounded-full border border-slate-100"><?= $m['metodo_pago'] ?></span>
                                            </td>
                                            <td class="py-4 px-2 text-right">
                                                <span class="text-[11px] font-black <?= $m['tipo'] == 'Ingreso' ? 'text-emerald-500' : 'text-rose-500' ?>">
                                                    <?= $m['tipo'] == 'Ingreso' ? '+' : '-' ?> S/ <?= number_format($m['monto'], 2) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($movimientos)): ?>
                                        <tr>
                                            <td colspan="3" class="py-20 text-center">
                                                <p class="text-slate-400 font-bold text-sm">No hay movimientos registrados hoy</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if (isset($pagination)): ?>
                            <!-- Pagination -->
                            <div class="mt-8 border-t border-slate-50 pt-6 flex flex-col md:flex-row items-center justify-between gap-4 bg-white">
                                <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                                    MOSTRANDO <span class="text-slate-900"><?= ($pagination['current_page'] - 1) * $pagination['limit'] + 1 ?></span> A
                                    <span class="text-slate-900"><?= min($pagination['current_page'] * $pagination['limit'], $pagination['total_records']) ?></span> DE
                                    <span class="text-slate-900"><?= $pagination['total_records'] ?></span> MOVIMIENTOS
                                </div>
                                <nav class="flex items-center gap-3">
                                    <!-- Anterior -->
                                    <a href="?page=<?= max(1, $pagination['current_page'] - 1) ?>"
                                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all <?= $pagination['current_page'] == 1 ? 'opacity-50 pointer-events-none' : '' ?> flex items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m15 18-6-6 6-6" />
                                        </svg>
                                        Anterior
                                    </a>

                                    <!-- Números de Página -->
                                    <div class="flex items-center gap-2">
                                        <?php
                                        $start = max(1, $pagination['current_page'] - 2);
                                        $end = min($pagination['total_pages'], $start + 4);
                                        if ($end - $start < 4) $start = max(1, $end - 4);
                                        $start = max(1, $start);

                                        for ($i = $start; $i <= $end; $i++):
                                        ?>
                                            <a href="?page=<?= $i ?>"
                                                class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all flex items-center justify-center <?= $pagination['current_page'] == $i ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white border border-gray-100 text-gray-600 hover:bg-gray-50 shadow-sm' ?>">
                                                <?= $i ?>
                                            </a>
                                        <?php endfor; ?>
                                    </div>

                                    <!-- Siguiente -->
                                    <a href="?page=<?= min($pagination['total_pages'], $pagination['current_page'] + 1) ?>"
                                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all <?= $pagination['current_page'] == $pagination['total_pages'] ? 'opacity-50 pointer-events-none' : '' ?> flex items-center justify-center gap-2">
                                        Siguiente
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m9 18 6-6-6-6" />
                                        </svg>
                                    </a>
                                </nav>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>