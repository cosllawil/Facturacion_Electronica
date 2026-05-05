document.addEventListener('alpine:init', () => {
    Alpine.data('customerForm', (initialData = {}) => ({
        documentType: initialData.documentType || 'DNI',
        documentNumber: initialData.documentNumber || '',
        name: initialData.name || '',
        email: initialData.email || '',
        phone: initialData.phone || '',
        address: initialData.address || '',
        status: initialData.status || 'Activo',
        loading: false,

        filterNumbers(field) {
            this[field] = this[field].replace(/\D/g, '');
        },

        onlyNumbers(e) {
            const key = e.key;
            if (!/[0-9]/.test(key) && !['Backspace', 'Tab', 'Delete', 'ArrowLeft', 'ArrowRight', 'Home', 'End', 'Enter'].includes(key)) {
                e.preventDefault();
            }
        },

        init() {
            this.$watch('documentNumber', value => {
                if (value) this.documentNumber = value.replace(/\D/g, '');
            });
            this.$watch('phone', value => {
                if (value) this.phone = value.replace(/\D/g, '');
            });
            this.$watch('name', value => {
                if (value) this.name = value.toUpperCase();
            });
            this.$watch('email', value => {
                if (value) this.email = value.toUpperCase();
            });
            this.$watch('address', value => {
                if (value) this.address = value.toUpperCase();
            });
        },

        resetFields() {
            this.documentNumber = '';
            this.name = '';
            this.email = '';
            this.phone = '';
            this.address = '';
        },

        async lookup() {
            if (!this.documentNumber) {
                this.showValidationError('Por favor ingresa un número de documento para buscar.');
                return;
            }

            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/clientes/buscar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        type: this.documentType,
                        document_number: this.documentNumber
                    })
                });
                const result = await response.json();

                if (result.success && result.data) {
                    const data = result.data;
                    if (this.documentType === 'DNI' && data.dni) {
                        this.name = `${data.nombres} ${data.apellidoPaterno} ${data.apellidoMaterno}`.trim();
                    } else if (this.documentType === 'RUC' && data.ruc) {
                        this.name = data.razonSocial;
                        this.address = data.direccion || '';
                    } else {
                        this.showValidationError('No se encontraron datos para el documento ingresado.');
                    }
                } else {
                    this.showValidationError(result.message || 'No se encontraron datos o el documento es inválido.');
                }
            } catch (error) {
                console.error('Lookup Error:', error);
                this.showValidationError('Error al conectar con el servidor de consultas.');
            } finally {
                this.loading = false;
            }
        },

        showValidationError(msg) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: msg,
                    customClass: {
                        popup: 'premium-swal-popup',
                        title: 'premium-swal-title',
                        confirmButton: 'premium-btn-confirm',
                        htmlContainer: 'text-gray-500 font-medium'
                    },
                    buttonsStyling: false,
                    confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido', 'check') : 'Entendido',
                });
            } else {
                alert(msg);
            }
            return false;
        },

        validateForm() {
            if (!this.documentNumber) return this.showValidationError('Por favor ingresa el número de documento.');
            if (!this.name) return this.showValidationError(this.documentType === 'DNI' ? 'Por favor ingresa el nombre.' : 'Por favor ingresa la razón social.');
            return true;
        },

        submitForm(e) {
            if (!this.validateForm()) {
                e.preventDefault();
                return false;
            }
            return true;
        }
    }));
});
