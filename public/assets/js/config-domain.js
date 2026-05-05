async function requestDomainChange() {
    const {
        value: domain
    } = await window.PremiumAlert.fire({
        title: 'Solicitar Cambio de Dominio',
        html: `
        <div class="text-left select-none relative z-50 px-2">
            <p class="text-sm text-gray-500 mb-6 font-medium leading-relaxed">Para garantizar la integridad visual y la seguridad de tus certificados SSL, los cambios de dominio deben ser manejados por el equipo técnico.</p>
            <div class="mb-5">
                <label class="block text-[11px] font-[900] text-gray-800 uppercase tracking-normal mb-2 px-1 font-inter">Nuevo Dominio Deseado</label>
                <input type="text" id="new-domain-input" placeholder="ej. facturacion.miempresa.com" 
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl text-sm font-semibold focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#801c3d]/10 focus:border-[#801c3d] transition-all duration-300 placeholder:text-gray-300"
                    autocomplete="off">
            </div>
            
            <div class="flex p-4 bg-blue-50/50 rounded-2xl border border-blue-100/50 gap-4 shadow-sm shadow-blue-900/5">
                <div class="h-8 w-8 rounded-xl bg-blue-100 flex items-center justify-center text-blue-500 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                </div>
                <p class="text-[11px] text-blue-700 font-bold leading-normal uppercase tracking-tight pr-2">
                    Se alertará al equipo de infraestructura para comenzar el aprovisionamiento de configuración DNS.
                </p>
            </div>
        </div>
    `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('ENVIAR AHORA', 'exit') : 'ENVIAR AHORA',
        cancelButtonText: window.premiumCancelBtn ? window.premiumCancelBtn('CANCELAR') : 'CANCELAR',
        didOpen: () => {
            const input = document.getElementById('new-domain-input');
            if (input) input.focus();
        },
        preConfirm: () => {
            const input = document.getElementById('new-domain-input');
            const value = input ? input.value : '';
            const domainRegex = /^[a-zA-Z0-9][a-zA-Z0-9-]{1,61}[a-zA-Z0-9](?:\.[a-zA-Z]{2,})+$/;

            if (!value || value.trim() === '') {
                window.PremiumAlert.fire({
                    title: 'Oops...',
                    text: 'El nuevo dominio es obligatorio',
                    icon: 'warning',
                    confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido', 'check') : 'Entendido'
                }).then(() => {
                    requestDomainChange();
                });
                return false;
            }
            if (!domainRegex.test(value.trim())) {
                window.PremiumAlert.fire({
                    title: 'Formato Inválido',
                    text: 'Por favor ingresa un dominio válido (ej. miapp.com)',
                    icon: 'error',
                    confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Corregir', 'check') : 'Corregir'
                }).then(() => {
                    requestDomainChange();
                });
                return false;
            }
            return value.trim();
        }
    });

    if (domain) {
        // Show loading state with PremiumAlert
        window.PremiumAlert.fire({
            title: 'Procesando Envío',
            text: 'Estamos notificando al equipo técnico...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                window.Swal.showLoading();
            }
        });

        try {
            const response = await fetch('/Facturacion_Electronica/configuracion/dominio/solicitar', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    domain: domain
                })
            });

            const result = await response.json();

            if (result.success) {
                window.PremiumAlert.fire({
                    title: '¡Solicitud Exitosa!',
                    text: result.message,
                    icon: 'success',
                    confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Entendido') : 'Entendido'
                });
            } else {
                window.PremiumAlert.fire({
                    title: 'Error en la Solicitud',
                    text: result.message,
                    icon: 'error',
                    confirmButtonText: window.premiumConfirmBtn ? window.premiumConfirmBtn('Reintentar') : 'Cerrar'
                }).then(() => requestDomainChange());
            }
        } catch (error) {
            console.error('Domain fetch error:', error);
            window.PremiumAlert.fire({
                title: 'Fallo de Comunicación',
                text: 'Hubo un problema al conectar con el servidor.',
                icon: 'error',
                confirmButtonText: 'Aceptar'
            });
        }
    }
}

window.requestDomainChange = requestDomainChange;
