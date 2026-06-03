<?php
/**
 * Dólar Observado — CR Tools
 * 
 * @package CRTools
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'Dólar Observado Hoy Chile — Conversor USD/CLP — CR Tools';
$pageDescription = 'Consulta el valor del Dólar Observado del Banco Central de Chile y convierte entre USD y CLP al instante.';
$pageKeywords    = 'dolar observado chile, precio dolar hoy, conversor usd clp, tipo de cambio chile';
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
                <span>Dólar Observado</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-dollar-sign me-2 text-accent"></i>Dólar Observado — Conversor USD/CLP
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="indicator-card animate-fade-in-up text-center">
                        <div id="dolarSourceBadge" class="mb-2">
                            <div class="skeleton" style="height:22px;width:120px;margin:0 auto;"></div>
                        </div>
                        <div class="text-secondary small mb-1">
                            <i class="fa-solid fa-dollar-sign me-1"></i>Dólar Observado (USD/CLP)
                        </div>
                        <div class="indicator-card-value" id="dolarValorDisplay">Cargando...</div>
                        <div class="indicator-card-date" id="dolarFechaDisplay">
                            <i class="fa-solid fa-calendar me-1"></i>—
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-7">
                    <div class="calc-card animate-fade-in-up stagger-2">
                        <div class="calc-header">
                            <div class="calc-header-icon"><i class="fa-solid fa-dollar-sign"></i></div>
                            <h2>Conversor USD ↔ CLP</h2>
                            <p>Convierte entre Dólares y Pesos Chilenos al tipo de cambio oficial.</p>
                        </div>
                        <div class="calc-body">
                            <div class="tab-switch mb-4">
                                <button class="tab-switch-btn active" id="tabUsdClp" onclick="DLR.setMode('usd')">USD → CLP</button>
                                <button class="tab-switch-btn" id="tabClpUsd" onclick="DLR.setMode('clp')">CLP → USD</button>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-cr" for="dolarInput" id="dolarInputLabel">Monto en USD</label>
                                <div class="d-flex gap-2">
                                    <span class="input-prefix" id="dolarInputPrefix">US$</span>
                                    <input type="number" class="input-cr" id="dolarInput"
                                           placeholder="Ej: 1000" min="0" step="0.01"
                                           oninput="DLR.calcular()" autocomplete="off">
                                </div>
                            </div>

                            <div class="result-card result-total" aria-live="polite">
                                <span class="result-label" id="dolarResultLabel">Equivalente en CLP</span>
                                <span class="result-value font-mono" id="dolarResultado">—</span>
                                <span class="result-sub" id="dolarResultSub">Ingresa un monto para calcular</span>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button class="btn btn-cr-accent" onclick="DLR.copiar()">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="DLR.limpiar()">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="calc-card animate-fade-in-up stagger-3">
                        <div class="p-4">
                            <h3 class="fs-6 fw-700 mb-3">
                                <i class="fa-solid fa-circle-info me-2 text-accent"></i>Dólar Observado
                            </h3>
                            <p class="small text-secondary mb-3">
                                El <strong>Dólar Observado</strong> es el tipo de cambio oficial de Chile, 
                                publicado diariamente por el Banco Central. 
                                Corresponde al promedio ponderado de las operaciones del mercado cambiario formal del día anterior.
                            </p>
                            <div class="alert-cr-info mb-3">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Tipo de cambio referencial. Para operaciones financieras formales consulte valores vigentes.</span>
                            </div>
                            <div class="alert-cr-info">
                                <i class="fa-solid fa-database"></i>
                                <span>Datos: Banco Central de Chile</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script type="module">
import { copyToClipboard } from '/assets/js/app.js';
import { DolarConversor, DOM } from '/assets/js/tools.js';

const DLR = {
    mode: 'usd',
    valorDolar: null,

    async init() {
        try {
            const res  = await fetch('/api/dolar.php', { signal: AbortSignal.timeout(8000) });
            const data = await res.json();
            if (data.valor) {
                this.valorDolar = data.valor;
                DolarConversor.setValor(data.valor);
                const fmt = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', minimumFractionDigits: 2 });
                document.getElementById('dolarValorDisplay').textContent = fmt.format(data.valor);
                document.getElementById('dolarFechaDisplay').textContent = '📅 ' + (data.fecha ?? '—');
                const badge = document.getElementById('dolarSourceBadge');
                badge.innerHTML = data.source === 'demo'
                    ? '<span class="indicator-badge-demo"><i class="fa-solid fa-flask me-1"></i>Modo demo</span>'
                    : '<span class="indicator-badge-live">Datos en tiempo real</span>';
            }
        } catch (e) {
            document.getElementById('dolarValorDisplay').textContent = 'Sin datos';
        }
    },

    setMode(m) {
        this.mode = m;
        document.getElementById('tabUsdClp').classList.toggle('active', m === 'usd');
        document.getElementById('tabClpUsd').classList.toggle('active', m === 'clp');
        document.getElementById('dolarInputLabel').textContent  = m === 'usd' ? 'Monto en USD' : 'Monto en CLP';
        document.getElementById('dolarInputPrefix').textContent = m === 'usd' ? 'US$' : '$';
        document.getElementById('dolarResultLabel').textContent = m === 'usd' ? 'Equivalente en CLP' : 'Equivalente en USD';
        document.getElementById('dolarInput').value = '';
        DOM.updateResult('dolarResultado', '—');
    },

    calcular() {
        if (!this.valorDolar) return;
        const v   = parseFloat(document.getElementById('dolarInput').value) || 0;
        if (v <= 0) return;
        const fmtCLP = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', minimumFractionDigits: 0 });
        const fmtUSD = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'USD', minimumFractionDigits: 2 });
        if (this.mode === 'usd') {
            DOM.updateResult('dolarResultado', fmtCLP.format(DolarConversor.usdToClp(v)));
            document.getElementById('dolarResultSub').textContent = `US$ ${v} × ${fmtCLP.format(this.valorDolar)} por USD`;
        } else {
            DOM.updateResult('dolarResultado', 'US$ ' + (DolarConversor.clpToUsd(v)).toFixed(2));
            document.getElementById('dolarResultSub').textContent = `${fmtCLP.format(v)} ÷ ${fmtCLP.format(this.valorDolar)}`;
        }
    },

    copiar() { copyToClipboard(document.getElementById('dolarResultado').textContent, 'Resultado copiado'); },
    limpiar() { document.getElementById('dolarInput').value = ''; DOM.updateResult('dolarResultado', '—'); },
};

DLR.init();
window.DLR = DLR;
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
