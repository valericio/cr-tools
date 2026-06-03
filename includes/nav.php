<?php
/**
 * Navigation — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

function navIsActive(string $path, string $current): string
{
    return $path === $current ? 'active" aria-current="page' : '';
}
?>

<nav class="navbar navbar-expand-lg navbar-cr sticky-top" id="mainNav" aria-label="Navegación principal">
    <div class="container-xl">

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="/" aria-label="CR Tools — Inicio">
            <div class="brand-icon">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect width="32" height="32" rx="8" fill="#00AEEF"/>
                    <text x="16" y="22" font-family="Inter, sans-serif" font-size="14" font-weight="800" fill="white" text-anchor="middle">CR</text>
                </svg>
            </div>
            <span class="brand-text">
                <span class="brand-name">CR Tools</span>
                <span class="brand-sub">Carrasco y Reyes</span>
            </span>
        </a>

        <!-- Dark Mode Toggle (mobile) -->
        <button class="btn btn-sm btn-ghost-cr d-lg-none me-2" id="darkToggleMobile" aria-label="Cambiar tema" title="Cambiar tema oscuro/claro">
            <i class="fa-solid fa-moon" id="darkIconMobile"></i>
        </button>

        <!-- Hamburger -->
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto gap-1">

                <li class="nav-item">
                    <a class="nav-link <?= navIsActive('/', $currentPath) ?>" href="/">
                        <i class="fa-solid fa-house-chimney me-1"></i>Inicio
                    </a>
                </li>

                <!-- Dropdown Herramientas -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false" id="toolsDropdown">
                        <i class="fa-solid fa-calculator me-1"></i>Herramientas
                    </a>
                    <ul class="dropdown-menu dropdown-menu-cr" aria-labelledby="toolsDropdown">
                        <li><span class="dropdown-header"><i class="fa-solid fa-percent me-1"></i>Tributario</span></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/iva', $currentPath) ?>" href="/tools/iva">
                            <i class="fa-solid fa-receipt me-2 text-accent"></i>Calculadora IVA
                        </a></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/honorarios', $currentPath) ?>" href="/tools/honorarios">
                            <i class="fa-solid fa-file-invoice-dollar me-2 text-accent"></i>Retención Honorarios
                        </a></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/sueldo', $currentPath) ?>" href="/tools/sueldo">
                            <i class="fa-solid fa-wallet me-2 text-accent"></i>Sueldo Líquido
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><span class="dropdown-header"><i class="fa-solid fa-chart-line me-1"></i>Indicadores</span></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/uf', $currentPath) ?>" href="/tools/uf">
                            <i class="fa-solid fa-coins me-2 text-success"></i>UF / Conversor UF
                        </a></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/utm', $currentPath) ?>" href="/tools/utm">
                            <i class="fa-solid fa-landmark me-2 text-success"></i>UTM / Conversor UTM
                        </a></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/dolar', $currentPath) ?>" href="/tools/dolar">
                            <i class="fa-solid fa-dollar-sign me-2 text-success"></i>Dólar Observado
                        </a></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/ipc', $currentPath) ?>" href="/tools/ipc">
                            <i class="fa-solid fa-arrow-trend-up me-2 text-success"></i>IPC Chile
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><span class="dropdown-header"><i class="fa-solid fa-piggy-bank me-1"></i>Financiero</span></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/interes-simple', $currentPath) ?>" href="/tools/interes-simple">
                            <i class="fa-solid fa-percent me-2 text-primary-cr"></i>Interés Simple
                        </a></li>
                        <li><a class="dropdown-item <?= navIsActive('/tools/interes-compuesto', $currentPath) ?>" href="/tools/interes-compuesto">
                            <i class="fa-solid fa-chart-area me-2 text-primary-cr"></i>Interés Compuesto
                        </a></li>
                    </ul>
                </li>
            </ul>

            <!-- Right side -->
            <div class="d-flex align-items-center gap-2">
                <!-- Dark Mode Toggle (desktop) -->
                <button class="btn btn-sm btn-ghost-cr d-none d-lg-flex align-items-center gap-1"
                        id="darkToggleDesktop" aria-label="Cambiar tema">
                    <i class="fa-solid fa-moon" id="darkIconDesktop"></i>
                    <span class="d-none d-xl-inline" id="darkLabelDesktop">Tema Oscuro</span>
                </button>

                <a href="<?= COMPANY_URL ?>" target="_blank" rel="noopener noreferrer"
                   class="btn btn-sm btn-cr-outline">
                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>
                    <span class="d-none d-md-inline">Carrasco y Reyes</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Indicadores Bar -->
<div class="indicators-bar" id="indicatorsBar" aria-label="Indicadores económicos del día">
    <div class="container-xl">
        <div class="indicators-scroll">
            <div class="indicator-item" id="ind-uf">
                <span class="indicator-label"><i class="fa-solid fa-coins me-1"></i>UF</span>
                <span class="indicator-value" id="val-uf">—</span>
            </div>
            <div class="indicator-sep" aria-hidden="true">|</div>
            <div class="indicator-item" id="ind-utm">
                <span class="indicator-label"><i class="fa-solid fa-landmark me-1"></i>UTM</span>
                <span class="indicator-value" id="val-utm">—</span>
            </div>
            <div class="indicator-sep" aria-hidden="true">|</div>
            <div class="indicator-item" id="ind-dolar">
                <span class="indicator-label"><i class="fa-solid fa-dollar-sign me-1"></i>USD</span>
                <span class="indicator-value" id="val-dolar">—</span>
            </div>
            <div class="indicator-sep" aria-hidden="true">|</div>
            <div class="indicator-item" id="ind-ipc">
                <span class="indicator-label"><i class="fa-solid fa-chart-line me-1"></i>IPC</span>
                <span class="indicator-value" id="val-ipc">—</span>
            </div>
            <div class="indicator-sep" aria-hidden="true">|</div>
            <div class="indicator-item ms-auto">
                <small class="text-muted" id="ind-updated">Actualizando...</small>
            </div>
        </div>
    </div>
</div>
