/**
 * POS Component V2
 * Centralized logic for the Point of Sale system.
 * Uses Alpine.js for state management and modern aesthetics.
 */

document.addEventListener('alpine:init', () => {
    console.log('[POS] Alpine.js initialization starting...');

    Alpine.data('posComponent', (options = {}) => ({
        // --- State ---
        searchTerm: '',
        selectedCategory: 'Todos',
        categories: options.categories || [],
        products: options.products || [],
        cart: [],
        loading: false,
        igv_rate: 0.18,

        // Customer Logic
        customer: null,
        customerSearchTerm: '',
        customerSearchLoading: false,
        customerSearchResults: [],
        
        // UI Statess
        showCustomerModal: false,
        showPaymentModal: false,
        showSuccessModal: false,
        voucherType: 'BOLETA',
        payment: {
            method: 'EFECTIVO',
            received: 0,
            customer_id: null
        },
        lastSale: null,

        // --- Lifecycle ---
        init() {
            console.log('[POS] Component initialized and ready');
            window.posApp = this; // Global bridge for legacy JS
            this.customerSearchLoading = false;
        },

        // --- Getters ---
        get filteredProducts() {
            const term = this.searchTerm.toLowerCase().trim();
            return this.products.filter(p => {
                const matchesSearch = !term || 
                                     p.name.toLowerCase().includes(term) || 
                                     p.sku?.toLowerCase().includes(term) ||
                                     p.barcode?.toLowerCase().includes(term);
                const matchesCategory = this.selectedCategory === 'Todos' || p.category_name === this.selectedCategory;
                return matchesSearch && matchesCategory;
            });
        },

        get subtotal() {
            return this.total / (1 + this.igv_rate);
        },

        get igv() {
            return this.total - this.subtotal;
        },

        get total() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        // --- Actions ---
        addToCart(product) {
            const existing = this.cart.find(i => i.id === product.id);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: parseFloat(product.sale_price || product.price),
                    sku: product.sku,
                    qty: 1
                });
            }
            this.playFeedbackSound();
        },

        updateQty(id, delta) {
            const item = this.cart.find(i => i.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) this.removeItem(id);
            }
        },

        removeItem(id) {
            this.cart = this.cart.filter(i => i.id !== id);
        },

        emptyCart() {
            this.cart = [];
        },

        playFeedbackSound() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (audioCtx.state === 'suspended') audioCtx.resume();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(2500, audioCtx.currentTime); 
                gainNode.gain.setValueAtTime(0.05, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.1); 
                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.1);
            } catch (e) { console.warn('Audio feedback failed'); }
        },

        // --- Customer Operations ---
        async searchCustomers() {
            const term = this.customerSearchTerm.trim();
            console.log('[POS Search] Query:', term);

            if (term.length < 3) {
                this.customerSearchResults = [];
                this.customerSearchLoading = false;
                return;
            }

            this.customerSearchLoading = true;

            try {
                const baseUrl = options.baseUrl || '/Facturacion_Electronica';
                const url = `${baseUrl}/clientes/buscar-ajax?q=${encodeURIComponent(term)}`;
                const response = await fetch(url);
                const data = await response.json();
                
                console.log('[POS Search] Results found:', data.length);
                this.customerSearchResults = Array.isArray(data) ? data : [];
            } catch (err) {
                console.error('[POS Search] Error fetching:', err);
                this.customerSearchResults = [];
            } finally {
                this.customerSearchLoading = false;
            }
        },

        selectCustomer(c) {
            console.log('[POS] Selecting customer:', c.name);
            this.customer = c;
            this.payment.customer_id = c.id;
            this.showCustomerModal = false;
            // Clean up search state
            this.customerSearchTerm = '';
            this.customerSearchResults = [];
            this.customerSearchLoading = false;
        },

        removeCustomer() {
            this.customer = null;
            this.payment.customer_id = null;
        },

        getInitials(name) {
            if (!name) return '?';
            const parts = name.trim().split(/\s+/);
            if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
        },

        // --- Sale Processing ---
        async processSale() {
            if (this.cart.length === 0) return;
            
            this.loading = true;
            try {
                const baseUrl = options.baseUrl || '/Facturacion_Electronica';
                const payload = {
                    customer_id: this.payment.customer_id,
                    total: this.total,
                    items: this.cart,
                    voucher_type: this.voucherType,
                    payment_method: this.payment.method,
                    amount_received: this.payment.received
                };

                const response = await fetch(`${baseUrl}/pos/store-sale`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const res = await response.json();
                if (res.success) {
                    this.lastSale = {
                        number: res.voucher_number || 'TRX-DEFAULT',
                        total: this.total
                    };
                    this.showPaymentModal = false;
                    this.showSuccessModal = true;
                } else {
                    throw new Error(res.message || 'Error desconocido');
                }
            } catch (err) {
                console.error('[POS] Sale error:', err);
                if (typeof PremiumAlert !== 'undefined') {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error de Venta',
                        html: err.message,
                        confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                    });
                } else {
                    alert('Error: ' + err.message);
                }
            } finally {
                this.loading = false;
            }
        },

        resetPOS() {
            this.emptyCart();
            this.showSuccessModal = false;
            this.payment.received = 0;
            this.payment.customer_id = null;
            this.removeCustomer();
        }
    }));
});

// --- Legacy Bridge for HTML buttons ---
window.openCustomerModal = function() {
    if (window.posApp) {
        window.posApp.showCustomerModal = true;
        window.posApp.customerSearchLoading = false;
        window.posApp.customerSearchTerm = '';
    }
}

window.closeCustomerModal = function() {
    if (window.posApp) window.posApp.showCustomerModal = false;
}

window.openCreateCustomerModal = function() {
    // Optional: Switch to creation UI or redirect
    if (typeof PremiumAlert !== 'undefined') {
        PremiumAlert.fire({
            icon: 'info',
            title: 'Registro de Cliente',
            html: 'Redirigiendo al formulario de clientes...',
            timer: 2000,
            showConfirmButton: false,
            timerProgressBar: true
        });
    }
}

// Global Keys
window.addEventListener('keydown', (e) => {
    if (!window.posApp) return;

    if (e.key === 'F4') {
        e.preventDefault();
        if (window.posApp.cart.length > 0) window.posApp.showPaymentModal = true;
    }
    if (e.key === 'Escape') {
        window.posApp.showPaymentModal = false;
        window.posApp.showCustomerModal = false;
        window.posApp.showSuccessModal = false;
    }
});
