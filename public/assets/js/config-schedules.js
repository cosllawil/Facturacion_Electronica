function scheduleManager(initialSchedules) {
    return {
        schedules: initialSchedules || {},
        selectedBranch: 'all',
        loading: false,
        modal: {
            isOpen: false,
            mode: 'create', // 'create' or 'edit'
            data: {
                id: null,
                branch_id: '',
                start_time: '',
                end_time: ''
            }
        },

        openModal(mode, schedule = null) {
            this.modal.mode = mode;
            if (mode === 'edit' && schedule) {
                this.modal.data = {
                    id: schedule.id,
                    branch_id: schedule.branch_id,
                    start_time: schedule.start_time,
                    end_time: schedule.end_time
                };
            } else {
                this.modal.data = {
                    id: null,
                    branch_id: '',
                    start_time: '',
                    end_time: ''
                };
            }
            this.modal.isOpen = true;
        },

        closeModal() {
            this.modal.isOpen = false;
        },

        async saveSchedule() {
            // Validations
            const alertConfig = {
                icon: 'warning',
                title: 'Oops...',
                confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
            };

            if (this.modal.mode === 'create' && !this.modal.data.branch_id) {
                window.PremiumAlert.fire({
                    ...alertConfig,
                    text: 'Debe seleccionar una sucursal.'
                });
                return;
            }
            if (!this.modal.data.start_time) {
                window.PremiumAlert.fire({
                    ...alertConfig,
                    text: 'Debe ingresar la hora de inicio.'
                });
                return;
            }
            if (!this.modal.data.end_time) {
                window.PremiumAlert.fire({
                    ...alertConfig,
                    text: 'Debe ingresar la hora de fin.'
                });
                return;
            }
            if (this.modal.data.start_time >= this.modal.data.end_time) {
                window.PremiumAlert.fire({
                    ...alertConfig,
                    text: 'La hora de inicio debe ser menor a la hora de fin.'
                });
                return;
            }

            this.loading = true;
            const url = this.modal.mode === 'create' ?
                '/Facturacion_Electronica/configuracion/horarios/guardar' :
                '/Facturacion_Electronica/configuracion/horarios/update';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(this.modal.data)
                });

                const result = await response.json();

                if (result.success) {
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: result.message,
                        timer: 2000,
                        confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
                    });
                    this.closeModal();
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    window.PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message,
                        confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
                    });
                }
            } catch (error) {
                console.error("Error saving schedule:", error);
                window.PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error de conexión con el servidor',
                    confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
                });
            } finally {
                this.loading = false;
            }
        },

        async deleteSchedule(id) {
            const result = await window.PremiumAlert.fire({
                title: '¿Eliminar horario?',
                text: "Esta acción no se puede deshacer. El horario será eliminado permanentemente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Sí, eliminar') : 'Sí, eliminar',
                cancelButtonText: window.premiumCancelBtn ? window.premiumCancelBtn('Cancelar') : 'Cancelar',
                confirmButtonColor: '#e11d48'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch('/Facturacion_Electronica/configuracion/horarios/delete', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: id
                        })
                    });
                    const data = await response.json();
                    if (data.success) {
                        window.PremiumAlert.fire({
                            title: '¡Eliminado!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
                        });
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        window.PremiumAlert.fire({
                            title: 'Error',
                            text: data.message,
                            icon: 'error',
                            confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
                        });
                    }
                } catch (error) {
                    console.error('Delete error', error);
                }
            }
        },

        async toggleStatus(schedule) {
            // Optimistically update UI
            schedule.active = !schedule.active;

            try {
                const response = await fetch('/Facturacion_Electronica/configuracion/horarios/status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: schedule.id,
                        status: schedule.active
                    })
                });
                const data = await response.json();
                if (!data.success) {
                    // Revert UI on failure
                    schedule.active = !schedule.active;
                    window.PremiumAlert.fire({
                        title: 'Error',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
                    });
                }
            } catch (error) {
                // Revert UI on failure
                schedule.active = !schedule.active;
                console.error('Toggle error', error);
            }
        }
    };
}

window.scheduleManager = scheduleManager;
