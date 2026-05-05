<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50/50 border-y border-gray-100">
            <tr class="bg-slate-900 rounded-2xl overflow-hidden">
                <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider rounded-l-2xl">Fecha / Hora</th>
                <th class="h-12 px-6 text-left align-middle text-xs font-black text-white uppercase tracking-wider">Usuario</th>
                <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Acción</th>
                <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">Entidad</th>
                <th class="h-12 px-6 text-center align-middle text-xs font-black text-white uppercase tracking-wider">IP</th>
                <th class="h-12 px-6 text-right align-middle text-xs font-black text-white uppercase tracking-wider rounded-r-2xl">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="6" class="p-20 align-middle text-center text-slate-400 italic bg-white transition-all">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="h-14 w-14 rounded-2xl bg-gray-50 flex items-center justify-center border border-gray-100 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-30 text-slate-400">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold uppercase tracking-widest">No se encontraron registros</span>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                    <?php
                    $badgeClass = 'bg-slate-50 text-slate-500 border-slate-100';
                    $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>';

                    if ($log['action'] == 'CREAR') {
                        $badgeClass = 'bg-emerald-50 text-emerald-600 border-emerald-100';
                        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>';
                    }
                    if ($log['action'] == 'ACTUALIZAR') {
                        $badgeClass = 'bg-blue-50 text-blue-600 border-blue-100';
                        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>';
                    }
                    if ($log['action'] == 'ELIMINAR') {
                        $badgeClass = 'bg-red-50 text-red-600 border-red-100';
                        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>';
                    }
                    if ($log['action'] == 'LOGIN') {
                        $badgeClass = 'bg-amber-50 text-amber-600 border-amber-100';
                        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>';
                    }

                    // Initials logic
                    $nameParts = explode(' ', $log['user_name'] ?: 'Sistema');
                    $initials = strtoupper(substr($nameParts[0], 0, 1));
                    if (count($nameParts) > 1) $initials .= strtoupper(substr($nameParts[1], 0, 1));
                    ?>
                    <tr class="transition-colors hover:bg-gray-50/30 h-16 group">
                        <td class="px-6 py-3">
                            <div class="flex flex-col">
                                <span class="text-[11px] font-semibold text-gray-900"><?= date('d/m/Y', strtotime($log['created_at'])) ?></span>
                                <span class="text-[10px] text-gray-400 font-bold tracking-widest uppercase"><?= date('h:i:s A', strtotime($log['created_at'])) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex flex-col min-w-0">
                                    <span class="text-sm font-semibold text-gray-900 truncate group-hover:text-[#A30D2D] transition-colors"><?= htmlspecialchars($log['user_name'] ?: 'Sistema') ?></span>
                                    <div class="flex items-center gap-1.5 min-w-0">
                                        <svg class="text-gray-400 shrink-0" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="20" height="16" x="2" y="4" rx="2" />
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                        </svg>
                                        <span class="text-[11px] text-gray-400 font-semibold truncate lowercase"><?= htmlspecialchars($log['user_email'] ?: 'sistema@intifact.com') ?></span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <div class="flex justify-center">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold flex items-center gap-1.5 uppercase tracking-tighter border <?= $badgeClass ?>">
                                    <?= $icon ?>
                                    <span class="font-bold"><?= $log['action'] ?></span>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-[11px] font-bold text-gray-900 uppercase tracking-tight"><?= $log['entity'] ?></span>
                                <span class="text-[10px] font-semibold text-gray-400 tracking-widest bg-gray-50 px-1.5 rounded">REF: <?= $log['entity_id'] ?: '---' ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <div class="flex justify-center">
                                <span class="bg-gray-900 text-white px-2 py-0.5 rounded-lg text-[10px] font-bold tracking-widest shadow-sm">
                                    <?= $log['ip_address'] ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <div class="flex justify-end gap-1.5 transition-opacity">
                                <button @click="openDetail(<?= htmlspecialchars(json_encode($log)) ?>)" class="h-9 w-9 rounded-xl border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-white hover:text-[#A30D2D] hover:shadow-sm transition-all focus:scale-95 active:scale-90 shadow-sm bg-white cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination Section (Premium Synchronized) -->
<div class="px-6 py-4 bg-gray-50/30 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
    <div class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">
        Mostrando <span class="text-gray-900"><?= ($pagination['current_page'] - 1) * $pagination['limit'] + 1 ?></span>
        a <span class="text-gray-900"><?= min($pagination['current_page'] * $pagination['limit'], $pagination['total_records']) ?></span>
        de <span class="text-gray-900"><?= $pagination['total_records'] ?></span> registros
    </div>

    <div class="flex items-center gap-2" x-data="{ 
        setPage(p) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', p);
            window.location.href = url.toString();
        }
    }">
        <!-- Anterior -->
        <button @click="setPage(<?= max(1, $pagination['current_page'] - 1) ?>)"
            <?= $pagination['current_page'] === 1 ? 'disabled' : '' ?>
            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 cursor-pointer shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
            </svg>
            Anterior
        </button>

        <!-- Números de Página -->
        <?php
        $start = max(1, $pagination['current_page'] - 2);
        $end = min($pagination['total_pages'], $start + 4);
        if ($end - $start < 4) $start = max(1, $end - 4);
        $start = max(1, $start);

        for ($p = $start; $p <= $end; $p++): ?>
            <button @click="setPage(<?= $p ?>)"
                class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all cursor-pointer shadow-sm <?= $pagination['current_page'] === $p ? 'bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20' : 'bg-white text-gray-400 border-gray-200 hover:border-gray-300 hover:text-gray-600' ?>">
                <?= $p ?>
            </button>
        <?php endfor; ?>

        <!-- Siguiente -->
        <button @click="setPage(<?= min($pagination['total_pages'], $pagination['current_page'] + 1) ?>)"
            <?= $pagination['current_page'] === $pagination['total_pages'] ? 'disabled' : '' ?>
            class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:border-gray-300 hover:text-gray-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 cursor-pointer shadow-sm">
            Siguiente
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </button>
    </div>
</div>