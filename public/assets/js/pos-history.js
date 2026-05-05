function openSaleDetail() {
    const modal = document.getElementById('modal-sale-detail');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeSaleDetail() {
    const modal = document.getElementById('modal-sale-detail');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

// Global key listeners for History
window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSaleDetail();
});

// Expose to window if needed for inline onclick
window.openSaleDetail = openSaleDetail;
window.closeSaleDetail = closeSaleDetail;
