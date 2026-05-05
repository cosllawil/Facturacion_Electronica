function supplierFormManager(config) {
    return {
        formData: {
            id: config.supplier?.id || null,
            ruc: config.supplier?.ruc || '',
            name: config.supplier?.name || '',
            comercial_name: config.supplier?.comercial_name || '',
            contact_name: config.supplier?.contact_name || '',
            contact_phone: config.supplier?.contact_phone || '',
            email: config.supplier?.email || '',
            phone: config.supplier?.phone || '',
            address: config.supplier?.address || '',
            credit_days: config.supplier?.credit_days || 0,
            status: config.supplier?.status || 'Activo'
        },
        isEdit: config.isEdit || false,
        isView: config.isView || false,
        saving: false,
        
        formatPhone(field) {
            if (this.formData[field]) {
                this.formData[field] = this.formData[field].replace(/[^0-9]/g, '');
            }
        },

        capitalize(field) {
            if (this.formData[field]) {
                this.formData[field] = this.formData[field].toUpperCase();
            }
        },

        init() {
            // Initialization logic if needed
        },

        valAlert(title, text) {
            window.PremiumAlert.fire({
                icon: 'warning',
                title: title,
                text: text,
                confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
            });
        },

        save() {
            // Validation Logic
            const fieldsToCapitalize = ['name', 'comercial_name', 'address', 'email', 'contact_name'];
            fieldsToCapitalize.forEach(f => this.capitalize(f));

            const rucRegex = /^[0-9]{11}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phoneRegex = /^[0-9]{7,15}$/;

            if (!this.formData.ruc) return this.valAlert('Dato Faltante', 'El RUC es obligatorio para identificar al proveedor.');
            if (!rucRegex.test(this.formData.ruc)) return this.valAlert('RUC Inválido', 'El RUC debe tener exactamente 11 dígitos numéricos.');
            
            if (!this.formData.name) return this.valAlert('Dato Faltante', 'La Razón Social es obligatoria.');
            if (this.formData.name.length < 3) return this.valAlert('Nombre muy corto', 'La Razón Social debe tener al menos 3 caracteres.');

            if (this.formData.email && !emailRegex.test(this.formData.email)) {
                return this.valAlert('Email Inválido', 'Por favor ingresa un formato de correo electrónico válido.');
            }

            if (this.formData.phone && !phoneRegex.test(this.formData.phone.replace(/[\s-]/g, ''))) {
                return this.valAlert('Teléfono Inválido', 'El número de teléfono no tiene un formato reconocido.');
            }

            this.saving = true;
            const url = this.isEdit 
                ? '/Facturacion_Electronica/inventario/proveedores/actualizar' 
                : '/Facturacion_Electronica/inventario/proveedores/guardar';

            fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(this.formData)
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: res.message,
                        confirmButtonText: window.premiumConfirmBtn('Continuar', 'check')
                    }).then(() => {
                        window.location.href = '/Facturacion_Electronica/inventario/proveedores';
                    });
                } else {
                    window.PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: res.message,
                        confirmButtonText: window.premiumConfirmBtn('Cerrar', 'xmark')
                    });
                }
            })
            .catch(err => {
                console.error('Error:', err);
                window.PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error crítico',
                    text: 'Hubo un error al procesar la solicitud. Por favor reintente.',
                    confirmButtonText: window.premiumConfirmBtn('Cerrar', 'xmark')
                });
            })
            .finally(() => this.saving = false);
        },

        searchSunat() {
            const rucRegex = /^[0-9]{11}$/;
            if (!this.formData.ruc) return this.valAlert('Dato Faltante', 'Ingrese un número de RUC para buscar.');
            if (!rucRegex.test(this.formData.ruc)) return this.valAlert('RUC Inválido', 'El RUC debe tener exactamente 11 dígitos numéricos.');

            fetch('/Facturacion_Electronica/configuracion/empresa/search-ruc', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ruc: this.formData.ruc })
            })
            .then(res => res.json())
            .then(res => {
                if (res.success && res.data) {
                    this.formData.name = (res.data.razonSocial || '').toUpperCase();
                    this.formData.address = (res.data.direccion || '').toUpperCase();
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: 'Encontrado',
                        text: 'Los datos han sido cargados desde SUNAT.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    window.PremiumAlert.fire({
                        icon: 'info',
                        title: 'No encontrado',
                        text: res.message || 'No se hallaron datos para el RUC proporcionado.',
                        confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                    });
                }
            })
            .catch(err => {
                console.error('Error:', err);
                this.valAlert('Error de conexión', 'No se pudo consultar el servicio de SUNAT.');
            });
        }
    };
}

// Global scope assignment
window.supplierFormManager = supplierFormManager;
