function inventoryDashboard() {
    return {
        showComingSoon(moduleName) {
            window.PremiumAlert.fire({
                icon: 'info',
                title: moduleName,
                html: `<p class="text-gray-600">Este módulo estará disponible próximamente.</p><p class="text-sm text-gray-400 mt-2">Estamos trabajando para habilitarlo lo antes posible.</p>`,
                confirmButtonText: window.premiumConfirmBtn('Entendido', 'check')
            });
        }
    };
}

// Global scope assignment
window.inventoryDashboard = inventoryDashboard;
