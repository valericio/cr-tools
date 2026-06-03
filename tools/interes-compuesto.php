<?php
/**
 * Interés Compuesto — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'Calculadora Interés Compuesto — CR Tools';
$pageDescription = 'Calcula el interés compuesto con gráfico de crecimiento. M = C × (1 + r/n)^(n×t). Capitalización mensual, anual y más.';
$pageKeywords    = 'calculadora interes compuesto, interes compuesto chile, capital final interes, monto final inversión';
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
                <span>Interés Compuesto</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-chart-area me-2 text-accent"></i>Calculadora Interés Compuesto
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <div class="row g-4">
                <!-- Calculator -->
                <div class="col-lg-6">
                    <div class="calc-card animate-fade-in-up">
                        <div class="calc-header">
                            <div class="calc-header-icon"><i class="fa-solid fa-chart-area"></i></div>
                            <h2>Interés Compuesto</h2>
                            <p>M = C × (1 + r/n)<sup>n×t</sup></p>
                        </div>
                        <div class="calc-body">
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label-cr" for="icCapital">Capital Inicial</label>
                                    <div class="d-flex gap-1">
                                        <span class="input-prefix">$</span>
                                        <input type="number" class="input-cr" id="icCapital"
                                               placeholder="1.000.000" min="0" oninput="IC.calcular()">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label-cr" for="icTasa">Tasa Anual</label>
                                    <div class="d-flex gap-1">
                                        <input type="number" class="input-cr" id="icTasa"
                                               placeholder="5" min="0" max="100" step="0.1" oninput="IC.calcular()">
                                        <span class="input-suffix">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label-cr" for="icTiempo">Tiempo (años)</label>
                                    <input type="number" class="input-cr" id="icTiempo"
                                           placeholder="10" min="0" max="100" step="1" oninput="IC.calcular()">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label-cr" for="icN">Capitalización</label>
                                    <select class="input-cr" id="icN" onchange="IC.calcular()">
                                        <option value="1">Anual</option>
                                        <option value="2">Semestral</option>
                                        <option value="4">Trimestral</option>
                                        <option value="12" selected>Mensual</option>
                                        <option value="52">Semanal</option>
                                        <option value="365">Diaria</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Results -->
                            <div class="d-flex flex-column gap-3" aria-live="polite">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="stat-card">
                                            <div class="stat-value" id="icRCapital">$0</div>
                                            <div class="stat-label">Capital</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card">
                                            <div class="stat-value" style="color:var(--cr-accent)" id="icRInteres">$0</div>
                                            <div class="stat-label">Interés ganado</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="result-card result-total">
                                    <span class="result-label">Monto Final</span>
                                    <span class="result-value font-mono" id="icRMonto">$0</span>
                                    <span class="result-sub" id="icRFactor">Factor de crecimiento: —</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4 flex-wrap">
                                <button class="btn btn-cr-accent" onclick="IC.copiar()">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="IC.limpiar()">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart -->
                <div class="col-lg-6">
                    <div class="d-flex flex-column gap-3">
                        <div class="calc-card animate-fade-in-up stagger-2">
                            <div class="p-4">
                                <h3 class="chart-title">
                                    <i class="fa-solid fa-chart-line me-2"></i>Curva de Crecimiento
                                </h3>
                                <canvas id="interesChart" aria-label="Gráfico interés compuesto"></canvas>
                                <p class="text-center text-muted small mt-2" id="chartHelper">
                                    Ingresa los datos para ver la curva de crecimiento
                                </p>
                            </div>
                        </div>

                        <div class="calc-card animate-fade-in-up stagger-3">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3">
                                    <i class="fa-solid fa-bolt me-2 text-accent"></i>Diferencia con Interés Simple
                                </h3>
                                <div class="row g-2 text-center">
                                    <div class="col-6">
                                        <div class="p-3 rounded-cr" style="background:var(--surface-1);border:1px solid var(--surface-border)">
                                            <div class="small text-secondary mb-1">Interés Simple</div>
                                            <div class="font-mono fw-700" id="cmpSimple">—</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 rounded-cr" style="background:rgba(0,174,239,0.08);border:1px solid rgba(0,174,239,0.2)">
                                            <div class="small text-secondary mb-1">Interés Compuesto</div>
                                            <div class="font-mono fw-700 text-accent" id="cmpCompuesto">—</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-2">
                                    <small class="text-secondary">Diferencia: <strong class="text-accent" id="cmpDiff">—</strong></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script type="module">
import { Fmt, copyToClipboard } from '/assets/js/app.js';
import { InteresCompuesto, InteresSimple, DOM } from '/assets/js/tools.js';
import { createInteresChart } from '/assets/js/charts.js';

let chart = null;

const IC = {
    calcular() {
        const c = DOM.numVal('icCapital');
        const r = DOM.numVal('icTasa');
        const t = DOM.numVal('icTiempo');
        const n = parseInt(document.getElementById('icN').value) || 12;
        if (c <= 0 || r <= 0 || t <= 0) return;

        const res = InteresCompuesto.calcular(c, r, t, n);
        const sim = InteresSimple.calcular(c, r, t);

        DOM.updateResult('icRCapital', Fmt.clp(res.capital));
        DOM.updateResult('icRInteres', Fmt.clp(res.interes));
        DOM.updateResult('icRMonto',   Fmt.clp(res.monto));
        document.getElementById('icRFactor').textContent = `Factor de crecimiento: ×${res.factorCrecimiento.toFixed(3)}`;

        // Comparación
        DOM.updateResult('cmpSimple',    Fmt.clp(sim.interes));
        DOM.updateResult('cmpCompuesto', Fmt.clp(res.interes));
        const diff = res.interes - sim.interes;
        DOM.updateResult('cmpDiff', `+${Fmt.clp(diff)}`);

        // Chart
        const curva    = InteresCompuesto.curva(c, r, t, n);
        const labels   = curva.map(p => `Año ${p.año}`);
        const montos   = curva.map(p => p.monto);
        const capitals = curva.map(() => c);

        if (chart) chart.destroy();
        chart = createInteresChart('interesChart', labels, capitals, montos);
        document.getElementById('chartHelper').style.display = 'none';
    },

    copiar() {
        const txt = [
            'Interés Compuesto — CR Tools',
            '──────────────────────────────',
            `Capital:   ${document.getElementById('icRCapital').textContent}`,
            `Interés:   ${document.getElementById('icRInteres').textContent}`,
            `Monto:     ${document.getElementById('icRMonto').textContent}`,
        ].join('\n');
        copyToClipboard(txt, 'Resultado copiado');
    },

    limpiar() {
        ['icCapital','icTasa','icTiempo'].forEach(id => { document.getElementById(id).value = ''; });
        ['icRCapital','icRInteres','icRMonto'].forEach(id => DOM.updateResult(id, '$0'));
        ['cmpSimple','cmpCompuesto','cmpDiff'].forEach(id => DOM.updateResult(id, '—'));
        document.getElementById('icRFactor').textContent = 'Factor de crecimiento: —';
        if (chart) { chart.destroy(); chart = null; }
        document.getElementById('chartHelper').style.display = '';
    },
};
window.IC = IC;
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
