<?php
/**
 * IPC Chile — CR Tools
 * 
 * @package CRTools
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'IPC Chile — Índice de Precios al Consumidor — CR Tools';
$pageDescription = 'Consulta el IPC de Chile (Índice de Precios al Consumidor) actual e histórico. Gráfico interactivo de variaciones mensuales.';
$pageKeywords    = 'ipc chile, inflacion chile, indice precios consumidor, ipc mensual historico';
$bodyClass       = 'tool-page';

require_once INCLUDES_DIR . 'header.php';
require_once INCLUDES_DIR . 'nav.php';
?>

<main id="main-content">
    <div class="page-header">
        <div class="container-xl">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="/"><i class="fa-solid fa-house-chimney me-1"></i>Inicio</a>
                <i class="fa-solid fa-chevron-right fa-xs"></i>
                <span>IPC Chile</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-arrow-trend-up me-2 text-accent"></i>IPC Chile — Histórico
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <!-- Current IPC -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="indicator-card animate-fade-in-up text-center">
                        <div id="ipcSourceBadge" class="mb-2">
                            <div class="skeleton" style="height:22px;width:120px;margin:0 auto;"></div>
                        </div>
                        <div class="text-secondary small mb-1">
                            <i class="fa-solid fa-chart-line me-1"></i>IPC Variación Mensual — Último dato disponible
                        </div>
                        <div class="indicator-card-value" id="ipcValorDisplay">Cargando...</div>
                        <div class="indicator-card-date" id="ipcFechaDisplay">
                            <i class="fa-solid fa-calendar me-1"></i>—
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-10">
                    <div class="chart-container animate-fade-in-up stagger-2">
                        <div class="chart-title">
                            <i class="fa-solid fa-chart-area me-2"></i>IPC Mensual — Últimos 12 Meses (%)
                        </div>
                        <canvas id="ipcChart" aria-label="Gráfico IPC histórico Chile"></canvas>
                        <p class="text-center text-muted small mt-3" id="ipcChartHelper">
                            <i class="fa-solid fa-circle-notch fa-spin me-1"></i>Cargando datos...
                        </p>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="calc-card animate-fade-in-up stagger-3">
                        <div class="p-4">
                            <h3 class="fs-6 fw-700 mb-3 chart-title">
                                <i class="fa-solid fa-table me-2"></i>Detalle IPC Mensual
                            </h3>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover" id="ipcTable" style="font-size:0.85rem">
                                    <thead>
                                        <tr>
                                            <th class="text-secondary fw-600">Período</th>
                                            <th class="text-secondary fw-600 text-end">Variación (%)</th>
                                            <th class="text-secondary fw-600">Tendencia</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ipcTableBody">
                                        <tr><td colspan="3" class="text-center text-muted py-4">Cargando...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script type="module">
import { createIPCChart } from '/assets/js/charts.js';

async function loadIPC() {
    try {
        const res  = await fetch('/api/ipc.php', { signal: AbortSignal.timeout(10000) });
        const data = await res.json();

        if (data.actual !== undefined) {
            document.getElementById('ipcValorDisplay').textContent = data.actual.toFixed(2) + '%';
            document.getElementById('ipcFechaDisplay').textContent = '📅 ' + (data.fecha ?? '—');

            const badge = document.getElementById('ipcSourceBadge');
            badge.innerHTML = data.source === 'demo'
                ? '<span class="indicator-badge-demo"><i class="fa-solid fa-flask me-1"></i>Modo demo</span>'
                : '<span class="indicator-badge-live">Datos en tiempo real</span>';
        }

        if (Array.isArray(data.historico) && data.historico.length) {
            const labels = data.historico.map(d => {
                if (!d.fecha) return '—';
                const parts = d.fecha.split('-');
                const months = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
                return (months[parseInt(parts[1]) - 1] ?? d.fecha) + ' ' + (parts[0] ?? '');
            });
            const values = data.historico.map(d => d.valor);

            createIPCChart('ipcChart', labels, values);
            document.getElementById('ipcChartHelper').style.display = 'none';

            // Table
            const tbody = document.getElementById('ipcTableBody');
            tbody.innerHTML = '';
            const rows = [...data.historico].reverse();
            rows.forEach((d, i) => {
                const prev  = rows[i + 1];
                const trend = !prev ? '' : d.valor > prev.valor ? '↑' : d.valor < prev.valor ? '↓' : '→';
                const color = d.valor > 0 ? 'text-danger' : d.valor < 0 ? 'text-success' : '';
                tbody.innerHTML += `
                    <tr>
                        <td class="fw-600">${labels[data.historico.length - 1 - i]}</td>
                        <td class="text-end font-mono fw-700 ${color}">${d.valor.toFixed(2)}%</td>
                        <td class="fw-700 ${d.valor > 0 ? 'text-danger' : 'text-success'}">${trend}</td>
                    </tr>`;
            });
        }
    } catch (e) {
        document.getElementById('ipcValorDisplay').textContent = 'Sin datos';
        document.getElementById('ipcChartHelper').textContent = 'No se pudieron cargar los datos. Intente más tarde.';
        document.getElementById('ipcChartHelper').style.display = '';
    }
}

loadIPC();
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
