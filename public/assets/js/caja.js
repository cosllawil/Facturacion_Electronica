/**
 * Caja Module - Frontend Logic
 */

document.addEventListener('DOMContentLoaded', () => {
    // Apertura Form
    const formApertura = document.getElementById('form-apertura');
    if (formApertura) {
        formApertura.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(formApertura);
            const cajaId = formData.get('caja_id');
            const monto = formData.get('monto');

            if (!cajaId) {
                PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Falta Selección',
                    text: 'Por favor, selecciona una caja para iniciar la apertura.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            if (!monto || parseFloat(monto) <= 0) {
                PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Monto Inválido',
                    text: 'El monto inicial debe ser mayor a cero para abrir la caja.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            const data = { caja_id: cajaId, monto: monto };

            const res = await fetchData('/caja/abrir', data);
            if (res.success) {
                PremiumAlert.fire({
                    icon: 'success',
                    title: '¡Caja Abierta!',
                    text: res.message || 'La sesión de caja se ha iniciado correctamente.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de Apertura',
                    text: res.message || 'No se pudo abrir la caja.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
            }
        });
    }

    // Movimiento Form
    const formMovimiento = document.getElementById('form-movimiento');
    if (formMovimiento) {
        formMovimiento.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(formMovimiento);
            const tipo = formData.get('tipo');
            const monto = formData.get('monto');
            const metodo = formData.get('metodo_pago');
            const concepto = formData.get('concepto');

            if (!monto || parseFloat(monto) <= 0) {
                PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Monto Requerido',
                    text: 'Ingresa un importe válido para registrar el ' + tipo.toLowerCase() + '.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            if (!concepto.trim()) {
                PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Concepto Vacío',
                    text: 'Debes escribir el motivo o concepto del movimiento.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            const data = {
                tipo: tipo,
                monto: monto,
                metodo_pago: metodo,
                concepto: concepto
            };

            const submitBtn = formMovimiento.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<svg class="animate-spin h-5 w-5 mr-3" viewBox="0 0 24 24">...</svg> PROCESANDO...';

            const res = await fetchData('/caja/movimiento', data);
            if (res.success) {
                PremiumAlert.fire({
                    icon: 'success',
                    title: '¡Movimiento Exitoso!',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<svg ...>...</svg> REGISTRAR MOVIMIENTO';
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error en Movimiento',
                    text: res.message,
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
            }
        });
    }

    // Cierre Form
    const formCierre = document.getElementById('form-cierre');
    if (formCierre) {
        formCierre.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(formCierre);
            const montoFisico = formData.get('monto_fisico');
            const notas = formData.get('notas');

            if (!montoFisico || parseFloat(montoFisico) < 0) {
                PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Arqueo Incompleto',
                    text: 'Es obligatorio ingresar el monto físico contado en caja para proceder al cierre.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            const data = {
                monto_fisico: montoFisico,
                notas: notas
            };

            const res = await fetchData('/caja/cerrar', data);
            if (res.success) {
                PremiumAlert.fire({
                    icon: 'success',
                    title: '¡Caja Cerrada!',
                    text: res.message || 'La caja se ha cerrado exitosamente.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de Cierre',
                    text: res.message || 'No se pudo procesar el cierre de caja.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
            }
        });
    }

    // URL Actions
    const urlParams = new URLSearchParams(window.location.search);
    const action = urlParams.get('action');
    const error = urlParams.get('error');

    if (error) {
        PremiumAlert.fire({
            icon: 'error',
            title: 'Acceso Restringido',
            text: 'Debes apertura caja asignada para vender.',
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
        });
    }

    if (action) {
        setTimeout(() => {
            if (action === 'ingreso') nuevoMovimiento('Ingreso');
            if (action === 'egreso') nuevoMovimiento('Egreso');
            if (action === 'cierre' || action === 'arqueo') cerrarCajaModal();
        }, 500);
    }
});

/**
 * Helpers
 */

async function fetchData(url, data) {
    try {
        const response = await fetch('/Facturacion_Electronica' + url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        return await response.json();
    } catch (error) {
        console.error('Fetch error:', error);
        return { success: false, message: 'Error de conexión' };
    }
}

function nuevoMovimiento(tipo) {
    const modal = document.getElementById('modal-movimiento');
    const titulo = document.getElementById('movimiento-titulo');
    const inputTipo = document.getElementById('movimiento-tipo');

    inputTipo.value = tipo;
    titulo.innerText = tipo === 'Ingreso' ? 'Nuevo Ingreso' : 'Nuevo Egreso';

    modal.classList.remove('hidden');
}

function cerrarCajaModal() {
    document.getElementById('modal-cierre').classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
