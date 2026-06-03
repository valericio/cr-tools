<?php
/**
 * CR Tools — API Configuration
 * 
 * ⚠️  ESTE ARCHIVO NUNCA DEBE SER EXPUESTO AL FRONTEND
 * ⚠️  Incluir en .gitignore antes de subir al repositorio
 * 
 * API del Banco Central de Chile:
 * Registro en: https://si3.bcentral.cl/estadisticas/Principal1/Web/glosario/glosario.htm
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

// ── Banco Central de Chile ───────────────────────────────────
$configPath = dirname(__DIR__) . '/cache/config.json';
$dynamicConfig = [];
if (file_exists($configPath)) {
    $dynamicConfig = json_decode((string)file_get_contents($configPath), true) ?: [];
}
define('BCCH_USER', $dynamicConfig['bcch_user'] ?? 'COLOCAR_EMAIL_REGISTRO');
define('BCCH_PASS', $dynamicConfig['bcch_pass'] ?? 'COLOCAR_PASSWORD_REGISTRO');

// URL base del Banco Central
define('BCCH_API_BASE', 'https://si3.bcentral.cl/SieteRestWS/SieteRestWS.ashx');

// ── Series del Banco Central ─────────────────────────────────
define('BCCH_SERIES', [
    'uf'    => 'F073.UFF.PRE.Z.D',   // UF diaria
    'utm'   => 'F073.UTM.PRE.Z.M',   // UTM mensual
    'dolar' => 'F073.TCO.PRE.Z.D',   // Dólar observado
    'ipc'   => 'F073.IPC.VAR.Z.M',   // IPC variación mensual
]);

// ── Cache TTL (segundos) ─────────────────────────────────────
define('CACHE_TTL', 3600); // 1 hora

// ── Cache directory ──────────────────────────────────────────
define('CACHE_DIR', dirname(__DIR__) . '/cache/');
