<!-- Centered Card Login Design with Premium Polish -->
<div class="flex-1 w-full min-h-screen flex items-center justify-center p-6 login-bg-gradient transition-all duration-1000">

    <!-- Particles.js Container -->
    <div id="particles-js" class="absolute inset-0 z-0 pointer-events-none"></div>

    <div class="w-full max-w-md z-10 animate-in zoom-in duration-700">
        <!-- Main Card with Glassmorphism -->
        <div class="bg-white/90 backdrop-blur-xl rounded-[2.5rem] pt-0 px-10 pb-10 premium-card-shadow border border-white/20 relative overflow-hidden">

            <!-- Logo Section -->
            <div class="flex flex-col items-center -mt-10 -mb-4 animate-in fade-in slide-in-from-top-4 delay-100 duration-1000 fill-mode-both">
                <div class="transition-transform duration-500 hover:scale-105 active:scale-95">
                    <img src="/Facturacion_Electronica/public/assets/img/logo-facturix.png" alt="FactuRix Logo" class="h-[300px] w-auto object-contain">
                </div>
                <div class="text-center -mt-20 mb-10">
                    <h1 class="text-lg text-2xl font-bold tracking-tight">Inicia sesión</h1>
                    <p class="text-sm text-gray-400 font-medium mt-1">Accede a tu panel de administración</p>
                </div>
            </div>

            <!-- Form Section -->
            <form id="login-form" action="/Facturacion_Electronica/login" method="POST" onsubmit="return handleLogin(event)" class="space-y-6">
                <!-- Field: Email -->
                <div class="space-y-2 animate-in fade-in slide-in-from-bottom-2 delay-200 duration-1000 fill-mode-both">
                    <label for="email" class="block text-sm font-medium text-gray-700 ml-1">Correo electrónico</label>
                    <div class="relative group inner-glow rounded-2xl transition-all">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-primary transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" autofocus autocomplete="off"
                            onkeydown="if(event.key==='Enter'){event.preventDefault();document.getElementById('password').focus();}"
                            class="w-full pl-11 pr-4 py-3.5 border border-gray-200 bg-white rounded-2xl focus:bg-white focus:border-primary/20 transition-all text-sm outline-none"
                            placeholder="tu@correo.com">
                    </div>
                </div>

                <!-- Field: Password -->
                <div class="space-y-2 animate-in fade-in slide-in-from-bottom-2 delay-300 duration-1000 fill-mode-both">
                    <div class="flex items-center justify-between px-1">
                        <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                        <button type="button" onclick="openRecoveryModal()" class="text-xs text-primary font-semibold hover:text-primary/80 transition-all" style="text-decoration: none;">¿Olvidaste tu clave?</button>
                    </div>
                    <div class="relative group inner-glow rounded-2xl transition-all">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-primary transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <input type="password" id="password" name="password"
                            onkeydown="if(event.key==='Enter'){event.preventDefault();document.getElementById('btn-login').focus();}"
                            class="w-full pl-11 pr-12 py-3.5 border border-gray-200 bg-white rounded-2xl focus:bg-white focus:border-primary/20 transition-all text-sm outline-none"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 transition-colors" id="toggle-btn">
                            <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden">
                                <path d="m2 2 20 20M6.712 6.712A10.814 10.814 0 0 0 1.933 12c.323.81 1.09 2.155 2.24 3.518A10.85 10.85 0 0 0 12 20c.341 0 .68-.017 1.015-.05M17.288 17.288A10.82 10.82 0 0 0 22.115 12c-.322-.81-1.088-2.154-2.236-3.514A10.853 10.853 0 0 0 12 4c-.347 0-.691.017-1.03.05M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btn-login"
                    class="w-full bg-primary text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2 outline-none focus:ring-2 focus:ring-primary/50">
                    <span>Entrar al sistema</span>
                    <!-- Loading Spinner (Hidden by default) -->
                    <svg id="login-spinner" class="hidden animate-spin h-5 w-5 text-white" xml:space="preserve" viewBox="0 0 50 50">
                        <path fill="currentColor" d="M25.251 6.461c-10.318 0-18.683 8.365-18.683 18.683h4.068c0-8.071 6.543-14.615 14.615-14.615V6.461z"></path>
                    </svg>
                    <!-- Arrow Icon -->
                    <svg id="login-arrow" class="group-hover:translate-x-1 transition-transform" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <div class="mt-6 pt-6   border-gray-50 text-center animate-in fade-in delay-500 duration-1000 fill-mode-both">
                <p class="text-sm font-medium text-gray-500">
                    ¿Aún no tienes acceso al Sistema?
                    <a href="/Facturacion_Electronica/empezar" class="inline-block mt-1 font-semibold text-primary hover:text-primary/80 transition-all" style="text-decoration: none;">Regístrate</a>
                </p>
            </div>
        </div>

        <!-- Footer Info -->
        <p class="mt-4 text-center text-xs text-gray-400 animate-in fade-in delay-500 duration-1000 fill-mode-both">
            &copy; <?php echo date('Y'); ?> FactuRix | Sistema inteligente de facturación tecnológica
        </p>
    </div>

    <!-- Recovery Password Modal (Softened) -->
    <div id="recovery-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
        <div class="w-full max-w-md bg-white/95 backdrop-blur-lg rounded-[2rem] shadow-2xl border border-white/20 transform transition-all scale-95 opacity-0 duration-300 overflow-hidden" id="recovery-content">
            <div class="p-8 pb-4 relative">
                <button onclick="closeRecoveryModal()" class="absolute top-6 right-6 p-2 text-gray-300 hover:text-gray-900 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>

                <h3 class="text-xl font-bold text-gray-900">Recuperar acceso</h3>
                <p class="text-sm text-gray-400 mt-2">Ingresa tu correo para recibir las instrucciones.</p>
            </div>

            <form id="recovery-form" onsubmit="handleRecovery(event)" class="p-8 pt-4 space-y-6">
                <div class="space-y-2">
                    <label for="recovery-email" class="text-[10px] font-bold text-gray-700 uppercase tracking-widest ml-1">Correo electrónico</label>
                    <div class="relative inner-glow rounded-2xl">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </span>
                        <input type="email" id="recovery-email" name="recovery-email" autocomplete="off"
                            class="block w-full pl-11 pr-4 py-3.5 border border-gray-200 bg-white rounded-2xl focus:bg-white focus:border-primary/20 transition-all text-sm outline-none"
                            placeholder="tu@correo.com">
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="flex-1 py-3.5 bg-primary text-white font-semibold rounded-2xl hover:opacity-95 shadow-lg shadow-primary/10 transition-all text-sm flex items-center justify-center gap-2 group">
                        <span>Enviar instrucciones</span>
                        <svg class="group-hover:translate-x-1 transition-transform" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Success Recovery Modal (Softened) -->
    <div id="success-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
        <div class="w-full max-w-sm bg-white/95 backdrop-blur-lg rounded-[2rem] shadow-2xl border border-white/20 transform transition-all scale-95 opacity-0 duration-300 overflow-hidden text-center p-10" id="success-content">
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-6 text-emerald-500 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
            </div>

            <h3 class="text-xl font-bold text-gray-900 mb-2">¡Correo enviado!</h3>
            <p class="text-gray-400 text-sm mb-8 px-2">
                Revisa la bandeja de entrada de <br><span id="success-email" class="text-gray-900 font-semibold"></span>
            </p>

            <button onclick="closeSuccessModal()" class="w-full py-3.5 bg-gray-900 text-white text-sm font-semibold rounded-2xl hover:bg-gray-800 transition-all">
                Entendido
            </button>
        </div>
    </div>