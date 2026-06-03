<?php
/**
 * Security — Input sanitization, CSRF and XSS protection
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

class Security
{
    /**
     * Sanitizar string de entrada.
     */
    public static function sanitizeString(mixed $value, int $maxLength = 255): string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }
        $str = strip_tags(trim((string)$value));
        $str = mb_substr($str, 0, $maxLength);
        return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Sanitizar número flotante.
     */
    public static function sanitizeFloat(mixed $value, float $min = 0, float $max = PHP_FLOAT_MAX): float
    {
        $float = filter_var($value, FILTER_VALIDATE_FLOAT, ['options' => ['decimal' => '.']]);
        if ($float === false) {
            return 0.0;
        }
        return max($min, min($max, $float));
    }

    /**
     * Sanitizar número entero.
     */
    public static function sanitizeInt(mixed $value, int $min = 0, int $max = PHP_INT_MAX): int
    {
        $int = filter_var($value, FILTER_VALIDATE_INT);
        if ($int === false) {
            return 0;
        }
        return max($min, min($max, $int));
    }

    /**
     * Escapar HTML para output seguro.
     */
    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Generar token CSRF.
     */
    public static function generateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Validar token CSRF.
     */
    public static function validateCsrfToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        return hash_equals($sessionToken, $token);
    }

    /**
     * Verificar que la petición es AJAX (X-Requested-With).
     */
    public static function isAjax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Verificar método HTTP.
     */
    public static function isMethod(string $method): bool
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? '') === strtoupper($method);
    }

    /**
     * Enviar respuesta JSON segura desde API endpoint.
     */
    public static function jsonResponse(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }

    /**
     * Redirigir con protección.
     */
    public static function redirect(string $url): never
    {
        // Solo permitir redirecciones relativas o al mismo dominio
        if (!str_starts_with($url, '/') && !str_starts_with($url, APP_URL)) {
            $url = '/';
        }
        header('Location: ' . $url, true, 302);
        exit;
    }

    /**
     * Obtener IP del cliente de forma segura.
     */
    public static function getClientIp(): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = trim(explode(',', $_SERVER[$header])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    /**
     * Validar que un valor pertenece a una lista blanca.
     */
    public static function inWhitelist(mixed $value, array $whitelist): bool
    {
        return in_array($value, $whitelist, true);
    }
}
