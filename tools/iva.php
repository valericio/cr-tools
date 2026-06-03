<?php
/**
 * Calculadora IVA Chile — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'Calculadora IVA Chile 19% — CR Tools';
$pageDescription = 'Calcula IVA Chile 19% fácilmente: neto a bruto, bruto a neto, obtener IVA. Gratis, rápido y preciso.';
$pageKeywords    = 'calculadora iva chile, calcular iva 19%, neto bruto chile, iva online';
$bodyClass       = 'tool-page';

require_once INCLUDES_DIR . 'header.php';
require_once INCLUDES_DIR . 'nav.php';
?>

<main id="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container-xl">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="/"><i class="fa-solid fa-house-chimney me-1"></i>Inicio</a>
                <i class="fa-solid fa-chevron-right fa-xs"></i>
                <span>Calculadora IVA</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-receipt me-2 text-accent"></i>Calculadora IVA Chile
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <div class="row g-4 justify-content-center">

                <!-- Calculator -->
                <div class="col-lg-7">
                    <div class="calc-card animate-fade-in-up">
                        <div class="calc-header">
                            <div class="calc-header-icon">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                            <h2>Calculadora IVA 19%</h2>
                            <p>Calcula el Impuesto al Valor Agregado de Chile de forma instantánea.</p>
                        </div>

                        <div class="calc-body">
                            <!-- Mode Switcher -->
                            <div class="tab-switch" role="tablist" aria-label="Modo de cálculo">
                                <button class="tab-switch-btn active" id="tab-neto" role="tab"
                                        aria-selected="true" aria-controls="panel-neto"
                                        onclick="IVA.setMode('neto')">
                                    <i class="fa-solid fa-arrow-right-arrow-left me-1"></i>Neto → Bruto
                                </button>
                                <button class="tab-switch-btn" id="tab-bruto" role="tab"
                                        aria-selected="false" aria-controls="panel-bruto"
                                        onclick="IVA.setMode('bruto')">
                                    <i class="fa-solid fa-arrow-right-arrow-left me-1 fa-flip-horizontal"></i>Bruto → Neto
                                </button>
                            </div>

                            <!-- Input -->
                            <div class="mb-4">
                                <label class="form-label-cr" for="ivaInput" id="ivaInputLabel">
                                    Monto Neto (sin IVA)
                                </label>
                                <div class="d-flex gap-2">
                                    <span class="input-prefix">$</span>
                                    <input type="number" class="input-cr" id="ivaInput"
                                           placeholder="Ej: 1.000.000" min="0" step="1"
                                           aria-label="Monto a calcular" autocomplete="off"
                                           oninput="IVA.calcular()">
                                    <span class="input-suffix">CLP</span>
                                </div>
                            </div>

                            <!-- Results -->
                            <div class="d-flex flex-column gap-3" id="ivaResults" aria-live="polite" aria-label="Resultados IVA">
                                <div class="result-card">
                                    <span class="result-label" id="labelNeto">Monto Neto</span>
                                    <span class="result-value font-mono" id="resultNeto">$0</span>
                                    <span class="result-sub">Sin IVA</span>
                                </div>
                                <div class="result-card">
                                    <span class="result-label">IVA (19%)</span>
                                    <span class="result-value font-mono" id="resultIva">$0</span>
                                    <span class="result-sub">Impuesto al Valor Agregado</span>
                                </div>
                                <div class="result-card result-total">
                                    <span class="result-label" id="labelTotal">Monto Bruto</span>
                                    <span class="result-value font-mono" id="resultBruto">$0</span>
                                    <span class="result-sub">Total con IVA incluido</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex gap-2 mt-4 flex-wrap">
                                <button class="btn btn-cr-accent" onclick="IVA.copiar()" aria-label="Copiar resultado">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="IVA.limpiar()" aria-label="Limpiar calculadora">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Limpiar
                                </button>
                                <button class="btn btn-outline-secondary ms-auto" onclick="printResults('IVA')" aria-label="Imprimir">
                                    <i class="fa-solid fa-print me-1"></i>Imprimir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Sidebar -->
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-3">
                        <!-- Info Box -->
                        <div class="calc-card animate-fade-in-up stagger-2">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3">
                                    <i class="fa-solid fa-circle-info me-2 text-accent"></i>¿Qué es el IVA?
                                </h3>
                                <p class="text-secondary small mb-2">
                                    El <strong>IVA (Impuesto al Valor Agregado)</strong> en Chile es del <strong>19%</strong> 
                                    sobre el precio neto de bienes y servicios, establecido en el DL 825.
                                </p>
                                <ul class="small text-secondary ps-3 mb-0">
                                    <li>Tasa general: <strong>19%</strong></li>
                                    <li>Aplica en ventas y servicios afectos</li>
                                    <li>Declaración mensual formulario 29</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Formulas -->
                        <div class="calc-card animate-fade-in-up stagger-3">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3">
                                    <i class="fa-solid fa-square-root-variable me-2 text-accent"></i>Fórmulas
                                </h3>
                                <div class="d-flex flex-column gap-2">
                                    <div class="p-3 rounded-cr" style="background:var(--surface-1); border:1px solid var(--surface-border)">
                                        <div class="font-mono small fw-600 text-primary-cr mb-1">Bruto = Neto × 1.19</div>
                                        <div class="font-mono small fw-600 text-primary-cr mb-1">IVA = Neto × 0.19</div>
                                        <div class="font-mono small fw-600 text-primary-cr">Neto = Bruto ÷ 1.19</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Reference -->
                        <div class="calc-card animate-fade-in-up stagger-4">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3">
                                    <i class="fa-solid fa-table me-2 text-accent"></i>Referencia rápida
                                </h3>
                                <table class="table table-sm mb-0" style="font-size:0.82rem">
                                    <thead>
                                        <tr>
                                            <th class="text-secondary fw-600">Neto</th>
                                            <th class="text-secondary fw-600">IVA</th>
                                            <th class="text-secondary fw-600">Bruto</th>
                                        </tr>
                                    </thead>
                                    <tbody class="font-mono">
                                        <tr><td>$100.000</td><td>$19.000</td><td>$119.000</td></tr>
                                        <tr><td>$500.000</td><td>$95.000</td><td>$595.000</td></tr>
                                        <tr><td>$1.000.000</td><td>$190.000</td><td>$1.190.000</td></tr>
                                        <tr><td>$5.000.000</td><td>$950.000</td><td>$5.950.000</td></tr>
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
import { Fmt, Toast, copyToClipboard, printResults } from '/assets/js/app.js';
import { IvaCalc, DOM } from '/assets/js/tools.js';

window.printResults = printResults;

const IVA = {
    mode: 'neto',

    setMode(m) {
        this.mode = m;
        document.querySelectorAll('.tab-switch-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + m)?.classList.add('active');
        document.getElementById('ivaInputLabel').textContent = m === 'neto' ? 'Monto Neto (sin IVA)' : 'Monto Bruto (con IVA)';
        document.getElementById('ivaInput').placeholder = m === 'neto' ? 'Ej: 1.000.000 (sin IVA)' : 'Ej: 1.190.000 (con IVA)';
        this.calcular();
    },

    calcular() {
        const raw = DOM.numVal('ivaInput');
        const res = this.mode === 'neto' ? IvaCalc.netoToBruto(raw) : IvaCalc.brutoToNeto(raw);
        DOM.updateResult('resultNeto',  Fmt.clp(res.neto));
        DOM.updateResult('resultIva',   Fmt.clp(res.iva));
        DOM.updateResult('resultBruto', Fmt.clp(res.bruto));
    },

    copiar() {
        const txt = [
            'Calculadora IVA — CR Tools',
            '─────────────────────────',
            `Neto:  ${document.getElementById('resultNeto').textContent}`,
            `IVA:   ${document.getElementById('resultIva').textContent}`,
            `Bruto: ${document.getElementById('resultBruto').textContent}`,
        ].join('\n');
        copyToClipboard(txt, 'Resultado copiado al portapapeles');
    },

    limpiar() {
        document.getElementById('ivaInput').value = '';
        ['resultNeto','resultIva','resultBruto'].forEach(id => DOM.updateResult(id, '$0'));
        document.getElementById('ivaInput').focus();
    },
};

window.IVA = IVA;
document.getElementById('ivaInput')?.addEventListener('keydown', e => {
    if (e.key === 'Enter') IVA.calcular();
});
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
