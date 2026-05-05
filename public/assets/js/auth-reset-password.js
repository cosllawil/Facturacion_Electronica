function toggleVisibility(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}

function validatePasswords() {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    const submitBtn = document.getElementById('submit-btn');

    if (password && confirm && password === confirm) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        // Ensure correct color
        submitBtn.classList.add('bg-primary');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    }
}

async function handleReset(event) {
    event.preventDefault();
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    const token = document.querySelector('input[name="token"]').value;

    if (password !== confirm) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Validación',
            text: 'Las contraseñas no coinciden.',
            confirmButtonText: premiumConfirmBtn()
        });
        return;
    }

    const submitBtn = event.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    const originalText = submitBtn.innerText;
    submitBtn.innerText = 'Actualizando...';

    try {
        const formData = new FormData();
        formData.append('token', token);
        formData.append('password', password);

        const response = await fetch('/Facturacion_Electronica/update-password', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        if (data.success) {
            PremiumAlert.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Tu contraseña ha sido actualizada con éxito.',
                confirmButtonText: premiumConfirmBtn()
            }).then(() => {
                window.location.href = '/Facturacion_Electronica/login';
            });
        } else {
            PremiumAlert.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Error al actualizar la contraseña.',
                confirmButtonText: premiumConfirmBtn()
            });
        }
    } catch (error) {
        PremiumAlert.fire({
            icon: 'error',
            title: 'Error de conexión',
            text: 'No se pudo conectar con el servidor.',
            confirmButtonText: premiumConfirmBtn()
        });
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerText = originalText;
    }
}

// Global scope assignments
window.toggleVisibility = toggleVisibility;
window.validatePasswords = validatePasswords;
window.handleReset = handleReset;
