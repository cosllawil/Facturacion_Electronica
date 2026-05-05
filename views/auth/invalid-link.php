<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center p-6 text-center w-full relative">
    <div class="w-full max-w-sm bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 p-8 overflow-hidden relative">
        <!-- Decoration background -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-gray-50 rounded-full animate-pulse"></div>
        <div class="absolute -bottom-10 -left-10 w-28 h-28 bg-gray-50/50 rounded-full"></div>

        <div class="relative z-10">
            <!-- Icon -->
            <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-8 text-red-500 shadow-xl shadow-red-500/10 scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-3 tracking-tight">¡Oops! Enlace no válido</h1>
            <p class="text-gray-400 font-medium text-sm leading-relaxed mb-8 px-2">
                Lo sentimos, este enlace de recuperación es <span class="text-gray-900 font-semibold">inválido o ya ha expirado</span>. 
            </p>

            <div class="bg-gray-50 rounded-3xl p-6 mb-8 text-left border border-gray-100">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-amber-500 shrink-0 border border-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                    </div>
                    <div>
                        <p class="text-[14px] font-semibold text-gray-800 mb-1 leading-none">¿Qué pudo pasar?</p>
                        <p class="text-sm text-gray-400 font-medium leading-relaxed">Los enlaces de seguridad expiran automáticamente después de 1 hora o solo pueden usarse una vez.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <a href="/Facturacion_Electronica/login" class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2">
                    Volver al login
                </a>
                <p class="text-sm text-gray-400 font-medium">
                    ¿Aún necesitas ayuda? <a href="#" class="text-[#A30D2D] font-semibold hover:underline">Contacta a soporte</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <p class="mt-12 text-gray-400 font-medium text-sm">
        &copy; <?= date('Y'); ?> FactuRix. Todos los derechos reservados.
    </p>
</div>
