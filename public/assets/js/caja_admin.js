/**
 * Caja Admin Module - Frontend Logic (Premium & Refined)
 */

const fetchData = async (url, data) => {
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

const openModalCreate = () => {
    document.getElementById('modal-title').innerText = 'Crear Caja';
    document.getElementById('caja-id').value = '';
    document.getElementById('caja-nombre').value = '';
    document.getElementById('status-container').classList.add('hidden');
    document.getElementById('modal-caja').classList.remove('hidden');
}

const openModalEdit = (caja) => {
    document.getElementById('modal-title').innerText = 'Editar Caja';
    document.getElementById('caja-id').value = caja.id;
    document.getElementById('caja-nombre').value = caja.nombre;
    const statusInput = document.getElementById('caja-estado');
    if (statusInput) {
        statusInput.value = caja.estado;
        statusInput.dispatchEvent(new Event('change'));
    }
    document.getElementById('status-container').classList.remove('hidden');
    document.getElementById('modal-caja').classList.remove('hidden');
}

const closeModal = (id) => {
    document.getElementById(id).classList.add('hidden');
}

const deleteCaja = async (id) => {
    PremiumAlert.fire({
        title: '¿Estás seguro?',
        text: "La caja será desactivada y no aparecerá en el selector de apertura.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: window.premiumConfirmBtn('SÍ, DESACTIVAR', 'trash'),
        cancelButtonText: window.premiumCancelBtn('CANCELAR', 'exit')
    }).then(async (result) => {
        if (result.isConfirmed) {
            const res = await fetchData('/caja/desactivar', { id });
            if (res.success) {
                PremiumAlert.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error',
                    text: res.message,
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
            }
        }
    });
}

document.getElementById('form-caja')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('caja-id').value;
    const nombre = document.getElementById('caja-nombre').value;
    const estado = document.getElementById('caja-estado').value;

    // Validation
    if (!nombre.trim()) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Campo Requerido',
            text: 'Debes ingresar un nombre para la caja.',
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
        });
        return;
    }

    const url = id ? '/caja/actualizar' : '/caja/guardar';
    const data = id ? { id, nombre, estado } : { nombre };

    const res = await fetchData(url, data);
    if (res.success) {
        PremiumAlert.fire({
            icon: 'success',
            title: '¡Guardado!',
            text: res.message,
            timer: 1500,
            showConfirmButton: false
        }).then(() => location.reload());
    } else {
        PremiumAlert.fire({
            icon: 'error',
            title: 'Error',
            text: res.message,
            confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
        });
    }
});
