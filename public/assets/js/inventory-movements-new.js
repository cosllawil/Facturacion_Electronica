// ===== SCANNER MODAL - JS Controller =====
window.scannerModal = {
    html5QrCode: null,
    open() {
        const modal = document.getElementById('scanner-modal');
        if (!modal) return;
        
        // Mover el modal al body para evitar recortes del stacking context (header/sidebar)
        if (modal.parentNode !== document.body) {
            document.body.appendChild(modal);
        }

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        this.showState('loading');
        setTimeout(() => this.startCamera(), 400);
    },
    showState(state) {
        const loading = document.getElementById('scanner-loading');
        const overlay = document.getElementById('scanner-overlay');
        const error = document.getElementById('scanner-error');
        if (loading) loading.style.display = (state === 'loading') ? 'flex' : 'none';
        if (overlay) overlay.style.display = (state === 'active') ? 'block' : 'none';
        if (error) error.style.display = (state === 'error') ? 'flex' : 'none';
    },
    close() {
        this.stopCamera();
        const modal = document.getElementById('scanner-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }
    },
    async startCamera() {
        if (typeof Html5Qrcode === 'undefined') {
            setTimeout(() => this.startCamera(), 500);
            return;
        }
        try {
            this.html5QrCode = new Html5Qrcode("scanner-container");
            await this.html5QrCode.start({ facingMode: "environment" }, { fps: 20, qrbox: 250 },
                (decodedText) => {
                    const cleanText = decodedText.trim();
                    this.close();
                    if (window.nuevoMovimientoComponent) {
                        window.nuevoMovimientoComponent.playBeep();
                        window.nuevoMovimientoComponent.productQuery = cleanText;
                        window.nuevoMovimientoComponent.onSearchInput();
                    }
                },
                (errorMessage) => {}
            );
            this.showState('active');
        } catch (err) {
            console.error('Camera error:', err);
            this.showState('error');
        }
    },
    async stopCamera() {
        if (this.html5QrCode) {
            try {
                await this.html5QrCode.stop();
                this.html5QrCode = null;
            } catch (e) {}
        }
    }
};

window.forceModalOpen = () => window.scannerModal.open();
window.forceModalClose = () => window.scannerModal.close();

// ===== ALPINE COMPONENT - GLOBAL FUNCTION PATTERN (V2/V3 compatible) =====
window.nuevoMovimiento = function(options = {}) {
    console.log('🚀 NuevoMovimiento v1.1.7: Iniciando...');
    
    const component = {
        searching: false,
        submitting: false,
        productQuery: '',
        showDropdown: false,
        openBranch: false,
        openReason: false,
        results: [],
        
        // Datos del servidor
        branches: options.branches || [],
        reasons: options.reasons || [],
        userBranchId: options.userBranchId || null,

        form: {
            type: 'IN',
            branch_id: options.userBranchId || (options.branches && options.branches.length > 0 ? options.branches[0].id : null),
            reason_id: null,
            reason_description: '',
            notes: '',
            quantity: 1,
            unit_cost: 0,
            selected_product: null
        },

        init() {
            console.log('✅ Componente init() v1.1.6 ejecutado');
            
            // Inicializar sucursal si no est definida
            if (!this.form.branch_id && this.branches.length > 0) {
                this.form.branch_id = this.branches[0].id;
            }

            // Inicializar motivo segn el tipo
            this.updateReasons(this.form.type);

            // Watcher para el tipo (Entrada/Salida)
            this.$watch('form.type', (value) => {
                console.log('🔄 Tipo cambiado a:', value);
                this.updateReasons(value);
            });
            window.nuevoMovimientoComponent = this;
        },

        playBeep() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(2500, audioCtx.currentTime);
                gainNode.gain.setValueAtTime(0.05, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.1);
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.1);
            } catch (e) {
                console.warn('Audio not supported:', e);
            }
        },

        openScanner() {
            if (window.scannerModal) {
                window.scannerModal.open();
            }
        },

        removeProduct() {
            console.log('🔄 Removiendo producto seleccionado');
            this.form.selected_product = null;
            this.form.quantity = 1;
            this.productQuery = '';
            this.results = [];
            this.showDropdown = false;
        },

        updateReasons(type) {
            const newReasons = this.reasons.filter(r => r.type === type);
            if (newReasons.length > 0) {
                // Si el motivo actual no pertenece al nuevo tipo, resetear al primero
                const currentReason = this.reasons.find(r => r.id == this.form.reason_id);
                if (!currentReason || currentReason.type !== type) {
                    this.form.reason_id = newReasons[0].id;
                }
            }
        },

        get filteredReasons() {
            return this.reasons.filter(r => r.type === this.form.type);
        },

        calculateProjection() {
            if (!this.form.selected_product) return 0;
            const currentStock = parseFloat(this.form.selected_product.stock) || 0;
            const qty = parseFloat(this.form.quantity) || 0;
            
            if (this.form.type === 'IN') {
                return currentStock + qty;
            } else {
                return Math.max(0, currentStock - qty);
            }
        },

        async onSearchInput() {
            const query = String(this.productQuery).trim();
            if (query.length < 1) {
                this.results = [];
                this.showDropdown = false;
                return;
            }

            this.searching = true;
            try {
                const res = await fetch('/Facturacion_Electronica/inventario/buscar-producto', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        q: query, 
                        branch_id: this.form.branch_id 
                    })
                });
                
                if (!res.ok) throw new Error('Servidor no respondió correctamente');
                
                const data = await res.json();
                
                if (!data.success) {
                    console.warn('Búsqueda fallida:', data.message);
                    this.results = [];
                } else {
                    this.results = Array.isArray(data.data) ? data.data : [];
                }
                
                // Búsqueda exacta (barcode o SKU)
                const queryLower = query.toLowerCase();
                const exactMatch = this.results.find(r => 
                    (r.barcode && String(r.barcode).toLowerCase() === queryLower) ||
                    (r.sku && String(r.sku).toLowerCase() === queryLower)
                );

                if (exactMatch) {
                    this.selectProduct(exactMatch);
                } else {
                    this.showDropdown = this.results.length > 0;
                }
            } catch (e) {
                console.error('Error buscando producto:', e);
                this.results = [];
                this.showDropdown = false;
            } finally {
                this.searching = false;
            }
        },

        selectFirstResult() {
            if (this.results.length > 0) {
                this.selectProduct(this.results[0]);
            }
        },

        selectProduct(product) {
            console.log('📦 Producto seleccionado:', product);
            this.playBeep();
            this.form.selected_product = product;
            this.form.quantity = 1;
            this.productQuery = product.name;
            this.showDropdown = false;
            this.results = [];
            
            this.$nextTick(() => {
                const qtyInput = document.getElementById('quantity-input');
                if (qtyInput) qtyInput.focus();
            });
        },

        isValid() {
            return this.form.selected_product && 
                   this.form.branch_id && 
                   this.form.reason_id && 
                   this.form.quantity > 0;
        },

        async submit() {
            if (!this.isValid()) {
                return window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Faltan datos',
                    text: 'Por favor complete todos los campos obligatorios.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
            }

            this.submitting = true;
            try {
                const res = await fetch('/Facturacion_Electronica/inventario/movimientos/guardar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        product_id: this.form.selected_product.id,
                        qty: this.form.quantity,
                        type: this.form.type,
                        branch_id: this.form.branch_id,
                        reason: this.reasons.find(r => r.id == this.form.reason_id)?.name || '',
                        reason_description: this.form.reason_description,
                        notes: this.form.notes,
                        unit_cost: this.form.unit_cost
                    })
                });
                
                const json = await res.json();
                
                if (json.success) {
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: 'Movimiento Registrado!',
                        text: json.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        window.location.href = '/Facturacion_Electronica/inventario/movimientos';
                    }, 2000);
                } else {
                    throw new Error(json.message);
                }
            } catch (e) {
                window.PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error al registrar',
                    text: e.message || 'Error de conexin con el servidor',
                    confirmButtonText: window.premiumConfirmBtn('Cerrar', 'xmark')
                });
            } finally {
                this.submitting = false;
            }
        }
    };
    return component;
};

// Global scope assignment
window.nuevoMovimiento = window.nuevoMovimiento;
