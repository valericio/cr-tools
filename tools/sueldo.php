<?php
/**
 * Sueldo Líquido Chile — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'Calculadora Sueldo Líquido Chile — CR Tools';
$pageDescription = 'Calcula el sueldo líquido en Chile con descuentos AFP, Salud (Fonasa/Isapre) y AFC. Actualizado 2025.';
$pageKeywords    = 'sueldo liquido chile, calculadora sueldo, afp descuento, isapre fonasa, sueldo neto chile 2025';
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
                <span>Sueldo Líquido</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-wallet me-2 text-accent"></i>Calculadora Sueldo Líquido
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
                            <div class="calc-header-icon"><i class="fa-solid fa-wallet"></i></div>
                            <h2>Sueldo Líquido Chile</h2>
                            <p>Descuentos legales: AFP, Salud y AFC (Seguro de Cesantía).</p>
                        </div>
                        <div class="calc-body">
                            <!-- Sueldo Bruto -->
                            <div class="mb-3">
                                <label class="form-label-cr" for="sBruto">Sueldo Bruto Mensual</label>
                                <div class="d-flex gap-2">
                                    <span class="input-prefix">$</span>
                                    <input type="number" class="input-cr" id="sBruto"
                                           placeholder="Ej: 1.000.000" min="0" step="1000"
                                           oninput="SLD.calcular()" autocomplete="off">
                                    <span class="input-suffix">CLP</span>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <!-- AFP -->
                                <div class="col-sm-6">
                                    <label class="form-label-cr" for="sAfp">AFP</label>
                                    <select class="input-cr" id="sAfp" onchange="SLD.calcular()">
                                        <option value="Capital"   data-tasa="11.44">Capital (11.44%)</option>
                                        <option value="Cuprum"    data-tasa="11.44">Cuprum (11.44%)</option>
                                        <option value="Habitat"   data-tasa="11.27" selected>Hábitat (11.27%)</option>
                                        <option value="PlanVital" data-tasa="10.69">PlanVital (10.69%)</option>
                                        <option value="ProVida"   data-tasa="11.41">ProVida (11.41%)</option>
                                        <option value="Modelo"    data-tasa="10.58">Modelo (10.58%)</option>
                                        <option value="Uno"       data-tasa="10.69">Uno (10.69%)</option>
                                    </select>
                                </div>
                                <!-- Salud -->
                                <div class="col-sm-6">
                                    <label class="form-label-cr" for="sSalud">Salud</label>
                                    <select class="input-cr" id="sSalud" onchange="SLD.calcular()">
                                        <option value="fonasa">Fonasa (7%)</option>
                                        <option value="isapre">Isapre (7%+)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <!-- Contrato -->
                                <div class="col-sm-6">
                                    <label class="form-label-cr" for="sContrato">Tipo de contrato</label>
                                    <select class="input-cr" id="sContrato" onchange="SLD.calcular()">
                                        <option value="indefinido">Indefinido (AFC 0.6%)</option>
                                        <option value="plazo_fijo">Plazo Fijo (AFC 3%)</option>
                                    </select>
                                </div>
                                <!-- AFC -->
                                <div class="col-sm-6 d-flex align-items-end">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="sAfc" checked
                                               onchange="SLD.calcular()" role="switch"
                                               aria-label="Incluir AFC">
                                        <label class="form-check-label fw-600 small" for="sAfc">
                                            Incluir AFC<br>
                                            <small class="text-muted fw-400">Seguro de Cesantía</small>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Results -->
                            <div id="sueldoResults" aria-live="polite">
                                <div class="d-flex flex-column gap-2 mb-3">
                                    <div class="result-card">
                                        <span class="result-label">Sueldo Bruto</span>
                                        <span class="result-value font-mono" id="rSBruto">$0</span>
                                    </div>
                                </div>
                                <div class="p-3 rounded-cr mb-2" style="background:var(--surface-1);border:1px solid var(--surface-border)">
                                    <div class="fw-700 small text-secondary mb-2 text-uppercase" style="letter-spacing:.06em">Descuentos</div>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>AFP (<span id="rAfpLabel">11.27</span>%)</span>
                                        <span class="font-mono fw-600 text-danger" id="rAfpMonto">-$0</span>
                                    </div>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>Salud (7%)</span>
                                        <span class="font-mono fw-600 text-danger" id="rSaludMonto">-$0</span>
                                    </div>
                                    <div class="d-flex justify-content-between small" id="afcRow">
                                        <span>AFC (<span id="rAfcLabel">0.6</span>%)</span>
                                        <span class="font-mono fw-600 text-danger" id="rAfcMonto">-$0</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between small fw-700">
                                        <span>Total descuentos</span>
                                        <span class="font-mono text-danger" id="rTotalDesc">-$0</span>
                                    </div>
                                </div>
                                <div class="result-card result-total">
                                    <span class="result-label">Sueldo Líquido</span>
                                    <span class="result-value font-mono" id="rLiquido">$0</span>
                                    <span class="result-sub">Depósito mensual en cuenta</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4 flex-wrap">
                                <button class="btn btn-cr-accent" onclick="SLD.copiar()">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="SLD.limpiar()">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Limpiar
                                </button>
                                <button class="btn btn-outline-secondary ms-auto" onclick="printResults('Sueldo Líquido')">
                                    <i class="fa-solid fa-print me-1"></i>Imprimir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart + Info -->
                <div class="col-lg-6">
                    <div class="d-flex flex-column gap-3">
                        <!-- Donut Chart -->
                        <div class="calc-card animate-fade-in-up stagger-2">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3 chart-title">
                                    <i class="fa-solid fa-chart-pie me-2"></i>Distribución del Sueldo
                                </h3>
                                <canvas id="sueldoChart" width="300" height="200" aria-label="Gráfico distribución sueldo"></canvas>
                            </div>
                        </div>

                        <!-- Notas -->
                        <div class="calc-card animate-fade-in-up stagger-3">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3">
                                    <i class="fa-solid fa-circle-info me-2 text-accent"></i>Importante
                                </h3>
                                <ul class="small text-secondary ps-3 mb-0">
                                    <li class="mb-1">Sueldo mínimo 2025: <strong>$500.000</strong></li>
                                    <li class="mb-1">Esta calculadora no incluye impuesto único a la renta (Formulario 22)</li>
                                    <li class="mb-1">Las tasas AFP corresponden al porcentaje del trabajador</li>
                                    <li>Datos de referencia — verificar con liquidación oficial</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script type="module">
import { Fmt, copyToClipboard, printResults } from '/assets/js/app.js';
import { SueldoCalc, DOM } from '/assets/js/tools.js';
import { createSueldoChart } from '/assets/js/charts.js';

window.printResults = printResults;
let sueldoChart = null;

const AFP_TASAS = {
    'Capital': 11.44, 'Cuprum': 11.44, 'Habitat': 11.27,
    'PlanVital': 10.69, 'ProVida': 11.41, 'Modelo': 10.58, 'Uno': 10.69,
};

const SLD = {
    calcular() {
        const bruto    = DOM.numVal('sBruto');
        const afpEl    = document.getElementById('sAfp');
        const afp      = afpEl.value;
        const salud    = document.getElementById('sSalud').value;
        const contrato = document.getElementById('sContrato').value;
        const afc      = document.getElementById('sAfc').checked;

        const res = SueldoCalc.calcular({ bruto, afp, salud, contrato, afc });

        DOM.updateResult('rSBruto',    Fmt.clp(res.bruto));
        DOM.updateResult('rAfpMonto',  '-' + Fmt.clp(res.descAfp));
        DOM.updateResult('rSaludMonto','-' + Fmt.clp(res.descSalud));
        DOM.updateResult('rAfcMonto',  '-' + Fmt.clp(res.descAfc));
        DOM.updateResult('rTotalDesc', '-' + Fmt.clp(res.totalDescuentos));
        DOM.updateResult('rLiquido',   Fmt.clp(res.liquido));

        document.getElementById('rAfpLabel').textContent  = AFP_TASAS[afp]?.toFixed(2) ?? '11.27';
        document.getElementById('rAfcLabel').textContent  = contrato === 'indefinido' ? '0.6' : '3.0';

        // Update Chart
        if (sueldoChart) sueldoChart.destroy();
        if (bruto > 0) {
            sueldoChart = createSueldoChart('sueldoChart', res.liquido, res.descAfp, res.descSalud, res.descAfc);
        }
    },

    copiar() {
        const txt = [
            'Sueldo Líquido — CR Tools',
            '─────────────────────────',
            `Bruto:      ${document.getElementById('rSBruto').textContent}`,
            `AFP:        ${document.getElementById('rAfpMonto').textContent}`,
            `Salud:      ${document.getElementById('rSaludMonto').textContent}`,
            `AFC:        ${document.getElementById('rAfcMonto').textContent}`,
            `Descuentos: ${document.getElementById('rTotalDesc').textContent}`,
            `Líquido:    ${document.getElementById('rLiquido').textContent}`,
        ].join('\n');
        copyToClipboard(txt, 'Resultado copiado');
    },

    limpiar() {
        document.getElementById('sBruto').value = '';
        ['rSBruto','rAfpMonto','rSaludMonto','rAfcMonto','rTotalDesc','rLiquido']
            .forEach(id => DOM.updateResult(id, id.includes('Monto')||id.includes('Desc') ? '-$0' : '$0'));
        if (sueldoChart) { sueldoChart.destroy(); sueldoChart = null; }
        document.getElementById('sBruto').focus();
    },
};
window.SLD = SLD;
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
