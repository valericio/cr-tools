/**
 * CR Tools — charts.js
 * Configuraciones y helpers para Chart.js
 * 
 * @version 1.0.0
 */

'use strict';

// ── Paleta CR para gráficos ────────────────────────────────────
export const CRPalette = {
    primary:   '#003366',
    secondary: '#0056b3',
    accent:    '#00AEEF',
    success:   '#28a745',
    warning:   '#ffc107',
    danger:    '#dc3545',
    gradient(ctx, colorStart, colorEnd) {
        const g = ctx.createLinearGradient(0, 0, 0, 300);
        g.addColorStop(0, colorStart);
        g.addColorStop(1, colorEnd);
        return g;
    },
};

// ── Defaults globales Chart.js ─────────────────────────────────
export function applyChartDefaults() {
    if (typeof Chart === 'undefined') return;

    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

    Chart.defaults.font.family  = "'Inter', -apple-system, sans-serif";
    Chart.defaults.font.size    = 12;
    Chart.defaults.color        = isDark ? '#8b949e' : '#6b7280';
    Chart.defaults.borderColor  = isDark ? '#30363d' : '#e2e8f0';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.padding = 16;
    Chart.defaults.plugins.tooltip.backgroundColor   = isDark ? '#1c2230' : '#ffffff';
    Chart.defaults.plugins.tooltip.titleColor        = isDark ? '#e6edf3' : '#1f2937';
    Chart.defaults.plugins.tooltip.bodyColor         = isDark ? '#8b949e' : '#6b7280';
    Chart.defaults.plugins.tooltip.borderColor       = isDark ? '#30363d' : '#e2e8f0';
    Chart.defaults.plugins.tooltip.borderWidth       = 1;
    Chart.defaults.plugins.tooltip.cornerRadius      = 8;
    Chart.defaults.plugins.tooltip.padding           = 10;
    Chart.defaults.animation.duration                = 600;
    Chart.defaults.animation.easing                  = 'easeInOutQuart';
}

// ── IPC Histórico Chart ────────────────────────────────────────
export function createIPCChart(canvasId, labels, values) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') return null;

    applyChartDefaults();

    const ctx = canvas.getContext('2d');
    const gradientFill = CRPalette.gradient(ctx, 'rgba(0,174,239,0.25)', 'rgba(0,174,239,0.02)');

    return new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label:             'IPC Mensual (%)',
                data:              values,
                borderColor:       CRPalette.accent,
                backgroundColor:   gradientFill,
                borderWidth:       2.5,
                pointBackgroundColor: CRPalette.accent,
                pointBorderColor:  '#fff',
                pointBorderWidth:  2,
                pointRadius:       5,
                pointHoverRadius:  8,
                tension:           0.4,
                fill:              true,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 2.2,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` IPC: ${ctx.parsed.y.toFixed(2)}%`,
                        title: (items) => items[0].label,
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { maxRotation: 45, font: { size: 11 } },
                },
                y: {
                    grid: { color: Chart.defaults.borderColor },
                    ticks: {
                        callback: (v) => v.toFixed(1) + '%',
                        font:     { size: 11 },
                    },
                },
            },
        },
    });
}

// ── Interés Compuesto Chart (curva de crecimiento) ─────────────
export function createInteresChart(canvasId, labels, capitalData, montoData) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') return null;

    applyChartDefaults();
    const ctx = canvas.getContext('2d');

    const gradMonto   = CRPalette.gradient(ctx, 'rgba(0,174,239,0.3)',  'rgba(0,174,239,0.02)');
    const gradCapital = CRPalette.gradient(ctx, 'rgba(0,51,102,0.15)',  'rgba(0,51,102,0.02)');

    return new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label:           'Monto final',
                    data:            montoData,
                    borderColor:     CRPalette.accent,
                    backgroundColor: gradMonto,
                    borderWidth:     2.5,
                    tension:         0.4,
                    fill:            true,
                    pointRadius:     4,
                    pointHoverRadius:7,
                },
                {
                    label:           'Capital inicial',
                    data:            capitalData,
                    borderColor:     CRPalette.primary,
                    backgroundColor: gradCapital,
                    borderWidth:     2,
                    borderDash:      [6, 3],
                    tension:         0,
                    fill:            true,
                    pointRadius:     0,
                    pointHoverRadius:5,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 2,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: true, position: 'top' },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const v = new Intl.NumberFormat('es-CL', {
                                style: 'currency', currency: 'CLP', maximumFractionDigits: 0
                            }).format(ctx.parsed.y);
                            return ` ${ctx.dataset.label}: ${v}`;
                        },
                    },
                },
            },
            scales: {
                x: {
                    grid:  { display: false },
                    ticks: { font: { size: 11 } },
                    title: { display: true, text: 'Años', font: { size: 12 } },
                },
                y: {
                    grid:  { color: Chart.defaults.borderColor },
                    ticks: {
                        callback: (v) => new Intl.NumberFormat('es-CL', {
                            notation: 'compact', compactDisplay: 'short', currency: 'CLP'
                        }).format(v),
                        font: { size: 11 },
                    },
                },
            },
        },
    });
}

// ── Sueldo Breakdown Chart (donut) ─────────────────────────────
export function createSueldoChart(canvasId, liquido, descAfp, descSalud, descAfc) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') return null;

    applyChartDefaults();

    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

    return new Chart(canvas.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Sueldo Líquido', 'AFP', 'Salud', 'AFC'],
            datasets: [{
                data: [liquido, descAfp, descSalud, descAfc].map(v => Math.max(0, v)),
                backgroundColor: [
                    'rgba(0,174,239,0.85)',
                    'rgba(0,51,102,0.8)',
                    'rgba(40,167,69,0.8)',
                    'rgba(255,193,7,0.8)',
                ],
                borderColor:    isDark ? '#1c2230' : '#ffffff',
                borderWidth:    3,
                hoverOffset:    8,
            }],
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: { position: 'right', display: true },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const v = new Intl.NumberFormat('es-CL', {
                                style: 'currency', currency: 'CLP', maximumFractionDigits: 0
                            }).format(ctx.raw);
                            return ` ${ctx.label}: ${v}`;
                        },
                    },
                },
            },
        },
    });
}
