<?php
/**
 * RateLimiter — Protección básica por IP usando archivos de sesión
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

class RateLimiter
{
    private string $cacheDir;
    private int    $maxRequests;
    private int    $window;

    public function __construct(string $cacheDir, int $maxRequests = RATE_LIMIT_MAX, int $window = RATE_LIMIT_WINDOW)
    {
        $this->cacheDir    = rtrim($cacheDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $this->maxRequests = $maxRequests;
        $this->window      = $window;
    }

    /**
     * Verificar si el IP puede hacer la petición.
     */
    public function check(string $ip): bool
    {
        $file = $this->filePath($ip);
        $now  = time();

        if (file_exists($file)) {
            $data = json_decode((string)@file_get_contents($file), true);
            if (is_array($data)) {
                // Limpiar requests fuera de la ventana
                $data['requests'] = array_filter(
                    $data['requests'] ?? [],
                    fn($ts) => ($now - $ts) < $this->window
                );

                if (count($data['requests']) >= $this->maxRequests) {
                    return false; // Rate limit alcanzado
                }
            } else {
                $data = ['requests' => []];
            }
        } else {
            $data = ['requests' => []];
        }

        $data['requests'][] = $now;
        file_put_contents($file, json_encode($data), LOCK_EX);

        return true;
    }

    /**
     * Obtener el número de peticiones restantes.
     */
    public function remaining(string $ip): int
    {
        $file = $this->filePath($ip);
        $now  = time();

        if (!file_exists($file)) {
            return $this->maxRequests;
        }

        $data = json_decode((string)@file_get_contents($file), true);
        if (!is_array($data)) {
            return $this->maxRequests;
        }

        $recent = array_filter(
            $data['requests'] ?? [],
            fn($ts) => ($now - $ts) < $this->window
        );

        return max(0, $this->maxRequests - count($recent));
    }

    private function filePath(string $ip): string
    {
        $safe = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $ip);
        return $this->cacheDir . 'rl_' . md5($safe) . '.json';
    }
}
