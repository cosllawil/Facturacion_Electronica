<div x-data="{ 
    pendingDocs: [
        { id: 'F001-0010', client: 'CORPORACION TEXTIL SAC', date: '2024-03-15 10:20', total: '1,200.00', daysLeft: '5', status: 'PENDIENTE' },
        { id: 'B001-1425', client: 'JOSE LUIS CALDERON', date: '2024-03-15 11:30', total: '12.00', daysLeft: '6', status: 'PENDIENTE' },
        { id: 'B001-1426', client: 'ANA LUCIA RIOS', date: '2024-03-15 12:45', total: '45.50', daysLeft: '6', status: 'ERROR' }
    ]
}" class="p-8 space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="/Facturacion_Electronica/facturacion" class="text-gray-400 hover:text-gray-600 transition-colors">Facturación</a>
                <span class="text-gray-300">/</span>
                <span class="text-sm font-semibold text-gray-900">Pendientes</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Documentos por Enviar</h1>
        </div>
        <div class="flex items-center gap-3">
             <button class="px-5 py-2.5 bg-[#A30D2D] text-white rounded-xl text-sm font-semibold hover:bg-[#8B0B26] transition-all shadow-md flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Enviar Todo a SUNAT
            </button>
        </div>
    </div>

    <!-- Alert / Stats -->
    <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6 flex items-start gap-4">
        <div class="h-10 w-10 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div class="flex-1">
            <h4 class="text-sm font-semibold text-orange-800 uppercase tracking-wide">Atención: Documentos Pendientes</h4>
            <p class="text-[13px] text-orange-700 mt-1 leading-relaxed">
                Tienes **3 comprobantes** que aún no han sido enviados o aceptados por SUNAT. Recuerda que tienes un plazo máximo de **3 días calendario** para facturas y notas asociadas.
            </p>
        </div>
    </div>

    <!-- Pending Docs Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-900">
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest rounded-l-2xl">Documento</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest">Cliente</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest">F. Emisión</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest text-center">Plazo</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest text-right">Monto</th>
                    <th class="px-6 py-4 text-[10px] font-black text-white uppercase tracking-widest text-right rounded-r-2xl">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <template x-for="doc in pendingDocs" :key="doc.id">
                    <tr class="hover:bg-gray-50/30 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-[13px] font-semibold text-gray-800" x-text="doc.id"></p>
                             <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold uppercase tracking-tighter"
                                  :class="doc.status === 'ERROR' ? 'bg-rose-50 text-rose-600' : 'bg-gray-100 text-gray-500'"
                                  x-text="doc.status === 'ERROR' ? 'Error de Envío' : 'Listo para Envío'"></span>
                        </td>
                        <td class="px-6 py-4 text-[13px] font-medium text-gray-600" x-text="doc.client"></td>
                        <td class="px-6 py-4 text-[12px] font-semibold text-gray-400" x-text="doc.date"></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden flex-1 min-w-[60px]">
                                    <div class="h-full bg-orange-400" :style="'width: ' + (doc.daysLeft * 10) + '%'"></div>
                                </div>
                                <span class="text-[10px] font-semibold text-orange-600 uppercase" x-text="doc.daysLeft + ' días'"></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                             <span class="text-[13px] font-semibold text-gray-900" x-text="'S/ ' + doc.total"></span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button class="px-3 py-1.5 bg-[#A30D2D] text-white rounded-lg text-[11px] font-semibold hover:bg-[#8B0B26] transition-all">
                                    REINTENTAR
                                </button>
                                <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <!-- Pagination Pendientes -->
    <div class="px-8 py-4 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4 bg-white rounded-b-2xl">
        <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">
            MOSTRANDO <span class="text-gray-600">1</span> A
            <span class="text-gray-600">3</span> DE
            <span class="text-gray-600">3</span> PENDIENTES
        </div>
        <nav class="flex items-center gap-3">
            <button disabled class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 opacity-50 cursor-not-allowed flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Anterior
            </button>
            <div class="flex items-center gap-2">
                <button class="w-9 h-9 rounded-xl border text-[13px] font-bold transition-all bg-[#A30D2D] text-white border-[#A30D2D] shadow-md shadow-red-900/20">1</button>
            </div>
            <button disabled class="h-9 px-4 rounded-xl border border-gray-200 bg-white text-[11px] font-bold uppercase tracking-widest text-gray-400 opacity-50 cursor-not-allowed flex items-center gap-2">
                Siguiente
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>
        </nav>
    </div>
</div>
