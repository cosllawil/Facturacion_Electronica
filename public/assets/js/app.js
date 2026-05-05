/**
 * Global App Logic for FactuRix
 */

// Sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('main-content');
    if (!sidebar || !main) return;

    if (sidebar.classList.contains('w-64')) {
        sidebar.classList.replace('w-64', 'w-0');
        sidebar.classList.add('-translate-x-full');
        main.classList.replace('ml-64', 'ml-0');
    } else {
        sidebar.classList.replace('w-0', 'w-64');
        sidebar.classList.remove('-translate-x-full');
        main.classList.replace('ml-0', 'ml-64');
    }
}

// Global Search
function openGlobalSearch() {
    const modal = document.getElementById('global-search-modal');
    const content = document.getElementById('search-modal-content');
    if (!modal || !content) return;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
        const input = document.getElementById('global-search-input');
        if (input) input.focus();
    }, 10);
}

function closeGlobalSearch() {
    const modal = document.getElementById('global-search-modal');
    const content = document.getElementById('search-modal-content');
    if (!modal || !content) return;

    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

// Shortcuts
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        openGlobalSearch();
    }
    if (e.key === 'Escape') {
        closeGlobalSearch();
    }
});

// Logout
function confirmLogout() {
    if (typeof PremiumAlert === 'undefined') {
        if (confirm('¿Deseas salir?')) showLogoutEffect();
        return;
    }

    PremiumAlert.fire({
        title: '¿Deseas salir?',
        html: "Se cerrará tu sesión actual en FactuRix.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: window.premiumConfirmBtn ? premiumConfirmBtn('Sí, salir ahora', 'exit') : 'Sí, salir',
        cancelButtonText: window.premiumCancelBtn ? premiumCancelBtn('Cancelar') : 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            showLogoutEffect();
        }
    });
}

function showLogoutEffect() {
    const overlay = document.getElementById('logout-overlay');
    if (overlay) {
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    }

    setTimeout(() => {
        window.location.href = '/Facturacion_Electronica/logout';
    }, 1200);
}

// Security / UI UX
document.addEventListener('contextmenu', event => event.preventDefault());

// Sidebar Submenus
function toggleSubmenu(id) {
    const submenu = document.getElementById(id);
    const arrow = document.getElementById('arrow-' + id.replace('submenu-', ''));
    if (!submenu) return;

    const allSubmenus = document.querySelectorAll('[id^="submenu-"]');
    const allArrows = document.querySelectorAll('[id^="arrow-"]');

    // Close other submenus
    allSubmenus.forEach(sub => {
        if (sub.id !== id) {
            sub.classList.add('hidden');
            sub.style.maxHeight = '0';
        }
    });

    allArrows.forEach(arr => {
        if (arr.id !== 'arrow-' + id.replace('submenu-', '')) {
            arr.style.transform = 'rotate(0deg)';
            arr.style.opacity = '0.5';
        }
    });

    if (submenu.classList.contains('hidden')) {
        submenu.classList.remove('hidden');
        submenu.style.maxHeight = submenu.scrollHeight + "px";
        if (arrow) {
            arrow.style.transform = 'rotate(180deg)';
            arrow.style.opacity = '1';
        }
    } else {
        submenu.classList.add('hidden');
        submenu.style.maxHeight = '0';
        if (arrow) {
            arrow.style.transform = 'rotate(0deg)';
            arrow.style.opacity = '0.5';
        }
    }
}

