function brandsComponent(initialBrands) {
    return {
        brands: initialBrands || [],
        showAddModal: false,
        showDeleteModal: false,
        isEditing: false,
        loading: false,
        newBrand: {
            id: '',
            name: '',
            slug: '',
            description: '',
            website: '',
            status: 'Inactivo'
        },
        brandToDelete: null,
        currentPage: 1,
        perPage: 5,
        totalPages() {
            return Math.ceil(this.brands.length / this.perPage);
        },
        paginatedBrands() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.brands.slice(start, start + this.perPage);
        },
        slugify(text) {
            return text.toString().toUpperCase()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-')
                .replace(/^-+/, '')
                .replace(/-+$/, '');
        },
        logoPreview: null,
        logoFile: null,
        triggerLogoUpload() {
            this.$refs.logoInput.click();
        },
        handleLogoUpload(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    PremiumAlert.fire({
                        title: 'Archivo demasiado grande',
                        text: 'El logo no debe superar los 2MB',
                        icon: 'warning'
                    });
                    return;
                }
                this.logoFile = file;
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.logoPreview = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },
        removeLogo() {
            this.logoFile = null;
            this.logoPreview = null;
            if (this.$refs.logoInput) this.$refs.logoInput.value = '';
        },
        init() {
            this.$watch('newBrand.name', (value) => {
                if (!this.isEditing) {
                    this.newBrand.slug = this.slugify(value);
                }
            });
        },
        resetForm() {
            this.newBrand = {
                id: '',
                name: '',
                slug: '',
                description: '',
                website: '',
                status: 'Inactivo'
            };
            this.isEditing = false;
            this.currentPage = 1;
            this.removeLogo();
        },
        editBrand(brand) {
            this.isEditing = true;
            this.newBrand = {
                id: brand.id,
                name: brand.name,
                slug: brand.slug,
                description: brand.description || '',
                website: brand.website || '',
                status: brand.status
            };
            this.logoPreview = brand.logo ? brand.logo : null;
            this.showAddModal = true;
        },
        confirmDelete(brand) {
            this.brandToDelete = brand;
            this.showDeleteModal = true;
        },
        async deleteBrand() {
            if (!this.brandToDelete) return;
            this.loading = true;
            try {
                const response = await fetch('/Facturacion_Electronica/marcas/eliminar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: this.brandToDelete.id
                    })
                });
                const result = await response.json();
                if (result.success) {
                    this.showDeleteModal = false;
                    PremiumAlert.fire({
                        title: '¡Eliminado!',
                        text: result.message,
                        icon: 'success'
                    }).then(() => window.location.reload());
                } else {
                    PremiumAlert.fire({
                        title: 'Error',
                        text: result.message,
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
        },
        async submitForm() {
            if (!this.newBrand.name) {
                PremiumAlert.fire({
                    title: 'Campo Obligatorio',
                    text: 'El nombre de la marca es necesario',
                    icon: 'warning'
                });
                return;
            }

            this.loading = true;
            try {
                const formData = new FormData();
                formData.append('id', this.newBrand.id);
                formData.append('name', this.newBrand.name);
                formData.append('slug', this.newBrand.slug);
                formData.append('description', this.newBrand.description);
                formData.append('website', this.newBrand.website);
                formData.append('status', this.newBrand.status);
                if (this.logoFile) {
                    formData.append('logo', this.logoFile);
                }

                const response = await fetch('/Facturacion_Electronica/marcas/guardar', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    this.showAddModal = false;
                    PremiumAlert.fire({
                        title: '¡Éxito!',
                        text: result.message,
                        icon: 'success'
                    }).then(() => window.location.reload());
                } else {
                    PremiumAlert.fire({
                        title: 'Error',
                        text: result.message,
                        icon: 'error'
                    });
                }
            } catch (error) {
                PremiumAlert.fire({
                    title: 'Error de Red',
                    text: 'No se pudo conectar con el servidor',
                    icon: 'error'
                });
            } finally {
                this.loading = false;
            }
        }
    };
}

window.brandsComponent = brandsComponent;
