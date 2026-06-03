<?php
/**
 * Interés Simple — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'Calculadora Interés Simple — CR Tools';
$pageDescription = 'Calcula el interés simple: capital × tasa × tiempo. Tabla de amortización mensual incluida.';
$pageKeywords    = 'calculadora interes simple, formula interes simple, calculo interes chile';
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
                <span>Interés Simple</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-percent me-2 text-accent"></i>Calculadora Interés Simple
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-7">
                    <div class="calc-card animate-fade-in-up">
                        <div class="calc-header">
                            <div class="calc-header-icon"><i class="fa-solid fa-percent"></i></div>
                            <h2>Interés Simple</h2>
                            <p>I = Capital × Tasa × Tiempo</p>
                        </div>
                        <div class="calc-body">
                            <!-- Fórmula visual -->
                            <div class="text-center p-3 mb-4 rounded-cr" style="background:var(--surface-1);border:1px solid var(--surface-border)">
                                <div class="font-mono fw-700 fs-5 text-primary-cr">
                                    I = C &times; r &times; t
                                </div>
                                <small class="text-secondary">Capital × Tasa anual × Tiempo (años)</small>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-4">
                                    <label class="form-label-cr" for="isCapital">Capital Inicial</label>
                                    <div class="d-flex gap-1">
                                        <span class="input-prefix">$</span>
                                        <input type="number" class="input-cr" id="isCapital"
                                               placeholder="1.000.000" min="0" oninput="IS.calcular()">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label-cr" for="isTasa">Tasa Anual</label>
                                    <div class="d-flex gap-1">
                                        <input type="number" class="input-cr" id="isTasa"
                                               placeholder="5" min="0" max="100" step="0.1" oninput="IS.calcular()">
                                        <span class="input-suffix">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label-cr" for="isTiempo">Tiempo</label>
                                    <div class="d-flex gap-1">
                                        <input type="number" class="input-cr" id="isTiempo"
                                               placeholder="1" min="0" step="0.5" oninput="IS.calcular()">
                                        <span class="input-suffix" id="isTiempoUnit">años</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Unidad de tiempo -->
                            <div class="mb-4">
                                <label class="form-label-cr">Unidad de tiempo</label>
                                <div class="d-flex gap-2">
                                    <button class="tab-switch-btn active flex-grow-0 px-3" id="unitAnios" onclick="IS.setUnit('anios')">Años</button>
                                    <button class="tab-switch-btn flex-grow-0 px-3" id="unitMeses" onclick="IS.setUnit('meses')">Meses</button>
                                    <button class="tab-switch-btn flex-grow-0 px-3" id="unitDias"  onclick="IS.setUnit('dias')">Días</button>
                                </div>
                            </div>

                            <!-- Results -->
                            <div class="d-flex flex-column gap-3" aria-live="polite">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="result-card">
                                            <span class="result-label">Capital Inicial</span>
                                            <span class="result-value font-mono" id="isRCapital">$0</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="result-card">
                                            <span class="result-label">Interés Ganado</span>
                                            <span class="result-value font-mono text-accent" id="isRInteres">$0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="result-card result-total">
                                    <span class="result-label">Monto Final</span>
                                    <span class="result-value font-mono" id="isRMonto">$0</span>
                                    <span class="result-sub">Capital + Intereses</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4 flex-wrap">
                                <button class="btn btn-cr-accent" onclick="IS.copiar()">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="IS.limpiar()">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="calc-card animate-fade-in-up stagger-2">
                        <div class="p-4">
                            <h3 class="fs-6 fw-700 mb-3">
                                <i class="fa-solid fa-circle-info me-2 text-accent"></i>¿Qué es el Interés Simple?
                            </h3>
                            <p class="small text-secondary mb-3">
                                El interés simple se calcula siempre sobre el <strong>capital inicial</strong>, 
                                sin acumular los intereses ganados. Es el método más básico y transparente.
                            </p>
                            <div class="p-3 rounded-cr mb-3" style="background:var(--surface-1);border:1px solid var(--surface-border)">
                                <div class="font-mono small">
                                    <div class="mb-1"><strong>I</strong> = Interés</div>
                                    <div class="mb-1"><strong>C</strong> = Capital inicial</div>
                                    <div class="mb-1"><strong>r</strong> = Tasa de interés anual</div>
                                    <div><strong>t</strong> = Tiempo en años</div>
                                </div>
                            </div>
                            <div class="alert-cr-info">
                                <i class="fa-solid fa-lightbulb"></i>
                                <span>Ej: $1.000.000 al 5% anual por 2 años = $100.000 de interés</span>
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
import { InteresSimple, DOM } from '/assets/js/tools.js';

const IS = {
    unit: 'anios',

    setUnit(u) {
        this.unit = u;
        ['Anios','Meses','Dias'].forEach(x =>
            document.getElementById('unit'+x)?.classList.remove('active'));
        document.getElementById('unit' + u.charAt(0).toUpperCase() + u.slice(1))?.classList.add('active');
        const labels = { anios: 'años', meses: 'meses', dias: 'días' };
        document.getElementById('isTiempoUnit').textContent = labels[u];
        this.calcular();
    },

    getAños() {
        const t = DOM.numVal('isTiempo');
        if (this.unit === 'meses') return t / 12;
        if (this.unit === 'dias')  return t / 365;
        return t;
    },

    calcular() {
        const c = DOM.numVal('isCapital');
        const r = DOM.numVal('isTasa');
        const t = this.getAños();
        const res = InteresSimple.calcular(c, r, t);
        DOM.updateResult('isRCapital', Fmt.clp(res.capital));
        DOM.updateResult('isRInteres', Fmt.clp(res.interes));
        DOM.updateResult('isRMonto',   Fmt.clp(res.monto));
    },

    copiar() {
        const txt = [
            'Interés Simple — CR Tools',
            '─────────────────────────',
            `Capital:   ${document.getElementById('isRCapital').textContent}`,
            `Interés:   ${document.getElementById('isRInteres').textContent}`,
            `Monto:     ${document.getElementById('isRMonto').textContent}`,
        ].join('\n');
        copyToClipboard(txt, 'Resultado copiado');
    },

    limpiar() {
        ['isCapital','isTasa','isTiempo'].forEach(id => { document.getElementById(id).value = ''; });
        ['isRCapital','isRInteres','isRMonto'].forEach(id => DOM.updateResult(id, '$0'));
    },
};
window.IS = IS;
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
