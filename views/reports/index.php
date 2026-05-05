<div class="p-8 space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Reporte General</h1>
            <p class="text-sm text-gray-500 font-medium">Resumen ejecutivo del rendimiento del negocio</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                Exportar PDF
            </button>
        </div>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Ingresos Hoy -->
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm border-b-4 border-emerald-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ingresos Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20" />
                        <path d="m17 5-5-3-5 3" />
                        <path d="m17 19-5 3-5-3" />
                        <path d="M2 10h20" />
                        <path d="M2 14h20" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950 tracking-tight leading-none">S/ 1,240.50</div>
                <div class="flex flex-col">
                    <span class="block text-[11px] font-bold text-emerald-600">+12%</span>
                    <span class="block text-[10px] font-bold text-gray-700">vs ayer</span>
                </div>
            </div>
        </div>

        <!-- Ventas POS -->
        <div class="bg-white p-4 rounded-2xl border border-blue-100 shadow-sm border-b-4 border-blue-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ventas POS Hoy</span>
                <div class="h-8 w-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950 tracking-tight leading-none">42</div>
                <p class="block text-[10px] font-bold text-gray-700">5 CAJAS OPERATIVAS</p>
            </div>
        </div>

        <!-- Pedidos Online -->
        <div class="bg-white p-4 rounded-2xl border border-purple-100 shadow-sm border-b-4 border-purple-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Pedidos Online</span>
                <div class="h-8 w-8 rounded-lg bg-purple-50 text-purple-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950 tracking-tight leading-none">12</div>
                <p class="block text-[10px] font-bold text-gray-700">DURANTE ÚLTIMAS 24H</p>
            </div>
        </div>

        <!-- Ticket Promedio -->
        <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm border-b-4 border-orange-500 relative overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-gray-900 text-sm font-medium">Ticket Promedio</span>
                <div class="h-8 w-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18" />
                        <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3" />
                    </svg>
                </div>
            </div>
            <div class="mt-2 space-y-0.5">
                <div class="text-3xl font-black text-gray-950 tracking-tight leading-none">S/ 85.00</div>
                <div class="flex flex-col">
                    <span class="block text-[11px] font-bold text-rose-600">-3%</span>
                    <span class="block text-[10px] font-bold text-gray-700">vs mes anterior</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Resumen Semanal -->
        <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">Resumen Semanal</h3>
                <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Ventas Diarias</span>
            </div>
            <div class="h-64 flex items-end justify-between gap-4 pt-4">
                <!-- Simple Bar Chart Representation -->
                <template x-for="(val, i) in [65, 45, 75, 55, 95, 85, 35]" :key="i">
                    <div class="flex-1 flex flex-col items-center gap-3">
                        <div class="w-full bg-gray-100 rounded-lg relative overflow-hidden group cursor-pointer h-48 flex items-end">
                            <div class="w-full bg-[#A30D2D]/80 group-hover:bg-[#A30D2D] transition-all rounded-t-lg" :style="`height: ${val}%`"></div>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-tighter" x-text="['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'][i]"></span>
                    </div>
                </template>
            </div>
        </div>

        <!-- Rendimiento por Categoría -->
        <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">Ventas por Categoría</h3>
                <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Top 5</span>
            </div>
            <div class="space-y-6">
                <template x-for="(cat, i) in [
                    { name: 'Electrónica', val: 85, color: '#A30D2D' },
                    { name: 'Moda y Ropa', val: 65, color: '#2563eb' },
                    { name: 'Hogar', val: 45, color: '#10b981' },
                    { name: 'Deportes', val: 30, color: '#f59e0b' },
                    { name: 'Belleza', val: 15, color: '#8b5cf6' }
                ]" :key="i">
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-[12px] font-semibold">
                            <span class="text-gray-600" x-text="cat.name"></span>
                            <span class="text-gray-900" x-text="cat.val + '%'"></span>
                        </div>
                        <div class="h-2 bg-gray-50 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-1000" :style="`width: ${cat.val}%; background-color: ${cat.color}`"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
