/**
 * Customers Report Alpine.js component and utilities
 */

document.addEventListener('alpine:init', () => {
    Alpine.data('customersReport', (config = {}) => ({
        topBuyers: config.topBuyers || [],
        growth: config.growth || [],
        offset: config.offset || 0,
        
        formatMoney(amount) {
            return 'S/ ' + parseFloat(amount).toLocaleString('es-PE', { 
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        getRankClass(index) {
            if (this.offset > 0) return 'bg-gray-100 text-gray-500';
            
            switch(index) {
                case 0: return 'bg-amber-100 text-amber-700 ring-2 ring-amber-50';
                case 1: return 'bg-slate-100 text-slate-700 ring-2 ring-slate-50';
                case 2: return 'bg-orange-100 text-orange-700 ring-2 ring-orange-50';
                default: return 'bg-gray-100 text-gray-500';
            }
        },

        getGrowthWidth(val) {
            const maxVal = Math.max(...this.growth.map(m => m.val)) || 1;
            return Math.max(5, (val / maxVal) * 100) + '%';
        }
    }));
});
