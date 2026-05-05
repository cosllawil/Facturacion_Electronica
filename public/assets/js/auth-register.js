function registrationWizard() {
    return {
        step: 1,
        loading: false,
        timer: 60,
        formData: {
            name: '',
            lastName: '',
            email: '',
            companyName: '',
            ruc: '',
            password: ''
        },
        init() {
            this.$nextTick(() => {
                document.getElementById('name')?.focus();
            });
            this.$watch('step', value => {
                this.$nextTick(() => {
                    if (value === 1) document.getElementById('name')?.focus();
                    if (value === 2) document.getElementById('email-reg')?.focus();
                    if (value === 3) document.getElementById('otp-0')?.focus();
                    if (value === 4) document.getElementById('companyName')?.focus();
                    if (value === 5) document.getElementById('password-reg')?.focus();
                });
            });

            this.$watch('formData.name', value => {
                this.formData.name = value.charAt(0).toUpperCase() + value.slice(1);
            });
            this.$watch('formData.lastName', value => {
                this.formData.lastName = value.charAt(0).toUpperCase() + value.slice(1);
            });
            this.$watch('formData.companyName', value => {
                this.formData.companyName = value.charAt(0).toUpperCase() + value.slice(1);
            });
        },
        nextStep() {
            // Validation Step 1
            if (this.step === 1) {
                if (!this.formData.name) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Por favor ingresa tu nombre para continuar.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    return;
                }
                if (!this.formData.lastName) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Por favor ingresa tu apellido para continuar.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    return;
                }
            }

            // Validation Step 2
            if (this.step === 2) {
                if (!this.formData.email) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Por favor ingresa tu correo electrónico.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    return;
                }
                if (!this.validateEmail(this.formData.email)) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Por favor ingresa un correo electrónico válido.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    return;
                }
                this.loading = true;
                const formData = new FormData();
                formData.append('action', 'send_otp');
                formData.append('email', this.formData.email);

                fetch('/Facturacion_Electronica/empezar', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        this.loading = false;
                        if (data.success) {
                            this.step++;
                            this.startTimer();
                        } else {
                            PremiumAlert.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'No pudimos enviar el código de verificación. Por favor intenta de nuevo.',
                                confirmButtonText: premiumConfirmBtn()
                            });
                        }
                    })
                    .catch(() => {
                        this.loading = false;
                        PremiumAlert.fire({
                            icon: 'error',
                            title: 'Conexión fallida',
                            text: 'Hubo un problema al conectar con el servidor.',
                            confirmButtonText: premiumConfirmBtn()
                        });
                    });
                return;
            }

            // Validation Step 4
            if (this.step === 4) {
                if (!this.formData.companyName) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Por favor ingresa el nombre de la empresa.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    return;
                }
                if (!this.formData.ruc) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Por favor ingresa el número de RUC.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    return;
                }
                if (this.formData.ruc.length !== 11) {
                    PremiumAlert.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'El RUC debe tener exactamente 11 dígitos.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                    return;
                }
            }

            if (this.step < 6) {
                this.step++;
            }
        },
        prevStep() {
            if (this.step > 1) this.step--;
        },
        validateEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        },
        startTimer() {
            this.timer = 60;
            if (this.timerInterval) clearInterval(this.timerInterval);
            this.timerInterval = setInterval(() => {
                if (this.timer > 0) this.timer--;
                else clearInterval(this.timerInterval);
            }, 1000);
        },
        resendOtp() {
            if (this.timer > 0) return;
            this.loading = true;
            const formData = new FormData();
            formData.append('action', 'send_otp');
            formData.append('email', this.formData.email);

            fetch('/Facturacion_Electronica/empezar', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    this.loading = false;
                    if (data.success) {
                        this.startTimer();
                        PremiumAlert.fire({
                            icon: 'success',
                            title: 'Código enviado',
                            text: 'Se ha enviado un nuevo código a tu correo.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
        },
        handleOtpInput(e, index) {
            if (e.target.value.length === 1 && index < 5) {
                document.getElementById(`otp-${index + 1}`).focus();
            }
        },
        completeRegistration() {
            if (!this.formData.password) {
                PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Por favor crea una contraseña para tu cuenta.',
                    confirmButtonText: premiumConfirmBtn()
                });
                return;
            }
            if (this.formData.password.length < 8) {
                PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'La contraseña debe tener al menos 8 caracteres.',
                    confirmButtonText: premiumConfirmBtn()
                });
                return;
            }
            this.loading = true;
            const formData = new FormData();
            formData.append('action', 'register_user');
            formData.append('name', this.formData.name);
            formData.append('last_name', this.formData.lastName);
            formData.append('email', this.formData.email);
            formData.append('ruc', this.formData.ruc);
            formData.append('company_name', this.formData.companyName);
            formData.append('password', this.formData.password);

            fetch('/Facturacion_Electronica/empezar', {
                    method: 'POST',
                    body: formData
                })
                .then(async response => {
                    const text = await response.text();
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Response was not JSON:', text);
                        throw new Error('La respuesta del servidor no es válida.');
                    }
                })
                .then(data => {
                    this.loading = false;
                    if (data.success) {
                        this.step = 6;
                    } else {
                        PremiumAlert.fire({
                            icon: 'error',
                            title: 'Error de registro',
                            text: data.message || 'No se pudo completar el registro.',
                            confirmButtonText: premiumConfirmBtn()
                        });
                    }
                })
                .catch((error) => {
                    this.loading = false;
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message || 'Hubo un problema al procesar el registro.',
                        confirmButtonText: premiumConfirmBtn()
                    });
                });
        }
    }
}

// Global Alpine assignment
window.registrationWizard = registrationWizard;
