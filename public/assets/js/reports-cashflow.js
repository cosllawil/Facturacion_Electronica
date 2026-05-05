/**
 * Cash Flow Report Charts
 * Senior Level Implementation
 */
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('cashFlowChart');
    if (!ctx) return;

    const data = window.cashFlowData || [];
    const labels = data.map(d => d.label);
    const ingresos = data.map(d => d.ingresos);
    const egresos = data.map(d => d.egresos);
    const acumulado = data.map(d => d.acumulado);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Acumulado',
                    data: acumulado,
                    type: 'line',
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.08)',
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    tension: 0.3,
                    fill: true,
                    yAxisID: 'y1'
                },
                {
                    label: 'Ingresos',
                    data: ingresos,
                    backgroundColor: '#10b981',
                    borderRadius: 4,
                    barPercentage: 0.5,
                    categoryPercentage: 0.8
                },
                {
                    label: 'Egresos',
                    data: egresos,
                    backgroundColor: '#ef4444',
                    borderRadius: 4,
                    barPercentage: 0.5,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    align: 'center',
                    labels: {
                        usePointStyle: true,
                        padding: 30,
                        font: {
                            size: 13,
                            weight: '600',
                            family: 'Inter'
                        },
                        color: '#475569'
                    }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN' }).format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        autoSkip: true,
                        autoSkipPadding: 20,
                        maxRotation: 0,
                        minRotation: 0,
                        font: { size: 10, weight: '500' },
                        color: '#64748b'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5], color: '#f1f5f9' },
                    ticks: {
                        font: { size: 11 },
                        color: '#94a3b8',
                        callback: (value) => 'S/ ' + value
                    }
                },
                y1: {
                    type: 'linear',
                    display: false, // Internal axis for the line
                    position: 'right'
                }
            }
        }
    });
});
