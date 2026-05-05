<?php
// User edit view - edit.php
$id = $user['id'];
$name = $user['name'] ?? '';
$lastName = $user['last_name'] ?? '';
$email = $user['email'] ?? '';
$phone = $user['phone'] ?? '';
$currentRole = $user['role'] ?? 'Vendedor';
$currentBranch = $user['branch'] ?? 'Principal';
$currentStatus = $user['status'] ?? 'Activo';

$modules = [
    ['id' => 'dashboard', 'title' => 'Dashboard', 'desc' => 'Panel principal con estadísticas'],
    ['id' => 'productos', 'title' => 'Productos', 'desc' => 'Catálogo, categorías y marcas'],
    ['id' => 'pedidos', 'title' => 'Pedidos', 'desc' => 'Gestión de pedidos online'],
    ['id' => 'inventario', 'title' => 'Inventario', 'desc' => 'Stock, movimientos, traspasos, ajustes'],
    ['id' => 'clientes', 'title' => 'Clientes', 'desc' => 'Gestión de clientes e-commerce'],
    ['id' => 'pos', 'title' => 'Ventas POS', 'desc' => 'Punto de venta presencial'],
    ['id' => 'facturacion', 'title' => 'Facturación', 'desc' => 'Comprobantes electrónicos'],
    ['id' => 'reportes', 'title' => 'Reportes', 'desc' => 'Informes y análisis'],
    ['id' => 'configuracion', 'title' => 'Configuración', 'desc' => 'Ajustes del sistema'],
    ['id' => 'usuarios', 'title' => 'Usuarios', 'desc' => 'Gestión de usuarios y permisos'],
    ['id' => 'auditoria', 'title' => 'Auditoría', 'desc' => 'Historial de cambios y acciones']
];

$rolePermissions = [
    'Super Admin' => ['ver' => true, 'crear' => true, 'editar' => true, 'eliminar' => true],
    'Gerente' => ['ver' => true, 'crear' => true, 'editar' => true, 'eliminar' => false],
    'Vendedor' => ['ver' => true, 'crear' => true, 'editar' => false, 'eliminar' => false],
];
?>

