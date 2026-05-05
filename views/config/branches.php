<div x-data="configBranches()" class="p-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-2">
        <div class="flex items-center gap-4">
            <div class="h-12 w-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Sucursales y Almacenes</h1>
                <p class="text-sm text-gray-500 font-medium tracking-tight">Gestiona tus puntos de venta, centros de distribución y oficinas administrativas</p>
            </div>
        </div>
        <button @click="openCreateModal()" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-6 py-3.5 text-xs font-bold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 group">
            <svg class="group-hover:rotate-90 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="19" x2="19" y2="12" />
            </svg>
            Nueva Sucursal
        </button>
    </div>

    <!-- Modal: Nueva Ubicación -->
    <template x-teleport="body">
        <div x-show="showModal"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/40 backdrop-blur-[2px] "
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click.away="if (!document.querySelector('.swal2-container')) showModal = false"
                x-init="$watch('showModal', value => { if(value) setTimeout(() => $refs.nameInput.focus(), 100) })"
                class="bg-white rounded-[2rem] w-full max-w-xl shadow-2xl overflow-hidden border border-gray-100"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <!-- Modal Header -->
                <div class="px-8 pt-7 pb-4 flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight" x-text="isEditing ? 'Editar ' + formData.type : 'Nueva Ubicación'"></h2>
                        <p class="text-sm text-gray-500 font-medium" x-text="isEditing ? 'Actualiza los detalles de esta sede' : 'Agrega una nueva tienda o almacén'"></p>
                    </div>
                    <button @click="showModal = false" class="p-1 hover:bg-gray-50 rounded-lg transition-colors text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="px-8 py-4 space-y-5 max-h-[75vh] overflow-y-auto custom-scrollbar">
                    <!-- Dropdown: Tipo -->
                    <div class="space-y-1">
                        <label class="text-[12px] font-bold text-gray-700 uppercase">Tipo de ubicación</label>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" type="button"
                                class="w-full bg-gray-50/50 border border-gray-100 rounded-2xl px-4 py-3 flex items-center justify-between text-gray-700 font-bold hover:border-gray-200 transition-all outline-none focus:ring-4 focus:ring-rose-500/5 text-[13px] shadow-sm">
                                <div class="flex items-center gap-3">
                                    <div :class="{
                                        'bg-blue-50 text-blue-600': formData.type === 'Tienda',
                                        'bg-amber-50 text-amber-600': formData.type === 'Almacén',
                                        'bg-purple-50 text-purple-600': formData.type === 'Oficina'
                                    }" class="h-8 w-8 rounded-xl flex items-center justify-center transition-colors shadow-sm border border-white">
                                        <!-- Icon: Tienda -->
                                        <svg x-show="formData.type === 'Tienda'" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                            <polyline points="9 22 9 12 15 12 15 22" />
                                        </svg>
                                        <!-- Icon: Almacén -->
                                        <svg x-show="formData.type === 'Almacén'" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                            <path d="M12 22V12" />
                                        </svg>
                                        <!-- Icon: Oficina -->
                                        <svg x-show="formData.type === 'Oficina'" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="16" height="16" x="4" y="4" rx="2" />
                                            <path d="M9 22V12h6v10" />
                                            <path d="M8 4v.01" />
                                            <path d="M16 4v.01" />
                                            <path d="M12 4v.01" />
                                            <path d="M12 8v.01" />
                                            <path d="M8 8v.01" />
                                            <path d="M16 8v.01" />
                                            <path d="M12 12v.01" />
                                            <path d="M8 12v.01" />
                                            <path d="M16 12v.01" />
                                        </svg>
                                    </div>
                                    <span x-text="formData.type"></span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 transform transition-transform" :class="open ? 'rotate-180' : ''">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute z-[110] w-full mt-2 bg-white border border-gray-100 rounded-[1.5rem] shadow-2xl p-2 overflow-hidden"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2 scale-95">

                                <button @click="formData.type = 'Tienda'; open = false" class="group w-full flex items-center justify-between p-3 hover:bg-blue-50/50 rounded-xl transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                                <polyline points="9 22 9 12 15 12 15 22" />
                                            </svg>
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[11px] font-bold text-gray-800">Tienda</p>
                                            <p class="text-[10px] text-gray-400 font-medium">Atención directa al público</p>
                                        </div>
                                    </div>
                                    <div x-show="formData.type === 'Tienda'" class="h-2 w-2 rounded-full bg-blue-500"></div>
                                </button>

                                <button @click="formData.type = 'Almacén'; open = false" class="group w-full flex items-center justify-between p-3 hover:bg-amber-50/50 rounded-xl transition-all mt-1">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                <path d="m3.3 7 8.7 5 8.7-5" />
                                                <path d="M12 22V12" />
                                            </svg>
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[13px] font-bold text-gray-800">Almacén</p>
                                            <p class="text-[10px] text-gray-400 font-medium">Control de stock y distribución</p>
                                        </div>
                                    </div>
                                    <div x-show="formData.type === 'Almacén'" class="h-2 w-2 rounded-full bg-amber-500"></div>
                                </button>

                                <button @click="formData.type = 'Oficina'; open = false" class="group w-full flex items-center justify-between p-3 hover:bg-purple-50/50 rounded-xl transition-all mt-1">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="16" height="16" x="4" y="4" rx="2" />
                                                <path d="M9 22V12h6v10" />
                                                <path d="M12 4v.01" />
                                                <path d="M12 8v.01" />
                                                <path d="M12 12v.01" />
                                            </svg>
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[13px] font-bold text-gray-800">Oficina</p>
                                            <p class="text-[10px] text-gray-400 font-medium">Gestión administrativa</p>
                                        </div>
                                    </div>
                                    <div x-show="formData.type === 'Oficina'" class="h-2 w-2 rounded-full bg-purple-500"></div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-center gap-1.5 ml-0.5">
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Nombre de la Sede</label>
                            <span class="text-[10px] text-gray-400 font-medium tracking-tight uppercase">(Aparece en tickets y reportes)</span>
                        </div>
                        <input type="text" x-model="formData.name" x-ref="nameInput"
                            @input="formData.name = $event.target.value.toUpperCase()"
                            @keydown.enter.prevent="$refs.cityInput.focus()"
                            placeholder="EJ: TIENDA PRINCIPAL CENTRAL"
                            class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Input: Ciudad -->
                        <div class="space-y-1">
                            <div class="flex items-center gap-1.5 ml-0.5">
                                <label class="text-[12px] font-bold text-gray-700 uppercase">Ciudad</label>
                                <span class="text-[10px] text-gray-400 font-medium">(solo la ciudad)</span>
                            </div>
                            <input type="text" x-model="formData.city" x-ref="cityInput"
                                @input="formData.city = $event.target.value.toUpperCase()"
                                @keydown.enter.prevent="$refs.addressInput.focus()"
                                placeholder="EJ: LIMA, CUSCO, AREQUIPA..."
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                        </div>
                        <!-- Input: Dirección -->
                        <div class="space-y-1">
                            <div class="flex items-center gap-1.5 ml-0.5">
                                <label class="text-[12px] font-bold text-gray-700 uppercase">Dirección</label>
                                <span class="text-[10px] invisible opacity-0">(espaciador)</span>
                            </div>
                            <input type="text" x-model="formData.address" x-ref="addressInput"
                                @input="formData.address = $event.target.value.toUpperCase()"
                                @keydown.enter.prevent="$refs.phoneInput.focus()"
                                placeholder="AV. PRINCIPAL 123, DISTRITO"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Input: Teléfono -->
                        <div class="space-y-1">
                            <div class="flex items-center gap-1.5 ml-0.5">
                                <label class="text-[12px] font-bold text-gray-700 uppercase">Teléfono</label>
                                <span class="text-[10px] text-gray-400 font-medium">(9 dígitos)</span>
                            </div>
                            <input type="text" x-model="formData.phone" x-ref="phoneInput"
                                @input="formData.phone = formData.phone.replace(/[^0-9]/g, '').slice(0, 9)"
                                @keydown.enter.prevent="$refs.whatsappInput.focus()"
                                placeholder="999999999"
                                maxlength="9"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                                pattern="\d{9}">
                        </div>
                        <!-- Input: WhatsApp -->
                        <div class="space-y-1">
                            <div class="flex items-center gap-1.5 ml-0.5">
                                <label class="text-[12px] font-bold text-gray-700 uppercase">WhatsApp</label>
                                <span class="text-[10px] text-gray-400 font-medium">(9 dígitos)</span>
                            </div>
                            <input type="text" x-model="formData.whatsapp" x-ref="whatsappInput"
                                @input="formData.whatsapp = formData.whatsapp.replace(/[^0-9]/g, '').slice(0, 9)"
                                @keydown.enter.prevent="$refs.scheduleInput.focus()"
                                placeholder="999999999"
                                maxlength="9"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300"
                                pattern="\d{9}">
                        </div>
                    </div>

                    <!-- Input: Horario -->
                    <div class="space-y-1">
                        <div class="flex items-center gap-1.5 ml-0.5">
                            <label class="text-[12px] font-bold text-gray-700 uppercase">Horario de atención</label>
                            <span class="text-[10px] text-gray-400 font-medium">(opcional)</span>
                        </div>
                        <input type="text" x-model="formData.schedule" x-ref="scheduleInput"
                            @input="formData.schedule = $event.target.value.toUpperCase()"
                            @keydown.enter.prevent="$refs.submitBtn.focus()"
                            placeholder="7:30 AM – 8:00 PM" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>

                    <!-- Opciones Switches -->
                    <div class="pt-1">
                        <label class="text-[11px] font-bold text-gray-800 tracking-tight mb-2.5 block">Opciones</label>
                        <div class="space-y-2.5">
                            <!-- Switch: Vende Online -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[13px] font-bold text-gray-800 tracking-tight">Vende Online</p>
                                    <p class="text-[10px] text-gray-400 font-medium">Disponible para pedidos del e-commerce</p>
                                </div>
                                <button @click="formData.vendeOnline = !formData.vendeOnline" type="button"
                                    :class="formData.vendeOnline ? 'bg-[#A30D2D]' : 'bg-gray-200'"
                                    class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors duration-200 focus:outline-none">
                                    <span :class="formData.vendeOnline ? 'translate-x-[22px]' : 'translate-x-1'"
                                        class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200 ease-in-out shadow-sm"></span>
                                </button>
                            </div>
                            <!-- Switch: Tiene POS -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[13px] font-bold text-gray-800 tracking-tight">Tiene POS</p>
                                    <p class="text-[10px] text-gray-400 font-medium">Puede realizar ventas de punto de venta</p>
                                </div>
                                <button @click="formData.tienePOS = !formData.tienePOS" type="button"
                                    :class="formData.tienePOS ? 'bg-[#A30D2D]' : 'bg-gray-200'"
                                    class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors duration-200 focus:outline-none">
                                    <span :class="formData.tienePOS ? 'translate-x-[22px]' : 'translate-x-1'"
                                        class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200 ease-in-out shadow-sm"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="py-5 flex justify-end gap-3">
                    <button @click="showModal = false" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        CANCELAR
                    </button>
                    <button @click="submitForm()" x-ref="submitBtn" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:shadow-none">
                        <svg x-show="!isEditing" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                        </svg>
                        <svg x-show="isEditing" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        <span x-text="isEditing ? 'ACTUALIZAR' : 'CREAR'">CREAR</span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Branches List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (empty($branches)): ?>
            <div class="col-span-full py-24 flex flex-col items-center justify-center text-gray-400 bg-white border-2 border-dashed border-gray-100 rounded-[3rem] shadow-sm">
                <div class="h-20 w-20 rounded-3xl bg-gray-50 flex items-center justify-center mb-6 shadow-inner border border-white">
                    <svg class="text-gray-300" xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 12-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">No hay sucursales registradas</h3>
                <p class="text-sm font-medium text-gray-400">Comienza agregando tu primer punto de venta o almacén central</p>
            </div>
        <?php else: ?>
            <?php foreach ($branches as $branch): ?>
                <div class="bg-white border border-gray-100 rounded-[2.5rem] shadow-sm hover:shadow-2xl hover:shadow-rose-900/10 transition-all duration-500 group overflow-hidden flex flex-col relative scale-[0.99] hover:scale-100">
                    <div class="p-8 space-y-6 flex-1">
                        <!-- Top Header -->
                        <div class="flex justify-between items-start">
                            <div class="flex items-center gap-5">
                                <div :class="{
                                    'bg-blue-50 text-blue-600': '<?php echo $branch['type']; ?>' === 'Tienda',
                                    'bg-amber-50 text-amber-600': '<?php echo $branch['type']; ?>' === 'Almacén',
                                    'bg-purple-50 text-purple-600': '<?php echo $branch['type']; ?>' === 'Oficina'
                                }" class="h-14 w-14 rounded-2xl flex items-center justify-center transition-all duration-500 shadow-md transform group-hover:rotate-6 border border-white">
                                    <?php if ($branch['type'] === 'Tienda'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 9 12 2l9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                            <polyline points="9 22 9 12 15 12 15 22" />
                                        </svg>
                                    <?php elseif ($branch['type'] === 'Almacén'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                            <path d="M12 22V12" />
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="16" height="16" x="4" y="4" rx="2" />
                                            <path d="M9 22V12h6v10" />
                                            <path d="M12 4v.01" />
                                        </svg>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h3 class="text-[15px] font-bold text-gray-900 leading-tight group-hover:text-[#801c3d] transition-colors"><?php echo $branch['name']; ?></h3>
                                    <div class="flex items-center gap-2 text-gray-400 mt-1">
                                        <svg class="text-rose-500/50" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        <span class="text-[11px] font-bold tracking-tight uppercase"><?php echo $branch['city'] ?? 'Lima'; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Body Content -->
                        <div class="space-y-5">
                            <p class="text-[11px] font-semibold text-gray-400 leading-relaxed min-h-[40px] px-1"><?php echo ($branch['address'] ?? null) ?: 'Dirección por definir'; ?></p>

                            <div class="flex flex-wrap gap-2.5">
                                <?php if (!empty($branch['vende_online'])): ?>
                                    <div class="flex items-center gap-2 bg-blue-50/50 text-blue-600 px-4 py-2 rounded-2xl border border-blue-100/50 shadow-sm transition-all hover:bg-blue-100/50 cursor-default">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                        </svg>
                                        <span class="text-[11px] font-black uppercase tracking-widest">E-commerce</span>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($branch['tiene_pos'])): ?>
                                    <div class="flex items-center gap-2 bg-emerald-50/50 text-emerald-600 px-4 py-2 rounded-2xl border border-emerald-100/50 shadow-sm transition-all hover:bg-emerald-100/50 cursor-default">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                                            <polyline points="16 7 22 7 22 13" />
                                        </svg>
                                        <span class="text-[11px] font-black uppercase tracking-widest">Punto de Venta</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Divider Stats -->
                        <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                            <div class="flex items-center gap-5">
                                <div class="flex flex-col">
                                    <span class="text-xs font-black text-gray-900 tracking-tighter">1</span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Stocks</span>
                                </div>
                                <div class="h-6 w-[1px] bg-gray-100"></div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-black text-gray-900 tracking-tighter">0</span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Zonas</span>
                                </div>
                                <div class="h-6 w-[1px] bg-gray-100"></div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-black text-gray-900 tracking-tighter">0</span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Horarios</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 text-white shadow-xl shadow-slate-900/10 border border-slate-800">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="text-[10px] font-black tracking-widest uppercase"><?php echo $branch['type'] ?? 'Tienda'; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer / Actions -->
                    <div class="px-8 py-5 border-t border-gray-50 bg-gray-50/30 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <label class="relative inline-flex items-center cursor-pointer group">
                                <input type="checkbox" class="sr-only peer"
                                    <?php echo ($branch['status'] ?? 'Activo') === 'Activo' ? 'checked' : ''; ?>
                                    @change="updateStatus(<?php echo $branch['id']; ?>, $event.target.checked)">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:start-[4px] after:bg-white after:border-gray-100 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#801c3d] shadow-inner"></div>
                            </label>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-widest" :class="{'text-[#801c3d]': true }">Estado</span>
                        </div>
                        <div class="flex gap-2">
                            <button @click="editBranch(<?php echo htmlspecialchars(json_encode($branch)); ?>)"
                                class="p-2.5 text-gray-300 hover:text-slate-900 hover:bg-white hover:shadow-md rounded-xl transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 9.5-9.5z" />
                                </svg>
                            </button>
                            <button @click="deleteBranch(<?php echo $branch['id']; ?>, '<?php echo addslashes($branch['name']); ?>')"
                                class="p-2.5 text-rose-100 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>