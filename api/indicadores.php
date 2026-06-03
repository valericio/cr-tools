<?php
/**
 * API /api/indicadores.php — Todos los indicadores en una llamada
 * 
 * GET /api/indicadores.php
 * Retorna: { uf, utm, dolar, ipc, ts }
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/api.php';
require_once INCLUDES_DIR . 'Security.php';
require_once INCLUDES_DIR . 'RateLimiter.php';
require_once INCLUDES_DIR . 'CacheManager.php';
require_once INCLUDES_DIR . 'ApiClient.php';

// Solo GET
if (!Security::isMethod('GET')) {
    Security::jsonResponse(['error' => 'Método no permitido'], 405);
}

// Rate Limiting
$limiter = new RateLimiter(CACHE_DIR);
$ip      = Security::getClientIp();

if (!$limiter->check($ip)) {
    header('Retry-After: 60');
    Security::jsonResponse(['error' => 'Demasiadas solicitudes. Intente en 1 minuto.'], 429);
}

// Headers CORS y cache
header('Access-Control-Allow-Origin: ' . APP_URL);
header('Cache-Control: public, max-age=300');
header('Vary: Accept-Encoding');

// Obtener indicadores
$cache  = new CacheManager(CACHE_DIR);
$client = new ApiClient($cache);

try {
    $data = $client->getAllIndicadores();
    Security::jsonResponse($data, 200);
} catch (Throwable $e) {
    Security::jsonResponse(['error' => 'Error interno del servidor'], 500);
}
