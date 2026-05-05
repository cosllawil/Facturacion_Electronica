<div class="min-h-screen premium-bg-gradient flex flex-col items-center justify-center p-6 w-full relative">
    <!-- Reset Form Card -->
    <div class="w-full max-w-sm bg-white rounded-[2rem] shadow-2xl border border-gray-50 overflow-hidden relative z-10">
        <div class="p-8 text-center pb-0">
            <h2 class="text-xl font-bold text-gray-900 mb-2 tracking-tight">Nueva contraseña</h2>
            <p class="text-[12px] text-gray-400 font-medium px-4 leading-relaxed">
                Ingresa tu nueva contraseña para <span class="text-[#A30D2D] font-semibold"><?= htmlspecialchars($email) ?></span>
            </p>
        </div>

        <form id="reset-form" onsubmit="handleReset(event)" class="p-8 space-y-5">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <!-- Password Field -->
            <div class="space-y-3">
                <label for="password" class="block text-sm font-semibold text-gray-800">Nueva contraseña</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-[#A30D2D] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                    </span>
                    <input type="password" id="password" name="password" required oninput="validatePasswords()"
                        class="block w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none placeholder-gray-300 shadow-sm"
                        placeholder="********">
                    <button type="button" onclick="toggleVisibility('password')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Confirm Password Field -->
            <div class="space-y-3">
                <label for="confirm_password" class="block text-sm font-semibold text-gray-800">Confirmar contraseña</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-[#A30D2D] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                    </span>
                    <input type="password" id="confirm_password" name="confirm_password" required oninput="validatePasswords()"
                        class="block w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none placeholder-gray-300 shadow-sm"
                        placeholder="********">
                    <button type="button" onclick="toggleVisibility('confirm_password')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" id="submit-btn" disabled
                class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2 opacity-50 cursor-not-allowed">
                Actualizar contraseña
            </button>

            <div class="text-center pt-2">
                <a href="/Facturacion_Electronica/login" class="text-xs font-bold text-gray-400 uppercase tracking-widest hover:text-[#A30D2D] transition-colors" style="text-decoration: none;">Volver al login</a>
            </div>
        </form>

        <!-- Footer Info -->
        <p class="mb-8 text-center text-xs text-gray-400 animate-in fade-in delay-500 duration-1000 fill-mode-both">
            &copy; <?= date('Y'); ?> FactuRix &bull; Tecnología inteligente
        </p>
    </div>
</div>
