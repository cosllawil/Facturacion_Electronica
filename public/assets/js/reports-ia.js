document.addEventListener('alpine:init', () => {
    Alpine.data('ariaChat', () => ({
        messages: [],
        inputQuery: '',
        isTyping: false,
        suggestedChips: [
            '¿Cómo van las ventas de hoy?',
            '¿Cuál es mi producto más vendido?',
            '¿Qué productos tienen poco stock?',
            'Dame un resumen de ingresos del mes'
        ],

        init() {
            // Cargar historial si existe en localStorage
            const saved = localStorage.getItem('aria_history');
            if (saved) {
                this.messages = JSON.parse(saved);
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        async sendQuery(queryOverride = null) {
            const query = queryOverride || this.inputQuery.trim();
            if (!query || this.isTyping) return;

            // Reset input
            this.inputQuery = '';

            // Add user message
            this.messages.push({
                role: 'user',
                content: query
            });

            this.isTyping = true;
            this.$nextTick(() => this.scrollToBottom());

            try {
                const response = await fetch('/Facturacion_Electronica/api/consultas/ia', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ query: query })
                });

                const data = await response.json();

                if (data.success) {
                    this.messages.push({
                        role: 'assistant',
                        content: data.response
                    });
                } else {
                    this.messages.push({
                        role: 'assistant',
                        content: 'Lo siento, hubo un error al procesar tu consulta: ' + (data.error || 'Error desconocido')
                    });
                }
            } catch (error) {
                console.error('Aria Error:', error);
                this.messages.push({
                    role: 'assistant',
                    content: 'No pude conectarme con el servidor. Por favor, intenta de nuevo más tarde.'
                });
            } finally {
                this.isTyping = false;
                this.saveHistory();
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        resetChat() {
            if (typeof PremiumAlert === 'undefined') {
                if (confirm('¿Deseas borrar el historial?')) {
                    this.messages = [];
                    localStorage.removeItem('aria_history');
                }
                return;
            }

            PremiumAlert.fire({
                title: '¿Deseas borrar el historial?',
                html: 'Esta acción no se puede deshacer y se perderán todos los mensajes.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.premiumConfirmBtn ? premiumConfirmBtn('SÍ, BORRAR TODO', 'trash') : 'SÍ, BORRAR TODO',
                cancelButtonText: window.premiumCancelBtn ? premiumCancelBtn('CANCELAR', 'exit') : 'CANCELAR'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.messages = [];
                    localStorage.removeItem('aria_history');
                    this.$nextTick(() => this.scrollToBottom());
                }
            });
        },

        saveHistory() {
            localStorage.setItem('aria_history', JSON.stringify(this.messages));
        },

        scrollToBottom() {
            const container = this.$refs.chatContainer;
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }
        },

        renderMarkdown(content) {
            if (typeof marked !== 'undefined') {
                return marked.parse(content);
            }
            return content.replace(/\n/g, '<br>');
        }
    }));
});
