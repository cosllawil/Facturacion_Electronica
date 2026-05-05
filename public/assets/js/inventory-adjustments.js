function adjustmentsList() {
    return {
        adjustments: [],
        loading: false,
        search: '',
        type: 'Todos',
        branch_id: '',
        typeOpen: false,
        branchOpen: false,

        // Pagination state
        page: 1,
        perPage: 10,
        total: 0,
        lastPage: 1,
        from: 0,
        to: 0,

        async init() {
            await this.fetchData();
        },

        async fetchData() {
            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/inventario/ajustes/data', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        search: this.search,
                        type: this.type,
                        branch_id: this.branch_id,
                        page: this.page,
                        per_page: this.perPage
                    })
                });
                const result = await response.json();
                if (result.success) {
                    this.adjustments = result.data.data;
                    this.total = result.data.total;
                    this.lastPage = result.data.last_page;
                    this.from = result.data.from;
                    this.to = result.data.to;
                }
            } catch (error) {
                console.error('Error:', error);
            } finally {
                this.loading = false;
            }
        },

        formatDate(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const d = String(date.getDate()).padStart(2, '0');
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const y = date.getFullYear();
            let hours = date.getHours();
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const ampm = hours >= 12 ? 'pm' : 'am';
            hours = hours % 12;
            hours = hours ? hours : 12; // the hour '0' should be '12'
            const h = String(hours).padStart(2, '0');
            return `${d}/${m}/${y} ${h}:${minutes} ${ampm}`;
        },

        changePage(p) {
            if (p < 1 || p > this.lastPage) return;
            this.page = p;
            this.fetchData();
        },

        getShowingFrom() {
            return this.from || 0;
        },

        getShowingTo() {
            return this.to || 0;
        }
    }
}

// Global scope assignment
window.adjustmentsList = adjustmentsList;
