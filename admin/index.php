<?php
/**
 * Admin Panel — Login + Dashboard
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/api.php';
require_once INCLUDES_DIR . 'Security.php';
require_once INCLUDES_DIR . 'CacheManager.php';

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_secure'   => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true,
    ]);
}

$isLogged = !empty($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;

// ── Handle login POST ─────────────────────────────────────────
$loginError = '';
if (!$isLogged && Security::isMethod('POST')) {
    $user  = Security::sanitizeString($_POST['username'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!Security::validateCsrfToken($token)) {
        $loginError = 'Token de seguridad inválido. Recargue la página.';
    } elseif ($user === ADMIN_USER && password_verify($pass, ADMIN_PASS_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged']  = true;
        $_SESSION['admin_user']    = $user;
        $_SESSION['admin_since']   = time();
        Security::redirect('/admin/');
    } else {
        sleep(1); // Throttle brute-force
        $loginError = 'Credenciales incorrectas.';
    }
}

// ── Handle logout ─────────────────────────────────────────────
if (isset($_GET['logout']) && $isLogged) {
    session_destroy();
    Security::redirect('/admin/');
}

// ── Routing sections ──────────────────────────────────────────
$section = Security::sanitizeString($_GET['section'] ?? 'dashboard');
if (!in_array($section, ['dashboard', 'cache', 'config'])) {
    $section = 'dashboard';
}

$actionMsg = '';
$actionMsgType = 'success';

if (isset($_GET['success']) && $_GET['success'] === '1') {
    $actionMsg = 'Configuración guardada correctamente.';
    $actionMsgType = 'success';
}

// ── Dashboard data (if logged) ────────────────────────────────
$cacheInfo  = [];
$statsFile  = CACHE_DIR . 'stats.json';
$stats      = [];

if ($isLogged) {
    $cache     = new CacheManager(CACHE_DIR);
    $cacheInfo = $cache->info();

    if (file_exists($statsFile)) {
        $stats = json_decode((string)file_get_contents($statsFile), true) ?? [];
    }

    // Handle POST actions
    if (Security::isMethod('POST') && isset($_POST['action'])) {
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $actionMsg = 'Token inválido';
            $actionMsgType = 'danger';
        } elseif ($_POST['action'] === 'clear_all') {
            $cache->clearAll();
            $actionMsg = 'Cache limpiado correctamente.';
            $actionMsgType = 'success';
            $cacheInfo = [];
        } elseif ($_POST['action'] === 'clear_key' && isset($_POST['key'])) {
            $key = Security::sanitizeString($_POST['key']);
            $cache->clear($key);
            $actionMsg = "Cache '{$key}' eliminado.";
            $actionMsgType = 'success';
            $cacheInfo = $cache->info();
        } elseif ($_POST['action'] === 'save_config') {
            // Load current config
            $configPath = CACHE_DIR . 'config.json';
            $currentConfig = [];
            if (file_exists($configPath)) {
                $currentConfig = json_decode((string)file_get_contents($configPath), true) ?: [];
            }
            
            $bcchUser = Security::sanitizeString($_POST['bcch_user'] ?? '');
            $bcchPass = $_POST['bcch_pass'] ?? '';
            $ga4Id    = Security::sanitizeString($_POST['ga4_id'] ?? '');
            $adminUser = Security::sanitizeString($_POST['admin_user'] ?? 'admin');
            
            $newPassword     = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            $errors = [];
            if ($newPassword !== '') {
                if (strlen($newPassword) < 8) {
                    $errors[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
                } elseif ($newPassword !== $confirmPassword) {
                    $errors[] = 'Las nuevas contraseñas no coinciden.';
                }
            }
            
            if (empty($errors)) {
                $configData = [
                    'bcch_user'       => $bcchUser,
                    'bcch_pass'       => ($bcchPass !== '') ? $bcchPass : ($currentConfig['bcch_pass'] ?? 'COLOCAR_PASSWORD_REGISTRO'),
                    'ga4_id'          => $ga4Id,
                    'admin_user'      => $adminUser !== '' ? $adminUser : 'admin',
                    'admin_pass_hash' => ($newPassword !== '') ? password_hash($newPassword, PASSWORD_BCRYPT) : ($currentConfig['admin_pass_hash'] ?? ADMIN_PASS_HASH),
                ];
                
                if (file_put_contents($configPath, json_encode($configData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))) {
                    if ($_SESSION['admin_user'] === ADMIN_USER) {
                        $_SESSION['admin_user'] = $configData['admin_user'];
                    }
                    header('Location: /admin/?section=config&success=1');
                    exit;
                } else {
                    $actionMsg = 'Error al escribir el archivo de configuración.';
                    $actionMsgType = 'danger';
                }
            } else {
                $actionMsg = implode(' ', $errors);
                $actionMsgType = 'danger';
            }
        }
    }
}

$csrfToken = Security::generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="es-CL" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, interactive-widget=resizes-content">
    <title>Admin Panel — CR Tools</title>
    <meta name="robots" content="noindex, nofollow">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        .admin-login-wrap { min-height: 100vh; display:flex; align-items:center; justify-content:center; background: var(--cr-gradient-hero); }
        .admin-login-card { background: var(--surface-bg); border-radius: var(--radius-2xl); padding: 2.5rem; max-width: 420px; width: 100%; box-shadow: var(--shadow-xl); }
        .admin-stat { background: var(--surface-bg); border: 1px solid var(--surface-border); border-radius: var(--radius-xl); padding: 1.25rem; text-align: center; }
        .admin-stat-value { font-size: 1.75rem; font-weight: 800; color: var(--cr-accent); font-family: var(--font-mono); }
        .admin-table td, .admin-table th { vertical-align: middle; font-size: .85rem; }
    </style>
</head>
<body>

<?php if (!$isLogged): ?>
<!-- ── LOGIN FORM ─────────────────────────────────────── -->
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="text-center mb-4">
            <div class="mb-3">
                <svg width="56" height="56" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect width="32" height="32" rx="8" fill="#00AEEF"/>
                    <text x="16" y="22" font-family="Inter, sans-serif" font-size="14" font-weight="800" fill="white" text-anchor="middle">CR</text>
                </svg>
            </div>
            <h1 class="fs-4 fw-800 mb-1">Panel Admin</h1>
            <p class="text-secondary small">CR Tools — Acceso restringido</p>
        </div>

        <?php if ($loginError): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
            <i class="fa-solid fa-circle-xmark"></i>
            <span><?= Security::escape($loginError) ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="/admin/" novalidate>
            <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">

            <div class="mb-3">
                <label class="form-label-cr" for="username">Usuario</label>
                <div class="d-flex gap-2">
                    <span class="input-prefix"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="input-cr" id="username" name="username"
                           placeholder="admin" required autocomplete="username"
                           maxlength="64" value="<?= Security::escape($_POST['username'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label-cr" for="password">Contraseña</label>
                <div class="d-flex gap-2">
                    <span class="input-prefix"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" class="input-cr" id="password" name="password"
                           placeholder="••••••••••" required autocomplete="current-password">
                </div>
            </div>

            <button type="submit" class="btn btn-cr-primary w-100">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Ingresar
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="/" class="text-muted small text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i>Volver a CR Tools
            </a>
        </div>
    </div>
</div>

<?php else: ?>
<!-- ── DASHBOARD ──────────────────────────────────────── -->
<div class="d-flex" style="min-height:100vh">

    <!-- Sidebar -->
    <aside class="admin-sidebar d-none d-md-block" style="width:240px; flex-shrink:0">
        <div class="text-center mb-4">
            <svg width="40" height="40" viewBox="0 0 32 32" fill="none">
                <rect width="32" height="32" rx="8" fill="#00AEEF"/>
                <text x="16" y="22" font-family="Inter, sans-serif" font-size="14" font-weight="800" fill="white" text-anchor="middle">CR</text>
            </svg>
            <div class="text-white fw-700 mt-2" style="font-size:.95rem">CR Tools Admin</div>
            <div class="text-white-50 small"><?= Security::escape($_SESSION['admin_user'] ?? 'admin') ?></div>
        </div>
        <nav>
            <ul class="nav flex-column gap-1">
                <li><a class="nav-link <?= $section === 'dashboard' ? 'active' : '' ?>" href="/admin/"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a></li>
                <li><a class="nav-link <?= $section === 'cache' ? 'active' : '' ?>" href="/admin/?section=cache"><i class="fa-solid fa-database me-2"></i>Cache</a></li>
                <li><a class="nav-link <?= $section === 'config' ? 'active' : '' ?>" href="/admin/?section=config"><i class="fa-solid fa-gear me-2"></i>Configuración</a></li>
                <li class="mt-auto" style="margin-top:auto!important">
                    <a class="nav-link text-danger-emphasis" href="/admin/?logout=1">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>Cerrar sesión
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- Content -->
    <main class="admin-content flex-grow-1">
        <!-- Mobile navbar -->
        <div class="d-flex d-md-none justify-content-between align-items-center bg-dark text-white p-3 mb-4 rounded shadow-sm">
            <div class="d-flex align-items-center gap-2">
                <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                    <rect width="32" height="32" rx="8" fill="#00AEEF"/>
                    <text x="16" y="22" font-family="Inter, sans-serif" font-size="14" font-weight="800" fill="white" text-anchor="middle">CR</text>
                </svg>
                <span class="fw-700 fs-6">CR Admin</span>
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Menú
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item <?= $section === 'dashboard' ? 'active' : '' ?>" href="/admin/">Dashboard</a></li>
                    <li><a class="dropdown-item <?= $section === 'cache' ? 'active' : '' ?>" href="/admin/?section=cache">Cache</a></li>
                    <li><a class="dropdown-item <?= $section === 'config' ? 'active' : '' ?>" href="/admin/?section=config">Configuración</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="/admin/?logout=1">Cerrar sesión</a></li>
                </ul>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fs-4 fw-800 mb-0">
                    <?php
                    if ($section === 'cache') {
                        echo 'Gestión de Cache';
                    } elseif ($section === 'config') {
                        echo 'Configuración';
                    } else {
                        echo 'Dashboard';
                    }
                    ?>
                </h2>
                <small class="text-secondary">Bienvenido, <?= Security::escape($_SESSION['admin_user'] ?? 'admin') ?></small>
            </div>
            <a href="/" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Ver sitio
            </a>
        </div>

        <?php if (!empty($actionMsg)): ?>
        <div class="alert alert-<?= $actionMsgType ?> d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="fa-solid <?= $actionMsgType === 'danger' ? 'fa-circle-xmark' : 'fa-circle-check' ?>"></i>
            <?= Security::escape($actionMsg) ?>
        </div>
        <?php endif; ?>

        <?php if ($section === 'dashboard'): ?>
        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="admin-stat">
                    <div class="admin-stat-value"><?= count($cacheInfo) ?></div>
                    <div class="stat-label">Caches activos</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="admin-stat">
                    <div class="admin-stat-value"><?= count(array_filter($cacheInfo, fn($c) => $c['valid'])) ?></div>
                    <div class="stat-label">Caches válidos</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="admin-stat">
                    <div class="admin-stat-value"><?= APP_VERSION ?></div>
                    <div class="stat-label">Versión</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="admin-stat">
                    <div class="admin-stat-value">PHP <?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?></div>
                    <div class="stat-label">PHP Version</div>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="card border-0 shadow-sm" style="border-radius: var(--radius-xl)">
            <div class="card-header" style="border-radius: var(--radius-xl) var(--radius-xl) 0 0">
                <h3 class="fs-6 fw-700 mb-0">
                    <i class="fa-solid fa-server me-2 text-accent"></i>Información del Sistema
                </h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <table class="table table-sm mb-0" style="font-size:.82rem">
                            <tr><td class="text-secondary fw-600">PHP</td><td><?= PHP_VERSION ?></td></tr>
                            <tr><td class="text-secondary fw-600">Servidor</td><td><?= Security::escape($_SERVER['SERVER_SOFTWARE'] ?? 'Apache') ?></td></tr>
                            <tr><td class="text-secondary fw-600">Zona horaria</td><td><?= APP_TIMEZONE ?></td></tr>
                            <tr><td class="text-secondary fw-600">Entorno</td><td><?= APP_ENV ?></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm mb-0" style="font-size:.82rem">
                            <tr><td class="text-secondary fw-600">cURL</td><td><?= function_exists('curl_init') ? '<span class="text-success fw-600">✓ Activo</span>' : '<span class="text-danger">✗ Inactivo</span>' ?></td></tr>
                            <tr><td class="text-secondary fw-600">JSON</td><td><?= function_exists('json_encode') ? '<span class="text-success fw-600">✓ Activo</span>' : '✗' ?></td></tr>
                            <tr><td class="text-secondary fw-600">Cache Dir</td><td><?= is_writable(CACHE_DIR) ? '<span class="text-success fw-600">✓ Escribible</span>' : '<span class="text-danger">✗ Sin permisos</span>' ?></td></tr>
                            <tr><td class="text-secondary fw-600">API Key</td><td><?= (BCCH_USER !== 'COLOCAR_EMAIL_REGISTRO') ? '<span class="text-success fw-600">✓ Configurada</span>' : '<span class="text-warning fw-600">⚠ Pendiente</span>' ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($section === 'cache'): ?>
        <!-- Cache Management -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--radius-xl)">
            <div class="card-header d-flex justify-content-between align-items-center" style="border-radius: var(--radius-xl) var(--radius-xl) 0 0">
                <h3 class="fs-6 fw-700 mb-0">
                    <i class="fa-solid fa-database me-2 text-accent"></i>Estado del Cache
                </h3>
                <form method="POST" action="/admin/?section=cache" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
                    <input type="hidden" name="action"     value="clear_all">
                    <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('¿Limpiar todo el cache?')">
                        <i class="fa-solid fa-trash me-1"></i>Limpiar todo
                    </button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Clave</th>
                                <th>Tamaño</th>
                                <th>Modificado</th>
                                <th>Estado</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($cacheInfo)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay archivos de cache</td></tr>
                            <?php else: ?>
                                <?php foreach ($cacheInfo as $c): ?>
                                <tr>
                                    <td><span class="badge bg-secondary font-mono"><?= Security::escape($c['key']) ?></span></td>
                                    <td><?= number_format($c['size'] / 1024, 1) ?> KB</td>
                                    <td><?= Security::escape($c['modified']) ?></td>
                                    <td>
                                        <?php if ($c['valid']): ?>
                                        <span class="badge badge-valid px-2">Válido — <?= $c['age'] ? round($c['age'] / 60) . ' min' : '—' ?></span>
                                        <?php else: ?>
                                        <span class="badge badge-expired px-2">Expirado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <form method="POST" action="/admin/?section=cache" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
                                            <input type="hidden" name="action"     value="clear_key">
                                            <input type="hidden" name="key"        value="<?= Security::escape($c['key']) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0">
                                                <i class="fa-solid fa-trash fa-xs"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($section === 'config'): ?>
        <!-- Configuration Form -->
        <div class="card border-0 shadow-sm" style="border-radius: var(--radius-xl)">
            <div class="card-header" style="border-radius: var(--radius-xl) var(--radius-xl) 0 0">
                <h3 class="fs-6 fw-700 mb-0">
                    <i class="fa-solid fa-gear me-2 text-accent"></i>Ajustes del Sistema
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/?section=config">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape($csrfToken) ?>">
                    <input type="hidden" name="action"     value="save_config">
                    
                    <h5 class="fs-6 fw-700 text-secondary mb-3 border-bottom pb-2">Banco Central de Chile API</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label-cr" for="bcch_user">Usuario API (Email)</label>
                            <input type="email" class="input-cr py-2" id="bcch_user" name="bcch_user"
                                   placeholder="usuario@correo.com" value="<?= Security::escape(BCCH_USER !== 'COLOCAR_EMAIL_REGISTRO' ? BCCH_USER : '') ?>">
                            <div class="form-text xsmall mt-1 text-muted">Email de registro en la base de datos del Banco Central.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-cr" for="bcch_pass">Contraseña API</label>
                            <input type="password" class="input-cr py-2" id="bcch_pass" name="bcch_pass"
                                   placeholder="••••••••••••" value="">
                            <div class="form-text xsmall mt-1 text-muted">Dejar en blanco para mantener la contraseña actual.</div>
                        </div>
                    </div>

                    <h5 class="fs-6 fw-700 text-secondary mb-3 border-bottom pb-2">Google Analytics</h5>
                    <div class="mb-4">
                        <label class="form-label-cr" for="ga4_id">GA4 Measurement ID (G-XXXXXXXXXX)</label>
                        <input type="text" class="input-cr py-2" id="ga4_id" name="ga4_id" style="max-width: 300px;"
                               placeholder="G-12345678" value="<?= Security::escape(GA4_ID) ?>">
                        <div class="form-text xsmall mt-1 text-muted">Identificador de flujo de Google Analytics 4.</div>
                    </div>

                    <h5 class="fs-6 fw-700 text-secondary mb-3 border-bottom pb-2">Credenciales de Administración</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label-cr" for="admin_user">Usuario Administrador</label>
                            <input type="text" class="input-cr py-2" id="admin_user" name="admin_user"
                                   placeholder="admin" required value="<?= Security::escape(ADMIN_USER) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-cr" for="new_password">Nueva Contraseña</label>
                            <input type="password" class="input-cr py-2" id="new_password" name="new_password"
                                   placeholder="Min. 8 caracteres" autocomplete="new-password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-cr" for="confirm_password">Confirmar Nueva Contraseña</label>
                            <input type="password" class="input-cr py-2" id="confirm_password" name="confirm_password"
                                   placeholder="Min. 8 caracteres" autocomplete="new-password">
                        </div>
                    </div>

                    <div class="border-top pt-3 text-end">
                        <button type="submit" class="btn btn-cr-primary btn-sm">
                            <i class="fa-solid fa-floppy-disk me-1"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
