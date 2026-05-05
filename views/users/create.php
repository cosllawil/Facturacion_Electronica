<div x-data="userCreate(<?php echo htmlspecialchars(json_encode($cajas)); ?>)" x-cloak class="p-8 space-y-8 bg-white min-h-screen">
    <!-- Breadcrumbs -->

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Nuevo Usuario</h1>
                <p class="text-sm text-gray-500 font-medium tracking-tight">Crea un nuevo usuario y asigna sus permisos de acceso</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <a href="/Facturacion_Electronica/usuarios"
                class="bg-[#A30D2D] text-white hover:bg-[#A30D2D]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
                REGRESAR
            </a>
        </div>
    </div>

    <div class="space-y-6 max-w-12xl">
        <!-- Section 1: User Data -->
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-lg p-8 space-y-8 flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-8 space-y-8">
                <div class="flex items-center gap-5">
                    <div class="h-12 w-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-md border border-blue-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Datos del Usuario</h3>
                        <p class="text-sm text-gray-500 font-medium">Información personal y credenciales</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Nombre <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="formData.nombre"
                            @input="formData.nombre = $event.target.value.toUpperCase()"
                            @blur="capitalize('nombre')" placeholder="JUAN" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>
                    <div class="space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Apellido <span class="text-rose-500">*</span></label>
                        <input type="text" x-model="formData.apellido"
                            @input="formData.apellido = $event.target.value.toUpperCase()"
                            @blur="capitalize('apellido')" placeholder="PÉREZ" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>
                    <div class="space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Email <span class="text-rose-500">*</span></label>
                        <input type="email" x-model="formData.email"
                            @input="formData.email = $event.target.value.toUpperCase()"
                            placeholder="USUARIO@EMPRESA.COM" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>
                    <div class="space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Teléfono</label>
                        <input type="tel" x-model="formData.telefono"
                            inputmode="numeric"
                            @input="formatPhone()" placeholder="987654321" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                    </div>
                    <div class="md:col-span-2 space-y-2.5">
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1">Contraseña <span class="text-rose-500">*</span></label>
                        <div class="relative group">
                            <input :type="showPassword ? 'text' : 'password'" x-model="formData.password" placeholder="Mínimo 6 caracteres" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm   focus:outline-none focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all placeholder:text-gray-300">
                            <button @click="showPassword = !showPassword" type="button" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-900 p-2 transition-colors">
                                <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9.88 9.88 3.59 3.59" />
                                    <path d="m21 21-6.3-6.3" />
                                    <path d="M12 7c2.61 0 4.83 1.59 5.82 4" />
                                    <path d="M8 8c.36-.62.89-1.15 1.52-1.51" />
                                    <path d="M14.6 14.6c-.6.36-1.29.57-2.02.57-2.21 0-4-1.79-4-4 0-.73.21-1.42.57-2.02" />
                                    <path d="M21.22 8.53c.52.96.78 2.05.78 3.47 0 0-3 7-10 7a6.88 6.88 0 0 1-3.59-.93" />
                                    <path d="M2.5 12c0-3.4 1.5-6.6 4.6-8.5" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Role and Branch -->
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-lg p-8 flex flex-col shadow-xl shadow-slate-200/50 relative z-20">
            <div class="space-y-8">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 shadow-sm border border-purple-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold tracking-tight">Acceso y Operación</h3>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">Define el rol, sucursal y terminal del usuario</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <!-- Custom Role Selector -->
                    <div class="space-y-2 relative" @click.away="roleOpen = false">
                        <label class="text-[11px] font-bold text-gray-400 uppercase tracking-wider ml-1 flex items-center gap-1">
                            Rol del Usuario <span class="text-rose-500">*</span>
                        </label>
                        <button @click="roleOpen = !roleOpen" type="button"
                            class="w-full h-12 border border-gray-100 bg-white rounded-2xl px-5 flex items-center justify-between hover:border-[#801c3d]/20 transition-all outline-none shadow-sm">
                            <div class="flex items-center gap-2.5 overflow-hidden">
                                <span :class="roles.find(r => r.id === formData.role)?.color + ' ' + roles.find(r => r.id === formData.role)?.text"
                                    class="px-3 py-1 rounded-full text-[10px] font-bold flex-shrink-0" x-text="formData.role"></span>
                                <span class="text-xs font-semibold text-gray-400 truncate" x-text="roles.find(r => r.id === formData.role)?.desc"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300 transition-transform duration-300 flex-shrink-0" :class="roleOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="roleOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-[1.5rem] shadow-2xl p-2 space-y-1">
                            <template x-for="r in roles" :key="r.id">
                                <button @click="selectRole(r); roleOpen = false" type="button"
                                    class="w-full p-3 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group">
                                    <div class="flex items-center gap-3">
                                        <span :class="r.id === formData.role ? r.color + ' ' + r.text : 'bg-gray-50 text-gray-400 group-hover:' + r.color + ' group-hover:' + r.text"
                                            class="px-3 py-1 rounded-full text-[10px] font-bold transition-colors" x-text="r.id"></span>
                                        <span class="text-xs font-semibold text-gray-400 group-hover:text-gray-600 transition-colors" x-text="r.desc"></span>
                                    </div>
                                    <svg x-show="formData.role === r.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Custom Branch Selector -->
                    <div class="space-y-2 relative" @click.away="branchOpen = false">
                        <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider ml-1 flex items-center gap-1">
                            Sucursal de Trabajo <span class="text-rose-500">*</span>
                        </label>
                        <button @click="branchOpen = !branchOpen" type="button"
                            class="w-full h-12 border border-gray-100 bg-white rounded-2xl px-5 flex items-center justify-between hover:border-[#801c3d]/20 transition-all outline-none shadow-sm overflow-hidden">
                            <div class="flex items-center gap-2.5 overflow-hidden">
                                <template x-if="branches.find(b => b.id === formData.sucursal)?.icon">
                                    <svg class="text-gray-400 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                </template>
                                <template x-if="!branches.find(b => b.id === formData.sucursal)?.icon">
                                    <svg class="text-gray-400 opacity-50 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="2" y1="12" x2="22" y2="12" />
                                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                    </svg>
                                </template>
                                <span class="text-sm font-semibold text-gray-700 truncate" x-text="branches.find(b => b.id === formData.sucursal)?.name"></span>
                                <template x-if="branches.find(b => b.id === formData.sucursal)?.badge">
                                    <span class="px-2 py-0.5 bg-gray-50 text-gray-400 border border-gray-100 rounded-lg text-[8px] font-bold tracking-widest uppercase flex-shrink-0" x-text="branches.find(b => b.id === formData.sucursal).badge"></span>
                                </template>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300 transition-transform duration-300 flex-shrink-0" :class="branchOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="branchOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-[1.5rem] shadow-2xl p-2 space-y-1 max-h-60 overflow-y-auto">
                            <template x-for="b in branches" :key="b.id">
                                <button @click="selectBranch(b)" type="button"
                                    class="w-full p-3 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group text-left">
                                    <div class="flex items-center gap-3 overflow-hidden">
                                        <template x-if="b.icon">
                                            <svg class="text-gray-400 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>
                                        </template>
                                        <span class="text-xs font-semibold text-gray-500 group-hover:text-gray-800 transition-colors truncate" x-text="b.name"></span>
                                        <template x-if="b.badge">
                                            <span class="px-2 py-0.5 bg-gray-50 text-gray-400 border border-gray-100 rounded-lg text-[8px] font-bold tracking-widest uppercase flex-shrink-0" x-text="b.badge"></span>
                                        </template>
                                    </div>
                                    <svg x-show="formData.sucursal === b.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 flex-shrink-0">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Custom Caja Selector -->
                    <div class="space-y-2 relative" @click.away="cajaOpen = false">
                        <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider ml-1">Terminal de Caja</label>
                        <button @click="cajaOpen = !cajaOpen" type="button"
                            class="w-full h-12 border border-gray-100 bg-white rounded-2xl px-5 flex items-center justify-between hover:border-[#801c3d]/20 transition-all outline-none shadow-sm overflow-hidden">
                            <div class="flex items-center gap-2.5 overflow-hidden">
                                <svg class="text-gray-400 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="12" x="2" y="6" rx="2" />
                                    <circle cx="12" cy="12" r="2" />
                                    <path d="M6 12h.01M18 12h.01" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-700 truncate" x-text="cajas.find(c => c.id == formData.caja_id)?.nombre || 'Sin asignar'"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300 transition-transform duration-300 flex-shrink-0" :class="cajaOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="cajaOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-[1.5rem] shadow-2xl p-2 space-y-1 max-h-60 overflow-y-auto">
                            <button @click="formData.caja_id = null; cajaOpen = false" type="button"
                                class="w-full p-4 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group">
                                <span class="text-xs font-semibold text-gray-400 group-hover:text-gray-800 transition-colors">Sin asignar</span>
                                <svg x-show="!formData.caja_id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 flex-shrink-0">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </button>
                            <template x-for="c in cajas" :key="c.id">
                                <button @click="formData.caja_id = c.id; cajaOpen = false" type="button"
                                    class="w-full p-4 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group">
                                    <span class="text-xs font-semibold text-gray-500 group-hover:text-gray-800 transition-colors truncate" x-text="c.nombre"></span>
                                    <svg x-show="formData.caja_id == c.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 flex-shrink-0">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Robust Enhanced Status Section -->
                <div class="pt-6 border-t border-gray-100">
                    <div @click="formData.status = formData.status === 'Activo' ? 'Inactivo' : 'Activo'"
                        class="group relative bg-white rounded-[2rem] border-2 p-5 flex items-center gap-4 cursor-pointer transition-all duration-500 select-none overflow-hidden"
                        :class="formData.status === 'Activo' ? 'border-[#801c3d]/10 bg-white ring-4 ring-[#801c3d]/5 shadow-sm' : 'border-gray-50 bg-gray-50/10'">
                        
                        <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-500"
                            :class="formData.status === 'Activo' ? 'bg-[#801c3d]/5 text-[#801c3d] border border-[#801c3d]/10' : 'bg-gray-100 text-gray-400 border border-gray-200'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-500" :class="formData.status === 'Activo' ? 'scale-110' : 'scale-100'">
                                <path x-show="formData.status === 'Activo'" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <circle x-show="formData.status !== 'Activo'" cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <p class="text-sm font-bold tracking-tight text-gray-900 transition-colors duration-500" :class="formData.status === 'Activo' ? 'text-gray-900' : 'text-gray-500'">Estado Operativo</p>
                                <span x-show="formData.status === 'Activo'" class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </span>
                            </div>
                            <p class="text-[10px] sm:text-xs font-medium text-gray-400 truncate" x-text="formData.status === 'Activo' ? 'Sistema bajo supervisión activa' : 'Acceso restringido temporalmente'"></p>
                        </div>

                        <div class="flex-shrink-0 flex items-center">
                            <div class="relative inline-flex h-7 w-12 items-center rounded-full transition-all duration-500 cursor-pointer shadow-inner"
                                :class="formData.status === 'Activo' ? 'bg-[#801c3d]' : 'bg-gray-200'">
                                <span class="inline-block h-5 w-5 transform rounded-full bg-white transition-all duration-500 shadow-xl"
                                    :class="formData.status === 'Activo' ? 'translate-x-6' : 'translate-x-1'"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Module Permissions -->
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-lg p-8 space-y-8 flex flex-col shadow-xl shadow-slate-200/50">
            <div class="p-8 space-y-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-5">
                        <div class="h-12 w-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600 shadow-md border border-rose-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg text-2xl font-bold tracking-tight">Permisos por Módulo</h3>
                            <p class="text-sm text-gray-500 font-medium">Define qué puede hacer el usuario en cada sección</p>
                        </div>
                    </div>
                    <button @click="applyRolePermissions(formData.role)" type="button" class="text-[10px] font-semibold text-gray-400 hover:text-[#801c3d] uppercase tracking-widest border border-gray-200 rounded-xl px-4 py-2 hover:bg-gray-50 transition-all">
                        Restaurar permisos del rol
                    </button>
                </div>

                <!-- Permissions Table -->
                <div class="space-y-4">
                    <!-- Header -->
                    <div class="grid grid-cols-12 px-6 py-4 bg-slate-900 rounded-2xl mb-4 border border-slate-800 shadow-xl overflow-hidden">
                        <div class="col-span-6 text-[11px] font-black text-white uppercase">Módulo</div>
                        <div class="col-span-6 grid grid-cols-4">
                            <div class="text-center text-[11px] font-black text-white  uppercase">Ver</div>
                            <div class="text-center text-[11px] font-black text-white  uppercase">Crear</div>
                            <div class="text-center text-[11px] font-black text-white  uppercase">Editar</div>
                            <div class="text-center text-[11px] font-black text-white  uppercase">Eliminar</div>
                        </div>
                    </div>

                    <!-- Module Rows -->
                    <div class="space-y-2">
                        <template x-for="module in formData.modules" :key="module.id">
                            <div :class="isAnyChecked(module) ? 'bg-white border-[#801c3d]/30 shadow-md' : 'bg-white border-slate-100'"
                                class="grid grid-cols-12 gap-4 px-6 py-4 rounded-2xl border items-center transition-all duration-300 group hover:border-[#801c3d]/30">

                                <div class="col-span-6 flex items-center gap-4">
                                    <div class="relative flex items-center">
                                        <button type="button"
                                            @click="toggleModule(module)"
                                            :class="module.master ? 'bg-[#801c3d] border-[#801c3d]' : 'bg-white border-gray-300'"
                                            class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition-all duration-200 shadow-md overflow-hidden group">
                                            <svg x-show="module.master" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="animate-in zoom-in duration-200">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="flex flex-col">
                                        <p class="text-sm font-semibold text-gray-900 leading-tight" x-text="module.name"></p>
                                        <p class="text-[11px] font-medium text-gray-500" x-text="module.desc"></p>
                                    </div>
                                </div>

                                <div class="col-span-1.5 flex justify-center">
                                    <button type="button"
                                        @click="module.permissions.ver = !module.permissions.ver; updateMaster(module)"
                                        :class="module.permissions.ver ? 'bg-[#801c3d] border-[#801c3d]' : 'bg-white border-gray-300'"
                                        class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition-all duration-200 shadow-md overflow-hidden group">
                                        <svg x-show="module.permissions.ver" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="animate-in zoom-in duration-200">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </button>
                                </div>
                                <div class="col-span-1.5 flex justify-center">
                                    <button type="button"
                                        @click="module.permissions.crear = !module.permissions.crear; updateMaster(module)"
                                        :class="module.permissions.crear ? 'bg-[#801c3d] border-[#801c3d]' : 'bg-white border-gray-300'"
                                        class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition-all duration-200 shadow-md overflow-hidden group">
                                        <svg x-show="module.permissions.crear" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="animate-in zoom-in duration-200">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </button>
                                </div>
                                <div class="col-span-1.5 flex justify-center">
                                    <button type="button"
                                        @click="module.permissions.editar = !module.permissions.editar; updateMaster(module)"
                                        :class="module.permissions.editar ? 'bg-[#801c3d] border-[#801c3d]' : 'bg-white border-gray-300'"
                                        class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition-all duration-200 shadow-md overflow-hidden group">
                                        <svg x-show="module.permissions.editar" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="animate-in zoom-in duration-200">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </button>
                                </div>
                                <div class="col-span-1.5 flex justify-center">
                                    <button type="button"
                                        @click="module.permissions.eliminar = !module.permissions.eliminar; updateMaster(module)"
                                        :class="module.permissions.eliminar ? 'bg-[#801c3d] border-[#801c3d]' : 'bg-white border-gray-300'"
                                        class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition-all duration-200 shadow-md overflow-hidden group">
                                        <svg x-show="module.permissions.eliminar" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="animate-in zoom-in duration-200">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-5 pt-4">
            <a href="/Facturacion_Electronica/usuarios" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
                Cancelar
            </a>
            <button @click="submitForm()" :disabled="loading" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <template x-if="!loading">
                    <svg class="group-hover:scale-110 transition-transform" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                </template>
                <template x-if="loading">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </template>
                <span x-text="loading ? 'Guardando...' : 'Crear Usuario'"></span>
            </button>
        </div>
    </div>
</div>
