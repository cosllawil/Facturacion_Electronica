function adjustmentForm() {
    return {
        loading: false,
        branch_id: '',
        branchOpen: false,
        type: 'Conteo Físico',
        type_description: 'Verificación de inventario físico',
        typeOpen: false,
        reason: '',
        notes: '',
        productSearch: '',
        searchResults: [],
        items: [],
        
        async init() {
            const urlParams = new URLSearchParams(window.location.search);
            const productId = urlParams.get('product_id');
            if (productId) {
                // Set default branch if none selected
                if (!this.branch_id) {
                    const firstBranchBtn = document.querySelector('[data-branch-id]');
                    if (firstBranchBtn) {
                        this.branch_id = firstBranchBtn.getAttribute('data-branch-id');
                    }
                }
                
                // Fetch product details by ID (using the search endpoint)
                try {
                    const response = await fetch('/Facturacion_Electronica/inventario/buscar-producto', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ search: productId, branch_id: this.branch_id })
                    });
                    const result = await response.json();
                    if (result.success && result.data.length > 0) {
                        const product = result.data.find(p => p.id == productId) || result.data[0];
                        this.addProduct(product);
                    }
                } catch (error) {
                    console.error('Error auto-loading product:', error);
                }
            }
        },

        async searchProducts() {
            if (this.productSearch.length < 2) {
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
                        search: this.productSearch,
                        branch_id: this.branch_id
                    })
                });
                const result = await response.json();
                if (result.success) this.searchResults = result.data;
            } catch (error) {
                console.error('Error al buscar productos:', error);
            }
        },

        playBeep() {
            try {
                const audioCtx = new(window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);

                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(2500, audioCtx.currentTime);
                gainNode.gain.setValueAtTime(0.05, audioCtx.currentTime); // Soft volume

                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);

                gainNode.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.1);

                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.1);
            } catch (e) {
                console.warn('Audio not supported or blocked:', e);
            }
        },

        addProduct(product) {
            if (!this.branch_id) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: '¡Atención!',
                    text: 'Primero debes seleccionar una sucursal',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                this.searchResults = [];
                this.productSearch = '';
                return;
            }
            if (this.items.find(item => item.product_id === product.id)) {
                window.PremiumAlert.fire({
                    icon: 'info',
                    title: 'Aviso',
                    text: 'El producto ya está en la lista',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                this.searchResults = [];
                this.productSearch = '';
                return;
            }

            // Play scanner sound
            this.playBeep();

            this.items.push({
                product_id: product.id,
                name: product.name,
                sku: product.sku,
                stock_system: product.stock || 0,
                stock_physical: product.stock || 0,
                difference: 0
            });
            this.searchResults = [];
            this.productSearch = '';
        },

        calculateDifference(item) {
            item.difference = item.stock_physical - item.stock_system;
        },

        removeItem(index) {
            this.items.splice(index, 1);
        },

        async saveAdjustment() {
            if (!this.branch_id || this.items.length === 0) return;
            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/inventario/ajustes/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        branch_id: this.branch_id,
                        type: this.type,
                        reason: this.reason,
                        notes: this.notes,
                        items: this.items
                    })
                });
                const result = await response.json();
                if (result.success) {
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: 'Ajuste aplicado correctamente',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    setTimeout(() => window.location.href = '/Facturacion_Electronica/inventario/ajustes', 1500);
                }
            } catch (error) {
                console.error('Error:', error);
            } finally {
                this.loading = false;
            }
        }
    }
}

// Global scope assignment
window.adjustmentForm = adjustmentForm;
