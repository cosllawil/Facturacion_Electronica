<div class="min-h-screen premium-bg-gradient flex flex-col font-sans text-slate-900 relative w-full">
    <!-- Particles.js Container -->
    <div id="particles-js" class="absolute inset-0 z-0 pointer-events-none"></div>

    <main class="flex-1 flex flex-col items-center justify-center p-4 relative z-10">
        <div x-data="registrationWizard()" class="w-full max-w-lg bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-gray-100/50 overflow-hidden relative">

            <!-- Progress Bar Area -->
            <div class="px-12 pt-12 pb-8">
                <div class="flex items-center justify-between mb-10">
                    <div class="flex items-center gap-4">
                        <template x-for="i in 6">
                            <div class="flex items-center">
                                <div :class="{
                                'w-9 h-9 rounded-full flex items-center justify-center text-[14px] font-semibold transition-all duration-300': true,
                                'bg-[#A30D2D] text-white shadow-lg shadow-[#A30D2D]/20': step === i,
                                'bg-emerald-500 text-white': step > i,
                                'bg-gray-100 text-gray-400': step < i
                            }">
                                    <span x-show="step <= i" x-text="i"></span>
                                    <svg x-show="step > i" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </div>
                            </div>
                        </template>
                    </div>
                    <span class="text-[14px] font-semibold text-gray-300 tracking-tight" x-text="`${step} / 6`"></span>
                </div>

                <!-- Step 1: Names -->
                <div x-show="step === 1" x-cloak class="space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">¿Cómo te llamas?</h2>
                        <p class="text-gray-400 text-sm font-medium">Cuéntanos sobre ti para personalizar tu experiencia</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[13px] font-semibold text-gray-400" for="name">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                Nombre
                            </label>
                            <input type="text" id="name" x-model="formData.name" autofocus @keydown.enter.prevent="document.getElementById('lastName').focus()" placeholder="Juan" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none">
                        </div>
                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[13px] font-semibold text-gray-400" for="lastName">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                Apellido
                            </label>
                            <input type="text" id="lastName" x-model="formData.lastName" @keydown.enter.prevent="document.getElementById('btn-step-1').focus()" placeholder="Pérez" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none">
                        </div>
                    </div>
                    <div class="space-y-6">
                        <button id="btn-step-1" @click="nextStep()" class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2 outline-none focus:ring-2 focus:ring-[#A30D2D]/50 cursor-pointer">
                            Continuar
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                        </button>
                        <p class="text-[11px] text-gray-300 font-medium text-center">
                            Presiona <span class="bg-gray-100 px-2 py-1 rounded border border-gray-200 text-gray-400 font-semibold">Enter</span> para continuar
                        </p>
                    </div>
                </div>

                <!-- Step 2: Email -->
                <div x-show="step === 2" x-cloak class="space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">¿Cuál es tu email?</h2>
                        <p class="text-gray-400 text-sm font-medium">Te enviaremos la confirmación de tu cuenta a este correo</p>
                    </div>
                    <div class="space-y-3">
                        <label class="flex items-center gap-2 text-[13px] font-semibold text-gray-400" for="email-reg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            Correo electrónico
                        </label>
                        <input type="email" id="email-reg" x-model="formData.email" @keydown.enter.prevent="document.getElementById('btn-step-2').focus()" placeholder="tu@empresa.com" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none">
                    </div>
                    <div class="flex gap-4">
                        <button @click="prevStep()" class="w-16 bg-gray-50 text-gray-300 rounded-2xl hover:bg-gray-100 transition-all flex items-center justify-center border border-gray-100 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5m7 7-7-7 7-7" />
                            </svg>
                        </button>
                        <button id="btn-step-2" @click="nextStep()" class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2 outline-none focus:ring-2 focus:ring-[#A30D2D]/50 cursor-pointer">
                            Continuar
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Verification (OTP) -->
                <div x-show="step === 3" x-cloak class="space-y-8">
                    <div class="text-center space-y-4">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Verifica tu email</h2>
                            <p class="text-gray-400 text-sm font-medium px-4">Ingresa el código que enviamos a <span class="text-gray-900 font-semibold" x-text="formData.email"></span></p>
                        </div>
                    </div>

                    <div class="flex justify-center gap-3">
                        <template x-for="(digit, index) in 6">
                            <input type="text" maxlength="1" @input="handleOtpInput($event, index)" :id="`otp-${index}`"
                                class="w-12 h-14 text-center text-xl font-semibold bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none">
                        </template>
                    </div>

                    <div class="space-y-6 pt-2">
                        <button @click="nextStep()" class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2 cursor-pointer">
                            Verificar código
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                        </button>

                        <button @click="resendOtp()" :disabled="timer > 0" :class="{'opacity-50 cursor-not-allowed': timer > 0}" class="w-full text-[11px] font-semibold text-gray-300 uppercase tracking-widest hover:text-[#A30D2D] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 2v6h-6" />
                                <path d="M3 12a9 9 0 0 1 15-6.7L21 8" />
                                <path d="M3 22v-6h6" />
                                <path d="M21 12a9 9 0 0 1-15 6.7L3 16" />
                            </svg>
                            Reenviar código <span x-show="timer > 0" x-text="'en ' + timer + 's'"></span>
                        </button>

                        <button @click="prevStep()" class="w-full text-[11px] font-semibold text-gray-300 hover:text-gray-900 transition-colors uppercase tracking-widest cursor-pointer">Volver atrás</button>
                    </div>
                </div>

                <!-- Step 4: Business Info -->
                <div x-show="step === 4" x-cloak class="space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Sobre tu negocio</h2>
                        <p class="text-gray-400 text-sm font-medium">Configura los datos básicos de tu empresa</p>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[13px] font-semibold text-gray-400" for="companyName">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21h18" />
                                    <path d="M3 7v1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7H3l.5-4h17l.5 4z" />
                                    <path d="M4 21V10" />
                                    <path d="M20 21V10" />
                                    <path d="M9 21v-4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v4" />
                                </svg>
                                Nombre de la empresa
                            </label>
                            <input type="text" id="companyName" x-model="formData.companyName" @keydown.enter.prevent="document.getElementById('ruc').focus()" placeholder="Mi Empresa S.A.C." class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none">
                        </div>
                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[13px] font-semibold text-gray-400" for="ruc">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                    <line x1="3" y1="9" x2="21" y2="9" />
                                    <line x1="9" y1="21" x2="9" y2="9" />
                                </svg>
                                RUC
                            </label>
                            <input type="text" id="ruc" x-model="formData.ruc" @keydown.enter.prevent="document.getElementById('btn-step-4').focus()" placeholder="20123456789" maxlength="11" @input="formData.ruc = $event.target.value.replace(/[^0-9]/g, '')" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none">
                        </div>
                    </div>
                    <div class="pt-2">
                        <button id="btn-step-4" @click="nextStep()" class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2 outline-none focus:ring-2 focus:ring-[#A30D2D]/50 cursor-pointer">
                            Continuar
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 5: Password -->
                <div x-show="step === 5" x-cloak class="space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Crea tu contraseña</h2>
                        <p class="text-gray-400 text-sm font-medium">Asegura tu cuenta con una clave sólida</p>
                    </div>
                    <div class="space-y-3">
                        <label class="flex items-center gap-2 text-[13px] font-semibold text-gray-400" for="password-reg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            Contraseña segura
                        </label>
                        <input type="password" id="password-reg" x-model="formData.password" autofocus @keydown.enter.prevent="document.getElementById('btn-final').focus()" placeholder="••••••••" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#A30D2D]/10 focus:border-[#A30D2D] transition-all text-sm outline-none">
                    </div>

                    <div class="p-4 bg-amber-50 rounded-2xl border border-amber-100/50 flex items-start gap-4">
                        <div class="w-6 h-6 bg-amber-200 text-amber-700 rounded-lg flex-shrink-0 flex items-center justify-center text-[10px] font-semibold">
                            !
                        </div>
                        <p class="text-[11px] text-amber-800 font-medium leading-relaxed">Usa al menos 8 caracteres, mezclando letras, números y símbolos para mayor seguridad.</p>
                    </div>

                    <div class="flex gap-4 pt-2">
                        <button id="btn-back-5" @click="prevStep()" class="w-16 bg-gray-50 text-gray-300 rounded-2xl hover:bg-gray-100 transition-all flex items-center justify-center border border-gray-100 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5m7 7-7-7 7-7" />
                            </svg>
                        </button>
                        <button id="btn-final" @click="completeRegistration()" class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2 outline-none focus:ring-2 focus:ring-[#A30D2D]/50 cursor-pointer">
                            Finalizar registro
                            <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                            <svg x-show="loading" class="animate-spin h-6 w-6 text-white" xml:space="preserve" viewBox="0 0 50 50">
                                <path fill="currentColor" d="M25.251 6.461c-10.318 0-18.683 8.365-18.683 18.683h4.068c0-8.071 6.543-14.615 14.615-14.615V6.461z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 6: Welcome / Done -->
                <div x-show="step === 6" x-cloak class="text-center py-6 space-y-8">
                    <div class="w-24 h-24 bg-emerald-50 rounded-[2.5rem] flex items-center justify-center mx-auto text-emerald-500 shadow-xl shadow-emerald-500/10">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                    </div>
                    <div class="space-y-3">
                        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">¡Bienvenido, <span x-text="formData.name"></span>!</h2>
                        <p class="text-gray-400 text-base font-medium leading-relaxed px-6">Tu cuenta en FactuRix ha sido creada exitosamente. Estamos listos para hacer crecer tu negocio.</p>
                    </div>
                    <div class="pt-4">
                        <a href="/Facturacion_Electronica/login" class="w-full bg-[#A30D2D] text-white font-semibold py-3 px-4 rounded-xl hover:opacity-90 active:scale-[0.98] transition-all shadow-lg shadow-[#A30D2D]/20 flex items-center justify-center gap-2">
                            Comenzar ahora
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
