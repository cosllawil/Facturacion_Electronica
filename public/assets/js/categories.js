function categoriesComponent(initialCategories) {
    return {
        showAddModal: false,
        loading: false,
        isEditing: false,
        expandedCategories: [],
        categories: initialCategories,
        newCategory: {
            id: '',
            name: '',
            slug: '',
            description: '',
            parent_id: '',
            status: 'Activo'
        },
        currentPage: 1,
        perPage: 5,
        totalPages() {
            return Math.ceil(this.categories.length / this.perPage);
        },
        paginatedCategories() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.categories.slice(start, start + this.perPage);
        },
        showParentDropdown: false,
        getParentName() {
            if (!this.newCategory.parent_id) return 'Sin categoría padre (Principal)';
            const cat = this.categories.find(c => c.id == this.newCategory.parent_id);
            return cat ? cat.name : 'Sin categoría padre (Principal)';
        },
        slugify(text) {
            return text.toString().toUpperCase()
                .replace(/\s+/g, '-') // Replace spaces with -
                .replace(/[^\w\-]+/g, '') // Remove all non-word chars
                .replace(/\-\-+/g, '-') // Replace multiple - with single -
                .replace(/^-+/, '') // Trim - from start of text
                .replace(/-+$/, ''); // Trim - from end of text
        },
        init() {
            this.$watch('newCategory.name', (value) => {
                if (!this.isEditing) {
                    this.newCategory.slug = this.slugify(value);
                }
            });
        },
        resetForm() {
            this.newCategory = {
                id: '',
                name: '',
                slug: '',
                description: '',
                parent_id: '',
                status: 'Activo'
            };
            this.isEditing = false;
        },
        editCategory(category) {
            this.isEditing = true;
            this.newCategory = {
                id: category.id,
                name: category.name,
                slug: category.slug,
                description: category.description || '',
                parent_id: category.parent_id || '',
                status: category.status
            };
            this.showAddModal = true;
        },
        addSubcategory(parentId) {
            this.resetForm();
            this.newCategory.parent_id = parentId;
            this.showAddModal = true;
        },
        toggleCategory(id) {
            if (this.expandedCategories.includes(id)) {
                this.expandedCategories = this.expandedCategories.filter(i => i !== id);
            } else {
                this.expandedCategories.push(id);
            }
        },
        async deleteCategory(id) {
            const result = await PremiumAlert.fire({
                title: '¿Estás seguro?',
                text: 'Esta acción desactivará la categoría. Podrás activarla nuevamente después.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn('Sí, desactivar', 'check'),
                cancelButtonText: window.premiumCancelBtn('Cancelar', 'exit')
            });

            if (result.isConfirmed) {
                this.loading = true;
                try {
                    const response = await fetch('/Facturacion_Electronica/categorias/eliminar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: id
                        })
                    });
                    const res = await response.json();
                    if (res.success) {
                        PremiumAlert.fire({
                            title: '¡Desactivada!',
                            text: res.message,
                            icon: 'success'
                        }).then(() => window.location.reload());
                    } else {
                        PremiumAlert.fire({
                            title: 'Error',
                            text: res.message,
                            icon: 'error'
                        });
                    }
                } catch (error) {
                    PremiumAlert.fire({
                        title: 'Error',
                        text: 'No se pudo conectar con el servidor',
                        icon: 'error'
                    });
                } finally {
                    this.loading = false;
                }
            }
        },
        async submitForm() {
            // Validate Nombre
            if (!this.newCategory.name) {
                PremiumAlert.fire({
                    title: 'Campo Obligatorio',
                    text: 'El nombre de la categoría es necesario',
                    icon: 'warning'
                });
                return;
            }

            // Validate Slug
            if (!this.newCategory.slug) {
                PremiumAlert.fire({
                    title: 'Campo Obligatorio',
                    text: 'El slug de la categoría es necesario para la URL',
                    icon: 'warning'
                });
                return;
            }

            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/categorias/guardar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(this.newCategory)
                });
                const result = await response.json();

                if (result.success) {
                    PremiumAlert.fire({
                        title: '¡Operación Exitosa!',
                        text: result.message,
                        icon: 'success'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    PremiumAlert.fire({
                        title: 'Error en la Operación',
                        text: result.message,
                        icon: 'error'
                    });
                }
            } catch (error) {
                PremiumAlert.fire({
                    title: 'Error de Conexión',
                    text: 'No se pudo establecer comunicación con el servidor',
                    icon: 'error'
                });
            } finally {
                this.loading = false;
            }
        }
    };
}

window.categoriesComponent = categoriesComponent;
