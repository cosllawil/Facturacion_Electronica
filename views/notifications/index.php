<?php
function timeAgo($timestamp)
{
    if (!ctype_digit($timestamp)) $timestamp = strtotime($timestamp);
    $diff = time() - $timestamp;
    if ($diff <= 0) return 'ahora mismo';
    $intervals = [
        31536000 => ['año', 'años'],
        2592000 => ['mes', 'meses'],
        604800 => ['semana', 'semanas'],
        86400 => ['día', 'días'],
        3600 => ['hora', 'horas'],
        60 => ['minuto', 'minutos'],
        1 => ['segundo', 'segundos']
    ];
    foreach ($intervals as $seconds => $label) {
        if ($diff >= $seconds) {
            $count = floor($diff / $seconds);
            return 'hace ' . $count . ' ' . ($count > 1 ? $label[1] : $label[0]);
        }
    }
    return 'hace un momento';
}
?>

<div x-data="{ 
    showDeleteModal: false, 
    notificationToDelete: null,
    confirmDelete() {
        if (!this.notificationToDelete) return;
        fetch('/Facturacion_Electronica/api/notifications/delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: this.notificationToDelete })
        }).then(res => res.json())
          .then(data => {
              if (data.success) location.reload();
          });
    }
}" class="p-8 space-y-6 max-w-7xl mx-auto">
    <!-- Header Outside Container -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Centro de Notificaciones</h1>
            <p class="text-sm text-gray-500 font-medium">Administra y revisa las alertas en tiempo real de tu negocio.</p>
        </div>
    </div>

    <!-- Stats Grid (Clientes Style) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-slate-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Total de Alertas</span>
                <div class="h-8 w-8 rounded-lg bg-slate-50 text-slate-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="mt-4 space-y-1">
                    <span class="text-3xl font-black text-gray-950"><?= $metrics['total'] ?></span>
                    <p class="text-[10px] font-bold text-gray-900 uppercase tracking-widest">HISTORIAL COMPLETO</p>
                </div>
            </div>
        </div>

        <!-- Unread -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-red-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">No Leídas</span>
                <div class="h-8 w-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $metrics['unread'] ?></span>
                    <p class="text-[10px] text-gray-900 font-bold uppercase tracking-widest mt-1">REQUIEREN ATENCIÓN</p>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Pagos Pendientes</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4" />
                        <path d="M3 5v14a2 2 0 0 0 2 2h16v-5" />
                        <path d="M18 12a2 2 0 0 0 0 4h4v-4Z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $metrics['pending'] ?></span>
                    <p class="text-[10px] text-gray-900 font-bold uppercase tracking-widest mt-1">POR CONFIRMAR</p>
                </div>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-b-4 border-pink-500 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Stock Bajo</span>
                <div class="h-8 w-8 rounded-lg bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m7.5 4.27 9 5.15" />
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="space-y-0.5">
                    <span class="text-3xl font-black text-gray-950"><?= $metrics['low_stock'] ?></span>
                    <p class="text-[10px] text-gray-900 font-bold uppercase tracking-widest mt-1">REPOSICIÓN NECESARIA</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main List Container (Matching Image) -->
    <div class="shadow-xl shadow-slate-200/50 rounded-3xl border border-gray-100 shadow-sm p-8">
        <!-- Title in Container -->
        <div class="mb-8">
            <h2 class="text-lg text-2xl font-bold tracking-tight">Todas las Notificaciones</h2>
            <p class="text-[13px] text-gray-400 font-medium">Historial completo de notificaciones del sistema</p>
        </div>

        <!-- Filters Row -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-3">

                <!-- Type Dropdown (Custom) -->
                <div class="relative" x-data="{ 
                    open: false, 
                    selectedLabel: '<?= $filters['type'] == 'LOW_STOCK' ? 'Stock Bajo' : ($filters['type'] == 'PENDING_PAYMENT' ? 'Pago Pendiente' : 'Todos los tipos') ?>' 
                }" @click.away="open = false">
                    <button @click="open = !open" class="flex items-center gap-2.5 px-4 py-3 bg-white border border-gray-100 rounded-xl text-[12px] font-bold text-gray-700 hover:border-gray-200 transition-all shadow-sm min-w-[180px] justify-between group">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-gray-600">
                                <path d="M22 3H2l8 9v6l4 2V12L22 3z" />
                            </svg>
                            <span x-text="selectedLabel"></span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300 transition-transform" :class="open ? 'rotate-180' : ''">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute z-50 mt-2 w-full bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden py-1.5"
                        style="display: none;">

                        <a href="?status=<?= $filters['status'] ?>&type=all" class="flex items-center justify-between px-4 py-2.5 text-[12px] font-bold transition-all <?= $filters['type'] == 'all' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <span>Todos los tipos</span>
                            <?php if ($filters['type'] == 'all'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            <?php endif; ?>
                        </a>
                        <a href="?status=<?= $filters['status'] ?>&type=LOW_STOCK" class="flex items-center justify-between px-4 py-2.5 text-[12px] font-bold transition-all <?= $filters['type'] == 'LOW_STOCK' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <span>Stock Bajo</span>
                            <?php if ($filters['type'] == 'LOW_STOCK'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            <?php endif; ?>
                        </a>
                        <a href="?status=<?= $filters['status'] ?>&type=PENDING_PAYMENT" class="flex items-center justify-between px-4 py-2.5 text-[12px] font-bold transition-all <?= $filters['type'] == 'PENDING_PAYMENT' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <span>Pago Pendiente</span>
                            <?php if ($filters['type'] == 'PENDING_PAYMENT'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>

                <!-- Status Dropdown (Custom) -->
                <div class="relative" x-data="{ 
                    open: false, 
                    selectedLabel: '<?= $filters['status'] == 'unread' ? 'No leídas' : ($filters['status'] == 'read' ? 'Leídas' : 'Todas') ?>' 
                }" @click.away="open = false">
                    <button @click="open = !open" class="flex items-center gap-2.5 px-5 py-3 bg-white border border-gray-100 rounded-xl text-[12px] font-bold text-gray-700 hover:border-gray-200 transition-all shadow-sm min-w-[140px] justify-between group">
                        <span x-text="selectedLabel"></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300 transition-transform" :class="open ? 'rotate-180' : ''">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute z-50 mt-2 w-full bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden py-1.5"
                        style="display: none;">

                        <a href="?type=<?= $filters['type'] ?>&status=all" class="flex items-center justify-between px-4 py-2.5 text-[12px] font-bold transition-all <?= $filters['status'] == 'all' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <span>Todas</span>
                            <?php if ($filters['status'] == 'all'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            <?php endif; ?>
                        </a>
                        <a href="?type=<?= $filters['type'] ?>&status=unread" class="flex items-center justify-between px-4 py-2.5 text-[12px] font-bold transition-all <?= $filters['status'] == 'unread' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <span>No leídas</span>
                            <?php if ($filters['status'] == 'unread'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            <?php endif; ?>
                        </a>
                        <a href="?type=<?= $filters['type'] ?>&status=read" class="flex items-center justify-between px-4 py-2.5 text-[12px] font-bold transition-all <?= $filters['status'] == 'read' ? 'bg-gray-50 text-gray-900' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <span>Leídas</span>
                            <?php if ($filters['status'] == 'read'): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Mark All Button -->
            <button onclick="markAllAsRead()" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-100 rounded-xl text-xs font-black text-gray-700 hover:text-[#A30D2D] hover:border-[#A30D2D] transition-all shadow-sm group">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-[#A30D2D]">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
                Marcar todas como leídas <?= $metrics['unread'] > 0 ? "({$metrics['unread']})" : "" ?>
            </button>
        </div>

        <!-- Notification List -->
        <div class="space-y-4">
            <?php if (empty($notifications)): ?>
                <div class="py-20 flex flex-col items-center justify-center text-center px-6">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6 text-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                        </svg>
                    </div>
                    <p class="text-sm text-gray-400 font-bold">No se encontraron notificaciones</p>
                </div>
            <?php else: ?>
                <?php foreach ($notifications as $item): ?>
                    <?php
                    $isUnread = !$item['read_at'];
                    $type = $item['type'];

                    // Color config based on type
                    $colors = [
                        'PENDING_PAYMENT' => [
                            'badge_bg' => 'bg-amber-50',
                            'badge_text' => 'text-amber-600',
                            'badge_border' => 'border-amber-100',
                            'icon_bg' => 'bg-amber-500',
                            'label' => 'Pago Pendiente'
                        ],
                        'LOW_STOCK' => [
                            'badge_bg' => 'bg-rose-50',
                            'badge_text' => 'text-rose-600',
                            'badge_border' => 'border-rose-100',
                            'icon_bg' => 'bg-rose-500',
                            'label' => 'Stock Bajo'
                        ]
                    ];

                    $cfg = $colors[$type] ?? [
                        'badge_bg' => 'bg-gray-50',
                        'badge_text' => 'text-gray-600',
                        'badge_border' => 'border-gray-100',
                        'icon_bg' => 'bg-gray-500',
                        'label' => 'Aviso'
                    ];

                    $cardBg = $isUnread ? 'bg-indigo-50/30' : 'bg-white';
                    $borderHighlight = $isUnread ? 'border-l-4 border-l-indigo-500' : 'border-slate-100';
                    ?>
                    <div class="group <?= $cardBg ?> hover:bg-slate-50 border <?= $borderHighlight ?> rounded-2xl p-5 transition-all duration-300 flex items-center gap-5 relative group shadow-sm hover:shadow-md">
                        <!-- Left Icon Container -->
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all bg-white border border-gray-100 shadow-sm relative group-hover:scale-110 duration-500">
                                <span class="absolute w-2 h-2 rounded-full <?= $cfg['icon_bg'] ?> -top-1 -right-1 ring-4 ring-white"></span>
                                <div class="<?= $cfg['badge_text'] ?>">
                                    <?php if ($type == 'PENDING_PAYMENT'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="20" height="14" x="2" y="5" rx="2" />
                                            <line x1="2" x2="22" y1="10" y2="10" />
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.1 6.27a2 2 0 0 0 0 3.46l9.07 4.09a2 2 0 0 0 1.66 0l9.07-4.09a2 2 0 0 0 0-3.46Z" />
                                            <path d="m2.1 14.73 9.07 4.09a2 2 0 0 0 1.66 0l9.07-4.09" />
                                            <path d="m2.1 10.73 9.07 4.09a2 2 0 0 0 1.66 0l9.07-4.09" />
                                        </svg>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Center Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-[12px] font-black text-slate-800 tracking-tight leading-none">
                                    <?= htmlspecialchars($item['title']) ?>
                                </h3>
                                <?php if ($isUnread): ?>
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                <?php endif; ?>
                            </div>
                            <p class="text-[12px] text-slate-500 font-medium leading-tight mb-1.5">
                                <?= htmlspecialchars($item['message']) ?>
                            </p>
                            <div class="flex items-center gap-3">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tight"><?= timeAgo($item['created_at']) ?></span>
                                <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                <span class="text-[9px] font-black text-[#A30D2D] uppercase tracking-widest"><?= $isUnread ? 'Sin Leer' : 'Leída' ?></span>
                            </div>
                        </div>

                        <!-- Right Actions -->
                        <div class="flex items-center gap-4">
                            <div class="hidden md:block">
                                <span class="px-3 py-1.5 <?= $cfg['badge_bg'] ?> <?= $cfg['badge_text'] ?> text-[9px] font-black uppercase rounded-xl border <?= $cfg['badge_border'] ?> shadow-sm">
                                    <?= $cfg['label'] ?>
                                </span>
                            </div>
                            <button @click.stop="notificationToDelete = <?= $item['id'] ?>; showDeleteModal = true" class="w-10 h-10 flex items-center justify-center bg-red-50 text-[#f43f5e] hover:bg-red-100 rounded-full transition-all relative z-10 border border-red-100 shadow-sm shadow-red-100/50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                            </button>
                        </div>

                        <!-- Mark as Read (Invisible Overlay for New) -->
                        <?php if (!$item['read_at']): ?>
                            <button onclick="markAsRead(<?= $item['id'] ?>)" class="absolute inset-0 z-0 cursor-pointer opacity-0 w-full h-full"></button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="mt-10 pt-8 border-t border-gray-50 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-[11px] text-gray-300 font-bold uppercase tracking-widest">
                Mostrando <span class="text-gray-600"><?= ($pagination['current_page'] - 1) * $pagination['limit'] + 1 ?></span> a
                <span class="text-gray-600"><?= min($pagination['current_page'] * $pagination['limit'], $pagination['total_records']) ?></span> de
                <span class="text-gray-600"><?= $pagination['total_records'] ?></span> notificaciones
            </div>

            <nav class="flex items-center gap-2">
                <!-- Anterior -->
                <button onclick="changePage(<?= max(1, $pagination['current_page'] - 1) ?>)"
                    <?= $pagination['current_page'] <= 1 ? 'disabled' : '' ?>
                    class="h-10 px-4 rounded-xl border border-gray-100 bg-white text-[11px] font-black uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-900 transition-all disabled:opacity-30 disabled:cursor-not-allowed flex items-center gap-2 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Anterior
                </button>

                <!-- Páginas -->
                <div class="flex items-center gap-2">
                    <?php
                    $start = max(1, $pagination['current_page'] - 2);
                    $end = min($pagination['total_pages'], $start + 4);
                    if ($end - $start < 4) $start = max(1, $end - 4);
                    $end = max(1, $end); // Ensure at least 1 page shows

                    for ($i = $start; $i <= $end; $i++):
                        if ($i < 1) continue;
                    ?>
                        <button onclick="changePage(<?= $i ?>)"
                            class="w-10 h-10 rounded-xl border text-[13px] font-black transition-all <?= $pagination['current_page'] == $i ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-lg shadow-red-900/20' : 'bg-white border-gray-100 text-gray-400 hover:bg-gray-50 hover:text-gray-900 shadow-sm' ?>">
                            <?= $i ?>
                        </button>
                    <?php endfor; ?>
                </div>

                <!-- Siguiente -->
                <button onclick="changePage(<?= min($pagination['total_pages'], $pagination['current_page'] + 1) ?>)"
                    <?= $pagination['current_page'] >= $pagination['total_pages'] ? 'disabled' : '' ?>
                    class="h-10 px-4 rounded-xl border border-gray-100 bg-white text-[11px] font-black uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-900 transition-all disabled:opacity-30 disabled:cursor-not-allowed flex items-center gap-2 shadow-sm">
                    Siguiente
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </nav>
        </div>
    </div>

    <!-- Premium Delete Modal (Teleported to Body for Full Coverage) -->
    <template x-teleport="body">
        <div x-show="showDeleteModal"
            class="fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-cloak>

            <div @click.away="showDeleteModal = false"
                class="bg-white rounded-[32px] shadow-2xl max-w-sm w-full p-8 text-center border border-gray-100"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-90 translate-y-4">

                <!-- Warning Icon -->
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner ring-8 ring-red-50/50">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18" />
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        <line x1="10" y1="11" x2="10" y2="17" />
                        <line x1="14" y1="11" x2="14" y2="17" />
                    </svg>
                </div>

                <h3 class="text-xl font-black text-slate-900 mb-2 tracking-tight">¿Eliminar notificación?</h3>
                <p class="text-slate-500 text-sm font-medium mb-8">Esta acción eliminará el registro permanentemente de tu historial.</p>

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showDeleteModal = false" class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        Cancelar
                    </button>
                    <button @click="confirmDelete()" class="bg-[#900028] text-white hover:bg-[#900028]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="relative -top-[1px]">
                            <path d="M3 6h18" />
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                            <line x1="10" y1="11" x2="10" y2="17" />
                            <line x1="14" y1="11" x2="14" y2="17" />
                        </svg>
                        Sí, eliminar
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function changePage(page) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    }

    function markAsRead(id) {
        fetch('/Facturacion_Electronica/api/notifications/mark-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: id
                })
            }).then(res => res.json())
            .then(data => {
                if (data.success) location.reload();
            });
    }

    function markAllAsRead() {
        fetch('/Facturacion_Electronica/api/notifications/mark-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    all: true
                })
            }).then(res => res.json())
            .then(data => {
                if (data.success) location.reload();
            });
    }

    function deleteNotification(id) {
        // Handled by Alpine.js
    }
</script>