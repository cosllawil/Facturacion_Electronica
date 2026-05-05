/**
 * Reports - Sales JavaScript
 * Handles Chart.js and custom SVG/DOM chart initializations
 */

function initSalesCharts(data) {
    const { tendencia, posVsOnline, tipoComp, actPorHora } = data;

    // 1. TENDENCIA DE INGRESOS — Line/Area dual eje
    (function() {
        const canvas = document.getElementById('tendenciaCanvas');
        if (!canvas || !tendencia.length) return;

        const labels = tendencia.map(d => d.label);
        const ingresos = tendencia.map(d => parseFloat(d.ingresos));
        const tickets = tendencia.map(d => parseFloat(d.ticket_prom));

        const fmtMoney = (v) => {
            if (v >= 1000) return 'S/' + Math.round(v / 1000) + 'k';
            return 'S/' + Math.round(v);
        };

        new Chart(canvas, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                        label: 'Ingresos',
                        data: ingresos,
                        yAxisID: 'yIngresos',
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139,92,246,0.08)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#8b5cf6',
                        borderWidth: 2,
                        order: 2,
                    },
                    {
                        label: 'Ticket Promedio',
                        data: tickets,
                        yAxisID: 'yTicket',
                        borderColor: '#10b981',
                        backgroundColor: 'transparent',
                        fill: false,
                        tension: 0.4,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#10b981',
                        borderWidth: 2,
                        borderDash: [5, 3],
                        order: 1,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleColor: '#f9fafb',
                        bodyColor: '#d1d5db',
                        padding: 10,
                        callbacks: {
                            label: ctx => {
                                const v = ctx.parsed.y;
                                return ' ' + ctx.dataset.label + ': S/ ' + v.toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: '#f3f4f6', drawBorder: false },
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 10 },
                            maxTicksLimit: 10,
                            maxRotation: 0,
                        }
                    },
                    yIngresos: {
                        position: 'left',
                        grid: { color: '#f3f4f6', drawBorder: false },
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 10 },
                            callback: fmtMoney,
                            maxTicksLimit: 5,
                        }
                    },
                    yTicket: {
                        position: 'right',
                        grid: { display: false },
                        ticks: {
                            color: '#10b981',
                            font: { size: 10 },
                            callback: v => 'S/' + Math.round(v),
                            maxTicksLimit: 5,
                        }
                    }
                }
            }
        });
    })();

    // 2. POS vs ONLINE — Barras agrupadas
    (function() {
        const canvas = document.getElementById('posVsOnlineCanvas');
        if (!canvas || !posVsOnline.length) return;

        const vis = posVsOnline.length > 31 ? posVsOnline.slice(-31) : posVsOnline;
        const labels = vis.map(d => d.label);

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                        label: 'Ventas POS',
                        data: vis.map(d => d.pos),
                        backgroundColor: '#3b82f6',
                        borderRadius: 3,
                        borderSkipped: false,
                    },
                    {
                        label: 'Pedidos Online',
                        data: vis.map(d => d.online),
                        backgroundColor: '#8b5cf6',
                        borderRadius: 3,
                        borderSkipped: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleColor: '#f9fafb',
                        bodyColor: '#d1d5db',
                        padding: 10,
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 9 },
                            maxTicksLimit: 8,
                            maxRotation: 0
                        }
                    },
                    y: {
                        grid: { color: '#f3f4f6', drawBorder: false },
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 10 },
                            precision: 0,
                            maxTicksLimit: 5
                        }
                    }
                }
            }
        });
    })();

    // 3. DONUT Tipo Comprobante (SVG manual)
    (function() {
        const dcSvg = document.getElementById('donutComp');
        if (!dcSvg || !tipoComp.length) return;
        const cx = 70, cy = 70, r = 50, sw = 22;
        const circum = 2 * Math.PI * r;
        let offset = 0;
        let html = '';
        tipoComp.forEach(tc => {
            const pct = parseFloat(tc.pct) || 0;
            const dash = (pct / 100) * circum;
            html += `<circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="${tc.color}" stroke-width="${sw}"
            stroke-dasharray="${dash} ${circum-dash}"
            stroke-dashoffset="${circum/4 - offset}" transform="rotate(-90 ${cx} ${cy})"/>`;
            offset += dash;
        });
        const first = tipoComp[0];
        html += `<text x="${cx}" y="${cy-4}" text-anchor="middle" font-size="9" font-weight="700" fill="#6b7280">${first.tipo}</text>
             <text x="${cx}" y="${cy+11}" text-anchor="middle" font-size="14" font-weight="800" fill="#111827">${first.pct}%</text>`;
        dcSvg.innerHTML = html;
    })();

    // 4. ACTIVIDAD POR HORA — Barras verticales
    (function() {
        const horaC = document.getElementById('horaChart');
        if (!horaC || !actPorHora.length) return;
        const maxH = Math.max(...actPorHora.map(d => d.cnt), 1);
        let bars = '<div class="sv-hora-chart">';
        actPorHora.forEach(d => {
            const h = Math.max(3, Math.round((d.cnt / maxH) * 90));
            bars += `<div class="sv-hora-col" title="${d.hora}h: ${d.cnt} ventas">
            <div class="sv-hora-bar" style="height:${h}px;background:${d.cnt>0?'#f59e0b':'#e5e7eb'}"></div>
        </div>`;
        });
        bars += '</div>';
        let lblRow = '<div style="display:flex;gap:3px;margin-top:.3rem">';
        actPorHora.forEach((d, i) => {
            lblRow += `<div style="flex:1;text-align:center;font-size:.5rem;color:#9ca3af">${[0,3,6,9,12,15,18,21].includes(i)?d.hora+'h':''}</div>`;
        });
        lblRow += '</div>';
        horaC.innerHTML = bars + lblRow;
    })();
}

function exportarExcelVentas() {
    const form = document.getElementById('sv-filter-form');
    if (!form) return;
    const params = new URLSearchParams(new FormData(form)).toString();
    window.location.href = window.location.pathname.replace(/\/$/, '') + '/exportar?' + params;
}
