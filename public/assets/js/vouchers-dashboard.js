/**
 * Vouchers Dashboard - Senior JavaScript Implementation
 * Handles AJAX loading, premium rendering and interactive filters
 */

class VouchersDashboard {
    constructor() {
        this.cache = {
            search: document.getElementById('v-search'),
            type: document.getElementById('v-type'),
            status: document.getElementById('v-status'),
            tbody: document.getElementById('v-tbody'),
            pagination: document.getElementById('v-pagination'),
            totalRecords: document.getElementById('v-p-total'),
            showingCount: document.getElementById('v-p-count'),
            metricCount: document.getElementById('m-total-count'),
            metricAmount: document.getElementById('m-total-amount'),
            metricPending: document.getElementById('m-pending-count'),
            metricRejected: document.getElementById('m-rejected-count')
        };

        this.state = {
            currentPage: 1,
            isLoading: false,
            debounceTimer: null
        };

        this.init();
    }

    init() {
        if (!this.cache.tbody) return;

        // Event Listeners
        this.cache.search.addEventListener('input', () => this.debounceFetch());
        this.cache.type.addEventListener('change', () => this.fetchData(1));
        this.cache.status.addEventListener('change', () => this.fetchData(1));
        // Initial load
        this.fetchData();
    }

    debounceFetch() {
        clearTimeout(this.state.debounceTimer);
        this.state.debounceTimer = setTimeout(() => this.fetchData(1), 400);
    }

    async fetchData(page = 1) {
        if (this.state.isLoading) return;

        this.state.currentPage = page;
        this.state.isLoading = true;
        this.showLoading();

        const params = new URLSearchParams({
            page: page,
            search: this.cache.search.value,
            type: this.cache.type.value,
            status: this.cache.status.value
        });

        try {
            const response = await fetch(`/Facturacion_Electronica/vouchers/data?${params.toString()}`);
            const data = await response.json();

            if (data.success) {
                this.renderTable(data.vouchers);
                this.renderPagination(data.pagination);
                this.updateMetrics(data.metrics);
            }
        } catch (error) {
            console.error('Error fetching vouchers:', error);
            this.showError();
        } finally {
            this.state.isLoading = false;
        }
    }

    showLoading() {
        this.cache.tbody.innerHTML = `
            <tr>
                <td colspan="5" class="py-20 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div class="w-10 h-10 border-4 border-gray-100 border-t-[#A30D2D] rounded-full animate-spin"></div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Sincronizando registros...</span>
                    </div>
                </td>
            </tr>
        `;
    }

    showError() {
        this.cache.tbody.innerHTML = `
            <tr>
                <td colspan="5" class="py-20 text-center text-rose-500 font-bold">Error al cargar datos. Reintente por favor.</td>
            </tr>
        `;
    }

