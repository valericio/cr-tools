<?php
/**
 * Header global — CR Tools
 * 
 * @package CRTools
 * @version 1.0.0
 */

declare(strict_types=1);

// ── Defaults ──────────────────────────────────────────────────
$pageTitle       = $pageTitle       ?? APP_NAME . ' — Herramientas Tributarias y Financieras Chile';
$pageDescription = $pageDescription ?? 'Calculadoras tributarias y financieras para Chile: IVA, UF, UTM, Dólar, Honorarios, Sueldo Líquido y más. Gratuito y actualizado.';
$pageKeywords    = $pageKeywords    ?? 'calculadora iva chile, uf hoy, utm chile, dolar observado, sueldo liquido, retención honorarios, interés simple compuesto';
$pageCanonical   = $pageCanonical   ?? APP_URL . $_SERVER['REQUEST_URI'];
$ogImage         = $ogImage         ?? APP_URL . '/assets/img/og-image.png';
$bodyClass       = $bodyClass       ?? '';

// Limpiar canonical
$pageCanonical = strtok($pageCanonical, '?');
?>
<!DOCTYPE html>
<html lang="es-CL" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, interactive-widget=resizes-content">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO Primary -->
    <title><?= Security::escape($pageTitle) ?></title>
    <meta name="description" content="<?= Security::escape($pageDescription) ?>">
    <meta name="keywords"    content="<?= Security::escape($pageKeywords) ?>">
    <meta name="author"      content="Carrasco y Reyes">
    <meta name="robots"      content="index, follow">
    <link rel="canonical"    href="<?= Security::escape($pageCanonical) ?>">

    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="<?= Security::escape($pageCanonical) ?>">
    <meta property="og:title"       content="<?= Security::escape($pageTitle) ?>">
    <meta property="og:description" content="<?= Security::escape($pageDescription) ?>">
    <meta property="og:image"       content="<?= Security::escape($ogImage) ?>">
    <meta property="og:locale"      content="es_CL">
    <meta property="og:site_name"   content="CR Tools">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?= Security::escape($pageTitle) ?>">
    <meta name="twitter:description" content="<?= Security::escape($pageDescription) ?>">
    <meta name="twitter:image"       content="<?= Security::escape($ogImage) ?>">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#003366">
    <link rel="apple-touch-icon" href="/assets/img/icon-192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="CR Tools">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css" as="style" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css" rel="stylesheet">

    <!-- CR Tools CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">

    <!-- Schema.org WebApplication -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebApplication",
        "name": "CR Tools",
        "url": "<?= APP_URL ?>",
        "description": "<?= Security::escape($pageDescription) ?>",
        "applicationCategory": "FinanceApplication",
        "operatingSystem": "All",
        "inLanguage": "es-CL",
        "author": {
            "@type": "Organization",
            "name": "Carrasco y Reyes",
            "url": "<?= COMPANY_URL ?>"
        },
        "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "CLP"
        }
    }
    </script>

    <?php if (!empty(GA4_ID)): ?>
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= Security::escape(GA4_ID) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= Security::escape(GA4_ID) ?>', { anonymize_ip: true });
    </script>
    <?php endif; ?>
</head>
<body class="<?= Security::escape($bodyClass) ?>">

<!-- Skip to content (accesibilidad) -->
<a href="#main-content" class="visually-hidden-focusable btn btn-primary position-fixed top-0 start-0 m-2 z-3">
    Ir al contenido principal
</a>
