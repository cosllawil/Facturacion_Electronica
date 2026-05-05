function configCompany(config) {
    return {
        loading: false,
        searching: false,
        formData: {
            ruc: config.ruc || '',
            company_name: config.company_name || '',
            commercial_name: config.commercial_name || '',
            address: config.address || '',
            phone: config.phone || '',
            email: config.email || '',
            website: config.website || '',
            igv_rate: config.igv_rate || 18,
            currency_symbol: config.currency_symbol || 'S/',
            currency_name: config.currency_name || 'Soles',
            logo: config.logo || ''
        },

        init() {
            this.$watch('formData.company_name', value => this.formData.commercial_name = value);
        },

        async searchSUNAT() {
            if (this.formData.ruc.length !== 11) {
                window.PremiumAlert.fire({
                    title: 'RUC Inválido',
                    text: 'El RUC debe tener 11 dígitos',
                    icon: 'warning',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
                return;
            }

            this.searching = true;
            try {
                const response = await fetch('/Facturacion_Electronica/configuracion/empresa/search-ruc', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ruc: this.formData.ruc })
                });
                const result = await response.json();
                
                if (result.success && result.data) {
                    this.formData.company_name = result.data.razonSocial.toUpperCase();
                    this.formData.commercial_name = result.data.razonSocial.toUpperCase();
                    this.formData.address = result.data.direccion.toUpperCase();
                    
                    window.PremiumAlert.fire({
                        title: '¡Datos Encontrados!',
                        text: 'Se han cargado los datos desde el servicio correctamente',
                        icon: 'success',
                        showConfirmButton: true,
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                } else {
                    window.PremiumAlert.fire({
                        title: 'Oops...',
                        text: result.message || 'No se encontraron datos para el RUC proporcionado',
                        icon: 'error',
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                window.PremiumAlert.fire({
                    title: 'Error',
                    text: 'No se pudo conectar con el servicio de consulta',
                    icon: 'error',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
            } finally {
                this.searching = false;
            }
        },

        async saveSettings() {
            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/configuracion/empresa/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.formData)
                });
                const result = await response.json();

                if (result.success) {
                    await window.PremiumAlert.fire({
                        title: '¡Guardado!',
                        text: result.message,
                        icon: 'success',
                        confirmButtonText: window.premiumConfirmBtn('Excelente')
                    });
                } else {
                    window.PremiumAlert.fire({
                        title: 'Error',
                        text: result.message,
                        icon: 'error',
                        confirmButtonText: window.premiumConfirmBtn('Reintentar')
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                window.PremiumAlert.fire({
                    title: 'Error',
                    text: 'Error de conexión con el servidor',
                    icon: 'error',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
            } finally {
                this.loading = false;
            }
        },

        async handleLogoUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Validar tamaño (máximo 2MB)
            if (file.size > 2 * 1024 * 1024) {
                 window.PremiumAlert.fire({
                    title: 'Archivo muy grande',
                    text: 'El logo no debe superar los 2MB',
                    icon: 'warning',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
                return;
            }

            const formData = new FormData();
            formData.append('logo', file);

            try {
                const response = await fetch('/Facturacion_Electronica/configuracion/empresa/logo', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    this.formData.logo = result.url;
                } else {
                    window.PremiumAlert.fire({
                        title: 'Error',
                        text: result.message,
                        icon: 'error',
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                window.PremiumAlert.fire({
                    title: 'Error',
                    text: 'No se pudo subir la imagen',
                    icon: 'error',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
            }
        },

        removeLogo() {
            this.formData.logo = '';
            if (this.$refs.logoInput) this.$refs.logoInput.value = '';
        }
    };
}

window.configCompany = configCompany;
