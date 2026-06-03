<?php
/**
 * UF Hoy + Conversor UF ↔ CLP — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'UF Hoy Chile — Valor UF y Conversor UF/CLP — CR Tools';
$pageDescription = 'Consulta el valor de la UF (Unidad de Fomento) hoy en Chile y convierte UF a pesos chilenos o pesos a UF al instante.';
$pageKeywords    = 'uf hoy, valor uf chile, conversor uf clp, unidad de fomento hoy, uf a pesos';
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
                <span>UF Hoy</span>
            </nav>
            <h1 class="mb-0 fs-4 fw-800">
                <i class="fa-solid fa-coins me-2 text-accent"></i>UF Hoy — Conversor UF / CLP
            </h1>
        </div>
    </div>

    <section class="calculator-section">
        <div class="container-xl">
            <!-- Current Value Card -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="indicator-card animate-fade-in-up text-center">
                        <div id="ufSourceBadge" class="mb-2">
                            <div class="skeleton" style="height:22px;width:120px;margin:0 auto;"></div>
                        </div>
                        <div class="text-secondary small mb-1">
                            <i class="fa-solid fa-coins me-1"></i>Unidad de Fomento (UF)
                        </div>
                        <div class="indicator-card-value" id="ufValorDisplay">Cargando...</div>
                        <div class="indicator-card-date" id="ufFechaDisplay">
                            <i class="fa-solid fa-calendar me-1"></i>—
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conversor -->
            <div class="row g-4 justify-content-center">
                <div class="col-lg-7">
                    <div class="calc-card animate-fade-in-up stagger-2">
                        <div class="calc-header">
                            <div class="calc-header-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                            <h2>Conversor UF ↔ CLP</h2>
                            <p>Convierte entre Unidades de Fomento y Pesos Chilenos.</p>
                        </div>
                        <div class="calc-body">
                            <!-- Tab -->
                            <div class="tab-switch mb-4">
                                <button class="tab-switch-btn active" id="tabUfClp" onclick="UF.setMode('uf')">
                                    UF → CLP
                                </button>
                                <button class="tab-switch-btn" id="tabClpUf" onclick="UF.setMode('clp')">
                                    CLP → UF
                                </button>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-cr" for="ufInput" id="ufInputLabel">
                                    Monto en UF
                                </label>
                                <div class="d-flex gap-2">
                                    <span class="input-prefix" id="ufInputPrefix">UF</span>
                                    <input type="number" class="input-cr" id="ufInput"
                                           placeholder="Ej: 100" min="0" step="0.01"
                                           oninput="UF.calcular()" autocomplete="off">
                                </div>
                            </div>

                            <div class="result-card result-total" aria-live="polite">
                                <span class="result-label" id="ufResultLabel">Equivalente en CLP</span>
                                <span class="result-value font-mono" id="ufResultado">—</span>
                                <span class="result-sub" id="ufResultSub">Ingresa un monto para calcular</span>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button class="btn btn-cr-accent" onclick="UF.copiar()">
                                    <i class="fa-solid fa-copy me-1"></i>Copiar
                                </button>
                                <button class="btn btn-outline-secondary" onclick="UF.limpiar()">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="col-lg-5">
                    <div class="calc-card animate-fade-in-up stagger-3">
                        <div class="p-4">
                            <h3 class="fs-6 fw-700 mb-3">
                                <i class="fa-solid fa-circle-info me-2 text-accent"></i>¿Qué es la UF?
                            </h3>
                            <p class="small text-secondary mb-3">
                                La <strong>Unidad de Fomento (UF)</strong> es una unidad de cuenta reajustable 
                                según inflación (IPC). Se usa en contratos de arrendamiento, créditos hipotecarios 
                                y operaciones financieras en Chile.
                            </p>
                            <ul class="small text-secondary ps-3 mb-3">
                                <li class="mb-1">Calculada diariamente por el Banco Central</li>
                                <li class="mb-1">Vigente desde el día 10 al día 9 del mes siguiente</li>
                                <li>Protege el valor del dinero contra la inflación</li>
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
import { Fmt, Toast, copyToClipboard } from '/assets/js/app.js';
import { UFConversor, DOM } from '/assets/js/tools.js';

const UF = {
    mode: 'uf',
    valorUF: null,

    async init() {
        try {
            const res  = await fetch('/api/uf.php', { signal: AbortSignal.timeout(8000) });
            const data = await res.json();

            if (data.valor) {
                this.valorUF = data.valor;
                UFConversor.setValor(data.valor);

                const fmt = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', minimumFractionDigits: 2 });
                document.getElementById('ufValorDisplay').textContent   = fmt.format(data.valor);
                document.getElementById('ufFechaDisplay').textContent   = '📅 ' + (data.fecha ?? '—');

                const badge = document.getElementById('ufSourceBadge');
                badge.innerHTML = data.source === 'demo'
                    ? '<span class="indicator-badge-demo"><i class="fa-solid fa-flask me-1"></i>Modo demo</span>'
                    : '<span class="indicator-badge-live">Datos en tiempo real</span>';
            }
        } catch (e) {
            document.getElementById('ufValorDisplay').textContent = 'Sin datos';
        }
    },

    setMode(m) {
        this.mode = m;
        document.getElementById('tabUfClp').classList.toggle('active', m === 'uf');
        document.getElementById('tabClpUf').classList.toggle('active', m === 'clp');
        document.getElementById('ufInputLabel').textContent  = m === 'uf' ? 'Monto en UF' : 'Monto en Pesos (CLP)';
        document.getElementById('ufInputPrefix').textContent = m === 'uf' ? 'UF' : '$';
        document.getElementById('ufResultLabel').textContent = m === 'uf' ? 'Equivalente en CLP' : 'Equivalente en UF';
        document.getElementById('ufInput').placeholder       = m === 'uf' ? 'Ej: 100' : 'Ej: 3.850.000';
        document.getElementById('ufInput').value = '';
        DOM.updateResult('ufResultado', '—');
        document.getElementById('ufResultSub').textContent = 'Ingresa un monto para calcular';
    },

    calcular() {
        if (!this.valorUF) return;
        const v = parseFloat(document.getElementById('ufInput').value) || 0;
        if (v <= 0) return;

        const fmt    = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', minimumFractionDigits: 2 });
        const fmtUF  = new Intl.NumberFormat('es-CL', { minimumFractionDigits: 4, maximumFractionDigits: 4 });

        if (this.mode === 'uf') {
            const clp = UFConversor.ufToClp(v);
            DOM.updateResult('ufResultado', fmt.format(clp));
            document.getElementById('ufResultSub').textContent = `${fmtUF.format(v)} UF × ${fmt.format(this.valorUF)}`;
        } else {
            const uf = UFConversor.clpToUf(v);
            DOM.updateResult('ufResultado', fmtUF.format(uf) + ' UF');
            document.getElementById('ufResultSub').textContent = `${fmt.format(v)} ÷ ${fmt.format(this.valorUF)}`;
        }
    },

    copiar() { copyToClipboard(document.getElementById('ufResultado').textContent, 'Resultado copiado'); },
    limpiar() {
        document.getElementById('ufInput').value = '';
        DOM.updateResult('ufResultado', '—');
        document.getElementById('ufResultSub').textContent = 'Ingresa un monto para calcular';
    },
};

UF.init();
window.UF = UF;
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
