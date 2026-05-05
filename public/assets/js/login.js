function togglePassword() {
    const passwordInput = document.getElementById('password');
    const eyeOpen = document.getElementById('eye-open');
    const eyeClosed = document.getElementById('eye-closed');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        passwordInput.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
}

function handleLogin(event) {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (!email) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Por favor, ingresa tu correo electrónico.',
            confirmButtonText: premiumConfirmBtn()
        });
        return false;
    }

    if (!password) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Por favor, ingresa tu contraseña.',
            confirmButtonText: premiumConfirmBtn()
        });
        return false;
    }

    // Show loading state
    const btn = document.getElementById('btn-login');
    const spinner = document.getElementById('login-spinner');
    const arrow = document.getElementById('login-arrow');
    const text = btn.querySelector('span');

    if (btn && spinner && arrow) {
        btn.disabled = true;
        btn.classList.add('opacity-80', 'cursor-not-allowed');
        spinner.classList.remove('hidden');
        arrow.classList.add('hidden');
        if (text) text.innerText = 'Validando...';
    }

    return true;
}

function openRecoveryModal() {
    const modal = document.getElementById('recovery-modal');
    const content = document.getElementById('recovery-content');
    if (!modal || !content) return;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeRecoveryModal() {
    const modal = document.getElementById('recovery-modal');
    const content = document.getElementById('recovery-content');
    if (!modal || !content) return;

    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

async function handleRecovery(event) {
    event.preventDefault();
    const emailInput = document.getElementById('recovery-email');
    if (!emailInput) return;
    
    const email = emailInput.value;

    if (!email) {
        PremiumAlert.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Por favor, ingresa tu correo electrónico.',
            confirmButtonText: premiumConfirmBtn()
        });
        return;
    }

    const submitBtn = event.target.querySelector('button[type="submit"]');

    submitBtn.disabled = true;
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = 'Enviando...';

    try {
        const formData = new FormData();
        formData.append('email', email);

        const response = await fetch('/Facturacion_Electronica/forgot-password', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            document.getElementById('success-email').innerText = email;
            closeRecoveryModal();
            setTimeout(() => openSuccessModal(), 350);
        } else {
            PremiumAlert.fire({
                icon: 'error',
                title: 'Error',
                text: 'No pudimos enviar el correo. Verifica que el email sea correcto o intenta más tarde.',
                confirmButtonText: premiumConfirmBtn()
            });
        }
    } catch (error) {
        PremiumAlert.fire({
            icon: 'error',
            title: 'Conexión fallida',
            text: 'Hubo un problema al conectar con el servidor.',
            confirmButtonText: premiumConfirmBtn()
        });
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

function openSuccessModal() {
    const modal = document.getElementById('success-modal');
    const content = document.getElementById('success-content');
    if (!modal || !content) return;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeSuccessModal() {
    const modal = document.getElementById('success-modal');
    const content = document.getElementById('success-content');
    if (!modal || !content) return;

    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

function useDifferentEmail() {
    closeSuccessModal();
    setTimeout(() => {
        const form = document.getElementById('recovery-form');
        if (form) form.reset();
        openRecoveryModal();
    }, 350);
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeRecoveryModal();
        closeSuccessModal();
    }
});
