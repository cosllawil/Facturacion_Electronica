<div class="p-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dominio y Seguridad</h1>
            <p class="text-sm text-gray-500 font-medium">Configura el acceso web y certificados de seguridad SSL</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-3xl shadow-sm overflow-hidden flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-gray-100 shadow-xl shadow-slate-200/50">
        <!-- Status -->
        <div class="p-8 bg-gray-50/30 flex flex-col items-center justify-center gap-4 text-center md:w-1/3">
            <div class="h-20 w-20 rounded-3xl bg-emerald-100 flex items-center justify-center text-emerald-600 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-semibold text-gray-900 leading-tight">Conectado</p>
                <div class="flex items-center justify-center gap-1.5 mt-1">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <p class="text-[10px] font-semibold text-emerald-500 uppercase tracking-widest">SSL Certificado Activo</p>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="p-8 flex-1 space-y-8">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">URL de Acceso Actual</span>
                    <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-[10px] font-semibold rounded-full uppercase tracking-tight">Empresa Premium</span>
                </div>
                <div class="flex items-center gap-5 group">
                    <div class="h-14 w-14 rounded-2xl bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-[#801c3d]/5 group-hover:text-[#801c3d] transition-all duration-500 border border-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="2" x2="22" y1="12" y2="12" />
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-semibold text-gray-900 lowercase tracking-tighter hover:text-[#801c3d] transition-colors cursor-pointer"><?php echo htmlspecialchars($_SERVER['HTTP_HOST']); ?></span>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-100">
                <div class="bg-amber-50 rounded-2xl p-5 mb-8 border border-amber-100/50 flex gap-4">
                    <div class="h-10 w-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-amber-700 leading-relaxed italic pr-4">
                        Tu dominio está configurado correctamente. Recuerda que cualquier cambio en las DNS puede afectar la disponibilidad del sistema hasta por 48 horas.
                    </p>
                </div>

                <button onclick="requestDomainChange()" class="px-6 py-3 bg-gray-50 hover:bg-gray-100 text-gray-500 hover:text-gray-700 rounded-xl text-xs font-bold uppercase tracking-widest border border-gray-100 flex items-center gap-2 transition-all shadow-sm hover:shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                        <polyline points="15 3 21 3 21 9" />
                        <line x1="10" y1="14" x2="21" y2="3" />
                    </svg>
                    Solicitar Cambio de Dominio
                </button>
            </div>
        </div>
    </div>

    <!-- Security Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-5 hover:border-emerald-200 transition-all group shadow-xl shadow-slate-200/50">
            <div class="h-12 w-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-500 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Protocolo Seguro</p>
                <p class="text-sm font-semibold text-gray-900">HTTPS (TLS 1.3)</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-5 hover:border-blue-200 transition-all group shadow-xl shadow-slate-200/50">
            <div class="h-12 w-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Firewall WAF</p>
                <p class="text-sm font-semibold text-gray-900">Protección Activa</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-5 hover:border-amber-200 transition-all group shadow-xl shadow-slate-200/50">
            <div class="h-12 w-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Anti-DDoS</p>
                <p class="text-sm font-semibold text-gray-900">Capa 7 Protegida</p>
            </div>
        </div>
    </div>
</div>
