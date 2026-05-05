<?php
// User details view - show.php
$name = $user['name'] ?? 'Usuario';
$lastName = $user['last_name'] ?? '';
$fullName = trim($name . ' ' . $lastName);
$role = $user['role'] ?? 'Vendedor';
$email = $user['email'] ?? '';
$status = $user['status'] ?? 'Activo';
$registeredAt = isset($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : '11/03/2026';
$lastAccess = '16/03/2026 18:24'; // Mocked as requested in the reference image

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

function renderPermIcon($hasAccess, $iconType)
{
    $colors = [
        'ver' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'svg' => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>'],
        'crear' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'svg' => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" x2="19" y2="12"/>'],
        'editar' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-600', 'svg' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>'],
        'eliminar' => ['bg' => 'bg-red-100', 'text' => 'text-red-600', 'svg' => '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/>']
    ];

    if (!$hasAccess) {
        return '<div class="h-8 w-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-300 border border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                </div>';
    }

    $c = $colors[$iconType];
    return '<div class="h-8 w-8 rounded-full ' . $c['bg'] . ' flex items-center justify-center ' . $c['text'] . ' shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' . $c['svg'] . '</svg>
            </div>';
}
?>

<div class="p-8 space-y-6 bg-white min-h-screen">
    <!-- Header with Breadcrumbs and Edit Button -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-bold tracking-tight"><?php echo $fullName; ?></h1>
                    <span class="bg-red-50 text-red-500 border border-red-100 px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-tighter flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14" />
                        </svg>
                        <?php echo $role; ?>
                    </span>
                </div>
                <p class="text-sm text-gray-500 font-medium tracking-tight"><?php echo $email; ?></p>
            </div>
        </div>
        <a href="/Facturacion_Electronica/usuarios/<?php echo $user['id']; ?>/editar" class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
            </svg>
            Editar Usuario
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Column: Profile & Info -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/50 p-8 flex flex-col items-center text-center">
                <div class="w-24 h-24 rounded-[2rem] bg-rose-50 text-rose-500 flex items-center justify-center font-semibold text-3xl border-4 border-white shadow-xl mb-6">
                    <?php echo strtoupper(substr($name, 0, 1) . (isset($lastName) ? substr($lastName, 0, 1) : '')); ?>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-1"><?php echo $fullName; ?></h2>
                <p class="text-sm text-gray-400 font-semibold mb-4"><?php echo $email; ?></p>

                <div class="flex gap-2">
                    <span class="bg-red-50 text-red-500 border border-red-100 px-3 py-1 rounded-xl text-[10px] font-semibold uppercase tracking-tighter flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14" />
                        </svg>
                        <?php echo $role; ?>
                    </span>
                    <span class="bg-emerald-50 text-emerald-600 border border-emerald-100 px-3 py-1 rounded-xl text-[10px] font-semibold uppercase tracking-tighter flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <?php echo $status; ?>
                    </span>
                </div>

                <div class="w-full h-px bg-gray-50 my-8"></div>

                <div class="w-full space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-inner">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-gray-400">Registrado</span>
                        </div>
                        <span class="text-xs font-semibold text-gray-700"><?php echo $registeredAt; ?></span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shadow-inner">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-gray-400">Último acceso</span>
                        </div>
                        <span class="text-xs font-semibold text-gray-700"><?php echo $lastAccess; ?></span>
                    </div>
                </div>
            </div>

            <!-- Activity Placeholder -->
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/50 p-8">
                <h3 class="text-lg text-2xl font-bold tracking-tight mb-6">Actividad</h3>
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-200 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20V10" />
                            <path d="M18 20V4" />
                            <path d="M6 20v-4" />
                            <path d="M3 21h18" />
                        </svg>
                    </div>
                    <p class="text-xs text-gray-400 font-semibold italic">Las estadísticas de actividad se mostrarán aquí.</p>
                </div>
            </div>
        </div>

        <!-- Right Column: Permissions matrix -->
        <div class="lg:col-span-8 flex flex-col">
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/50 p-8 flex flex-col h-full">
                <div class="flex items-center gap-3 mb-8">
                    <div class="h-10 w-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-sm border border-emerald-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg text-2xl font-bold tracking-tight">Permisos por Módulo</h3>
                        <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-widest">Accesos y capacidades asignadas</p>
                    </div>
                </div>

                <!-- Matrix Header -->
                <div class="grid grid-cols-12 px-6 py-4 bg-slate-900 rounded-2xl mb-4 border border-slate-800 shadow-xl overflow-hidden">
                    <div class="col-span-6 text-[11px] font-black text-white uppercase">Módulo</div>
                    <div class="col-span-6 grid grid-cols-4">
                        <div class="text-center text-[11px] font-black text-white  uppercase">Ver</div>
                        <div class="text-center text-[11px] font-black text-white  uppercase">Crear</div>
                        <div class="text-center text-[11px] font-black text-white  uppercase">Editar</div>
                        <div class="text-center text-[11px] font-black text-white  uppercase">Eliminar</div>
                    </div>
                </div>

                <!-- Matrix Rows -->
                <div class="space-y-2">
                    <?php foreach ($modules as $m):
                        $perm = isset($permissions[$m['id']]) ? $permissions[$m['id']] : null;
                        $isSuper = ($role === 'Super Admin');
                    ?>
                        <div class="grid grid-cols-12 px-6 py-4 bg-red-50/30 rounded-2xl border border-red-100/50 hover:bg-red-50/50 transition-colors group">
                            <div class="col-span-6">
                                <h4 class="text-sm font-semibold text-gray-900"><?php echo $m['title']; ?></h4>
                                <p class="text-[10px] text-gray-400 font-semibold"><?php echo $m['desc']; ?></p>
                            </div>
                            <div class="col-span-6 grid grid-cols-4 items-center">
                                <div class="flex justify-center"><?php echo renderPermIcon($isSuper || ($perm['p_view'] ?? 0), 'ver'); ?></div>
                                <div class="flex justify-center"><?php echo renderPermIcon($isSuper || ($perm['p_create'] ?? 0), 'crear'); ?></div>
                                <div class="flex justify-center"><?php echo renderPermIcon($isSuper || ($perm['p_edit'] ?? 0), 'editar'); ?></div>
                                <div class="flex justify-center"><?php echo renderPermIcon($isSuper || ($perm['p_delete'] ?? 0), 'eliminar'); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Legend -->
                <div class="mt-auto pt-10 flex flex-wrap gap-6 items-center justify-center">
                    <div class="flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 scale-75 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-tighter">Ver</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 scale-75 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" x2="19" y2="12" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-tighter">Crear</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 scale-75 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-tighter">Editar</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-red-100 flex items-center justify-center text-red-600 scale-75 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 6h18" />
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                <line x1="10" y1="11" x2="10" y2="17" />
                                <line x1="14" y1="11" x2="14" y2="17" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-tighter">Eliminar</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-gray-50 flex items-center justify-center text-gray-300 scale-75 border border-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="m15 9-6 6" />
                                <path d="m9 9 6 6" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-tighter">Sin acceso</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
