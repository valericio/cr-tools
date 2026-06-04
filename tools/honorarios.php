<?php
/**
 * Retención de Honorarios — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'Calculadora Retención Honorarios Chile — CR Tools';
$pageDescription = 'Calcula la retención de honorarios en Chile. Porcentaje configurable, muestra bruto, retención y líquido a recibir.';
$pageKeywords    = 'retención honorarios chile, calcular honorarios, boleta honorarios, retencion 13.5%';
$bodyClass       = 'tool-page';

$honorariosYear = (int)date('Y');
$honorariosRates = [
    2024 => 13.0,
    2025 => 13.5,
    2026 => 14.5,
    2027 => 15.5,
    2028 => 17.0,
];
$honorariosTasa = 13.5;
foreach ($honorariosRates as $y => $r) {
    if ($y <= $honorariosYear) {
        $honorariosTasa = $r;
    }
}
define('HONORARIOS_TASA_DEFAULT', $honorariosTasa / 100);

require_once INCLUDES_DIR . 'header.php';
require_once INCLUDES_DIR . 'nav.php';
?>

<main id="main-content">
    <div class="page-header">
        <div class="container-xl">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="/"><i class="fa-solid fa-house-chimney me-1"></i>Inicio</a>
                <i class="fa-solid fa-chevron-right fa-xs"></i>
                <span>Retención Honorarios</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-file-invoice-dollar me-2 text-accent"></i>Retención de Honorarios
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-7">
                    <div class="calc-card animate-fade-in-up">
                        <div class="calc-header">
                            <div class="calc-header-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>
                            <h2>Retención de Honorarios</h2>
                            <p>Calcula la retención y el líquido a recibir por boleta de honorarios.</p>
                        </div>

                        <div class="calc-body">
                            <!-- Monto Bruto -->
                            <div class="mb-4">
                                <label class="form-label-cr" for="hBruto">Honorarios Brutos</label>
                                <div class="d-flex gap-2">
                                    <span class="input-prefix">$</span>
                                    <input type="number" class="input-cr" id="hBruto"
                                           placeholder="Ej: 1.000.000" min="0" step="1"
                                           oninput="HN.calcular()" autocomplete="off">
                                    <span class="input-suffix">CLP</span>
                                </div>
                            </div>

                            <!-- Tasa Retención -->
                            <div class="mb-4">
                                <label class="form-label-cr" for="hTasa">
                                    Tasa de Retención
                                    <span class="badge rounded-pill ms-2" style="background:rgba(0,174,239,0.12);color:var(--cr-accent);font-size:0.7rem" id="hTasaBadge"><?= number_format(HONORARIOS_TASA_DEFAULT * 100, 1) ?>%</span>
                                </label>
                                <div class="d-flex align-items-center gap-3">
                                    <input type="range" class="form-range flex-grow-1" id="hTasaRange"
                                           min="1" max="25" step="0.5" value="<?= HONORARIOS_TASA_DEFAULT * 100 ?>"
                                           oninput="HN.updateTasa(this.value)"
                                           aria-label="Porcentaje de retención">
                                    <div class="d-flex gap-1">
                                        <input type="number" class="input-cr text-center"
                                               id="hTasa" value="<?= HONORARIOS_TASA_DEFAULT * 100 ?>" min="1" max="25" step="0.5"
                                               style="width:80px" oninput="HN.syncSlider(this.value)"
                                               aria-label="Porcentaje exacto">
                                        <span class="input-suffix">%</span>
                                    </div>
                                </div>
                                <div class="alert-cr-info mt-2">
                                    <i class="fa-solid fa-circle-info"></i>
                                    <span>Tasa vigente <?= date('Y') ?>: <strong><?= number_format(HONORARIOS_TASA_DEFAULT * 100, 1) ?>%</strong> (Ley 21.133, gradual hasta 17% en 2028)</span>
                                </div>
                            </div>

                            <!-- Results -->
                            <div class="d-flex flex-column gap-3" aria-live="polite" aria-label="Resultados honorarios">
                                <div class="result-card">
                                    <span class="result-label">Honorarios Brutos</span>
                                    <span class="result-value font-mono" id="rHBruto">$0</span>
                                    <span class="result-sub">Monto total de la boleta</span>
                                </div>
                                <div class="result-card">
                                    <span class="result-label">Retención (<span id="rTasaLabel">13.5%</span>)</span>
                                    <span class="result-value font-mono" id="rRetencion">$0</span>
                                    <span class="result-sub">Monto retenido por el pagador</span>
                                </div>
                                <div class="result-card result-total">
                                    <span class="result-label">Líquido a Recibir</span>
                                    <span class="result-value font-mono" id="rLiquido">$0</span>
                                    <span class="result-sub">Depósito en cuenta</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4 flex-wrap">
                                <button class="btn btn-cr-accent" onclick="HN.copiar()">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="HN.limpiar()">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Limpiar
                                </button>
                                <button class="btn btn-outline-secondary ms-auto" onclick="printResults('Honorarios')">
                                    <i class="fa-solid fa-print me-1"></i>Imprimir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-3">
                        <div class="calc-card animate-fade-in-up stagger-2">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3">
                                    <i class="fa-solid fa-calendar-check me-2 text-accent"></i>Tasas vigentes (Ley 21.133)
                                </h3>
                                <table class="table table-sm mb-0" style="font-size:0.82rem">
                                    <thead>
                                        <tr>
                                            <th class="text-secondary fw-600">Año</th>
                                            <th class="text-secondary fw-600">Tasa</th>
                                            <th class="text-secondary fw-600">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($honorariosRates as $y => $rate): ?>
                                        <?php
                                            $isLast = ($y === 2028);
                                            $yearLabel = $isLast ? '2028+' : (string)$y;
                                            $class = '';
                                            $badge = 'bg-secondary';
                                            $label = 'Próximo';
                                            if ($y < $honorariosYear) {
                                                $label = 'Pasado';
                                            } elseif ($y === $honorariosYear || ($isLast && $honorariosYear >= 2028)) {
                                                $class = 'table-active';
                                                $badge = 'bg-success';
                                                $label = 'Vigente';
                                            }
                                        ?>
                                        <tr class="<?= $class ?>">
                                            <td<?= $label === 'Vigente' ? ' class="fw-700"' : '' ?>><?= $yearLabel ?></td>
                                            <td class="font-mono<?= $label === 'Vigente' ? ' fw-700' : '' ?>"><?= number_format($rate, 1) ?>%</td>
                                            <td><span class="badge <?= $badge ?>"><?= $label ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="calc-card animate-fade-in-up stagger-3">
                            <div class="p-4">
                                <h3 class="fs-6 fw-700 mb-3">
                                    <i class="fa-solid fa-circle-info me-2 text-accent"></i>¿Cómo funciona?
                                </h3>
                                <ol class="small text-secondary ps-3 mb-0">
                                    <li class="mb-2">El trabajador emite <strong>Boleta de Honorarios</strong> al SII.</li>
                                    <li class="mb-2">El pagador retiene el porcentaje indicado.</li>
                                    <li class="mb-2">Paga al SII mensualmente en <strong>Formulario 29</strong>.</li>
                                    <li>La retención reemplaza el pago provisional mensual (PPM).</li>
                                </ol>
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
import { HonorariosCalc, DOM } from '/assets/js/tools.js';

window.printResults = printResults;

const HN = {
    calcular() {
        const bruto = DOM.numVal('hBruto');
        const tasa  = parseFloat(document.getElementById('hTasa').value) || 13.5;
        const res   = HonorariosCalc.calcular(bruto, tasa);
        DOM.updateResult('rHBruto',    Fmt.clp(res.bruto));
        DOM.updateResult('rRetencion', Fmt.clp(res.retencion));
        DOM.updateResult('rLiquido',   Fmt.clp(res.liquido));
        document.getElementById('rTasaLabel').textContent = tasa.toFixed(1) + '%';
    },

    updateTasa(v) {
        const t = parseFloat(v);
        document.getElementById('hTasa').value      = t;
        document.getElementById('hTasaBadge').textContent = t + '%';
        this.calcular();
    },

    syncSlider(v) {
        const t = Math.min(25, Math.max(1, parseFloat(v) || 13.5));
        document.getElementById('hTasaRange').value = t;
        document.getElementById('hTasaBadge').textContent = t + '%';
        this.calcular();
    },

    copiar() {
        const tasa = document.getElementById('hTasa').value;
        const txt = [
            'Retención Honorarios — CR Tools',
            '─────────────────────────────────',
            `Brutos:    ${document.getElementById('rHBruto').textContent}`,
            `Retención: ${document.getElementById('rRetencion').textContent} (${tasa}%)`,
            `Líquido:   ${document.getElementById('rLiquido').textContent}`,
        ].join('\n');
        copyToClipboard(txt, 'Resultado copiado');
    },

    limpiar() {
        document.getElementById('hBruto').value = '';
        ['rHBruto','rRetencion','rLiquido'].forEach(id => DOM.updateResult(id, '$0'));
        document.getElementById('hBruto').focus();
    },
};
window.HN = HN;
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
