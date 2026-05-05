function inventoryMovementsComponent() {
    return {
        movements: [],
        searchQuery: '',
        typeFilter: '',
        branchFilter: '',
        showAddModal: false,
        loading: false,
        pagination: {
            page: 1,
            total_pages: 1,
            total: 0,
            from: 0,
            to: 0
        },
        metrics: {
            total: 0,
            entries: 0,
            exits: 0,
            adjustments: 0
        },
        newMovement: {
            product_id: '',
            product_name: '',
            type: 'ENTRADA',
            branch_id: '',
            qty: 1,
            reason: ''
        },
        productSearchQuery: '',
        productSearchResults: [],
        showProductDropdown: false,
        typeOpen: false,
        branchOpen: false,

        init() {
            console.log("Alpine: inventoryMovementsComponent initialized!");
            // Set default branch if available
            const branchSelect = document.getElementById('new_branch_id');
            if (branchSelect && branchSelect.options.length > 0) {
                this.newMovement.branch_id = branchSelect.options[0].value;
            }
            this.fetchMovements();

            this.$watch('searchQuery', () => {
                this.pagination.page = 1;
                this.fetchMovements();
            });
            this.$watch('typeFilter', () => {
                this.pagination.page = 1;
                this.fetchMovements();
            });
            this.$watch('branchFilter', () => {
                this.pagination.page = 1;
                this.fetchMovements();
            });

            // Debounce product search
            let timeout;
            this.$watch('productSearchQuery', (val) => {
                clearTimeout(timeout);
                if (val.length < 2) {
                    this.productSearchResults = [];
                    this.showProductDropdown = false;
                    return;
                }
                timeout = setTimeout(() => this.searchProducts(val), 300);
            });
        },

        async fetchMovements() {
            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/inventario/movimientos/data', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        page: this.pagination.page,
                        per_page: 10,
                        search: this.searchQuery,
                        type: this.typeFilter,
                        branch_id: this.branchFilter
                    })
                });

                const result = await response.json();
                if (result.success) {
                    this.movements = result.data.data;
                    this.pagination = {
                        page: parseInt(result.data.current_page) || 1,
                        total_pages: Math.max(1, parseInt(result.data.last_page) || 0),
                        total: parseInt(result.data.total) || 0,
                        from: result.data.from,
                        to: result.data.to
                    };
                    this.metrics = result.data.metrics;
                }
            } catch (error) {
                console.error("Error fetching movements:", error);
            } finally {
                this.loading = false;
            }
        },

        changePage(page) {
            if (page >= 1 && page <= this.pagination.total_pages) {
                this.pagination.page = page;
                this.fetchMovements();
            }
        },

        async searchProducts(query) {
            try {
                const response = await fetch('/Facturacion_Electronica/inventario/buscar-producto', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        q: query
                    })
                });
                const result = await response.json();
                if (result.success) {
                    this.productSearchResults = result.data;
                    this.showProductDropdown = this.productSearchResults.length > 0;
                }
            } catch (error) {
                console.error('Error searching products:', error);
            }
        },

        selectProduct(product) {
            this.newMovement.product_id = product.id;
            this.newMovement.product_name = product.text;
            this.productSearchQuery = product.text;
            this.showProductDropdown = false;
        },

        async submitMovement() {
            if (!this.newMovement.product_id || !this.newMovement.qty || !this.newMovement.branch_id) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Campos Incompletos',
                    text: 'Por favor, seleccione un producto, sucursal y cantidad válida.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            try {
                const response = await fetch('/Facturacion_Electronica/inventario/movimientos/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(this.newMovement)
                });

                const result = await response.json();

                if (result.success) {
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Operación Exitosa!',
                        text: result.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    this.showAddModal = false;

                    // Reset form
                    const currentBranchId = document.getElementById('new_branch_id').value;
                    this.newMovement = {
                        product_id: '',
                        product_name: '',
                        type: 'ENTRADA',
                        branch_id: currentBranchId,
                        qty: 1,
                        reason: ''
                    };
                    this.productSearchQuery = '';

                    this.fetchMovements();
                } else {
                    window.PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Servidor',
                        text: result.message || 'Error al guardar el movimiento',
                        confirmButtonText: window.premiumConfirmBtn('Cerrar', 'xmark')
                    });
                }
            } catch (error) {
                console.error("Error saving movement:", error);
                window.PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de Conexión',
                    text: 'No se pudo comunicar con el servidor',
                    confirmButtonText: window.premiumConfirmBtn('Cerrar', 'xmark')
                });
            }
        }
    };
}

// Global scope assignment
window.inventoryMovementsComponent = inventoryMovementsComponent;
