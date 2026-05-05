document.addEventListener('alpine:init', () => {
    Alpine.data('searchableSelect', (options = [], placeholder = 'Seleccionar...') => ({
        open: false,
        search: '',
        selectedId: '',
        selectedName: placeholder,
        options: options,
        get filteredOptions() {
            if (this.search === '') return this.options;
            return this.options.filter(opt => 
                opt.name.toLowerCase().includes(this.search.toLowerCase())
            );
        },
        select(option) {
            this.selectedId = option.id;
            this.selectedName = option.name;
            this.open = false;
            this.search = '';
        }
    }));

    Alpine.data('posComponent', (options = {}) => ({
        cart: [],
        categories: options.categories || [],
        products: options.products || [],
        searchTerm: '',
        selectedCategory: 'Todos',
        igv_rate: 0.18,
        loading: false,
        showPaymentModal: false,
        branch: options.branch || 'Principal',
        user_name: options.user_name || 'Vendedor',
        company: options.company || {
            name: 'Mi Negocio',
            ruc: '00000000000',
            address: 'Calle Principal 123'
        },
        payment: window.posPaymentInitialState || {
            method: 'EFECTIVO',
            received: 0,
            change: 0,
            customer_id: null,
            sendEmail: false,
            sendWhatsapp: false
        },
        voucherType: 'BOLETA',
        showSuccessModal: false,
        whatsappPhone: '',
        lastSale: null,
        customer: null,
        customerSearchTerm: '',
        customerSearchResults: [],
        customerSearchLoading: false,
        showQuickAddModal: false,
        lastAddedProduct: null,

        async searchCustomers() {
            const term = (this.customerSearchTerm || '').trim();
            console.log('--- BUSCANDO CLIENTE ---');
            console.log('Término:', term);

            if (term.length < 2) {
                console.log('Término muy corto.');
                this.customerSearchResults = [];
                return;
            }

            this.customerSearchLoading = true;
            try {
                // Clean baseUrl to avoid double slashes
                let baseUrl = (window.BASE_URL || '/Facturacion_Electronica').replace(/\/+$/, '');
                const url = `${baseUrl}/clientes/buscar-local-ajax?q=${encodeURIComponent(term)}`;
                console.log('--- FETCH ATTEMPT ---');
                console.log('Final URL:', url);

                const response = await fetch(url);
                console.log('Response status:', response.status);

                if (!response.ok) {
                    throw new Error(`HTTP Error: ${response.status}`);
                }

                const result = await response.json();
                console.log('Search Results:', result);

                if (result.success) {
                    this.customerSearchResults = result.data || [];
                    console.log('Found:', this.customerSearchResults.length);
                } else {
                    console.error('Search failed:', result.message);
                }
            } catch (error) {
                console.error('Customer Search CRITICAL Error:', error);
                // Try to alert the error but don't break the app
                try {
                    if (window.PremiumAlert) {
                        PremiumAlert.fire({ icon: 'error', title: 'Error de Búsqueda', text: error.message });
                    }
                } catch (e) { }
            } finally {
                this.customerSearchLoading = false;
            }
        },

        selectFoundCustomer(c) {
            this.selectCustomer(c);
            this.customerSearchTerm = '';
            this.customerSearchResults = [];
            closeCustomerModal();
        },

        init() {
            window.posApp = this;
        },

        selectCustomer(c) {
            this.customer = c;
            this.payment.customer_id = c.id;
        },

        removeCustomer() {
            this.customer = null;
            this.payment.customer_id = null;
        },


        get filteredProducts() {
            return this.products.filter(p => {
                const matchesSearch = p.name.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                    p.sku?.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                    p.barcode?.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                    p.id?.toString().includes(this.searchTerm);
                const matchesCategory = this.selectedCategory === 'Todos' || p.category_name === this.selectedCategory;
                return matchesSearch && matchesCategory;
            });
        },

        get subtotal() {
            const total = this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            return total / (1 + this.igv_rate);
        },

        get igv() {
            const total = this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            return total - this.subtotal;
        },

        get total() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        playScannerSound() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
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
            } catch (e) {
                console.log('Audio error:', e);
            }
        },

        addToCart(product) {
            if (product.stock <= 0) {
                try {
                    if (window.PremiumAlert) {
                        PremiumAlert.fire({
                            icon: 'warning',
                            title: 'Producto Agotado',
                            text: `"${product.name}" no cuenta con unidades disponibles en este momento.`,
                            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                        });
                    }
                } catch (e) { }
                return false;
            }

            this.playScannerSound(); // Play sound on addition
            const existing = this.cart.find(i => i.id === product.id);
            if (existing) {
                const productData = this.products.find(p => p.id === product.id);
                if (productData && existing.qty < productData.stock) {
                    existing.qty++;
                } else {
                    try {
                        if (window.PremiumAlert) {
                            PremiumAlert.fire('Límite de Stock', `No es posible agregar más unidades de <b>${product.name}</b>. Stock disponible: ${productData.stock}`, 'warning');
                        }
                    } catch (e) { }
                }
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: parseFloat(product.sale_price || product.price),
                    sku: product.sku,
                    qty: 1
                });
            }
            return true;
        },

        updateQty(id, delta) {
            const item = this.cart.find(i => i.id === id);
            if (item) {
                if (delta > 0) {
                    const product = this.products.find(p => p.id === id);
                    if (product && item.qty >= product.stock) {
                        PremiumAlert.fire('Límite de Stock', `No es posible agregar más unidades de <b>${item.name}</b>. Stock disponible: ${product.stock}`, 'warning');
                        return;
                    }
                }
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

        async processSale() {
            if (this.payment.received < this.total && this.payment.method === 'EFECTIVO') {
                PremiumAlert.fire('Error', 'Monto insuficiente', 'error');
                return;
            }

            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/pos/guardar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        items: this.cart,
                        total: this.total,
                        customer_id: this.payment.customer_id,
                        payment_method: this.payment.method,
                        payment_method_id: {
                            'EFECTIVO': 1,
                            'YAPE': 2,
                            'PLIN': 3,
                            'TRANSFERENCIA': 4,
                            'TARJETA': 5
                        }[this.payment.method] || 1,
                        voucher_type: this.voucherType,
                        send_email: this.payment.sendEmail,
                        send_whatsapp: this.payment.sendWhatsapp
                    })
                });

                const result = await response.json();
                if (result.success) {
                    this.lastSale = {
                        number: result.voucher_number,
                        total: this.total
                    };
                    this.showSuccessModal = true;
                    this.showPaymentModal = false;
                } else {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        html: result.message,
                        confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                    });
                }
            } catch (error) {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error',
                    html: 'No se pudo conectar con el servidor',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
            } finally {
                this.loading = false;
            }
        },

        sendWhatsApp() {
            if (!this.whatsappPhone || this.whatsappPhone.trim().length < 9) {
                PremiumAlert.fire('Error', 'Ingrese un número de WhatsApp válido', 'warning');
                return;
            }

            const phone = this.whatsappPhone.trim();
            const number = this.lastSale ? this.lastSale.number : 'Desconocido';
            const total = this.lastSale ? this.lastSale.total.toFixed(2) : '0.00';
            const text = encodeURIComponent(`Hola, somos tu tienda de confianza! ✅\nTu compra ha sido registrada con éxito.\n*Ticket:* ${number}\n*Total pagado:* S/ ${total}\n\nGracias por su preferencia! 🛍️`);

            const url = `https://api.whatsapp.com/send?phone=51${phone}&text=${text}`;
            window.open(url, '_blank');
        },

        numberToWords(num) {
            const units = ['', 'UN', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
            const tens = ['', 'DIEZ', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
            const teens = ['DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISEIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE'];
            const hundreds = ['', 'CIEN', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];

            function convert_group(n) {
                let output = '';
                if (n === 100) return 'CIENTO ';
                if (n > 100) output += (n < 200 ? 'CIENTO ' : hundreds[Math.floor(n / 100)] + ' ');
                n %= 100;
                if (n >= 10 && n <= 19) output += teens[n - 10] + ' ';
                else {
                    if (n >= 20) {
                        output += tens[Math.floor(n / 10)] + ' ';
                        if (n % 10 > 0) output += 'Y ' + units[n % 10] + ' ';
                    } else if (n > 0) {
                        output += units[n] + ' ';
                    }
                }
                return output;
            }

            if (num === 0) return 'CERO';

            let integer = Math.floor(num);
            let decimals = Math.round((num - integer) * 100);

            let res = '';
            if (integer >= 1000) {
                let thousands = Math.floor(integer / 1000);
                res += (thousands === 1 ? 'MIL ' : convert_group(thousands) + 'MIL ');
                integer %= 1000;
            }
            res += convert_group(integer);

            return `SON: ${res.trim()} CON ${decimals.toString().padStart(2, '0')}/100 SOLES`;
        },

        getFormattedDate() {
            const months = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            const now = new Date();
            const day = now.getDate().toString().padStart(2, '0');
            const month = months[now.getMonth()];
            const year = now.getFullYear();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            return `${day} de ${month} de ${year}, ${hours}:${minutes}`;
        },

        printTicket(format) {
            if (!this.lastSale) return;

            const company = this.company;
            const branch = this.branch;
            const user = this.user_name;
            const dateStr = this.getFormattedDate();
            const words = this.numberToWords(this.lastSale.total);
            const subtotal = (this.lastSale.total / 1.18).toFixed(2);
            const igv = (this.lastSale.total - subtotal).toFixed(2);
            const total = this.lastSale.total.toFixed(2);

            let content = '';

            if (format === 'A4') {
                let itemsTr = '';
                this.cart.forEach(item => {
                    itemsTr += `
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #f3f4f6;">${item.name}</td>
                            <td style="padding: 10px; border-bottom: 1px solid #f3f4f6; text-align: center;">${item.qty}</td>
                            <td style="padding: 10px; border-bottom: 1px solid #f3f4f6; text-align: right;">S/ ${item.price.toFixed(2)}</td>
                            <td style="padding: 10px; border-bottom: 1px solid #f3f4f6; text-align: right;">S/ ${(item.price * item.qty).toFixed(2)}</td>
                        </tr>
                    `;
                });

                content = `
                <html>
                <head>
                    <title>Nota de Venta ${this.lastSale.number}</title>
                    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
                    <style>
                        @page { size: A4; margin: 0; }
                        body { font-family: 'Inter', sans-serif; padding: 40px; color: #1f2937; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .bg-light-blue { background-color: #f1f5f9 !important; }
                        .text-contrast { color: #0f172a !important; }
                    </style>
                </head>
                <body>
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <h1 class="text-3xl font-black uppercase text-gray-900 tracking-tighter">${company.name}</h1>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">${branch}</p>
                        </div>
                        <div class="border-[3px] border-gray-900 rounded-2xl p-6 text-center min-w-[280px] bg-white shadow-sm">
                            <h2 class="text-lg font-black tracking-[0.2em] text-gray-900 mb-1">NOTA DE VENTA</h2>
                            <p class="text-2xl font-black text-gray-900">${this.lastSale.number}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="bg-light-blue rounded-xl p-4 border border-gray-100">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] block mb-1">Fecha de emisión</span>
                            <span class="text-base font-bold text-contrast">${dateStr}</span>
                        </div>
                        <div class="bg-light-blue rounded-xl p-4 border border-gray-100">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] block mb-1">Vendedor</span>
                            <span class="text-base font-bold text-contrast">${user}</span>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-gray-200 mb-8">
                        <table class="w-full text-sm">
                            <thead class="bg-light-blue uppercase text-[10px] font-black text-gray-600 tracking-[0.2em] border-b border-gray-200">
                                <tr>
                                    <th class="text-left p-4">Descripción</th>
                                    <th class="text-center p-4">Cantidad</th>
                                    <th class="text-right p-4">Valor Unit.</th>
                                    <th class="text-right p-4">Importe</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">${itemsTr}</tbody>
                        </table>
                    </div>

                    <div class="flex justify-end mb-8">
                      <div class="w-72 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 font-bold uppercase tracking-widest text-[10px]">Op. Gravada:</span>
                            <span class="font-bold text-gray-900">S/ ${subtotal}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 font-bold uppercase tracking-widest text-[10px]">IGV (18%):</span>
                            <span class="font-bold text-gray-900">S/ ${igv}</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t-2 border-gray-900">
                            <span class="text-sm font-black uppercase tracking-widest text-gray-900">TOTAL A PAGAR:</span>
                            <span class="text-2xl font-black text-gray-900">S/ ${total}</span>
                        </div>
                      </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="bg-light-blue rounded-xl p-4 border border-gray-100">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] block mb-1">Forma de pago</span>
                            <span class="text-base font-bold text-contrast capitalize">${this.payment.method.toLowerCase()}</span>
                        </div>
                        <div class="bg-light-blue rounded-xl p-4 border border-gray-100">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] block mb-1">Monto recibido</span>
                            <span class="text-base font-bold text-contrast">S/ ${total}</span>
                        </div>
                    </div>

                    <div class="bg-light-blue rounded-xl p-4 border border-gray-100 mb-8">
                        <span class="text-[11px] font-black text-gray-900 uppercase tracking-tight">${words}</span>
                    </div>

                    <div class="text-center pt-8 mt-12 border-t border-dashed border-gray-200">
                        <p class="text-gray-400 text-sm font-bold uppercase tracking-[0.3em] mb-1">¡Gracias por su compra!</p>
                        <p class="text-[10px] text-gray-300 font-medium">Este documento no es un comprobante de pago válido para efectos tributarios.</p>
                    </div>

                    <script>window.onload = function() { window.print(); window.close(); }</script>
                </body>
                </html>`;
            } else if (format === '80mm') {
                let itemsHtml = '';
                this.cart.forEach(item => {
                    itemsHtml += `
                        <div style="display: flex; gap: 5px; font-size: 11px; margin-bottom: 2px;">
                            <div style="flex: 1;">${item.name}</div>
                            <div style="width: 25px; text-align: center;">${item.qty}</div>
                            <div style="width: 50px; text-align: right;">${item.price.toFixed(2)}</div>
                            <div style="width: 50px; text-align: right;">${(item.price * item.qty).toFixed(2)}</div>
                        </div>
                    `;
                });

                content = `
                <html>
                <head>
                    <style>
                        body { font-family: 'Courier New', monospace; margin: 0; padding: 10px; width: 80mm; color: #000; }
                        .center { text-align: center; }
                        .dashed { border-bottom: 1px dashed #000; margin: 5px 0; }
                        .title { font-weight: bold; font-size: 14px; }
                        .text-xs { font-size: 10px; }
                        .text-sm { font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class="center title uppercase">${company.name}</div>
                    <div class="center text-xs">${branch}</div>
                    <div class="dashed"></div>
                    <div class="center font-bold">NOTA DE VENTA</div>
                    <div class="center font-bold">${this.lastSale.number}</div>
                    <div class="center text-xs">${dateStr}</div>
                    <div class="dashed"></div>
                    <div style="display: flex; gap: 5px; font-size: 10px; font-weight: bold; margin-bottom: 5px;">
                        <div style="flex: 1;">Descripción</div>
                        <div style="width: 25px; text-align: center;">Cant</div>
                        <div style="width: 50px; text-align: right;">P.U.</div>
                        <div style="width: 50px; text-align: right;">Subt.</div>
                    </div>
                    ${itemsHtml}
                    <div class="dashed"></div>
                    <div style="text-align: right; font-size: 11px;">
                        <div>Op. Gravada: S/ ${subtotal}</div>
                        <div>IGV (18%): S/ ${igv}</div>
                        <div style="font-size: 14px; font-weight: bold; margin-top: 5px;">IMPORTE TOTAL: S/ ${total}</div>
                    </div>
                    <div class="dashed"></div>
                    <div class="text-xs">Método de pago: <span style="float: right;">${this.payment.method.toLowerCase()}</span></div>
                    <div class="text-xs">Recibido: <span style="float: right;">S/ ${total}</span></div>
                    <div class="dashed"></div>
                    <div class="text-[9px] uppercase font-bold">${words}</div>
                    <div class="dashed"></div>
                    <div class="center text-xs mt-4">Atendido por: ${user}</div>
                    <div class="center text-sm font-bold mt-2">¡Gracias por su compra!</div>
                    <div class="center text-xs">Vuelva pronto</div>
                    <script>window.onload = function() { window.print(); window.close(); }</script>
                </body>
                </html>`;
            } else if (format === '58mm') {
                let itemsHtml = '';
                this.cart.forEach(item => {
                    itemsHtml += `
                        <div style="display: flex; gap: 4px; font-size: 10px; margin-bottom: 2px;">
                            <div style="flex: 1;">${item.name}</div>
                            <div style="width: 20px; text-align: center;">${item.qty}</div>
                            <div style="width: 45px; text-align: right;">${(item.price * item.qty).toFixed(2)}</div>
                        </div>
                    `;
                });

                content = `
                <html>
                <head>
                    <style>
                        body { font-family: 'Courier New', monospace; margin: 0; padding: 5px; width: 58mm; color: #000; }
                        .center { text-align: center; }
                        .dashed { border-bottom: 1px dashed #000; margin: 3px 0; }
                        .title { font-weight: bold; font-size: 12px; }
                        .text-xs { font-size: 9px; }
                    </style>
                </head>
                <body>
                    <div class="center title uppercase">${company.name}</div>
                    <div class="dashed"></div>
                    <div class="center font-bold text-xs uppercase">NOTA DE VENTA</div>
                    <div class="center font-bold text-xs">${this.lastSale.number}</div>
                    <div class="center text-xs">${dateStr}</div>
                    <div class="dashed"></div>
                    <div style="display: flex; border-bottom: 1px dashed #000; font-size: 9px; font-weight: bold; margin-bottom: 3px; padding-bottom: 2px;">
                        <span style="flex: 1;">Desc.</span>
                        <span style="width: 20px; text-align: center;">Cnt</span>
                        <span style="width: 45px; text-align: right;">Tot.</span>
                    </div>
                    ${itemsHtml}
                    <div class="dashed"></div>
                    <div style="text-align: right; font-size: 9px;">
                        <div>Op. Gravada: S/ ${subtotal}</div>
                        <div>IGV (18%): S/ ${igv}</div>
                        <div style="font-size: 12px; font-weight: bold;">TOTAL: S/ ${total}</div>
                    </div>
                    <div class="dashed"></div>
                    <div class="text-xs">Pago: <span style="float: right;">${this.payment.method.toLowerCase()}</span></div>
                    <div class="dashed"></div>
                    <div style="font-size: 8px; font-weight: bold; text-align: center;">${words}</div>
                    <div class="dashed"></div>
                    <div class="center text-xs mt-2">¡Gracias!</div>
                    <script>window.onload = function() { window.print(); window.close(); }</script>
                </body>
                </html>`;
            }

            const printWin = window.open('', '_blank');
            if (printWin) {
                printWin.document.open();
                printWin.document.write(content);
                printWin.document.close();
            }
        },

        resetPOS() {
            this.emptyCart();
            this.whatsappPhone = '';
            this.showSuccessModal = false;
            this.payment.received = 0;
            this.payment.customer_id = null;
            window.location.reload();
        }
    }));
});

