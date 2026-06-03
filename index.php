<?php
/**
 * CR Tools — Dashboard Principal
 * tools.carrascoyreyes.cl
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once INCLUDES_DIR . 'Security.php';

$pageTitle       = 'CR Tools — Herramientas Tributarias y Financieras Chile';
$pageDescription = 'Plataforma gratuita de herramientas tributarias y financieras para Chile: Calculadora IVA, UF, UTM, Dólar, Sueldo Líquido, Honorarios, Interés y más.';
$pageKeywords    = 'herramientas tributarias chile, calculadora iva, uf hoy, utm chile, dolar observado, sueldo liquido chile, honorarios, interes simple compuesto';
$bodyClass       = 'home-page';

$tools = [
    [
        'id'    => 'tool-iva',
        'icon'  => 'fa-receipt',
        'color' => 'text-accent',
        'title' => 'Calculadora IVA',
        'desc'  => 'Calcula IVA 19%: neto a bruto, bruto a neto u obtén solo el IVA de cualquier monto.',
        'url'   => '/tools/iva',
        'cat'   => 'Tributario',
    ],
    [
        'id'    => 'tool-honorarios',
        'icon'  => 'fa-file-invoice-dollar',
        'color' => 'text-accent',
        'title' => 'Retención Honorarios',
        'desc'  => 'Calcula la retención de honorarios (13.5% año 2025). Tasa configurable.',
        'url'   => '/tools/honorarios',
        'cat'   => 'Tributario',
    ],
    [
        'id'    => 'tool-sueldo',
        'icon'  => 'fa-wallet',
        'color' => 'text-accent',
        'title' => 'Sueldo Líquido',
        'desc'  => 'Descuentos AFP, Salud y AFC (Seguro de Cesantía). Gráfico de distribución.',
        'url'   => '/tools/sueldo',
        'cat'   => 'Tributario',
    ],
    [
        'id'    => 'tool-uf',
        'icon'  => 'fa-coins',
        'color' => 'text-success',
        'title' => 'UF Hoy',
        'desc'  => 'Valor de la Unidad de Fomento del día. Conversor UF ↔ CLP al instante.',
        'url'   => '/tools/uf',
        'cat'   => 'Indicadores',
    ],
    [
        'id'    => 'tool-utm',
        'icon'  => 'fa-landmark',
        'color' => 'text-success',
        'title' => 'UTM Hoy',
        'desc'  => 'Unidad Tributaria Mensual vigente. Conversor UTM ↔ CLP.',
        'url'   => '/tools/utm',
        'cat'   => 'Indicadores',
    ],
    [
        'id'    => 'tool-dolar',
        'icon'  => 'fa-dollar-sign',
        'color' => 'text-success',
        'title' => 'Dólar Observado',
        'desc'  => 'Tipo de cambio USD/CLP oficial del Banco Central. Conversor bidireccional.',
        'url'   => '/tools/dolar',
        'cat'   => 'Indicadores',
    ],
    [
        'id'    => 'tool-ipc',
        'icon'  => 'fa-arrow-trend-up',
        'color' => 'text-success',
        'title' => 'IPC Chile',
        'desc'  => 'Índice de Precios al Consumidor. Valor actual y gráfico histórico de los últimos 12 meses.',
        'url'   => '/tools/ipc',
        'cat'   => 'Indicadores',
    ],
    [
        'id'    => 'tool-interes-simple',
        'icon'  => 'fa-percent',
        'color' => 'text-primary-cr',
        'title' => 'Interés Simple',
        'desc'  => 'Fórmula: I = C × r × t. Calcula el interés y monto final de cualquier inversión.',
        'url'   => '/tools/interes-simple',
        'cat'   => 'Financiero',
    ],
    [
        'id'    => 'tool-interes-compuesto',
        'icon'  => 'fa-chart-area',
        'color' => 'text-primary-cr',
        'title' => 'Interés Compuesto',
        'desc'  => 'M = C × (1 + r/n)^(n×t). Gráfico de crecimiento y comparación con interés simple.',
        'url'   => '/tools/interes-compuesto',
        'cat'   => 'Financiero',
    ],
];

$categories = ['Tributario', 'Indicadores', 'Financiero'];

require_once INCLUDES_DIR . 'header.php';
require_once INCLUDES_DIR . 'nav.php';
?>

<main id="main-content">

    <!-- ── HERO ────────────────────────────────────────────── -->
    <section class="hero-section" aria-labelledby="hero-title">
        <div class="container-xl position-relative" style="z-index:1">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-badge animate-fade-in-up">
                        <i class="fa-solid fa-bolt"></i>
                        Herramientas gratuitas para Chile
                    </div>

                    <h1 class="display-hero text-white animate-fade-in-up stagger-1" id="hero-title">
                        Calcula sin límites,<br>
                        <span style="color:rgba(255,255,255,0.7)">decide con</span>
                        <span style="color:#00AEEF">confianza</span>
                    </h1>

                    <p class="text-white-50 fs-5 mt-3 mb-4 animate-fade-in-up stagger-2" style="max-width:520px">
                        Plataforma de herramientas tributarias y financieras para Chile.
                        IVA, UF, UTM, Dólar, Sueldo Líquido, Honorarios y más.
                    </p>

                    <div class="d-flex gap-3 flex-wrap animate-fade-in-up stagger-3">
                        <a href="#tools" class="btn btn-cr-primary btn-lg">
                            <i class="fa-solid fa-calculator me-2"></i>Ver herramientas
                        </a>
                        <a href="<?= COMPANY_URL ?>" target="_blank" rel="noopener"
                           class="btn btn-cr-outline btn-lg">
                            <i class="fa-solid fa-building me-2"></i>Carrasco y Reyes
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-flex justify-content-end animate-fade-in-up stagger-4">
                    <!-- Floating Stats -->
                    <div class="d-flex flex-column gap-3" style="max-width:260px">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-cr-xl" style="background:rgba(255,255,255,0.12);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15)">
                            <div class="text-white" style="font-size:1.8rem"><i class="fa-solid fa-coins"></i></div>
                            <div>
                                <div class="text-white-50 small">UF hoy</div>
                                <div class="text-white font-mono fw-700" id="heroUf">Cargando...</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-cr-xl" style="background:rgba(255,255,255,0.12);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15)">
                            <div class="text-white" style="font-size:1.8rem"><i class="fa-solid fa-dollar-sign"></i></div>
                            <div>
                                <div class="text-white-50 small">Dólar</div>
                                <div class="text-white font-mono fw-700" id="heroDolar">Cargando...</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-cr-xl" style="background:rgba(255,255,255,0.12);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15)">
                            <div class="text-white" style="font-size:1.8rem"><i class="fa-solid fa-landmark"></i></div>
                            <div>
                                <div class="text-white-50 small">UTM</div>
                                <div class="text-white font-mono fw-700" id="heroUtm">Cargando...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── TOOLS GRID ─────────────────────────────────────── -->
    <section class="py-5" id="tools" aria-labelledby="tools-title">
        <div class="container-xl">

            <?php foreach ($categories as $idx => $cat): ?>
            <?php $catTools = array_filter($tools, fn($t) => $t['cat'] === $cat); ?>

            <div class="mb-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="section-title mb-0" id="tools-title"><?= Security::escape($cat) ?></div>
                    <div class="flex-grow-1" style="height:1px;background:var(--surface-border)"></div>
                    <span class="badge rounded-pill" style="background:var(--cr-gradient-card);color:var(--text-secondary);border:1px solid var(--surface-border)">
                        <?= count($catTools) ?> herramientas
                    </span>
                </div>

                <div class="row g-3">
                    <?php foreach ($catTools as $ti => $tool): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="<?= Security::escape($tool['url']) ?>"
                           class="tool-card animate-fade-in-up stagger-<?= ($ti % 6) + 1 ?>"
                           id="<?= Security::escape($tool['id']) ?>"
                           aria-label="<?= Security::escape($tool['title']) ?>">
                            <div class="tool-card-icon <?= Security::escape($tool['color']) ?>">
                                <i class="fa-solid <?= Security::escape($tool['icon']) ?>"></i>
                            </div>
                            <div>
                                <h2 class="tool-card-title"><?= Security::escape($tool['title']) ?></h2>
                                <p class="tool-card-desc"><?= Security::escape($tool['desc']) ?></p>
                            </div>
                            <div class="tool-card-arrow">
                                Calcular <i class="fa-solid fa-arrow-right fa-xs"></i>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </section>

    <!-- ── WHY CR TOOLS ───────────────────────────────────── -->
    <section class="py-5" style="background: var(--surface-1); border-top: 1px solid var(--surface-border)">
        <div class="container-xl">
            <div class="text-center mb-4">
                <h2 class="section-title">¿Por qué CR Tools?</h2>
                <p class="section-subtitle">Desarrollado por profesionales, para profesionales</p>
            </div>
            <div class="row g-4 justify-content-center">
                <?php
                $features = [
                    ['fa-bolt', 'Rápido y preciso', 'Cálculos instantáneos. Sin esperas.'],
                    ['fa-shield-halved', 'Seguro', 'Sin registro. Sin datos personales almacenados.'],
                    ['fa-mobile-screen-button', 'Mobile First', '100% funcional en celular, tablet y desktop.'],
                    ['fa-database', 'Datos oficiales', 'Indicadores del Banco Central de Chile en tiempo real.'],
                    ['fa-wifi', 'Offline Ready', 'PWA instalable. Funciona sin conexión básicamente.'],
                    ['fa-circle-check', 'Gratuito', 'Todas las herramientas son completamente gratuitas.'],
                ];
                foreach ($features as $i => $f): ?>
                <div class="col-6 col-lg-4">
                    <div class="stat-card animate-fade-in-up stagger-<?= $i + 1 ?>">
                        <div class="mb-2" style="color:var(--cr-accent);font-size:1.5rem">
                            <i class="fa-solid <?= $f[0] ?>"></i>
                        </div>
                        <div class="stat-label mb-1"><?= $f[1] ?></div>
                        <small class="text-secondary"><?= $f[2] ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</main>

<script type="module">
// Hero indicators
(async () => {
    try {
        const res  = await fetch('/api/indicadores.php', { signal: AbortSignal.timeout(8000) });
        const data = await res.json();
        const fmt  = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', minimumFractionDigits: 2 });
        if (data.uf?.valor)    document.getElementById('heroUf').textContent    = fmt.format(data.uf.valor);
        if (data.dolar?.valor) document.getElementById('heroDolar').textContent = fmt.format(data.dolar.valor);
        if (data.utm?.valor)   document.getElementById('heroUtm').textContent   = fmt.format(data.utm.valor);
    } catch (e) {
        ['heroUf','heroDolar','heroUtm'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = '—';
        });
    }
})();
</script>

<?php require_once INCLUDES_DIR . 'footer.php'; ?>