// Initialize on Load
document.addEventListener('DOMContentLoaded', () => {
    // Submenus
    const activeSubmenu = document.querySelector('.sidebar-active')?.closest('[id^="submenu-"]');
    if (activeSubmenu) {
        activeSubmenu.classList.remove('hidden');
        activeSubmenu.style.maxHeight = activeSubmenu.scrollHeight + "px";
        const arrow = document.getElementById('arrow-' + activeSubmenu.id.replace('submenu-', ''));
        if (arrow) {
            arrow.style.transform = 'rotate(180deg)';
            arrow.style.opacity = '1';
        }
    }

    // Dark Mode Toggle Mockup
    const themeBtn = document.querySelector('button:has(svg path[d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"])');
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const dot = themeBtn.querySelector('.absolute');
            const bg = themeBtn.querySelector('.w-8');
            if (dot && bg) {
                if (dot.classList.contains('left-1')) {
                    dot.classList.replace('left-1', 'right-1');
                    bg.classList.replace('bg-gray-200', 'bg-primary');
                } else {
                    dot.classList.replace('right-1', 'left-1');
                    bg.classList.replace('bg-primary', 'bg-gray-200');
                }
            }
        });
    }
});

// Aria IA Chat Component
// Aria IA Global Store
document.addEventListener('alpine:init', () => {
    Alpine.store('aria', {
        open: false,
        toggle() { this.open = !this.open },
        close() { this.open = false },
        openDrawer() { this.open = true }
    });

    Alpine.data('ariaChat', () => ({
        messages: [],
        inputQuery: '',
        isTyping: false,
        suggestedChips: [
            { text: '¿Cómo van las ventas de hoy?', icon: 'trending-up' },
            { text: '¿Cuál es mi producto más vendido?', icon: 'award' },
            { text: '¿Qué productos tienen poco stock?', icon: 'alert-triangle' },
            { text: 'Dame un resumen de ingresos del mes', icon: 'bar-chart' }
        ],

        getIcon(name) {
            const icons = {
                'trending-up': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>',
                'award': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>',
                'alert-triangle': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
                'bar-chart': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"></line><line x1="18" y1="20" x2="18" y2="4"></line><line x1="6" y1="20" x2="6" y2="16"></line></svg>'
            };
            return icons[name] || '';
        },

        init() {
            const saved = localStorage.getItem('aria_history');
            if (saved) {
                this.messages = JSON.parse(saved);
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        async sendQuery(queryOverride = null) {
            const query = queryOverride || this.inputQuery.trim();
            if (!query || this.isTyping) return;

            this.inputQuery = '';
            this.messages.push({ role: 'user', content: query });
            this.isTyping = true;
            this.$nextTick(() => this.scrollToBottom());

            try {
                const response = await fetch('/Facturacion_Electronica/api/consultas/ia', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ query: query })
                });

                const data = await response.json();
                if (data.success) {
                    this.messages.push({ role: 'assistant', content: data.response });
                } else {
                    this.messages.push({ role: 'assistant', content: 'Lo siento, hubo un error.' });
                }
            } catch (error) {
                this.messages.push({ role: 'assistant', content: 'Error de conexión.' });
            } finally {
                this.isTyping = false;
                this.saveHistory();
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        resetChat() {
            if (typeof PremiumAlert !== 'undefined') {
                PremiumAlert.fire({
                    title: '¿Reiniciar chat?',
                    text: 'Se borrará el historial de la conversación.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: window.premiumConfirmBtn ? premiumConfirmBtn('Sí, borrar', 'trash') : 'Sí, borrar',
                    cancelButtonText: window.premiumCancelBtn ? premiumCancelBtn('Cancelar', 'exit') : 'Cancelar'
                }).then(result => {
                    if (result.isConfirmed) {
                        this.messages = [];
                        localStorage.removeItem('aria_history');
                    }
                });
            } else if (confirm('¿Reiniciar chat?')) {
                this.messages = [];
                localStorage.removeItem('aria_history');
            }
        },

        saveHistory() {
            localStorage.setItem('aria_history', JSON.stringify(this.messages));
        },

        scrollToBottom() {
            setTimeout(() => {
                const ids = ['chat-container', 'drawer-chat-container'];
                ids.forEach(id => {
                    const container = document.getElementById(id);
                    if (container) {
                        container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
                    }
                });
            }, 100);
        },

        renderMarkdown(content) {
            if (typeof marked !== 'undefined') return marked.parse(content);
            return content.replace(/\n/g, '<br>');
        }
    }));
});
