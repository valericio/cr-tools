<?php
/**
 * CacheManager — Gestión de cache en archivos JSON
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

class CacheManager
{
    private string $cacheDir;
    private int    $ttl;

    public function __construct(string $cacheDir, int $ttl = CACHE_TTL)
    {
        $this->cacheDir = rtrim($cacheDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $this->ttl      = $ttl;

        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    /**
     * Obtener datos del cache si son válidos.
     */
    public function get(string $key): ?array
    {
        $file = $this->filePath($key);

        if (!file_exists($file)) {
            return null;
        }

        $raw = @file_get_contents($file);
        if ($raw === false) {
            return null;
        }

        $data = json_decode($raw, true);
        if (!is_array($data) || !isset($data['timestamp'], $data['payload'])) {
            return null;
        }

        if ((time() - (int)$data['timestamp']) > $this->ttl) {
            return null; // Cache expirado
        }

        return $data['payload'];
    }

    /**
     * Guardar datos en cache.
     */
    public function set(string $key, array $payload): bool
    {
        $file = $this->filePath($key);
        $data = json_encode([
            'timestamp' => time(),
            'payload'   => $payload,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return file_put_contents($file, $data, LOCK_EX) !== false;
    }

    /**
     * Verificar si el cache es válido sin leerlo completo.
     */
    public function isValid(string $key): bool
    {
        $file = $this->filePath($key);
        if (!file_exists($file)) {
            return false;
        }
        return (time() - filemtime($file)) < $this->ttl;
    }

    /**
     * Limpiar cache de una clave.
     */
    public function clear(string $key): bool
    {
        $file = $this->filePath($key);
        if (file_exists($file)) {
            return unlink($file);
        }
        return true;
    }

    /**
     * Limpiar todo el cache.
     */
    public function clearAll(): array
    {
        $results = [];
        $files   = glob($this->cacheDir . '*.json');
        if ($files) {
            foreach ($files as $file) {
                $key           = basename($file, '.json');
                $results[$key] = unlink($file);
            }
        }
        return $results;
    }

    /**
     * Información del cache para el panel admin.
     */
    public function info(): array
    {
        $info  = [];
        $files = glob($this->cacheDir . '*.json');
        if ($files) {
            foreach ($files as $file) {
                $key  = basename($file, '.json');
                $raw  = @file_get_contents($file);
                $data = $raw ? json_decode($raw, true) : null;
                $info[$key] = [
                    'key'       => $key,
                    'file'      => basename($file),
                    'size'      => filesize($file),
                    'modified'  => date('d/m/Y H:i:s', filemtime($file)),
                    'timestamp' => $data['timestamp'] ?? null,
                    'age'       => $data['timestamp'] ? (time() - $data['timestamp']) : null,
                    'valid'     => $this->isValid($key),
                ];
            }
        }
        return $info;
    }

    private function filePath(string $key): string
    {
        // Sanitizar clave para evitar path traversal
        $safe = preg_replace('/[^a-zA-Z0-9_\-]/', '', $key);
        return $this->cacheDir . $safe . '.json';
    }
}
