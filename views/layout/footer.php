<?php if (!isset($noLayout) || !$noLayout): ?>
    </main>
<?php endif; ?>

<?php if (!isset($noLayout) || !$noLayout): ?>
    <!-- Logout Animation Overlay -->
    <div id="logout-overlay" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-white/60 backdrop-blur-md transition-all duration-500">
        <div class="text-center animate-in zoom-in duration-300">
            <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4 text-red-600 shadow-lg shadow-red-200/50">
                <svg class="animate-spin h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <p class="text-lg font-semibold text-gray-900 tracking-tight">Cerrando sesión...</p>
            <p class="text-sm text-gray-400 font-medium mt-1">Gracias por usar FactuRix</p>
        </div>
    </div>
<?php endif; ?>
<?php if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/caja') !== false): ?>
    <!-- Modales Globales de Caja (Movidos aquí para cobertura total de z-index) -->
    <!-- Modal Movimiento -->
    <div id="modal-movimiento" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[999999] flex items-center justify-center p-8">
        <div class="bg-white w-full max-w-lg rounded-[40px] shadow-2xl pt-10 px-10 pb-16 relative">
            <button onclick="closeModal('modal-movimiento')" class="absolute right-8 top-8 text-slate-300 hover:text-slate-900 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
            <h2 id="movimiento-titulo" class="text-2xl font-bold tracking-tight mb-2">Nuevo Ingreso</h2>
            <p class="text-sm text-gray-500 font-medium mb-8">Completa los datos para registrar el movimiento</p>

            <form id="form-movimiento" class="space-y-6">
                <input type="hidden" name="tipo" id="movimiento-tipo">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[12px] font-bold text-gray-700 uppercase pl-1">Monto</label>
                        <input type="number" name="monto" step="0.01" class="w-full h-14 border border-gray-200 bg-white rounded-2xl px-6 font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all">
                    </div>
                    <div class="space-y-2" x-data="{ 
                        open: false, 
                        selected: 'Efectivo',
                        options: [
                            { id: 'Efectivo', name: 'Efectivo', icon: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><rect width='20' height='12' x='2' y='6' rx='2'/><circle cx='12' cy='12' r='2'/></svg>` },
                            { id: 'Tarjeta', name: 'Tarjeta', icon: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><rect width='20' height='14' x='2' y='5' rx='2'/><line x1='2' y1='10' x2='22' y2='10'/></svg>` },
                            { id: 'Yape', name: 'Yape', icon: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><rect width='14' height='20' x='5' y='2' rx='2' ry='2'/><path d='M12 18h.01'/></svg>` },
                            { id: 'Plim', name: 'Plim', icon: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><rect width='14' height='20' x='5' y='2' rx='2' ry='2'/><path d='M12 18h.01'/></svg>` },
                            { id: 'Transferencia', name: 'Transferencia', icon: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='m22 2-7 20-4-9-9-4Z'/><path d='M22 2 11 13'/></svg>` }
                        ]
                    }">
                        <label class="text-[12px] font-bold text-gray-700 uppercase pl-1">Metodo de Pago</label>
                        <input type="hidden" name="metodo_pago" :value="selected">

                        <div class="relative" @click.outside="open = false">
                            <button type="button" @click="open = !open"
                                class="w-full h-14 border border-gray-200 bg-white rounded-2xl px-6 flex items-center justify-between hover:bg-gray-50 transition-all group outline-none focus:ring-4 focus:ring-[#801c3d]/5">
                                <div class="flex items-center gap-3">
                                    <div class="text-slate-400" x-html="options.find(o => o.id === selected).icon"></div>
                                    <span class="text-sm font-bold text-slate-700" x-text="selected"></span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-slate-300 transition-transform" :class="open ? 'rotate-180' : ''">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute z-[9999999] w-full mt-2 bg-white border border-slate-100 rounded-2xl shadow-2xl py-2 overflow-hidden"
                                style="display: none;">
                                <template x-for="opt in options" :key="opt.id">
                                    <button type="button" @click="selected = opt.id; open = false"
                                        class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold transition-colors hover:bg-slate-50"
                                        :class="selected === opt.id ? 'text-slate-900 bg-slate-50/50' : 'text-slate-500'">
                                        <div class="flex items-center gap-3">
                                            <div class="text-slate-400" x-html="opt.icon"></div>
                                            <span x-text="opt.name"></span>
                                        </div>
                                        <svg x-show="selected === opt.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-500">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-gray-700 uppercase pl-1">Concepto / Motivo</label>
                    <input type="text" name="concepto" class="w-full h-14 border border-gray-200 bg-white rounded-2xl px-6 font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300" placeholder="Ej: Pago de delivery, Venta externa...">
                </div>
                <button type="submit" class="w-full mt-6 h-12 bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none items-center justify-center  mt-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    REGISTRAR MOVIMIENTO
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Cierre -->
    <div id="modal-cierre" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[999999] flex items-center justify-center p-8">
        <div class="bg-white w-full max-w-lg rounded-[40px] shadow-2xl pt-10 px-10 pb-16 relative">
            <button onclick="closeModal('modal-cierre')" class="absolute right-8 top-8 text-slate-300 hover:text-slate-900 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
            <h2 class="text-2xl font-bold tracking-tight mb-2">Arqueo y Cierre</h2>
            <p class="text-sm text-gray-500 font-medium mb-8">Ingresa el monto físico contado en caja</p>

            <form id="form-cierre" class="space-y-6 text-center">
                <div class="space-y-2">
                    <label class="text-[12px] font-bold text-gray-700 uppercase">EFECTIVO FÍSICO CONTADO</label>
                    <div class="relative group">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-2xl font-bold text-slate-300 group-focus-within:text-rose-500 transition-colors">S/</span>
                        <input type="number" name="monto_fisico" step="0.01" class="w-full h-24 border border-gray-200 bg-white rounded-[40px] pl-16 pr-8 text-5xl font-black text-slate-900 focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all">
                    </div>
                </div>
                <div class="space-y-2 text-left">
                    <label class="text-[12px] font-bold text-gray-700 uppercase pl-6">Observaciones de arqueo</label>
                    <textarea name="notas" class="w-full p-6 border border-gray-200 bg-white rounded-3xl font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all" placeholder="Escribe cualquier detalle relevante..."></textarea>
                </div>
                <button type="submit" class="w-full mt-6 h-12 bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none items-center justify-center  mt-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    CONFIRMAR CIERRE DE CAJA
                </button>
                <p class="text-[12px] font-bold text-gray-700 uppercase mt-6">El sistema comparará automáticamente con el saldo calculado</p>
            </form>
        </div>
    </div>
<?php endif; ?>

</body>

</html>
