function inventoryTransferFormComponent(initialData = {}) {
    return {
        branches: initialData.branches || [],
        from_branch_id: initialData.from_branch_id || '',
        to_branch_id: initialData.to_branch_id || '',
        openFromBranch: false,
        openToBranch: false,
        products: initialData.products || [],
        searchQuery: '',
        searchResults: [],
        showDropdown: false,
        userRole: initialData.userRole || 'Vendedor',
        isSubmitting: false,
        notes: '',

        init() {
            // Establecer origen por defecto (Sucursal del Usuario)
            if (!this.from_branch_id) {
                this.from_branch_id = initialData.userBranchId || (this.branches.length > 0 ? this.branches[0].id : '');
            }

            // Establecer destino por defecto (Asegurar que sea diferente al origen)
            if (!this.to_branch_id && this.branches.length > 0) {
                if (this.branches.length > 1) {
                    // Si el origen ya es el primero, ponemos el segundo como sugerencia
                    this.to_branch_id = (this.branches[0].id == this.from_branch_id) ? this.branches[1].id : this.branches[0].id;
                } else {
                    this.to_branch_id = this.branches[0].id;
                }
            }

            // Watch for search query
            let timeout;
            this.$watch('searchQuery', (val) => {
                clearTimeout(timeout);
                if (val.length < 2) {
                    this.searchResults = [];
                    this.showDropdown = false;
                    return;
                }
                timeout = setTimeout(() => this.searchProducts(val), 300);
            });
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
                    this.searchResults = (result.data || []).map(p => ({
                        ...p,
                        name: p.name || p.text || 'Sin nombre',
                        sku: p.sku || 'N/A'
                    })).filter(p => !this.products.some(existing => existing.id === p.id));
                    this.showDropdown = this.searchResults.length > 0;
                }
            } catch (error) {
                console.error('Error searching products:', error);
            }
        },

        addProduct(product) {
            // Play scanner beep
            new Audio('https://actions.google.com/sounds/v1/alarms/beep_short.ogg').play().catch(() => {});

            this.products.push({
                ...product,
                qty: 1
            });
            this.searchQuery = '';
            this.showDropdown = false;
        },

        removeProduct(index) {
            this.products.splice(index, 1);
        },

        async submitTransfer() {
            if (!this.from_branch_id || !this.to_branch_id) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Atención',
                    text: 'Debe seleccionar ambas sucursales.'
                });
                return;
            }
            if (this.from_branch_id === this.to_branch_id) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Atención',
                    text: 'La sucursal de origen y destino no pueden ser la misma.'
                });
                return;
            }
            if (this.products.length === 0) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Atención',
                    text: 'Debe agregar al menos un producto al traspaso.'
                });
                return;
            }

            this.isSubmitting = true;

            const payload = {
                from_branch_id: this.from_branch_id,
                to_branch_id: this.to_branch_id,
                notes: this.notes,
                items: this.products.map(p => ({
                    product_id: p.id,
                    qty: p.qty
                }))
            };

            try {
                const response = await fetch('/Facturacion_Electronica/inventario/traspasos/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (result.success) {
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Operación Exitosa!',
                        text: result.message
                    });
                    setTimeout(() => {
                        window.location.href = '/Facturacion_Electronica/inventario/traspasos';
                    }, 1500);
                } else {
                    window.PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Servidor',
                        text: result.message || 'Error al guardar el traspaso'
                    });
                }
            } catch (error) {
                console.error("Error saving transfer:", error);
                window.PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de Conexión',
                    text: 'No se pudo comunicar con el servidor'
                });
            } finally {
                this.isSubmitting = false;
            }
        }
    };
}
window.inventoryTransferFormComponent = inventoryTransferFormComponent;
