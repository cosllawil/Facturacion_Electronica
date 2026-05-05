document.addEventListener('alpine:init', () => {
    Alpine.data('productList', (initialData = {}) => ({
        showBarcodeModal: false,
        barcodeTab: 'barras',
        searchText: initialData.filters?.search || '',
        selectedCategory: initialData.filters?.category || 'Todas',
        format: 'A4 - 30 etiquetas',
        currentPage: initialData.pagination?.current_page || 1,
        totalPages: initialData.pagination?.total_pages || 1,
        loading: false,
        barcodeSearch: '',
        allProducts: initialData.allProducts || [],
        barcodeQuantities: {},

        init() {
            this.fetchResults(this.currentPage);
            // Initialize quantities to 1
            if (this.allProducts && Array.isArray(this.allProducts)) {
                this.allProducts.forEach(p => {
                    this.barcodeQuantities[p.id] = 1;
                });
            }
        },

        printBarcodes() {
            /* NEW PROFESSIONAL PRINT STRATEGY */
            const labels = [];
            const products = this.filteredBarcodeProducts;

            products.forEach(p => {
                const qty = this.barcodeQuantities[p.id] || 1;
                for (let i = 0; i < qty; i++) {
                    labels.push({
                        name: p.name,
                        sku: p.sku || 'SIN SKU',
                        barcode: p.barcode || p.sku || '00000000'
                    });
                }
            });

            if (labels.length === 0) {
                if (window.PremiumAlert) {
                    window.PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Aviso',
                        text: 'No hay etiquetas para imprimir.'
                    });
                }
                return;
            }

            if (window.PremiumAlert) {
                window.PremiumAlert.fire({
                    icon: 'success',
                    title: 'Preparando Impresión',
                    html: `Generando <b>${labels.length}</b> etiquetas en formato <b>${this.format}</b>...`,
                    confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido', 'check') : 'Entendido',
                    showCancelButton: true,
                    showConfirmButton: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.executePrint(labels);
                    }
                });
            } else {
                this.executePrint(labels);
            }
        },

        executePrint(labels) {
            this.loading = true;
            let iframe = document.getElementById('print-iframe');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'print-iframe';
                iframe.style.position = 'absolute';
                iframe.style.width = '0px';
                iframe.style.height = '0px';
                iframe.style.border = 'none';
                iframe.style.visibility = 'hidden';
                document.body.appendChild(iframe);
            }

            const doc = iframe.contentWindow.document;
            doc.open();
            doc.write('<html><head><title>Carga de Etiquetas</title>');
            doc.write('<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>');
            doc.write('<style>');
            doc.write('body { font-family: "Inter", sans-serif; margin: 0; padding: 10px; background: white; }');
            doc.write('.grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }');
            doc.write('.label { padding: 8px; border: 1px solid #f3f4f6; border-radius: 8px; text-align: center; page-break-inside: avoid; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 110px; background: white; }');
            doc.write('.name { font-size: 9px; font-weight: 900; color: #111; margin-bottom: 2px; text-transform: uppercase; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 24px; line-height: 12px; }');
            doc.write('.sku { font-size: 7px; color: #6b7280; font-weight: bold; margin-bottom: 4px; }');
            doc.write('.barcode-svg { width: 100%; max-width: 140px; height: auto; }');
            doc.write('@media print { body { padding: 0; } .grid { padding: 0.5cm; gap: 8px; } .label { border: 1px solid #eee; } * { -webkit-print-color-adjust: exact !important; } }');
            doc.write('@page { margin: 0; size: auto; }');
            doc.write('</style></head><body>');
            doc.write('<div class="grid">');

            labels.forEach((b, idx) => {
                doc.write(`<div class="label">
                    <div class="name">${b.name}</div>
                    <div class="sku">${b.sku}</div>
                    <svg id="bcode-${idx}" class="barcode-svg"></svg>
                </div>`);
            });

            doc.write('</div>');
            doc.write('<script>');
            doc.write('window.onload = function() {');
            labels.forEach((b, idx) => {
                doc.write(`try { 
                    JsBarcode("#bcode-${idx}", "${b.barcode}", {
                        format: "CODE128",
                        width: 1.5,
                        height: 40,
                        displayValue: true,
                        fontSize: 11,
                        fontOptions: "bold",
                        margin: 0
                    });
                } catch(e) { console.error(e); }`);
            });
            doc.write('setTimeout(() => { if(window.print) window.print(); window.parent.postMessage("done-printing", "*"); }, 1200);');
            doc.write('};');
            doc.write('<\/script></body></html>');
            doc.close();

            const donePrintingHandler = (event) => {
                if (event.data === "done-printing") {
                    this.loading = false;
                    window.removeEventListener("message", donePrintingHandler);
                }
            };
            window.addEventListener("message", donePrintingHandler);
        },

        async fetchResults(page = 1) {
            this.loading = true;
            this.currentPage = page;
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('page', page);
                url.searchParams.set('q', this.searchText);
                url.searchParams.set('category', this.selectedCategory);
                url.searchParams.set('ajax', '1');

                const response = await fetch(url);
                const html = await response.text();

                const container = document.getElementById('product-table-container');
                if (container) {
                    container.innerHTML = html;
                }

                const cleanUrl = new URL(window.location.href);
                cleanUrl.searchParams.set('page', page);
                cleanUrl.searchParams.set('q', this.searchText);
                cleanUrl.searchParams.set('category', this.selectedCategory);
                window.history.pushState({}, '', cleanUrl);
            } catch (error) {
                console.error('Error fetching products:', error);
            } finally {
                this.loading = false;
            }
        },

        get filteredBarcodeProducts() {
            if (!this.allProducts || !Array.isArray(this.allProducts)) return [];
            if (!this.barcodeSearch) return this.allProducts;
            const s = this.barcodeSearch.toLowerCase().trim();
            return this.allProducts.filter(p => {
                const name = (p.name || '').toLowerCase();
                const sku = (p.sku || '').toLowerCase();
                const barcode = (p.barcode || '').toLowerCase();
                return name.includes(s) || sku.includes(s) || barcode.includes(s);
            });
        },

        updateBarcodeQty(id, delta) {
            let current = this.barcodeQuantities[id] || 1;
            let next = current + delta;
            if (next < 1) next = 1;
            this.barcodeQuantities[id] = next;
            this.barcodeQuantities = {
                ...this.barcodeQuantities
            }; // Trigger reactivity
        },

        toggleStatus(id) {
            this.loading = true;
            fetch(`/Facturacion_Electronica/productos/estado/${id}`)
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        this.fetchResults(this.currentPage);
                    } else {
                        if (window.PremiumAlert) {
                            window.PremiumAlert.fire({
                                icon: 'error',
                                title: 'Error',
                                html: result.message,
                                confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Cerrar', 'exit') : 'Cerrar'
                            });
                        }
                    }
                })
                .catch(err => console.error(err))
                .finally(() => this.loading = false);
        },



        cloneProduct(id) {
            if (!window.PremiumAlert) return;
            window.PremiumAlert.fire({
                title: '¿Clonar producto?',
                html: 'Se creará una copia exacta de este producto con un nuevo SKU.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Sí, clonar', 'copy'),
                cancelButtonText: window.premiumCancelBtn('Cancelar')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.loading = true;
                    fetch(`/Facturacion_Electronica/productos/clonar/${id}`)
                        .then(res => res.json())
                        .then(res => {
                            this.loading = false;
                            if (res.success) {
                                window.PremiumAlert.fire({
                                    icon: 'success',
                                    title: '¡Clonado!',
                                    html: res.message,
                                    confirmButtonText: window.premiumConfirmBtn('Excelente', 'check')
                                }).then(() => {
                                    this.fetchResults(this.currentPage);
                                });
                            } else {
                                window.PremiumAlert.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    html: res.message,
                                    confirmButtonText: window.premiumConfirmBtn('Cerrar', 'exit')
                                });
                            }
                        })
                        .catch(err => {
                            this.loading = false;
                            console.error(err);
                        });
                }
            });
        },

        deleteProduct(id) {
            if (!window.PremiumAlert) return;
            window.PremiumAlert.fire({
                title: '¿Estás seguro?',
                html: 'Esta acción no se puede deshacer y eliminará permanentemente el producto.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Sí, eliminar', 'check'),
                cancelButtonText: window.premiumCancelBtn('Cancelar')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.loading = true;
                    fetch(`/Facturacion_Electronica/productos/eliminar/${id}`)
                        .then(res => res.json())
                        .then(res => {
                            this.loading = false;
                            if (res.success) {
                                window.PremiumAlert.fire({
                                    icon: 'success',
                                    title: '¡Eliminado!',
                                    html: res.message,
                                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                                }).then(() => {
                                    this.fetchResults(this.currentPage);
                                });
                            } else {
                                window.PremiumAlert.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    html: res.message,
                                    confirmButtonText: window.premiumConfirmBtn('Cerrar', 'exit')
                                });
                            }
                        })
                        .catch(err => {
                            this.loading = false;
                            console.error(err);
                        });
                }
            });
        }
    }));
});
