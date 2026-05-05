function purchaseOrders(config = {}) {
    return {
        orders: [],
        stats: {
            total: 0,
            pending: 0,
            completed: 0,
            amount: 0
        },
        suppliers: config.suppliers || [],
        branches: config.branches || [],
        loading: false,
        page: 1,
        perPage: 10,
        total: 0,
        lastPage: 1,
        search: '',
        status: '',
        supplier: '',
        branch: '',

        async init() {
            await this.fetchData();
        },

        fetchData() {
            this.loading = true;
            fetch('/Facturacion_Electronica/inventario/ordenes-compra/data', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        page: this.page,
                        per_page: this.perPage,
                        search: this.search,
                        status: this.status,
                        supplier: this.supplier,
                        branch: this.branch
                    })
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        this.orders = res.data.data;
                        this.total = res.data.total;
                        this.lastPage = res.data.last_page;
                        this.stats = res.data.stats;
                    }
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        changePage(p) {
            if (p < 1 || p > this.lastPage || this.loading) return;
            this.page = p;
            this.fetchData();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        },

        getShowingFrom() {
            if (this.total === 0) return 0;
            return (this.page - 1) * this.perPage + 1;
        },

        getShowingTo() {
            return Math.min(this.page * this.perPage, this.total);
        },

        getStatusClass(status) {
            const classes = {
                'Pendiente': 'bg-amber-50 text-amber-600 border border-amber-100',
                'Completada': 'bg-emerald-50 text-emerald-600 border border-emerald-100',
                'Completado': 'bg-emerald-50 text-emerald-600 border border-emerald-100',
                'Anulado': 'bg-rose-50 text-rose-600 border border-rose-100',
                'Borrador': 'bg-slate-50 text-slate-600 border border-slate-100',
                'Parcial': 'bg-blue-50 text-blue-600 border border-blue-100'
            };
            return classes[status] || 'bg-slate-50 text-slate-500';
        }
    };
}

// Global scope assignment
window.purchaseOrders = purchaseOrders;
