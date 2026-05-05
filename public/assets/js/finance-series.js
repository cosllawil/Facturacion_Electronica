document.addEventListener('alpine:init', () => {
    Alpine.data('seriesManager', () => ({
        series: window.seriesData || [],
        branches: window.branchesData || [],
        loading: false,
        
        // Modal states
        showNewModal: false,
        showEditModal: false,
        showDeleteModal: false,
        
        // Form data
        formData: {
            id: null,
            branch_id: '',
            voucher_type: '',
            series: '',
            current_number: 0,
            is_default: false,
            status: true
        },
        
        init() {
            this.$watch('formData.series', (value) => {
                if (value) {
                    this.formData.series = value.toUpperCase().slice(0, 4);
                }
            });
        },
        
        resetForm() {
            const firstBranch = this.branches.length > 0 ? this.branches[0].id : '';
            this.formData = {
                id: null,
                branch_id: firstBranch,
                voucher_type: '',
                series: '',
                current_number: 0,
                is_default: false,
                status: true
            };
        },
        
        openNewModal() {
            this.resetForm();
            this.showNewModal = true;
        },
        
        openEditModal(item) {
            this.formData = {
                id: item.id,
                branch_id: item.branch_id,
                branch_name: item.branch_name || 'Principal',
                voucher_type: item.voucher_type,
                series: item.series,
                current_number: item.current_number,
                is_default: parseInt(item.is_default) === 1,
                status: item.status === 'Activo'
            };
            this.showEditModal = true;
        },
        
        openDeleteModal(item) {
            this.formData.id = item.id;
            this.formData.series = item.series;
            this.formData.voucher_type = item.voucher_type;
            this.showDeleteModal = true;
        },

        validateForm() {
            // Check for empty fields
            if (!this.formData.voucher_type) {
                PremiumAlert.fire('Información Requerida', 'Por favor, selecciona un tipo de comprobante', 'warning');
                return false;
            }
            if (!this.formData.series || this.formData.series.length !== 4) {
                PremiumAlert.fire('Información Requerida', 'Debes ingresar una serie válida de 4 caracteres', 'warning');
                return false;
            }
            if (this.formData.current_number === '' || this.formData.current_number === null) {
                PremiumAlert.fire('Información Requerida', 'Debes ingresar el último número emitido (puedes usar 0)', 'warning');
                return false;
            }

            // SUNAT Prefix Validation
            if (this.formData.voucher_type === 'FACTURA' && !this.formData.series.startsWith('F')) {
                PremiumAlert.fire('Serie Inválida', 'Las facturas deben iniciar con la letra F (ej: F001)', 'warning');
                return false;
            }
            if (this.formData.voucher_type === 'BOLETA' && !this.formData.series.startsWith('B')) {
                PremiumAlert.fire('Serie Inválida', 'Las boletas deben iniciar con la letra B (ej: B001)', 'warning');
                return false;
            }
            return true;
        },
        
        async saveSeries() {
            if (!this.validateForm()) return;

            try {
                this.loading = true;
                const response = await fetch('/Facturacion_Electronica/facturacion/series/guardar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.formData)
                });
                
                const result = await response.json();
                if (result.success) {
                    PremiumAlert.fire({
                        icon: 'success',
                        title: 'Excelente',
                        text: 'Serie registrada correctamente',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => window.location.reload());
                } else {
                    PremiumAlert.fire('Error', result.message || 'No se pudo guardar la serie', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                PremiumAlert.fire('Error', 'Error de comunicación con el servidor', 'error');
            } finally {
                this.loading = false;
            }
        },
        
        async updateSeries() {
            if (!this.validateForm()) return;

            try {
                this.loading = true;
                const response = await fetch('/Facturacion_Electronica/facturacion/series/actualizar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.formData)
                });
                
                const result = await response.json();
                if (result.success) {
                    PremiumAlert.fire({
                        icon: 'success',
                        title: 'Actualizado',
                        text: 'Serie actualizada con éxito',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => window.location.reload());
                } else {
                    PremiumAlert.fire('Error', result.message || 'No se pudo actualizar', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                PremiumAlert.fire('Error', 'Error de comunicación', 'error');
            } finally {
                this.loading = false;
            }
        },
        
        async deleteSeries() {
            try {
                this.loading = true;
                const response = await fetch('/Facturacion_Electronica/facturacion/series/eliminar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: this.formData.id })
                });
                
                const result = await response.json();
                if (result.success) {
                    this.showDeleteModal = false;
                    PremiumAlert.fire('Eliminado', 'La serie ha sido removida', 'success')
                        .then(() => window.location.reload());
                } else {
                    PremiumAlert.fire('Error', result.message || 'No se pudo eliminar', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                PremiumAlert.fire('Error', 'Ocurrió un error fatal', 'error');
            } finally {
                this.loading = false;
            }
        },
        
        async toggleStatus(id, currentStatus) {
            try {
                const newStatus = currentStatus === 'Activo' ? false : true;
                const response = await fetch('/Facturacion_Electronica/facturacion/series/status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, status: newStatus })
                });
                
                const result = await response.json();
                if (result.success) {
                    const item = this.series.find(s => s.id === id);
                    if (item) item.status = newStatus ? 'Activo' : 'Inactivo';

                    PremiumAlert.fire({
                        icon: 'success',
                        title: 'Estado actualizado',
                        text: 'El estado de la serie se ha cambiado correctamente',
                        timer: 2000,
                        timerProgressBar: true
                    });
                } else {
                    PremiumAlert.fire('Error', result.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                PremiumAlert.fire('Error', 'No se pudo procesar la solicitud', 'error');
            }
        }
    }));
});
