<?php
$supplierData = [
    'supplier' => $supplier ?? null,
    'isEdit' => $isEdit ?? false,
    'isView' => $isView ?? false,
];
?>
<div x-data="supplierFormManager(<?= htmlspecialchars(json_encode($supplierData)) ?>)">
    <div class="p-8 space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight" x-text="isView ? 'Detalle del Proveedor' : (isEdit ? 'Editar Proveedor' : 'Nuevo Proveedor')"></h1>
                <p class="text-sm text-gray-500 font-medium" x-text="isView ? 'Información completa del registro' : 'Completa los campos para gestionar el proveedor'"></p>
            </div>
            <div class="flex items-center gap-4">
                <a href="/Facturacion_Electronica/inventario/proveedores"
                    class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m11 17-5-5 5-5" />
                        <path d="M18 12H6" />
                    </svg>
                    REGRESAR
                </a>
            </div>
        </div>

        <!-- Main Form Bento Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-0 gap-6">
            <!-- Section 1: Identity & Legal (Left Column) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="2" width="16" height="20" rx="2" ry="2" />
                                <path d="M9 22v-4h6v4" />
                                <path d="M8 6h.01" />
                                <path d="M16 6h.01" />
                                <path d="M8 10h.01" />
                                <path d="M16 10h.01" />
                                <path d="M8 14h.01" />
                                <path d="M16 14h.01" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold tracking-tight text-slate-800">Datos del Proveedor</h3>
                            <p class="text-[13px] text-slate-400 font-medium">Información fiscal y de contacto principal</p>
                        </div>
                    </div>

                    <div class="p-8 space-y-7">
                        <!-- RUC and Razon Social Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                            <div class="space-y-3">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">RUC <span class="text-red-500">*</span></label>
                                <div class="flex gap-3">
                                    <input type="text" x-model="formData.ruc" maxlength="11" :disabled="isView"
                                        class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 disabled:bg-slate-50 disabled:text-slate-400"
                                        placeholder="20123456789">
                                    <button type="button" @click="searchSunat()" x-show="!isView"
                                        class="w-12 h-12 bg-white text-slate-400 hover:text-blue-500 hover:border-blue-200 border border-slate-200 rounded-2xl transition-all shadow-sm flex items-center justify-center group shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:scale-110 transition-transform">
                                            <circle cx="11" cy="11" r="8" />
                                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                        </svg>
                                    </button>
                                </div>
                                <p class="text-[11px] text-gray-500 font-medium ml-1">Ingresa el RUC y presiona buscar para autocompletar</p>
                            </div>

                            <div class="space-y-3">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Razón Social <span class="text-red-500">*</span></label>
                                <input type="text" x-model="formData.name" @input="capitalize('name')" :disabled="isView"
                                    class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 uppercase disabled:bg-slate-50 disabled:text-slate-400"
                                    placeholder="EMPRESA S.A.C.">
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Nombre Comercial</label>
                            <input type="text" x-model="formData.comercial_name" @input="capitalize('comercial_name')" :disabled="isView"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 uppercase disabled:bg-slate-50 disabled:text-slate-400"
                                placeholder="NOMBRE DE FANTASÍA (OPCIONAL)">
                        </div>

                        <div class="space-y-3">
                            <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Dirección</label>
                            <input type="text" x-model="formData.address" @input="capitalize('address')" :disabled="isView"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 uppercase disabled:bg-slate-50 disabled:text-slate-400"
                                placeholder="AV. PRINCIPAL 123, LIMA">
                        </div>

                        <!-- Telefono and Email -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Teléfono</label>
                                <input type="text" x-model="formData.phone" @input="formatPhone('phone')" :disabled="isView"
                                    class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 disabled:bg-slate-50 disabled:text-slate-400"
                                    placeholder="987654321">
                            </div>
                            <div class="space-y-3">
                                <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Email</label>
                                <input type="email" x-model="formData.email" @input="capitalize('email')" :disabled="isView"
                                    class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 uppercase disabled:bg-slate-50 disabled:text-slate-400"
                                    placeholder="CONTACTO@EMPRESA.COM">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Contact Person -->
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg text-2xl font-bold tracking-tight">Persona de Contacto</h3>
                            <p class="text-[11px] text-gray-500 font-medium">Datos del representante o encargado de ventas</p>
                        </div>
                    </div>

                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Nombre del Contacto</label>
                            <input type="text" x-model="formData.contact_name" @input="capitalize('contact_name')" :disabled="isView"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 uppercase disabled:bg-slate-50 disabled:text-slate-400"
                                placeholder="JUAN PÉREZ">
                        </div>
                        <div class="space-y-3">
                            <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Teléfono del Contacto</label>
                            <input type="text" x-model="formData.contact_phone" @input="formatPhone('contact_phone')" :disabled="isView"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-blue-400 transition-all placeholder:text-gray-300 disabled:bg-slate-50 disabled:text-slate-400"
                                placeholder="912345678">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Commercial Conditions -->
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/40 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg text-2xl font-bold tracking-tight">Condiciones Comerciales</h3>
                            <p class="text-[11px] text-gray-500 font-medium">Términos de pago y estado del proveedor</p>
                        </div>
                    </div>

                    <div class="p-8 space-y-7">
                        <div class="space-y-3 max-w-md">
                            <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 ml-1">Días de Crédito</label>
                            <input type="number" x-model.number="formData.credit_days" :disabled="isView"
                                class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl text-[15px] font-medium text-slate-600 focus:ring-4 focus:ring-emerald-500/5 focus:border-emerald-400 outline-none transition-all placeholder:text-slate-300 disabled:bg-slate-50 disabled:text-slate-400"
                                placeholder="0">
                            <p class="text-[11px] text-gray-500 font-medium ml-1">0 para pago al contado</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="flex items-center justify-end gap-3 mt-10 mb-6">
            <a href="/Facturacion_Electronica/inventario/proveedores"
                class="bg-[#F59E0B] text-white hover:bg-[#D97706] rounded-xl px-6 py-3.5 text-xs font-bold uppercase tracking-widest shadow-lg shadow-amber-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
                CANCELAR
            </a>

            <button x-show="!isView" @click="save()" :disabled="saving"
                class="bg-[#A30D2D] text-white hover:bg-[#801c3d] rounded-xl px-7 py-3.5 text-xs font-bold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:opacity-50 disabled:shadow-none">
                <template x-if="!saving">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </template>
                <div x-show="saving" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                <span x-text="isEdit ? 'GUARDAR CAMBIOS' : 'CREAR PROVEEDOR'"></span>
            </button>
        </div>
    </div>
</div>
