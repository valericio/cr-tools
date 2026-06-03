<?php
/**
 * API /api/uf.php — Valor UF del día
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

if (!Security::isMethod('GET')) {
    Security::jsonResponse(['error' => 'Método no permitido'], 405);
}

$limiter = new RateLimiter(CACHE_DIR);
if (!$limiter->check(Security::getClientIp())) {
    Security::jsonResponse(['error' => 'Rate limit excedido'], 429);
}

header('Access-Control-Allow-Origin: ' . APP_URL);
header('Cache-Control: public, max-age=300');

$cache  = new CacheManager(CACHE_DIR);
$client = new ApiClient($cache);

try {
    Security::jsonResponse($client->getUF());
} catch (Throwable $e) {
    Security::jsonResponse(['error' => 'Error al obtener UF'], 500);
}
