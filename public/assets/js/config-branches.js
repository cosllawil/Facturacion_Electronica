function configBranches() {
    return {
        showModal: false,
        isEditing: false,
        formData: {
            id: null,
            type: 'Tienda',
            name: '',
            city: '',
            address: '',
            phone: '',
            whatsapp: '',
            schedule: '',
            vendeOnline: true,
            tienePOS: false
        },

        openCreateModal() {
            this.isEditing = false;
            this.formData = {
                id: null,
                type: 'Tienda',
                name: '',
                city: '',
                address: '',
                phone: '',
                whatsapp: '',
                schedule: '',
                vendeOnline: true,
                tienePOS: false
            };
            this.showModal = true;
        },

        editBranch(branch) {
            this.isEditing = true;
            this.formData = {
                id: branch.id,
                type: branch.type,
                name: branch.name,
                city: branch.city,
                address: branch.address,
                phone: branch.phone,
                whatsapp: branch.whatsapp,
                schedule: branch.schedule,
                vendeOnline: parseInt(branch.vende_online) === 1,
                tienePOS: parseInt(branch.tiene_pos) === 1
            };
            this.showModal = true;
        },

        async deleteBranch(id, name) {
            const result = await window.PremiumAlert.fire({
                title: '¿Eliminar ubicación?',
                text: `Esta acción no se puede deshacer. La ubicación '${name}' será eliminada permanentemente.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Sí, eliminar'),
                cancelButtonText: window.premiumCancelBtn('Cancelar'),
                confirmButtonColor: '#e11d48'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch('/Facturacion_Electronica/configuracion/sucursales/delete', {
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
                        text: 'No se pudo procesar la solicitud',
                        icon: 'error',
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                }
            }
        },

        async updateStatus(id, currentStatus) {
            try {
                const response = await fetch('/Facturacion_Electronica/configuracion/sucursales/status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, status: currentStatus })
                });
                const res = await response.json();
                if (!res.success) {
                    window.PremiumAlert.fire({
                        title: 'Error',
                        text: res.message,
                        icon: 'error',
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                    window.location.reload();
                }
            } catch (error) {
                window.location.reload();
            }
        },

        async submitForm() {
            if (!this.formData.name.trim()) {
                await window.PremiumAlert.fire({
                    title: 'Oops…',
                    text: 'El nombre de la sucursal es obligatorio',
                    icon: 'warning',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
                this.$refs.nameInput.focus();
                return;
            }

            if (!this.formData.city.trim()) {
                await window.PremiumAlert.fire({
                    title: 'Oops…',
                    text: 'La ciudad de la sucursal es obligatoria',
                    icon: 'warning',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
                this.$refs.cityInput.focus();
                return;
            }

            if (!this.formData.address.trim()) {
                await window.PremiumAlert.fire({
                    title: 'Oops…',
                    text: 'La dirección de la sucursal es obligatoria',
                    icon: 'warning',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
                this.$refs.addressInput.focus();
                return;
            }

            const url = this.isEditing 
                ? '/Facturacion_Electronica/configuracion/sucursales/update' 
                : '/Facturacion_Electronica/configuracion/sucursales/guardar';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.formData)
                });
                const result = await response.json();
                
                if (result.success) {
                    this.showModal = false;
                    await window.PremiumAlert.fire({
                        title: this.isEditing ? '¡Actualizado!' : '¡Éxito!',
                        text: result.message,
                        icon: 'success',
                        confirmButtonText: window.premiumConfirmBtn('Entendido')
                    });
                    window.location.reload();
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
                    text: 'No se pudo conectar con el servidor',
                    icon: 'error',
                    confirmButtonText: window.premiumConfirmBtn('Entendido')
                });
            }
        }
    };
}

window.configBranches = configBranches;
