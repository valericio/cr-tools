<?php
/**
 * CR Tools — App Configuration
 * 
 * @package CRTools
 * @version 1.0.1
 */

declare(strict_types=1);

// ── Aplicación ───────────────────────────────────────────────
define('APP_NAME',    'CR Tools');
define('APP_VERSION', '1.0.1');
define('APP_URL',     'https://tools.carrascoyreyes.cl');
define('APP_LANG',    'es-CL');
define('APP_TIMEZONE', 'America/Santiago');
define('APP_ENV',     getenv('APP_ENV') ?: 'production');

// ── Empresa ──────────────────────────────────────────────────
define('COMPANY_NAME',  'Carrasco y Reyes');
define('COMPANY_URL',   'https://carrascoyreyes.cl');
define('COMPANY_EMAIL', 'contacto@carrascoyreyes.cl');

// ── Dynamic Configuration ─────────────────────────────────────
$configPath = dirname(__DIR__) . '/cache/config.json';
$dynamicConfig = [];
if (file_exists($configPath)) {
    $dynamicConfig = json_decode((string)file_get_contents($configPath), true) ?: [];
}

// ── Analytics (configurable desde admin) ─────────────────────
define('GA4_ID', $dynamicConfig['ga4_id'] ?? '');

// ── Admin Credentials ────────────────────────────────────────
define('ADMIN_USER',     $dynamicConfig['admin_user'] ?? 'admin');
define('ADMIN_PASS_HASH', $dynamicConfig['admin_pass_hash'] ?? '$2y$12$UJO1HsTzgYaymS/0KHOFYu5bhv/SUnkAx6tENbBXTrdHH2/BWPA0S');

// ── Rutas del sistema ────────────────────────────────────────
define('ROOT_DIR',     dirname(__DIR__));
define('INCLUDES_DIR', ROOT_DIR . '/includes/');
define('ASSETS_DIR',   ROOT_DIR . '/assets/');

// ── Rate Limiting ────────────────────────────────────────────
define('RATE_LIMIT_MAX',    60);   // Requests por ventana
define('RATE_LIMIT_WINDOW', 60);   // Ventana en segundos

// ── Timezone ─────────────────────────────────────────────────
date_default_timezone_set(APP_TIMEZONE);

// ── Error handling según entorno ─────────────────────────────
if (APP_ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', ROOT_DIR . '/cache/error.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}
