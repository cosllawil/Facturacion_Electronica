/**
 * General Reports Dashboard Alpine.js component and interactive features
 */

function reportGeneral() {
    return {
        init() {
            this.$nextTick(() => {
                this.initBarTooltips();
            });
        },

        initBarTooltips() {
            const tooltip = document.getElementById('barTooltip');
            if (!tooltip) return;

            document.querySelectorAll('.rep-bar-track').forEach(track => {
                const fill = track.querySelector('.rep-bar-fill');
                if (!fill) return;

                track.addEventListener('mouseenter', (e) => {
                    const val = fill.dataset.value || '';
                    const count = fill.dataset.count || '';
                    tooltip.innerHTML = `<strong>${val}</strong><br>${count}`;
                    tooltip.style.display = 'block';
                });

                track.addEventListener('mousemove', (e) => {
                    tooltip.style.top = (e.clientY - 50) + 'px';
                    tooltip.style.left = (e.clientX - tooltip.offsetWidth / 2) + 'px';
                });

                track.addEventListener('mouseleave', () => {
                    tooltip.style.display = 'none';
                });
            });
        }
    };
}

// Global initialization if Alpine is already loaded or via x-data
if (window.Alpine) {
    Alpine.data('reportGeneral', reportGeneral);
} else {
    document.addEventListener('alpine:init', () => {
        Alpine.data('reportGeneral', reportGeneral);
    });
}
