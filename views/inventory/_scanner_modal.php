<!-- Scanner Modal -->
<div id="scanner-modal" class="fixed inset-0 z-[1000] items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden" style="display:none;">
    <div class="bg-white rounded-2xl w-full max-w-lg overflow-hidden shadow-2xl border border-gray-100">
        <!-- Header -->
        <div class="px-6 py-4 flex items-center justify-between border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-red-50 text-[#A30D2D]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                        <circle cx="12" cy="13" r="4" />
                    </svg>
                </div>
                <h3 class="text-[15px] font-bold text-gray-900">Escanear con cámara</h3>
            </div>
            <button type="button" onclick="window.scannerModal.close()" class="p-1.5 hover:bg-gray-100 rounded-md text-gray-400 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <!-- Body -->
        <div class="p-4">
            <div class="relative w-full bg-slate-950 rounded-xl overflow-hidden border border-gray-200 shadow-inner" style="aspect-ratio: 16/9;">
                <!-- Container for library feed -->
                <div id="scanner-container" style="width:100%;height:100%;position:relative;"></div>

                <!-- Overlay Elements -->
                <div id="scanner-overlay" class="absolute inset-0 pointer-events-none" style="z-index:30;display:none;">
                    <!-- Laser line -->
                    <div class="absolute left-0 right-0 h-[2.5px] bg-red-500 shadow-[0_0_15px_rgba(239,68,68,1)]" style="z-index:10;animation:scan 2s linear infinite;"></div>
                    <!-- Corners -->
                    <div class="absolute top-8 left-8 w-10 h-10 border-t-4 border-l-4 border-white rounded-tl-sm opacity-60"></div>
                    <div class="absolute top-8 right-8 w-10 h-10 border-t-4 border-r-4 border-white rounded-tr-sm opacity-60"></div>
                    <div class="absolute bottom-8 left-8 w-10 h-10 border-b-4 border-l-4 border-white rounded-bl-sm opacity-60"></div>
                    <div class="absolute bottom-8 right-8 w-10 h-10 border-b-4 border-r-4 border-white rounded-br-sm opacity-60"></div>

                    <!-- Text Hint -->
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-2 rounded-full bg-black/60 px-5 py-2.5 text-[11px] font-bold text-white uppercase tracking-wider backdrop-blur-md whitespace-nowrap border border-white/10" style="z-index:20;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-white/80">
                            <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                            <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                            <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                            <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                            <path d="M7 12h10" />
                        </svg>
                        Apunta al código QR o de barras
                    </div>
                </div>

                <!-- Loading State -->
                <div id="scanner-loading" class="absolute inset-0 bg-slate-900 flex flex-col items-center justify-center p-6 text-center" style="z-index:40;">
                    <div class="w-10 h-10 border-2 border-white/20 border-t-white rounded-full animate-spin mb-4"></div>
                    <p class="text-[13px] text-gray-400 font-medium tracking-tight">Iniciando cámara...</p>
                </div>

                <!-- Error State -->
                <div id="scanner-error" class="absolute inset-0 bg-slate-900 flex flex-col items-center justify-center p-6 text-center" style="z-index:40;display:none;">
                    <div class="w-12 h-12 bg-red-500/10 text-red-500 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="15" y1="9" x2="9" y2="15" />
                            <line x1="9" y1="9" x2="15" y2="15" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-white mb-1">Error de acceso</p>
                    <p class="text-[11px] text-gray-400">Verifica permisos de cámara.</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-4 border-t border-gray-100 flex justify-end">
            <button type="button" onclick="window.scannerModal.close()"
                class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>

                Cerrar Escaner
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes scan {
        0% {
            top: 10%;
            opacity: 0;
        }

        10% {
            opacity: 1;
        }

        90% {
            opacity: 1;
        }

        100% {
            top: 90%;
            opacity: 0;
        }
    }
</style>
