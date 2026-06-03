<?php
/**
 * Footer global — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);
?>

<footer class="footer-cr" aria-label="Pie de página">
    <div class="container-xl">
        <div class="row g-4">

            <!-- Brand col -->
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <svg width="36" height="36" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <rect width="32" height="32" rx="8" fill="#00AEEF"/>
                        <text x="16" y="22" font-family="Inter, sans-serif" font-size="14" font-weight="800" fill="white" text-anchor="middle">CR</text>
                    </svg>
                    <span class="fw-700 fs-5 text-white">CR Tools</span>
                </div>
                <p class="text-muted-footer mb-3">
                    Herramientas tributarias y financieras para Chile.
                    Gratuitas, actualizadas y optimizadas para profesionales y empresas.
                </p>
                <div class="d-flex gap-2">
                    <a href="<?= COMPANY_URL ?>" target="_blank" rel="noopener noreferrer"
                       class="btn btn-sm btn-footer-link" aria-label="Visitar Carrasco y Reyes">
                        <i class="fa-solid fa-globe me-1"></i>carrascoyreyes.cl
                    </a>
                </div>
            </div>

            <!-- Tools col -->
            <div class="col-6 col-lg-2">
                <h3 class="footer-heading">Tributario</h3>
                <ul class="footer-links">
                    <li><a href="/tools/iva">Calculadora IVA</a></li>
                    <li><a href="/tools/honorarios">Retención Honorarios</a></li>
                    <li><a href="/tools/sueldo">Sueldo Líquido</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h3 class="footer-heading">Indicadores</h3>
                <ul class="footer-links">
                    <li><a href="/tools/uf">UF Hoy</a></li>
                    <li><a href="/tools/utm">UTM Hoy</a></li>
                    <li><a href="/tools/dolar">Dólar Observado</a></li>
                    <li><a href="/tools/ipc">IPC Chile</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h3 class="footer-heading">Financiero</h3>
                <ul class="footer-links">
                    <li><a href="/tools/interes-simple">Interés Simple</a></li>
                    <li><a href="/tools/interes-compuesto">Interés Compuesto</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h3 class="footer-heading">Legal</h3>
                <ul class="footer-links">
                    <li><a href="/robots.txt">Robots.txt</a></li>
                    <li><a href="/sitemap.xml">Sitemap</a></li>
                </ul>
                <div class="mt-3">
                    <a href="/admin" class="btn btn-sm btn-footer-admin" aria-label="Panel administrador">
                        <i class="fa-solid fa-lock me-1"></i>Admin
                    </a>
                </div>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p class="mb-0 text-muted-footer">
                &copy; <?= date('Y') ?> <a href="<?= COMPANY_URL ?>" target="_blank" rel="noopener">Carrasco y Reyes</a>.
                CR Tools v<?= APP_VERSION ?> — Datos referenciales, verificar con fuentes oficiales.
            </p>
            <p class="mb-0 text-muted-footer small">
                Indicadores: <a href="https://si3.bcentral.cl" target="_blank" rel="noopener noreferrer">Banco Central de Chile</a>
            </p>
        </div>
    </div>
</footer>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<!-- CR Tools App -->
<script src="/assets/js/app.js" type="module"></script>

<!-- Service Worker Registration -->
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js', { scope: '/' })
        .catch(() => {}); // Silently fail
}
</script>
</body>
</html>