<div class="p-8 space-y-6 bg-white min-h-screen" x-data="userEdit(<?php echo htmlspecialchars(json_encode($user)); ?>, <?php echo htmlspecialchars(json_encode($permissions)); ?>, <?php echo htmlspecialchars(json_encode($cajas)); ?>)">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Editar Usuario</h1>
                <p class="text-sm text-gray-500 font-medium tracking-tight">Modifica el perfil y los accesos de <?php echo trim($name . ' ' . $lastName); ?></p>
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

    <form id="editUserForm" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <!-- Left Column: Personal Info -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-lg p-8 space-y-6 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-10 w-10 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center border border-rose-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <h3 class="text-lg text-2xl font-bold tracking-tight">Información Personal</h3>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-1 ml-1">Nombre</label>
                        <input type="text" name="nombre" value="<?php echo strtoupper($name); ?>"
                            @input="$el.value = $el.value.toUpperCase()"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-4 py-3.5 text-sm  text-gray-700 focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all">
                    </div>
                    <div>
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-1 ml-1">Apellido</label>
                        <input type="text" name="apellido" value="<?php echo strtoupper($lastName); ?>"
                            @input="$el.value = $el.value.toUpperCase()"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-4 py-3.5 text-sm  text-gray-700 focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all">
                    </div>
                    <div>
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-1 ml-1">Email</label>
                        <input type="email" name="email" value="<?php echo strtoupper($email); ?>"
                            @input="$el.value = $el.value.toUpperCase()"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-4 py-3.5 text-sm  text-gray-700 focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all">
                    </div>
                    <div>
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-1 ml-1">Teléfono</label>
                        <input type="tel" name="telefono" value="<?php echo $phone; ?>"
                            inputmode="numeric"
                            @input="$el.value = $el.value.replace(/[^0-9]/g, '').slice(0, 9)"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-4 py-3.5 text-sm  text-gray-700 focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all">
                    </div>
                    <div>
                        <label class="text-sm font-bold text-gray-900 ml-1 flex items-center gap-1 mb-1 ml-1">Nueva Contraseña</label>
                        <input type="password" name="password" placeholder="DEJAR EN BLANCO PARA MANTENER ACTUAL" class="w-full bg-white border border-gray-200 rounded-2xl px-4 py-3.5 text-sm  text-gray-700 placeholder:text-gray-300 focus:ring-4 focus:ring-[#801c3d]/5 focus:border-[#801c3d]/20 transition-all">
                    </div>
                </div>
            </div>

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
                            <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">Modifica el rol y las terminales asignadas</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        <!-- Custom Role Selector -->
                        <div class="space-y-2 relative" @click.away="roleOpen = false">
                            <label class="ml-1 text-[12px] font-bold text-gray-700 uppercase flex items-center gap-1">
                                Rol de Usuario <span class="text-rose-500">*</span>
                            </label>
                            <button @click="roleOpen = !roleOpen" type="button"
                                class="w-full h-12 border border-gray-100 bg-white rounded-2xl px-5 flex items-center justify-between hover:border-[#801c3d]/20 transition-all outline-none shadow-sm overflow-hidden">
                                <div class="flex items-center gap-2.5 overflow-hidden">
                                    <span :class="rolesList.find(r => r.id === role)?.bg + ' ' + rolesList.find(r => r.id === role)?.text"
                                        class="px-3 py-1 rounded-full text-[10px] font-bold flex-shrink-0" x-text="role"></span>
                                    <span class="text-xs font-semibold text-gray-400 truncate" x-text="rolesList.find(r => r.id === role)?.desc"></span>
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
                                <template x-for="r in rolesList" :key="r.id">
                                    <button @click="selectRole(r.id)" type="button"
                                        class="w-full p-3 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group">
                                        <div class="flex items-center gap-3">
                                            <span :class="r.id === role ? r.bg + ' ' + r.text : 'bg-gray-50 text-gray-400 group-hover:' + r.bg + ' group-hover:' + r.text"
                                                class="px-3 py-1 rounded-full text-[10px] font-bold transition-colors" x-text="r.id"></span>
                                            <span class="text-xs font-semibold text-gray-400 group-hover:text-gray-600 transition-colors" x-text="r.desc"></span>
                                        </div>
                                        <svg x-show="role === r.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>
                                </template>
                            </div>
                            <input type="hidden" name="role" :value="role">
                        </div>

                        <!-- Custom Branch Selector -->
                        <div class="space-y-2 relative" @click.away="branchOpen = false">
                            <label class="ml-1 text-[12px] font-bold text-gray-700 uppercase flex items-center gap-1">Sucursal de Trabajo <span class="text-rose-500">*</span></label>
                            <button @click="branchOpen = !branchOpen" type="button"
                                class="w-full h-12 border border-gray-100 bg-white rounded-2xl px-5 flex items-center justify-between hover:border-[#801c3d]/20 transition-all outline-none shadow-sm overflow-hidden">
                                <div class="flex items-center gap-2.5 overflow-hidden">
                                    <template x-if="branchesList.find(b => b.id == branch)?.icon">
                                        <svg class="text-gray-400 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                    </template>
                                    <template x-if="!branchesList.find(b => b.id == branch)?.icon">
                                        <svg class="text-gray-400 opacity-50 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="2" y1="12" x2="22" y2="12" />
                                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                        </svg>
                                    </template>
                                    <span class="text-sm font-semibold text-gray-700 truncate" x-text="branchesList.find(b => b.id == branch)?.name || 'Cargando...'"></span>
                                    <template x-if="branchesList.find(b => b.id == branch)?.badge">
                                        <span class="px-2 py-0.5 bg-gray-50 text-gray-400 border border-gray-100 rounded-lg text-[8px] font-bold tracking-widest uppercase flex-shrink-0" x-text="branchesList.find(b => b.id == branch).badge"></span>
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
                                <template x-for="b in branchesList" :key="b.id">
                                    <button @click="selectBranch(b.id)" type="button"
                                        class="w-full p-3 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group">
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
                                        <svg x-show="branch == b.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 flex-shrink-0">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>
                                </template>
                            </div>
                            <input type="hidden" name="sucursal" :value="branch">
                        </div>

                        <!-- Custom Caja Selector -->
                        <div class="space-y-2 relative" @click.away="cajaOpen = false">
                            <label class="text-[12px] font-bold text-gray-700 uppercase ml-1 flex items-center gap-1">Terminal de Caja</label>
                            <button @click="cajaOpen = !cajaOpen" type="button"
                                class="w-full h-12 border border-gray-100 bg-white rounded-2xl px-5 flex items-center justify-between hover:border-[#801c3d]/20 transition-all outline-none shadow-sm overflow-hidden">
                                <div class="flex items-center gap-2.5 overflow-hidden">
                                    <svg class="text-gray-400 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="20" height="12" x="2" y="6" rx="2" />
                                        <circle cx="12" cy="12" r="2" />
                                        <path d="M6 12h.01M18 12h.01" />
                                    </svg>
                                    <span class="text-sm font-semibold text-gray-700 truncate" x-text="cajasList.find(c => c.id == assignedCaja)?.nombre || 'Sin asignar'"></span>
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
                                <button @click="assignedCaja = null; cajaOpen = false" type="button"
                                    class="w-full p-3 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group">
                                    <span class="text-xs font-semibold text-gray-400 group-hover:text-gray-800 transition-colors">Sin asignar</span>
                                    <svg x-show="!assignedCaja" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 flex-shrink-0">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                </button>
                                <template x-for="c in cajasList" :key="c.id">
                                    <button @click="assignedCaja = c.id; cajaOpen = false" type="button"
                                        class="w-full p-3 rounded-xl flex items-center justify-between hover:bg-gray-50 transition-all group">
                                        <span class="text-xs font-semibold text-gray-500 group-hover:text-gray-800 transition-colors truncate" x-text="c.nombre"></span>
                                        <svg x-show="assignedCaja == c.id" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 flex-shrink-0">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </button>
                                </template>
                            </div>
                            <input type="hidden" name="caja_id" :value="assignedCaja">
                        </div>
                    </div>

                    <!-- Status Toggle Section -->
                    <!-- Robust Enhanced Status Section -->
                    <div class="pt-2  border-gray-100">
                        <div @click="status = status === 'Activo' ? 'Inactivo' : 'Activo'; isActive = !isActive"
                            class="group relative bg-white rounded-[2rem] border-2 p-5 flex items-center gap-4 cursor-pointer transition-all duration-500 select-none overflow-hidden"
                            :class="status === 'Activo' ? 'border-[#801c3d]/10 bg-white ring-4 ring-[#801c3d]/5 shadow-sm' : 'border-gray-50 bg-gray-50/10'">

                            <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-500"
                                :class="status === 'Activo' ? 'bg-[#801c3d]/5 text-[#801c3d] border border-[#801c3d]/10' : 'bg-gray-100 text-gray-400 border border-gray-200'">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-500" :class="status === 'Activo' ? 'scale-110' : 'scale-100'">
                                    <path x-show="status === 'Activo'" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    <circle x-show="status !== 'Activo'" cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <p class="text-sm font-bold tracking-tight text-gray-900 transition-colors duration-500" :class="status === 'Activo' ? 'text-gray-900' : 'text-gray-500'">Estado Operativo</p>
                                    <span x-show="status === 'Activo'" class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                    </span>
                                </div>
                                <p class="text-[10px] sm:text-xs font-medium text-gray-400 truncate" x-text="status === 'Activo' ? 'Sistema supervisado' : 'Acceso restringido'"></p>
                            </div>

                            <div class="flex-shrink-0 flex items-center">
                                <div class="relative inline-flex h-7 w-12 items-center rounded-full transition-all duration-500 cursor-pointer shadow-inner"
                                    :class="status === 'Activo' ? 'bg-[#801c3d]' : 'bg-gray-200'">
                                    <span class="inline-block h-5 w-5 transform rounded-full bg-white transition-all duration-500 shadow-xl"
                                        :class="status === 'Activo' ? 'translate-x-6' : 'translate-x-1'"></span>
                                </div>
                                <input type="hidden" name="status" :value="status">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Permissions matrix -->
        <div class="lg:col-span-8 flex flex-col">
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-lg p-8 flex flex-col h-full bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-sm border border-emerald-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Permisos por Módulo</h3>
                            <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-widest">Personaliza accesos específicos</p>
                        </div>
                    </div>
                    <button type="button" @click="updatePermissionsByRole" class="text-[10px] font-semibold text-[#801c3d] uppercase tracking-widest hover:underline" style="text-decoration: none;">
                        Restaurar permisos del rol
                    </button>
                </div>

                <div class="grid grid-cols-12 px-6 py-4 bg-slate-900 rounded-2xl mb-4 border border-slate-800 shadow-xl overflow-hidden">
                    <div class="col-span-6 text-[11px] font-black text-white uppercase">Módulo</div>
                    <div class="col-span-6 grid grid-cols-4">
                        <div class="text-center text-[11px] font-black text-white  uppercase">Ver</div>
                        <div class="text-center text-[11px] font-black text-white  uppercase">Crear</div>
                        <div class="text-center text-[11px] font-black text-white  uppercase">Editar</div>
                        <div class="text-center text-[11px] font-black text-white  uppercase">Eliminar</div>
                    </div>
                </div>

                <div class="space-y-2">
                    <?php foreach ($modules as $m): ?>
                        <div class="grid grid-cols-12 px-6 py-4 bg-white rounded-2xl border border-gray-100 hover:border-[#801c3d]/30 hover:shadow-md transition-all group">
                            <div class="col-span-6">
                                <h4 class="text-sm font-semibold text-gray-900"><?php echo $m['title']; ?></h4>
                                <p class="text-[10px] text-gray-400 font-semibold"><?php echo $m['desc']; ?></p>
                            </div>
                            <div class="col-span-6 grid grid-cols-4 items-center">
                                <div class="flex justify-center">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="permissions[<?php echo $m['id']; ?>][ver]" x-model="p['<?php echo $m['id']; ?>'].ver">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="flex justify-center">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="permissions[<?php echo $m['id']; ?>][crear]" x-model="p['<?php echo $m['id']; ?>'].crear">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="flex justify-center">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="permissions[<?php echo $m['id']; ?>][editar]" x-model="p['<?php echo $m['id']; ?>'].editar">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="flex justify-center">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="permissions[<?php echo $m['id']; ?>][eliminar]" x-model="p['<?php echo $m['id']; ?>'].eliminar">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-span-full flex justify-end gap-3 pt-8 mt-4">
            <a href="/Facturacion_Electronica/usuarios" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
                Cancelar
            </a>
            <button @click="saveChanges()" :disabled="loading"
                class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-6 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <template x-if="!loading">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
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
                <span x-text="loading ? 'GUARDANDO...' : 'GUARDAR CAMBIOS'"></span>
            </button>
        </div>
    </form>
</div>

<style>
    .custom-checkbox {
        display: block;
        position: relative;
        width: 20px;
        height: 20px;
        cursor: pointer;
        user-select: none;
    }

    .custom-checkbox input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 20px;
        width: 20px;
        background-color: #f3f4f6;
        border-radius: 6px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .custom-checkbox:hover input~.checkmark {
        background-color: #e5e7eb;
    }

    .custom-checkbox input:checked~.checkmark {
        background-color: #801c3d;
    }

    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    .custom-checkbox input:checked~.checkmark:after {
        display: block;
    }

    .custom-checkbox .checkmark:after {
        left: 7px;
        top: 3px;
        width: 6px;
        height: 10px;
        border: solid white;
        border-width: 0 2.5px 2.5px 0;
        transform: rotate(45deg);
    }
</style>
