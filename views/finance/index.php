<div class="p-8 space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <h1 class="text-2xl font-bold tracking-tight">Facturación Electrónica</h1>
            </div>
            <p class="text-sm text-gray-500 font-medium">Emisión de boletas, facturas y notas de crédito</p>
        </div>
    </div>

    <!-- Top Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Emitidos Hoy -->
        <div class="bg-white p-5 rounded-2xl border border-pink-400 shadow-sm border-b-4 border-b-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Emitidos Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-slate-900"><?php echo $stats['today']['count'] ?? 0; ?></span>
                    <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">S/ <?php echo number_format($stats['today']['total'] ?? 0, 2); ?></p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>


        <div class="bg-white p-5 rounded-2xl border border-emerald-400 shadow-sm border-b-4 border-b-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Pendientes </span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-slate-900"><?php echo $stats['pending'] ?? 0; ?></span>
                    <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">Por emitir</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-orange-400 shadow-sm border-b-4 border-b-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Con errores</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-slate-900"><?php echo $stats['errors'] ?? 0; ?></span>
                    <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">Requieren atención</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-blue-400 shadow-sm border-b-4 border-b-blue-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-slate-800 text-sm font-semibold">Este mes</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                        <polyline points="16 7 22 7 22 13" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-slate-900"><?php echo $stats['month']['count'] ?? 0; ?></span>
                    <p class="text-[10px] text-gray-900 mt-1 uppercase font-semibold">S/ <?php echo number_format($stats['month']['total'] ?? 0, 2); ?></p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

    </div>

    <!-- Monthly Series Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Boletas del Mes -->
        <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm transition-all shadow-xl shadow-slate-200/50">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-500 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 22V4c0-.5.2-1 .6-1.4C5 2.2 5.5 2 6 2h12c.5 0 1 .2 1.4.6.4.4.6.9.6 1.4v18l-4-2-4 2-4-2-4 2Z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Boletas del Mes</h3>
                    <p class="text-sm text-gray-400">Serie B</p>

                    <div class="mt-8 flex items-end justify-between">
                        <div class="flex items-baseline gap-2">
                            <span class="text-4xl font-semibold text-gray-900"><?php echo number_format($stats['boletas_month']['count'] ?? 0); ?></span>
                            <span class="text-xs font-semibold text-gray-400 uppercase">documentos</span>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest leading-none mb-1">Total Facturado</p>
                            <p class="text-xl font-semibold text-gray-900">S/ <?php echo number_format($stats['boletas_month']['total'] ?? 0, 2); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Facturas del Mes -->
        <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm transition-all shadow-xl shadow-slate-200/50">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20" />
                        <path d="m17 5-5-3-5 3" />
                        <path d="m17 19-5 3-5-3" />
                        <path d="M2 10h20" />
                        <path d="M2 14h20" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Facturas del Mes</h3>
                    <p class="text-sm text-gray-400">Serie F</p>

                    <div class="mt-8 flex items-end justify-between">
                        <div class="flex items-baseline gap-2">
                            <span class="text-4xl font-semibold text-gray-900"><?php echo number_format($stats['facturas_month']['count'] ?? 0); ?></span>
                            <span class="text-xs font-semibold text-gray-400 uppercase">documentos</span>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest leading-none mb-1">Total Facturado</p>
                            <p class="text-xl font-semibold text-gray-900">S/ <?php echo number_format($stats['facturas_month']['total'] ?? 0, 2); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Emisor Info -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md p-6 overflow-hidden shadow-xl shadow-slate-200/50">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-blue-50/50 text-blue-500 flex items-center justify-center border border-blue-100/30">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 2v4" />
                        <path d="M16 2v4" />
                        <rect width="18" height="18" x="3" y="4" rx="2" />
                        <path d="M3 10h18" />
                        <path d="M8 14h.01" />
                        <path d="M12 14h.01" />
                        <path d="M16 14h.01" />
                        <path d="M8 18h.01" />
                        <path d="M12 18h.01" />
                        <path d="M16 18h.01" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Datos del Emisor</h3>
                    <p class="text-[11px] text-gray-500 font-medium">Información para comprobantes</p>
                </div>
            </div>
            <a href="configuracion/empresa" class="flex items-center gap-2 px-4 py-2 bg-[#801c3d] text-white rounded-xl text-[11px] font-bold hover:bg-[#6b1733] hover:scale-[1.02] active:scale-[0.98] transition-all shadow-lg shadow-rose-900/10 border border-rose-800/20">
                Editar
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7" />
                    <polyline points="7 7 17 7 17 17" />
                </svg>
            </a>
        </div>

        <div class="space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="p-4 bg-slate-50/50 rounded-xl border border-white">
                    <p class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">RUC</p>
                    <p class="text-[15px] font-black text-slate-900 tabular-nums"><?php echo !empty($company['ruc']) ? $company['ruc'] : '<span class="text-gray-300 italic font-medium">No configurado</span>'; ?></p>
                </div>
                <div class="p-4 bg-slate-50/50 rounded-xl border border-white">
                    <p class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">RAZÓN SOCIAL</p>
                    <p class="text-[14px] font-black text-slate-900 uppercase truncate"><?php echo !empty($company['company_name']) ? $company['company_name'] : '<span class="text-gray-300 italic font-medium">No configurado</span>'; ?></p>
                </div>
            </div>
            <div class="p-4 bg-slate-50/50 rounded-xl border border-white">
                <p class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">DIRECCIÓN FISCAL</p>
                <p class="text-[13px] font-bold text-slate-600 leading-snug"><?php echo !empty($company['address']) ? $company['address'] : '<span class="text-gray-300 italic font-medium">No configurado</span>'; ?></p>
            </div>
        </div>
    </div>
</div>
