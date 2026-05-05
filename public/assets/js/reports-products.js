/**
 * Reports - Products JavaScript - v1.1.1
 */
console.log('--- Reports - Products loaded v1.1.1 ---');

function initProductCharts(catData, topQtyData) {
    const formatSoles = (value) => 'S/ ' + value.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    // 1. Ingresos por Categoría (Bar)
    const revCtx = document.getElementById('revByCategoryChart');
    if (revCtx) {
        new Chart(revCtx, {
            type: 'bar',
            data: {
                labels: catData.map(d => d.category),
                datasets: [{
                    label: 'Ingresos',
                    data: catData.map(d => d.revenue),
                    backgroundColor: '#3b82f6',
                    borderRadius: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => formatSoles(ctx.raw)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6',
                            drawBorder: true,
                            borderDash: [4, 4]
                        },
                        border: { display: true, color: '#9ca3af' },
                        ticks: {
                            font: { size: 11 },
                            color: '#9ca3af',
                            callback: (val) => 'S/' + Math.floor(val / 1000) + 'k'
                        }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: true, color: '#9ca3af' },
                        ticks: {
                            font: { size: 11 },
                            color: '#6b7280'
                        }
                    }
                }
            }
        });
    }

    // 2. Distribución (Doughnut)
    const distCtx = document.getElementById('distByCategoryChart');
    if (distCtx) {
        const emptyCat = [{
            category: 'Sin ventas',
            revenue: 1,
            color: '#a855f7',
            pct: 0
        }];
        const ddData = catData.length > 0 ? catData : emptyCat;

        new Chart(distCtx, {
            type: 'doughnut',
            data: {
                labels: ddData.map(d => d.category),
                datasets: [{
                    data: ddData.map(d => d.revenue),
                    backgroundColor: ddData.map(d => d.color),
                    borderWidth: 0,
                    hoverOffset: catData.length > 0 ? 4 : 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'right',
                        onClick: (e, legendItem, legend) => {
                            const index = legendItem.index;
                            const ci = legend.chart;
                            if (ci.data.labels[index] === 'Sin ventas') {
                                const ds = ci.data.datasets[0];
                                ds.backgroundColor[index] = (ds.backgroundColor[index] === '#a855f7') ? '#f3f4f6' : '#a855f7';
                                ci.update();
                                return;
                            }
                            Chart.defaults.plugins.legend.onClick.call(this, e, legendItem, legend);
                        },
                        labels: {
                            boxWidth: 10,
                            usePointStyle: true,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        enabled: catData.length > 0,
                        callbacks: {
                            label: (ctx) => {
                                if (ddData[ctx.dataIndex].category === 'Sin ventas') return ' Sin movimientos registrados';
                                return ' ' + ddData[ctx.dataIndex].pct + '% (' + formatSoles(ctx.raw) + ')';
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Top 8 por Cantidad (Horizontal Bar)
    const topQtyCtx = document.getElementById('topByQtyChart');
    if (topQtyCtx) {
        new Chart(topQtyCtx, {
            type: 'bar',
            data: {
                labels: topQtyData.map(d => {
                    let name = d.name;
                    return name.length > 15 ? name.substring(0, 15) + '...' : name;
                }),
                datasets: [{
                    label: 'Unidades',
                    data: topQtyData.map(d => d.qty),
                    backgroundColor: topQtyData.map(d => d.color),
                    borderRadius: 4,
                    barPercentage: 0.7
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6',
                            drawBorder: true,
                            borderDash: [4, 4]
                        },
                        border: { display: true, color: '#9ca3af' },
                        ticks: {
                            font: { size: 11 },
                            color: '#9ca3af'
                        }
                    },
                    y: {
                        grid: { display: false },
                        border: { display: true, color: '#e5e7eb' },
                        ticks: {
                            font: { size: 11 },
                            color: '#374151'
                        }
                    }
                }
            }
        });
    }
}
