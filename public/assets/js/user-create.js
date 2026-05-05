document.addEventListener('alpine:init', () => {
    Alpine.data('userCreate', (initialCajas) => ({
        showPassword: false,
        roleOpen: false,
        branchOpen: false,
        cajaOpen: false,
        roles: [
            { id: 'Super Admin', name: 'Super Admin', desc: 'Acceso total al sistema', color: 'bg-red-50', text: 'text-red-600', border: 'border-red-100' },
            { id: 'Gerente', name: 'Gerente', desc: 'Gestión completa de una ubicación', color: 'bg-purple-50', text: 'text-purple-600', border: 'border-purple-100' },
            { id: 'Vendedor', name: 'Vendedor', desc: 'Acceso limitado a ventas', color: 'bg-blue-50', text: 'text-blue-600', border: 'border-blue-100' }
        ],
        branches: [
            { id: 'None', name: 'Sin sucursal específica', badge: '', icon: false }
        ],
        cajas: initialCajas || [],
        formData: {
            nombre: '',
            apellido: '',
            email: '',
            telefono: '',
            password: '',
            role: 'Vendedor',
            sucursal: 'None',
            caja_id: null,
            modules: [
                { id: 'dashboard', name: 'Dashboard', desc: 'Panel principal con estadísticas', permissions: { ver: true, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'productos', name: 'Productos', desc: 'Catálogo, categorías y marcas', permissions: { ver: true, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'pedidos', name: 'Pedidos', desc: 'Gestión de pedidos online', permissions: { ver: false, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'inventario', name: 'Inventario', desc: 'Stock, movimientos, traspasos, ajustes', permissions: { ver: false, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'clientes', name: 'Clientes', desc: 'Gestión de clientes e-commerce', permissions: { ver: true, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'pos', name: 'Ventas POS', desc: 'Punto de venta presencial', permissions: { ver: true, crear: true, editar: false, eliminar: false }, master: false },
                { id: 'facturacion', name: 'Facturación', desc: 'Comprobantes electrónicos', permissions: { ver: false, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'reportes', name: 'Reportes', desc: 'Informes y análisis de negocio', permissions: { ver: false, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'configuracion', name: 'Configuración', desc: 'Ajustes del sistema y empresa', permissions: { ver: false, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'usuarios', name: 'Usuarios', desc: 'Gestión de usuarios y permisos', permissions: { ver: false, crear: false, editar: false, eliminar: false }, master: false },
                { id: 'auditoria', name: 'Auditoría', desc: 'Historial de cambios y acciones', permissions: { ver: false, crear: false, editar: false, eliminar: false }, master: false }
            ]
        },
        selectRole(role) {
            this.formData.role = role.id;
            this.roleOpen = false;
            this.applyRolePermissions(role.id);
        },
        selectBranch(branch) {
            this.formData.sucursal = branch.id;
            this.branchOpen = false;
            this.fetchCajasByBranch(branch.id);
        },
        async fetchCajasByBranch(branchId) {
            if (branchId === 'None') {
                this.cajas = [];
                this.formData.caja_id = null;
                return;
            }
            try {
                const response = await fetch(`/Facturacion_Electronica/caja/list?branch_id=${branchId}`);
                const result = await response.json();
                if (result.success) {
                    this.cajas = result.data;
                }
            } catch (error) {
                console.error('Error fetching cajas:', error);
            }
        },
        applyRolePermissions(roleId) {
            this.formData.modules.forEach(module => {
                const isSuper = roleId === 'Super Admin';
                const isGerente = roleId === 'Gerente';
                const isVendedor = roleId === 'Vendedor';

                // Ver permission
                module.permissions.ver = isSuper ||
                    (isGerente && !['configuracion', 'usuarios'].includes(module.id)) ||
                    (isVendedor && ['dashboard', 'productos', 'clientes', 'pos'].includes(module.id));

                // Crear permission
                module.permissions.crear = isSuper ||
                    (isGerente && !['configuracion', 'usuarios'].includes(module.id)) ||
                    (isVendedor && module.id === 'pos');

                // Editar permission
                module.permissions.editar = isSuper ||
                    (isGerente && !['configuracion', 'usuarios'].includes(module.id));

                // Eliminar permission
                module.permissions.eliminar = isSuper ||
                    (isGerente && !['configuracion', 'usuarios'].includes(module.id));

                this.updateMaster(module);
            });
        },
        toggleModule(module) {
            // If any permission is currently checked, clear all. Otherwise, check all.
            const currentlyHasAny = Object.values(module.permissions).some(p => p);
            const newState = !currentlyHasAny;
            Object.keys(module.permissions).forEach(key => module.permissions[key] = newState);
            module.master = newState;
        },
        updateMaster(module) {
            // Master reflects if ANYTHING is checked in the module for better visual feedback
            module.master = Object.values(module.permissions).some(p => p);
        },
        isAnyChecked(module) {
            return Object.values(module.permissions).some(p => p);
        },
        formatPhone() {
            if (this.formData.telefono) {
                this.formData.telefono = this.formData.telefono.replace(/[^0-9]/g, '').slice(0, 9);
            }
        },
        formatName(field) {
            if (this.formData[field]) {
                // Remove non-letters (allowing spaces and accents) and convert to uppercase
                this.formData[field] = this.formData[field].replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '').toUpperCase();
            }
        },
        capitalize(field) {
            if (this.formData[field]) {
                this.formData[field] = this.formData[field].toUpperCase();
            }
        },
        valAlert(text) {
            PremiumAlert.fire({
                icon: 'warning',
                title: 'Oops...',
                text: text,
                confirmButtonText: premiumConfirmBtn('Entendido', 'check')
            });
        },
        loading: false,
        async submitForm() {
            const nameRegex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phoneRegex = /^[0-9]{9}$/;

            // Required Identity Fields
            if (!this.formData.nombre) return this.valAlert('Por favor ingresa el nombre.');
            if (this.formData.nombre.length < 2) return this.valAlert('El nombre es muy corto.');
            if (!nameRegex.test(this.formData.nombre)) return this.valAlert('El nombre solo debe contener letras.');

            if (!this.formData.apellido) return this.valAlert('Por favor ingresa el apellido.');
            if (this.formData.apellido.length < 2) return this.valAlert('El apellido es muy corto.');
            if (!nameRegex.test(this.formData.apellido)) return this.valAlert('El apellido solo debe contener letras.');

            // Credential Fields
            if (!this.formData.email) return this.valAlert('Por favor ingresa el correo electrónico.');
            if (!emailRegex.test(this.formData.email)) return this.valAlert('Por favor ingresa un formato de correo válido (ejemplo@gmail.com).');

            if (this.formData.telefono && !phoneRegex.test(this.formData.telefono)) {
                return this.valAlert('El teléfono debe tener exactamente 9 dígitos numéricos.');
            }

            if (!this.formData.password) return this.valAlert('Por favor ingresa una contraseña.');
            if (this.formData.password.length < 6) return this.valAlert('La contraseña debe tener al menos 6 caracteres.');

            // Check permissions (ensure at least one module is visible)
            const hasPermissions = this.formData.modules.some(m => m.permissions.ver);
            if (!hasPermissions && this.formData.role !== 'Super Admin') {
                return this.valAlert('Por favor asigna al menos permiso de "Ver" en un módulo.');
            }

            this.capitalize('nombre');
            this.capitalize('apellido');

            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/usuarios/guardar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.formData)
                });

                const text = await response.text();
                let result;
                try {
                    result = JSON.parse(text);
                } catch (e) {
                    console.error('Server response was not JSON:', text);
                    throw new Error('El servidor devolvió una respuesta inesperada.');
                }

                if (result.success) {
                    PremiumAlert.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: result.message,
                        confirmButtonText: premiumConfirmBtn()
                    }).then(() => { window.location.href = '/Facturacion_Electronica/usuarios'; });
                } else {
                    PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message,
                        confirmButtonText: premiumConfirmBtn()
                    });
                }
            } catch (error) {
                console.error('Submit error:', error);
                PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de proceso',
                    text: error.message || 'No se pudo comunicar con el servidor.',
                    confirmButtonText: premiumConfirmBtn()
                });
            } finally {
                this.loading = false;
            }
        },
        async fetchBranches() {
            try {
                const response = await fetch('/Facturacion_Electronica/usuarios/sucursales');
                const result = await response.json();
                if (result.success) {
                    // Combine default option with API results
                    const apiBranches = result.data.map(b => ({
                        id: b.id,
                        name: b.name,
                        badge: b.type === 'Tienda' ? 'TIENDA' : (b.type === 'Almacén' ? 'ALMACÉN' : ''),
                        icon: true
                    }));
                    this.branches = [
                        { id: 'None', name: 'Sin sucursal específica', badge: '', icon: false },
                        ...apiBranches
                    ];
                }
            } catch (error) {
                console.error('Error fetching branches:', error);
            }
        },
        init() {
            // Load default permissions for 'Vendedor' on startup
            this.applyRolePermissions('Vendedor');
            this.fetchBranches();
            // Cargar cajas iniciales para la sucursal seleccionada por defecto
            if (this.formData.sucursal !== 'None') {
                this.fetchCajasByBranch(this.formData.sucursal);
            }
        }
    }));
});
