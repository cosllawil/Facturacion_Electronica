function productView(data) {
    return {
        product: data.product,
        branches: data.branches,
        reason: '',
        loading: false,

        // Quick Adjustment logic
        quickAdjustmentOpen: false,
        branch_id: '',
        type: 'Entrada',
        qty: 1,
        open: false,

        // Complements logic
        complements: data.complements || [],
        searchModalOpen: false,
        searchQuery: '',
        searchResults: [],
        searchLoading: false,

        getTotalStock() {
            return Object.values(this.product.prices).reduce((acc, p) => acc + parseInt(p.stock || 0), 0);
        },

        close() {
            this.quickAdjustmentOpen = false;
            this.reset();
        },

        reset() {
            this.branch_id = '';
            this.type = 'Entrada';
            this.qty = 1;
            this.reason = '';
        },

        async submit() {
            // Manual Validation
            if (!this.branch_id) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Campo requerido',
                    text: 'Por favor, selecciona una ubicación para el movimiento.',
                    confirmButtonColor: '#A30D2D'
                });
                return;
            }

            if (!this.qty || this.qty <= 0) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Cantidad no válida',
                    text: 'Por favor, ingresa una cantidad mayor a cero.',
                    confirmButtonColor: '#A30D2D'
                });
                return;
            }

            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/inventario/movimientos/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: this.product.id,
                        branch_id: this.branch_id,
                        type: this.type === 'Entrada' ? 'IN' : 'OUT',
                        qty: this.qty,
                        reason: this.reason.toUpperCase(),
                        reason_description: 'AJUSTE RÁPIDO'
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Update stock locally
                    const qtyVal = parseInt(this.qty);
                    if (this.product.prices[this.branch_id]) {
                        if (this.type === 'Entrada') {
                            this.product.prices[this.branch_id].stock = parseInt(this.product.prices[this.branch_id].stock) + qtyVal;
                        } else {
                            this.product.prices[this.branch_id].stock = parseInt(this.product.prices[this.branch_id].stock) - qtyVal;
                        }
                    }

                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Ajuste Realizado!',
                        text: `Stock ${this.type === 'Entrada' ? 'incrementado' : 'reducido'} correctamente.`,
                        showConfirmButton: false,
                        timer: 1500
                    });

                    this.close();
                } else {
                    window.PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message || 'No se pudo registrar el movimiento.'
                    });
                }
            } catch (error) {
                console.error('Error:', error);
            } finally {
                this.loading = false;
            }
        },

        // Complementary Products Methods
        async searchProducts() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            this.searchLoading = true;
            try {
                const response = await fetch(`/Facturacion_Electronica/productos/buscar?q=${this.searchQuery}`);
                const result = await response.json();
                if (result.success) {
                    // Filter out current product and already linked ones
                    this.searchResults = result.data.filter(p =>
                        p.id != this.product.id &&
                        !this.complements.some(c => c.id == p.id)
                    );
                }
            } catch (error) {
                console.error('Search error:', error);
            } finally {
                this.searchLoading = false;
            }
        },

        async addComplement(complementId) {
            try {
                const response = await fetch('/Facturacion_Electronica/productos/complementarios/agregar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: this.product.id,
                        complement_id: complementId
                    })
                });
                const result = await response.json();
                if (result.success) {
                    // Find the product in search results to add to local list
                    const newComp = this.searchResults.find(p => p.id == complementId);
                    if (newComp) {
                        this.complements.unshift(newComp);
                        this.searchResults = this.searchResults.filter(p => p.id != complementId);
                    }
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: 'Producto Vinculado',
                        text: 'Se ha agregado a la lista de complementos.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            } catch (error) {
                console.error('Link error:', error);
            }
        },

        async removeComplement(complementId) {
            const confirm = await window.PremiumAlert.fire({
                title: '¿Eliminar vínculo?',
                text: "Este producto ya no aparecerá como complementario.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Sí, eliminar', 'trash'),
                cancelButtonText: window.premiumCancelBtn('Cancelar', 'exit'),
                confirmButtonColor: '#A30D2D'
            });

            if (confirm.isConfirmed) {
                try {
                    const response = await fetch('/Facturacion_Electronica/productos/complementarios/eliminar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            product_id: this.product.id,
                            complement_id: complementId
                        })
                    });
                    const result = await response.json();
                    if (result.success) {
                        this.complements = this.complements.filter(c => c.id != complementId);
                        window.PremiumAlert.fire({
                            icon: 'success',
                            title: 'Vínculo Eliminado',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                } catch (error) {
                    console.error('Remove link error:', error);
                }
            }
        }
    };
}
