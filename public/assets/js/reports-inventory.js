/**
 * Inventory Report Alpine.js component and utilities
 */

document.addEventListener('alpine:init', () => {
    Alpine.data('inventoryReport', (initialAlerts = []) => ({
        inventoryAlerts: initialAlerts,
        page: 1,
        limit: 5,
        
        get totalPages() {
            return Math.ceil(this.inventoryAlerts.length / this.limit) || 1;
        },
        
        get pagedAlerts() {
            let start = (this.page - 1) * this.limit;
            return this.inventoryAlerts.slice(start, start + this.limit);
        },

        nextPage() {
            if (this.page < this.totalPages) {
                this.page++;
            }
        },

        prevPage() {
            if (this.page > 1) {
                this.page--;
            }
        }
    }));
});
