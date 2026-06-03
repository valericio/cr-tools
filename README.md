# CR Tools — Herramientas Tributarias y Financieras Chile

[![PHP 8.4](https://img.shields.io/badge/PHP-8.4-blue?logo=php)](https://php.net)
[![Bootstrap 5.3](https://img.shields.io/badge/Bootstrap-5.3-purple?logo=bootstrap)](https://getbootstrap.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green)](LICENSE)
[![PWA](https://img.shields.io/badge/PWA-Instalable-orange?logo=googlechrome)](https://tools.carrascoyreyes.cl)

**URL:** [tools.carrascoyreyes.cl](https://tools.carrascoyreyes.cl)  
**Empresa:** [Carrasco y Reyes](https://carrascoyreyes.cl)

---

## 📋 Descripción

CR Tools es una plataforma web profesional de herramientas tributarias, financieras y empresariales para Chile. Funciona sobre hosting compartido cPanel con PHP 8.4 puro, sin frameworks ni bases de datos externas.

---

## ✨ Herramientas disponibles

| Herramienta | Categoría | Fuente de datos |
|---|---|---|
| Calculadora IVA 19% | Tributario | Cliente JS |
| Retención de Honorarios | Tributario | Cliente JS |
| Sueldo Líquido Chile | Tributario | Cliente JS |
| UF Hoy + Conversor UF/CLP | Indicadores | Banco Central |
| UTM Hoy + Conversor UTM/CLP | Indicadores | Banco Central |
| Dólar Observado + Conversor | Indicadores | Banco Central |
| IPC Chile + Histórico | Indicadores | Banco Central |
| Interés Simple | Financiero | Cliente JS |
| Interés Compuesto + Gráfico | Financiero | Cliente JS |

---

## 🚀 Instalación

### Requisitos

- PHP 8.4+ con extensión `cURL`
- Apache 2.4+ con `mod_rewrite` y `mod_headers`
- Hosting compartido cPanel (compatible)
- Cuenta en [Banco Central de Chile API](https://si3.bcentral.cl)

### 1. Clonar el repositorio

```bash
git clone https://github.com/valericio/cr-tools.git
cd cr-tools
```

### 2. Configurar API Key

Editar `config/api.php` y reemplazar los placeholders:

```php
define('BCCH_USER', 'tu-email@registro.cl');
define('BCCH_PASS', 'tu-password-banco-central');
```

> ⚠️ **Nunca** subas `config/api.php` con credenciales reales. Está en `.gitignore`.

### 3. Permisos de directorios

```bash
chmod 755 cache/
chmod 644 cache/.htaccess
```

### 4. Subir al servidor (cPanel)

Vía **File Manager** o **FTP/SFTP**:

1. Comprimir el proyecto: `zip -r cr-tools.zip . --exclude='.git/*'`
2. Subir al `public_html` (o subdominio configurado)
3. Extraer el ZIP
4. Configurar credenciales en `config/api.php`

---

## ⚙️ Configuración

### config/api.php

```php
// API Banco Central de Chile
define('BCCH_USER', 'tu-email@registro.cl');  // Email de registro
define('BCCH_PASS', 'tu-password');            // Contraseña

// TTL del cache (segundos)
define('CACHE_TTL', 3600); // 1 hora
```

### config/app.php

```php
define('APP_URL',   'https://tools.carrascoyreyes.cl'); // URL del sitio
define('APP_ENV',   'production');                      // 'production' o 'development'
define('ADMIN_USER', 'admin');                          // Usuario admin
define('ADMIN_PASS_HASH', '...');                       // Hash bcrypt de la contraseña
```

#### Generar hash de contraseña

```php
// En PHP CLI o en un script temporal:
echo password_hash('TuNuevaContraseña', PASSWORD_BCRYPT);
```

---

## 🔑 API del Banco Central

1. Registrarse en [si3.bcentral.cl](https://si3.bcentral.cl)
2. Obtener credenciales (email + contraseña)
3. Ingresar en `config/api.php`

Las series utilizadas:

| Indicador | Serie BCCH |
|---|---|
| UF diaria | `F073.UFF.PRE.Z.D` |
| UTM mensual | `F073.UTM.PRE.Z.M` |
| Dólar observado | `F073.TCO.PRE.Z.D` |
| IPC mensual | `F073.IPC.VAR.Z.M` |

---

## 💾 Sistema de Cache

Los datos se almacenan en `/cache/` como archivos JSON con TTL de 1 hora.

**Archivos:**
- `cache/uf.json` — Valor UF
- `cache/utm.json` — Valor UTM
- `cache/dolar.json` — Dólar observado
- `cache/ipc.json` — IPC histórico

**Desde el panel admin** (`/admin/`) se puede limpiar el cache manualmente.

---

## 🔐 Panel Administrativo

**URL:** `/admin/`

**Credenciales por defecto:**
- Usuario: `admin`
- Contraseña: `CRtools2025!`

> ⚠️ Cambiar la contraseña en producción via `config/app.php`.

**Funcionalidades:**
- Ver estado y antigüedad del cache
- Limpiar cache individual o completo
- Información del sistema (PHP, cURL, permisos)
- Verificación de configuración de API

---

## 📊 Analytics

Google Analytics 4 es configurable. Ingresar el Measurement ID (`G-XXXXXXXXXX`) directamente en `config/app.php`:

```php
define('GA4_ID', 'G-XXXXXXXXXX');
```

---

## 🏗️ Estructura del Proyecto

```
/
├── index.php               # Dashboard principal
├── config/
│   ├── api.php             # API Keys (¡en .gitignore!)
│   └── app.php             # Configuración general
├── tools/                  # Páginas de herramientas
│   ├── iva.php
│   ├── honorarios.php
│   ├── sueldo.php
│   ├── uf.php
│   ├── utm.php
│   ├── dolar.php
│   ├── ipc.php
│   ├── interes-simple.php
│   └── interes-compuesto.php
├── api/                    # Endpoints REST internos
│   ├── indicadores.php
│   ├── uf.php
│   ├── utm.php
│   ├── dolar.php
│   └── ipc.php
├── includes/               # Clases y templates
│   ├── CacheManager.php
│   ├── ApiClient.php
│   ├── Security.php
│   ├── RateLimiter.php
│   ├── header.php
│   ├── nav.php
│   └── footer.php
├── admin/
│   └── index.php           # Panel admin
├── assets/
│   ├── css/main.css
│   ├── js/app.js
│   ├── js/tools.js
│   └── js/charts.js
├── cache/                  # Cache JSON (generado automáticamente)
├── manifest.json           # PWA
├── sw.js                   # Service Worker
├── robots.txt
├── sitemap.xml
├── .htaccess
└── .gitignore
```

---

## 🔄 Actualización

```bash
git pull origin main
# Verificar que config/api.php esté correctamente configurado
# El cache se actualiza automáticamente (TTL 1 hora)
```

---

## 🛡️ Seguridad

- `config/api.php` en `.gitignore`
- CSP headers via `.htaccess`
- Rate limiting por IP (60 req/min en endpoints API)
- Protección CSRF en formularios admin
- Sanitización de todas las entradas con `filter_input()`
- Sin exposición de API keys en frontend
- Directorio `cache/`, `config/` e `includes/` bloqueados por Apache

---

## 📱 PWA

La aplicación es instalable como PWA en:
- **Android**: Chrome / Samsung Internet → "Agregar a pantalla de inicio"
- **iOS**: Safari → Compartir → "Agregar a la pantalla de inicio"

Shortcuts disponibles: IVA, UF, Dólar, Sueldo Líquido.

---

## 📜 Licencia

MIT — © 2025 [Carrasco y Reyes](https://carrascoyreyes.cl)

---

## 🤝 Contribuciones

¿Encuentras un error o tienes una sugerencia? Abre un [Issue](https://github.com/valericio/cr-tools/issues) o un Pull Request.
