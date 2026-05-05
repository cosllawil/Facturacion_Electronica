document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('sales-search');
    const dateFrom = document.getElementById('date-from');
    const dateTo = document.getElementById('date-to');
    const tbody = document.getElementById('sales-history-tbody');
    const modal = document.getElementById('modal-sale-detail');
    const btnRefresh = document.getElementById('btn-refresh-history');
    const btnCancel = document.getElementById('btn-cancel-sale');
    const btnPrev = document.getElementById('btn-prev-page');
    const btnNext = document.getElementById('btn-next-page');
    const btnPrintTicket = document.getElementById('btn-print-ticket');
    const btnPrintA4 = document.getElementById('btn-print-a4');
    const paginationNumbers = document.getElementById('pagination-numbers');

    let currentSaleId = null;
    let currentPage = 1;
    let searchTimeout;

    // --- Helper: URL Robusta ---
    function getApiUrl(path) {
        let baseUrl = '/Facturacion_Electronica'; // Hardcoded fallback seguro
        if (window.APP_CONFIG && window.APP_CONFIG.baseUrl) {
            baseUrl = window.APP_CONFIG.baseUrl;
        } else if (window.BASE_URL) {
            baseUrl = window.BASE_URL;
        }

        baseUrl = baseUrl.replace(/\/+$/, '');
        const finalUrl = `${baseUrl}${path}`;
        return finalUrl;
    }

    function formatDate(dateStr) {
        if (!dateStr) return '---';
        const date = new Date(dateStr);
        const d = String(date.getDate()).padStart(2, '0');
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const y = date.getFullYear();
        let hours = date.getHours();
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const ampm = hours >= 12 ? 'pm' : 'am';
        hours = hours % 12;
        hours = hours ? hours : 12;
        return `${d}/${m}/${y}, ${hours}:${minutes} ${ampm}`;
    }

    // --- Búsqueda y Filtrado ---
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                currentPage = 1;
                fetchHistory();
            }, 400);
        });
    }

    if (dateFrom) dateFrom.addEventListener('change', () => { currentPage = 1; fetchHistory(); });
    if (dateTo) dateTo.addEventListener('change', () => { currentPage = 1; fetchHistory(); });


    if (btnPrev) {
        btnPrev.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                fetchHistory();
            }
        });
    }

    if (btnNext) {
        btnNext.addEventListener('click', () => {
            currentPage++;
            fetchHistory();
        });
    }

    async function fetchHistory() {
        const search = searchInput.value;
        const from = dateFrom.value;
        const to = dateTo.value;

        try {
            const url = getApiUrl(`/pos/getHistoryData?search=${encodeURIComponent(search)}&date_from=${from}&date_to=${to}&page=${currentPage}`);
            const response = await fetch(url);
            const data = await response.json();

            if (data.success) {
                renderTable(data.sales);
                updateMetrics(data.metrics);
                renderPagination(data.pagination);
            }
        } catch (error) {
            console.error('Error fetching history:', error);
        }
    }

    function renderTable(sales) {
        const emptyState = document.getElementById('empty-state-container');
        const tableContent = document.querySelector('.overflow-x-auto');
        const tableFooter = document.querySelector('.px-6.py-4.bg-white.border-t');

        if (sales.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-20 text-gray-400 font-medium">No se encontraron ventas con los filtros aplicados</td></tr>';
            if (tableFooter) tableFooter.classList.add('hidden');
            // No ocultamos el container principal para no perder el input de búsqueda
            return;
        }

        if (tableFooter) tableFooter.classList.remove('hidden');

        tbody.innerHTML = sales.map(sale => `
            <tr class="hover:bg-gray-50/40 transition-colors group">
                <td class="px-3 py-3 align-middle whitespace-nowrap">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#FBE9E7] text-[#D84315] flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                <path d="M11 11h2v4h-2z" />
                                <path d="M11 8h2" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[11px] font-semibold text-gray-900 uppercase">${sale.voucher_number || 'Sin número'}</span>
                            <span class="text-[11px] text-gray-400 font-medium">${sale.items_count || 1} items</span>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-5">
                    <div class="flex items-center gap-2 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span class="text-[11px] font-medium">${formatDate(sale.created_at)}</span>
                    </div>
                </td>
                <td class="px-6 py-5">
                    <div class="flex flex-col">
                        <span class="text-[11px] font-semibold text-gray-800">${sale.customer_name || 'Público General'}</span>
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">${sale.customer_type || 'DNI'} ${sale.document_number || '-------'}</span>
                    </div>
                </td>
                <td class="px-6 py-5">
                    <div class="flex justify-start">
                        <span class="text-[11px] px-3 py-1 ${sale.voucher_type === 'FACTURA' ? 'bg-emerald-50 text-emerald-600' : 'bg-blue-50 text-blue-600'} text-[11px] font-semibold uppercase rounded-full">${sale.voucher_type}</span>
                    </div>
                </td>
                <td class="px-6 py-5 text-center">
                    <div class="text-[11px] flex items-center justify-center gap-2">
                        ${(() => {
                const pmName = sale.payment_method_name || 'Efectivo';
                let icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2" /><circle cx="12" cy="12" r="2" /><path d="M6 12h.01M18 12h.01" /></svg>';
                let color = 'text-green-600';

                if (pmName.toLowerCase().includes('tarjeta')) {
                    icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2" /><line x1="2" y1="10" x2="22" y2="10" /></svg>';
                    color = 'text-blue-600';
                } else if (pmName.toLowerCase().includes('yape') || pmName.toLowerCase().includes('plin')) {
                    icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" /><path d="M12 18h.01" /></svg>';
                    color = 'text-purple-600';
                } else if (pmName.toLowerCase().includes('transferencia')) {
                    icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 3 3 3-3"/><path d="M13 18l3 3 3-3"/><path d="M5 12V4a2 2 0 0 1 2-2h12"/><path d="M19 12v8a2 2 0 0 1-2 2H7"/></svg>';
                    color = 'text-amber-600';
                }
                return `<span class="${color}">${icon}</span><span class="text-[11px] font-medium text-gray-700">${pmName}</span>`;
            })()}
                    </div>
                </td>
                <td class="px-6 py-5">
                    <div class="flex justify-center">
                        <span class="text-[11px]  ${getStatusClass(sale.status)} text-[11px] font-semibold uppercase rounded-full">${sale.status}</span>
                    </div>
                </td>
                <td class="px-6 py-5 text-right whitespace-nowrap">
                    <span class="text-[11px] font-semibold text-gray-900 tracking-tight">S/ ${parseFloat(sale.total).toFixed(2)}</span>
                </td>
                <td class="px-6 py-5 text-right">
                    <a href="${getApiUrl('/ventas/ver/' + sale.id)}" class="text-[11px] inline-flex items-center gap-2 px-4 py-2 bg-[#F5F5F5] hover:bg-gray-200/80 rounded-xl text-xs font-semibold text-gray-700 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        Ver
                    </a>
                </td>
            </tr>
        `).join('');
    }

    function getStatusClass(status) {
        const classes = {
            'Completado': 'bg-emerald-50 text-emerald-600',
            'Pendiente': 'bg-amber-50 text-amber-600',
            'Anulado': 'bg-rose-50 text-rose-600'
        };
        return classes[status] || 'bg-gray-50 text-gray-600';
    }

    function updateMetrics(metrics) {
        if (document.getElementById('metric-total-count')) document.getElementById('metric-total-count').textContent = parseInt(metrics.count).toLocaleString();
        if (document.getElementById('metric-total-amount')) document.getElementById('metric-total-amount').textContent = `S/ ${parseFloat(metrics.total).toLocaleString(undefined, { minimumFractionDigits: 2 })}`;
        if (document.getElementById('metric-avg-ticket')) document.getElementById('metric-avg-ticket').textContent = `S/ ${parseFloat(metrics.avg).toLocaleString(undefined, { minimumFractionDigits: 2 })}`;
        if (document.getElementById('footer-avg')) document.getElementById('footer-avg').textContent = `S/ ${parseFloat(metrics.avg).toFixed(2)}`;
    }

    function renderPagination(pagination) {
        const { current_page, total_pages, total_records, per_page } = pagination;

        // Update range text
        const from = total_records === 0 ? 0 : (current_page - 1) * per_page + 1;
        const to = Math.min(current_page * per_page, total_records);

        document.getElementById('pagination-from').textContent = from;
        document.getElementById('pagination-to').textContent = to;
        document.getElementById('pagination-total').textContent = total_records;

        // Update Prev/Next buttons
        btnPrev.disabled = current_page <= 1;
        btnNext.disabled = current_page >= total_pages;

        // Render Page Numbers
        paginationNumbers.innerHTML = '';

        // Show at least page 1 even if total_pages is 0
        const displayPages = Math.max(1, total_pages);

        let start = Math.max(1, current_page - 1);
        let end = Math.min(displayPages, start + 2);
        if (end - start < 2) start = Math.max(1, end - 2);

        for (let i = start; i <= end; i++) {
            const isActive = i === current_page;
            const button = document.createElement('button');
            button.className = `inline-flex items-center justify-center w-9 h-9 rounded-xl text-[14px] font-[800] transition-all ${isActive
                ? 'bg-[#8b0032] text-white shadow-[0_2px_8px_rgba(139,0,50,0.3)]'
                : 'bg-white border border-gray-100 text-gray-500 hover:bg-gray-50'
                }`;
            button.textContent = i;
            button.onclick = () => {
                if (i !== currentPage) {
                    currentPage = i;
                    fetchHistory();
                }
            };
            paginationNumbers.appendChild(button);
        }
    }

    // --- Funcionalidad Extra: Animación de Actualizar ---
    if (btnRefresh) {
        btnRefresh.addEventListener('click', function () {
            const icon = this.querySelector('svg');
            if (icon) {
                icon.classList.add('animate-spin');
                setTimeout(() => icon.classList.remove('animate-spin'), 600);
            }
            fetchHistory();
        });
    }

    // --- Carga Inicial ---
    if (window.APP_CONFIG && window.APP_CONFIG.initialMetrics) {
        updateMetrics(window.APP_CONFIG.initialMetrics);
    } else if (window.INITIAL_METRICS) {
        updateMetrics(window.INITIAL_METRICS);
    }

    // Solo cargar si es necesario o para sincronizar estado dinámico
    fetchHistory();
});
