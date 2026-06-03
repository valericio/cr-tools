<?php
/**
 * ApiClient — Proxy PHP para consumir API del Banco Central de Chile
 * 
 * La API Key NUNCA sale del servidor PHP.
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

class ApiClient
{
    private CacheManager $cache;

    public function __construct(CacheManager $cache)
    {
        $this->cache = $cache;
    }

    /**
     * Obtener valor de UF del día.
     */
    public function getUF(): array
    {
        $cached = $this->cache->get('uf');
        if ($cached !== null) {
            return array_merge($cached, ['source' => 'cache']);
        }

        $data = $this->fetchBCCH(BCCH_SERIES['uf']);
        if ($data === null) {
            return $this->fallbackData('uf');
        }

        $result = [
            'valor'  => $data['valor'],
            'fecha'  => $data['fecha'],
            'unidad' => 'CLP',
            'nombre' => 'Unidad de Fomento',
        ];

        $this->cache->set('uf', $result);
        return array_merge($result, ['source' => 'api']);
    }

    /**
     * Obtener valor de UTM del mes.
     */
    public function getUTM(): array
    {
        $cached = $this->cache->get('utm');
        if ($cached !== null) {
            return array_merge($cached, ['source' => 'cache']);
        }

        $data = $this->fetchBCCH(BCCH_SERIES['utm']);
        if ($data === null) {
            return $this->fallbackData('utm');
        }

        $result = [
            'valor'  => $data['valor'],
            'fecha'  => $data['fecha'],
            'unidad' => 'CLP',
            'nombre' => 'Unidad Tributaria Mensual',
        ];

        $this->cache->set('utm', $result);
        return array_merge($result, ['source' => 'api']);
    }

    /**
     * Obtener dólar observado.
     */
    public function getDolar(): array
    {
        $cached = $this->cache->get('dolar');
        if ($cached !== null) {
            return array_merge($cached, ['source' => 'cache']);
        }

        $data = $this->fetchBCCH(BCCH_SERIES['dolar']);
        if ($data === null) {
            return $this->fallbackData('dolar');
        }

        $result = [
            'valor'  => $data['valor'],
            'fecha'  => $data['fecha'],
            'unidad' => 'CLP',
            'nombre' => 'Dólar Observado',
        ];

        $this->cache->set('dolar', $result);
        return array_merge($result, ['source' => 'api']);
    }

    /**
     * Obtener IPC histórico (últimos 12 meses).
     */
    public function getIPC(): array
    {
        $cached = $this->cache->get('ipc');
        if ($cached !== null) {
            return array_merge($cached, ['source' => 'cache']);
        }

        $data = $this->fetchBCCHSeries(BCCH_SERIES['ipc'], 12);
        if ($data === null) {
            return $this->fallbackData('ipc');
        }

        $result = [
            'actual'   => end($data)['valor'] ?? 0,
            'fecha'    => end($data)['fecha'] ?? date('Y-m-d'),
            'historico'=> $data,
            'unidad'   => '%',
            'nombre'   => 'Índice de Precios al Consumidor',
        ];

        $this->cache->set('ipc', $result);
        return array_merge($result, ['source' => 'api']);
    }

    /**
     * Obtener todos los indicadores de una vez (para el dashboard).
     */
    public function getAllIndicadores(): array
    {
        return [
            'uf'    => $this->getUF(),
            'utm'   => $this->getUTM(),
            'dolar' => $this->getDolar(),
            'ipc'   => $this->getIPC(),
            'ts'    => time(),
        ];
    }

    // ── Private Methods ──────────────────────────────────────────

    /**
     * Llamada a la API del Banco Central — último valor de una serie.
     */
    private function fetchBCCH(string $seriesId): ?array
    {
        $today = date('Y-01-01');
        $end   = date('Y-m-d');

        $url = BCCH_API_BASE . '?' . http_build_query([
            'user'        => BCCH_USER,
            'pass'        => BCCH_PASS,
            'firstdate'   => $today,
            'lastdate'    => $end,
            'timeseries'  => $seriesId,
            'function'    => 'GetSeries',
        ]);

        $response = $this->httpGet($url);
        if ($response === null) {
            return null;
        }

        $json = json_decode($response, true);
        if (!isset($json['Series']['Obs']) || empty($json['Series']['Obs'])) {
            return null;
        }

        // Obtener el último dato disponible
        $obs = array_values($json['Series']['Obs']);
        $last = end($obs);

        return [
            'valor' => (float)str_replace(',', '.', (string)($last['value'] ?? '0')),
            'fecha' => $last['indexDateString'] ?? date('Y-m-d'),
        ];
    }

    /**
     * Llamada para obtener serie histórica (últimos N meses).
     */
    private function fetchBCCHSeries(string $seriesId, int $months = 12): ?array
    {
        $start = date('Y-m-d', strtotime("-{$months} months"));
        $end   = date('Y-m-d');

        $url = BCCH_API_BASE . '?' . http_build_query([
            'user'       => BCCH_USER,
            'pass'       => BCCH_PASS,
            'firstdate'  => $start,
            'lastdate'   => $end,
            'timeseries' => $seriesId,
            'function'   => 'GetSeries',
        ]);

        $response = $this->httpGet($url);
        if ($response === null) {
            return null;
        }

        $json = json_decode($response, true);
        if (!isset($json['Series']['Obs'])) {
            return null;
        }

        $result = [];
        foreach ($json['Series']['Obs'] as $obs) {
            $result[] = [
                'valor' => (float)str_replace(',', '.', (string)($obs['value'] ?? '0')),
                'fecha' => $obs['indexDateString'] ?? '',
            ];
        }

        return empty($result) ? null : $result;
    }

    /**
     * Petición HTTP GET con cURL.
     */
    private function httpGet(string $url, int $timeout = 10): ?string
    {
        if (!function_exists('curl_init')) {
            return null;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT      => 'CRTools/1.0 (tools.carrascoyreyes.cl)',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS      => 0,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $httpCode !== 200) {
            return null;
        }

        return (string)$response;
    }

    /**
     * Datos de fallback cuando la API no está disponible (modo demo).
     */
    private function fallbackData(string $key): array
    {
        $fallbacks = [
            'uf' => [
                'valor'  => 38500.00,
                'fecha'  => date('Y-m-d'),
                'unidad' => 'CLP',
                'nombre' => 'Unidad de Fomento',
                'source' => 'demo',
            ],
            'utm' => [
                'valor'  => 66442.00,
                'fecha'  => date('Y-m-d'),
                'unidad' => 'CLP',
                'nombre' => 'Unidad Tributaria Mensual',
                'source' => 'demo',
            ],
            'dolar' => [
                'valor'  => 948.50,
                'fecha'  => date('Y-m-d'),
                'unidad' => 'CLP',
                'nombre' => 'Dólar Observado',
                'source' => 'demo',
            ],
            'ipc' => [
                'actual'    => 0.3,
                'fecha'     => date('Y-m-d'),
                'historico' => [
                    ['valor' => 0.5, 'fecha' => date('Y-m-d', strtotime('-11 months'))],
                    ['valor' => 0.2, 'fecha' => date('Y-m-d', strtotime('-10 months'))],
                    ['valor' => 0.4, 'fecha' => date('Y-m-d', strtotime('-9 months'))],
                    ['valor' => 0.6, 'fecha' => date('Y-m-d', strtotime('-8 months'))],
                    ['valor' => 0.1, 'fecha' => date('Y-m-d', strtotime('-7 months'))],
                    ['valor' => 0.3, 'fecha' => date('Y-m-d', strtotime('-6 months'))],
                    ['valor' => 0.7, 'fecha' => date('Y-m-d', strtotime('-5 months'))],
                    ['valor' => 0.2, 'fecha' => date('Y-m-d', strtotime('-4 months'))],
                    ['valor' => 0.4, 'fecha' => date('Y-m-d', strtotime('-3 months'))],
                    ['valor' => 0.5, 'fecha' => date('Y-m-d', strtotime('-2 months'))],
                    ['valor' => 0.1, 'fecha' => date('Y-m-d', strtotime('-1 month'))],
                    ['valor' => 0.3, 'fecha' => date('Y-m-d')],
                ],
                'unidad' => '%',
                'nombre' => 'Índice de Precios al Consumidor',
                'source' => 'demo',
            ],
        ];

        return $fallbacks[$key] ?? ['source' => 'demo', 'error' => 'Indicador no encontrado'];
    }
}
