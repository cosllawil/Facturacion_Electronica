<main class="p-8 space-y-8 bg-gray-50/30 min-h-screen w-full" x-data="customerForm({ 
    documentType: '<?= $customer['type'] ?>', 
    documentNumber: '<?= $customer['document_number'] ?>', 
    name: '<?= addslashes($customer['name']) ?>',
    email: '<?= addslashes($customer['email'] ?? '') ?>',
    phone: '<?= addslashes($customer['phone'] ?? '') ?>',
    address: '<?= addslashes($customer['address'] ?? '') ?>',
    status: '<?= $customer['status'] ?>'
})">
    <div class="mb-4">
        <h1 class="text-2xl font-bold tracking-tight">Editar Cliente</h1>
        <p class="text-sm text-gray-500 font-medium tracking-tight">Modifica la información de <strong><?= htmlspecialchars($customer['name']) ?></strong>.</p>
    </div>

    <div class="space-y-6 max-w-5xl">

        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-destructive/15 border border-destructive/30 text-destructive px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <?= $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="/Facturacion_Electronica/clientes/update" method="POST" class="space-y-8">
            <input type="hidden" name="id" value="<?= $customer['id'] ?>">

            <!-- Radio Cards Selection -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="relative flex cursor-pointer rounded-xl border p-4 shadow-sm focus:outline-none transition-all duration-200"
                    :class="documentType === 'DNI' ? 'border-primary ring-1 ring-primary bg-primary/5' : 'border-border bg-card hover:bg-muted/50'">
                    <input type="radio" name="type" value="DNI" class="sr-only" x-model="documentType" @change="resetFields()">
                    <div class="flex flex-1 items-center gap-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-sm font-semibold">DNI / Boleta</span>
                            <span class="block text-xs text-muted-foreground">Persona Natural</span>
                        </div>
                        <div class="ml-auto" x-show="documentType === 'DNI'">
                            <div class="h-4 w-4 rounded-full border-4 border-primary bg-background"></div>
                        </div>
                    </div>
                </label>

                <label class="relative flex cursor-pointer rounded-xl border p-4 shadow-sm focus:outline-none transition-all duration-200"
                    :class="documentType === 'RUC' ? 'border-primary ring-1 ring-primary bg-primary/5' : 'border-border bg-card hover:bg-muted/50'">
                    <input type="radio" name="type" value="RUC" class="sr-only" x-model="documentType" @change="resetFields()">
                    <div class="flex flex-1 items-center gap-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="14" x="2" y="7" rx="2" ry="2" />
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-sm font-semibold">RUC / Factura</span>
                            <span class="block text-xs text-muted-foreground">Persona Jurídica</span>
                        </div>
                        <div class="ml-auto" x-show="documentType === 'RUC'">
                            <div class="h-4 w-4 rounded-full border-4 border-primary bg-background"></div>
                        </div>
                    </div>
                </label>
            </div>

            <!-- Form Sections -->
            <div class="bg-card rounded-xl border shadow-md overflow-hidden shadow-xl shadow-slate-200/50">
                <div class="p-6  bg-muted/30">
                    <h3 class="text-sm font-semibold flex items-center gap-2 uppercase tracking-wider text-muted-foreground">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                        Información Principal
                    </h3>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none" for="num_doc">
                                Número de Documento <span class="text-destructive">*</span>
                            </label>
                            <div class="flex gap-2">
                                <input type="tel" id="num_doc" name="document_number" x-model="documentNumber" required
                                    @input="documentNumber = $event.target.value.replace(/\D/g, '')"
                                    @keydown="if(!/[0-9]/.test($event.key) && !['Backspace','Tab','Delete','ArrowLeft','ArrowRight','End','Home','Enter'].includes($event.key)) $event.preventDefault()"
                                    inputmode="numeric"
                                    class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                    :placeholder="documentType === 'DNI' ? '8 dígitos' : '11 dígitos'">
                                <button type="button" @click="lookup()"
                                    class="rounded-2xl px-5 text-sm  h-12 border border-gray-200 inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-secondary text-secondary-foreground hover:bg-secondary/80 h-10 px-4 py-2 cursor-pointer"
                                    :disabled="loading">
                                    <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                    <svg x-show="loading" class="animate-spin h-4 w-4" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none" for="name">
                                <span x-text="documentType === 'DNI' ? 'Nombre Completo' : 'Razón Social'"></span> <span class="text-destructive">*</span>
                            </label>
                            <input type="text" id="name" name="name" x-model="name" required
                                @input="name = $event.target.value.toUpperCase()"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                placeholder="Ej. JUAN PEREZ S.A.C.">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none" for="email">Correo Electrónico</label>
                            <input type="email" id="email" name="email" x-model="email"
                                @input="email = $event.target.value.toUpperCase()"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                                placeholder="CORREO@EJEMPLO.COM">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none" for="phone">Teléfono / WhatsApp</label>
                            <input type="tel" id="phone" name="phone" x-model="phone"
                                @input="phone = $event.target.value.replace(/\D/g, '')"
                                @keydown="if(!/[0-9]/.test($event.key) && !['Backspace','Tab','Delete','ArrowLeft','ArrowRight','End','Home','Enter'].includes($event.key)) $event.preventDefault()"
                                inputmode="numeric"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                                placeholder="Ej. 987654321">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none" for="address">Dirección fiscal / Entrega</label>
                            <input type="text" id="address" name="address" x-model="address"
                                @input="address = $event.target.value.toUpperCase()"
                                class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                                placeholder="DIRECCIÓN COMPLETA...">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none" for="status">Estado</label>
                            <select name="status" id="status" class="w-full h-12 border border-gray-200 bg-white rounded-2xl px-5 text-sm border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                <option value="Activo" <?= $customer['status'] === 'Activo' ? 'selected' : '' ?>>Activo</option>
                                <option value="Inactivo" <?= $customer['status'] === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="/Facturacion_Electronica/clientes"
                    class="bg-[#F59E0B] text-white hover:bg-[#F59E0B]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                    Cancelar
                </a>
                <button type="submit"
                    class="bg-[#A30D2D] text-white hover:bg-[#801c3d]/90 rounded-xl px-5 py-3 text-xs font-semibold uppercase tracking-widest shadow-lg shadow-red-900/20 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                        <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                    </svg>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</main>