function productForm(options = {}) {
    const isEdit = options.mode === 'edit';
    
    // Estructura base por defecto
    const defaultProduct = {
        name: '',
        description: '',
        sku: '',
        barcode: '',
        category_id: '',
        subcategory_id: '',
        brand_id: '',
        unit: 'NIU',
        tax_type_id: '10',
        tax_rate: 18,
        has_tax: true,
        is_visible: true,
        is_featured: false,
        is_complementary: false,
        prices: {},
        imagePrincipal: null,
        imagePrincipalPreview: null,
        imageSecundaria: null,
        imageSecundariaPreview: null
    };

    // Mezclamos valores del servidor con los valores por defecto
    const initialProduct = options.product 
        ? { ...defaultProduct, ...options.product } 
        : defaultProduct;

    // Aseguramos que prices sea un objeto aunque venga nulo del servidor
    if (!initialProduct.prices) initialProduct.prices = {};

    return {
        product: initialProduct,
        categories: options.categories || [],
        brands: options.brands || [],
        units: options.units || [],
        branches: options.branches || [],
        taxTypes: options.taxTypes || [],
        activeBranchTab: (options.branches && options.branches.length > 0) ? options.branches[0].id : null,
        loading: false,

        selectedCategoryName: 'Selecciona categoría',
        selectedSubcategoryName: 'Selecciona subcategoría',
        selectedBrandName: 'Sin marca',
        selectedUnitName: 'Unidad (NIU)',
        selectedTaxName: '10 - Gravado - Operación Onerosa',

        init() {
            // Set Display Names
            if (this.product.category_id) {
                const cat = this.categories.find(c => c.id == this.product.category_id);
                if (cat) {
                    this.selectedCategoryName = cat.name;
                    if (this.product.subcategory_id && cat.children) {
                        const sub = cat.children.find(s => s.id == this.product.subcategory_id);
                        if (sub) this.selectedSubcategoryName = sub.name;
                    }
                }
            }

            if (this.product.brand_id) {
                const brand = this.brands.find(b => b.id == this.product.brand_id);
                if (brand) this.selectedBrandName = brand.name;
            }

            if (this.product.unit) {
                const unit = this.units.find(u => u.id == this.product.unit);
                if (unit) this.selectedUnitName = unit.name;
            }

            // Image Previews
            if (this.product.image) {
                this.product.imagePrincipalPreview = this.product.image.startsWith('http') || this.product.image.startsWith('/') 
                    ? this.product.image 
                    : '/Facturacion_Electronica/public/uploads/products/' + this.product.image;
            }
            if (this.product.image_secondary) {
                this.product.imageSecundariaPreview = this.product.image_secondary.startsWith('http') || this.product.image_secondary.startsWith('/') 
                    ? this.product.image_secondary 
                    : '/Facturacion_Electronica/public/uploads/products/' + this.product.image_secondary;
            }

            if (this.product.tax_type_id) {
                const tax = this.taxTypes.find(t => t.id == this.product.tax_type_id);
                if (tax) this.selectedTaxName = tax.name;
            }

            // Map existing stock/prices if editing - Now index-keyed from server
            if (isEdit && this.product.prices && typeof this.product.prices === 'object') {
                Object.keys(this.product.prices).forEach(branchId => {
                    const s = this.product.prices[branchId];
                    this.product.prices[branchId] = {
                        cost: s.cost || 0.00,
                        price_regular: s.price_regular || 0.00,
                        price_offer: s.price_offer || 0.00,
                        stock: s.stock || 0,
                        in_offer: s.price_offer > 0 // Logic to set toggle based on value
                    };
                });
            }

            // Ensure all branches have price objects (for branches without stock rows)
            this.branches.forEach(branch => {
                if (!this.product.prices[branch.id]) {
                    this.product.prices[branch.id] = {
                        cost: 0.00,
                        price_regular: 0.00,
                        price_offer: 0.00,
                        stock: 0,
                        in_offer: false
                    };
                }
            });

            // If create mode, and branches provided, init first tab
            if (!isEdit) {
                if (this.branches.length > 0) {
                    this.activeBranchTab = this.branches[0].id;
                }

                // Check for barcode in URL to pre-fill
                const urlParams = new URLSearchParams(window.location.search);
                const barcodeAuto = urlParams.get('barcode');
                if (barcodeAuto) {
                    this.product.barcode = barcodeAuto;
                    this.product.sku = barcodeAuto;
                }
            }
        },

        onlyNumbers(e) {
            const key = e.key;
            if (!/[0-9]/.test(key) && !['Backspace', 'Tab', 'Delete', 'ArrowLeft', 'ArrowRight', 'Home', 'End', 'Enter'].includes(key)) {
                e.preventDefault();
            }
        },

        get currentSubcategories() {
            if (!this.product.category_id) return [];
            const cat = this.categories.find(c => c.id == this.product.category_id);
            return cat ? (cat.children || []) : [];
        },

        generateSku() {
            this.product.sku = 'SKU-' + Math.floor(1000 + Math.random() * 9000);
        },

        generateBarcode() {
            this.product.barcode = Math.floor(7750000000000 + Math.random() * 9999999999).toString();
        },

        triggerUpload(type) {
            this.$refs[type + 'Input'].click();
        },

        handleFileSelect(event, type) {
            const file = event.target.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                window.PremiumAlert.fire({
                    title: 'Imagen muy grande',
                    html: 'La imagen no debe superar los 2MB para asegurar su correcto guardado.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                if (type === 'principal') {
                    this.product.imagePrincipal = file;
                    this.product.imagePrincipalPreview = e.target.result;
                } else {
                    this.product.imageSecundaria = file;
                    this.product.imageSecundariaPreview = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        },

        removeImage(type) {
            if (type === 'principal') {
                this.product.imagePrincipal = null;
                this.product.imagePrincipalPreview = null;
                this.$refs.principalInput.value = '';
            } else {
                this.product.imageSecundaria = null;
                this.product.imageSecundariaPreview = null;
                this.$refs.secundariaInput.value = '';
            }
        },

        async submitForm() {
            if (!this.product.name) {
                window.PremiumAlert.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    html: 'Por favor ingresa el nombre del producto.',
                    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
                });
                return;
            }

            // More validations if create
            if (!isEdit) {
                if (!this.product.category_id) {
                    window.PremiumAlert.fire({ icon: 'warning', title: 'Oops...', html: 'Debes seleccionar una categoría.', confirmButtonText: window.premiumConfirmBtn('Entendido', 'check') });
                    return;
                }
                const hasPrice = Object.values(this.product.prices).some(p => p.price_regular > 0);
                if (!hasPrice) {
                    window.PremiumAlert.fire({ icon: 'warning', title: 'Oops...', html: 'Debes ingresar al menos un precio de venta regular.', confirmButtonText: window.premiumConfirmBtn('Entendido', 'check') });
                    return;
                }
            }

            this.loading = true;

            try {
                const formData = new FormData();
                if (isEdit) formData.append('id', this.product.id);

                for (const key in this.product) {
                    if (key === 'prices') {
                        formData.append('prices', JSON.stringify(this.product.prices));
                    } else if (key === 'imagePrincipal' || key === 'imageSecundaria') {
                        if (this.product[key]) {
                            formData.append(key === 'imagePrincipal' ? 'image' : 'image_secondary', this.product[key]);
                        }
                    } else if (!key.includes('Preview') && (key !== 'id' || !isEdit)) {
                        let value = this.product[key];
                        if (value === null || value === undefined) value = '';

                        if (key === 'has_tax') {
                            formData.append('has_tax', value ? 1 : 0);
                        } else if (key === 'is_visible' || key === 'is_featured' || key === 'is_complementary') {
                             formData.append(key, value ? 1 : 0);
                        } else {
                            formData.append(key, value);
                        }
                    }
                }

                const url = isEdit ? '/Facturacion_Electronica/productos/actualizar' : '/Facturacion_Electronica/productos/guardar';
                const response = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    window.PremiumAlert.fire({
                        icon: 'success',
                        title: isEdit ? '¡Actualizado!' : '¡Éxito!',
                        html: result.message,
                        confirmButtonText: window.premiumConfirmBtn('Excelente', 'check')
                    }).then(() => {
                        window.location.href = '/Facturacion_Electronica/productos';
                    });
                } else {
                    window.PremiumAlert.fire({
                        icon: 'error',
                        title: 'Error',
                        html: result.message,
                        confirmButtonText: window.premiumConfirmBtn('Cerrar', 'exit')
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                window.PremiumAlert.fire({
                    icon: 'error',
                    title: 'Error de Sistema',
                    html: 'Ocurrió un error inesperado al procesar la solicitud.',
                    confirmButtonText: window.premiumConfirmBtn('Cerrar', 'exit')
                });
            } finally {
                this.loading = false;
            }
        }
    };
}
window.productForm = productForm;
