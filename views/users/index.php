<div x-data="userIndex(<?php echo htmlspecialchars(json_encode($users)); ?>)" class="p-8 space-y-6 bg-white min-h-screen">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Usuarios</h1>
            <p class="text-sm text-gray-500 font-medium">Gestiona los usuarios y sus permisos de acceso</p>
        </div>
        <a href="/Facturacion_Electronica/usuarios/nuevo" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Nuevo Usuario
        </a>
    </div>

    <!-- Summary Cards Grid -->

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Auditoría -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total Usuarios</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?php echo $stats['total']; ?></span>
                    <p class="block text-[10px] font-bold text-gray-700">REGISTRADOS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Inicios de Sesión -->
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Super Administrador</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?php echo (int)$stats['super_admins']; ?></span>
                    <p class="block text-[10px] font-bold text-gray-700">ACCESO TOTAL</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Crítico -->
        <div class="bg-white p-4 rounded-2xl border border-violet-100 shadow-sm border-b-4 border-violet-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Gerente</span>
                <div class="h-8 w-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="7" rx="2" ry="2" />
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?php echo (int)$stats['gerentes']; ?></span>
                    <p class="block text-[10px] font-bold text-gray-700">NIVEL MEDIO</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>

        <!-- Hoy -->
        <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Vendedores</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
            </div>
            <div class="rep-card__body">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?php echo (int)$stats['vendedores']; ?></span>
                    <p class="block text-[10px] font-bold text-gray-700">ATENCIÓN POS</p>
                </div>
            </div>
            <div class="rep-card__bar"></div>
        </div>
    </div>




    <!-- Loading State -->
    <div x-show="loading" class="py-24 flex flex-col items-center justify-center">
        <div class="w-12 h-12 border-4 border-[#A30D2D]/10 border-t-[#A30D2D] rounded-full animate-spin mb-4"></div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cargando usuarios...</p>
    </div>

    <!-- Table Section -->
    <div x-show="!loading" class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col shadow-xl shadow-slate-200/50">
        <!-- Filters Area -->
        <div class="p-6">
            <h2 class="text-xl font-bold text-slate-800 leading-none mb-2">Lista de Usuarios</h2>
            <p class="text-[13px] text-slate-500   mt-2 mb-6" x-text="`${users.length} usuarios registrados`"></p>

            <div class="flex flex-col md:flex-row gap-4 items-center mb-4">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" x-model="searchTerm" placeholder="Buscar por nombre o email..." class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-[#A30D2D]/20 transition-all font-medium shadow-sm hover:border-gray-300">
                </div> <!-- Filters Group -->
                <div class="flex items-center gap-3">
                    <!-- Role Filter -->
                    <div class="relative" @click.away="roleOpen = false">
                        <button @click="roleOpen = !roleOpen" type="button"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[140px]">
                            <div class="flex items-center gap-2.5">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="roleFilter === 'Todos los Roles' ? 'Rol' : roleFilter"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-300 transition-transform" :class="roleOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="roleOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute left-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5">
                            <button @click="roleFilter = 'Todos los Roles'; roleOpen = false" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-all" :class="roleFilter === 'Todos los Roles' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                Todos los roles
                            </button>
                            <div class="h-px bg-gray-50 my-1"></div>
                            <template x-for="role in roles" :key="role.id">
                                <button @click="roleFilter = role.id; roleOpen = false"
                                    class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-3 transition-all" :class="roleFilter === role.id ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                    <span :class="role.color" class="h-2 w-2 rounded-full"></span>
                                    <span x-text="role.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="relative" @click.away="statusOpen = false">
                        <button @click="statusOpen = !statusOpen" type="button"
                            class="h-11 border border-gray-100 bg-white shadow-sm rounded-xl px-4 flex items-center gap-3 hover:border-[#801c3d]/20 transition-all outline-none min-w-[140px]">
                            <div class="flex items-center gap-2.5">
                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M10.2 3.2C12 2.1 14.1 2 16 3" />
                                    <circle cx="16" cy="3" r=".5" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-500" x-text="statusFilter === 'Todos los Estados' ? 'Estado' : (statusFilter === 'Activo' ? 'Activos' : 'Inactivos')"></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-auto text-gray-300 transition-transform" :class="statusOpen ? 'rotate-180' : ''">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-show="statusOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            class="absolute left-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5">
                            <button @click="statusFilter = 'Todos los Estados'; statusOpen = false" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-all" :class="statusFilter === 'Todos los Estados' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                Todos
                            </button>
                            <div class="h-px bg-gray-50 my-1"></div>
                            <template x-for="status in statuses" :key="status.id">
                                <button @click="statusFilter = status.id; statusOpen = false"
                                    class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-3 transition-all" :class="statusFilter === status.id ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50/50'">
                                    <span :class="status.color" class="h-2 w-2 rounded-full"></span>
                                    <span x-text="status.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-y border-gray-100">
                        <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                            <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider rounded-l-2xl">Usuario</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Rol</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Sucursal</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Permisos</th>
                            <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Estado</th>
                            <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider rounded-r-2xl">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="u in paginatedUsers" :key="u.id">
                            <tr class="transition-colors hover:bg-gray-50/30 h-16 group">
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">

                                        <div class="flex flex-col min-w-0">
                                            <span class="text-[11px] font-semibold text-gray-900 truncate" x-text="u.name + ' ' + u.last_name"></span>
                                            <div class="flex items-center gap-1.5">
                                                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                                </svg>
                                                <span class="text-[11px] text-gray-400 font-semibold truncate" x-text="u.email"></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex items-center justify-center">
                                        <span :class="{
                                        'bg-red-50 text-red-500 border-red-100': u.role === 'Super Admin',
                                        'bg-purple-50 text-purple-500 border-purple-100': u.role === 'Gerente',
                                        'bg-blue-50 text-blue-500 border-blue-100': u.role === 'Vendedor'
                                    }" class="px-2.5 py-1 rounded-full text-[10px] font-semibold flex items-center gap-1.5 uppercase tracking-tighter border">
                                            <template x-if="u.role === 'Super Admin'">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-red-500">
                                                    <path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14" />
                                                </svg>
                                            </template>
                                            <span x-text="u.role" class="font-semibold"></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <span class="text-[11px] font-semibold text-gray-500 lowercase first-letter:uppercase" x-text="u.branch || 'Sin asignar'"></span>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex items-center justify-center">
                                        <span class="bg-gray-50 text-gray-500 px-2 py-1 rounded-lg text-[10px] font-semibold flex items-center gap-1.5 uppercase tracking-tighter border border-gray-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="7" height="9" x="3" y="3" rx="1" />
                                                <rect width="7" height="5" x="14" y="3" rx="1" />
                                                <rect width="7" height="9" x="14" y="12" rx="1" />
                                                <rect width="7" height="5" x="3" y="16" rx="1" />
                                            </svg>
                                            <span x-text="`${u.permission_count} módulos`" class="font-semibold"></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex justify-center">
                                        <span :class="u.status === 'Activo' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-gray-50 text-gray-400 border-gray-100'"
                                            class="px-2 py-1 rounded-full text-[10px] font-semibold flex items-center gap-1.5 uppercase tracking-tighter border">
                                            <template x-if="u.status === 'Activo'">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10" />
                                                    <path d="m9 12 2 2 4-4" />
                                                </svg>
                                            </template>
                                            <span x-text="u.status"></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <div class="flex justify-end gap-1.5 transition-opacity">
                                        <a :href="`/Facturacion_Electronica/usuarios/${u.id}`" class="h-8 w-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-white hover:text-[#801c3d] hover:shadow-sm transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                        <a :href="`/Facturacion_Electronica/usuarios/${u.id}/editar`" class="h-8 w-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-white hover:text-amber-600 hover:shadow-sm transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <!-- Pagination Section -->
            <div class="px-6 py-4 bg-gray-50/30 border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
                    Mostrando <span class="text-gray-600" x-text="filteredUsers.length === 0 ? 0 : (currentPage - 1) * itemsPerPage + 1"></span>
                    a <span class="text-gray-600" x-text="Math.min(currentPage * itemsPerPage, filteredUsers.length)"></span>
                    de <span class="text-gray-600" x-text="filteredUsers.length"></span> usuarios
                </div>

                <div class="flex items-center gap-2" x-show="totalPages > 1">
                    <!-- Anterior -->
                    <button @click="setPage(currentPage - 1)"
                        :disabled="currentPage === 1"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Anterior
                    </button>

                    <!-- Números de Página -->
                    <template x-for="p in totalPages" :key="p">
                        <button @click="setPage(p)"
                            :class="currentPage === p ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white text-gray-400 border-gray-200 hover:border-gray-300 hover:text-gray-600'"
                            class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all"
                            x-text="p">
                        </button>
                    </template>

                    <!-- Siguiente -->
                    <button @click="setPage(currentPage + 1)"
                        :disabled="currentPage === totalPages"
                        class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        Siguiente
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>