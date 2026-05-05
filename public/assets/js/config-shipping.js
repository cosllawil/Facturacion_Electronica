function configShipping(initialData) {
    return {
        zones: initialData.zones || [],
        branches: initialData.branches || [],
        selectedBranch: 'all',
        showModal: false,
        isEditing: false,
        formData: {
            id: null,
            branch_id: '',
            name: '',
            description: '',
            price: '',
            status: 'Activo'
        },

        init() {
            this.$watch('showModal', value => {
                if (!value) return;
                // Logic to run when modal opens
            });
        },

        getFilteredZones() {
            if (this.selectedBranch === 'all') return this.zones;
            return this.zones.filter(z => z.branch_id == this.selectedBranch);
        },

        getGroupedZones() {
            const groups = {};
            this.getFilteredZones().forEach(z => {
                const branchName = z.branch_name || 'Sin Sucursal';
                if (!groups[branchName]) groups[branchName] = [];
                groups[branchName].push(z);
            });
            return groups;
        },

        openCreateModal() {
            this.isEditing = false;
            this.formData = {
                id: null,
                branch_id: this.branches.length > 0 ? this.branches[0].id : '',
                name: '',
                description: '',
                price: '',
                status: 'Activo'
            };
            this.showModal = true;
        },

        editZone(zone) {
            this.isEditing = true;
            this.formData = {
                id: zone.id,
                branch_id: zone.branch_id,
                name: zone.name,
                description: zone.description,
                price: zone.price,
                status: zone.status
            };
            this.showModal = true;
        },

        async submitForm() {
            if (!this.formData.name || !this.formData.branch_id || !this.formData.price) {
                window.PremiumAlert.fire({
                    title: 'Campos obligatorios',
                    text: 'Por favor complete el nombre, sucursal y costo.',
                    icon: 'warning',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
                return;
            }

            const url = this.isEditing 
                ? '/Facturacion_Electronica/configuracion/envio/update' 
                : '/Facturacion_Electronica/configuracion/envio/guardar';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.formData)
                });
                const res = await response.json();
                if (res.success) {
                    this.showModal = false;
                    await window.PremiumAlert.fire({
                        title: '¡Éxito!',
                        text: res.message,
                        icon: 'success',
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                    window.location.reload();
                } else {
                    window.PremiumAlert.fire({
                        title: 'Error',
                        text: res.message,
                        icon: 'error',
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                }
            } catch (error) {
                window.PremiumAlert.fire({
                    title: 'Error',
                    text: 'Error de conexión',
                    icon: 'error',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
            }
        },

        async deleteZone(id, name) {
            const result = await window.PremiumAlert.fire({
                title: '¿Eliminar zona?',
                text: `Esta acción no se puede deshacer. La zona '${name}' será eliminada permanentemente.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Sí, eliminar'),
                cancelButtonText: window.premiumCancelBtn('Cancelar'),
                confirmButtonColor: '#e11d48'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch('/Facturacion_Electronica/configuracion/envio/delete', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: id })
                    });
                    const res = await response.json();
                    if (res.success) {
                        await window.PremiumAlert.fire({
                            title: 'Eliminado',
                            text: res.message,
                            icon: 'success',
                            confirmButtonText: window.premiumConfirmBtn('Entendido')
                        });
                        window.location.reload();
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        },

        async toggleStatus(id, checked) {
            const newStatus = checked ? 'Activo' : 'Inactivo';
            const zone = this.zones.find(z => z.id == id);
            if (zone) zone.status = newStatus;

            try {
                await fetch('/Facturacion_Electronica/configuracion/envio/status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, status: checked })
                });
            } catch (error) {
                console.error(error);
            }
        }
    };
}

window.configShipping = configShipping;
