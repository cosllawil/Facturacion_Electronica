<aside id="sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col fixed h-full z-20 transition-all duration-300 overflow-y-auto">

    <!-- Header/Logo Container -->
    <?php
    $companyModel = new \app\Models\Company();
    $config = $companyModel->getConfig();
    $companyLogo = !empty($config['logo']) ? $config['logo'] : '/Facturacion_Electronica/public/assets/img/logo-facturix.png';
    // Prioridad: Commercial Name > Company Name > Default
    $companyName = !empty($config['commercial_name']) ? $config['commercial_name'] : (!empty($config['company_name']) ? $config['company_name'] : 'FactuRix');
    ?>

    <div class="px-6 py-6 border-b border-gray-100/50">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-white border border-gray-100 flex items-center justify-center p-2 shadow-sm overflow-hidden flex-shrink-0">
                <?php if ($companyLogo): ?>
                    <img src="<?php echo $companyLogo; ?>" alt="<?php echo $companyName; ?>" class="w-full h-full object-contain">
                <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300">
                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                        <circle cx="9" cy="9" r="2" />
                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                    </svg>
                <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0">
                <h2 class="text-sm font-extrabold text-[#111827] truncate leading-tight">
                    <?php echo $companyName; ?>
                </h2>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <div class="w-1 h-1 rounded-full bg-green-500 animate-pulse"></div>
                    <p class="text-[10px] text-gray-400 font-medium uppercase tracking-wider">Posventa v1.0</p>
                </div>
            </div>
        </div>
    </div>

    <?php
    $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $currentUri = str_replace(['/Facturacion_Electronica/public', '/Facturacion_Electronica'], '', $currentUri);
    if ($currentUri == '' || $currentUri == '/') $currentUri = '/dashboard';

    function isActive($path, $current)
    {
        $active = ($path === $current) || (strpos($current, $path) === 0 && $path !== '/dashboard');
        return $active
            ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold rounded-xl'
            : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900 rounded-xl';
    }

    function isSubActive($path, $current)
    {
        return $path === $current ? 'text-red-600 font-semibold bg-red-50/50 rounded-xl' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50/80 rounded-xl';
    }

    function hasPermission($module)
    {
        $role = $_SESSION['user_role'] ?? 'Vendedor';
        if ($role === 'Super Admin') return true;

        $permissions = $_SESSION['user_permissions'] ?? [];
        return isset($permissions[$module]) && $permissions[$module]['p_view'] == 1;
    }

    // Helper for icons
    $icons = [
        'dashboard' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>',
        'ventas' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1Z"></path><path d="M15 8h-4a2 2 0 1 0 0 4h2a2 2 0 1 1 0 4H9"></path><path d="M12 7v1"></path><path d="M12 16v1"></path></svg>',
        'plus' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>',
        'history' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path></svg>',
        'clientes' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
        'productos' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"></path><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>',
        'list' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>',
        'tree' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10a8 8 0 1 1-16 0"/><path d="M12 2v8"/><path d="M12 10v10"/><path d="M12 20H4"/></svg>',
        'tag' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"></path><path d="M7 7h.01"></path></svg>',
        'box' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>',
        'layout-text' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M7 7h10"></path><path d="M7 12h10"></path><path d="M7 17h10"></path></svg>',
        'arrow-up-down' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 16 4 4 4-4"></path><path d="M7 20V4"></path><path d="m21 8-4-4-4 4"></path><path d="M17 4v16"></path></svg>',
        'arrow-right-left' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m16 3 4 4-4 4"></path><path d="M20 7H4"></path><path d="m8 21-4-4 4-4"></path><path d="M4 17h16"></path></svg>',
        'clipboard-list' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M9 12h6"></path><path d="M9 16h6"></path><path d="M9 8h6"></path></svg>',
        'receipt' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1Z"></path><path d="M16 8H8"></path><path d="M16 12H8"></path><path d="M13 16H8"></path></svg>',
        'shopping-cart' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>',
        'layout-grid' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="14" rx="1"></rect><rect width="7" height="7" x="3" y="14" rx="1"></rect></svg>',
        'clock' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
        'file-text' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><line x1="10" y1="9" x2="8" y2="9"></line></svg>',
        'bar-chart' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"></path><path d="M18 20V4"></path><path d="M6 20v-4"></path><path d="M3 21h18"></path></svg>',
        'line-chart' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="m19 9-5 5-4-4-3 3"></path></svg>',
        'shopping-cart' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>',
        'users' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
        'settings' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.1a2 2 0 0 1-1-1.72v-.51a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle></svg>',
        'building' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2"></rect><path d="M9 22v-4h6v4"></path><path d="M8 6h.01"></path><path d="M16 6h.01"></path><path d="M8 10h.01"></path><path d="M16 10h.01"></path><path d="M8 14h.01"></path><path d="M16 14h.01"></path><path d="M8 18h.01"></path><path d="M16 18h.01"></path></svg>',
        'store' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"></path><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"></path><path d="M2 7h20"></path><path d="M22 7v3a2 2 0 0 1-2 2v0a2.72 2.72 0 0 1-2.72-2.72V7"></path><path d="M18 7v3a2 2 0 0 1-1-2.72V7"></path></svg>',
        'truck' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4"></path><path d="M14 17h4"></path><path d="M10 17H6"></path><path d="M6 17H2"></path><path d="M18 17h4"></path><circle cx="7.5" cy="17.5" r="2.5"></circle><circle cx="17.5" cy="17.5" r="2.5"></circle><path d="M13 17V9a2 2 0 0 0-2-2H2V17h2"></path><path d="M13 17h5l4-4v-4h-9v8z"></path></svg>',
        'globe' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20"></path><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
        'usuarios' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="10" r="3"></circle><path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"></path></svg>',
        'auditoria' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"></path><path d="m9 12 2 2 4-4"></path></svg>',
        'sparkles' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path></svg>',
        'sliders' => '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="2" y1="14" x2="6" y2="14"></line><line x1="10" y1="8" x2="14" y2="8"></line><line x1="18" y1="16" x2="22" y2="16"></line></svg>',
        'arrow' => '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-200"><path d="m6 9 6 6 6-6"/></svg>'
    ];
    ?>

    <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto">
        <!-- GENERAL -->
        <?php if (hasPermission('dashboard')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">General</p>
                <div class="space-y-0.5">
                    <a href="/Facturacion_Electronica/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-all <?php echo isActive('/dashboard', $currentUri); ?>">
                        <?php echo $icons['dashboard']; ?>
                        Dashboard
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- VENTAS -->
        <?php if (hasPermission('pos')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Ventas</p>
                <div class="space-y-0.5" x-data="{ open: <?php echo (strpos($currentUri, '/pos') !== false || strpos($currentUri, '/ventas') !== false) ? 'true' : 'false'; ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all <?php echo (strpos($currentUri, '/pos') !== false || strpos($currentUri, '/ventas') !== false) ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'; ?>">
                        <div class="flex items-center gap-3">
                            <span class="<?php echo (strpos($currentUri, '/pos') !== false || strpos($currentUri, '/ventas') !== false) ? 'text-red-700' : 'text-gray-400'; ?>">
                                <?php echo $icons['ventas']; ?>
                            </span>
                            Ventas POS
                        </div>
                        <div :class="{ 'rotate-180': open }"><?php echo $icons['arrow']; ?></div>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-gray-200 space-y-0.5">
                        <a href="/Facturacion_Electronica/pos" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/pos', $currentUri); ?>">
                            <?php echo $icons['plus']; ?>
                            Nueva Venta
                        </a>
                        <a href="/Facturacion_Electronica/ventas/historial" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/ventas/historial', $currentUri); ?>">
                            <?php echo $icons['history']; ?>
                            Historial de Ventas
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- CLEINTE -->
        <?php if (hasPermission('clientes')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Clientes</p>
                <a href="/Facturacion_Electronica/clientes" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-all mt-0.5 <?php echo isActive('/clientes', $currentUri); ?>">
                    <?php echo $icons['clientes']; ?>
                    Clientes
                </a>
            </div>
        <?php endif; ?>

        <!-- CATÁLOGO -->
        <?php if (hasPermission('productos')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Catálogo</p>
                <div class="space-y-0.5" x-data="{ open: <?php echo (strpos($currentUri, '/productos') !== false || strpos($currentUri, '/categorias') !== false || strpos($currentUri, '/marcas') !== false) ? 'true' : 'false'; ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all <?php echo (strpos($currentUri, '/productos') !== false || strpos($currentUri, '/categorias') !== false || strpos($currentUri, '/marcas') !== false) ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'; ?>">
                        <div class="flex items-center gap-3">
                            <span class="<?php echo (strpos($currentUri, '/productos') !== false || strpos($currentUri, '/categorias') !== false || strpos($currentUri, '/marcas') !== false) ? 'text-red-700' : 'text-gray-400'; ?>">
                                <?php echo $icons['productos']; ?>
                            </span>
                            Productos
                        </div>
                        <div :class="{ 'rotate-180': open }"><?php echo $icons['arrow']; ?></div>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-gray-200 space-y-0.5">
                        <a href="/Facturacion_Electronica/productos" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/productos', $currentUri); ?>">
                            <?php echo $icons['list']; ?>
                            Listado
                        </a>
                        <a href="/Facturacion_Electronica/categorias" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/categorias', $currentUri); ?>">
                            <?php echo $icons['tree']; ?>
                            Categorías
                        </a>
                        <a href="/Facturacion_Electronica/marcas" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/marcas', $currentUri); ?>">
                            <?php echo $icons['tag']; ?>
                            Marcas
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- INVENTARIO -->
        <?php if (hasPermission('inventario')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Inventario</p>
                <div class="space-y-0.5" x-data="{ open: <?php echo (strpos($currentUri, '/inventario') !== false) ? 'true' : 'false'; ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all <?php echo (strpos($currentUri, '/inventario') !== false) ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'; ?>">
                        <div class="flex items-center gap-3">
                            <span class="<?php echo (strpos($currentUri, '/inventario') !== false) ? 'text-red-700' : 'text-gray-400'; ?>">
                                <?php echo $icons['box']; ?>
                            </span>
                            Stock
                        </div>
                        <div :class="{ 'rotate-180': open }"><?php echo $icons['arrow']; ?></div>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-gray-200 space-y-0.5">
                        <a href="/Facturacion_Electronica/inventario" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/inventario', $currentUri); ?>">
                            <?php echo $icons['layout-text']; ?>
                            Resumen
                        </a>
                        <a href="/Facturacion_Electronica/inventario/movimientos" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/inventario/movimientos', $currentUri); ?>">
                            <?php echo $icons['arrow-up-down']; ?>
                            Movimientos
                        </a>
                        <a href="/Facturacion_Electronica/inventario/traspasos" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/inventario/traspasos', $currentUri); ?>">
                            <?php echo $icons['arrow-right-left']; ?>
                            Traspasos
                        </a>
                        <a href="/Facturacion_Electronica/inventario/kardex" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/inventario/kardex', $currentUri); ?>">
                            <?php echo $icons['clipboard-list']; ?>
                            Kardex
                        </a>
                        <a href="/Facturacion_Electronica/inventario/ajustes" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/inventario/ajustes', $currentUri); ?>">
                            <?php echo $icons['sliders']; ?>
                            Ajustes
                        </a>
                        <a href="/Facturacion_Electronica/inventario/ordenes-compra" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/inventario/ordenes-compra', $currentUri); ?>">
                            <?php echo $icons['shopping-cart']; ?>
                            Órdenes de Compra
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- FINANZAS -->
        <?php if (hasPermission('facturacion')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Finanzas</p>
                <!-- Facturación -->
                <div class="space-y-0.5" x-data="{ open: <?php echo (strpos($currentUri, '/facturacion') !== false) ? 'true' : 'false'; ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all <?php echo (strpos($currentUri, '/facturacion') !== false) ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'; ?>">
                        <div class="flex items-center gap-3">
                            <span class="<?php echo (strpos($currentUri, '/facturacion') !== false) ? 'text-red-700' : 'text-gray-400'; ?>">
                                <?php echo $icons['receipt']; ?>
                            </span>
                            Facturación
                        </div>
                        <div :class="{ 'rotate-180': open }"><?php echo $icons['arrow']; ?></div>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-gray-200 space-y-0.5">
                        <a href="/Facturacion_Electronica/facturacion" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/facturacion', $currentUri); ?>">
                            <?php echo $icons['layout-grid']; ?>
                            Resumen
                        </a>
                        <a href="/Facturacion_Electronica/facturacion/comprobantes" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/facturacion/comprobantes', $currentUri); ?>">
                            <?php echo $icons['receipt']; ?>
                            Comprobantes
                        </a>
                        <a href="/Facturacion_Electronica/facturacion/pendientes" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/facturacion/pendientes', $currentUri); ?>">
                            <?php echo $icons['clock']; ?>
                            Pendientes
                        </a>
                        <a href="/Facturacion_Electronica/facturacion/series" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/facturacion/series', $currentUri); ?>">
                            <?php echo $icons['file-text']; ?>
                            Series
                        </a>
                    </div>
                </div>

                <!-- Caja -->
                <div class="space-y-0.5" x-data="{ open: <?= (strpos($currentUri, '/caja') !== false) ? 'true' : 'false'; ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all <?= (strpos($currentUri, '/caja') !== false) ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'; ?>">
                        <div class="flex items-center gap-3">
                            <span class="<?= (strpos($currentUri, '/caja') !== false) ? 'text-red-700' : 'text-gray-400'; ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="14" x="2" y="5" rx="2" />
                                    <line x1="2" y1="10" x2="22" y2="10" />
                                </svg>
                            </span>
                            Caja Chica
                        </div>
                        <div :class="{ 'rotate-180': open }"><?= $icons['arrow']; ?></div>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-gray-200 space-y-0.5">
                        <a href="/Facturacion_Electronica/caja" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?= isSubActive('/caja', $currentUri); ?>">
                            <?= $icons['layout-grid']; ?>
                            Terminal de Caja
                        </a>

                        <a href="/Facturacion_Electronica/caja/admin" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?= isSubActive('/caja/admin', $currentUri); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.1a2 2 0 0 1-1-1.72v-.51a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            Crear Cajas
                        </a>
                        <a href="/Facturacion_Electronica/reportes/flujo-caja" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?= isSubActive('/reportes/flujo-caja', $currentUri); ?>">
                            <?= $icons['bar-chart']; ?>
                            Reportes
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- REPORTES -->
        <?php if (hasPermission('reportes')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Reportes</p>
                <div class="space-y-0.5" x-data="{ open: <?php echo (strpos($currentUri, '/reportes') !== false) ? 'true' : 'false'; ?> }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all <?php echo (strpos($currentUri, '/reportes') !== false) ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'; ?>">
                        <div class="flex items-center gap-3">
                            <span class="<?php echo (strpos($currentUri, '/reportes') !== false) ? 'text-red-700' : 'text-gray-400'; ?>">
                                <?php echo $icons['bar-chart']; ?>
                            </span>
                            Reportes
                        </div>
                        <div :class="{ 'rotate-180': open }"><?php echo $icons['arrow']; ?></div>
                    </button>
                    <div x-show="open" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-gray-200 space-y-0.5">
                        <a href="/Facturacion_Electronica/reportes/general" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/reportes/general', $currentUri); ?>">
                            <?php echo $icons['line-chart']; ?>
                            General
                        </a>
                        <a href="/Facturacion_Electronica/reportes/ventas" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/reportes/ventas', $currentUri); ?>">
                            <?php echo $icons['shopping-cart']; ?>
                            Ventas
                        </a>
                        <a href="/Facturacion_Electronica/reportes/productos" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/reportes/productos', $currentUri); ?>">
                            <?php echo $icons['productos']; ?>
                            Productos
                        </a>
                        <a href="/Facturacion_Electronica/reportes/inventario" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/reportes/inventario', $currentUri); ?>">
                            <?php echo $icons['box']; ?>
                            Inventario
                        </a>
                        <a href="/Facturacion_Electronica/reportes/clientes" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/reportes/clientes', $currentUri); ?>">
                            <?php echo $icons['users']; ?>
                            Clientes
                        </a>
                        <a href="/Facturacion_Electronica/reportes/ia" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/reportes/ia', $currentUri); ?>">
                            <span class="text-purple-600"><?php echo $icons['sparkles']; ?></span>
                            Asistente IA
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- CONFIGURACIÓN -->
        <?php if (hasPermission('configuracion') || hasPermission('usuarios')): ?>
            <div>
                <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Configuración</p>
                <?php if (hasPermission('configuracion')): ?>
                    <div class="space-y-0.5" x-data="{ open: <?php echo (strpos($currentUri, '/configuracion') !== false) ? 'true' : 'false'; ?> }">
                        <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-all <?php echo (strpos($currentUri, '/configuracion') !== false) ? 'bg-red-50/30 text-red-900 shadow-[inset_3px_0_0_0] shadow-red-700 font-semibold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'; ?>">
                            <div class="flex items-center gap-3">
                                <span class="<?php echo (strpos($currentUri, '/configuracion') !== false) ? 'text-red-700' : 'text-gray-400'; ?>">
                                    <?php echo $icons['settings']; ?>
                                </span>
                                Configuración
                            </div>
                            <div :class="{ 'rotate-180': open }"><?php echo $icons['arrow']; ?></div>
                        </button>
                        <div x-show="open" x-cloak class="mt-0.5 ml-4 pl-4 border-l border-gray-200 space-y-0.5">
                            <a href="/Facturacion_Electronica/configuracion/empresa" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/configuracion/empresa', $currentUri); ?>">
                                <?php echo $icons['building']; ?>
                                Empresa
                            </a>
                            <a href="/Facturacion_Electronica/configuracion/sucursales" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/configuracion/sucursales', $currentUri); ?>">
                                <?php echo $icons['store']; ?>
                                Sucursales
                            </a>
                            <a href="/Facturacion_Electronica/configuracion/envio" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/configuracion/envio', $currentUri); ?>">
                                <?php echo $icons['truck']; ?>
                                Zonas de Envío
                            </a>
                            <a href="/Facturacion_Electronica/configuracion/horarios" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/configuracion/horarios', $currentUri); ?>">
                                <?php echo $icons['clock']; ?>
                                Horarios
                            </a>
                            <a href="/Facturacion_Electronica/configuracion/dominio" class="flex items-center gap-2 px-3 py-1.5 text-sm rounded-md transition-all <?php echo isSubActive('/configuracion/dominio', $currentUri); ?>">
                                <?php echo $icons['globe']; ?>
                                Dominio
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (hasPermission('usuarios')): ?>
                    <a href="/Facturacion_Electronica/usuarios" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-all mt-0.5 <?php echo isActive('/usuarios', $currentUri); ?>">
                        <?php echo $icons['users']; ?>
                        Usuarios
                    </a>
                <?php endif; ?>

                <?php if (hasPermission('auditoria')): ?>
                    <a href="/Facturacion_Electronica/auditoria" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-all mt-0.5 <?php echo isActive('/auditoria', $currentUri); ?>">
                        <?php echo $icons['auditoria']; ?>
                        Auditoría
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </nav>

    <!-- Bottom Actions -->
    <div class="px-3 py-4 border-t border-gray-200 space-y-1">
        <button class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-900 transition-all group">
            <div class="flex items-center gap-3 text-sm font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                </svg>
                Modo Oscuro
            </div>
            <div class="w-8 h-4 bg-gray-200 rounded-full relative transition-colors group-hover:bg-gray-300">
                <div class="absolute left-1 top-1 w-2 h-2 bg-white rounded-full shadow-sm"></div>
            </div>
        </button>
    </div>

    <!-- User Profile Dropdown -->
    <div class="p-3 bg-gray-50 border-t border-gray-200 relative" x-data="{ open: false }">
        <!-- Dropdown Menu -->
        <div x-show="open"
            @click.outside="open = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-95"
            class="absolute bottom-full left-3 right-3 mb-2 bg-white rounded-3xl shadow-[0_-20px_50px_rgba(0,0,0,0.1)] border border-gray-100 overflow-hidden z-[70]"
            x-cloak>

            <!-- User Info Header -->
            <div class="p-4 flex items-center gap-3 border-b border-gray-50 bg-gray-50/30">
                <div class="w-10 h-10 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center font-semibold text-sm border border-red-200">
                    <?php
                    $nameParts = explode(' ', $_SESSION['user_name'] ?? 'Usuario');
                    echo strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                    ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate"><?php echo $_SESSION['user_name'] ?? 'Usuario'; ?></p>
                    <p class="text-[11px] text-gray-400 font-medium truncate"><?php echo $_SESSION['user'] ?? 'usuario@gmail.com'; ?></p>
                </div>
            </div>

            <!-- Menu Items -->
            <div class="p-2 space-y-0.5">
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all rounded-xl group/item">
                    <span class="text-gray-400 group-hover/item:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </span>
                    Mi Perfil
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all rounded-xl group/item">
                    <span class="text-gray-400 group-hover/item:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="14" x="2" y="5" rx="2" />
                            <line x1="2" y1="10" x2="22" y2="10" />
                        </svg>
                    </span>
                    Mi Suscripcion
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all rounded-xl group/item">
                    <span class="text-gray-400 group-hover/item:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                    </span>
                    Instalar App
                </a>

                <div class="h-px bg-gray-50 my-1 mx-2"></div>

                <a href="#" class="flex items-center justify-between px-3 py-2.5 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-all rounded-xl group/item">
                    <div class="flex items-center gap-3">
                        <span class="text-amber-500 group-hover/item:text-amber-600">
                            <?php echo $icons['sparkles']; ?>
                        </span>
                        Mejorar Plan
                    </div>
                    <span class="px-1.5 py-0.5 bg-amber-50 text-amber-600 text-[9px] font-semibold uppercase tracking-wider rounded-md border border-amber-100">PRO</span>
                </a>

                <div class="h-px bg-gray-50 my-1 mx-2"></div>

                <button @click="confirmLogout()" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-red-500 hover:bg-red-50 hover:text-red-600 transition-all rounded-xl group/item">
                    <span class="text-red-400 group-hover/item:text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </span>
                    Cerrar Sesion
                </button>
            </div>
        </div>

        <!-- Trigger Button -->
        <button @click="open = !open"
            class="w-full flex items-center gap-3 px-2 py-1.5 rounded-2xl transition-all group"
            :class="{ 'bg-white ring-1 ring-gray-100': open }">
            <div class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-semibold text-xs border border-red-200">
                <?php
                echo strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                ?>
            </div>
            <div class="flex-1 min-w-0 text-left">
                <p class="text-[13px] font-semibold text-gray-900 truncate"><?php echo $_SESSION['user_name'] ?? 'Usuario'; ?></p>
                <p class="text-[10px] text-white font-semibold truncate inline-block px-1.5 py-0.5 bg-red-400/80 rounded-md uppercase tracking-tighter"><?php echo $_SESSION['user_role'] ?? 'Vendedor'; ?></p>
            </div>
            <div class="text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': open }">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m18 15-6-6-6 6" />
                </svg>
            </div>
        </button>
    </div>
</aside>

<!-- Main content adjustment -->
<main id="main-content" class="flex-1 ml-64 p-6 pt-0 transition-all duration-300 bg-white min-h-screen min-w-0 overflow-hidden">
    <!-- Header with Breadcrumbs/Search moved to views/layout/header.php if needed, or kept here -->
    <header class="sticky top-0 z-40 flex h-12 shrink-0 items-center justify-between bg-white -mx-6 px-6 border-b border-gray-100 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
        <div class="flex items-center gap-4">
            <button onclick="toggleSidebar()" class="text-gray-400 hover:text-gray-900 transition-colors p-1.5 hover:bg-gray-50 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="3" rx="2" />
                    <path d="M9 3v18" />
                </svg>
            </button>
            <div class="flex items-center gap-2.5 text-sm">
                <a href="/Facturacion_Electronica/dashboard" class="text-gray-400 hover:text-gray-900 transition-colors flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
                <span class="text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </span>
                <span class="text-gray-400">Inventario</span>
                <span class="text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </span>
                <span class="text-gray-900 font-semibold"><?php echo $title ?? 'Dashboard'; ?></span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <!-- Search bar -->
            <div class="hidden md:flex items-center gap-3 px-3 py-1.5 bg-[#F6F6F7] border border-transparent rounded-lg text-sm text-gray-500 cursor-pointer hover:bg-gray-100 transition-all w-64" onclick="openGlobalSearch()">
                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
                <span class="flex-1 text-gray-400 font-medium">Buscar...</span>
                <span class="flex items-center gap-1 border border-gray-200 px-1.5 py-0.5 rounded-md bg-white text-[10px] font-semibold text-gray-400 shadow-sm">
                    Ctrl K
                </span>
            </div>

            <!-- Refresh Button -->
            <button class="p-2 text-gray-400 hover:text-gray-900 transition-colors hover:bg-gray-50 rounded-lg" onclick="location.reload()">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                    <path d="M3 3v5h5" />
                    <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                    <path d="M16 16h5v5" />
                </svg>
            </button>

            <!-- Aria / AI Button -->
            <button @click="$store.aria.openDrawer()" class="flex items-center gap-2 p-1.5 px-3 bg-purple-50 text-purple-700 hover:bg-purple-100 transition-all rounded-lg border border-purple-100 relative group overflow-hidden">
                <span class="absolute inset-0 bg-purple-400/5 animate-pulse"></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="relative z-10">
                    <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path>
                </svg>
                <span class="text-xs font-bold uppercase tracking-widest relative z-10">Pedro</span>
                <span class="absolute -top-0.5 -right-0.5 flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span>
                </span>
            </button>

            <!-- Notifications -->
            <div class="relative" x-data="notificationDropdown()">
                <button @click="toggle()" @click.outside="open = false" class="p-2 flex items-center justify-center text-slate-400 hover:text-slate-900 transition-all relative group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:scale-110 transition-transform">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                    </svg>
                    <template x-if="unreadCount > 0">
                        <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-red-600 text-white text-[10px] font-black flex items-center justify-center rounded-full border-2 border-white shadow-sm" x-text="unreadCount"></span>
                    </template>
                </button>

                <!-- Dropdown -->
                <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 z-[60] overflow-hidden">
                    <!-- Header -->
                    <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between bg-white">
                        <h3 class="text-sm font-bold text-gray-900">Notificaciones</h3>
                        <button @click="markAllAsRead()" class="flex items-center gap-1.5 text-[10px] font-bold text-gray-400 hover:text-[#A30D2D] transition-colors uppercase tracking-wider group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:scale-110 transition-transform">
                                <path d="M20 6 9 17l-5-5"/>
                                <path d="m12 6 5 5"/>
                            </svg>
                            Marcar todas
                        </button>
                    </div>

                    <!-- List -->
                    <div class="max-h-[400px] overflow-y-auto custom-scrollbar">
                        <template x-if="notifications.length === 0">
                            <div class="p-10 flex flex-col items-center text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                                    </svg>
                                </div>
                                <p class="text-[13px] font-bold text-gray-900 mb-1">Todo al día</p>
                                <p class="text-xs text-gray-400 font-medium px-4">No tienes notificaciones pendientes en este momento.</p>
                            </div>
                        </template>

                        <div class="divide-y divide-gray-50">
                            <template x-for="item in notifications" :key="item.id">
                                <div class="p-4 hover:bg-gray-50/80 transition-all cursor-pointer relative group" @click="markAsRead(item.id)">
                                    <div class="flex gap-3">
                                        <!-- Icon -->
                                        <div class="relative">
                                            <div :class="{
                                                'bg-[#FFF3E0] text-[#EF6C00]': item.type === 'PENDING_PAYMENT',
                                                'bg-[#FCE4EC] text-[#C2185B]': item.type === 'LOW_STOCK',
                                                'bg-[#E8F5E9] text-[#2E7D32]': !['PENDING_PAYMENT', 'LOW_STOCK'].includes(item.type)
                                            }" class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 border border-transparent transition-all">
                                                <template x-if="item.type === 'PENDING_PAYMENT'">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                                                </template>
                                                <template x-if="item.type === 'LOW_STOCK'">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                                                </template>
                                                <template x-if="!['PENDING_PAYMENT', 'LOW_STOCK'].includes(item.type)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                                                </template>
                                            </div>
                                        </div>
                                        
                                        <!-- Content -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between mb-0.5">
                                                <p class="text-[13px] font-bold text-gray-900 truncate" x-text="item.title"></p>
                                                <span x-show="!item.read_at" class="w-1.5 h-1.5 bg-[#A30D2D] rounded-full"></span>
                                            </div>
                                            <p class="text-[11px] text-gray-500 font-medium line-clamp-2 leading-relaxed" x-text="item.message"></p>
                                            <p class="text-[10px] text-gray-400 font-bold mt-1.5 uppercase tracking-tight" x-text="formatTime(item.created_at)"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Footer -->
                    <a href="/Facturacion_Electronica/notificaciones" class="flex items-center justify-center p-3.5 bg-gray-50/50 hover:bg-gray-100/50 text-xs font-bold text-[#A30D2D] transition-all border-t border-gray-50 group">
                        Ver todas las notificaciones
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-1.5 group-hover:translate-x-1 transition-transform">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <script>
                function notificationDropdown() {
                    return {
                        open: false,
                        notifications: [],
                        unreadCount: 0,
                        
                        init() {
                            this.fetchData();
                            // Polling every 5 minutes
                            setInterval(() => this.fetchData(), 300000);
                        },
                        
                        toggle() {
                            this.open = !this.open;
                            if (this.open) this.fetchData();
                        },
                        
                        fetchData() {
                            fetch('/Facturacion_Electronica/api/notifications/latest')
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        this.notifications = data.notifications;
                                        this.unreadCount = data.unread_count;
                                    }
                                });
                        },
                        
                        markAsRead(id) {
                            fetch('/Facturacion_Electronica/api/notifications/mark-read', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ id })
                            }).then(() => {
                                this.fetchData();
                                // Optional: navigate contextually if item has data.sale_id etc.
                            });
                        },
                        
                        markAllAsRead() {
                            fetch('/Facturacion_Electronica/api/notifications/mark-read', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ all: true })
                            }).then(() => this.fetchData());
                        },
                        
                        formatTime(dateStr) {
                            const date = new Date(dateStr);
                            const now = new Date();
                            const diff = Math.floor((now - date) / 1000);
                            
                            if (diff < 60) return 'hace unos segundos';
                            if (diff < 3600) return `hace ${Math.floor(diff/60)}m`;
                            if (diff < 86400) return `hace ${Math.floor(diff/3600)}h`;
                            if (diff < 604800) return `hace ${Math.floor(diff/86400)}d`;
                            return date.toLocaleDateString();
                        }
                    }
                }
            </script>
        </div>
    </header>

    <!-- Global Search Modal -->
    <div id="global-search-modal" class="fixed inset-0 z-[100] hidden flex items-start justify-center pt-[15vh] bg-black/40 backdrop-blur-sm transition-all duration-300 px-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-gray-100 transform transition-all scale-95 opacity-0 duration-300 overflow-hidden" id="search-modal-content">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                <svg class="text-gray-400" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
                <input type="text" id="global-search-input" placeholder="Buscar..." class="flex-1 bg-transparent border-none outline-none text-sm font-medium placeholder:text-gray-400 text-gray-900">
                <button onclick="closeGlobalSearch()" class="p-1 text-gray-300 hover:text-gray-900 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-4 bg-gray-50/50">
                <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest text-center">Presiona ESC para cerrar</p>
            </div>
        </div>
    </div>


    <style>
        [x-cloak] {
            display: none !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #E5E7EB;
            border-radius: 20px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #D1D5DB;
        }
    </style>

    <!-- Logout Loading Overlay -->
    <div id="logout-overlay" class="fixed inset-0 z-[200] hidden flex-col items-center justify-center bg-white/80 backdrop-blur-md transition-all duration-500">
        <div class="relative">
            <div class="w-16 h-16 border-4 border-gray-100 border-t-[#A30D2D] rounded-full animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#A30D2D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-pulse">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </div>
        </div>
        <p class="mt-6 text-sm font-bold text-gray-900 uppercase tracking-[0.2em]">Cerrando Sesión</p>
        <p class="mt-1 text-xs text-gray-400 font-medium tracking-wide">Desconectando de FactuRix...</p>
    </div>

    </div>

    <!-- Aria IA Drawer -->
    <div x-data="ariaChat()">
        <!-- Overlay -->
        <div x-show="$store.aria.open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="$store.aria.close()"
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[100]" x-cloak></div>

        <!-- Drawer Content -->
        <div x-show="$store.aria.open"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed top-0 right-0 w-full max-w-md h-full bg-white shadow-2xl z-[110] flex flex-col" x-cloak>

            <!-- Drawer Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-purple-50/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 border border-purple-200">
                        <?php echo $icons['sparkles']; ?>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 leading-none">Aria IA</h3>
                        <span class="text-[10px] font-bold text-purple-600 uppercase tracking-widest">Asistente Inteligente</span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="resetChat()" class="p-2 text-slate-400 hover:text-purple-600 transition-colors" title="Limpiar chat">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        </svg>
                    </button>
                    <button @click="$store.aria.close()" class="p-2 text-slate-400 hover:text-slate-900 hover:bg-white rounded-lg transition-all border border-transparent hover:border-slate-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Drawer Body (Chat area) -->
            <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar" id="drawer-chat-container">
                <!-- Welcome Message (Only if no messages) -->
                <template x-if="messages.length === 0">
                    <div class="space-y-6">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white flex-shrink-0 shadow-lg shadow-purple-200">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path>
                                </svg>
                            </div>
                            <div class="bg-slate-100 rounded-2xl rounded-tl-none p-4 text-sm text-slate-700 font-medium leading-relaxed">
                                ¡Hola! Soy Aria, tu asistente de inteligencia artificial. ¿En qué puedo ayudarte hoy?
                            </div>
                        </div>

                        <!-- Suggestions -->
                        <div class="grid grid-cols-1 gap-2 pt-4">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Consultas rápidas</p>
                            <template x-for="chip in suggestedChips" :key="chip.text">
                                <button @click="sendQuery(chip.text)" class="flex items-center gap-3 px-4 py-3 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:border-purple-300 hover:bg-purple-50 transition-all text-left group">
                                    <div class="w-7 h-7 bg-slate-50 group-hover:bg-purple-600 rounded-lg flex items-center justify-center text-slate-400 group-hover:text-white transition-all" x-html="getIcon(chip.icon)"></div>
                                    <span x-text="chip.text"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Chat History -->
                <template x-for="msg in messages">
                    <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                        <div :class="msg.role === 'user' ? 'bg-purple-600 text-white rounded-2xl rounded-tr-none px-4 py-2.5 max-w-[85%] shadow-md' : 'bg-slate-100 text-slate-800 rounded-2xl rounded-tl-none px-4 py-3 max-w-[90%] border border-slate-50'">
                            <div class="text-[13px] leading-relaxed prose prose-sm max-w-none" x-html="renderMarkdown(msg.content)"></div>
                        </div>
                    </div>
                </template>

                <!-- Typing Indicator -->
                <div x-show="isTyping" class="flex justify-start animate-pulse">
                    <div class="bg-slate-50 rounded-2xl rounded-tl-none px-4 py-2 flex gap-1 items-center">
                        <span class="w-1 h-1 bg-purple-400 rounded-full animate-bounce"></span>
                        <span class="w-1 h-1 bg-purple-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                        <span class="w-1 h-1 bg-purple-400 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                    </div>
                </div>
            </div>

            <!-- Drawer Footer (Input area) -->
            <div class="p-6 border-t border-slate-100 bg-slate-50/50">
                <form @submit.prevent="sendQuery()" class="relative">
                    <input type="text"
                        x-model="inputQuery"
                        class="w-full bg-white border border-slate-200 rounded-2xl py-3.5 pl-4 pr-12 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/5 transition-all outline-none"
                        placeholder="Pregúntame algo a Aria...">
                    <button type="submit"
                        :disabled="!inputQuery.trim() || isTyping"
                        class="absolute inset-y-1.5 right-1.5 w-10 h-10 bg-purple-600 text-white rounded-xl flex items-center justify-center hover:bg-purple-700 transition-all shadow-lg shadow-purple-200 active:scale-95 disabled:opacity-50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>