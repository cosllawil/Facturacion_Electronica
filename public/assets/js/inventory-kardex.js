function kardexComponent(options = {}) {
    return {
        view: 'dashboard',
        branches: options.branches || [],
        topProducts: [],
        topProductsSearchQuery: '',
        topProductsPage: 1,
        topProductsItemsPerPage: 5,
        get filteredTopProducts() {
            if (!this.topProductsSearchQuery) return this.topProducts;
            const q = this.topProductsSearchQuery.toLowerCase();
            return this.topProducts.filter(p => 
                p.name.toLowerCase().includes(q) || 
                p.sku.toLowerCase().includes(q)
            );
        },
        get paginatedTopProducts() {
            const start = (this.topProductsPage - 1) * this.topProductsItemsPerPage;
            return this.filteredTopProducts.slice(start, start + this.topProductsItemsPerPage);
        },
        get totalTopProductsPages() {
            return Math.ceil(this.filteredTopProducts.length / this.topProductsItemsPerPage);
        },
        searchResults: [],
        searchQuery: '',
        loading: false,
        totalStats: {
            total: 0,
            entries: 0,
            exits: 0,
            adjustments: 0
        },
        productInfo: {
            name: ''
        },
        currentPage: 1,
        itemsPerPage: 10,
        kardexData: {
            initial_balance: 0,
            movements: [],
            final_balance: 0,
            total_entries: 0,
            total_exits: 0,
            final_avg_cost: 0,
            final_valuation: 0
        },
        get paginatedMovements() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            return this.kardexData.movements.slice(start, start + this.itemsPerPage);
        },
        get totalPages() {
            return Math.ceil(this.kardexData.movements.length / this.itemsPerPage);
        },
        filters: {
            product_id: '',
            branch_id: '',
            start_date: '',
            end_date: ''
        },
        async init() {
            const now = new Date();
            this.filters.start_date = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
            this.filters.end_date = now.toISOString().split('T')[0];
            await this.fetchDashboardData();
        },
        async fetchDashboardData() {
            try {
                const res = await fetch('/Facturacion_Electronica/inventario/kardex/dashboard', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.filters)
                });
                const json = await res.json();
                if (json.success) {
                    this.topProducts = json.data.products;
                    this.totalStats = json.data.stats;
                } else {
                    console.error('Kardex Dashboard Error:', json.message);
                }
            } catch (e) {
                console.error('Error dashboard:', e);
            }
        },
        async searchProducts() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            this.loading = true;
            try {
                const res = await fetch('/Facturacion_Electronica/inventario/buscar-producto', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ q: this.searchQuery })
                });
                const json = await res.json();
                if (json.success) {
                    this.searchResults = json.data;
                }
            } catch (e) {
                console.error('Error searching products:', e);
            } finally {
                this.loading = false;
            }
        },
        async selectProduct(productId) {
            this.filters.product_id = productId;
            this.currentPage = 1; // RESET PAGE
            this.view = 'detail';
            await this.fetchKardexData();
        },
        async fetchKardexData() {
            if (!this.filters.product_id) {
                this.fetchDashboardData();
                return;
            }
            this.loading = true;
            try {
                const res = await fetch('/Facturacion_Electronica/inventario/kardex/data', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.filters)
                });
                const json = await res.json();
                if (json.success) {
                    this.kardexData = json.data;
                    this.productInfo = json.data.product;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    window.PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Datos',
                        text: json.message || 'No se pudo obtener la información del Kardex',
                        confirmButtonText: window.premiumConfirmBtn('Cerrar', 'xmark')
                    });
                }
            } catch (e) {
                console.error('Error kardex:', e);
                window.PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de Conexión',
                    text: 'No se pudo comunicar con el servidor para obtener los datos del Kardex',
                    confirmButtonText: window.premiumConfirmBtn('Cerrar', 'xmark')
                });
            } finally {
                this.loading = false;
                this.searchResults = [];
                this.searchQuery = '';
            }
        },
        backToDashboard() {
            this.view = 'dashboard';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        exportKardex() {
            window.print();
        },
        formatDate(dateStr) {
            if (!dateStr) return '';
            // Handle YYYY-MM-DD strings (avoids timezone shift)
            if (dateStr.includes('-') && !dateStr.includes(':')) {
                const parts = dateStr.split('-');
                if (parts.length === 3) {
                    return `${parts[2]}/${parts[1]}/${parts[0]}`;
                }
            }
            // Handle full internal date objects or ISO strings with time
            const date = new Date(dateStr);
            return date.toLocaleDateString('es-PE', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }
    };
}

// Global scope assignment
window.kardexComponent = kardexComponent;
