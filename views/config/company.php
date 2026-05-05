<div x-data="configCompany(<?php echo htmlspecialchars(json_encode($config), ENT_QUOTES, 'UTF-8'); ?>)"
    class="p-8 space-y-6">

    <!-- Page Title -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Datos de Empresa</h1>
            <p class="text-sm text-gray-500 font-medium">Configura los datos fiscales y de contacto de la empresa</p>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-6xl space-y-6">

        <!-- Card 1: Informacion Fiscal -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col">
            <div class="p-6 md:p-8 space-y-8">

                <div class="flex items-center gap-5">
                    <div class="h-12 w-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-md border border-blue-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="22" x2="21" y2="22"></line>
                            <line x1="6" y1="18" x2="6" y2="11"></line>
                            <line x1="10" y1="18" x2="10" y2="11"></line>
                            <line x1="14" y1="18" x2="14" y2="11"></line>
                            <line x1="18" y1="18" x2="18" y2="11"></line>
                            <polygon points="12 2 20 7 4 7 12 2"></polygon>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Información Fiscal</h3>
                        <p class="text-sm text-gray-500 font-medium">Datos que aparecerán en comprobantes y facturas electrónicas</p>
                    </div>
                </div>


                <div class="space-y-6">
                    <!-- Nombre Comercial -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Nombre Comercial</label>
                        <input type="text" x-model="formData.commercial_name"
                            @input="formData.commercial_name = $event.target.value.toUpperCase()"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                            placeholder="EL AVENTURERO">
                    </div>

                    <!-- RUC with Search Button -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">RUC</label>
                        <div class="flex gap-2">
                            <input type="tel" x-model="formData.ruc" maxlength="11"
                                inputmode="numeric"
                                @input="formData.ruc = $event.target.value.replace(/\D/g, '')"
                                @keydown="if(!/[0-9]/.test($event.key) && $event.key !== 'Backspace' && $event.key !== 'Tab' && $event.key !== 'Enter' && $event.key !== 'ArrowLeft' && $event.key !== 'ArrowRight' && $event.key !== 'Delete'){ $event.preventDefault(); }"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                                placeholder="10439772072">
                            <button @click="searchSUNAT()"
                                :disabled="searching || formData.ruc.length !== 11"
                                class="w-12 h-12 bg-white border border-slate-200 rounded-md flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                                <template x-if="!searching">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                </template>
                                <template x-if="searching">
                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                                    </svg>
                                </template>
                            </button>
                        </div>
                    </div>

                    <!-- Razon Social -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Razón Social</label>
                        <input type="text" x-model="formData.company_name" disabled
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                            placeholder="EL AVENTURERO">
                    </div>

                    <!-- Direccion Fiscal -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Dirección Fiscal</label>
                        <input type="text" x-model="formData.address" disabled
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                            placeholder="Se obtiene automáticamente de SUNAT">
                    </div>

                    <!-- Telefono and Email side by side -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Teléfono</label>
                            <input type="tel" x-model="formData.phone"
                                inputmode="numeric"
                                @input="formData.phone = $event.target.value.replace(/\D/g, '')"
                                @keydown="if(!/[0-9]/.test($event.key) && $event.key !== 'Backspace' && $event.key !== 'Tab' && $event.key !== 'Enter' && $event.key !== 'ArrowLeft' && $event.key !== 'ArrowRight' && $event.key !== 'Delete'){ $event.preventDefault(); }"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                                placeholder="941270766">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Email Corporativo</label>
                            <input type="email" x-model="formData.email"
                                @input="formData.email = $event.target.value.toUpperCase()"
                                class="w-full h-11 px-4 bg-white border border-slate-200 rounded-md text-sm font-normal text-slate-900 focus:outline-none focus:ring-1 focus:ring-[#8b0000] focus:border-[#8b0000] transition-all"
                                placeholder="WILMERCOSCOL@GMAIL.COM">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Logo de la Empresa -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col">
            <div class="p-6 md:p-8 space-y-6">
                <div class="space-y-1">
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Logo de la Empresa</h3>
                    <p class="text-sm text-slate-500">Este logo aparecerá en los comprobantes impresos (boletas y facturas)</p>
                </div>

                <div class="flex items-start gap-8">
                    <div class="relative w-32 h-32 bg-slate-50 border border-slate-200 rounded-md flex items-center justify-center text-slate-300">
                        <template x-if="!formData.logo">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                <circle cx="9" cy="9" r="2" />
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                            </svg>
                        </template>
                        <template x-if="formData.logo">
                            <div class="relative w-full h-full p-2">
                                <img :src="formData.logo" class="w-full h-full object-contain rounded-md">
                                <button @click="removeLogo()"
                                    class="absolute -top-3 -right-3 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-all shadow-md group border-2 border-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18m-2 0v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6m3 0V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                    <div class="space-y-4 pt-2">
                        <input type="file" x-ref="logoInput" class="hidden" accept="image/*" @change="handleLogoUpload">
                        <button @click="$refs.logoInput.click()"
                            class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-md hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                            Subir logo
                        </button>
                        <p class="text-[11px] text-slate-400 uppercase font-medium tracking-tight">Formatos: PNG, JPG, WEBP. Recomendado: 400x400px</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Configuracion Tributaria -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col">
            <div class="p-6 md:p-8 space-y-6">
                <div class="space-y-1">
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Configuración Tributaria</h3>
                    <p class="text-sm text-slate-500">Parámetros impositivos y moneda del sistema</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Tasa de IGV (%)</label>
                        <p class="text-[11px] text-slate-400 -mt-1">Tasa de Impuesto General a las Ventas</p>
                        <input type="number" x-model="formData.igv_rate"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                            placeholder="18">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Moneda del Sistema</label>
                        <p class="text-[11px] text-slate-400 -mt-1">Moneda principal de facturación</p>
                        <select x-model="formData.currency_symbol"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                            <option value="S/">Soles (S/)</option>
                            <option value="$">Dólares ($)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Save Button Footer -->
        <div class="flex justify-end pt-4">
            <button @click="saveSettings()"
                :disabled="loading"
                class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <template x-if="!loading">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                    </svg>
                </template>
                <template x-if="loading">
                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                    </svg>
                </template>
                <span x-text="loading ? 'Guardando...' : 'Guardar Cambios'">Guardar Cambios</span>
            </button>
        </div>
    </div>
</div>

</div>
