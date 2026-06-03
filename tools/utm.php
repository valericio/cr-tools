<?php
/**
 * UTM Hoy + Conversor UTM ↔ CLP — CR Tools
 * 
 * @package CRTools
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'UTM Hoy Chile — Valor UTM y Conversor — CR Tools';
$pageDescription = 'Consulta el valor de la UTM (Unidad Tributaria Mensual) en Chile y convierte entre UTM y pesos chilenos.';
$pageKeywords    = 'utm hoy, valor utm chile, conversor utm clp, unidad tributaria mensual';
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
                <span>UTM Hoy</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-landmark me-2 text-accent"></i>UTM Hoy — Conversor UTM / CLP
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="indicator-card animate-fade-in-up text-center">
                        <div id="utmSourceBadge" class="mb-2">
                            <div class="skeleton" style="height:22px;width:120px;margin:0 auto;"></div>
                        </div>
                        <div class="text-secondary small mb-1">
                            <i class="fa-solid fa-landmark me-1"></i>Unidad Tributaria Mensual (UTM)
                        </div>
                        <div class="indicator-card-value" id="utmValorDisplay">Cargando...</div>
                        <div class="indicator-card-date" id="utmFechaDisplay">
                            <i class="fa-solid fa-calendar me-1"></i>—
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-7">
                    <div class="calc-card animate-fade-in-up stagger-2">
                        <div class="calc-header">
                            <div class="calc-header-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                            <h2>Conversor UTM ↔ CLP</h2>
                            <p>Convierte entre Unidades Tributarias Mensuales y Pesos Chilenos.</p>
                        </div>
                        <div class="calc-body">
                            <div class="tab-switch mb-4">
                                <button class="tab-switch-btn active" id="tabUtmClp" onclick="UTM.setMode('utm')">UTM → CLP</button>
                                <button class="tab-switch-btn" id="tabClpUtm" onclick="UTM.setMode('clp')">CLP → UTM</button>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-cr" for="utmInput" id="utmInputLabel">Monto en UTM</label>
                                <div class="d-flex gap-2">
                                    <span class="input-prefix" id="utmInputPrefix">UTM</span>
                                    <input type="number" class="input-cr" id="utmInput"
                                           placeholder="Ej: 10" min="0" step="0.01"
                                           oninput="UTM.calcular()" autocomplete="off">
                                </div>
                            </div>

                            <div class="result-card result-total" aria-live="polite">
                                <span class="result-label" id="utmResultLabel">Equivalente en CLP</span>
                                <span class="result-value font-mono" id="utmResultado">—</span>
                                <span class="result-sub" id="utmResultSub">Ingresa un monto para calcular</span>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button class="btn btn-cr-accent" onclick="UTM.copiar()">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="UTM.limpiar()">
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
                                <i class="fa-solid fa-circle-info me-2 text-accent"></i>¿Qué es la UTM?
                            </h3>
                            <p class="small text-secondary mb-3">
                                La <strong>Unidad Tributaria Mensual (UTM)</strong> es la unidad de referencia 
                                para el pago de multas, tributos y obligaciones tributarias en Chile.
                            </p>
                            <ul class="small text-secondary ps-3 mb-3">
                                <li class="mb-1">Se reajusta mensualmente según el IPC</li>
                                <li class="mb-1">Usada en multas del SII, Tesorería, etc.</li>
                                <li>Publicada en el Diario Oficial cada mes</li>
                            </ul>
                            <div class="alert-cr-info">
                                <i class="fa-solid fa-database"></i>
                                <span>Datos obtenidos del Banco Central de Chile</span>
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
import { UTMConversor, DOM } from '/assets/js/tools.js';

const UTM = {
    mode: 'utm',
    valorUTM: null,

    async init() {
        try {
            const res  = await fetch('/api/utm.php', { signal: AbortSignal.timeout(8000) });
            const data = await res.json();
            if (data.valor) {
                this.valorUTM = data.valor;
                UTMConversor.setValor(data.valor);
                const fmt = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', minimumFractionDigits: 0 });
                document.getElementById('utmValorDisplay').textContent = fmt.format(data.valor);
                document.getElementById('utmFechaDisplay').textContent = '📅 ' + (data.fecha ?? '—');
                const badge = document.getElementById('utmSourceBadge');
                badge.innerHTML = data.source === 'demo'
                    ? '<span class="indicator-badge-demo"><i class="fa-solid fa-flask me-1"></i>Modo demo</span>'
                    : '<span class="indicator-badge-live">Datos en tiempo real</span>';
            }
        } catch (e) {
            document.getElementById('utmValorDisplay').textContent = 'Sin datos';
        }
    },

    setMode(m) {
        this.mode = m;
        document.getElementById('tabUtmClp').classList.toggle('active', m === 'utm');
        document.getElementById('tabClpUtm').classList.toggle('active', m === 'clp');
        document.getElementById('utmInputLabel').textContent  = m === 'utm' ? 'Monto en UTM' : 'Monto en CLP';
        document.getElementById('utmInputPrefix').textContent = m === 'utm' ? 'UTM' : '$';
        document.getElementById('utmResultLabel').textContent = m === 'utm' ? 'Equivalente en CLP' : 'Equivalente en UTM';
        document.getElementById('utmInput').value = '';
        DOM.updateResult('utmResultado', '—');
    },

    calcular() {
        if (!this.valorUTM) return;
        const v   = parseFloat(document.getElementById('utmInput').value) || 0;
        if (v <= 0) return;
        const fmt = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', minimumFractionDigits: 0 });
        const fmtUTM = new Intl.NumberFormat('es-CL', { minimumFractionDigits: 4, maximumFractionDigits: 4 });
        if (this.mode === 'utm') {
            DOM.updateResult('utmResultado', fmt.format(UTMConversor.utmToClp(v)));
            document.getElementById('utmResultSub').textContent = `${v} UTM × ${fmt.format(this.valorUTM)}`;
        } else {
            DOM.updateResult('utmResultado', fmtUTM.format(UTMConversor.clpToUtm(v)) + ' UTM');
            document.getElementById('utmResultSub').textContent = `${fmt.format(v)} ÷ ${fmt.format(this.valorUTM)}`;
        }
    },

    copiar() { copyToClipboard(document.getElementById('utmResultado').textContent, 'Resultado copiado'); },
    limpiar() { document.getElementById('utmInput').value = ''; DOM.updateResult('utmResultado', '—'); },
};

UTM.init();
window.UTM = UTM;
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
