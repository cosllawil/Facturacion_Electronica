function transfersModuleComponent() {
    return {
        transfers: [],
        searchQuery: '',
        statusFilter: '',
        pagination: {
            current_page: 1,
            pages: 1,
            total: 0
        },
        stats: {
            total: 0,
            pending: 0,
            in_transit: 0,
            completed: 0
        },
        selectedTransfer: null,
        showModal: false,
        isLoadingDetail: false,
        loading: false,
        statusOptions: [{
                val: '',
                label: 'Todos los estados'
            },
            {
                val: 'PENDIENTE',
                label: 'Pendientes'
            },
            {
                val: 'EN TRANSITO',
                label: 'En Tránsito'
            },
            {
                val: 'COMPLETADO',
                label: 'Completados'
            },
            {
                val: 'CANCELADO',
                label: 'Cancelados'
            }
        ],

        init() {
            this.fetchTransfers();

            this.$watch('searchQuery', () => {
                this.pagination.current_page = 1;
                this.fetchTransfers();
            });
            this.$watch('statusFilter', () => {
                this.pagination.current_page = 1;
                this.fetchTransfers();
            });
        },

        async fetchTransfers() {
            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/inventario/traspasos/data', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        page: this.pagination.current_page,
                        per_page: 10,
                        search: this.searchQuery,
                        status: this.statusFilter
                    })
                });

                const result = await response.json();
                if (result.success) {
                    this.transfers = result.data.data.map(t => {
                        return {
                            ...t,
                            origin_name: t.from_branch,
                            dest_name: t.to_branch,
                            qty: t.items_count,
                            status: t.status.toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, ""),
                            status_display: t.status,
                            date: new Date(t.created_at).toLocaleString('es-PE', {
                                day: '2-digit',
                                month: '2-digit',
                                year: 'numeric'
                            })
                        }
                    });
                    this.pagination = {
                        current_page: result.data.current_page,
                        pages: result.data.pages,
                        total: result.data.total
                    };
                    if (result.data.stats) {
                        this.stats = result.data.stats;
                    }
                }
            } catch (error) {
                console.error("Error fetching transfers:", error);
            } finally {
                this.loading = false;
            }
        },

        changePage(page) {
            if (page >= 1 && page <= this.pagination.pages) {
                this.pagination.current_page = page;
                this.fetchTransfers();
            }
        }
    };
}

// Global scope assignment
window.transfersModuleComponent = transfersModuleComponent;
