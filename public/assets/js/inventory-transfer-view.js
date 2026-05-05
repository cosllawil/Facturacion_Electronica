function transferViewComponent(transferId) {
    return {
        loading: false,
        async completeTransfer() {
            const result = await PremiumAlert.fire({
                title: '¿Recibir Traspaso?',
                text: 'Se actualizará el stock en ambos almacenes y el estado cambiará a completado.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Sí, recibir', 'check'),
                cancelButtonText: window.premiumCancelBtn('Cancelar', 'exit')
            });

            if (!result.isConfirmed) return;

            this.loading = true;
            try {
                const response = await fetch(`/Facturacion_Electronica/inventario/traspasos/${transferId}/completar`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    await PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Recibido!',
                        text: data.message
                    });
                    window.location.reload();
                } else {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de red',
                    text: 'No se pudo comunicar con el servidor'
                });
            } finally {
                this.loading = false;
            }
        }
    }
}
