function suppliersManager() {
    return {
        suppliers: [],
        stats: { total: 0, activos: 0, con_credito: 0 },
        loading: false,
        totalCount: 0,
        filters: {
            search: '',
            status: 'Todos'
        },
        pagination: {
            current_page: 1,
            last_page: 1,
            per_page: 10
        },

        init() {
            this.fetchData();
        },

        fetchData(page = 1) {
            this.loading = true;
            this.pagination.current_page = page;

            fetch('/Facturacion_Electronica/inventario/proveedores/data', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    page: this.pagination.current_page,
                    per_page: this.pagination.per_page,
                    search: this.filters.search,
                    status: this.filters.status
                })
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    this.suppliers = res.data.data;
                    this.totalCount = res.data.total;
                    this.pagination.last_page = res.data.last_page;
                    this.stats = res.data.stats;
                }
            })
            .finally(() => this.loading = false);
        },

        copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                window.PremiumAlert.fire({
                    icon: 'success',
                    title: '¡Copiado!',
                    text: 'Copiado al portapapeles: ' + text,
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        }
    };
}

// Global scope assignment
window.suppliersManager = suppliersManager;
