function purchaseOrderForm(initialData = {}) {
    return {
        isEdit: !!initialData.order,
        order: initialData.order || {
            supplier_id: '',
            branch_id: '1',
            items: [],
            total: 0,
            subtotal: 0,
            igv: 0,
            notes: '',
            expected_date: new Date().toISOString().split('T')[0],
            reference_doc: ''
        },
        searchQuery: '',
        searchResults: [],
        openSupplier: false,
        openBranch: false,
        suppliers: initialData.suppliers || [],
        branches: initialData.branches || [],

        init() {
            if (this.isEdit) {
                this.calculateTotal();
            }
        },

        async searchProduct() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }

            try {
                const response = await fetch('/Facturacion_Electronica/inventario/buscar-producto', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        q: this.searchQuery,
                        branch_id: this.order.branch_id
                    })
                });

                const res = await response.json();
                if (res.success) {
                    this.searchResults = res.data;
                } else {
                    this.searchResults = [];
                }
            } catch (error) {
                console.error('Search error:', error);
                this.searchResults = [];
            }
        },

        addProduct(p) {
            // Play barcode scanner beep (pistoleo) using local or google sound
            try {
                const audio = new Audio('https://actions.google.com/sounds/v1/alarms/beep_short.ogg');
                audio.play().catch(e => console.log('Audio play failed:', e));
            } catch (e) {
                console.warn('Audio not supported:', e);
            }

            const existing = this.order.items.find(item => item.product_id == p.id);
            if (existing) {
                existing.qty++;
            } else {
                this.order.items.unshift({
                    product_id: p.id,
                    name: p.name,
                    sku: p.sku,
                    barcode: p.barcode,
                    qty: 1,
                    price: parseFloat(p.purchase_price || 0)
                });
            }
            this.calculateTotal();
        },

        removeItem(index) {
            this.order.items.splice(index, 1);
            this.calculateTotal();
        },

        calculateTotal() {
            this.order.subtotal = this.order.items.reduce((sum, item) => {
                return sum + (parseFloat(item.qty || 0) * parseFloat(item.price || 0));
            }, 0);

            this.order.igv = this.order.subtotal * 0.18;
            this.order.total = this.order.subtotal + this.order.igv;
        },

        async saveOrder() {
            if (!this.order.supplier_id) {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Campo Requerido',
                    text: 'Selecciona un proveedor',
                    confirmButtonText: premiumConfirmBtn()
                });
                return;
            }
            if (!this.order.branch_id) {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Campo Requerido',
                    text: 'Selecciona una sucursal de destino',
                    confirmButtonText: premiumConfirmBtn()
                });
                return;
            }
            if (this.order.items.length === 0) {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Orden Vacía',
                    text: 'La orden debe tener al menos un producto',
                    confirmButtonText: premiumConfirmBtn()
                });
                return;
            }

            const url = this.isEdit ?
                '/Facturacion_Electronica/inventario/ordenes-compra/actualizar' :
                '/Facturacion_Electronica/inventario/ordenes-compra/guardar';

            try {
                const btn = document.querySelector('[data-action="save"]');
                if (btn) btn.disabled = true;

                if (!this.order.expected_date && this.order.date) {
                    this.order.expected_date = this.order.date;
                }

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(this.order)
                });

                const res = await response.json();

                if (res.success) {
                    PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Operación Exitosa!',
                        text: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    setTimeout(() => {
                        window.location.href = '/Facturacion_Electronica/inventario/ordenes-compra';
                    }, 1500);
                } else {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Servidor',
                        text: res.message || 'Error al procesar la orden',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    if (btn) btn.disabled = false;
                }
            } catch (error) {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de Conexión',
                    text: 'No se pudo conectar con el servidor. Verifique su internet.',
                    confirmButtonText: premiumConfirmBtn()
                });
                const btn = document.querySelector('[data-action="save"]');
                if (btn) btn.disabled = false;
            }
        }
    };
}

// Global scope assignment
window.purchaseOrderForm = purchaseOrderForm;
