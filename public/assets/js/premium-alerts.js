/**
 * FactuRix Premium Alerts - Refined Design
 * Version: 4.4.0
 */

// Global CSS Injection with Balanced Specificity
if (!window.premiumStyleInjected) {
    window.premiumStyleInjected = true;
    const premiumStyle = document.createElement('style');
    premiumStyle.id = 'premium-alert-styles';
    premiumStyle.innerHTML = `
    /* POPUP CONTAINER - Force clean slate */
    .swal2-container {
        z-index: 1100000 !important;
    }
    
    .swal2-container.swal2-center > .swal2-popup.premium-swal-popup {
        border-radius: 28px !important;
        padding: 2.5rem !important;
        width: 480px !important;
        border: none !important;
        box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.15) !important;
        background: #ffffff !important;
        overflow: hidden !important;
        position: relative !important;
    }

    /* HEADER FIX */
    .swal2-container .premium-swal-popup .swal2-header {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
    }

    /* ICON FIX */
    .swal2-container .premium-swal-popup .swal2-icon {
        border-width: 2px !important;
        margin: 1rem auto 1rem auto !important;
        transform: scale(0.9) !important;
        position: relative !important;
        display: flex !important;
    }

    /* Premium Title */
    div.swal2-container .premium-swal-title {
        font-family: 'Inter', sans-serif !important;
        font-size: 22px !important;
        font-weight: 800 !important;
        color: #111827 !important;
        letter-spacing: -0.03em !important;
        margin-bottom: 0.6rem !important;
    }

    /* Description text */
    div.swal2-container .premium-swal-html {
        font-family: 'Inter', sans-serif !important;
        font-size: 14.5px !important;
        font-weight: 500 !important;
        color: #64748b !important;
        line-height: 1.5 !important;
        margin-bottom: 0px !important;
    }
    
    /* Actions container */
    div.swal2-container .premium-swal-actions {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 0.75rem !important;
        margin-top: 2.25rem !important;
        margin-bottom: 0.5rem !important;
        width: 100% !important;
    }

    /* Premium Confirm Button - Exact Maroon */
    div.swal2-container .premium-btn-confirm {
        background-color: #A30D2D !important;
        color: #ffffff !important;
        border-radius: 0.75rem !important; /* rounded-xl */
        padding: 0.75rem 1.25rem !important; /* py-3 px-5 */
        font-weight: 600 !important; /* font-semibold */
        font-size: 0.75rem !important; /* text-xs */
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important; /* tracking-widest */
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        border: none !important;
        box-shadow: 0 10px 15px -3px rgba(127, 29, 29, 0.2), 0 4px 6px -4px rgba(127, 29, 29, 0.1) !important; /* shadow-lg shadow-red-900/20 */
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.5rem !important; /* gap-2 */
        order: 2 !important;
    }

    div.swal2-container .premium-btn-confirm:hover {
        transform: translateY(-1px) !important;
        background-color: #801c3dE6 !important; /* hover:bg-[#801c3d]/90 */
        box-shadow: 0 20px 25px -5px rgba(127, 29, 29, 0.1) !important;
    }

    /* Cancel Button - Exact Amber #F59E0B */
    div.swal2-container .premium-btn-cancel {
        background-color: #f59e0b !important;
        color: #ffffff !important;
        border-radius: 0.75rem !important; /* rounded-xl */
        padding: 0.75rem 1.25rem !important; /* py-3 px-5 */
        font-weight: 600 !important; /* font-semibold */
        font-size: 0.75rem !important; /* text-xs */
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important; /* tracking-widest */
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        border: none !important;
        box-shadow: 0 10px 15px -3px rgba(127, 29, 29, 0.2), 0 4px 6px -4px rgba(127, 29, 29, 0.1) !important; /* shadow-lg shadow-red-900/20 */
        cursor: pointer !important;
        display: none !important; /* Hide by default */
        align-items: center !important;
        justify-content: center !important;
        gap: 0.5rem !important; /* gap-2 */
        order: 1 !important;
    }

    /* Show only if SweetAlert2 explicitly shows it */
    div.swal2-container .swal2-actions:not([style*="display: none"]) .premium-btn-cancel:not([style*="display: none"]) {
        display: inline-flex !important;
    }

    div.swal2-container .premium-btn-cancel:hover {
        transform: translateY(-1px) !important;
        background-color: #f59e0be6 !important; /* hover:bg-[#F59E0B]/90 */
        box-shadow: 0 20px 25px -5px rgba(127, 29, 29, 0.1) !important;
    }

    /* Animations */
    .animate-in { animation-duration: 300ms; animation-fill-mode: both; }
    .fade-in { animation-name: premiumFadeIn; }
    .zoom-in { animation-name: premiumZoomIn; }
    @keyframes premiumFadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes premiumZoomIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
`;
    document.head.appendChild(premiumStyle);
}

/**
 * Helper to generate the premium confirmation button content
 */
window.premiumConfirmBtn = (text = 'Entendido', type = 'check') => {
    const icons = {
        check: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><polyline points='20 6 9 17 4 12'></polyline></svg>`,
        exit: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><line x1='18' y1='6' x2='6' y2='18'></line><line x1='6' y1='6' x2='18' y2='18'></line></svg>`,
        xmark: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><line x1='18' y1='6' x2='6' y2='18'></line><line x1='6' y1='6' x2='18' y2='18'></line></svg>`,
        plus: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><line x1='12' y1='5' x2='12' y2='19'></line><line x1='5' y1='12' x2='19' y2='12'></line></svg>`,
        copy: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><rect x='9' y='9' width='13' height='13' rx='2' ry='2'></rect><path d='M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1'></path></svg>`,
        trash: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><path d='M3 6h18'/><path d='M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6'/><path d='M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2'/><line x1='10' y1='11' x2='10' y2='17'/><line x1='14' y1='11' x2='14' y2='17'/></svg>`,
        'paper-plane': `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z" /><path d="M22 2 11 13" /></svg>`
    };

    return `
        <span>${text}</span>
        ${icons[type] || icons.check}
    `;
};

window.premiumCancelBtn = (text = 'Cancelar', type = 'exit') => {
    const icons = {
        exit: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><line x1='18' y1='6' x2='6' y2='18'></line><line x1='6' y1='6' x2='18' y2='18'></line></svg>`,
        back: `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><path d='M19 12H5M12 19l-7-7 7-7'/></svg>`,
        ban: `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>`
    };
    return `
        <span>${text}</span>
        ${icons[type] || icons.exit}
    `;
};

const PremiumOptions = {
    buttonsStyling: false,
    reverseButtons: true,
    showCancelButton: false,
    confirmButtonText: window.premiumConfirmBtn('Entendido', 'check'),
    cancelButtonText: window.premiumCancelBtn('Cancelar', 'exit'), // DEFAULT CANCEL TEXT AND ICON
    customClass: {
        popup: 'premium-swal-popup',
        title: 'premium-swal-title',
        htmlContainer: 'premium-swal-html',
        actions: 'premium-swal-actions',
        confirmButton: 'premium-btn-confirm',
        cancelButton: 'premium-btn-cancel'
    },
    padding: '0'
};

window.PremiumAlert = Swal.mixin(PremiumOptions);

console.log('FactuRix Premium Alerts v12.0 Loaded - Standardized Cancel Icons');