    renderTable(vouchers) {
        if (!vouchers || vouchers.length === 0) {
            this.cache.tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="py-20 text-center text-gray-400 font-medium">No se encontraron comprobantes con estos filtros</td>
                </tr>
            `;
            return;
        }

        this.cache.tbody.innerHTML = vouchers.map((v, index) => {
            const statusStyle = this.getStatusStyle(v.status);
            const typeIcon = this.getTypeIcon(v.voucher_type);

            return `
                <tr class="group hover:bg-gray-50/50 transition-all">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white border border-gray-100 shadow-sm flex items-center justify-center text-gray-400 group-hover:text-[#A30D2D] transition-all">
                                ${typeIcon}
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[11px] font-bold text-gray-900 uppercase tracking-tight">${v.voucher_number}</span>
                                <span class="text-[11px] text-gray-400 font-bold uppercase tracking-widest">${v.voucher_type}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex flex-col">
                            <span class="text-[11px] font-bold text-gray-800 uppercase leading-none mb-1">${v.customer_name || 'Público General'}</span>
                            <span class="text-[11px] text-indigo-500 font-black uppercase tracking-widest">${v.customer_type || 'RUC/DNI'}: ${v.document_number || '----------'}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <div class="flex flex-col items-center">
                            ${this.renderSunatBadge(v)}
                        </div>
                    </td>
                    <td class="px-8 py-5 text-right whitespace-nowrap">
                        <div class="flex flex-col text-right">
                            <span class="text-[11px] font-black text-gray-900 tracking-tighter">S/ ${parseFloat(v.total).toLocaleString('es-PE', { minimumFractionDigits: 2 })}</span>
                            <span class="text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-none">${v.payment_method_name}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-center gap-2">
                             <a href="/Facturacion_Electronica/facturacion/comprobantes/ver/${v.id}" class="h-9 px-4 border border-gray-100 rounded-xl flex items-center gap-2 text-gray-400 hover:bg-[#A30D2D] hover:text-white hover:border-[#A30D2D] transition-all shadow-sm text-[11px] font-black uppercase tracking-widest">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                Ver
                             </a>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    renderSunatBadge(v) {
        let label = 'REGISTRADO';
        let sublabel = 'Procesamiento Local';
        let style = { bg: 'bg-gray-50', text: 'text-gray-500', border: 'border-gray-100' };

        if (v.status === 'Anulado') {
            label = 'ANULADO';
            sublabel = 'Documento sin valor';
            style = { bg: 'bg-rose-50', text: 'text-rose-600', border: 'border-rose-100' };
        } else if (v.sunat_response_code === '0') {
            label = 'ACEPTADO';
            sublabel = 'Sincronizado SUNAT';
            style = { bg: 'bg-emerald-50', text: 'text-emerald-600', border: 'border-emerald-100' };
        } else if (v.status === 'Pendiente') {
            label = 'PENDIENTE';
            sublabel = 'Esperando Pago';
            style = { bg: 'bg-amber-50', text: 'text-amber-600', border: 'border-amber-100' };
        } else if (v.cdr_path) {
            label = 'OBSERVADO';
            sublabel = 'Revisar Respuesta';
            style = { bg: 'bg-blue-50', text: 'text-blue-600', border: 'border-blue-100' };
        } else if (v.xml_path) {
            label = 'POR ENVIAR';
            sublabel = 'XML Firmado OK';
            style = { bg: 'bg-indigo-50', text: 'text-indigo-600', border: 'border-indigo-100' };
        } else if (v.status === 'Completado') {
            label = 'REGISTRADO';
            sublabel = 'Local / No XML';
            style = { bg: 'bg-slate-50', text: 'text-slate-600', border: 'border-slate-100' };
        }

        return `
            <span class="px-3 py-1 ${style.bg} ${style.text} text-[10px] font-black uppercase rounded-full shadow-sm tracking-[0.15em] border ${style.border}">
                ${label}
            </span>
            <span class="text-[11px] text-gray-300 font-bold uppercase mt-1 text-center">${sublabel}</span>
        `;
    }

    getStatusStyle(status) {
        const map = {
            'Completado': { bg: 'bg-emerald-50', text: 'text-emerald-600', border: 'border-emerald-100' },
            'Pendiente': { bg: 'bg-amber-50', text: 'text-amber-600', border: 'border-amber-100' },
            'Anulado': { bg: 'bg-rose-50', text: 'text-rose-600', border: 'border-rose-100' }
        };
        return map[status] || { bg: 'bg-gray-50', text: 'text-gray-500', border: 'border-gray-100' };
    }

    getTypeIcon(type) {
        if (type === 'FACTURA') return '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>';
        return '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><path d="M12 15h0"/></svg>';
    }

    renderPagination(p) {
        this.cache.totalRecords.innerText = p.total_records;
        const from = (p.current_page - 1) * p.per_page + 1;
        const to = Math.min(p.current_page * p.per_page, p.total_records);
        this.cache.showingCount.innerText = `${from}-${to}`;

        let html = '';

        // Prev
        html += `<button onclick="vDashboard.fetchData(${p.current_page - 1})" ${p.current_page === 1 ? 'disabled' : ''} class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Anterior
        </button>`;

        // Numbers (Simplified)
        for (let i = 1; i <= p.total_pages; i++) {
            if (i === p.current_page) {
                html += `<button class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8b0032] text-white text-[14px] font-[800] shadow-[0_2px_8px_rgba(139,0,50,0.3)]">${i}</button>`;
            } else if (i <= 3 || i >= p.total_pages - 1 || (i >= p.current_page - 1 && i <= p.current_page + 1)) {
                html += `<button onclick="vDashboard.fetchData(${i})" class="w-11 h-11 border border-gray-100 rounded-2xl text-xs font-black text-gray-500 hover:bg-gray-50 transition-all">${i}</button>`;
            } else if (i === 4 || i === p.total_pages - 2) {
                html += `<span class="px-2 text-gray-300 font-bold">...</span>`;
            }
        }

        // Next
        html += `<button onclick="vDashboard.fetchData(${p.current_page + 1})" ${p.current_page === p.total_pages || p.total_pages === 0 ? 'disabled' : ''} class="inline-flex items-center gap-1.5 px-[1.1rem] py-[0.55rem] border-[1.5px] border-gray-200 rounded-full bg-white text-[11.5px] font-[800] text-gray-500 uppercase tracking-widest hover:border-gray-300 hover:bg-gray-50 transition-all disabled:opacity-35 disabled:cursor-not-allowed">
            Siguiente
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </button>`;

        this.cache.pagination.innerHTML = html;
    }

    updateMetrics(m) {
        this.cache.metricCount.innerText = parseInt(m.count).toLocaleString();
        this.cache.metricAmount.innerText = `S/ ${parseFloat(m.total).toLocaleString('es-PE', { minimumFractionDigits: 2 })}`;
        
        if (this.cache.metricPending) {
            this.cache.metricPending.innerText = parseInt(m.pending_sunat || 0).toLocaleString();
        }
        if (this.cache.metricRejected) {
            this.cache.metricRejected.innerText = parseInt(m.rejected || 0).toLocaleString();
        }
    }
}

// Global instance
window.vDashboard = new VouchersDashboard();
