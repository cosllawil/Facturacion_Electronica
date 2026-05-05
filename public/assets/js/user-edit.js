document.addEventListener('alpine:init', () => {
    Alpine.data('userEdit', (user, initialPermissions, initialCajas) => ({
        role: user.role,
        branch: user.branch || 'None',
        status: user.status,
        isActive: user.status === 'Activo',
        assignedCaja: user.caja_id || null,
        roleOpen: false,
        branchOpen: false,
        cajaOpen: false,
        rolesList: [
            { id: 'Super Admin', name: 'Super Admin', desc: 'Acceso total al sistema', bg: 'bg-red-50', text: 'text-red-600', border: 'border-red-100' },
            { id: 'Gerente', name: 'Gerente', desc: 'Gestión completa de una ubicación', bg: 'bg-purple-50', text: 'text-purple-600', border: 'border-purple-100' },
            { id: 'Vendedor', name: 'Vendedor', desc: 'Acceso limitado a ventas', bg: 'bg-blue-50', text: 'text-blue-600', border: 'border-blue-100' }
        ],
        branchesList: [
            { id: 'None', name: 'Acceso Global / Sin sucursal', badge: 'TODOS', icon: false }
        ],
        cajasList: initialCajas || [],
        p: {},
        loading: false,

        init() {
            // Normalize permissions from DB structure
            const modules = [
                'dashboard', 'productos', 'pedidos', 'inventario', 'clientes', 
                'pos', 'facturacion', 'reportes', 'configuracion', 'usuarios', 'auditoria'
            ];
            
            const normalizedPerms = {};
            modules.forEach(mId => {
                const perm = initialPermissions[mId] || {};
                normalizedPerms[mId] = {
                    ver: Boolean(Number(perm.p_view || 0)),
                    crear: Boolean(Number(perm.p_create || 0)),
                    editar: Boolean(Number(perm.p_edit || 0)),
                    eliminar: Boolean(Number(perm.p_delete || 0))
                };
            });
            this.p = normalizedPerms;
            this.fetchBranches();
            
            // Cargar cajas iniciales para la sucursal actual
            if (this.branch !== 'None') {
                this.fetchCajasByBranch(this.branch);
            }
        },

        async fetchBranches() {
            try {
                const response = await fetch('/Facturacion_Electronica/usuarios/sucursales');
                const result = await response.json();
                if (result.success) {
                    const apiBranches = result.data.map(b => ({
                        id: b.id,
                        name: b.name,
                        badge: b.type === 'Tienda' ? 'TIENDA' : (b.type === 'Almacén' ? 'ALMACÉN' : 'OFICINA'),
                        icon: true
                    }));
                    this.branchesList = [
                        { id: 'None', name: 'Acceso Global / Sin sucursal', badge: 'TODOS', icon: false },
                        ...apiBranches
                    ];
                }
            } catch (error) {
                console.error('Error fetching branches:', error);
            }
        },

        async fetchCajasByBranch(branchId) {
            if (branchId === 'None') {
                this.cajasList = [];
                this.assignedCaja = null;
                return;
            }
            try {
                const response = await fetch(`/Facturacion_Electronica/caja/list?branch_id=${branchId}`);
                const result = await response.json();
                if (result.success) {
                    this.cajasList = result.data;
                }
            } catch (error) {
                console.error('Error fetching cajas:', error);
            }
        },

        selectRole(roleId) {
            this.role = roleId;
            this.roleOpen = false;
            this.updatePermissionsByRole();
        },

        selectBranch(branchId) {
            this.branch = branchId;
            this.branchOpen = false;
            this.fetchCajasByBranch(branchId);
        },

        updatePermissionsByRole() {
            const roleId = this.role;
            Object.keys(this.p).forEach(moduleId => {
                const isSuper = roleId === 'Super Admin';
                const isGerente = roleId === 'Gerente';
                const isVendedor = roleId === 'Vendedor';

                this.p[moduleId].ver = isSuper || 
                                      (isGerente && !['configuracion', 'usuarios'].includes(moduleId)) || 
                                      (isVendedor && ['dashboard', 'productos', 'clientes', 'pos'].includes(moduleId));
                
                this.p[moduleId].crear = isSuper || 
                                        (isGerente && !['configuracion', 'usuarios'].includes(moduleId)) || 
                                        (isVendedor && moduleId === 'pos');
                
                this.p[moduleId].editar = isSuper || 
                                         (isGerente && !['configuracion', 'usuarios'].includes(moduleId));
                
                this.p[moduleId].eliminar = isSuper || 
                                           (isGerente && !['configuracion', 'usuarios'].includes(moduleId));
            });
        },

        async saveChanges() {
            // Validation
            if (!user.id) return;
            
            this.loading = true;
            try {
                const payload = {
                    id: user.id,
                    nombre: document.querySelector('[name="nombre"]').value,
                    apellido: document.querySelector('[name="apellido"]').value,
                    email: document.querySelector('[name="email"]').value,
                    telefono: document.querySelector('[name="telefono"]').value,
                    password: document.querySelector('[name="password"]').value,
                    role: this.role,
                    sucursal: this.branch,
                    caja_id: this.assignedCaja,
                    status: this.isActive ? 'Activo' : 'Inactivo',
                    permissions: this.p
                };

                const formData = new FormData();
                Object.keys(payload).forEach(key => {
                    if (key === 'permissions') {
                        // Re-format permissions for the existing backend logic if it expects specific array
                        Object.keys(payload.permissions).forEach(modId => {
                            const modPerms = payload.permissions[modId];
                            if (modPerms.ver) formData.append(`permissions[${modId}][ver]`, 'on');
                            if (modPerms.crear) formData.append(`permissions[${modId}][crear]`, 'on');
                            if (modPerms.editar) formData.append(`permissions[${modId}][editar]`, 'on');
                            if (modPerms.eliminar) formData.append(`permissions[${modId}][eliminar]`, 'on');
                        });
                    } else if (payload[key] !== null && payload[key] !== undefined) {
                        formData.append(key, payload[key]);
                    }
                });

                const response = await fetch('/Facturacion_Electronica/usuarios/update', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    PremiumAlert.fire({
                        title: '¡Actualizado!',
                        text: result.message,
                        icon: 'success',
                        confirmButtonText: premiumConfirmBtn('Perfecto', 'check')
                    }).then(() => {
                        window.location.href = `/Facturacion_Electronica/usuarios/${user.id}`;
                    });
                } else {
                    throw new Error(result.message || 'Error desconocido');
                }
            } catch (error) {
                console.error('Error:', error);
                PremiumAlert.fire({
                    title: 'Error de Guardado',
                    text: error.message || 'Hubo un problema al procesar la solicitud.',
                    icon: 'error',
                    confirmButtonText: premiumConfirmBtn('Cerrar', 'exit')
                });
            } finally {
                this.loading = false;
            }
        }
    }));
});