/**
 * Save new customer from the creation modal
 * Global scope to avoid Alpine scoping issues in modals
 */
async function saveNewCustomer() {
    if (!window.posApp) {
        console.error('POS App not initialized');
        return;
    }

    let type = 'DNI';
    const typeRadios = document.getElementsByName('cust_type');
    for (const radio of typeRadios) {
        if (radio.checked) {
            type = radio.value;
            break;
        }
    }

    const document_number = type === 'DNI' ?
        document.getElementById('cust-dni').value.trim() :
        document.getElementById('cust-ruc').value.trim();

    let name = '';
    if (type === 'DNI') {
        const nombres = document.getElementById('cust-name').value.trim();
        const apellidos = document.getElementById('cust-lastname').value.trim();
        name = `${nombres} ${apellidos}`.trim();
    } else {
        name = document.getElementById('cust-business').value.trim();
    }

    const data = {
        type,
        document_number,
        name: name.toUpperCase(),
        email: (document.getElementById('cust-email') ? document.getElementById('cust-email').value.trim() : ''),
        phone: (document.getElementById('cust-phone') ? document.getElementById('cust-phone').value.trim() : ''),
        address: (document.getElementById('cust-address') ? document.getElementById('cust-address').value.trim() : '')
    };

    if (!document_number) {
        const msg = type === 'DNI' ? 'Ingrese numero de DNI' : 'Ingrese numero de RUC';
        return PremiumAlert.fire('Atención', msg, 'warning');
    }

    if (!name) {
        const msg = type === 'DNI' ? 'Ingrese nombre y apellido' : 'Ingrese razón social';
        return PremiumAlert.fire('Atención', msg, 'warning');
    }

    const btn = document.getElementById('btn-add-customer');
    const originalText = btn.innerText;
    btn.disabled = true;
    btn.innerText = 'GUARDANDO...';

    try {
        const response = await fetch('/Facturacion_Electronica/clientes/guardar-ajax', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        if (!response.ok) {
            throw new Error(`Server returned ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            window.posApp.selectCustomer(result.data);
            closeCreateCustomerModal();
        } else {
            PremiumAlert.fire('Error', result.message, 'error');
        }
    } catch (error) {
        console.error('Save customer error:', error);
        PremiumAlert.fire('Error', 'No se pudo conectar con el servidor', 'error');
    } finally {
        btn.disabled = false;
        btn.innerText = originalText;
    }
}

// Global Helpers
window.addEventListener('keydown', (e) => {
    // Access Alpine data from outside (Alpine 3 compatible)
    const appEl = document.getElementById('pos-app');
    if (!appEl || !window.Alpine) return;
    const posApp = window.posApp || Alpine.$data(appEl);

    if (e.key === 'F4') {
        e.preventDefault();
        if (posApp.cart.length > 0) posApp.showPaymentModal = true;
    }
    if (e.key === 'Escape') {
        posApp.showPaymentModal = false;
    }
});

/**
 * Abre el modal del escáner (a petición del usuario integrando con openCustomerModal)
 */
function openCustomerModal() {
    console.log('[DEBUG] openCustomerModal clicado, llamando a openScanner()');
    openScanner();
}



/**
 * Abre el modal de selección de clientes (renombrado para evitar conflicto)
 */
function openCustomerSelectionModal() {
    if (window.posApp) {
        window.posApp.customerSearchTerm = '';
        window.posApp.customerSearchResults = [];
    }
    const modal = document.getElementById('selection-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeCustomerModal() {
    const modal = document.getElementById('selection-modal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}

function openCreateCustomerModal() {
    closeCustomerModal();

    // Reset all fields
    const fields = ['cust-dni', 'cust-name', 'cust-lastname', 'cust-ruc', 'cust-business', 'cust-address', 'cust-phone', 'cust-email'];
    fields.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });

    // Reset icons and spinners
    const elementsToHide = ['dni-check-icon', 'ruc-check-icon', 'spinner-search-dni', 'spinner-search-ruc'];
    elementsToHide.forEach(id => document.getElementById(id)?.classList.add('hidden'));

    const elementsToShow = ['icon-search-dni', 'icon-search-ruc'];
    elementsToShow.forEach(id => document.getElementById(id)?.classList.remove('hidden'));

    // Reset radio to DNI by default
    const dniRadio = document.querySelector('input[name="cust_type"][value="DNI"]');
    if (dniRadio) {
        dniRadio.checked = true;
        dniRadio.dispatchEvent(new Event('change'));
    }

    const modal = document.getElementById('create-customer-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeCreateCustomerModal() {
    const modal = document.getElementById('create-customer-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Global Event Delegation for Customer Type
document.addEventListener('change', (e) => {
    if (e.target.name === 'cust_type') {
        const dniFields = document.getElementById('dni-fields');
        const rucFields = document.getElementById('ruc-fields');
        if (e.target.value === 'DNI') {
            dniFields?.classList.remove('hidden');
            rucFields?.classList.add('hidden');
        } else {
            dniFields?.classList.add('hidden');
            rucFields?.classList.remove('hidden');
        }
    }
});

// Fullscreen helper
function toggleFullscreen() {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
        document.getElementById('icon-expand').classList.add('hidden');
        document.getElementById('icon-compress').classList.remove('hidden');
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
            document.getElementById('icon-expand').classList.remove('hidden');
            document.getElementById('icon-compress').classList.add('hidden');
        }
    }
}

// Scanner Logic
let html5QrCode;
let isScannerLocked = false;

function openScanner() {
    console.log('[DEBUG] openScanner() iniciado');
    isScannerLocked = false;
    const modal = document.getElementById('scannerproducto-modal');
    if (!modal) {
        console.error('[DEBUG] Elemento scannerproducto-modal no encontrado en el DOM');
        return;
    }
    console.log('[DEBUG] Modal encontrado, procesando apertura...');

    // Mostrar modal primero
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    // Verificar si la librería está cargada
    if (typeof Html5Qrcode === 'undefined') {
        PremiumAlert.fire({
            icon: 'error',
            title: 'Librería no cargada',
            text: 'La librería de escaneo no se ha cargado correctamente. Por favor, recarga la página.',
            confirmButtonText: window.premiumConfirmBtn('Reintentar', 'refresh')
        }).then(() => {
            window.location.reload();
        });
        return;
    }

    try {
        // Ejecutar toda la inicialización después del retardo para que el DOM tenga dimensiones
        setTimeout(() => {
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("scanner-container");
            }

            const config = {
                fps: 15,
                qrbox: { width: 250, height: 150 }, // Valor fijo y seguro
                aspectRatio: 1.0
            };

            const startScanner = (cameraConfig) => {
                html5QrCode.start(cameraConfig, config, (decodedText) => {
                    if (isScannerLocked) return;
                    isScannerLocked = true;

                    const trimmedCode = decodedText.trim();
                    const infoText = document.querySelector('#scannerproducto-modal p.text-gray-600');
                    if (infoText) {
                        infoText.innerText = "¡Código Detectado!";
                        infoText.classList.replace('text-gray-600', 'text-[#A30D2D]');
                        infoText.classList.add('font-semibold');
                    }
                    setTimeout(() => processScannedCode(trimmedCode), 500);
                }).catch(err => {
                    if (cameraConfig.facingMode === "environment") {
                        console.warn("No environment camera found, falling back to default/user camera...");
                        // Intentar de nuevo sin forzar "environment" (webcams estándar)
                        startScanner({ facingMode: "user" });
                    } else {
                        console.error("Scanner start error fallback", err);
                        PremiumAlert.fire({
                            icon: 'error',
                            title: 'Error de Cámara',
                            text: 'No se pudo acceder a la cámara seleccionada. Revise los permisos.',
                            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                        });
                    }
                });
            };

            // Iniciar primer intento
            startScanner({ facingMode: "environment" });
        }, 300);
    } catch (e) {
        console.error("Scanner initialization error", e);
    }
}

function closeScanner() {
    // 1. Ocultar el DOM inmediatamente para liberar la pantalla al instante
    const modal = document.getElementById('scannerproducto-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // 2. Apagar la cámara de forma asíncrona en segundo plano
    if (html5QrCode) {
        html5QrCode.stop().then(() => {
            isScannerLocked = false;
        }).catch(err => {
            isScannerLocked = false;
        });
    }
}

function processScannedCode(code) {
    // Aislar el cierre de la cámara en su propio try-catch
    // html5-qrcode a veces lanza un STRING si el escáner no estaba totalmente en marcha
    try {
        closeScanner();
    } catch (e) {
        console.warn('Advertencia al cerrar el escáner:', e);
    }

    try {
        let posApp = window.posApp;
        if (!posApp) {
            const appEl = document.getElementById('pos-app');
            if (appEl && window.Alpine) {
                posApp = Alpine.$data(appEl);
            }
        }

        if (!posApp) {
            PremiumAlert.fire('Error', 'No se pudo conectar con el sistema POS.', 'error');
            return;
        }

        const product = posApp.products.find(p => p.sku === code || p.id.toString() === code || p.barcode === code);

        if (product) {
            if (posApp.addToCart(product)) {
                PremiumAlert.fire({
                    icon: 'success',
                    title: 'Producto añadido',
                    html: `Se agregó <b>${product.name}</b> al carrito`,
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true
                });
            }
        } else {
            console.log('[DEBUG] Producto no encontrado, preguntando antes de abrir modal');
            PremiumAlert.fire({
                icon: 'question',
                title: 'Producto No Encontrado',
                html: `El código <b>${code}</b> no existe en el sistema.<br><br>¿Deseas registrarlo ahora para venderlo?`,
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Registrar Producto', 'plus'),
                cancelButtonText: window.premiumCancelBtn('Cancelar', 'ban'),
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    openQuickAddModal(code);
                }
            });
        }
    } catch (error) {
        console.error("Error procesando código:", error);
        const errorMsg = error instanceof Error ? error.message : String(error);
        PremiumAlert.fire('Error Interno', 'Ocurrió un error al procesar el código: ' + errorMsg, 'error');
    }
}

function openQuickAddModal(code = '') {
    console.log('[DEBUG] Abrir modal Quick Add:', code);
    
    // Intentar acceder a Alpine posApp
    const app = window.posApp || (document.getElementById('pos-app') ? Alpine.$data(document.getElementById('pos-app')) : null);
    
    if (app) {
        app.showQuickAddModal = true;
        // Resetear formulario después de que Alpine lo haga visible
        setTimeout(() => {
            const form = document.getElementById('quick-add-form');
            if (form) form.reset();
            const input = document.getElementById('quick-add-barcode');
            if (input) input.value = code;
            const nameInput = document.getElementById('quick-add-name');
            if (nameInput) nameInput.focus();
        }, 50);
    } else {
        // Fallback vanilla por si Alpine falla
        const modal = document.getElementById('quick-add-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.style.setProperty('display', 'flex', 'important');
        }
    }
}

function closeQuickAddModal() {
    const app = window.posApp || (document.getElementById('pos-app') ? Alpine.$data(document.getElementById('pos-app')) : null);
    if (app) {
        app.showQuickAddModal = false;
    } else {
        const modal = document.getElementById('quick-add-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.style.removeProperty('display');
        }
    }
}

async function saveQuickProduct(event) {
    event.preventDefault();
    if (!window.posApp) {
        console.error('[DEBUG] window.posApp no está definido en saveQuickProduct');
        PremiumAlert.fire('Error', 'El sistema POS no está totalmente cargado.', 'error');
        return;
    }
    const posApp = window.posApp;

    const barcode = document.getElementById('quick-add-barcode').value.trim();
    const name = document.getElementById('quick-add-name') ? document.getElementById('quick-add-name').value.trim() : '';
    const priceStr = document.getElementById('quick-add-price') ? document.getElementById('quick-add-price').value : '';
    const price = parseFloat(priceStr);
    const category_id = document.getElementById('quick-add-category') ? document.getElementById('quick-add-category').value : '';
    const brand_id = document.getElementById('quick-add-brand') ? document.getElementById('quick-add-brand').value : '';

    // === SENIOR VALIDATION PHASE ===
    if (!name || name.length < 3) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Nombre Requerido',
            html: 'El <b>Nombre del Producto</b> es obligatorio y debe tener al menos 3 caracteres.',
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
        });
        return;
    }

    if (!priceStr || isNaN(price) || price <= 0) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Precio Inválido',
            html: 'Por favor, ingrese un <b>Precio de Venta</b> válido y mayor a 0.',
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
        });
        return;
    }

    if (!category_id) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Categoría Requerida',
            html: 'Debe seleccionar una <b>Categoría</b> para poder registrar el producto.',
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
        });
        return;
    }

    if (!brand_id) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Marca Requerida',
            html: 'Debe seleccionar una <b>Marca</b> para poder registrar el producto.',
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
        });
        return;
    }

    // UI Loading state (button)
    const submitBtn = event.submitter;
    const originalBtnHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<svg class="animate-spin h-4 w-4 text-white inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Procesando...';

    try {
        const baseUrl = (window.BASE_URL || '/Facturacion_Electronica').replace(/\/+$/, '');
        const response = await fetch(`${baseUrl}/pos/quickStoreProduct`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                barcode,
                name,
                price,
                category_id,
                brand_id
            })
        });

        const result = await response.json();

        if (result.success) {
            // Actualizar la lista de productos local si es necesario (opcional)
            // posApp.products.push(result.product); 
            
            // Añadir al carrito
            posApp.addToCart(result.product);

            // Mostrar banner de confirmación
            posApp.lastAddedProduct = result.product;

            // Cerrar modal
            closeQuickAddModal();

            // Auto-ocultar banner después de 8 segundos
            setTimeout(() => {
                if (posApp.lastAddedProduct && posApp.lastAddedProduct.id === result.product.id) {
                    posApp.lastAddedProduct = null;
                }
            }, 8000);
            
            PremiumAlert.fire({
                icon: 'success',
                title: '¡Producto Registrado!',
                html: `<b>${result.product.name}</b> ha sido creado y añadido al carrito.`,
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true
            });
        } else {
            PremiumAlert.fire('Error', result.message, 'error');
        }
    } catch (error) {
        console.error('Error in saveQuickProduct:', error);
        PremiumAlert.fire('Error de Sistema', 'No se pudo conectar con el servidor para registrar el producto.', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnHtml;
    }
}

/**
 * Search Customer by DNI or RUC (RENIEC/SUNAT)
 * @param {string} type 'DNI' or 'RUC'
 */
async function searchCustomerByDocument(type) {
    const inputId = type === 'DNI' ? 'cust-dni' : 'cust-ruc';
    const number = document.getElementById(inputId).value.trim();

    // Validation
    if (type === 'DNI' && number.length !== 8) {
        return PremiumAlert.fire('Atención', 'El DNI debe tener 8 dígitos', 'warning');
    }
    if (type === 'RUC' && number.length !== 11) {
        return PremiumAlert.fire('Atención', 'El RUC debe tener 11 dígitos', 'warning');
    }

    const btn = document.getElementById(`btn-search-${type.toLowerCase()}`);
    const icon = document.getElementById(`icon-search-${type.toLowerCase()}`);
    const spinner = document.getElementById(`spinner-search-${type.toLowerCase()}`);

    // Loading State
    btn.disabled = true;
    icon.classList.add('hidden');
    spinner.classList.remove('hidden');

    try {
        const response = await fetch('/Facturacion_Electronica/clientes/buscar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ type, document_number: number })
        });

        const result = await response.json();

        if (result.success && result.data) {
            const data = result.data;
            if (type === 'DNI') {
                document.getElementById('cust-name').value = data.nombres || '';
                document.getElementById('cust-lastname').value = `${data.apellidoPaterno || ''} ${data.apellidoMaterno || ''}`.trim();
            } else {
                document.getElementById('cust-business').value = data.razonSocial || '';
                document.getElementById('cust-address').value = data.direccion || '';
            }

            PremiumAlert.fire({
                icon: 'success',
                title: 'Documento encontrado',
                html: `Se cargaron los datos de <b>${type === 'DNI' ? data.nombres : data.razonSocial}</b>`,
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        } else {
            PremiumAlert.fire({
                icon: 'error',
                title: 'No encontrado',
                html: result.message || 'No se obtuvieron datos del documento',
                confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
            });
        }
    } catch (error) {
        console.error('Search error:', error);
        PremiumAlert.fire({
            icon: 'error',
            title: 'Error de conexión',
            html: 'No se pudo conectar con el servicio de consulta',
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'exit')
        });
    } finally {
        // Restore state
        btn.disabled = false;
        icon.classList.remove('hidden');
        spinner.classList.add('hidden');
    }
}

// ═══════════════════════════════════════════════════════════════════
// Registrar TODAS las funciones globales en window
// Necesario para que Alpine.js @click pueda acceder a ellas
// ═══════════════════════════════════════════════════════════════════
window.openCustomerModal = openCustomerModal;
window.openScanner = openScanner;
window.closeScanner = closeScanner;
window.openCustomerSelectionModal = openCustomerSelectionModal;
window.closeCustomerModal = closeCustomerModal;
window.openCreateCustomerModal = openCreateCustomerModal;
window.closeCreateCustomerModal = closeCreateCustomerModal;
window.saveNewCustomer = saveNewCustomer;
window.saveQuickProduct = saveQuickProduct;
window.openQuickAddModal = openQuickAddModal;
window.closeQuickAddModal = closeQuickAddModal;
window.searchCustomerByDocument = searchCustomerByDocument;
window.toggleFullscreen = toggleFullscreen;
